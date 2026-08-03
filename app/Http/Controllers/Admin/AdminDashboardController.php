<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\CustomerBusiness;
use App\Models\QrScan;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Visit;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_businesses'   => Business::count(),
            'active_businesses'  => Business::where('status', 'active')->count(),
            'trial_businesses'   => Business::where('status', 'trial')->count(),
            'suspended'          => Business::where('status', 'suspended')->count(),
            'total_customers'    => User::where('user_type', 'customer')->count(),
            'total_qr_scans'     => QrScan::count(),
            'total_visits'       => Visit::where('status', 'verified')->count(),
            'total_revenue'      => Subscription::where('status', 'active')->sum('amount'),
        ];

        $recentBusinesses = Business::with(['owner', 'category', 'plan'])
            ->latest()
            ->take(10)
            ->get();

        $topBusinesses = Business::withCount(['visits', 'customerBusinesses'])
            ->orderByDesc('visits_count')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBusinesses', 'topBusinesses'));
    }

    public function businesses(): View
    {
        $businesses = Business::with(['owner', 'category', 'plan'])
            ->withCount(['customerBusinesses', 'visits'])
            ->latest()
            ->paginate(25);

        return view('admin.businesses', compact('businesses'));
    }

    public function toggleBusiness(int $id): \Illuminate\Http\RedirectResponse
    {
        $business = Business::findOrFail($id);

        $business->update([
            'status' => $business->status === 'suspended' ? 'active' : 'suspended',
        ]);

        return back()->with('success', 'Business status updated.');
    }
}
