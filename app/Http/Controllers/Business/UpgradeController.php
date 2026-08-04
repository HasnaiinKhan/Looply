<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class UpgradeController extends Controller
{
    /**
     * Show the upgrade page with available plans
     */
    public function index(Request $request): View
    {
        $business = $request->attributes->get('business') ?? app('currentBusiness');
        
        // Get all active subscription plans
        $plans = SubscriptionPlan::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        
        return view('business.upgrade.index', compact('business', 'plans'));
    }

    /**
     * Handle plan selection/upgrade initiation
     */
    public function selectPlan(Request $request, $planId): RedirectResponse
    {
        $business = $request->attributes->get('business') ?? app('currentBusiness');
        
        $validated = $request->validate([
            'billing_cycle' => 'required|in:monthly,yearly',
        ]);
        
        $plan = SubscriptionPlan::findOrFail($planId);
        
        // Check if plan is the same as current
        if ($business->plan_id === $plan->id) {
            return redirect()->route('business.upgrade.index')
                ->with('info', 'You are already subscribed to this plan.');
        }
        
        // Determine price based on billing cycle
        $price = $validated['billing_cycle'] === 'yearly' 
            ? $plan->price_yearly 
            : $plan->price_monthly;
        
        // Create or update subscription
        $subscription = Subscription::updateOrCreate(
            ['business_id' => $business->id],
            [
                'subscription_plan_id' => $plan->id,
                'billing_cycle' => $validated['billing_cycle'],
                'amount' => $price,
                'status' => 'active',
                'starts_at' => now(),
                'ends_at' => $validated['billing_cycle'] === 'yearly' 
                    ? now()->addYear() 
                    : now()->addMonth(),
            ]
        );
        
        // Update business plan
        $business->update(['plan_id' => $plan->id]);
        
        return redirect()->route('business.upgrade.index')
            ->with('success', "Successfully upgraded to {$plan->name} plan! Your subscription will {$validated['billing_cycle']} billing cycle.");
    }
}
