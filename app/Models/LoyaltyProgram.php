<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyProgram extends Model
{
    protected $fillable = [
        'business_id', 'name', 'type',
        'visits_per_reward',
        'spend_per_point', 'points_per_visit',
        'min_spend_per_visit',
        'visit_verification', 'verification_pin',
        'visit_cooldown_minutes', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active'            => 'boolean',
            'spend_per_point'      => 'decimal:2',
            'min_spend_per_visit'  => 'decimal:2',
        ];
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function isVisitBased(): bool
    {
        return $this->type === 'visit_based';
    }

    public function isPointsBased(): bool
    {
        return $this->type === 'points_based';
    }

    public function isSpendBased(): bool
    {
        return $this->type === 'spend_based';
    }
}
