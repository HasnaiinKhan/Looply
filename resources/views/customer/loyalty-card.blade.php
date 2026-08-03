<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $business->name }} — My Loyalty Card</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/e2d123f69f.js" crossorigin="anonymous"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root { --brand: {{ $business->primary_color ?? '#6366f1' }}; }
        .brand-bg     { background-color: var(--brand); }
        .brand-text   { color: var(--brand); }
        .brand-light  { background-color: color-mix(in srgb, var(--brand) 10%, white); }
        .stamp-fill   { background-color: var(--brand); }
        .stamp-empty  { background-color: #e5e7eb; }
        .card-gradient{ background: linear-gradient(135deg, var(--brand), color-mix(in srgb, var(--brand) 70%, #000)); }
    </style>
</head>
<body class="bg-gray-100 font-[Inter] min-h-screen pb-24">
<div class="max-w-sm mx-auto">

    {{-- ── Top Bar ── --}}
    <div class="card-gradient text-white px-5 pt-12 pb-20">
        <div class="flex items-center justify-between mb-6">
            <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-1 text-white/70 hover:text-white text-sm">
                <i class="fa-solid fa-arrow-left mr-1"></i> My Cards
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="text-white/60 hover:text-white text-xs">
                    <i class="fa-solid fa-right-from-bracket mr-1"></i>Logout
                </button>
            </form>
        </div>

        <div class="flex items-center gap-3 mb-4">
            <img src="{{ $business->logo_url }}" class="w-12 h-12 rounded-xl ring-2 ring-white/30 object-cover" alt="">
            <div>
                <p class="text-white/70 text-xs">Welcome back,</p>
                <p class="text-white font-bold text-lg leading-tight">{{ $customer->name }}</p>
            </div>
        </div>

        <p class="text-white text-xl font-bold">{{ $business->name }}</p>

        {{-- Level Badge --}}
        @if($customerBiz->loyaltyLevel)
        <div class="inline-flex items-center gap-1.5 bg-white/20 backdrop-blur-sm rounded-full px-3 py-1 mt-2">
            <div class="w-2 h-2 rounded-full" style="background-color: {{ $customerBiz->loyaltyLevel->color }}"></div>
            <span class="text-white text-xs font-semibold">{{ $customerBiz->loyaltyLevel->name }} Member</span>
        </div>
        @else
        <div class="inline-flex items-center gap-1.5 bg-white/20 rounded-full px-3 py-1 mt-2">
            <i class="fa-solid fa-user text-white/70 text-xs"></i>
            <span class="text-white text-xs">New Member</span>
        </div>
        @endif
    </div>

    {{-- ── Digital Card ── --}}
    <div class="px-4 -mt-10 mb-6">
        <div class="bg-white rounded-3xl shadow-lg p-6 border border-gray-100">

            {{-- Stats row --}}
            <div class="flex items-center divide-x divide-gray-100 mb-6">
                <div class="flex-1 text-center pr-4">
                    <p class="text-3xl font-extrabold text-gray-900">{{ $customerBiz->total_visits }}</p>
                    <p class="text-xs text-gray-500 mt-0.5 font-medium">
                        <i class="fa-solid fa-location-dot mr-0.5"></i>Visits
                    </p>
                </div>
                <div class="flex-1 text-center px-4">
                    <p class="text-3xl font-extrabold text-gray-900">{{ number_format($customerBiz->available_points) }}</p>
                    <p class="text-xs text-gray-500 mt-0.5 font-medium">
                        <i class="fa-solid fa-star mr-0.5"></i>Points
                    </p>
                </div>
                <div class="flex-1 text-center pl-4">
                    <p class="text-3xl font-extrabold text-gray-900">{{ $customerBiz->total_stamps }}</p>
                    <p class="text-xs text-gray-500 mt-0.5 font-medium">
                        <i class="fa-solid fa-stamp mr-0.5"></i>Stamps
                    </p>
                </div>
            </div>

            {{-- Stamp card progress --}}
            @if($program && $program->isVisitBased() && $program->visits_per_reward)
            @php
                $stampProgress = $customerBiz->current_stamp_card_count;
                $stampsNeeded  = $program->visits_per_reward;
            @endphp
            <div class="mb-5">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-xs font-semibold text-gray-700">
                        <i class="fa-solid fa-id-card mr-1"></i>Stamp Card
                    </span>
                    <span class="text-xs brand-text font-bold">{{ $stampProgress }} / {{ $stampsNeeded }}</span>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    @for($i = 0; $i < $stampsNeeded; $i++)
                    <div class="w-7 h-7 rounded-lg flex items-center justify-center transition-all {{ $i < $stampProgress ? 'stamp-fill' : 'stamp-empty' }}">
                        @if($i < $stampProgress)
                        <i class="fa-solid fa-heart text-white text-xs"></i>
                        @endif
                    </div>
                    @endfor
                </div>
                <p class="text-xs text-gray-400 mt-2">
                    @if($stampProgress >= $stampsNeeded)
                    <i class="fa-solid fa-party-horn mr-1 text-indigo-500"></i>Stamp card complete! You've earned a reward.
                    @else
                    <i class="fa-solid fa-circle-info mr-1"></i>{{ $stampsNeeded - $stampProgress }} more {{ Str::plural('visit', $stampsNeeded - $stampProgress) }} to unlock your next reward
                    @endif
                </p>
            </div>
            @endif

            {{-- Next Level Progress --}}
            @if($nextLevel)
            <div class="p-3 bg-gray-50 rounded-2xl">
                <div class="flex justify-between items-center mb-1.5">
                    <span class="text-xs font-medium text-gray-600">
                        <i class="fa-solid fa-arrow-up mr-1"></i>Progress to <strong>{{ $nextLevel->name }}</strong>
                    </span>
                    <span class="text-xs font-bold text-gray-700">{{ $visitsToNext }} {{ Str::plural('visit', $visitsToNext) }} away</span>
                </div>
                <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                    @php
                        $prevMin  = $customerBiz->loyaltyLevel?->min_visits ?? 0;
                        $range    = $nextLevel->min_visits - $prevMin;
                        $progress = $range > 0 ? min(100, round((($customerBiz->total_visits - $prevMin) / $range) * 100)) : 0;
                    @endphp
                    <div class="h-full brand-bg rounded-full transition-all" style="width: {{ $progress }}%"></div>
                </div>
            </div>
            @else
            <div class="p-3 bg-yellow-50 rounded-2xl flex items-center gap-2">
                <i class="fa-solid fa-crown text-yellow-500"></i>
                <span class="text-xs font-semibold text-yellow-800">You're at the highest loyalty level!</span>
            </div>
            @endif
        </div>
    </div>

    {{-- ── Active Redemption Codes ── --}}
    @if($activeRedemptions->isNotEmpty())
    <div class="px-4 mb-6">
        <h3 class="text-sm font-bold text-gray-800 mb-3">
            <i class="fa-solid fa-ticket mr-1 text-indigo-500"></i>Active Reward Codes
        </h3>
        <div class="space-y-3">
            @foreach($activeRedemptions as $redemption)
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-semibold text-gray-800">{{ $redemption->reward->name }}</span>
                    <span class="text-xs text-red-500 font-medium">
                        <i class="fa-solid fa-clock mr-0.5"></i>Exp: {{ $redemption->expires_at->format('H:i') }}
                    </span>
                </div>
                <div class="bg-gray-900 rounded-xl p-3 text-center">
                    <span class="font-mono text-xl font-bold text-white tracking-widest">{{ $redemption->redemption_code }}</span>
                </div>
                <p class="text-xs text-gray-400 text-center mt-2">
                    <i class="fa-solid fa-circle-info mr-0.5"></i>Show this code to staff to redeem
                </p>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ── Available Rewards ── --}}
    <div class="px-4 mb-6">
        <h3 class="text-sm font-bold text-gray-800 mb-3">
            <i class="fa-solid fa-gift mr-1 text-indigo-500"></i>Available Rewards
        </h3>
        @if($availableRewards->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 p-6 text-center">
            <i class="fa-solid fa-gift text-3xl text-gray-200 mb-2"></i>
            <p class="text-gray-400 text-sm">No rewards available right now.</p>
        </div>
        @else
        <div class="space-y-3">
            @foreach($availableRewards as $reward)
            <div class="bg-white rounded-2xl border {{ $reward->is_eligible ? 'border-gray-100 shadow-sm' : 'border-gray-100 opacity-70' }} p-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl brand-light flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-gift brand-text"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900">{{ $reward->name }}</p>
                        <p class="text-xs text-gray-500">
                            @if($reward->required_visits)
                            <i class="fa-solid fa-location-dot mr-0.5"></i>{{ $reward->required_visits }} visits required
                            @endif
                            @if($reward->required_points)
                            <i class="fa-solid fa-star mr-0.5"></i>{{ number_format($reward->required_points) }} points required
                            @endif
                        </p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-sm font-bold brand-text">{{ $reward->display_value }}</p>
                        @if($reward->expires_at)
                        <p class="text-xs text-gray-400">
                            <i class="fa-solid fa-calendar-xmark mr-0.5"></i>{{ $reward->expires_at->format('M d') }}
                        </p>
                        @endif
                    </div>
                </div>
                @if($reward->is_eligible)
                <button onclick="redeemReward({{ $reward->id }}, '{{ e($reward->name) }}')"
                    class="brand-bg text-white text-xs font-bold w-full py-2.5 rounded-xl mt-3 transition-all active:scale-95">
                    <i class="fa-solid fa-check mr-1"></i>Redeem Now
                </button>
                @else
                <div class="mt-3 bg-gray-50 rounded-xl py-2 px-3 text-xs text-gray-500 text-center">
                    <i class="fa-solid fa-lock mr-1"></i>{{ $reward->ineligible_reason }}
                </div>
                @endif
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- ── Recent Activity ── --}}
    @if($recentVisits->isNotEmpty())
    <div class="px-4 mb-6">
        <h3 class="text-sm font-bold text-gray-800 mb-3">
            <i class="fa-solid fa-clock-rotate-left mr-1 text-indigo-500"></i>Recent Activity
        </h3>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            @foreach($recentVisits as $visit)
            <div class="flex items-center gap-3 px-4 py-3 {{ !$loop->last ? 'border-b border-gray-50' : '' }}">
                <div class="w-8 h-8 rounded-lg brand-light flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-location-dot brand-text text-sm"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-800">Visit recorded</p>
                    <p class="text-xs text-gray-400">{{ $visit->visited_at->format('M d, Y · H:i') }}</p>
                </div>
                @if($visit->points_earned > 0)
                <span class="text-xs font-semibold brand-text">+{{ $visit->points_earned }} pts</span>
                @elseif($visit->stamps_earned > 0)
                <span class="text-xs font-semibold brand-text">+{{ $visit->stamps_earned }} stamp</span>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ── Referral Code ── --}}
    @if($customerBiz->referral_code)
    <div class="px-4 mb-6">
        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <h3 class="text-sm font-bold text-gray-800 mb-1">
                <i class="fa-solid fa-share-nodes mr-1 text-indigo-500"></i>Refer a Friend
            </h3>
            <p class="text-xs text-gray-500 mb-3">Share your code and earn bonus rewards when they visit.</p>
            <div class="flex items-center gap-2">
                <div class="flex-1 bg-gray-50 rounded-xl px-4 py-2.5 font-mono text-base font-bold text-gray-800 text-center tracking-wider">
                    {{ $customerBiz->referral_code }}
                </div>
                <button onclick="copyCode('{{ $customerBiz->referral_code }}')"
                    class="brand-bg text-white p-2.5 rounded-xl">
                    <i class="fa-solid fa-copy"></i>
                </button>
            </div>
        </div>
    </div>
    @endif

