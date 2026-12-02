<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    // ==========================================
    // DASHBOARD SISWA
    // ==========================================

    public function dashboard()
    {
        abort_unless(Auth::user()->role === 'siswa', 403);

        // Ambil data siswa sekaligus nama kelas dan jurusan
        $siswa = DB::table('students')
            ->leftJoin('classes', 'students.class_id', '=', 'classes.id')
            ->where('students.user_id', Auth::id())
            ->select(
                'students.*',
                'classes.class_name',
                'classes.major'
            )
            ->first();

        $totalKehadiran = DB::table('attendance_records')
            ->where('user_id', Auth::id())
            ->count();

        $riwayat = DB::table('attendance_records')
            ->leftJoin(
                'attendance_sessions',
                'attendance_records.session_id',
                '=',
                'attendance_sessions.id'
            )
            ->where('attendance_records.user_id', Auth::id())
            ->select(
                'attendance_records.*',
                DB::raw("COALESCE(attendance_sessions.session_name, 'Absensi Pagi (Foto)') as session_name")
            )
            ->orderByDesc('attendance_records.id')
            ->limit(10)
            ->get();

        $morningSettings = DB::table('morning_attendance_settings')
            ->where('id', 1)
            ->first();

        $morningAttendanceToday = DB::table('attendance_records')
            ->where('user_id', Auth::id())
            ->where('attendance_method', 'photo')
            ->whereDate('check_in_time', now()->toDateString())
            ->first();

        return view('dashboard.siswa', compact(
            'siswa',
            'totalKehadiran',
            'riwayat',
            'morningSettings',
            'morningAttendanceToday'
        ));
    }

    // ==========================================
    // PROSES SCAN QR
    // ==========================================

    public function scanQR(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $userId = Auth::id();

        // Hash token dari hasil scan QR
        $tokenHash = hash('sha256', $request->token);

        // CARI TOKEN MENGGUNAKAN KOLOM TOKEN_HASH
        $qr = DB::table('attendance_qr_tokens')
            ->where('token_hash', $tokenHash)
            ->where('expires_at', '>', now())
            ->first();

        if (!$qr) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code tidak valid atau sudah kedaluwarsa.'
            ], 422);
        }

        // Ambil data sesi dan lokasi sekolah
        $session = DB::table('attendance_sessions')
            ->join(
                'school_locations',
                'attendance_sessions.location_id',
                '=',
                'school_locations.id'
            )
            ->where('attendance_sessions.id', $qr->session_id)
            ->select(
                'attendance_sessions.*',
                'school_locations.latitude',
                'school_locations.longitude',
                'school_locations.radius'
            )
            ->first();

        if (!$session || !$session->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi absensi sudah tidak aktif.'
            ], 422);
        }

        // Periksa waktu sesi
        if (
            now()->lt($session->start_time) ||
            now()->gt($session->end_time)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi absensi belum dimulai atau sudah berakhir.'
            ], 422);
        }

        // Ambil data siswa
        $siswa = DB::table('students')
            ->where('user_id', $userId)
            ->first();

        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data siswa tidak ditemukan.'
            ], 404);
        }

        // Periksa apakah QR sesuai dengan kelas siswa
        if (
            !empty($session->class_id) &&
            (int) $session->class_id !== (int) $siswa->class_id
        ) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code ini bukan untuk kelas kamu.'
            ], 403);
        }

        // Hitung jarak lokasi siswa dengan sekolah
        $distance = $this->calculateDistance(
            $request->latitude,
            $request->longitude,
            $session->latitude,
            $session->longitude
        );

        if ($distance > (float) $session->radius) {
            return response()->json([
                'success' => false,
                'message' => 'Lokasi kamu berada di luar area sekolah.'
            ], 403);
        }

        // Periksa apakah siswa sudah absen
        $alreadyPresent = DB::table('attendance_records')
            ->where('user_id', $userId)
            ->where('session_id', $session->id)
            ->exists();

        if ($alreadyPresent) {
            return response()->json([
                'success' => false,
                'message' => 'Kamu sudah melakukan absensi pada sesi ini.'
            ], 422);
        }

        // Simpan absensi QR
        DB::table('attendance_records')->insert([
            'user_id' => $userId,
            'session_id' => $session->id,
            'attendance_status' => 'hadir',
            'check_in_time' => now(),
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'attendance_method' => 'qr_code',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Absensi QR berhasil! Kehadiran kamu sudah tercatat.'
        ]);
    }

    // ==========================================
    // ABSENSI PAGI MENGGUNAKAN FOTO DAN GPS
    // ==========================================

    public function attendancePhoto(Request $request)
    {
        abort_unless(Auth::user()->role === 'siswa', 403);

        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'location_accuracy' => 'nullable|numeric|min:0',
        ]);

        $userId = Auth::id();

        $siswa = DB::table('students')
            ->where('user_id', $userId)
            ->first();

        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data siswa tidak ditemukan.'
            ], 404);
        }

        $settings = DB::table('morning_attendance_settings')
            ->where('id', 1)
            ->first();

        if (!$settings) {
            return response()->json([
                'success' => false,
                'message' => 'Pengaturan absensi pagi belum tersedia.'
            ], 422);
        }

        if (!$settings->is_open) {
            return response()->json([
                'success' => false,
                'message' => 'Absensi pagi sedang ditutup oleh admin.'
            ], 422);
        }

        $currentTime = now()->format('H:i:s');

        if (
            $currentTime < $settings->open_time ||
            $currentTime > $settings->close_time
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Sekarang bukan waktu absensi pagi.'
            ], 422);
        }

        // Periksa absensi pagi hari ini
        $alreadyPresent = DB::table('attendance_records')
            ->where('user_id', $userId)
            ->where('attendance_method', 'photo')
            ->whereDate('check_in_time', now()->toDateString())
            ->exists();

        if ($alreadyPresent) {
            return response()->json([
                'success' => false,
                'message' => 'Kamu sudah melakukan absensi pagi hari ini.'
            ], 422);
        }

        // Ambil lokasi sekolah
        $location = DB::table('school_locations')
            ->where('id', $settings->location_id)
            ->first();

        if (!$location) {
            return response()->json([
                'success' => false,
                'message' => 'Lokasi sekolah belum dipilih atau tidak ditemukan.'
            ], 422);
        }

        if (
            $location->latitude === null ||
            $location->longitude === null ||
            $location->radius === null
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Koordinat atau radius lokasi sekolah belum lengkap.'
            ], 422);
        }

        // Periksa jarak GPS
        $distance = $this->calculateDistance(
            $request->latitude,
            $request->longitude,
            $location->latitude,
            $location->longitude
        );

        if ($distance > (float) $location->radius) {
            return response()->json([
                'success' => false,
                'message' => 'Lokasi kamu berada di luar radius sekolah. Jarak kamu sekitar ' .
                    round($distance) . ' meter.'
            ], 403);
        }

        // Tentukan status kehadiran
        $attendanceStatus = $currentTime <= $settings->ontime_until
            ? 'hadir'
            : 'terlambat';

        // Simpan foto
        $photoPath = $request->file('photo')
            ->store('attendance-photos', 'public');

        try {
            DB::table('attendance_records')->insert([
                'session_id' => null,
                'user_id' => $userId,
                'attendance_status' => $attendanceStatus,
                'check_in_time' => now(),
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'location_accuracy' => $request->location_accuracy,
                'photo_path' => $photoPath,
                'attendance_method' => 'photo',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($photoPath);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan data absensi. Periksa struktur database.'
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => $attendanceStatus === 'hadir'
                ? 'Absensi pagi berhasil! Kamu tercatat tepat waktu.'
                : 'Absensi berhasil, tetapi kamu tercatat terlambat.',
            'status' => $attendanceStatus
        ]);
    }

    // ==========================================
    // HITUNG JARAK GPS
    // ==========================================

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000;

        $lat1Rad = deg2rad((float) $lat1);
        $lat2Rad = deg2rad((float) $lat2);

        $deltaLat = deg2rad((float) $lat2 - (float) $lat1);
        $deltaLon = deg2rad((float) $lon2 - (float) $lon1);

        $a = sin($deltaLat / 2) ** 2
            + cos($lat1Rad) * cos($lat2Rad)
            * sin($deltaLon / 2) ** 2;

        return $earthRadius * 2 * atan2(
            sqrt($a),
            sqrt(1 - $a)
        );
    }
}
