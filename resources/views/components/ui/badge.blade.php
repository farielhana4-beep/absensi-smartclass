@props(['variant' => 'default'])

@php
    $base = 'inline-flex items-center rounded-full border px-2.5 py-1 text-xs font-semibold tracking-wide';
    $variants = [
        'default' => 'border-slate-200 bg-slate-100 text-slate-700 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200',
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-900/60 dark:bg-emerald-950/50 dark:text-emerald-300',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-900/60 dark:bg-amber-950/50 dark:text-amber-300',
        'danger' => 'border-rose-200 bg-rose-50 text-rose-700 dark:border-rose-900/60 dark:bg-rose-950/50 dark:text-rose-300',
        'info' => 'border-sky-200 bg-sky-50 text-sky-700 dark:border-sky-900/60 dark:bg-sky-950/50 dark:text-sky-300',
    ];
    $class = $variants[$variant] ?? $variant;
@endphp

<span {{ $attributes->class([$base, $class]) }}>
    {{ $slot }}
</span>
