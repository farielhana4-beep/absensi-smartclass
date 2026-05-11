@php
    $navigation = [
        ['label' => 'Dashboard', 'href' => route('superadmin.dashboard'), 'icon' => 'layout-dashboard', 'active' => request()->routeIs('superadmin.dashboard')],
        ['label' => 'Approval Akun', 'href' => route('superadmin.approvals'), 'icon' => 'shield-check', 'active' => request()->routeIs('superadmin.approvals')],
        ['label' => 'Manage Users', 'href' => route('superadmin.users'), 'icon' => 'users', 'active' => request()->routeIs('superadmin.users')],
        ['label' => 'Manage Classes', 'href' => route('superadmin.classes'), 'icon' => 'school', 'active' => request()->routeIs('superadmin.classes')],
        ['label' => 'Monitoring Absensi', 'href' => route('superadmin.attendance'), 'icon' => 'activity', 'active' => request()->routeIs('superadmin.attendance')],
    ];
@endphp

<x-app-layout title="Monitoring Absensi" :navigation="$navigation" subtitle="Filter data absensi berdasarkan tanggal">
    <x-ui.card class="p-6">
        <form method="GET" action="{{ route('superadmin.attendance') }}" class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end">
            <div class="flex-1">
                <x-ui.input name="date" type="date" label="Pilih tanggal" :value="$date->toDateString()" />
            </div>
            <x-ui.button type="submit">
                <x-icon name="search" class="h-4 w-4" />
                Filter
            </x-ui.button>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="text-xs uppercase tracking-[0.16em] text-slate-400">
                    <tr>
                        <th class="py-3 pr-4">Nama</th>
                        <th class="py-3 pr-4">Role</th>
                        <th class="py-3 pr-4">Kelas</th>
                        <th class="py-3 pr-4">Jam</th>
                        <th class="py-3 pr-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($records as $record)
                        <tr>
                            <td class="py-4 pr-4 font-medium text-slate-900 dark:text-white">{{ $record->user->name }}</td>
                            <td class="py-4 pr-4 text-slate-600 dark:text-slate-300">{{ $record->user->role->label() }}</td>
                            <td class="py-4 pr-4 text-slate-600 dark:text-slate-300">{{ $record->user->schoolClass?->name ?? '-' }}</td>
                            <td class="py-4 pr-4 text-slate-600 dark:text-slate-300">{{ $record->time }}</td>
                            <td class="py-4 pr-4">
                                <x-ui.badge :variant="$record->status->badge()">{{ $record->status->label() }}</x-ui.badge>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-500 dark:text-slate-400">Tidak ada data absensi pada tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
</x-app-layout>
