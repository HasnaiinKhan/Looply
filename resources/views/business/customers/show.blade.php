@extends('layouts.business')
@section('title', $customerBiz->user->name)
@section('page-title', $customerBiz->user->name)
@section('page-subtitle', 'Customer profile and loyalty history')

@section('content')
<div class="w-full space-y-6">

    {{-- Back --}}
    <a href="{{ route('business.customers.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700">
        <i class="fa-solid fa-arrow-left w-4 h-4"></i>
        Back to Customers
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ── Profile Card ── --}}
        <div class="lg:col-span-1 space-y-4">
            <div class="bg-white rounded-2xl border border-gray-100 p-6 text-center">
                <img src="{{ $customerBiz->user->avatar_url }}" class="w-20 h-20 rounded-full mx-auto mb-3" alt="">
                <h2 class="text-lg font-bold text-gray-900">{{ $customerBiz->user->name }}</h2>
                <p class="text-sm text-gray-500">{{ $customerBiz->user->phone ?? '-' }}</p>
                @if($customerBiz->loyaltyLevel)
                <div class="inline-flex items-center gap-1.5 mt-2 px-3 py-1 rounded-full text-xs font-semibold"
                    style="background: {{ $customerBiz->loyaltyLevel->color }}22; color: {{ $customerBiz->loyaltyLevel->color }}">
                    {{ $customerBiz->loyaltyLevel->name }} Member
                </div>
                @endif
                <p class="text-xs text-gray-400 mt-2">Member since {{ $customerBiz->joined_at->format('M d, Y') }}</p>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-5">
                <h3 class="text-sm font-semibold text-gray-800 mb-4">Loyalty Summary</h3>
                <div class="space-y-3">
                    @php
                        $metrics = [
                            ['label' => 'Total Visits',       'value' => $customerBiz->total_visits],
                            ['label' => 'Available Points',   'value' => number_format($customerBiz->available_points)],
                            ['label' => 'Total Points Earned','value' => number_format($customerBiz->total_points)],
                            ['label' => 'Points Redeemed',    'value' => number_format($customerBiz->redeemed_points)],
                            ['label' => 'Total Stamps',       'value' => $customerBiz->total_stamps],
                            ['label' => 'Total Referrals',    'value' => $customerBiz->total_referrals],
                        ];
                    @endphp
                    @foreach($metrics as $m)
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-500">{{ $m['label'] }}</span>
                        <span class="text-sm font-bold text-gray-800">{{ $m['value'] }}</span>
                    </div>
                    @endforeach
                    <div class="pt-2 border-t border-gray-100">
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-500">Last Visit</span>
                            <span class="text-xs font-medium text-gray-700">{{ $customerBiz->last_visit_at?->diffForHumans() ?? 'Never' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Activity ── --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Recent Visits --}}
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-900">Visit History</h3>
                </div>
                @if($recentVisits->isEmpty())
                <div class="text-center py-8 text-gray-400 text-sm">No visits recorded.</div>
                @else
                <div class="divide-y divide-gray-50">
                    @foreach($recentVisits as $visit)
                    <div class="px-6 py-3 flex items-center gap-4">
                        <div class="w-8 h-8 rounded-lg bg-green-50 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-location-dot w-4 h-4 text-green-500"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-800">Visit at {{ $visit->branch?->name ?? 'Main Branch' }}</p>
                            <p class="text-xs text-gray-400">{{ $visit->visited_at->format('M d, Y · H:i') }}</p>
                        </div>
                        <div class="text-right">
                            @if($visit->points_earned > 0)
                            <span class="text-xs font-bold text-indigo-600">+{{ $visit->points_earned }} pts</span>
                            @elseif($visit->stamps_earned > 0)
                            <span class="text-xs font-bold text-purple-600">+{{ $visit->stamps_earned }} stamp</span>
                            @endif
                            @if($visit->spend_amount)
                            <p class="text-xs text-gray-400 mt-0.5">₹{{ number_format($visit->spend_amount) }}</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Recent Redemptions --}}
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-900">Reward Redemptions</h3>
                </div>
                @if($recentRedemptions->isEmpty())
                <div class="text-center py-8 text-gray-400 text-sm">No redemptions yet.</div>
                @else
                <div class="divide-y divide-gray-50">
                    @foreach($recentRedemptions as $r)
                    <div class="px-6 py-3 flex items-center gap-4">
                        <div class="w-8 h-8 rounded-lg bg-purple-50 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-gift text-purple-500 text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-800">{{ $r->reward->name }}</p>
                            <p class="text-xs font-mono text-gray-400">{{ $r->redemption_code }}</p>
                        </div>
                        <span class="text-xs px-2.5 py-1 rounded-full font-medium
                            {{ $r->status === 'verified' ? 'bg-green-50 text-green-700' : ($r->status === 'pending' ? 'bg-yellow-50 text-yellow-700' : 'bg-gray-100 text-gray-500') }}">
                            {{ ucfirst($r->status) }}
                        </span>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection
