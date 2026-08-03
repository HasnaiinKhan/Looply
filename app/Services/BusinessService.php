<?php

namespace App\Services;

use App\Models\Business;
use App\Models\BusinessBranch;
use App\Models\LoyaltyLevel;
use App\Models\LoyaltyProgram;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Support\Str;

class BusinessService
{
    public function __construct(private QrCodeService $qrCodeService) {}

    /**
     * Create a new business for a user with initial setup.
     */
    public function createBusiness(User $owner, array $data): Business
    {
        $slug = $this->generateUniqueSlug($data['name']);
        $code = $this->generateUniqueCode();

        // Get the starter plan
        $starterPlan = SubscriptionPlan::where('slug', 'starter')->first();

        $business = Business::create([
            'user_id'              => $owner->id,
            'name'                 => $data['name'],
            'slug'                 => $slug,
            'code'                 => $code,
            'business_category_id' => $data['business_category_id'] ?? null,
            'phone'                => $data['phone'] ?? null,
            'email'                => $data['email'] ?? null,
            'address'              => $data['address'] ?? null,
            'city'                 => $data['city'] ?? null,
            'description'          => $data['description'] ?? null,
            'subscription_plan_id' => $starterPlan?->id,
            'status'               => 'trial',
            'trial_ends_at'        => now()->addDays(14),
            'onboarding_step'      => 1,
            'onboarding_completed' => false,
            'welcome_message'      => 'Welcome! Scan to join our loyalty program and earn rewards.',
        ]);

        // Create a default primary branch
        BusinessBranch::create([
            'business_id' => $business->id,
            'name'        => 'Main Branch',
            'address'     => $data['address'] ?? null,
            'city'        => $data['city'] ?? null,
            'phone'       => $data['phone'] ?? null,
            'is_primary'  => true,
            'is_active'   => true,
        ]);

        // Generate the primary QR code
        $this->qrCodeService->createQrCode($business, 'Primary QR', null, 'check_in');

        return $business;
    }

    /**
     * Complete onboarding: save loyalty program and default levels.
     */
    public function completeLoyaltySetup(Business $business, array $data): void
    {
        LoyaltyProgram::updateOrCreate(
            ['business_id' => $business->id],
            [
                'name'                  => $data['name'] ?? 'Loyalty Program',
                'type'                  => $data['type'] ?? 'visit_based',
                'visits_per_reward'     => $data['visits_per_reward'] ?? 10,
                'points_per_visit'      => $data['points_per_visit'] ?? null,
                'spend_per_point'       => $data['spend_per_point'] ?? null,
                'visit_verification'    => 'staff_scan',
                'visit_cooldown_minutes'=> 60,
                'is_active'             => true,
            ]
        );

        // Create default loyalty levels if none exist
        if ($business->loyaltyLevels()->count() === 0) {
            $this->createDefaultLevels($business);
        }

        $business->update([
            'onboarding_completed' => true,
            'onboarding_step'      => 7,
        ]);
    }

    /**
     * Create default Bronze/Silver/Gold/VIP levels for a new business.
     */
    public function createDefaultLevels(Business $business): void
    {
        $levels = [
            ['name' => 'Bronze', 'color' => '#cd7f32', 'min_visits' => 0,  'max_visits' => 5,    'sort_order' => 1],
            ['name' => 'Silver', 'color' => '#c0c0c0', 'min_visits' => 6,  'max_visits' => 15,   'sort_order' => 2],
            ['name' => 'Gold',   'color' => '#ffd700', 'min_visits' => 16, 'max_visits' => 30,   'sort_order' => 3],
            ['name' => 'VIP',    'color' => '#8b5cf6', 'min_visits' => 31, 'max_visits' => null, 'sort_order' => 4],
        ];

        foreach ($levels as $level) {
            LoyaltyLevel::create(array_merge($level, ['business_id' => $business->id]));
        }
    }

    private function generateUniqueSlug(string $name): string
    {
        $slug = Str::slug($name);
        $count = Business::where('slug', 'like', $slug . '%')->count();
        return $count > 0 ? $slug . '-' . ($count + 1) : $slug;
    }

    private function generateUniqueCode(): string
    {
        do {
            $code = strtoupper(Str::random(6));
        } while (Business::where('code', $code)->exists());

        return $code;
    }
}
