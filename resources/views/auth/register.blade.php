@php
    $isStudent = $role->value === 'siswa';
@endphp

<x-auth-layout
    title="Register | Smart School"
    :heading="$isStudent ? 'Daftar akun siswa' : 'Daftar akun guru'"
    :subheading="$isStudent
        ? 'Isi data siswa dengan lengkap. Akun akan masuk status pending sampai disetujui superadmin.'
        : 'Isi data guru dengan lengkap. Akun akan masuk status pending sampai disetujui superadmin.'"
>
    <x-ui.card class="p-6 sm:p-8">
        <div class="mb-6">
            <h2 class="text-2xl font-semibold text-slate-900 dark:text-white">{{ $isStudent ? 'Form registrasi siswa' : 'Form registrasi guru' }}</h2>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Semua akun baru dibuat pending untuk verifikasi manual superadmin.</p>
        </div>

        <form method="POST" action="{{ $isStudent ? route('register.student.store') : route('register.teacher.store') }}" class="space-y-5">
            @csrf

            <x-ui.input name="name" label="Nama lengkap" placeholder="Nama lengkap" />
            <x-ui.input name="email" label="Email" type="email" placeholder="nama@sekolah.sch.id" />

            @if($isStudent)
                <x-ui.input name="nis" label="NIS" placeholder="Masukkan NIS" />
                <div class="space-y-2">
                    <label for="class_id" class="block text-sm font-medium text-slate-700 dark:text-slate-200">Kelas</label>
                    <select
                        id="class_id"
                        name="class_id"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-sky-400 focus:ring-4 focus:ring-sky-500/10 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-100"
                    >
                        <option value="">Pilih kelas</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" @selected(old('class_id') == $class->id)>{{ $class->name }}</option>
                        @endforeach
                    </select>
                    @error('class_id')
                        <p class="text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
            @else
                <x-ui.input name="nip" label="NIP" placeholder="Masukkan NIP" />
            @endif

            <x-ui.input name="password" label="Password" type="password" placeholder="Minimal 8 karakter" />
            <x-ui.input name="password_confirmation" label="Konfirmasi password" type="password" placeholder="Ulangi password" />

            <x-ui.button type="submit" class="w-full justify-center">
                <x-icon name="plus" class="h-4 w-4" />
                Buat akun
            </x-ui.button>
        </form>
    </x-ui.card>
</x-auth-layout>
