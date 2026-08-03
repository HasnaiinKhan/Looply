<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\CustomerBusiness;
use App\Models\QrScan;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $business = $request->attributes->get('business') ?? app('currentBusiness');

        $today     = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();
        $last30    = Carbon::now()->subDays(30);

        // ── Core Metrics ──────────────────────────────────────────────────────
        $totalCustomers = CustomerBusiness::where('business_id', $business->id)->count();

        $newCustomersThisMonth = CustomerBusiness::where('business_id', $business->id)
            ->where('joined_at', '>=', $thisMonth)->count();

        $returningCustomers = CustomerBusiness::where('business_id', $business->id)
            ->where('total_visits', '>', 1)->count();

        $totalVisitsThisMonth = Visit::where('business_id', $business->id)
            ->where('status', 'verified')
            ->where('visited_at', '>=', $thisMonth)->count();

        $totalVisitsToday = Visit::where('business_id', $business->id)
            ->where('status', 'verified')
            ->whereDate('visited_at', $today)->count();

        $qrScansToday = \App\Models\QrScan::where('business_id', $business->id)
            ->whereDate('created_at', $today)->count();

        $rewardsRedeemedThisMonth = \App\Models\RewardRedemption::where('business_id', $business->id)
            ->where('status', 'verified')
            ->where('redeemed_at', '>=', $thisMonth)->count();

        $activeRewards = \App\Models\Reward::where('business_id', $business->id)
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })->count();

        // ── Re-engagement: inactive customers ────────────────────────────────
        $inactiveLast30 = CustomerBusiness::where('business_id', $business->id)
            ->where(function ($q) use ($last30) {
                $q->where('last_visit_at', '<', $last30)->orWhereNull('last_visit_at');
            })
            ->where('total_visits', '>', 0)
            ->count();

        // ── Top customers ────────────────────────────────────────────────────
        $topCustomers = CustomerBusiness::with('user')
            ->where('business_id', $business->id)
            ->orderByDesc('total_visits')
            ->take(5)->get();

        // ── Recent visits ────────────────────────────────────────────────────
        $recentVisits = Visit::with(['customer', 'branch'])
            ->where('business_id', $business->id)
            ->where('status', 'verified')
            ->latest('visited_at')
            ->take(10)->get();

        // ── Chart: daily visits last 14 days ─────────────────────────────────
        $visitChart = $this->getDailyVisitData($business->id, 14);

        // ── QR performance ───────────────────────────────────────────────────
        $qrCodes = $business->qrCodes()->withCount('scans')->orderByDesc('total_scans')->take(5)->get();

        return view('business.dashboard', compact(
            'business',
            'totalCustomers',
            'newCustomersThisMonth',
            'returningCustomers',
            'totalVisitsThisMonth',
            'totalVisitsToday',
            'qrScansToday',
            'rewardsRedeemedThisMonth',
            'activeRewards',
            'inactiveLast30',
            'topCustomers',
            'recentVisits',
            'visitChart',
            'qrCodes'
        ));
    }

    private function getDailyVisitData(int $businessId, int $days): array
    {
        $labels = [];
        $data   = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date     = Carbon::now()->subDays($i);
            $labels[] = $date->format('M d');
            $data[]   = Visit::where('business_id', $businessId)
                ->where('status', 'verified')
                ->whereDate('visited_at', $date)->count();
        }

        return ['labels' => $labels, 'data' => $data];
    }
}
