@extends('layouts.app')
@section('title', 'Super Admin')

@section('content')
<div class="min-h-screen bg-gray-900 text-white">

    {{-- Header --}}
    <div class="bg-gray-800 border-b border-gray-700 px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-indigo-500 flex items-center justify-center">
                <i class="fa-solid fa-heart text-white text-sm"></i>
            </div>
            <span class="font-bold text-lg">Looply Admin</span>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="text-gray-400 hover:text-white text-sm">
                <i class="fa-solid fa-right-from-bracket mr-1"></i>Logout
            </button>
        </form>
    </div>

    <div class="max-w-7xl mx-auto p-6 space-y-6">

        {{-- Stats --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @php
                $adminStats = [
                    ['label' => 'Total Businesses', 'value' => $stats['total_businesses'],              'fa' => 'fa-solid fa-store',        'sub' => $stats['active_businesses'] . ' active'],
                    ['label' => 'On Trial',          'value' => $stats['trial_businesses'],              'fa' => 'fa-solid fa-clock',        'sub' => 'Free trial accounts'],
                    ['label' => 'Total Customers',   'value' => number_format($stats['total_customers']),'fa' => 'fa-solid fa-users',        'sub' => 'Across all businesses'],
                    ['label' => 'QR Scans',          'value' => number_format($stats['total_qr_scans']), 'fa' => 'fa-solid fa-qrcode',      'sub' => 'Total all time'],
                ];
            @endphp
            @foreach($adminStats as $s)
            <div class="bg-gray-800 rounded-2xl p-5 border border-gray-700">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-xl bg-indigo-500/20 flex items-center justify-center">
                        <i class="{{ $s['fa'] }} text-indigo-400"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold text-white">{{ $s['value'] }}</p>
                <p class="text-sm text-gray-400 mt-0.5">{{ $s['label'] }}</p>
                <p class="text-xs text-gray-500 mt-0.5">{{ $s['sub'] }}</p>
            </div>
            @endforeach
        </div>

        {{-- Recent Businesses --}}
        <div class="bg-gray-800 rounded-2xl border border-gray-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-700 flex items-center justify-between">
                <h3 class="font-semibold text-white">
                    <i class="fa-solid fa-store mr-2 text-indigo-400"></i>Recent Businesses
                </h3>
                <a href="{{ route('admin.businesses') }}" class="text-xs text-indigo-400 hover:text-indigo-300">
                    View all <i class="fa-solid fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="divide-y divide-gray-700">
                @foreach($recentBusinesses as $biz)
                <div class="px-6 py-4 flex items-center gap-4">
                    <img src="{{ $biz->logo_url }}" class="w-10 h-10 rounded-xl object-cover bg-gray-700 flex-shrink-0" alt="">
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-white text-sm truncate">{{ $biz->name }}</p>
                        <p class="text-xs text-gray-400">
                            <i class="fa-solid fa-user mr-0.5"></i>{{ $biz->owner->name }}
                            @if($biz->category)
                            · <i class="fa-solid fa-tag mr-0.5"></i>{{ $biz->category->name }}
                            @endif
                        </p>
                    </div>
                    <span class="text-xs px-2.5 py-1 rounded-full font-medium flex-shrink-0
                        {{ $biz->status === 'active' ? 'bg-green-500/20 text-green-400' : ($biz->status === 'trial' ? 'bg-yellow-500/20 text-yellow-400' : 'bg-red-500/20 text-red-400') }}">
                        @if($biz->status === 'active') <i class="fa-solid fa-circle-check mr-0.5"></i>
                        @elseif($biz->status === 'trial') <i class="fa-solid fa-clock mr-0.5"></i>
                        @else <i class="fa-solid fa-ban mr-0.5"></i>
                        @endif
                        {{ ucfirst($biz->status) }}
                    </span>
                    <form action="{{ route('admin.businesses.toggle', $biz->id) }}" method="POST" class="flex-shrink-0">
                        @csrf @method('PATCH')
                        <button class="text-xs text-gray-400 hover:text-white border border-gray-600 hover:border-gray-400 px-3 py-1.5 rounded-lg transition-colors">
                            @if($biz->status === 'suspended')
                            <i class="fa-solid fa-circle-check mr-1"></i>Activate
                            @else
                            <i class="fa-solid fa-ban mr-1"></i>Suspend
                            @endif
                        </button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Top businesses by visits --}}
        <div class="bg-gray-800 rounded-2xl border border-gray-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-700">
                <h3 class="font-semibold text-white">
                    <i class="fa-solid fa-trophy mr-2 text-yellow-400"></i>Most Active Businesses
                </h3>
            </div>
            <div class="divide-y divide-gray-700">
                @foreach($topBusinesses as $i => $biz)
                <div class="px-6 py-3 flex items-center gap-4">
                    <span class="text-sm font-bold w-6 {{ $i === 0 ? 'text-yellow-400' : ($i === 1 ? 'text-gray-400' : ($i === 2 ? 'text-orange-400' : 'text-gray-600')) }}">#{{ $i+1 }}</span>
                    <img src="{{ $biz->logo_url }}" class="w-8 h-8 rounded-lg object-cover bg-gray-700 flex-shrink-0" alt="">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-white truncate">{{ $biz->name }}</p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-sm font-bold text-indigo-400">{{ number_format($biz->visits_count) }}</p>
                        <p class="text-xs text-gray-500">visits</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
@endsection