</div>

{{-- ── Redeem Modal ── --}}
<div id="redeem-modal" class="hidden fixed inset-0 z-50 flex items-end justify-center bg-black/50 p-4">
    <div class="bg-white rounded-3xl w-full max-w-sm p-6 shadow-xl mb-safe">
        <h3 class="text-lg font-bold text-gray-900 mb-1" id="modal-title">Redeem Reward?</h3>
        <p class="text-sm text-gray-500 mb-5" id="modal-desc">Are you sure you want to redeem this reward?</p>

        <div id="modal-loading" class="hidden text-center py-4">
            <i class="fa-solid fa-spinner fa-spin text-3xl brand-text"></i>
            <p class="text-sm text-gray-500 mt-3">Processing…</p>
        </div>

        <div id="modal-success" class="hidden text-center py-4">
            <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-3">
                <i class="fa-solid fa-circle-check text-green-500 text-3xl"></i>
            </div>
            <p class="text-lg font-bold text-gray-900 mb-1">Reward Unlocked!</p>
            <div class="bg-gray-900 rounded-2xl p-4 my-3">
                <p class="font-mono text-2xl font-bold text-white tracking-widest" id="modal-code">——</p>
            </div>
            <p class="text-xs text-gray-500">
                <i class="fa-solid fa-circle-info mr-1"></i>Show this code to staff. Valid for 24 hours.
            </p>
        </div>

        <div id="modal-actions" class="flex gap-3">
            <button onclick="closeModal()" class="flex-1 border border-gray-300 py-3 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50">
                <i class="fa-solid fa-xmark mr-1"></i>Cancel
            </button>
            <button id="confirm-btn" onclick="confirmRedeem()" class="flex-1 brand-bg text-white py-3 rounded-xl text-sm font-semibold">
                <i class="fa-solid fa-check mr-1"></i>Confirm
            </button>
        </div>

        <button id="done-btn" onclick="closeModal()" class="hidden w-full brand-bg text-white py-3 rounded-xl text-sm font-semibold mt-2">
            <i class="fa-solid fa-check mr-1"></i>Done
        </button>
    </div>
