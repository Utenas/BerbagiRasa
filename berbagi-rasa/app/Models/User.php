<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'bio',
        'violation_count',
        'success_streak',
        'claim_blocked_until',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'claim_blocked_until' => 'datetime',
        ];
    }

    public function business(): HasOne
    {
        return $this->hasOne(Business::class);
    }

    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isUmkm(): bool
    {
        return $this->role === 'umkm';
    }

    public function isBlockedFromClaiming(): bool
    {
        return $this->claim_blocked_until !== null && $this->claim_blocked_until->isFuture();
    }

    public function recordPickup(): void
    {
        $this->success_streak++;

        if ($this->success_streak >= 3) {
            $this->violation_count = 0;
            $this->success_streak = 0;
        }

        $this->save();
    }

    public function recordNoShow(): int
    {
        $this->violation_count++;
        $this->success_streak = 0;

        $hours = match (true) {
            $this->violation_count <= 1 => 0,
            $this->violation_count === 2 => 1,
            $this->violation_count === 3 => 6,
            default => 24,
        };

        $this->claim_blocked_until = $hours > 0 ? now()->addHours($hours) : null;
        $this->save();

        return $hours;
    }
}
