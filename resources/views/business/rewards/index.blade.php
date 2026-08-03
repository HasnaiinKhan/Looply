@extends('layouts.business')
@section('title', 'Rewards')
@section('page-title', 'Rewards')
@section('page-subtitle', 'Create rewards that bring customers back')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div></div>
        <a href="{{ route('business.rewards.create') }}"
            class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-colors">
            <i class="fa-solid fa-plus w-4 h-4"></i>
            Create Reward
        </a>
    </div>

    @if($rewards->isEmpty())
    <div class="bg-white rounded-2xl border border-gray-100 p-16 text-center">
        <i class="fa-solid fa-gift text-5xl text-gray-200 mb-4"></i>
        <h3 class="text-xl font-bold text-gray-800 mb-2">No rewards yet</h3>
        <p class="text-gray-500 text-sm mb-6 max-w-sm mx-auto">Create rewards to incentivize customers to return. Discounts, free items, BOGO - you decide.</p>
        <a href="{{ route('business.rewards.create') }}"
            class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-3 rounded-xl transition-colors">
            Create your first reward
        </a>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach($rewards as $reward)
        <div class="bg-white rounded-2xl border border-gray-100 p-5 hover:shadow-sm transition-shadow {{ !$reward->is_active ? 'opacity-60' : '' }}">
            <div class="flex items-start justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-gift text-indigo-500"></i>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="toggleReward({{ $reward->id }}, this)"
                        class="relative inline-flex h-5 w-9 flex-shrink-0 rounded-full border-2 border-transparent transition-colors {{ $reward->is_active ? 'bg-indigo-600' : 'bg-gray-300' }}"
                        data-active="{{ $reward->is_active ? '1' : '0' }}">
                        <span class="pointer-events-none inline-block h-4 w-4 rounded-full bg-white shadow transform transition-transform {{ $reward->is_active ? 'translate-x-4' : 'translate-x-0' }}"></span>
                    </button>
                </div>
            </div>

            <h3 class="font-semibold text-gray-900 mb-0.5">{{ $reward->name }}</h3>
            <p class="text-2xl font-extrabold text-indigo-600 mb-2">{{ $reward->display_value }}</p>

            @if($reward->description)
            <p class="text-xs text-gray-500 mb-3 line-clamp-2">{{ $reward->description }}</p>
            @endif

            <div class="flex flex-wrap gap-1.5 mb-4">
                @if($reward->required_visits)
                <span class="text-xs bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full">{{ $reward->required_visits }} visits</span>
                @endif
                @if($reward->required_points)
                <span class="text-xs bg-purple-50 text-purple-600 px-2 py-0.5 rounded-full">{{ number_format($reward->required_points) }} pts</span>
                @endif
                @if($reward->expires_at)
                <span class="text-xs {{ $reward->expires_at->isPast() ? 'bg-red-50 text-red-600' : 'bg-gray-100 text-gray-500' }} px-2 py-0.5 rounded-full">
                    {{ $reward->expires_at->isPast() ? 'Expired' : 'Exp: ' . $reward->expires_at->format('M d') }}
                </span>
                @endif
            </div>

            <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                <span class="text-xs text-gray-400">{{ $reward->redemptions_count }} redeemed</span>
                <div class="flex gap-1">
                    <a href="{{ route('business.rewards.edit', $reward->id) }}"
                        class="p-1.5 hover:bg-gray-100 rounded-lg text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fa-solid fa-pen w-4 h-4"></i>
                    </a>
                    <form id="delete-reward-{{ $reward->id }}" action="{{ route('business.rewards.destroy', $reward->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="button" onclick="showConfirmModal('Delete this reward?', () => document.getElementById('delete-reward-{{ $reward->id }}').submit())" class="p-1.5 hover:bg-red-50 rounded-lg text-gray-400 hover:text-red-500 transition-colors">
                            <i class="fa-solid fa-trash w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
// Global confirmation modal
function showConfirmModal(message, onConfirm) {
    document.getElementById('confirm-message').textContent = message;
    document.getElementById('confirm-modal').classList.remove('hidden');
    document.getElementById('confirm-btn-confirm').onclick = () => {
        document.getElementById('confirm-modal').classList.add('hidden');
        onConfirm();
    };
}

function closeConfirmModal() {
    document.getElementById('confirm-modal').classList.add('hidden');
}

async function toggleReward(id, btn) {
    try {
        const resp = await fetch(`{{ url('/dashboard/rewards') }}/${id}/toggle`, {
            method: 'PATCH',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        });
        const data = await resp.json();
        btn.dataset.active = data.is_active ? '1' : '0';
        btn.className = `relative inline-flex h-5 w-9 flex-shrink-0 rounded-full border-2 border-transparent transition-colors ${data.is_active ? 'bg-indigo-600' : 'bg-gray-300'}`;
        btn.querySelector('span').className = `pointer-events-none inline-block h-4 w-4 rounded-full bg-white shadow transform transition-transform ${data.is_active ? 'translate-x-4' : 'translate-x-0'}`;
        btn.closest('.bg-white')?.classList.toggle('opacity-60', !data.is_active);
    } catch(e) {}
}
</script>
@endpush

{{-- ── Confirmation Modal ── --}}
<div id="confirm-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-exclamation text-red-600 text-lg"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Confirm Action</h3>
        </div>
        <p class="text-sm text-gray-600 mb-6" id="confirm-message"></p>
        <div class="flex gap-3">
            <button onclick="closeConfirmModal()" class="flex-1 border border-gray-300 text-gray-700 font-medium py-2.5 rounded-lg hover:bg-gray-50 transition-colors">
                <i class="fa-solid fa-xmark mr-1"></i>Cancel
            </button>
            <button id="confirm-btn-confirm" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-medium py-2.5 rounded-lg transition-colors">
                <i class="fa-solid fa-check mr-1"></i>Delete
            </button>
        </div>
    </div>
</div>
