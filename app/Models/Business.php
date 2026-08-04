<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Business extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'business_category_id', 'subscription_plan_id',
        'name', 'slug', 'code', 'description',
        'logo', 'cover_image',
        'phone', 'email', 'website',
        'address', 'city', 'state', 'country', 'pincode',
        'timezone', 'currency', 'currency_symbol',
        'primary_color', 'welcome_message',
        'status', 'onboarding_completed', 'onboarding_step',
        'trial_ends_at', 'subscription_ends_at', 'settings',
    ];

    protected function casts(): array
    {
        return [
            'onboarding_completed' => 'boolean',
            'trial_ends_at'        => 'datetime',
            'subscription_ends_at' => 'datetime',
            'settings'             => 'array',
        ];
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(BusinessCategory::class, 'business_category_id');
    }

    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id');
    }

    public function branches()
    {
        return $this->hasMany(BusinessBranch::class);
    }

    public function primaryBranch()
    {
        return $this->hasOne(BusinessBranch::class)->where('is_primary', true);
    }

    public function staff()
    {
        return $this->hasMany(BusinessStaff::class);
    }

    public function loyaltyProgram()
    {
        return $this->hasOne(LoyaltyProgram::class);
    }

    public function loyaltyLevels()
    {
        return $this->hasMany(LoyaltyLevel::class)->orderBy('sort_order');
    }

    public function customerBusinesses()
    {
        return $this->hasMany(CustomerBusiness::class);
    }

    public function customers()
    {
        return $this->hasManyThrough(User::class, CustomerBusiness::class, 'business_id', 'id', 'id', 'user_id');
    }

    public function qrCodes()
    {
        return $this->hasMany(QrCode::class);
    }

    public function visits()
    {
        return $this->hasMany(Visit::class);
    }

    public function rewards()
    {
        return $this->hasMany(Reward::class);
    }

    public function redemptions()
    {
        return $this->hasMany(RewardRedemption::class);
    }

    public function feedback()
    {
        return $this->hasMany(Feedback::class);
    }

    public function campaigns()
    {
        return $this->hasMany(Campaign::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)->where('status', 'active')->latest();
    }

    // ─── Accessors ────────────────────────────────────────────────────────────

    public function getLogoUrlAttribute(): string
    {
        if ($this->logo) {
            return asset('storage/' . $this->logo);
        }
        return asset('images/default-business-logo.png');
    }

    public function getScanUrlAttribute(): string
    {
        return url('/scan/' . $this->code);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isTrial(): bool
    {
        return $this->status === 'trial';
    }

    /**
     * Check if business has a valid active subscription
     */
    public function hasActiveSubscription(): bool
    {
        $active = $this->activeSubscription;
        if (!$active) return false;
        
        return $active->ends_at->isFuture() && $active->status === 'active';
    }

    /**
     * Get the billing cycle of the current subscription
     */
    public function getBillingCycle(): ?string
    {
        return $this->activeSubscription?->billing_cycle;
    }

    /**
     * Get active subscription with fallback
     */
    public function getActiveSubscription()
    {
        return $this->subscriptions()
            ->where('status', 'active')
            ->where('ends_at', '>', now())
            ->latest()
            ->first();
    }
}
