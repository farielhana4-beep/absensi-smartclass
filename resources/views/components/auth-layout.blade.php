@props([
    'title' => 'Smart School',
    'eyebrow' => 'QR Attendance & LMS',
    'heading' => 'Modern school operations in one place',
    'subheading' => 'Kelola absensi QR, approval akun, kelas, dan aktivitas LMS dari dashboard yang responsif dan rapi.',
])

<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <div class="grid min-h-screen lg:grid-cols-[1.1fr_0.9fr]">
        <section class="relative hidden overflow-hidden border-r border-slate-200/70 bg-slate-950 px-10 py-10 text-white lg:flex lg:flex-col dark:border-slate-800">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(56,189,248,0.18),_transparent_28%),radial-gradient(circle_at_bottom_right,_rgba(34,197,94,0.12),_transparent_28%)]"></div>
            <div class="relative flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-slate-900">
                    <x-icon name="school" class="h-6 w-6" />
                </div>
                <div>
                    <p class="text-lg font-semibold">{{ $title }}</p>
                    <p class="text-sm text-slate-300">{{ $eyebrow }}</p>
                </div>
            </div>

            <div class="relative mt-auto max-w-xl space-y-6">
                <x-ui.badge variant="info">{{ $eyebrow }}</x-ui.badge>
                <h1 class="text-4xl font-semibold leading-tight tracking-tight xl:text-5xl">{{ $heading }}</h1>
                <p class="max-w-lg text-base leading-7 text-slate-300">{{ $subheading }}</p>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur">
                        <p class="text-2xl font-semibold">QR</p>
                        <p class="mt-1 text-sm text-slate-300">Scan absensi cepat</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur">
                        <p class="text-2xl font-semibold">Role</p>
                        <p class="mt-1 text-sm text-slate-300">Superadmin, guru, siswa</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur">
                        <p class="text-2xl font-semibold">Live</p>
                        <p class="mt-1 text-sm text-slate-300">Monitoring real-time</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="flex items-center justify-center px-4 py-8 sm:px-6 lg:px-10">
            <div class="w-full max-w-lg">
                <div class="mb-6 flex items-center justify-between lg:hidden">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-900 text-white dark:bg-white dark:text-slate-900">
                            <x-icon name="school" class="h-5 w-5" />
                        </div>
                        <div>
                            <p class="text-base font-semibold text-slate-900 dark:text-white">{{ $title }}</p>
                            <p class="text-sm text-slate-500 dark:text-slate-400">{{ $eyebrow }}</p>
                        </div>
                    </div>
                    <button type="button" data-theme-toggle class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 shadow-sm dark:border-slate-800 dark:bg-slate-900 dark:text-slate-100">
                        <x-icon name="moon-star" class="h-5 w-5 dark:hidden" />
                        <x-icon name="sun-medium" class="hidden h-5 w-5 dark:block" />
                    </button>
                </div>

                {{ $slot }}
            </div>
        </section>
    </div>
</body>
</html>
