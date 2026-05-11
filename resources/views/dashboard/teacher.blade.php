@php
    $navigation = [
        ['label' => 'Dashboard', 'href' => route('teacher.dashboard'), 'icon' => 'layout-dashboard', 'active' => request()->routeIs('teacher.dashboard')],
        ['label' => 'Scan Absensi', 'href' => route('teacher.scan'), 'icon' => 'scan-line', 'active' => request()->routeIs('teacher.scan')],
    ];
@endphp

<x-app-layout title="Guru Dashboard" :navigation="$navigation" subtitle="Scan QR siswa dan pantau absensi secara langsung">
    <div class="app-grid">
        <x-ui.card class="metric-card p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Hadir Hari Ini</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white" data-realtime-present>{{ $presentToday }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300">
                    <x-icon name="badge-check" class="h-6 w-6" />
                </div>
            </div>
        </x-ui.card>

        <x-ui.card class="metric-card p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Terlambat</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white" data-realtime-late>{{ $lateToday }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300">
                    <x-icon name="clock-3" class="h-6 w-6" />
                </div>
            </div>
        </x-ui.card>

        <x-ui.card class="metric-card p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Sudah Hadir</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white" data-realtime-attended>{{ $alreadyAttended }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-50 text-sky-700 dark:bg-sky-950/40 dark:text-sky-300">
                    <x-icon name="badge-check" class="h-6 w-6" />
                </div>
            </div>
        </x-ui.card>

        <x-ui.card class="metric-card p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Belum Hadir</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white" data-realtime-pending>{{ $notAttendedYet }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200">
                    <x-icon name="users" class="h-6 w-6" />
                </div>
            </div>
        </x-ui.card>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[0.9fr_1.1fr]">
        <x-ui.card class="p-6">
            <div class="mb-4">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Scan QR Absensi</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Buka scanner webcam untuk absensi realtime tanpa input manual.</p>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <x-ui.button href="{{ route('teacher.scan') }}" class="w-full justify-center">
                    <x-icon name="scan-line" class="h-4 w-4" />
                    Buka Scanner Webcam
                </x-ui.button>
                <x-ui.button href="{{ route('student.qr') }}" variant="outline" class="w-full justify-center">
                    <x-icon name="qrcode" class="h-4 w-4" />
                    Lihat QR Siswa
                </x-ui.button>
            </div>
        </x-ui.card>

        <x-ui.card class="p-6">
            <div class="mb-4">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Realtime Attendance</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Daftar absensi terbaru yang masuk ke sistem.</p>
            </div>

            <div class="mb-4 grid gap-3 sm:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-900">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Sudah Hadir</p>
                    <p class="mt-2 text-2xl font-semibold text-slate-900 dark:text-white" data-realtime-attended-count>{{ $alreadyAttended }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-900">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Belum Hadir</p>
                    <p class="mt-2 text-2xl font-semibold text-slate-900 dark:text-white" data-realtime-pending-count>{{ $notAttendedYet }}</p>
                </div>
            </div>

            <div class="space-y-3" data-attendance-feed data-feed-url="{{ route('teacher.attendance.latest') }}">
                @forelse($recentAttendance as $record)
                    <div class="flex items-center justify-between gap-4 rounded-2xl border border-slate-200 p-4 dark:border-slate-800" data-attendance-row>
                        <div>
                            <p class="font-medium text-slate-900 dark:text-white">{{ $record->user->name }}</p>
                            <p class="text-sm text-slate-500 dark:text-slate-400">{{ $record->user->schoolClass?->name ?? '-' }} - {{ $record->date->format('d M Y') }} {{ $record->time }}</p>
                        </div>
                        <x-ui.badge :variant="$record->status->badge()">{{ $record->status->label() }}</x-ui.badge>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 dark:text-slate-400" data-empty-state>Belum ada data scan terbaru.</p>
                @endforelse
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
