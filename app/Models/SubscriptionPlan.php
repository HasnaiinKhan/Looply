<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    protected $fillable = [
        'name', 'slug', 'description',
        'price_monthly', 'price_yearly',
        'max_branches', 'max_customers', 'max_staff', 'max_qr_codes',
        'has_campaigns', 'has_referrals', 'has_advanced_analytics',
        'has_auto_reengagement', 'has_whatsapp', 'has_api_access',
        'features', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price_monthly'          => 'decimal:2',
            'price_yearly'           => 'decimal:2',
            'has_campaigns'          => 'boolean',
            'has_referrals'          => 'boolean',
            'has_advanced_analytics' => 'boolean',
            'has_auto_reengagement'  => 'boolean',
            'has_whatsapp'           => 'boolean',
            'has_api_access'         => 'boolean',
            'is_active'              => 'boolean',
            'features'               => 'array',
        ];
    }

    public function businesses()
    {
        return $this->hasMany(Business::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}
