<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $date = $request->date('date') ?? today();

        return view('admin.attendance.index', [
            'date' => $date,
            'records' => Attendance::query()
                ->with(['user.schoolClass'])
                ->whereDate('date', $date)
                ->latest('time')
                ->get(),
        ]);
    }
}
