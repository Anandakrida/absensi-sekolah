<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TeacherController extends Controller
{
    // ==========================================
    // DASHBOARD GURU
    // ==========================================

    public function dashboard()
    {
        $siswa = DB::table('students')
            ->leftJoin('users', 'students.user_id', '=', 'users.id')
            ->leftJoin('classes', 'students.class_id', '=', 'classes.id')
            ->select(
                'students.id',
                'students.nis',
                'students.user_id',
                'students.class_id',
                'users.name',
                'classes.class_name',
                'classes.major'
            )
            ->orderBy('classes.class_name')
            ->orderBy('users.name')
            ->get();

        $kelas = DB::table('classes')
            ->leftJoin('students', 'classes.id', '=', 'students.class_id')
            ->select(
                'classes.id',
                'classes.class_name',
                'classes.major',
                DB::raw('COUNT(students.id) as total_siswa')
            )
            ->groupBy(
                'classes.id',
                'classes.class_name',
                'classes.major'
            )
            ->orderBy('classes.class_name')
            ->get();

        $sessions = DB::table('attendance_sessions')
            ->leftJoin(
                'classes',
                'attendance_sessions.class_id',
                '=',
                'classes.id'
            )
            ->where('attendance_sessions.created_by', Auth::id())
            ->select(
                'attendance_sessions.*',
                'classes.class_name'
            )
            ->orderByDesc('attendance_sessions.id')
            ->limit(5)
            ->get();

        $totalSiswa = $siswa->count();
        $totalKelas = $kelas->count();

        $totalSesi = DB::table('attendance_sessions')
            ->where('created_by', Auth::id())
            ->count();

        $sesiAktif = DB::table('attendance_sessions')
            ->where('created_by', Auth::id())
            ->where('is_active', 1)
            ->where('start_time', '<=', now())
            ->where('end_time', '>=', now())
            ->count();

        return view('dashboard.guru', compact(
            'siswa',
            'kelas',
            'sessions',
            'totalSiswa',
            'totalKelas',
            'totalSesi',
            'sesiAktif'
        ));
    }

    // ==========================================
    // SESI ABSENSI GURU
    // ==========================================

    public function sessions()
    {
        $sessions = DB::table('attendance_sessions')
            ->leftJoin(
                'classes',
                'attendance_sessions.class_id',
                '=',
                'classes.id'
            )
            ->leftJoin(
                'school_locations',
                'attendance_sessions.location_id',
                '=',
                'school_locations.id'
            )
            ->where('attendance_sessions.created_by', Auth::id())
            ->select(
                'attendance_sessions.*',
                'attendance_sessions.session_name as title',
                'classes.class_name',
                'school_locations.location_name',
                DB::raw('DATE(attendance_sessions.start_time) as date'),
                DB::raw("
                    CASE
                        WHEN attendance_sessions.is_active = 1
                        THEN 'active'
                        ELSE 'closed'
                    END as status
                ")
            )
            ->orderByDesc('attendance_sessions.id')
            ->paginate(10);

        $classes = DB::table('classes')
            ->orderBy('class_name')
            ->get();

        $locations = DB::table('school_locations')
            ->orderBy('location_name')
            ->get();

        return view('guru.sessions', compact(
            'sessions',
            'classes',
            'locations'
        ));
    }

    // ==========================================
    // BUAT SESI ABSENSI
    // ==========================================

    public function storeSession(Request $request)
    {
        $request->merge([
            'session_name' => $request->input(
                'session_name',
                $request->input('title')
            ),
            'target_role' => $request->input('target_role', 'siswa'),
        ]);

        $request->validate([
            'session_name' => 'required|string|max:100',
            'target_role' => 'required|in:siswa,guru',
            'class_id' => 'nullable|exists:classes,id',
            'location_id' => 'nullable|exists:school_locations,id',
            'session_date' => 'required|date|in:' . now()->toDateString(),
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $locationId = $request->location_id
            ?: DB::table('school_locations')->value('id');

        if (!$locationId) {
            return back()
                ->withErrors([
                    'location_id' => 'Lokasi sekolah belum tersedia. Tambahkan lokasi terlebih dahulu.',
                ])
                ->withInput();
        }

        if ($request->target_role === 'siswa' && !$request->class_id) {
            return back()
                ->withErrors([
                    'class_id' => 'Pilih kelas terlebih dahulu.',
                ])
                ->withInput();
        }

        $classId = $request->target_role === 'siswa'
            ? $request->class_id
            : null;

        $startDateTime = $request->session_date
            . ' ' . $request->start_time . ':00';

        $endDateTime = $request->session_date
            . ' ' . $request->end_time . ':00';

        DB::table('attendance_sessions')->insert([
            'session_name' => $request->session_name,
            'target_role' => $request->target_role,
            'class_id' => $classId,
            'location_id' => $locationId,
            'created_by' => Auth::id(),
            'start_time' => $startDateTime,
            'end_time' => $endDateTime,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('guru.sessions')
            ->with('success', 'Sesi absensi berhasil dibuat!');
    }

    // ==========================================
    // TUTUP SESI ABSENSI
    // ==========================================

    public function closeSession($id)
    {
        $session = DB::table('attendance_sessions')
            ->where('id', $id)
            ->where('created_by', Auth::id())
            ->first();

        abort_unless($session, 404);

        DB::table('attendance_sessions')
            ->where('id', $id)
            ->where('created_by', Auth::id())
            ->update([
                'is_active' => 0,
                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            'Sesi absensi berhasil ditutup!'
        );
    }

    // ==========================================
    // HAPUS SESI ABSENSI
    // ==========================================

    public function deleteSession($id)
    {
        $session = DB::table('attendance_sessions')
            ->where('id', $id)
            ->where('created_by', Auth::id())
            ->first();

        abort_unless($session, 404);

        DB::transaction(function () use ($id) {

            DB::table('attendance_qr_tokens')
                ->where('session_id', $id)
                ->delete();

            DB::table('attendance_records')
                ->where('session_id', $id)
                ->delete();

            DB::table('attendance_sessions')
                ->where('id', $id)
                ->where('created_by', Auth::id())
                ->delete();
        });

        return back()->with(
            'success',
            'Sesi absensi berhasil dihapus!'
        );
    }

    // ==========================================
    // HALAMAN QR CODE GURU
    // ==========================================

    public function qrCodes()
    {
        $sessions = DB::table('attendance_sessions')
            ->where('created_by', Auth::id())
            ->where('is_active', 1)
            ->where('start_time', '<=', now())
            ->where('end_time', '>=', now())
            ->orderByDesc('id')
            ->get()
            ->map(function ($session) {

                $session->status = 'active';
                $session->title = $session->session_name;

                $session->date = date(
                    'd-m-Y',
                    strtotime($session->start_time)
                );

                return $session;
            });

        $tokens = DB::table('attendance_qr_tokens')
            ->join(
                'attendance_sessions',
                'attendance_qr_tokens.session_id',
                '=',
                'attendance_sessions.id'
            )
            ->where('attendance_sessions.created_by', Auth::id())
            ->select(
                'attendance_qr_tokens.*',
                'attendance_sessions.session_name as title'
            )
            ->orderByDesc('attendance_qr_tokens.id')
            ->get()
            ->map(function ($token) {

                $token->status = strtotime($token->expires_at) > time()
                    ? 'Aktif'
                    : 'Kedaluwarsa';

                return $token;
            });

        return view('guru.qr', compact(
            'sessions',
            'tokens'
        ));
    }

    // ==========================================
    // GENERATE QR CODE
    // ==========================================

    public function generateQR(Request $request)
    {
        $request->validate([
            'session_id' => 'required|exists:attendance_sessions,id',
        ]);

        $session = DB::table('attendance_sessions')
            ->where('id', $request->session_id)
            ->where('created_by', Auth::id())
            ->where('is_active', 1)
            ->where('start_time', '<=', now())
            ->where('end_time', '>=', now())
            ->first();

        if (!$session) {
            return back()->withErrors([
                'error' => 'Sesi tidak aktif, bukan milik akun lu, atau belum memasuki waktu absensi.',
            ]);
        }

        $token = Str::random(64);
        $tokenHash = hash('sha256', $token);

        DB::table('attendance_qr_tokens')->insert([
            'session_id' => $session->id,
            'token' => $token,
            'token_hash' => $tokenHash,
            'expires_at' => now()->addMinutes(2),
            'created_at' => now(),
        ]);

        return redirect()
            ->route('guru.qr')
            ->with('qr_token', $token)
            ->with('success', 'Token QR berhasil dibuat!');
    }

    // ==========================================
    // ABSENSI PAGI GURU
    // ==========================================

    public function morningAttendance(Request $request)
    {
        $request->validate([
            'tanggal' => 'nullable|date',
            'kelas' => 'nullable|exists:classes,id',
            'search' => 'nullable|string|max:100',
        ]);

        $tanggal = $request->input(
            'tanggal',
            now()->toDateString()
        );

        $kelasId = $request->input('kelas');
        $search = $request->input('search');

        $kelas = DB::table('classes')
            ->orderBy('class_name')
            ->get();

        // Ambil absensi pagi terakhir setiap siswa.
        $morningRecords = DB::table('attendance_records')
            ->whereNull('session_id')
            ->where('attendance_method', 'photo')
            ->whereRaw(
                'DATE(COALESCE(check_in_time, created_at)) = ?',
                [$tanggal]
            )
            ->selectRaw('
                MAX(id) as record_id,
                user_id
            ')
            ->groupBy('user_id');

        // Ambil seluruh siswa agar yang belum absen tetap muncul.
        $query = DB::table('students')
            ->join(
                'users',
                'students.user_id',
                '=',
                'users.id'
            )
            ->leftJoin(
                'classes',
                'students.class_id',
                '=',
                'classes.id'
            )
            ->leftJoinSub(
                $morningRecords,
                'morning_records',
                function ($join) {
                    $join->on(
                        'students.user_id',
                        '=',
                        'morning_records.user_id'
                    );
                }
            )
            ->leftJoin(
                'attendance_records',
                'morning_records.record_id',
                '=',
                'attendance_records.id'
            )
            ->select(
                'students.id as student_id',
                'students.user_id',
                'students.nis',
                'students.class_id',
                'users.name',
                'classes.class_name',
                'classes.major',
                'attendance_records.id as attendance_id',
                'attendance_records.attendance_status',
                'attendance_records.check_in_time',
                'attendance_records.photo_path',
                'attendance_records.latitude',
                'attendance_records.longitude',
                'attendance_records.location_accuracy',
                'attendance_records.keterangan'
            );

        if ($kelasId) {
            $query->where('students.class_id', $kelasId);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('users.name', 'like', "%{$search}%")
                    ->orWhere('students.nis', 'like', "%{$search}%");
            });
        }

        // Hitung statistik sesuai filter.
        $totalSiswa = (clone $query)->count();

        $totalHadir = (clone $query)
            ->whereNotNull('attendance_records.id')
            ->count();

        $belumAbsen = $totalSiswa - $totalHadir;

        $absensi = $query
            ->orderBy('classes.class_name')
            ->orderBy('users.name')
            ->paginate(15)
            ->withQueryString();

        return view('guru.absen-pagi', compact(
            'absensi',
            'kelas',
            'tanggal',
            'kelasId',
            'search',
            'totalSiswa',
            'totalHadir',
            'belumAbsen'
        ));
    }

    // ==========================================
    // REKAP SELURUH SISWA
    // ==========================================

    public function rekap(Request $request)
    {
        $request->validate([
            'tanggal' => 'nullable|date',
            'kelas' => 'nullable|exists:classes,id',
        ]);

        $tanggal = $request->input(
            'tanggal',
            now()->toDateString()
        );

        $kelasId = $request->input('kelas');

        $kelas = DB::table('classes')
            ->orderBy('class_name')
            ->get();

        $dailyAttendance = DB::table('attendance_records')
            ->leftJoin(
                'attendance_sessions',
                'attendance_records.session_id',
                '=',
                'attendance_sessions.id'
            )
            ->whereRaw(
                'DATE(COALESCE(attendance_records.check_in_time, attendance_records.created_at)) = ?',
                [$tanggal]
            )
            ->where(function ($query) {
                $query->whereNull('attendance_records.session_id')
                    ->orWhere(
                        'attendance_sessions.created_by',
                        Auth::id()
                    );
            })
            ->selectRaw('
                MAX(attendance_records.id) as record_id,
                attendance_records.user_id
            ')
            ->groupBy('attendance_records.user_id');

        $query = DB::table('students')
            ->join(
                'users',
                'students.user_id',
                '=',
                'users.id'
            )
            ->leftJoin(
                'classes',
                'students.class_id',
                '=',
                'classes.id'
            )
            ->leftJoinSub(
                $dailyAttendance,
                'daily_attendance',
                function ($join) {
                    $join->on(
                        'students.user_id',
                        '=',
                        'daily_attendance.user_id'
                    );
                }
            )
            ->leftJoin(
                'attendance_records',
                'daily_attendance.record_id',
                '=',
                'attendance_records.id'
            )
            ->leftJoin(
                'attendance_sessions',
                'attendance_records.session_id',
                '=',
                'attendance_sessions.id'
            )
            ->select(
                'students.id as student_id',
                'students.user_id',
                'students.nis',
                'students.class_id',
                'users.name',
                'classes.class_name',
                'classes.major',
                'attendance_records.id as attendance_record_id',
                'attendance_records.check_in_time',
                'attendance_records.attendance_method',
                'attendance_records.keterangan',
                'attendance_sessions.session_name',
                DB::raw("
                    COALESCE(
                        attendance_records.attendance_status,
                        'alpha'
                    ) as attendance_status
                ")
            );

        if ($kelasId) {
            $query->where('students.class_id', $kelasId);
        }

        $rekap = $query
            ->orderBy('classes.class_name')
            ->orderBy('users.name')
            ->paginate(20)
            ->withQueryString();

        return view('guru.rekap', compact(
            'rekap',
            'kelas',
            'tanggal',
            'kelasId'
        ));
    }

    // ==========================================
    // UPDATE STATUS REKAP ABSENSI
    // ==========================================

    public function updateRekap(Request $request, $studentId)
    {
        $request->validate([
            'attendance_status' => 'required|in:hadir,terlambat,izin,sakit,alpha',
            'keterangan' => 'nullable|string|max:1000',
            'tanggal_filter' => 'required|date',
            'kelas_filter' => 'nullable|exists:classes,id',
        ]);

        $tanggal = $request->tanggal_filter;

        $siswa = DB::table('students')
            ->where('id', $studentId)
            ->first();

        abort_unless($siswa, 404);

        $record = DB::table('attendance_records')
            ->leftJoin(
                'attendance_sessions',
                'attendance_records.session_id',
                '=',
                'attendance_sessions.id'
            )
            ->where('attendance_records.user_id', $siswa->user_id)
            ->whereRaw(
                'DATE(COALESCE(attendance_records.check_in_time, attendance_records.created_at)) = ?',
                [$tanggal]
            )
            ->where(function ($query) {
                $query->whereNull('attendance_records.session_id')
                    ->orWhere(
                        'attendance_sessions.created_by',
                        Auth::id()
                    );
            })
            ->select('attendance_records.id')
            ->orderByDesc('attendance_records.id')
            ->first();

        DB::transaction(function () use ($request, $siswa, $record) {

            if ($record) {
                DB::table('attendance_records')
                    ->where('id', $record->id)
                    ->update([
                        'attendance_status' => $request->attendance_status,
                        'keterangan' => $request->keterangan,
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('attendance_records')->insert([
                    'session_id' => null,
                    'user_id' => $siswa->user_id,
                    'attendance_status' => $request->attendance_status,
                    'keterangan' => $request->keterangan,
                    'check_in_time' => null,
                    'attendance_method' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('guru.rekap', [
                'tanggal' => $tanggal,
                'kelas' => $request->input('kelas_filter'),
            ])
            ->with(
                'success',
                'Status dan keterangan absensi berhasil diperbarui!'
            );
    }
}
