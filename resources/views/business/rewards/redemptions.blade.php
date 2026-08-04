@extends('layouts.business')
@section('title', 'Redemptions')
@section('page-title', 'Reward Redemptions')

@section('content')
<div class="w-full bg-white rounded-2xl border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-semibold text-gray-900">All Redemptions <span class="text-gray-400 font-normal text-sm">({{ $redemptions->total() }})</span></h3>
        <button onclick="document.getElementById('verify-modal').classList.remove('hidden')"
            class="flex items-center gap-2 bg-indigo-50 text-indigo-600 text-xs font-semibold px-4 py-2 rounded-lg hover:bg-indigo-100 transition-colors">
            <i class="fa-solid fa-circle-check w-4 h-4"></i>
            Verify Code
        </button>
    </div>

    @if($redemptions->isEmpty())
    <div class="text-center py-12">
        <i class="fa-solid fa-ticket text-4xl text-gray-200 mb-3"></i>
        <p class="text-gray-500 text-sm">No redemptions yet.</p>
    </div>
    @else
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wide">
                <tr>
                    <th class="px-6 py-3 text-left">Customer</th>
                    <th class="px-4 py-3 text-left">Reward</th>
                    <th class="px-4 py-3 text-left">Code</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Date</th>
                    <th class="px-4 py-3 text-left">Verified By</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($redemptions as $r)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-3">
                        <div class="flex items-center gap-2">
                            <img src="{{ $r->customer->avatar_url }}" class="w-7 h-7 rounded-full" alt="">
                            <span class="text-sm font-medium text-gray-800">{{ $r->customer->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $r->reward->name }}</td>
                    <td class="px-4 py-3">
                        <span class="font-mono text-sm font-bold text-gray-800 bg-gray-100 px-2 py-0.5 rounded">{{ $r->redemption_code }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="text-xs px-2.5 py-1 rounded-full font-medium
                            {{ $r->status === 'verified' ? 'bg-green-50 text-green-700' : ($r->status === 'pending' ? 'bg-yellow-50 text-yellow-700' : 'bg-gray-100 text-gray-500') }}">
                            {{ ucfirst($r->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-500">{{ $r->created_at->format('M d, Y') }}</td>
                    <td class="px-4 py-3 text-xs text-gray-500">{{ $r->verifiedBy?->name ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $redemptions->links() }}
    </div>
    @endif
</div>
@endsection
