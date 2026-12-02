<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // ==========================================
    // DASHBOARD ADMIN
    // ==========================================

    public function dashboard()
    {
        return view('dashboard.admin', [
            'totalSiswa' => DB::table('students')->count(),
            'totalGuru' => DB::table('teachers')->count(),
            'totalKelas' => DB::table('classes')->count(),
            'totalAbsensi' => DB::table('attendance_records')->count(),
        ]);
    }

    // ==========================================
    // DATA KELAS
    // ==========================================

    public function classes()
    {
        $classes = DB::table('classes')
            ->orderByDesc('id')
            ->get();

        return view('admin.classes', compact('classes'));
    }

    public function storeClass(Request $request)
    {
        $request->validate([
            'class_name' => 'required|max:50',
            'major' => 'nullable|max:100',
        ]);

        DB::table('classes')->insert([
            'class_name' => $request->class_name,
            'major' => $request->major,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Kelas berhasil ditambahkan!');
    }

    public function updateClass(Request $request, $id)
    {
        $request->validate([
            'class_name' => 'required|max:50',
            'major' => 'nullable|max:100',
        ]);

        DB::table('classes')->where('id', $id)->update([
            'class_name' => $request->class_name,
            'major' => $request->major,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Kelas berhasil diperbarui!');
    }

    public function deleteClass($id)
    {
        $class = DB::table('classes')->where('id', $id)->first();

        abort_unless($class, 404);

        if (DB::table('students')->where('class_id', $id)->exists()) {
            return back()->withErrors([
                'error' => 'Kelas masih digunakan oleh siswa!',
            ]);
        }

        if (DB::table('attendance_sessions')->where('class_id', $id)->exists()) {
            return back()->withErrors([
                'error' => 'Kelas masih digunakan oleh sesi absensi!',
            ]);
        }

        DB::table('classes')->where('id', $id)->delete();

        return back()->with('success', 'Kelas berhasil dihapus!');
    }

    // ==========================================
    // DATA SISWA
    // ==========================================

    public function students(Request $request)
    {
        $students = DB::table('students')
            ->join('users', 'students.user_id', '=', 'users.id')
            ->join('classes', 'students.class_id', '=', 'classes.id')
            ->select(
                'students.*',
                'users.name',
                'users.email',
                'users.is_active',
                'classes.class_name'
            )
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('users.name', 'like', "%{$search}%")
                        ->orWhere('students.nis', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('students.id')
            ->paginate(10);

        $classes = DB::table('classes')->get();

        return view('admin.students', compact('students', 'classes'));
    }

    public function storeStudent(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'nis' => 'required|unique:students,nis',
            'class_id' => 'required|exists:classes,id',
            'gender' => 'required|in:L,P',
            'address' => 'nullable',
        ]);

        DB::transaction(function () use ($request) {
            $userId = DB::table('users')->insertGetId([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'siswa',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('students')->insert([
                'user_id' => $userId,
                'class_id' => $request->class_id,
                'nis' => $request->nis,
                'gender' => $request->gender,
                'address' => $request->address,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return back()->with('success', 'Siswa berhasil ditambahkan!');
    }

    public function updateStudent(Request $request, $id)
    {
        $student = DB::table('students')->where('id', $id)->first();

        abort_unless($student, 404);

        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users,email,' . $student->user_id,
            'nis' => 'required|unique:students,nis,' . $id,
            'class_id' => 'required|exists:classes,id',
            'gender' => 'required|in:L,P',
            'address' => 'nullable',
        ]);

        DB::transaction(function () use ($request, $student) {
            DB::table('users')->where('id', $student->user_id)->update([
                'name' => $request->name,
                'email' => $request->email,
                'updated_at' => now(),
            ]);

            DB::table('students')->where('id', $student->id)->update([
                'nis' => $request->nis,
                'class_id' => $request->class_id,
                'gender' => $request->gender,
                'address' => $request->address,
                'updated_at' => now(),
            ]);
        });

        return back()->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function deleteStudent($id)
    {
        $student = DB::table('students')->where('id', $id)->first();

        abort_unless($student, 404);

        DB::transaction(function () use ($student) {
            DB::table('attendance_records')
                ->where('user_id', $student->user_id)
                ->delete();

            DB::table('students')->where('id', $student->id)->delete();

            DB::table('users')->where('id', $student->user_id)->delete();
        });

        return back()->with('success', 'Data siswa berhasil dihapus!');
    }

    // ==========================================
    // DATA GURU
    // ==========================================

    public function teachers()
    {
        $teachers = DB::table('teachers')
            ->join('users', 'teachers.user_id', '=', 'users.id')
            ->select(
                'teachers.*',
                'users.name',
                'users.email',
                'users.is_active'
            )
            ->orderByDesc('teachers.id')
            ->paginate(10);

        return view('admin.teachers', compact('teachers'));
    }

    public function storeTeacher(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'nip' => 'nullable|unique:teachers,nip',
            'gender' => 'required|in:L,P',
            'address' => 'nullable',
        ]);

        DB::transaction(function () use ($request) {
            $userId = DB::table('users')->insertGetId([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'guru',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('teachers')->insert([
                'user_id' => $userId,
                'nip' => $request->nip,
                'gender' => $request->gender,
                'address' => $request->address,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return back()->with('success', 'Guru berhasil ditambahkan!');
    }

    public function updateTeacher(Request $request, $id)
    {
        $teacher = DB::table('teachers')->where('id', $id)->first();

        abort_unless($teacher, 404);

        $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users,email,' . $teacher->user_id,
            'nip' => 'nullable|unique:teachers,nip,' . $id,
            'gender' => 'required|in:L,P',
            'address' => 'nullable',
        ]);

        DB::transaction(function () use ($request, $teacher) {
            DB::table('users')->where('id', $teacher->user_id)->update([
                'name' => $request->name,
                'email' => $request->email,
                'updated_at' => now(),
            ]);

            DB::table('teachers')->where('id', $teacher->id)->update([
                'nip' => $request->nip,
                'gender' => $request->gender,
                'address' => $request->address,
                'updated_at' => now(),
            ]);
        });

        return back()->with('success', 'Data guru berhasil diperbarui!');
    }

    public function deleteTeacher($id)
    {
        $teacher = DB::table('teachers')->where('id', $id)->first();

        abort_unless($teacher, 404);

        DB::transaction(function () use ($teacher) {
            DB::table('attendance_records')
                ->where('user_id', $teacher->user_id)
                ->delete();

            DB::table('teachers')->where('id', $teacher->id)->delete();

            DB::table('users')->where('id', $teacher->user_id)->delete();
        });

        return back()->with('success', 'Data guru berhasil dihapus!');
    }

    // ==========================================
    // DATA ABSENSI
    // ==========================================

    public function attendances(Request $request)
    {
        $attendances = DB::table('attendance_records')
            ->leftJoin('users', 'attendance_records.user_id', '=', 'users.id')
            ->leftJoin('students', 'students.user_id', '=', 'attendance_records.user_id')
            ->leftJoin('classes', 'students.class_id', '=', 'classes.id')
            ->select(
                'attendance_records.*',
                'users.name',
                'students.nis',
                'classes.class_name',
                'attendance_records.attendance_status as status',
                DB::raw('DATE(COALESCE(attendance_records.check_in_time, attendance_records.created_at)) as date')
            )
            ->when($request->date, function ($query, $date) {
                $query->whereDate(
                    DB::raw('COALESCE(attendance_records.check_in_time, attendance_records.created_at)'),
                    $date
                );
            })
            ->when($request->status, function ($query, $status) {
                $query->where(
                    'attendance_records.attendance_status',
                    $status
                );
            })
            ->orderByDesc('attendance_records.id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.attendances', compact('attendances'));
    }

    // ==========================================
    // SESI ABSENSI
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

        return view('admin.sessions', compact(
            'sessions',
            'classes',
            'locations'
        ));
    }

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
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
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

        if ($request->target_role === 'siswa') {
            if (!$request->class_id) {
                return back()
                    ->withErrors([
                        'class_id' => 'Pilih kelas terlebih dahulu.',
                    ])
                    ->withInput();
            }

            $classId = $request->class_id;
        } else {
            $classId = null;
        }

        if (!Auth::check()) {
            return back()->withErrors([
                'error' => 'Silakan login terlebih dahulu.',
            ]);
        }

        DB::table('attendance_sessions')->insert([
            'session_name' => $request->session_name,
            'target_role' => $request->target_role,
            'class_id' => $classId,
            'location_id' => $locationId,
            'created_by' => Auth::id(),
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.sessions')
            ->with('success', 'Sesi absensi berhasil dibuat!');
    }

    public function closeSession($id)
    {
        $session = DB::table('attendance_sessions')
            ->where('id', $id)
            ->first();

        abort_unless($session, 404);

        DB::table('attendance_sessions')
            ->where('id', $id)
            ->update([
                'is_active' => 0,
                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            'Sesi absensi berhasil ditutup!'
        );
    }

    public function deleteSession($id)
    {
        $session = DB::table('attendance_sessions')
            ->where('id', $id)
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
                ->delete();
        });

        return back()->with(
            'success',
            'Sesi absensi berhasil dihapus!'
        );
    }

    // ==========================================
    // QR CODE
    // ==========================================

    public function qrCodes()
    {
        $sessions = DB::table('attendance_sessions')
            ->where('is_active', 1)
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
            ->select(
                'attendance_qr_tokens.*',
                'attendance_sessions.session_name as title'
            )
            ->orderByDesc('attendance_qr_tokens.id')
            ->get()
            ->map(function ($token) {
                $token->status = strtotime($token->expires_at) >= time()
                    ? 'Aktif'
                    : 'Kedaluwarsa';

                return $token;
            });

        return view('admin.qr', compact('sessions', 'tokens'));
    }

    public function generateQR(Request $request)
    {
        $request->validate([
            'session_id' => 'required|exists:attendance_sessions,id',
        ]);

        $session = DB::table('attendance_sessions')
            ->where('id', $request->session_id)
            ->where('is_active', 1)
            ->where('start_time', '<=', now())
            ->where('end_time', '>=', now())
            ->first();

        if (!$session) {
            return back()->withErrors([
                'error' => 'Sesi tidak aktif atau belum memasuki waktu absensi.',
            ]);
        }

        $token = Str::random(64);

        DB::table('attendance_qr_tokens')->insert([
            'session_id' => $session->id,
            'token' => hash('sha256', $token),
            'expires_at' => now()->addMinutes(2),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.qr')
            ->with('qr_token', $token)
            ->with('success', 'Token QR berhasil dibuat!');
    }

    // ==========================================
    // LOKASI SEKOLAH
    // ==========================================

    public function locations()
    {
        $locations = DB::table('school_locations')
            ->select(
                'id',
                'location_name as name',
                'latitude',
                'longitude',
                'radius',
                'created_at',
                'updated_at'
            )
            ->orderByDesc('id')
            ->get();

        return view('admin.locations', compact('locations'));
    }

    public function storeLocation(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius' => 'required|integer|min:10|max:1000',
        ]);

        DB::table('school_locations')->insert([
            'location_name' => $request->name,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'radius' => $request->radius,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Lokasi sekolah berhasil ditambahkan!');
    }

    public function updateLocation(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius' => 'required|integer|min:10|max:1000',
        ]);

        DB::table('school_locations')->where('id', $id)->update([
            'location_name' => $request->name,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'radius' => $request->radius,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Lokasi berhasil diperbarui!');
    }

    public function deleteLocation($id)
    {
        if (DB::table('attendance_sessions')->where('location_id', $id)->exists()) {
            return back()->withErrors([
                'error' => 'Lokasi masih digunakan oleh sesi absensi. Hapus atau pindahkan sesi terlebih dahulu.',
            ]);
        }

        DB::table('school_locations')->where('id', $id)->delete();

        return back()->with('success', 'Lokasi sekolah berhasil dihapus!');
    }

    // ==========================================
    // LAPORAN ABSENSI
    // ==========================================

    public function reports(Request $request)
    {
        $classes = DB::table('classes')
            ->orderBy('class_name')
            ->get();

        $sessionsQuery = DB::table('attendance_sessions')
            ->leftJoin(
                'classes',
                'attendance_sessions.class_id',
                '=',
                'classes.id'
            )
            ->where('attendance_sessions.target_role', 'siswa')
            ->select(
                'attendance_sessions.id',
                'attendance_sessions.session_name',
                'attendance_sessions.class_id',
                'attendance_sessions.start_time',
                'classes.class_name'
            );

        if ($request->filled('kelas')) {
            $sessionsQuery->where(
                'attendance_sessions.class_id',
                $request->kelas
            );
        }

        if ($request->filled('from')) {
            $sessionsQuery->whereDate(
                'attendance_sessions.start_time',
                '>=',
                $request->from
            );
        }

        if ($request->filled('to')) {
            $sessionsQuery->whereDate(
                'attendance_sessions.start_time',
                '<=',
                $request->to
            );
        }

        $sessions = $sessionsQuery
            ->orderByDesc('attendance_sessions.start_time')
            ->get();

        $selectedSession = null;

        if ($request->filled('session_id')) {
            $selectedSession = $sessions->firstWhere(
                'id',
                (int) $request->session_id
            );
        }

        // ABSENSI PAGI

        $morningQuery = DB::table('attendance_records')
            ->join(
                'users',
                'attendance_records.user_id',
                '=',
                'users.id'
            )
            ->join(
                'students',
                'students.user_id',
                '=',
                'attendance_records.user_id'
            )
            ->leftJoin(
                'classes',
                'students.class_id',
                '=',
                'classes.id'
            )
            ->where('attendance_records.attendance_method', 'photo')
            ->whereNull('attendance_records.session_id')
            ->select(
                'attendance_records.id',
                'attendance_records.user_id',
                'attendance_records.photo_path',
                'attendance_records.attendance_status as status',
                'attendance_records.check_in_time',
                'attendance_records.created_at',
                'users.name',
                'students.nis',
                'students.class_id',
                'classes.class_name',
                DB::raw("
                    DATE(
                        COALESCE(
                            attendance_records.check_in_time,
                            attendance_records.created_at
                        )
                    ) as date
                ")
            );

        if ($request->filled('from')) {
            $morningQuery->whereDate(
                DB::raw('COALESCE(attendance_records.check_in_time, attendance_records.created_at)'),
                '>=',
                $request->from
            );
        }

        if ($request->filled('to')) {
            $morningQuery->whereDate(
                DB::raw('COALESCE(attendance_records.check_in_time, attendance_records.created_at)'),
                '<=',
                $request->to
            );
        }

        if ($request->filled('kelas')) {
            $morningQuery->where(
                'students.class_id',
                $request->kelas
            );
        }

        if ($request->filled('status')) {
            $morningQuery->where(
                'attendance_records.attendance_status',
                strtolower($request->status)
            );
        }

        $morningReports = $morningQuery
            ->orderByDesc('attendance_records.id')
            ->paginate(15, ['*'], 'pagi_page')
            ->withQueryString();

        // ABSENSI PER MAPEL

        if ($selectedSession) {
            $mapelQuery = DB::table('students')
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
                ->leftJoin('attendance_records', function ($join) use ($selectedSession) {
                    $join->on(
                        'attendance_records.user_id',
                        '=',
                        'students.user_id'
                    )
                    ->where(
                        'attendance_records.session_id',
                        '=',
                        $selectedSession->id
                    )
                    ->where(
                        'attendance_records.attendance_method',
                        '=',
                        'qr_code'
                    );
                })
                ->where(
                    'students.class_id',
                    $selectedSession->class_id
                )
                ->select(
                    'students.id as student_id',
                    'students.user_id',
                    'students.nis',
                    'users.name',
                    'classes.class_name',
                    'attendance_records.id as attendance_id',
                    'attendance_records.check_in_time',
                    'attendance_records.keterangan',
                    'attendance_records.attendance_method',
                    DB::raw("
                        COALESCE(
                            attendance_records.attendance_status,
                            'alpha'
                        ) as status
                    "),
                    DB::raw("
                        DATE('{$selectedSession->start_time}') as date
                    ")
                );

            if ($request->filled('status')) {
                $mapelQuery->whereRaw(
                    "COALESCE(attendance_records.attendance_status, 'alpha') = ?",
                    [strtolower($request->status)]
                );
            }

            $mapelReports = $mapelQuery
                ->orderBy('users.name')
                ->paginate(20, ['*'], 'mapel_page')
                ->withQueryString();

        } else {
            $mapelReports = DB::table('students')
                ->whereRaw('1 = 0')
                ->paginate(20, ['*'], 'mapel_page')
                ->withQueryString();
        }

        return view('admin.reports', compact(
            'morningReports',
            'mapelReports',
            'classes',
            'sessions',
            'selectedSession'
        ));
    }

    // ==========================================
    // MANAJEMEN AKUN GURU DAN MURID
    // ==========================================

    public function accounts(Request $request)
    {
        $search = $request->input('search');

        // AKUN GURU

        $teachers = DB::table('users')
            ->where('role', 'guru')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'guru_page')
            ->withQueryString();

        // AKUN MURID

        $students = DB::table('users')
            ->where('role', 'siswa')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'murid_page')
            ->withQueryString();

        return view('admin.accounts', compact(
            'teachers',
            'students',
            'search'
        ));
    }

    public function updateAccountStatus($id)
    {
        $account = DB::table('users')->where('id', $id)->first();

        abort_unless($account, 404);

        if ($account->id == Auth::id()) {
            return back()->withErrors([
                'error' => 'Tidak bisa menonaktifkan akun sendiri.',
            ]);
        }

        DB::table('users')->where('id', $id)->update([
            'is_active' => $account->is_active ? 0 : 1,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Status akun berhasil diubah!');
    }

    public function updateAccountPassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $account = DB::table('users')->where('id', $id)->first();

        abort_unless($account, 404);

        DB::table('users')->where('id', $id)->update([
            'password' => Hash::make($request->password),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Password akun berhasil diperbarui!');
    }

    // ==========================================
    // PENGATURAN ABSENSI PAGI
    // ==========================================

    public function morningAttendance()
    {
        $settings = DB::table('morning_attendance_settings')
            ->where('id', 1)
            ->first();

        $locations = DB::table('school_locations')
            ->select('id', 'location_name', 'radius')
            ->orderBy('location_name')
            ->get();

        return view('admin.morning-attendance', compact(
            'settings',
            'locations'
        ));
    }

    public function saveMorningAttendanceSettings(Request $request)
    {
        $request->validate([
            'location_id' => 'required|exists:school_locations,id',
            'open_time' => 'required|date_format:H:i',
            'ontime_until' => 'required|date_format:H:i|after:open_time',
            'close_time' => 'required|date_format:H:i|after:ontime_until',
        ]);

        $data = [
            'location_id' => $request->location_id,
            'open_time' => $request->open_time,
            'ontime_until' => $request->ontime_until,
            'close_time' => $request->close_time,
            'updated_at' => now(),
        ];

        $exists = DB::table('morning_attendance_settings')
            ->where('id', 1)
            ->exists();

        if ($exists) {
            DB::table('morning_attendance_settings')
                ->where('id', 1)
                ->update($data);
        } else {
            $data['id'] = 1;
            $data['is_open'] = 0;
            $data['created_at'] = now();

            DB::table('morning_attendance_settings')->insert($data);
        }

        return back()->with(
            'success',
            'Pengaturan absensi pagi berhasil disimpan!'
        );
    }

    public function toggleMorningAttendance()
    {
        $settings = DB::table('morning_attendance_settings')
            ->where('id', 1)
            ->first();

        if (!$settings) {
            return back()->with(
                'error',
                'Simpan pengaturan absensi terlebih dahulu!'
            );
        }

        if (!$settings->location_id) {
            return back()->with(
                'error',
                'Pilih lokasi absensi terlebih dahulu!'
            );
        }

        $newStatus = !$settings->is_open;

        DB::table('morning_attendance_settings')
            ->where('id', 1)
            ->update([
                'is_open' => $newStatus,
                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            $newStatus
                ? 'Absensi pagi berhasil dibuka!'
                : 'Absensi pagi berhasil ditutup!'
        );
    }
}
