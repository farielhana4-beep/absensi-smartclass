<?php

namespace App\Services\Attendance;

use App\Enums\AttendanceStatus;
use App\Enums\UserStatus;
use App\Models\Attendance;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\ValidationException;

class QrAttendanceService
{
    public function resolveStudent(string $token): User
    {
        $studentId = $this->decryptStudentIdentifier($token);

        $student = User::query()
            ->with('schoolClass')
            ->whereKey($studentId)
            ->first();

        if (! $student) {
            throw ValidationException::withMessages([
                'token' => 'Siswa tidak ditemukan.',
            ]);
        }

        if (! $student->isStudent()) {
            throw ValidationException::withMessages([
                'token' => 'QR ini bukan milik siswa.',
            ]);
        }

        if ($student->status !== UserStatus::Active) {
            throw ValidationException::withMessages([
                'token' => 'Akun siswa belum aktif.',
            ]);
        }

        if ($student->qr_token && ! hash_equals($student->qr_token, $token)) {
            throw ValidationException::withMessages([
                'token' => 'QR code tidak valid atau sudah diganti.',
            ]);
        }

        return $student;
    }

    public function recordPresent(User $student): Attendance
    {
        if ($this->alreadyMarkedToday($student)) {
            throw ValidationException::withMessages([
                'token' => 'Absensi sudah tercatat untuk hari ini.',
            ]);
        }

        try {
            $timestamp = now();

            return Attendance::query()->create([
                'user_id' => $student->id,
                'date' => $timestamp->toDateString(),
                'time' => $timestamp->format('H:i:s'),
                'status' => $this->determineStatus($timestamp)->value,
                'source' => 'qr',
            ]);
        } catch (QueryException $exception) {
            if ($this->looksLikeDuplicateAttendance($exception)) {
                throw ValidationException::withMessages([
                    'token' => 'Absensi sudah tercatat untuk hari ini.',
                ]);
            }

            throw $exception;
        }
    }

    public function alreadyMarkedToday(User $student): bool
    {
        return Attendance::query()
            ->where('user_id', $student->id)
            ->whereDate('date', today())
            ->exists();
    }

    public function buildQrToken(User $student): string
    {
        return $student->ensureQrToken();
    }

    public function dailyAttendanceStats(): array
    {
        $attendedToday = Attendance::query()
            ->whereDate('date', today())
            ->distinct()
            ->count('user_id');

        $activeStudents = User::query()
            ->where('role', 'siswa')
            ->where('status', UserStatus::Active->value)
            ->count();

        return [
            'alreadyAttended' => $attendedToday,
            'notAttendedYet' => max($activeStudents - $attendedToday, 0),
            'activeStudents' => $activeStudents,
        ];
    }

    private function decryptStudentIdentifier(string $token): int
    {
        try {
            $studentId = (int) Crypt::decryptString($token);

            if ($studentId < 1) {
                throw new DecryptException('Invalid student identifier.');
            }

            return $studentId;
        } catch (DecryptException) {
            throw ValidationException::withMessages([
                'token' => 'QR code tidak valid atau sudah kedaluwarsa.',
            ]);
        }
    }

    private function determineStatus(CarbonInterface $timestamp): AttendanceStatus
    {
        $cutoff = config('attendance.late_cutoff', '07:30');
        $lateThreshold = today()->setTimeFromTimeString($cutoff);

        return $timestamp->greaterThan($lateThreshold)
            ? AttendanceStatus::Late
            : AttendanceStatus::Present;
    }

    private function looksLikeDuplicateAttendance(QueryException $exception): bool
    {
        $message = strtolower($exception->getMessage());

        return str_contains($message, 'unique') || str_contains($message, 'constraint') || str_contains($message, 'duplicate');
    }
}
