@php
    $navigation = [
        ['label' => 'Dashboard', 'href' => route('superadmin.dashboard'), 'icon' => 'layout-dashboard', 'active' => request()->routeIs('superadmin.dashboard')],
        ['label' => 'Approval Akun', 'href' => route('superadmin.approvals'), 'icon' => 'shield-check', 'active' => request()->routeIs('superadmin.approvals')],
        ['label' => 'Manage Users', 'href' => route('superadmin.users'), 'icon' => 'users', 'active' => request()->routeIs('superadmin.users')],
        ['label' => 'Manage Classes', 'href' => route('superadmin.classes'), 'icon' => 'school', 'active' => request()->routeIs('superadmin.classes')],
        ['label' => 'Monitoring Absensi', 'href' => route('superadmin.attendance'), 'icon' => 'activity', 'active' => request()->routeIs('superadmin.attendance')],
    ];
@endphp

<x-app-layout title="Manage Classes" :navigation="$navigation" subtitle="Tambah, ubah, dan hapus kelas secara cepat">
    <div class="grid gap-6 xl:grid-cols-[0.8fr_1.2fr]">
        <x-ui.card class="p-6">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Tambah Kelas</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Gunakan nama kelas yang konsisten.</p>

            <form method="POST" action="{{ route('superadmin.classes.store') }}" class="mt-5 space-y-4">
                @csrf
                <x-ui.input name="name" label="Nama kelas" placeholder="X IPA 1" />
                <x-ui.button type="submit" class="w-full justify-center">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Kelas
                </x-ui.button>
            </form>
        </x-ui.card>

        <x-ui.card class="p-6">
            <div class="mb-4">
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Daftar Kelas</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Edit inline dan hapus kelas jika sudah tidak dipakai.</p>
            </div>

            <div class="space-y-3">
                @forelse($classes as $class)
                    <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                        <div class="flex flex-col gap-3 md:flex-row md:items-end">
                            <form method="POST" action="{{ route('superadmin.classes.update', $class) }}" class="flex flex-1 flex-col gap-3 md:flex-row md:items-end">
                                @csrf
                                @method('PUT')
                                <div class="flex-1">
                                    <x-ui.input name="name" :value="$class->name" label="Nama kelas" />
                                </div>
                                <x-ui.button type="submit">
                                    Update
                                </x-ui.button>
                            </form>
                            <div class="flex items-center gap-2 md:pb-0 md:pt-7">
                                <x-ui.badge variant="info">{{ $class->students_count }} siswa</x-ui.badge>
                                <form method="POST" action="{{ route('superadmin.classes.destroy', $class) }}">
                                    @csrf
                                    @method('DELETE')
                                    <x-ui.button type="submit" variant="danger">
                                        <x-icon name="trash-2" class="h-4 w-4" />
                                    </x-ui.button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 dark:text-slate-400">Belum ada kelas.</p>
                @endforelse
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
