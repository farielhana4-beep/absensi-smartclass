@props([
    'title' => 'Smart School',
    'subtitle' => null,
    'navigation' => [],
])

@php($user = auth()->user())
<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full">
    <div class="min-h-screen lg:flex">
        <aside
            data-sidebar
            class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col border-r border-slate-200/80 bg-white/95 backdrop-blur-xl transition-transform duration-300 lg:static lg:z-auto lg:w-72 lg:translate-x-0 dark:border-slate-800 dark:bg-slate-950/90"
        >
            <div class="flex h-20 items-center gap-3 border-b border-slate-200/70 px-6 dark:border-slate-800">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-900 text-white dark:bg-white dark:text-slate-900">
                    <x-icon name="school" class="h-5 w-5" />
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">Smart School</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">QR Attendance & LMS</p>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto px-4 py-5">
                <p class="px-2 text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Menu</p>
                <nav class="mt-4 space-y-1">
                    @foreach($navigation as $item)
                        <a
                            href="{{ $item['href'] }}"
                            class="{{ $item['active']
                                ? 'flex items-center gap-3 rounded-xl bg-slate-900 px-4 py-3 text-sm font-medium text-white shadow-sm dark:bg-white dark:text-slate-900'
                                : 'flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-900' }}"
                        >
                            <x-icon :name="$item['icon']" class="h-4 w-4" />
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>

                <div class="mt-8 rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-900/70">
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $user?->name }}</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ ucfirst($user?->role->value ?? (string) $user?->role) }}</p>
                    <div class="mt-3 flex items-center gap-2">
                        <x-ui.badge :variant="$user?->isActive() ? 'success' : 'warning'">
                            {{ $user?->status->label() }}
                        </x-ui.badge>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-200/70 p-4 dark:border-slate-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-ui.button variant="outline" type="submit" class="w-full justify-center">
                        <x-icon name="log-out" class="h-4 w-4" />
                        Logout
                    </x-ui.button>
                </form>
            </div>
        </aside>

        <div data-sidebar-overlay class="fixed inset-0 z-30 bg-slate-950/50 opacity-0 pointer-events-none transition-opacity duration-300 lg:hidden"></div>

        <div class="flex min-h-screen flex-1 flex-col">
            <header class="sticky top-0 z-20 border-b border-slate-200/70 bg-white/80 backdrop-blur-xl dark:border-slate-800 dark:bg-slate-950/80">
                <div class="content-shell flex items-center justify-between gap-4 py-4">
                    <div class="flex items-center gap-3">
                        <button
                            type="button"
                            data-sidebar-toggle
                            class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:bg-slate-50 lg:hidden dark:border-slate-800 dark:bg-slate-900 dark:text-slate-100"
                        >
                            <x-icon name="menu" class="h-5 w-5" />
                        </button>
                        <div>
                            <h1 class="text-lg font-semibold text-slate-900 dark:text-white">{{ $title }}</h1>
                            @if($subtitle)
                                <p class="text-sm text-slate-500 dark:text-slate-400">{{ $subtitle }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            data-theme-toggle
                            class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-100"
                            aria-label="Toggle theme"
                        >
                            <x-icon name="moon-star" class="h-5 w-5 dark:hidden" />
                            <x-icon name="sun-medium" class="hidden h-5 w-5 dark:block" />
                        </button>
                    </div>
                </div>
            </header>

            <main class="content-shell flex-1 py-6">
                @if(session('toast'))
                    <div
                        data-page-toast
                        data-toast-variant="{{ session('toast.variant', 'info') }}"
                        data-toast-title="{{ session('toast.title', 'Smart School') }}"
                        data-toast-message="{{ session('toast.message', session('status', '')) }}"
                        class="hidden"
                    ></div>
                @elseif(session('status'))
                    <div
                        data-page-toast
                        data-toast-variant="success"
                        data-toast-title="Smart School"
                        data-toast-message="{{ session('status') }}"
                        class="hidden"
                    ></div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
