<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RewardRedemption extends Model
{
    protected $fillable = [
        'reward_id', 'business_id', 'user_id', 'branch_id', 'verified_by',
        'redemption_code', 'points_used', 'status', 'expires_at', 'redeemed_at', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'expires_at'   => 'datetime',
            'redeemed_at'  => 'datetime',
        ];
    }

    public function reward()
    {
        return $this->belongsTo(Reward::class);
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function branch()
    {
        return $this->belongsTo(BusinessBranch::class, 'branch_id');
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }
}
