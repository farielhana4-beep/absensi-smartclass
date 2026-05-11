@php
    $navigation = [
        ['label' => 'Dashboard', 'href' => route('superadmin.dashboard'), 'icon' => 'layout-dashboard', 'active' => request()->routeIs('superadmin.dashboard')],
        ['label' => 'Approval Akun', 'href' => route('superadmin.approvals'), 'icon' => 'shield-check', 'active' => request()->routeIs('superadmin.approvals')],
        ['label' => 'Manage Users', 'href' => route('superadmin.users'), 'icon' => 'users', 'active' => request()->routeIs('superadmin.users')],
        ['label' => 'Manage Classes', 'href' => route('superadmin.classes'), 'icon' => 'school', 'active' => request()->routeIs('superadmin.classes')],
        ['label' => 'Monitoring Absensi', 'href' => route('superadmin.attendance'), 'icon' => 'activity', 'active' => request()->routeIs('superadmin.attendance')],
    ];
@endphp

<x-app-layout title="Superadmin Dashboard" :navigation="$navigation" subtitle="Kontrol akun, kelas, dan absensi sekolah dari satu panel">
    <div class="app-grid">
        <x-ui.card class="metric-card p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Pending Accounts</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white">{{ $pendingUsers }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300">
                    <x-icon name="shield-check" class="h-6 w-6" />
                </div>
            </div>
        </x-ui.card>

        <x-ui.card class="metric-card p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Active Users</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white">{{ $activeUsers }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300">
                    <x-icon name="users" class="h-6 w-6" />
                </div>
            </div>
        </x-ui.card>

        <x-ui.card class="metric-card p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Classes</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white">{{ $classes }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-50 text-sky-700 dark:bg-sky-950/40 dark:text-sky-300">
                    <x-icon name="school" class="h-6 w-6" />
                </div>
            </div>
        </x-ui.card>

        <x-ui.card class="metric-card p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Absensi Hari Ini</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white">{{ $todayAttendance }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200">
                    <x-icon name="activity" class="h-6 w-6" />
                </div>
            </div>
        </x-ui.card>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <x-ui.card class="p-6">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Recent Attendance</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Update monitoring absensi terbaru.</p>
                </div>
                <x-ui.badge variant="info">Realtime</x-ui.badge>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="text-xs uppercase tracking-[0.16em] text-slate-400">
                        <tr>
                            <th class="py-3 pr-4">Nama</th>
                            <th class="py-3 pr-4">Kelas</th>
                            <th class="py-3 pr-4">Tanggal</th>
                            <th class="py-3 pr-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @forelse($recentAttendance as $record)
                            <tr>
                                <td class="py-4 pr-4 font-medium text-slate-900 dark:text-white">{{ $record->user->name }}</td>
                                <td class="py-4 pr-4 text-slate-600 dark:text-slate-300">{{ $record->user->schoolClass?->name ?? '-' }}</td>
                                <td class="py-4 pr-4 text-slate-600 dark:text-slate-300">{{ $record->date->format('d M Y') }} - {{ $record->time }}</td>
                                <td class="py-4 pr-4">
                                    <x-ui.badge :variant="$record->status->badge()">
                                        {{ $record->status->label() }}
                                    </x-ui.badge>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-slate-500 dark:text-slate-400">Belum ada data absensi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        <x-ui.card class="p-6">
            <div class="mb-4">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Latest Accounts</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Pantau akun baru dan aktivitas registrasi.</p>
            </div>

            <div class="space-y-4">
                @forelse($recentUsers as $account)
                    <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="font-medium text-slate-900 dark:text-white">{{ $account->name }}</p>
                                <p class="text-sm text-slate-500 dark:text-slate-400">{{ $account->email }}</p>
                            </div>
                            <x-ui.badge :variant="$account->status->badge()">{{ $account->status->label() }}</x-ui.badge>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 dark:text-slate-400">Tidak ada akun terbaru.</p>
                @endforelse
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
