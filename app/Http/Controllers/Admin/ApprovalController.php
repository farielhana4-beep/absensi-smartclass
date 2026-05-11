<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Attendance\QrAttendanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ApprovalController extends Controller
{
    public function index(): View
    {
        return view('admin.users.approvals', [
            'pendingUsers' => User::query()
                ->where('status', UserStatus::Pending->value)
                ->with('schoolClass')
                ->latest()
                ->get(),
        ]);
    }

    public function approve(User $user, QrAttendanceService $service): RedirectResponse
    {
        $user->update([
            'status' => UserStatus::Active->value,
            'email_verified_at' => now(),
        ]);

        if ($user->isStudent()) {
            $service->buildQrToken($user->refresh());
        }

        return back()->with('status', 'Akun berhasil di-approve dan QR code siap dipakai.');
    }

    public function reject(User $user): RedirectResponse
    {
        $user->update([
            'status' => UserStatus::Rejected->value,
        ]);

        return back()->with('status', 'Akun berhasil ditolak.');
    }
}
