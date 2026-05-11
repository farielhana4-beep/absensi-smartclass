<?php

namespace App\Enums;

enum UserRole: string
{
    case Superadmin = 'superadmin';
    case Teacher = 'guru';
    case Student = 'siswa';

    public function label(): string
    {
        return match ($this) {
            self::Superadmin => 'Superadmin',
            self::Teacher => 'Guru',
            self::Student => 'Siswa',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Superadmin => 'border-sky-200 bg-sky-50 text-sky-700',
            self::Teacher => 'border-emerald-200 bg-emerald-50 text-emerald-700',
            self::Student => 'border-slate-200 bg-slate-100 text-slate-700',
        };
    }
}
