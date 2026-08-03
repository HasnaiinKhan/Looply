<?php

namespace App\Services;

use App\Models\Business;
use App\Models\CustomerBusiness;
use App\Models\LoyaltyLevel;
use App\Models\LoyaltyProgram;
use App\Models\PointsTransaction;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Support\Carbon;

class LoyaltyService
{
    /**
     * Record a verified visit and update the customer's loyalty metrics.
     * Returns the Visit model.
     */
    public function recordVisit(
        Business $business,
        User $customer,
        array $options = []
    ): Visit {
        $program       = $business->loyaltyProgram;
        $customerBiz   = $this->getOrCreateCustomerBusiness($business, $customer);

        // Determine points earned
        $pointsEarned  = 0;
        $stampsEarned  = 0;

        if ($program) {
            if ($program->isVisitBased() || $program->isSpendBased()) {
                $stampsEarned = 1;
            }
            if ($program->isPointsBased() && $program->points_per_visit) {
                $pointsEarned = $program->points_per_visit;
            }
        }

        // Create visit record
        $visit = Visit::create([
            'business_id'         => $business->id,
            'user_id'             => $customer->id,
            'branch_id'           => $options['branch_id'] ?? null,
            'qr_code_id'          => $options['qr_code_id'] ?? null,
            'verified_by'         => $options['verified_by'] ?? null,
            'spend_amount'        => $options['spend_amount'] ?? null,
            'points_earned'       => $pointsEarned,
            'stamps_earned'       => $stampsEarned,
            'status'              => 'verified',
            'verification_method' => $options['verification_method'] ?? 'staff_scan',
            'visited_at'          => now(),
        ]);

        // Update customer_businesses metrics
        $newStampCount = $customerBiz->current_stamp_card_count + $stampsEarned;
        $visitsPerReward = $program ? ($program->visits_per_reward ?? 0) : 0;

        // Reset stamp card if completed
        if ($visitsPerReward > 0 && $newStampCount >= $visitsPerReward) {
            $newStampCount = $newStampCount - $visitsPerReward;
            // TODO: Phase 2 - auto-unlock reward here
        }

        $customerBiz->increment('total_visits');
        $customerBiz->increment('total_stamps', $stampsEarned);
        $customerBiz->update([
            'current_stamp_card_count' => $newStampCount,
            'last_visit_at'            => now(),
            'engagement_status'        => 'active',
        ]);

        // Add points
        if ($pointsEarned > 0) {
            $this->addPoints($business, $customer, $pointsEarned, 'earned', 'Visit reward', $visit);
        }

        // Recalculate loyalty level
        $this->recalculateLevel($business, $customerBiz);

        return $visit;
    }

    /**
     * Add points to a customer's account.
     */
    public function addPoints(
        Business $business,
        User $customer,
        int $points,
        string $type,
        string $description,
        $source = null
    ): PointsTransaction {
        $customerBiz = $this->getOrCreateCustomerBusiness($business, $customer);

        $customerBiz->increment('total_points', $points);
        $customerBiz->increment('available_points', $points);
        $customerBiz->refresh();

        $transaction = PointsTransaction::create([
            'business_id'   => $business->id,
            'user_id'       => $customer->id,
            'type'          => $type,
            'points'        => $points,
            'balance_after' => $customerBiz->available_points,
            'description'   => $description,
            'source_type'   => $source ? get_class($source) : null,
            'source_id'     => $source ? $source->id : null,
        ]);

        return $transaction;
    }

    /**
     * Deduct points when a customer redeems a reward.
     */
    public function deductPoints(
        Business $business,
        User $customer,
        int $points,
        string $description,
        $source = null
    ): PointsTransaction {
        $customerBiz = $this->getOrCreateCustomerBusiness($business, $customer);

        $customerBiz->increment('redeemed_points', $points);
        $customerBiz->decrement('available_points', $points);
        $customerBiz->refresh();

        return PointsTransaction::create([
            'business_id'   => $business->id,
            'user_id'       => $customer->id,
            'type'          => 'redeemed',
            'points'        => -$points,
            'balance_after' => $customerBiz->available_points,
            'description'   => $description,
            'source_type'   => $source ? get_class($source) : null,
            'source_id'     => $source ? $source->id : null,
        ]);
    }

    /**
     * Recalculate and update a customer's loyalty level.
     */
    public function recalculateLevel(Business $business, CustomerBusiness $customerBiz): void
    {
        $levels = $business->loyaltyLevels()->orderBy('sort_order')->get();

        if ($levels->isEmpty()) {
            return;
        }

        $newLevel = null;
        foreach ($levels as $level) {
            if ($customerBiz->total_visits >= $level->min_visits) {
                if ($level->max_visits === null || $customerBiz->total_visits <= $level->max_visits) {
                    $newLevel = $level;
                } elseif ($customerBiz->total_visits > $level->max_visits) {
                    $newLevel = $level; // will be overridden by higher tier
                }
            }
        }

        if ($newLevel && $newLevel->id !== $customerBiz->loyalty_level_id) {
            $customerBiz->update(['loyalty_level_id' => $newLevel->id]);
        }
    }

    /**
     * Get or create a CustomerBusiness record for the given pair.
     */
    public function getOrCreateCustomerBusiness(Business $business, User $customer): CustomerBusiness
    {
        return CustomerBusiness::firstOrCreate(
            ['user_id' => $customer->id, 'business_id' => $business->id],
            [
                'joined_at'     => now(),
                'referral_code' => strtoupper(substr($customer->name ?? 'USR', 0, 3)) . rand(1000, 9999),
            ]
        );
    }

    /**
     * Determine if a new visit is within the cooldown period (fraud prevention).
     */
    public function isWithinCooldown(Business $business, User $customer): bool
    {
        $program = $business->loyaltyProgram;
        if (! $program || ! $program->visit_cooldown_minutes) {
            return false;
        }

        $lastVisit = Visit::where('business_id', $business->id)
            ->where('user_id', $customer->id)
            ->where('status', 'verified')
            ->latest('visited_at')
            ->first();

        if (! $lastVisit) {
            return false;
        }

        return $lastVisit->visited_at->diffInMinutes(now()) < $program->visit_cooldown_minutes;
    }
}
