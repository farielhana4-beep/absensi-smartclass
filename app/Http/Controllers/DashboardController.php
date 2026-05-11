<?php

namespace App\Http\Controllers;

use App\Enums\AttendanceStatus;
use App\Enums\UserStatus;
use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\Attendance\QrAttendanceService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function superadmin(): View
    {
        return view('dashboard.superadmin', [
            'pendingUsers' => User::query()->where('status', UserStatus::Pending->value)->count(),
            'activeUsers' => User::query()->where('status', UserStatus::Active->value)->count(),
            'classes' => SchoolClass::query()->count(),
            'todayAttendance' => Attendance::query()->whereDate('date', today())->count(),
            'recentUsers' => User::query()->with('schoolClass')->latest()->limit(5)->get(),
            'recentAttendance' => Attendance::query()->with('user.schoolClass')->latest('date')->latest('time')->limit(8)->get(),
        ]);
    }

    public function teacher(QrAttendanceService $service): View
    {
        $stats = $service->dailyAttendanceStats();

        return view('dashboard.teacher', [
            'presentToday' => Attendance::query()->whereDate('date', today())->where('status', AttendanceStatus::Present->value)->count(),
            'lateToday' => Attendance::query()->whereDate('date', today())->where('status', AttendanceStatus::Late->value)->count(),
            'alreadyAttended' => $stats['alreadyAttended'],
            'notAttendedYet' => $stats['notAttendedYet'],
            'recentAttendance' => Attendance::query()->with('user.schoolClass')->latest('date')->latest('time')->limit(10)->get(),
        ]);
    }

    public function student(QrAttendanceService $service): View
    {
        $user = auth()->user();

        return view('dashboard.student', [
            'user' => $user,
            'token' => $service->buildQrToken($user),
            'attendanceCount' => Attendance::query()->where('user_id', $user->id)->count(),
            'presentCount' => Attendance::query()->where('user_id', $user->id)->where('status', AttendanceStatus::Present->value)->count(),
            'recentAttendance' => Attendance::query()->where('user_id', $user->id)->latest('date')->latest('time')->limit(8)->get(),
        ]);
    }
}
