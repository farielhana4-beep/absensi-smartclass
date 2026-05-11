@props([
    'token',
    'studentName',
    'description' => 'Tunjukkan QR code ini kepada guru saat absensi.',
])

<div class="rounded-3xl bg-slate-100 p-4 dark:bg-slate-900">
    <div class="mx-auto flex min-h-[320px] items-center justify-center rounded-2xl bg-white p-3 shadow-sm">
        <div
            data-student-qr
            data-token="{{ $token }}"
            data-student-name="{{ $studentName }}"
            class="flex min-h-[320px] w-full items-center justify-center"
        ></div>
    </div>

    <p class="mt-4 text-center text-sm text-slate-500 dark:text-slate-400">
        {{ $description }}
    </p>
</div>
