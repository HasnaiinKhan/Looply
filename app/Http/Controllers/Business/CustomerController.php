<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\CustomerBusiness;
use App\Models\Visit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $business = app('currentBusiness');

        $query = CustomerBusiness::with(['user', 'loyaltyLevel'])
            ->where('business_id', $business->id);

        // Search
        if ($search = $request->query('search')) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by engagement status
        if ($status = $request->query('status')) {
            $query->where('engagement_status', $status);
        }

        // Filter by level
        if ($levelId = $request->query('level_id')) {
            $query->where('loyalty_level_id', $levelId);
        }

        $customers = $query->orderByDesc('last_visit_at')->paginate(25)->withQueryString();
        $levels    = $business->loyaltyLevels;

        return view('business.customers.index', compact('business', 'customers', 'levels'));
    }

    public function show(int $id): View
    {
        $business    = app('currentBusiness');
        $customerBiz = CustomerBusiness::with(['user', 'loyaltyLevel'])
            ->where('business_id', $business->id)
            ->findOrFail($id);

        $recentVisits = Visit::with(['branch', 'verifiedBy'])
            ->where('business_id', $business->id)
            ->where('user_id', $customerBiz->user_id)
            ->orderByDesc('visited_at')
            ->take(20)
            ->get();

        $recentRedemptions = \App\Models\RewardRedemption::with('reward')
            ->where('business_id', $business->id)
            ->where('user_id', $customerBiz->user_id)
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        $pointsHistory = \App\Models\PointsTransaction::where('business_id', $business->id)
            ->where('user_id', $customerBiz->user_id)
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        return view('business.customers.show', compact(
            'business',
            'customerBiz',
            'recentVisits',
            'recentRedemptions',
            'pointsHistory'
        ));
    }

    /**
     * AJAX: quick stats for the sidebar/inline use.
     */
    public function stats(int $id): JsonResponse
    {
        $business    = app('currentBusiness');
        $customerBiz = CustomerBusiness::where('business_id', $business->id)->findOrFail($id);

        return response()->json([
            'total_visits'     => $customerBiz->total_visits,
            'available_points' => $customerBiz->available_points,
            'level'            => $customerBiz->loyaltyLevel?->name ?? 'Bronze',
            'last_visit'       => $customerBiz->last_visit_at?->diffForHumans(),
        ]);
    }
}
