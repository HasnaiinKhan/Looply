@extends('layouts.business')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Welcome back, ' . auth()->user()->name)

@section('content')
<div class="space-y-6">

    {{-- ── Trial Banner ── --}}
    @if($business->isTrial() && $business->trial_ends_at)
    <div class="flex items-center gap-3 bg-amber-50 border border-amber-200 text-amber-800 px-5 py-3.5 rounded-xl text-sm">
        <i class="fa-solid fa-clock text-amber-500 flex-shrink-0"></i>
        <span>Your free trial ends on <strong>{{ $business->trial_ends_at->format('M d, Y') }}</strong> ({{ $business->trial_ends_at->diffForHumans() }}).</span>
        <a href="{{ route('business.upgrade.index') }}" class="ml-auto font-semibold text-amber-700 hover:text-amber-900 whitespace-nowrap transition-colors hover:text-amber-800">Upgrade now <i class="fa-solid fa-arrow-right ml-1"></i></a>
    </div>
    @endif

    {{-- ── Stats Grid ── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $stats = [
                ['label' => 'Total Customers',   'value' => number_format($totalCustomers),            'fa' => 'fa-solid fa-users',          'color' => 'indigo', 'sub' => '+' . $newCustomersThisMonth . ' this month'],
                ['label' => 'Visits Today',       'value' => number_format($totalVisitsToday),          'fa' => 'fa-solid fa-location-dot',   'color' => 'emerald','sub' => number_format($totalVisitsThisMonth) . ' this month'],
                ['label' => 'Returning Customers','value' => number_format($returningCustomers),        'fa' => 'fa-solid fa-rotate',         'color' => 'blue',   'sub' => 'Visited more than once'],
                ['label' => 'Rewards Redeemed',   'value' => number_format($rewardsRedeemedThisMonth),  'fa' => 'fa-solid fa-gift',           'color' => 'purple', 'sub' => $activeRewards . ' active rewards'],
            ];
        @endphp

        @foreach($stats as $stat)
        <div class="bg-white rounded-2xl border border-gray-100 p-5 hover:shadow-sm transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-{{ $stat['color'] }}-50 flex items-center justify-center">
                    <i class="{{ $stat['fa'] }} text-{{ $stat['color'] }}-500"></i>
                </div>
                <span class="text-xs font-medium text-{{ $stat['color'] }}-600 bg-{{ $stat['color'] }}-50 px-2 py-0.5 rounded-full">Live</span>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $stat['value'] }}</p>
            <p class="text-sm font-medium text-gray-700 mt-0.5">{{ $stat['label'] }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $stat['sub'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- ── Re-engagement Alert ── --}}
    @if($inactiveLast30 > 0)
    <div class="flex items-center gap-4 bg-orange-50 border border-orange-200 rounded-2xl p-5">
        <div class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center flex-shrink-0">
            <i class="fa-solid fa-moon text-orange-500"></i>
        </div>
        <div>
            <p class="font-semibold text-orange-900 text-sm">{{ number_format($inactiveLast30) }} customers haven't visited in 30+ days</p>
            <p class="text-orange-700 text-xs mt-0.5">Send a re-engagement campaign to bring them back.</p>
        </div>
        <a href="{{ route('business.customers.index', ['status' => 'inactive']) }}"
            class="ml-auto bg-orange-500 hover:bg-orange-600 text-white text-xs font-semibold px-4 py-2 rounded-lg whitespace-nowrap transition-colors">
            View Customers
        </a>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ── Visit Chart ── --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-semibold text-gray-900">Daily Visits - Last 14 Days</h3>
                <span class="text-xs text-gray-400">Verified visits only</span>
            </div>
            <div style="height: 200px;">
                <canvas id="visitChart"></canvas>
            </div>
        </div>

        {{-- ── QR Performance ── --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-semibold text-gray-900">QR Performance</h3>
                <a href="{{ route('business.qr-codes.index') }}" class="text-xs text-indigo-600 hover:text-indigo-500 font-medium">Manage <i class="fa-solid fa-arrow-right ml-0.5"></i></a>
            </div>
            @if($qrCodes->isEmpty())
            <div class="text-center py-8">
                <i class="fa-solid fa-qrcode text-4xl text-gray-200 mb-3"></i>
                <p class="text-gray-400 text-sm">No QR codes yet.</p>
                <a href="{{ route('business.qr-codes.index') }}" class="text-indigo-600 text-xs font-medium mt-1 inline-block">Create your first QR <i class="fa-solid fa-arrow-right ml-0.5"></i></a>
            </div>
            @else
            <div class="space-y-3">
                @foreach($qrCodes as $qr)
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-qrcode text-indigo-500 text-sm"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 truncate">{{ $qr->name }}</p>
                        <p class="text-xs text-gray-400">{{ number_format($qr->total_scans) }} scans</p>
                    </div>
                    <div class="text-sm font-bold text-gray-700">{{ number_format($qr->total_scans) }}</div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- ── Top Customers ── --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-semibold text-gray-900">Top Loyal Customers</h3>
                <a href="{{ route('business.customers.index') }}" class="text-xs text-indigo-600 hover:text-indigo-500 font-medium">View all <i class="fa-solid fa-arrow-right ml-0.5"></i></a>
            </div>
            @if($topCustomers->isEmpty())
            <div class="text-center py-8">
                <i class="fa-solid fa-users text-4xl text-gray-200 mb-3"></i>
                <p class="text-gray-400 text-sm">No customers yet.</p>
                <p class="text-xs text-gray-400 mt-1">Share your QR code to start growing.</p>
            </div>
            @else
            <div class="space-y-3">
                @foreach($topCustomers as $index => $cb)
                <div class="flex items-center gap-3">
                    <span class="w-6 text-sm font-bold {{ $index === 0 ? 'text-yellow-500' : ($index === 1 ? 'text-gray-400' : ($index === 2 ? 'text-orange-400' : 'text-gray-300')) }}">
                        #{{ $index + 1 }}
                    </span>
                    <img src="{{ $cb->user->avatar_url }}" class="w-8 h-8 rounded-full" alt="">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 truncate">{{ $cb->user->name }}</p>
                        <p class="text-xs text-gray-400">{{ $cb->last_visit_at?->diffForHumans() ?? 'Never' }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-gray-700">{{ $cb->total_visits }}</p>
                        <p class="text-xs text-gray-400">visits</p>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- ── Recent Visits ── --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-semibold text-gray-900">Recent Visits</h3>
                <span class="text-xs text-gray-400">Today: {{ $totalVisitsToday }}</span>
            </div>
            @if($recentVisits->isEmpty())
            <div class="text-center py-8">
                <i class="fa-solid fa-location-dot text-4xl text-gray-200 mb-3"></i>
                <p class="text-gray-400 text-sm">No visits recorded yet.</p>
            </div>
            @else
            <div class="space-y-3 max-h-64 overflow-y-auto">
                @foreach($recentVisits as $visit)
                <div class="flex items-center gap-3">
                    <img src="{{ $visit->customer->avatar_url }}" class="w-8 h-8 rounded-full flex-shrink-0" alt="">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 truncate">{{ $visit->customer->name }}</p>
                        <p class="text-xs text-gray-400">{{ $visit->branch?->name ?? 'Main Branch' }}</p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-xs text-gray-500">{{ $visit->visited_at->format('H:i') }}</p>
                        @if($visit->points_earned > 0)
                        <p class="text-xs font-semibold text-indigo-500">+{{ $visit->points_earned }} pts</p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

</div>
@endsection

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endpush

@push('scripts')
<script>
const ctx = document.getElementById('visitChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($visitChart['labels']) !!},
        datasets: [{
            label: 'Visits',
            data: {!! json_encode($visitChart['data']) !!},
            backgroundColor: 'rgba(99, 102, 241, 0.15)',
            borderColor: 'rgba(99, 102, 241, 0.8)',
            borderWidth: 2,
            borderRadius: 6,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 11 } } },
            y: { beginAtZero: true, ticks: { precision: 0, font: { size: 11 } }, grid: { color: 'rgba(0,0,0,0.04)' } }
        }
    }
});
</script>
@endpush
