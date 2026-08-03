<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reward extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'business_id', 'name', 'description', 'type',
        'discount_amount', 'discount_percentage', 'free_item_name',
        'required_points', 'required_visits', 'required_stamps',
        'starts_at', 'expires_at',
        'usage_limit', 'per_customer_limit', 'total_redeemed',
        'image', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_amount'      => 'decimal:2',
            'discount_percentage'  => 'decimal:2',
            'starts_at'            => 'datetime',
            'expires_at'           => 'datetime',
            'is_active'            => 'boolean',
        ];
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function redemptions()
    {
        return $this->hasMany(RewardRedemption::class);
    }

    public function isAvailable(): bool
    {
        if (! $this->is_active) {
            return false;
        }
        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }
        if ($this->usage_limit && $this->total_redeemed >= $this->usage_limit) {
            return false;
        }
        return true;
    }

    public function getDisplayValueAttribute(): string
    {
        return match($this->type) {
            'discount_amount'     => '₹' . number_format($this->discount_amount, 0) . ' OFF',
            'discount_percentage' => $this->discount_percentage . '% OFF',
            'free_product'        => 'Free ' . $this->free_item_name,
            'free_service'        => 'Free ' . $this->free_item_name,
            'bogo'                => 'Buy 1 Get 1',
            default               => $this->name,
        };
    }
}
