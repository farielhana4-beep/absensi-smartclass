<x-auth-layout
    title="Login | Smart School"
    heading="Selamat datang kembali"
    subheading="Masuk dengan email dan password untuk membuka dashboard sesuai role Anda."
>
    <x-ui.card class="p-6 sm:p-8">
        <div class="mb-6">
            <h2 class="text-2xl font-semibold text-slate-900 dark:text-white">Login akun</h2>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Akun pending tidak bisa login sampai disetujui superadmin.</p>
        </div>

        @if($errors->any())
            <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700 dark:border-rose-900/50 dark:bg-rose-950/40 dark:text-rose-300">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
            @csrf

            <x-ui.input name="email" label="Email" type="email" placeholder="nama@sekolah.sch.id" />
            <x-ui.input name="password" label="Password" type="password" placeholder="Masukkan password" />

            <label class="flex items-center gap-3 text-sm text-slate-600 dark:text-slate-300">
                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-500 dark:border-slate-700 dark:bg-slate-900">
                <span>Ingat saya</span>
            </label>

            <x-ui.button type="submit" class="w-full justify-center">
                <x-icon name="log-out" class="h-4 w-4 -scale-x-100" />
                Masuk
            </x-ui.button>
        </form>

        <div class="mt-6 grid gap-3 sm:grid-cols-2">
            <x-ui.button href="{{ route('register.student') }}" variant="outline" class="justify-center">
                <x-icon name="users" class="h-4 w-4" />
                Daftar Siswa
            </x-ui.button>
            <x-ui.button href="{{ route('register.teacher') }}" variant="secondary" class="justify-center">
                <x-icon name="badge-check" class="h-4 w-4" />
                Daftar Guru
            </x-ui.button>
        </div>
    </x-ui.card>
</x-auth-layout>
