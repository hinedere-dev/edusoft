<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if (!$user->license_expires_at) {
                $user->license_expires_at = now()->addMonths(5);
            }
            if (!$user->license_status) {
                $user->license_status = 'trial';
            }
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'school_name',
        'school_address',
        'phone',
        'license_expires_at',
        'license_activated_at',
        'license_notified',
        'license_status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'license_expires_at' => 'datetime',
            'license_activated_at' => 'datetime',
            'license_notified' => 'boolean',
        ];
    }

    /**
     * Check if the user's license is currently active and account is not suspended.
     */
    public function isLicenseActive(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if (!$this->license_expires_at) {
            return false;
        }

        return $this->license_expires_at->isFuture();
    }

    /**
     * Get the effective license status (derived).
     */
    public function getEffectiveLicenseStatusAttribute(): string
    {
        if (!$this->license_expires_at || $this->license_expires_at->isPast()) {
            return 'expired';
        }

        return $this->license_status;
    }

    /**
     * Get remaining days until license expiry.
     */
    public function getRemainingDaysAttribute(): int
    {
        if (!$this->license_expires_at) {
            return 0;
        }

        return (int) now()->diffInDays($this->license_expires_at, false);
    }
}
