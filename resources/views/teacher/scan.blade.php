@php
    $navigation = [
        ['label' => 'Dashboard', 'href' => route('teacher.dashboard'), 'icon' => 'layout-dashboard', 'active' => request()->routeIs('teacher.dashboard')],
        ['label' => 'Scan Absensi', 'href' => route('teacher.scan'), 'icon' => 'scan-line', 'active' => request()->routeIs('teacher.scan')],
    ];
@endphp

<x-app-layout title="Scan Absensi" :navigation="$navigation" subtitle="Masukkan token QR siswa untuk mencatat kehadiran">
    <div class="grid gap-6 xl:grid-cols-[0.95fr_1.05fr]">
        <x-ui.card class="p-6" data-qr-scanner data-scan-url="{{ route('teacher.scan.store') }}">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Webcam Scanner</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Gunakan kamera laptop atau webcam untuk scan realtime.</p>
                </div>
                <x-ui.badge variant="info" data-scanner-status>Live</x-ui.badge>
            </div>

            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                <x-ui.button type="button" variant="primary" data-scanner-toggle class="w-full justify-center">
                    <x-icon name="play" class="h-4 w-4" />
                    <span data-scanner-toggle-label>Start Kamera</span>
                </x-ui.button>
                <x-ui.button type="button" variant="secondary" data-scanner-restart class="w-full justify-center">
                    <x-icon name="scan-line" class="h-4 w-4" />
                    Restart Kamera
                </x-ui.button>
            </div>

            <div class="mt-5 overflow-hidden rounded-3xl border border-slate-200 bg-slate-950 p-3 dark:border-slate-800">
                <div class="rounded-2xl bg-white p-3 dark:bg-slate-900">
                    <div id="qr-reader" class="w-full min-h-[320px]"></div>
                </div>
            </div>

            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                <x-ui.button href="{{ route('student.qr') }}" variant="outline" class="justify-center">
                    <x-icon name="qrcode" class="h-4 w-4" />
                    Lihat QR Siswa
                </x-ui.button>
                <x-ui.badge variant="default" class="justify-center sm:justify-start">
                    Ready untuk scan realtime
                </x-ui.badge>
            </div>

            <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300">
                Scanner berhenti sementara setelah QR terbaca agar tidak terjadi pemindaian ganda. Gunakan tombol start/stop untuk menghemat baterai di mobile.
            </div>
        </x-ui.card>

        <x-ui.card class="p-6">
            <div class="mb-4">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Realtime Attendance</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Data terbaru akan langsung muncul di sini.</p>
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
