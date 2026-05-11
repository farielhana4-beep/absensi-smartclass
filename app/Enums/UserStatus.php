<?php

namespace App\Enums;

enum UserStatus: string
{
    case Pending = 'pending';
    case Active = 'active';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Active => 'Active',
            self::Rejected => 'Rejected',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Pending => 'border-amber-200 bg-amber-50 text-amber-700',
            self::Active => 'border-emerald-200 bg-emerald-50 text-emerald-700',
            self::Rejected => 'border-rose-200 bg-rose-50 text-rose-700',
        };
    }
}
