<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\LoyaltyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        $business = app('currentBusiness');
        $program  = $business->loyaltyProgram;
        $levels   = $business->loyaltyLevels()->orderBy('sort_order')->get();
        $branches = $business->branches()->orderBy('is_primary', 'desc')->get();

        return view('business.settings.index', compact('business', 'program', 'levels', 'branches'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $business = app('currentBusiness');

        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'phone'           => 'nullable|string|max:20',
            'email'           => 'nullable|email|max:255',
            'website'         => 'nullable|url|max:255',
            'address'         => 'nullable|string|max:500',
            'city'            => 'nullable|string|max:100',
            'description'     => 'nullable|string|max:1000',
            'welcome_message' => 'nullable|string|max:500',
            'primary_color'   => 'nullable|string|max:7',
            'logo'            => 'nullable|image|max:2048|mimes:jpg,jpeg,png,webp',
        ]);

        if ($request->hasFile('logo')) {
            if ($business->logo) Storage::disk('public')->delete($business->logo);
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        } else {
            unset($data['logo']);
        }

        $business->update($data);

        return back()->with('success', 'Business profile updated.');
    }

    public function updateLoyalty(Request $request): RedirectResponse
    {
        $business = app('currentBusiness');

        $data = $request->validate([
            'name'                   => 'required|string|max:255',
            'type'                   => 'required|in:visit_based,points_based,spend_based',
            'visits_per_reward'      => 'nullable|integer|min:1|max:100',
            'points_per_visit'       => 'nullable|integer|min:0',
            'spend_per_point'        => 'nullable|numeric|min:0',
            'visit_verification'     => 'required|in:staff_scan,auto,pin_code',
            'verification_pin'       => 'nullable|string|size:4',
            'visit_cooldown_minutes' => 'required|integer|min:0',
        ]);

        LoyaltyProgram::updateOrCreate(
            ['business_id' => $business->id],
            array_merge($data, ['business_id' => $business->id, 'is_active' => true])
        );

        return back()->with('success', 'Loyalty program settings updated.');
    }

    public function storeBranch(Request $request): RedirectResponse
    {
        $business = app('currentBusiness');

        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'city'    => 'nullable|string|max:100',
            'phone'   => 'nullable|string|max:20',
        ]);

        $business->branches()->create(array_merge($data, ['is_active' => true]));

        return back()->with('success', 'Branch added successfully.');
    }

    public function destroyBranch(int $branchId): RedirectResponse
    {
        $business = app('currentBusiness');
        $branch   = $business->branches()->findOrFail($branchId);

        if ($branch->is_primary) {
            return back()->withErrors(['branch' => 'Cannot delete the primary branch.']);
        }

        $branch->delete();
        return back()->with('success', 'Branch removed.');
    }
}
