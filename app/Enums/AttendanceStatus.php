<?php

namespace App\Enums;

enum AttendanceStatus: string
{
    case Present = 'present';
    case Late = 'late';
    case Absent = 'absent';
    case Excused = 'excused';

    public function label(): string
    {
        return match ($this) {
            self::Present => 'Hadir',
            self::Late => 'Terlambat',
            self::Absent => 'Alpha',
            self::Excused => 'Izin',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Present => 'border-emerald-200 bg-emerald-50 text-emerald-700',
            self::Late => 'border-amber-200 bg-amber-50 text-amber-700',
            self::Absent => 'border-rose-200 bg-rose-50 text-rose-700',
            self::Excused => 'border-sky-200 bg-sky-50 text-sky-700',
        };
    }
}
