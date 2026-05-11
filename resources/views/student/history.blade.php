@php
    $navigation = [
        ['label' => 'Dashboard', 'href' => route('student.dashboard'), 'icon' => 'layout-dashboard', 'active' => request()->routeIs('student.dashboard')],
        ['label' => 'My QR Code', 'href' => route('student.qr'), 'icon' => 'qrcode', 'active' => request()->routeIs('student.qr')],
        ['label' => 'Attendance History', 'href' => route('student.history'), 'icon' => 'calendar-days', 'active' => request()->routeIs('student.history')],
    ];
@endphp

<x-app-layout title="Attendance History" :navigation="$navigation" subtitle="Riwayat absensi terbaru Anda">
    <x-ui.card class="p-6">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="text-xs uppercase tracking-[0.16em] text-slate-400">
                    <tr>
                        <th class="py-3 pr-4">Tanggal</th>
                        <th class="py-3 pr-4">Jam</th>
                        <th class="py-3 pr-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @forelse($records as $record)
                        <tr>
                            <td class="py-4 pr-4 font-medium text-slate-900 dark:text-white">{{ $record->date->format('d M Y') }}</td>
                            <td class="py-4 pr-4 text-slate-600 dark:text-slate-300">{{ $record->time }}</td>
                            <td class="py-4 pr-4">
                                <x-ui.badge :variant="$record->status->badge()">{{ $record->status->label() }}</x-ui.badge>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-8 text-center text-slate-500 dark:text-slate-400">Belum ada riwayat absensi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $records->links() }}
        </div>
    </x-ui.card>
</x-app-layout>
