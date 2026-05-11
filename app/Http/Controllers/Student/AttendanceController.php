<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Services\Attendance\QrAttendanceService;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function qr(QrAttendanceService $service): View
    {
        $user = auth()->user()->loadMissing('schoolClass');

        return view('student.qr', [
            'user' => $user,
            'token' => $service->buildQrToken($user),
        ]);
    }

    public function history(): View
    {
        $user = auth()->user();

        return view('student.history', [
            'records' => Attendance::query()
                ->where('user_id', $user->id)
                ->latest('date')
                ->latest('time')
                ->paginate(10),
        ]);
    }
}
