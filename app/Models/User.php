<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use Database\Factories\UserFactory;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'email_verified_at',
        'password',
        'role',
        'status',
        'nis',
        'nip',
        'class_id',
        'qr_token',
        'qr_issued_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'qr_issued_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'status' => UserStatus::class,
        ];
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function isSuperadmin(): bool
    {
        return $this->role === UserRole::Superadmin;
    }

    public function isTeacher(): bool
    {
        return $this->role === UserRole::Teacher;
    }

    public function isStudent(): bool
    {
        return $this->role === UserRole::Student;
    }

    public function isActive(): bool
    {
        return $this->status === UserStatus::Active;
    }

    public function qrPayload(): string
    {
        return $this->ensureQrToken();
    }

    public function ensureQrToken(): string
    {
        if (! $this->isStudent() || ! $this->isActive()) {
            return Crypt::encryptString((string) $this->id);
        }

        if (! $this->qr_token) {
            $this->forceFill([
                'qr_token' => Crypt::encryptString((string) $this->id),
                'qr_issued_at' => now(),
            ])->saveQuietly();
        }

        return (string) $this->qr_token;
    }

    public function displayIdentifier(): string
    {
        return $this->nis ?: $this->nip ?: ('SC-' . str_pad((string) $this->id, 6, '0', STR_PAD_LEFT));
    }
}
