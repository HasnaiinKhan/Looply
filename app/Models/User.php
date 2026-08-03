<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'user_type',
        'avatar',
        'timezone',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at'     => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    // ─── Role helpers ────────────────────────────────────────────────────────

    public function isSuperAdmin(): bool
    {
        return $this->user_type === 'super_admin';
    }

    public function isBusinessOwner(): bool
    {
        return $this->user_type === 'business_owner';
    }

    public function isBusinessStaff(): bool
    {
        return $this->user_type === 'business_staff';
    }

    public function isCustomer(): bool
    {
        return $this->user_type === 'customer';
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function businesses()
    {
        return $this->hasMany(Business::class);
    }

    public function ownedBusiness()
    {
        return $this->hasOne(Business::class)->latest();
    }

    /** Staff assignments */
    public function staffAssignments()
    {
        return $this->hasMany(BusinessStaff::class);
    }

    /** Per-business loyalty records for this customer */
    public function customerBusinesses()
    {
        return $this->hasMany(CustomerBusiness::class);
    }

    /** QR scans by this user */
    public function qrScans()
    {
        return $this->hasMany(QrScan::class);
    }

    /** Visits across all businesses */
    public function visits()
    {
        return $this->hasMany(Visit::class);
    }

    /** Reward redemptions */
    public function redemptions()
    {
        return $this->hasMany(RewardRedemption::class);
    }

    // ─── Accessors ────────────────────────────────────────────────────────────

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }

        $name    = urlencode($this->name ?: 'U');
        return "https://ui-avatars.com/api/?name={$name}&background=6366f1&color=fff&size=128";
    }
}
