<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Services\Attendance\QrAttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(QrAttendanceService $service): View
    {
        $stats = $service->dailyAttendanceStats();

        return view('teacher.scan', [
            'alreadyAttended' => $stats['alreadyAttended'],
            'notAttendedYet' => $stats['notAttendedYet'],
            'recentAttendance' => Attendance::query()
                ->with('user.schoolClass')
                ->latest('date')
                ->latest('time')
                ->limit(10)
                ->get(),
        ]);
    }

    public function store(Request $request, QrAttendanceService $service): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
        ]);

        $student = $service->resolveStudent($validated['token']);
        $attendance = $service->recordPresent($student);

        $payload = [
            'message' => "Absensi {$student->name} berhasil dicatat.",
            'attendance' => $this->formatAttendance($attendance->loadMissing('user.schoolClass')),
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'toast' => [
                    'variant' => 'success',
                    'title' => 'Absensi tersimpan',
                    'message' => $payload['message'],
                ],
                'payload' => $payload,
            ]);
        }

        return back()->with('toast', [
            'variant' => 'success',
            'title' => 'Absensi tersimpan',
            'message' => $payload['message'],
        ]);
    }

    public function latest(QrAttendanceService $service): JsonResponse
    {
        $stats = $service->dailyAttendanceStats();
        $records = Attendance::query()
            ->with('user.schoolClass')
            ->latest('date')
            ->latest('time')
            ->limit(10)
            ->get()
            ->map(fn (Attendance $attendance) => $this->formatAttendance($attendance))
            ->values();

        return response()->json([
            'presentToday' => Attendance::query()
                ->whereDate('date', today())
                ->where('status', 'present')
                ->count(),
            'lateToday' => Attendance::query()
                ->whereDate('date', today())
                ->where('status', 'late')
                ->count(),
            'alreadyAttended' => $stats['alreadyAttended'],
            'notAttendedYet' => $stats['notAttendedYet'],
            'recentAttendance' => $records,
        ]);
    }

    private function formatAttendance(Attendance $attendance): array
    {
        return [
            'id' => $attendance->id,
            'name' => $attendance->user->name,
            'class' => $attendance->user->schoolClass?->name,
            'date' => $attendance->date?->format('d M Y'),
            'time' => $attendance->time,
            'status' => $attendance->status->value,
            'statusLabel' => $attendance->status->label(),
            'statusClass' => $attendance->status->badge(),
        ];
    }
}
