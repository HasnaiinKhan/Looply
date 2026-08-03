<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyLevel extends Model
{
    protected $fillable = [
        'business_id', 'name', 'color', 'icon',
        'min_visits', 'max_visits', 'min_points',
        'discount_percentage', 'benefits', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'discount_percentage' => 'decimal:2',
        ];
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function customers()
    {
        return $this->hasMany(CustomerBusiness::class);
    }
}
