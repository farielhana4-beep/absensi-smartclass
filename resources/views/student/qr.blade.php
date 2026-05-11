@php
    $navigation = [
        ['label' => 'Dashboard', 'href' => route('student.dashboard'), 'icon' => 'layout-dashboard', 'active' => request()->routeIs('student.dashboard')],
        ['label' => 'My QR Code', 'href' => route('student.qr'), 'icon' => 'qrcode', 'active' => request()->routeIs('student.qr')],
        ['label' => 'Attendance History', 'href' => route('student.history'), 'icon' => 'calendar-days', 'active' => request()->routeIs('student.history')],
    ];
@endphp

<x-app-layout title="My QR Code" :navigation="$navigation" subtitle="QR code pribadi untuk absensi di sekolah">
    <x-ui.card class="p-6">
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">{{ $user->name }}</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">Tunjukkan QR code berikut kepada guru saat absensi.</p>
        </div>

        <div class="grid gap-6 xl:grid-cols-[0.9fr_1.1fr]">
            <x-attendance.qr-code :token="$token" :student-name="$user->name" description="QR unik terenkripsi untuk akun siswa aktif Anda." />

            <div class="space-y-4">
                <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Identity</p>
                    <div class="mt-3 space-y-2 text-sm text-slate-600 dark:text-slate-300">
                        <p><span class="font-medium text-slate-900 dark:text-white">Nama:</span> {{ $user->name }}</p>
                        <p><span class="font-medium text-slate-900 dark:text-white">NIS:</span> {{ $user->nis ?? '-' }}</p>
                        <p><span class="font-medium text-slate-900 dark:text-white">Kelas:</span> {{ $user->schoolClass?->name ?? '-' }}</p>
                        <p><span class="font-medium text-slate-900 dark:text-white">Status:</span> {{ $user->status->label() }}</p>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300">
                    Token QR ini terenkripsi dan unik untuk akun siswa Anda.
                </div>
            </div>
        </div>
    </x-ui.card>
</x-app-layout>
