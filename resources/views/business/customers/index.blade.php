@extends('layouts.business')
@section('title', 'Customers')
@section('page-title', 'Customers')
@section('page-subtitle', 'Manage and understand your customer base')

@section('content')
<div class="w-full space-y-6">

    {{-- ── Filters ── --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-4">
        <form method="GET" class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-52">
                <label class="block text-xs font-medium text-gray-600 mb-1.5">Search</label>
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, phone or email…"
                        class="w-full pl-9 pr-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none">
                </div>
            </div>
            <div class="w-40">
                <label class="block text-xs font-medium text-gray-600 mb-1.5">Status</label>
                <select name="status" class="w-full border border-gray-300 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">All Status</option>
                    <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Active</option>
                    <option value="at_risk"  {{ request('status') === 'at_risk'  ? 'selected' : '' }}>At Risk</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="w-40">
                <label class="block text-xs font-medium text-gray-600 mb-1.5">Level</label>
                <select name="level_id" class="w-full border border-gray-300 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">All Levels</option>
                    @foreach($levels as $level)
                    <option value="{{ $level->id }}" {{ request('level_id') == $level->id ? 'selected' : '' }}>{{ $level->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-colors">
                Filter
            </button>
            @if(request()->hasAny(['search','status','level_id']))
            <a href="{{ route('business.customers.index') }}" class="text-sm text-gray-400 hover:text-gray-600 py-2.5 px-3">Clear</a>
            @endif
        </form>
    </div>

    {{-- ── Table ── --}}
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-900">
                Customers
                <span class="text-gray-400 font-normal text-sm ml-1">({{ $customers->total() }})</span>
            </h3>
        </div>

        @if($customers->isEmpty())
        <div class="text-center py-16">
            <i class="fa-solid fa-users text-5xl text-gray-200 mb-3"></i>
            <p class="font-semibold text-gray-700">No customers yet</p>
            <p class="text-sm text-gray-400 mt-1">Share your QR code to start growing your customer base.</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wide bg-gray-50">
                        <th class="px-6 py-3">Customer</th>
                        <th class="px-4 py-3">Level</th>
                        <th class="px-4 py-3 text-center">Visits</th>
                        <th class="px-4 py-3 text-center">Points</th>
                        <th class="px-4 py-3">Last Visit</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($customers as $cb)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $cb->user->avatar_url }}" class="w-9 h-9 rounded-full flex-shrink-0" alt="">
                                <div class="min-w-0">
                                    <p class="font-medium text-gray-900 text-sm truncate">{{ $cb->user->name }}</p>
                                    <p class="text-xs text-gray-400 truncate">{{ $cb->user->phone ?? $cb->user->email ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4">
                            @if($cb->loyaltyLevel)
                            <span class="inline-flex items-center gap-1 text-xs font-medium px-2.5 py-1 rounded-full"
                                style="background: {{ $cb->loyaltyLevel->color }}22; color: {{ $cb->loyaltyLevel->color }}">
                                {{ $cb->loyaltyLevel->name }}
                            </span>
                            @else
                            <span class="text-xs text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-4 text-center">
                            <span class="text-sm font-bold text-gray-700">{{ $cb->total_visits }}</span>
                        </td>
                        <td class="px-4 py-4 text-center">
                            <span class="text-sm font-semibold text-indigo-600">{{ number_format($cb->available_points) }}</span>
                        </td>
                        <td class="px-4 py-4">
                            <span class="text-xs text-gray-500">{{ $cb->last_visit_at?->diffForHumans() ?? 'Never' }}</span>
                        </td>
                        <td class="px-4 py-4">
                            @php
                                $statusColors = ['active' => 'emerald', 'at_risk' => 'yellow', 'inactive' => 'red', 'lost' => 'gray'];
                                $color = $statusColors[$cb->engagement_status] ?? 'gray';
                            @endphp
                            <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-{{ $color }}-50 text-{{ $color }}-700">
                                {{ ucfirst(str_replace('_', ' ', $cb->engagement_status)) }}
                            </span>
                        </td>
                        <td class="px-4 py-4">
                            <a href="{{ route('business.customers.show', $cb->id) }}"
                                class="text-xs text-indigo-600 hover:text-indigo-500 font-medium">
                                View →
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-100">
            {{ $customers->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
