<?php

namespace App\Services;

use App\Models\Business;
use App\Models\CustomerBusiness;
use App\Models\Reward;
use App\Models\RewardRedemption;
use App\Models\User;
use Illuminate\Support\Str;

class RewardService
{
    public function __construct(private LoyaltyService $loyaltyService) {}

    /**
     * Check if a customer is eligible to redeem a specific reward.
     */
    public function canRedeem(Reward $reward, User $customer, Business $business): array
    {
        if (! $reward->isAvailable()) {
            return ['eligible' => false, 'reason' => 'This reward is no longer available.'];
        }

        $customerBiz = CustomerBusiness::where('user_id', $customer->id)
            ->where('business_id', $business->id)
            ->first();

        if (! $customerBiz) {
            return ['eligible' => false, 'reason' => 'You are not a member of this loyalty program.'];
        }

        // Check per-customer limit
        $customerRedemptions = RewardRedemption::where('reward_id', $reward->id)
            ->where('user_id', $customer->id)
            ->whereIn('status', ['pending', 'verified'])
            ->count();

        if ($customerRedemptions >= $reward->per_customer_limit) {
            return ['eligible' => false, 'reason' => 'You have already redeemed this reward the maximum number of times.'];
        }

        // Check required points
        if ($reward->required_points && $customerBiz->available_points < $reward->required_points) {
            $needed = $reward->required_points - $customerBiz->available_points;
            return ['eligible' => false, 'reason' => "You need {$needed} more points to redeem this reward."];
        }

        // Check required visits
        if ($reward->required_visits && $customerBiz->total_visits < $reward->required_visits) {
            $needed = $reward->required_visits - $customerBiz->total_visits;
            return ['eligible' => false, 'reason' => "You need {$needed} more visits to redeem this reward."];
        }

        // Check required stamps
        if ($reward->required_stamps && $customerBiz->total_stamps < $reward->required_stamps) {
            $needed = $reward->required_stamps - $customerBiz->total_stamps;
            return ['eligible' => false, 'reason' => "You need {$needed} more stamps to redeem this reward."];
        }

        return ['eligible' => true, 'reason' => null];
    }

    /**
     * Create a redemption record and deduct points.
     * Returns the RewardRedemption.
     */
    public function redeem(Reward $reward, User $customer, Business $business): RewardRedemption
    {
        $eligibility = $this->canRedeem($reward, $customer, $business);
        if (! $eligibility['eligible']) {
            throw new \RuntimeException($eligibility['reason']);
        }

        // Deduct points if required
        if ($reward->required_points) {
            $this->loyaltyService->deductPoints(
                $business,
                $customer,
                $reward->required_points,
                'Redeemed: ' . $reward->name
            );
        }

        $redemptionCode = strtoupper(Str::random(8));

        $redemption = RewardRedemption::create([
            'reward_id'       => $reward->id,
            'business_id'     => $business->id,
            'user_id'         => $customer->id,
            'redemption_code' => $redemptionCode,
            'points_used'     => $reward->required_points ?? 0,
            'status'          => 'pending',
            'expires_at'      => now()->addHours(24), // code valid for 24h
        ]);

        // Increment reward usage counter
        $reward->increment('total_redeemed');

        return $redemption;
    }

    /**
     * Staff verifies a redemption code and marks it as used.
     */
    public function verify(string $code, User $staff, Business $business): RewardRedemption
    {
        $redemption = RewardRedemption::where('redemption_code', $code)
            ->where('business_id', $business->id)
            ->where('status', 'pending')
            ->firstOrFail();

        if ($redemption->isExpired()) {
            $redemption->update(['status' => 'expired']);
            throw new \RuntimeException('This redemption code has expired.');
        }

        $redemption->update([
            'status'      => 'verified',
            'verified_by' => $staff->id,
            'redeemed_at' => now(),
        ]);

        return $redemption;
    }
}
