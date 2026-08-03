<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\CustomerBusiness;
use App\Models\Reward;
use App\Models\RewardRedemption;
use App\Services\LoyaltyService;
use App\Services\RewardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoyaltyCardController extends Controller
{
    public function __construct(
        private LoyaltyService $loyaltyService,
        private RewardService  $rewardService
    ) {}

    /**
     * The customer's digital loyalty card for a specific business.
     * Route: GET /my/{businessCode}
     */
    public function show(string $businessCode): View|\Illuminate\Http\RedirectResponse
    {
        $business = Business::where('code', $businessCode)->firstOrFail();
        $customer = auth()->user();

        $customerBiz = $this->loyaltyService->getOrCreateCustomerBusiness($business, $customer);
        $customerBiz->load(['loyaltyLevel', 'business.loyaltyProgram', 'business.loyaltyLevels']);

        // Available rewards the customer can redeem
        $availableRewards = Reward::where('business_id', $business->id)
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->get()
            ->map(function ($reward) use ($customer, $business) {
                $eligibility             = $this->rewardService->canRedeem($reward, $customer, $business);
                $reward->is_eligible     = $eligibility['eligible'];
                $reward->ineligible_reason = $eligibility['reason'];
                return $reward;
            });

        // Recent activity
        $recentVisits = \App\Models\Visit::where('business_id', $business->id)
            ->where('user_id', $customer->id)
            ->orderByDesc('visited_at')
            ->take(5)
            ->get();

        $activeRedemptions = RewardRedemption::with('reward')
            ->where('business_id', $business->id)
            ->where('user_id', $customer->id)
            ->where('status', 'pending')
            ->where('expires_at', '>', now())
            ->get();

        // Loyalty progress
        $program      = $business->loyaltyProgram;
        $nextLevel    = $this->getNextLevel($business, $customerBiz);
        $visitsToNext = $nextLevel ? max(0, $nextLevel->min_visits - $customerBiz->total_visits) : 0;

        return view('customer.loyalty-card', compact(
            'business',
            'customer',
            'customerBiz',
            'availableRewards',
            'recentVisits',
            'activeRedemptions',
            'program',
            'nextLevel',
            'visitsToNext'
        ));
    }

    /**
     * Customer redeems a reward.
     * Route: POST /my/{businessCode}/redeem/{rewardId}
     */
    public function redeem(Request $request, string $businessCode, int $rewardId): JsonResponse
    {
        $business = Business::where('code', $businessCode)->firstOrFail();
        $customer = auth()->user();
        $reward   = Reward::where('business_id', $business->id)->findOrFail($rewardId);

        try {
            $redemption = $this->rewardService->redeem($reward, $customer, $business);

            return response()->json([
                'success'          => true,
                'message'          => 'Reward unlocked! Show this code to staff.',
                'redemption_code'  => $redemption->redemption_code,
                'reward_name'      => $reward->name,
                'expires_at'       => $redemption->expires_at->format('M d, Y H:i'),
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    /**
     * Customer dashboard - all businesses they've joined.
     */
    public function dashboard(): View
    {
        $customer  = auth()->user();
        $loyalties = CustomerBusiness::with(['business.category', 'loyaltyLevel'])
            ->where('user_id', $customer->id)
            ->orderByDesc('last_visit_at')
            ->get();

        return view('customer.dashboard', compact('customer', 'loyalties'));
    }

    private function getNextLevel(Business $business, CustomerBusiness $customerBiz): ?\App\Models\LoyaltyLevel
    {
        return $business->loyaltyLevels()
            ->where('min_visits', '>', $customerBiz->total_visits)
            ->orderBy('min_visits')
            ->first();
    }
}
