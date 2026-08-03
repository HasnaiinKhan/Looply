<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'business_id', 'subscription_plan_id', 'billing_cycle',
        'amount', 'status', 'starts_at', 'ends_at', 'cancelled_at', 'payment_reference',
    ];

    protected function casts(): array
    {
        return [
            'amount'       => 'decimal:2',
            'starts_at'    => 'datetime',
            'ends_at'      => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id');
    }
}
