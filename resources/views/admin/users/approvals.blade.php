@php
    $navigation = [
        ['label' => 'Dashboard', 'href' => route('superadmin.dashboard'), 'icon' => 'layout-dashboard', 'active' => request()->routeIs('superadmin.dashboard')],
        ['label' => 'Approval Akun', 'href' => route('superadmin.approvals'), 'icon' => 'shield-check', 'active' => request()->routeIs('superadmin.approvals')],
        ['label' => 'Manage Users', 'href' => route('superadmin.users'), 'icon' => 'users', 'active' => request()->routeIs('superadmin.users')],
        ['label' => 'Manage Classes', 'href' => route('superadmin.classes'), 'icon' => 'school', 'active' => request()->routeIs('superadmin.classes')],
        ['label' => 'Monitoring Absensi', 'href' => route('superadmin.attendance'), 'icon' => 'activity', 'active' => request()->routeIs('superadmin.attendance')],
    ];
@endphp

<x-app-layout title="Approval Akun" :navigation="$navigation" subtitle="Setujui atau tolak akun baru yang masih pending">
    <x-ui.card class="p-6">
        <div class="mb-4">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Pending Accounts</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">Akun baru dari siswa dan guru menunggu approval.</p>
        </div>

        <div class="space-y-4">
            @forelse($pendingUsers as $user)
                <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <div class="flex items-center gap-3">
                                <p class="font-medium text-slate-900 dark:text-white">{{ $user->name }}</p>
                                <x-ui.badge variant="warning">{{ $user->role->label() }}</x-ui.badge>
                            </div>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $user->email }} • {{ $user->displayIdentifier() }}</p>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Kelas: {{ $user->schoolClass?->name ?? '-' }}</p>
                        </div>

                        <div class="flex gap-2">
                            <form method="POST" action="{{ route('superadmin.approvals.approve', $user) }}">
                                @csrf
                                <x-ui.button type="submit">
                                    <x-icon name="check" class="h-4 w-4" />
                                    Approve
                                </x-ui.button>
                            </form>
                            <form method="POST" action="{{ route('superadmin.approvals.reject', $user) }}">
                                @csrf
                                <x-ui.button type="submit" variant="danger">
                                    <x-icon name="x" class="h-4 w-4" />
                                    Reject
                                </x-ui.button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500 dark:text-slate-400">Tidak ada akun pending.</p>
            @endforelse
        </div>
    </x-ui.card>
</x-app-layout>
