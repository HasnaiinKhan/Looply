<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Http\Requests\Business\StoreRewardRequest;
use App\Models\Reward;
use App\Models\RewardRedemption;
use App\Services\RewardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RewardController extends Controller
{
    public function __construct(private RewardService $rewardService) {}

    public function index(): View
    {
        $business = app('currentBusiness');
        $rewards  = Reward::where('business_id', $business->id)
            ->withCount('redemptions')
            ->orderByDesc('is_active')
            ->orderByDesc('created_at')
            ->get();

        return view('business.rewards.index', compact('business', 'rewards'));
    }

    public function create(): View
    {
        $business = app('currentBusiness');
        return view('business.rewards.create', compact('business'));
    }

    public function store(StoreRewardRequest $request): RedirectResponse
    {
        $business = app('currentBusiness');
        $data     = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('rewards', 'public');
        }

        $data['business_id'] = $business->id;
        $data['is_active']   = $request->boolean('is_active', true);

        Reward::create($data);

        return redirect()->route('business.rewards.index')
            ->with('success', 'Reward created successfully.');
    }

    public function edit(int $id): View
    {
        $business = app('currentBusiness');
        $reward   = Reward::where('business_id', $business->id)->findOrFail($id);

        return view('business.rewards.edit', compact('business', 'reward'));
    }

    public function update(StoreRewardRequest $request, int $id): RedirectResponse
    {
        $business = app('currentBusiness');
        $reward   = Reward::where('business_id', $business->id)->findOrFail($id);
        $data     = $request->validated();

        if ($request->hasFile('image')) {
            if ($reward->image) Storage::disk('public')->delete($reward->image);
            $data['image'] = $request->file('image')->store('rewards', 'public');
        }

        $data['is_active'] = $request->boolean('is_active', true);
        $reward->update($data);

        return redirect()->route('business.rewards.index')
            ->with('success', 'Reward updated.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $business = app('currentBusiness');
        $reward   = Reward::where('business_id', $business->id)->findOrFail($id);
        $reward->delete();

        return redirect()->route('business.rewards.index')
            ->with('success', 'Reward deleted.');
    }

    public function toggle(int $id): JsonResponse
    {
        $business = app('currentBusiness');
        $reward   = Reward::where('business_id', $business->id)->findOrFail($id);
        $reward->update(['is_active' => ! $reward->is_active]);

        return response()->json([
            'is_active' => $reward->is_active,
            'message'   => $reward->is_active ? 'Reward activated.' : 'Reward deactivated.',
        ]);
    }

    /**
     * Staff: verify a redemption code.
     */
    public function verifyCode(Request $request): JsonResponse
    {
        $request->validate(['code' => 'required|string']);

        $business = app('currentBusiness');

        try {
            $redemption = $this->rewardService->verify(
                strtoupper($request->code),
                auth()->user(),
                $business
            );

            return response()->json([
                'success'     => true,
                'message'     => 'Reward redeemed successfully!',
                'reward_name' => $redemption->reward->name,
                'customer'    => $redemption->customer->name,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    /**
     * Redemption history.
     */
    public function redemptions(Request $request): View
    {
        $business    = app('currentBusiness');
        $redemptions = RewardRedemption::with(['reward', 'customer', 'verifiedBy', 'branch'])
            ->where('business_id', $business->id)
            ->orderByDesc('created_at')
            ->paginate(25);

        return view('business.rewards.redemptions', compact('business', 'redemptions'));
    }
}
