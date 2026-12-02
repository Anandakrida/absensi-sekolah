<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\TeacherMiddleware;
use App\Http\Middleware\StudentMiddleware;


// ==========================================
// LOGIN
// ==========================================

Route::get('/', [AuthController::class, 'showLogin'])
    ->name('login');

Route::get('/login', [AuthController::class, 'showLogin']);

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');


// ==========================================
// ROUTE SETELAH LOGIN
// ==========================================

Route::middleware(['auth'])->group(function () {

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // ======================================
    // KHUSUS ADMIN
    // ======================================

    Route::middleware([AdminMiddleware::class])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // DASHBOARD
            Route::get('/dashboard', [AdminController::class, 'dashboard'])
                ->name('dashboard');

            // DATA KELAS
            Route::get('/classes', [AdminController::class, 'classes'])
                ->name('classes');

            Route::post('/classes', [AdminController::class, 'storeClass'])
                ->name('classes.store');

            Route::put('/classes/{id}', [AdminController::class, 'updateClass'])
                ->name('classes.update');

            Route::delete('/classes/{id}', [AdminController::class, 'deleteClass'])
                ->name('classes.delete');

            // DATA SISWA
            Route::get('/students', [AdminController::class, 'students'])
                ->name('students');

            Route::post('/students', [AdminController::class, 'storeStudent'])
                ->name('students.store');

            Route::put('/students/{id}', [AdminController::class, 'updateStudent'])
                ->name('students.update');

            Route::delete('/students/{id}', [AdminController::class, 'deleteStudent'])
                ->name('students.delete');

            // DATA GURU
            Route::get('/teachers', [AdminController::class, 'teachers'])
                ->name('teachers');

            Route::post('/teachers', [AdminController::class, 'storeTeacher'])
                ->name('teachers.store');

            Route::put('/teachers/{id}', [AdminController::class, 'updateTeacher'])
                ->name('teachers.update');

            Route::delete('/teachers/{id}', [AdminController::class, 'deleteTeacher'])
                ->name('teachers.delete');

            // DATA ABSENSI
            Route::get('/attendances', [AdminController::class, 'attendances'])
                ->name('attendances');

            // PENGATURAN ABSENSI PAGI
            Route::get('/morning-attendance', [AdminController::class, 'morningAttendance'])
                ->name('morning-attendance');

            Route::post('/morning-attendance/settings', [AdminController::class, 'saveMorningAttendanceSettings'])
                ->name('morning-attendance.settings');

            Route::post('/morning-attendance/toggle', [AdminController::class, 'toggleMorningAttendance'])
                ->name('morning-attendance.toggle');

            // LOKASI SEKOLAH
            Route::get('/locations', [AdminController::class, 'locations'])
                ->name('locations');

            Route::post('/locations', [AdminController::class, 'storeLocation'])
                ->name('locations.store');

            Route::put('/locations/{id}', [AdminController::class, 'updateLocation'])
                ->name('locations.update');

            Route::delete('/locations/{id}', [AdminController::class, 'deleteLocation'])
                ->name('locations.delete');

            // LAPORAN
            Route::get('/reports', [AdminController::class, 'reports'])
                ->name('reports');

            // MANAJEMEN AKUN
            Route::get('/accounts', [AdminController::class, 'accounts'])
                ->name('accounts');

            Route::patch('/accounts/{id}/status', [AdminController::class, 'updateAccountStatus'])
                ->name('accounts.status');

            Route::put('/accounts/{id}/password', [AdminController::class, 'updateAccountPassword'])
                ->name('accounts.password');
        });


    // ======================================
    // KHUSUS GURU
    // ======================================

    Route::middleware([TeacherMiddleware::class])
        ->prefix('guru')
        ->name('guru.')
        ->group(function () {

            // DASHBOARD GURU
            Route::get('/dashboard', [TeacherController::class, 'dashboard'])
                ->name('dashboard');

            // SESI ABSENSI
            Route::get('/sessions', [TeacherController::class, 'sessions'])
                ->name('sessions');

            Route::post('/sessions', [TeacherController::class, 'storeSession'])
                ->name('sessions.store');

            Route::put('/sessions/{id}/close', [TeacherController::class, 'closeSession'])
                ->name('sessions.close');

            Route::delete('/sessions/{id}', [TeacherController::class, 'deleteSession'])
                ->name('sessions.delete');

            // QR CODE
            Route::get('/qr', [TeacherController::class, 'qrCodes'])
                ->name('qr');

            Route::post('/qr/generate', [TeacherController::class, 'generateQR'])
                ->name('qr.generate');

            // ABSENSI PAGI
            Route::get('/absen-pagi', [TeacherController::class, 'morningAttendance'])
                ->name('absen-pagi');

            // REKAP ABSENSI
            Route::get('/rekap', [TeacherController::class, 'rekap'])
                ->name('rekap');

            Route::put('/rekap/{studentId}', [TeacherController::class, 'updateRekap'])
                ->name('rekap.update');
        });


    // ======================================
    // KHUSUS SISWA
    // ======================================

    Route::middleware([StudentMiddleware::class])
        ->prefix('siswa')
        ->name('siswa.')
        ->group(function () {

            // DASHBOARD SISWA
            Route::get('/dashboard', [StudentController::class, 'dashboard'])
                ->name('dashboard');

            // SCAN QR
            Route::post('/scan-qr', [StudentController::class, 'scanQR'])
                ->name('scan');

            // ABSENSI FOTO PAGI
            Route::post('/absensi-foto', [StudentController::class, 'attendancePhoto'])
                ->name('attendance.photo');
        });

});
