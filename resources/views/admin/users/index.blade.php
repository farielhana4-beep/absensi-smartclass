@php
    $navigation = [
        ['label' => 'Dashboard', 'href' => route('superadmin.dashboard'), 'icon' => 'layout-dashboard', 'active' => request()->routeIs('superadmin.dashboard')],
        ['label' => 'Approval Akun', 'href' => route('superadmin.approvals'), 'icon' => 'shield-check', 'active' => request()->routeIs('superadmin.approvals')],
        ['label' => 'Manage Users', 'href' => route('superadmin.users'), 'icon' => 'users', 'active' => request()->routeIs('superadmin.users')],
        ['label' => 'Manage Classes', 'href' => route('superadmin.classes'), 'icon' => 'school', 'active' => request()->routeIs('superadmin.classes')],
        ['label' => 'Monitoring Absensi', 'href' => route('superadmin.attendance'), 'icon' => 'activity', 'active' => request()->routeIs('superadmin.attendance')],
    ];
@endphp

<x-app-layout title="Manage Users" :navigation="$navigation" subtitle="Daftar semua user beserta role, status, dan identitas">
    <x-ui.card class="p-6">
        <div class="mb-4">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Semua Users</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">Superadmin, guru, dan siswa tampil dalam satu tabel.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="text-xs uppercase tracking-[0.16em] text-slate-400">
                    <tr>
                        <th class="py-3 pr-4">Nama</th>
                        <th class="py-3 pr-4">Email</th>
                        <th class="py-3 pr-4">Role</th>
                        <th class="py-3 pr-4">Status</th>
                        <th class="py-3 pr-4">Identitas</th>
                        <th class="py-3 pr-4">Kelas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($users as $user)
                        <tr>
                            <td class="py-4 pr-4 font-medium text-slate-900 dark:text-white">{{ $user->name }}</td>
                            <td class="py-4 pr-4 text-slate-600 dark:text-slate-300">{{ $user->email }}</td>
                            <td class="py-4 pr-4">
                                <x-ui.badge :variant="$user->role->badge()">{{ $user->role->label() }}</x-ui.badge>
                            </td>
                            <td class="py-4 pr-4">
                                <x-ui.badge :variant="$user->status->badge()">{{ $user->status->label() }}</x-ui.badge>
                            </td>
                            <td class="py-4 pr-4 text-slate-600 dark:text-slate-300">{{ $user->displayIdentifier() }}</td>
                            <td class="py-4 pr-4 text-slate-600 dark:text-slate-300">{{ $user->schoolClass?->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-500 dark:text-slate-400">Belum ada user.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
</x-app-layout>
