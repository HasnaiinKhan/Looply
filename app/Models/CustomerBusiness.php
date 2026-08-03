<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerBusiness extends Model
{
    use SoftDeletes;

    protected $table = 'customer_businesses';

    protected $fillable = [
        'user_id', 'business_id', 'loyalty_level_id',
        'total_visits', 'total_points', 'available_points', 'redeemed_points',
        'total_stamps', 'current_stamp_card_count',
        'referral_code', 'referred_by_user_id', 'total_referrals',
        'last_visit_at', 'joined_at', 'engagement_status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'last_visit_at' => 'datetime',
            'joined_at'     => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function loyaltyLevel()
    {
        return $this->belongsTo(LoyaltyLevel::class);
    }

    public function referredBy()
    {
        return $this->belongsTo(User::class, 'referred_by_user_id');
    }

    public function visits()
    {
        return $this->hasMany(Visit::class, 'user_id', 'user_id')
            ->where('business_id', $this->business_id);
    }

    public function redemptions()
    {
        return $this->hasMany(RewardRedemption::class, 'user_id', 'user_id')
            ->where('business_id', $this->business_id);
    }

    /** Stamp progress percentage toward next reward card completion */
    public function getStampProgressPercentAttribute(): float
    {
        $program = $this->business->loyaltyProgram;
        if (! $program || ! $program->visits_per_reward) {
            return 0;
        }
        return min(100, round(($this->current_stamp_card_count / $program->visits_per_reward) * 100));
    }
}
