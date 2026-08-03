@extends('layouts.business')
@section('title', 'Create Reward')
@section('page-title', 'Create Reward')

@section('content')
<div class="max-w-2xl">

    <a href="{{ route('business.rewards.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700 mb-6">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Rewards
    </a>

    <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <form action="{{ route('business.rewards.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- Name --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Reward Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                    placeholder="e.g. Free Coffee, 10% OFF, Birthday Special">
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Type --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Reward Type <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-2" id="reward-type-grid">
                    @php
                        $types = [
                            ['value' => 'discount_amount',     'label' => 'Amount Off',   'fa' => 'fa-solid fa-indian-rupee-sign'],
                            ['value' => 'discount_percentage', 'label' => 'Percent Off',  'fa' => 'fa-solid fa-percent'],
                            ['value' => 'free_product',        'label' => 'Free Product', 'fa' => 'fa-solid fa-box-open'],
                            ['value' => 'free_service',        'label' => 'Free Service', 'fa' => 'fa-solid fa-scissors'],
                            ['value' => 'bogo',                'label' => 'Buy 1 Get 1',  'fa' => 'fa-solid fa-tags'],
                            ['value' => 'custom',              'label' => 'Custom',       'fa' => 'fa-solid fa-gift'],
                        ];
                    @endphp
                    @foreach($types as $type)
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="{{ $type['value'] }}"
                            {{ old('type', 'discount_amount') === $type['value'] ? 'checked' : '' }}
                            class="sr-only peer" onchange="updateTypeFields()">
                        <div class="flex items-center gap-2 p-3 rounded-xl border-2 border-gray-200 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 hover:border-gray-300 transition-all">
                            <i class="{{ $type['fa'] }} text-indigo-400 w-4 text-center"></i>
                            <span class="text-xs font-medium text-gray-700">{{ $type['label'] }}</span>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Dynamic value fields --}}
            <div id="field-discount_amount">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Discount Amount (₹)</label>
                <input type="number" name="discount_amount" value="{{ old('discount_amount') }}" min="0" step="0.01"
                    class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                    placeholder="50">
            </div>
            <div id="field-discount_percentage" class="hidden">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Discount Percentage (%)</label>
                <input type="number" name="discount_percentage" value="{{ old('discount_percentage') }}" min="0" max="100" step="0.01"
                    class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                    placeholder="10">
            </div>
            <div id="field-free_item" class="hidden">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Free Item Name</label>
                <input type="text" name="free_item_name" value="{{ old('free_item_name') }}"
                    class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                    placeholder="e.g. Cappuccino, Haircut, Dessert">
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Description <span class="text-gray-400 font-normal">(optional)</span></label>
                <textarea name="description" rows="2"
                    class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none resize-none"
                    placeholder="Tell customers more about this reward…">{{ old('description') }}</textarea>
            </div>

            {{-- Requirements --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Requirements to Unlock <span class="text-gray-400 font-normal">(set at least one)</span></label>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Visits Required</label>
                        <input type="number" name="required_visits" value="{{ old('required_visits') }}" min="0"
                            class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm text-center focus:ring-2 focus:ring-indigo-500 outline-none"
                            placeholder="e.g. 10">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Points Required</label>
                        <input type="number" name="required_points" value="{{ old('required_points') }}" min="0"
                            class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm text-center focus:ring-2 focus:ring-indigo-500 outline-none"
                            placeholder="e.g. 500">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Stamps Required</label>
                        <input type="number" name="required_stamps" value="{{ old('required_stamps') }}" min="0"
                            class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm text-center focus:ring-2 focus:ring-indigo-500 outline-none"
                            placeholder="e.g. 5">
                    </div>
                </div>
            </div>

            {{-- Validity --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Start Date</label>
                    <input type="date" name="starts_at" value="{{ old('starts_at') }}"
                        class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Expiry Date</label>
                    <input type="date" name="expires_at" value="{{ old('expires_at') }}"
                        class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
            </div>

            {{-- Limits --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Total Usage Limit</label>
                    <input type="number" name="usage_limit" value="{{ old('usage_limit') }}" min="1"
                        class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm text-center focus:ring-2 focus:ring-indigo-500 outline-none"
                        placeholder="Unlimited">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Per Customer Limit</label>
                    <input type="number" name="per_customer_limit" value="{{ old('per_customer_limit', 1) }}" min="1"
                        class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm text-center focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
            </div>

            {{-- Active toggle --}}
            <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-xl">
                <label class="flex items-center gap-2 cursor-pointer">
                    <div class="relative">
                        <input type="checkbox" name="is_active" id="is_active" {{ old('is_active', '1') ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-10 h-5 bg-gray-300 rounded-full peer peer-checked:bg-indigo-600 transition-colors"></div>
                        <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transform transition-transform peer-checked:translate-x-5"></div>
                    </div>
                    <span class="text-sm font-medium text-gray-700">Active (visible to customers)</span>
                </label>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('business.rewards.index') }}" class="flex-1 text-center py-3 rounded-xl border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-xl transition-colors text-sm">
                    Create Reward
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function updateTypeFields() {
    const type = document.querySelector('input[name="type"]:checked')?.value;
    document.getElementById('field-discount_amount').classList.toggle('hidden', type !== 'discount_amount');
    document.getElementById('field-discount_percentage').classList.toggle('hidden', type !== 'discount_percentage');
    document.getElementById('field-free_item').classList.toggle('hidden', !['free_product','free_service'].includes(type));
}
document.addEventListener('DOMContentLoaded', updateTypeFields);
</script>
@endpush
