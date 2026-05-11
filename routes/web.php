<?php

use App\Http\Controllers\Admin\ApprovalController;
use App\Http\Controllers\Admin\AttendanceController as AdminAttendanceController;
use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Student\AttendanceController as StudentAttendanceController;
use App\Http\Controllers\Teacher\AttendanceController as TeacherAttendanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return match (auth()->user()->role->value ?? (string) auth()->user()->role) {
            'superadmin' => redirect()->route('superadmin.dashboard'),
            'guru' => redirect()->route('teacher.dashboard'),
            'siswa' => redirect()->route('student.dashboard'),
            default => redirect()->route('login'),
        };
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/register/siswa', [AuthController::class, 'showStudentRegister'])->name('register.student');
    Route::post('/register/siswa', [AuthController::class, 'registerStudent'])->name('register.student.store');

    Route::get('/register/guru', [AuthController::class, 'showTeacherRegister'])->name('register.teacher');
    Route::post('/register/guru', [AuthController::class, 'registerTeacher'])->name('register.teacher.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route(match (auth()->user()->role->value ?? (string) auth()->user()->role) {
            'superadmin' => 'superadmin.dashboard',
            'guru' => 'teacher.dashboard',
            'siswa' => 'student.dashboard',
            default => 'login',
        });
    })->name('dashboard');

    Route::prefix('superadmin')
        ->name('superadmin.')
        ->middleware('role:superadmin')
        ->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'superadmin'])->name('dashboard');
            Route::get('/approvals', [ApprovalController::class, 'index'])->name('approvals');
            Route::post('/approvals/{user}/approve', [ApprovalController::class, 'approve'])->name('approvals.approve');
            Route::post('/approvals/{user}/reject', [ApprovalController::class, 'reject'])->name('approvals.reject');
            Route::get('/users', [UserController::class, 'index'])->name('users');
            Route::get('/classes', [ClassController::class, 'index'])->name('classes');
            Route::post('/classes', [ClassController::class, 'store'])->name('classes.store');
            Route::put('/classes/{class}', [ClassController::class, 'update'])->name('classes.update');
            Route::delete('/classes/{class}', [ClassController::class, 'destroy'])->name('classes.destroy');
            Route::get('/attendance', [AdminAttendanceController::class, 'index'])->name('attendance');
        });

    Route::prefix('guru')
        ->name('teacher.')
        ->middleware('role:guru')
        ->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'teacher'])->name('dashboard');
            Route::get('/scan-absensi', [TeacherAttendanceController::class, 'index'])->name('scan');
            Route::post('/scan-absensi', [TeacherAttendanceController::class, 'store'])->name('scan.store');
            Route::get('/attendance/latest', [TeacherAttendanceController::class, 'latest'])->name('attendance.latest');
        });

    Route::prefix('siswa')
        ->name('student.')
        ->middleware('role:siswa')
        ->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'student'])->name('dashboard');
            Route::get('/qr-code', [StudentAttendanceController::class, 'qr'])->name('qr');
            Route::get('/riwayat-absensi', [StudentAttendanceController::class, 'history'])->name('history');
        });
});
