@php
    $navigation = [
        ['label' => 'Dashboard', 'href' => route('student.dashboard'), 'icon' => 'layout-dashboard', 'active' => request()->routeIs('student.dashboard')],
        ['label' => 'My QR Code', 'href' => route('student.qr'), 'icon' => 'qrcode', 'active' => request()->routeIs('student.qr')],
        ['label' => 'Attendance History', 'href' => route('student.history'), 'icon' => 'calendar-days', 'active' => request()->routeIs('student.history')],
    ];
@endphp

<x-app-layout title="Student Dashboard" :navigation="$navigation" subtitle="Lihat QR code pribadi dan riwayat absensi">
    <div class="app-grid">
        <x-ui.card class="metric-card p-5">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total Kehadiran</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white">{{ $attendanceCount }}</p>
        </x-ui.card>
        <x-ui.card class="metric-card p-5">
            <p class="text-sm text-slate-500 dark:text-slate-400">Hadir</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white">{{ $presentCount }}</p>
        </x-ui.card>
        <x-ui.card class="metric-card p-5">
            <p class="text-sm text-slate-500 dark:text-slate-400">Kelas</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white">{{ $user->schoolClass?->name ?? '-' }}</p>
        </x-ui.card>
        <x-ui.card class="metric-card p-5">
            <p class="text-sm text-slate-500 dark:text-slate-400">Status Akun</p>
            <x-ui.badge :variant="$user->status->badge()" class="mt-3">{{ $user->status->label() }}</x-ui.badge>
        </x-ui.card>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[0.8fr_1.2fr]">
        <x-ui.card class="p-6">
            <div class="mb-4">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">My QR Code</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Tunjukkan QR code ini saat absensi di sekolah.</p>
            </div>

            <x-attendance.qr-code :token="$token" :student-name="$user->name" description="QR aktif Anda akan dipakai setiap kali absensi di sekolah." />

            <div class="mt-4 space-y-2 text-sm text-slate-600 dark:text-slate-300">
                <p><span class="font-medium text-slate-900 dark:text-white">Nama:</span> {{ $user->name }}</p>
                <p><span class="font-medium text-slate-900 dark:text-white">NIS:</span> {{ $user->nis ?? '-' }}</p>
                <p><span class="font-medium text-slate-900 dark:text-white">Kelas:</span> {{ $user->schoolClass?->name ?? '-' }}</p>
            </div>
        </x-ui.card>

        <x-ui.card class="p-6">
            <div class="mb-4">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Attendance History Preview</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Ringkasan absensi terbaru Anda.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="text-xs uppercase tracking-[0.16em] text-slate-400">
                        <tr>
                            <th class="py-3 pr-4">Tanggal</th>
                            <th class="py-3 pr-4">Jam</th>
                            <th class="py-3 pr-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @forelse($recentAttendance as $record)
                            <tr>
                                <td class="py-4 pr-4 font-medium text-slate-900 dark:text-white">{{ $record->date->format('d M Y') }}</td>
                                <td class="py-4 pr-4 text-slate-600 dark:text-slate-300">{{ $record->time }}</td>
                                <td class="py-4 pr-4">
                                    <x-ui.badge :variant="$record->status->badge()">{{ $record->status->label() }}</x-ui.badge>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-8 text-center text-slate-500 dark:text-slate-400">Belum ada riwayat absensi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