</div>

{{-- ── Notification Modal ── --}}
<div id="notification-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
    <div class="bg-white rounded-3xl shadow-xl w-full max-w-sm p-6 text-center">
        <div id="notification-icon" class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center mx-auto mb-3">
            <i class="fa-solid fa-circle-info text-blue-500 text-3xl"></i>
        </div>
        <h3 class="text-lg font-bold text-gray-900 mb-2" id="notification-title">Notification</h3>
        <p class="text-sm text-gray-600 mb-6" id="notification-message"></p>
        <button onclick="document.getElementById('notification-modal').classList.add('hidden')" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-xl transition-colors">
            <i class="fa-solid fa-check mr-1"></i>Okay
        </button>
    </div>
</div>

<script>
let currentRewardId = null;

function redeemReward(id, name) {
    currentRewardId = id;
    document.getElementById('modal-title').textContent = name;
    document.getElementById('modal-desc').textContent  = 'Confirm redemption of this reward?';
    document.getElementById('modal-loading').classList.add('hidden');
    document.getElementById('modal-success').classList.add('hidden');
    document.getElementById('modal-actions').classList.remove('hidden');
    document.getElementById('done-btn').classList.add('hidden');
    document.getElementById('redeem-modal').classList.remove('hidden');
}

async function confirmRedeem() {
    if (!currentRewardId) return;
    document.getElementById('modal-actions').classList.add('hidden');
    document.getElementById('modal-loading').classList.remove('hidden');
    try {
        const resp = await fetch(`{{ url('/my/' . $business->code . '/redeem') }}/${currentRewardId}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        });
        const data = await resp.json();
        document.getElementById('modal-loading').classList.add('hidden');
        if (data.success) {
            document.getElementById('modal-code').textContent = data.redemption_code;
            document.getElementById('modal-success').classList.remove('hidden');
            document.getElementById('done-btn').classList.remove('hidden');
        } else {
            showNotificationModal('Error', data.message, 'error');
            closeModal();
        }
    } catch(e) {
        showNotificationModal('Error', 'Something went wrong. Please try again.', 'error');
        closeModal();
    }
}

function closeModal() {
    document.getElementById('redeem-modal').classList.add('hidden');
    currentRewardId = null;
    if (!document.getElementById('modal-success').classList.contains('hidden')) {
        window.location.reload();
    }
}

function copyCode(code) {
    navigator.clipboard.writeText(code).then(() => {
        showNotificationModal('Success', 'Referral code copied!', 'success');
    });
}

// Global notification modal
function showNotificationModal(title, message, type = 'info') {
    const modal = document.getElementById('notification-modal');
    const titleEl = document.getElementById('notification-title');
    const messageEl = document.getElementById('notification-message');
    const iconEl = document.getElementById('notification-icon');
    
    titleEl.textContent = title;
    messageEl.textContent = message;
    
    // Update styling based on type
    const iconClass = type === 'success' ? 'fa-circle-check text-green-500' : 
                      type === 'error' ? 'fa-circle-exclamation text-red-500' : 
                      'fa-circle-info text-blue-500';
    const bgClass = type === 'success' ? 'bg-green-100' : 
                    type === 'error' ? 'bg-red-100' : 
                    'bg-blue-100';
    
    iconEl.className = `fa-solid ${iconClass} text-3xl`;
    iconEl.parentElement.className = `w-16 h-16 rounded-full ${bgClass} flex items-center justify-center mx-auto mb-3`;
    
    modal.classList.remove('hidden');
}
</script>
</body>
</html>
