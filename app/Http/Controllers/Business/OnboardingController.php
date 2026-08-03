<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\BusinessCategory;
use App\Services\BusinessService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    public function __construct(private BusinessService $businessService) {}

    public function show(int $step): View|RedirectResponse
    {
        $user     = auth()->user();
        $business = $user->ownedBusiness()->first();

        // If onboarding already completed, redirect to dashboard
        if ($business && $business->onboarding_completed) {
            return redirect()->route('business.dashboard');
        }

        // Don't allow skipping steps
        $currentStep = $business?->onboarding_step ?? 1;
        if ($step > $currentStep) {
            return redirect()->route('onboarding.step', $currentStep);
        }

        $data = ['step' => $step, 'business' => $business];

        if ($step === 2) {
            $data['categories'] = BusinessCategory::where('is_active', true)->orderBy('sort_order')->get();
        }

        return view('onboarding.step', $data);
    }

    public function save(Request $request, int $step): RedirectResponse
    {
        $user     = auth()->user();
        $business = $user->ownedBusiness()->first();

        switch ($step) {
            case 1:
                $request->validate(['business_name' => 'required|string|max:255']);

                if (! $business) {
                    $business = $this->businessService->createBusiness($user, [
                        'name' => $request->business_name,
                    ]);
                } else {
                    $business->update([
                        'name'             => $request->business_name,
                        'onboarding_step'  => max($business->onboarding_step, 2),
                    ]);
                }
                break;

            case 2:
                $request->validate(['business_category_id' => 'required|exists:business_categories,id']);
                $business->update([
                    'business_category_id' => $request->business_category_id,
                    'onboarding_step'      => max($business->onboarding_step, 3),
                ]);
                break;

            case 3:
                $request->validate(['logo' => 'nullable|image|max:2048|mimes:jpg,jpeg,png,webp']);

                if ($request->hasFile('logo')) {
                    // Delete old logo
                    if ($business->logo) {
                        Storage::disk('public')->delete($business->logo);
                    }
                    $path = $request->file('logo')->store('logos', 'public');
                    $business->update(['logo' => $path]);
                }
                $business->update(['onboarding_step' => max($business->onboarding_step, 4)]);
                break;

            case 4:
                $request->validate(['phone' => 'required|string|max:20']);
                $business->update([
                    'phone'           => $request->phone,
                    'onboarding_step' => max($business->onboarding_step, 5),
                ]);
                break;

            case 5:
                $request->validate(['email' => 'required|email|max:255']);
                $business->update([
                    'email'           => $request->email,
                    'onboarding_step' => max($business->onboarding_step, 6),
                ]);
                break;

            case 6:
                $request->validate([
                    'address' => 'required|string|max:500',
                    'city'    => 'required|string|max:100',
                ]);
                $business->update([
                    'address'         => $request->address,
                    'city'            => $request->city,
                    'onboarding_step' => max($business->onboarding_step, 7),
                ]);
                // Also update primary branch
                $business->primaryBranch?->update([
                    'address' => $request->address,
                    'city'    => $request->city,
                ]);
                break;

            case 7:
                $request->validate([
                    'loyalty_type'      => 'required|in:visit_based,points_based,spend_based',
                    'visits_per_reward' => 'nullable|integer|min:1|max:100',
                    'points_per_visit'  => 'nullable|integer|min:1',
                ]);

                $this->businessService->completeLoyaltySetup($business, [
                    'type'              => $request->loyalty_type,
                    'visits_per_reward' => $request->visits_per_reward ?? 10,
                    'points_per_visit'  => $request->points_per_visit ?? 10,
                ]);

                return redirect()->route('business.dashboard')
                    ->with('success', '🎉 Your business is set up! Welcome to Looply.');
        }

        return redirect()->route('onboarding.step', $step + 1);
    }
}
