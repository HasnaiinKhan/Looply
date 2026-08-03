@extends('layouts.business')
@section('title', 'Settings')
@section('page-title', 'Settings')

@section('content')
<div class="max-w-3xl space-y-6">

    {{-- ── Business Profile ── --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-900 mb-5">Business Profile</h3>
        <form action="{{ route('business.settings.profile') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')

            <div class="flex items-center gap-4">
                <img src="{{ $business->logo_url }}" class="w-16 h-16 rounded-xl object-cover" id="logo-preview-img" alt="">
                <div>
                    <label for="logo-upload" class="cursor-pointer text-sm font-medium text-indigo-600 hover:text-indigo-500">Change logo</label>
                    <input type="file" id="logo-upload" name="logo" accept="image/*" class="sr-only"
                        onchange="previewImg(this, 'logo-preview-img')">
                    <p class="text-xs text-gray-400 mt-0.5">PNG, JPG, WEBP up to 2MB</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Business Name</label>
                    <input type="text" name="name" value="{{ old('name', $business->name) }}" required
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $business->phone) }}"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email', $business->email) }}"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Website</label>
                    <input type="url" name="website" value="{{ old('website', $business->website) }}"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">City</label>
                    <input type="text" name="city" value="{{ old('city', $business->city) }}"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Brand Color</label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="primary_color" value="{{ old('primary_color', $business->primary_color) }}"
                            class="w-10 h-10 rounded-lg border border-gray-300 cursor-pointer">
                        <input type="text" id="color-hex" value="{{ old('primary_color', $business->primary_color) }}"
                            class="flex-1 border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none font-mono"
                            oninput="document.querySelector('[name=primary_color]').value=this.value">
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1.5">Address</label>
                <input type="text" name="address" value="{{ old('address', $business->address) }}"
                    class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1.5">Welcome Message (shown on QR scan page)</label>
                <textarea name="welcome_message" rows="2"
                    class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none resize-none"
                    placeholder="Welcome! Scan to earn rewards on every visit.">{{ old('welcome_message', $business->welcome_message) }}</textarea>
            </div>

            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-6 py-2.5 rounded-xl transition-colors">
                Save Profile
            </button>
        </form>
    </div>

    {{-- ── Loyalty Program ── --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-900 mb-5">Loyalty Program</h3>
        <form action="{{ route('business.settings.loyalty') }}" method="POST" class="space-y-5">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Program Name</label>
                    <input type="text" name="name" value="{{ old('name', $program?->name ?? 'Loyalty Program') }}"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Program Type</label>
                    <select name="type" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="visit_based"  {{ old('type', $program?->type) === 'visit_based'  ? 'selected' : '' }}>Visit-Based</option>
                        <option value="points_based" {{ old('type', $program?->type) === 'points_based' ? 'selected' : '' }}>Points-Based</option>
                        <option value="spend_based"  {{ old('type', $program?->type) === 'spend_based'  ? 'selected' : '' }}>Spend-Based</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Visits per Reward</label>
                    <input type="number" name="visits_per_reward" value="{{ old('visits_per_reward', $program?->visits_per_reward ?? 10) }}" min="1"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Points per Visit</label>
                    <input type="number" name="points_per_visit" value="{{ old('points_per_visit', $program?->points_per_visit ?? 10) }}" min="0"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Visit Verification Method</label>
                    <select name="visit_verification" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="staff_scan" {{ old('visit_verification', $program?->visit_verification) === 'staff_scan' ? 'selected' : '' }}>Staff Scan</option>
                        <option value="auto"       {{ old('visit_verification', $program?->visit_verification) === 'auto'       ? 'selected' : '' }}>Auto (on QR scan)</option>
                        <option value="pin_code"   {{ old('visit_verification', $program?->visit_verification) === 'pin_code'   ? 'selected' : '' }}>PIN Code</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Visit Cooldown (minutes)</label>
                    <input type="number" name="visit_cooldown_minutes" value="{{ old('visit_cooldown_minutes', $program?->visit_cooldown_minutes ?? 60) }}" min="0"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <p class="text-xs text-gray-400 mt-1">Minimum time between counted visits (fraud prevention)</p>
                </div>
            </div>

            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-6 py-2.5 rounded-xl transition-colors">
                Save Loyalty Settings
            </button>
        </form>
    </div>

    {{-- ── Branches ── --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-900 mb-5">Branches</h3>

        <div class="space-y-2 mb-5">
            @foreach($branches as $branch)
            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-800">{{ $branch->name }} @if($branch->is_primary)<span class="text-xs text-indigo-500 ml-1">(Primary)</span>@endif</p>
                    @if($branch->city)<p class="text-xs text-gray-400">{{ $branch->city }}</p>@endif
                </div>
                @unless($branch->is_primary)
                <form id="delete-branch-{{ $branch->id }}" action="{{ route('business.settings.branches.destroy', $branch->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="button" onclick="showConfirmModal('Are you sure you want to delete <strong>{{ $branch->name }}</strong>?', () => document.getElementById('delete-branch-{{ $branch->id }}').submit())" class="p-1.5 hover:bg-red-50 rounded-lg text-gray-400 hover:text-red-500 transition-colors">
                        <i class="fa-solid fa-trash w-4 h-4"></i>
                    </button>
                </form>
                @endunless
            </div>
            @endforeach
        </div>

        <form action="{{ route('business.settings.branches.store') }}" method="POST" class="flex flex-wrap gap-3">
            @csrf
            <div class="flex-1 min-w-40">
                <input type="text" name="name" placeholder="Branch name" required
                    class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div class="w-36">
                <input type="text" name="city" placeholder="City"
                    class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-colors">
                Add Branch
            </button>
        </form>
    </div>

</div>
@endsection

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

@push('scripts')
<script>
function previewImg(input, previewId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById(previewId).src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}
// Sync hex field to color picker
document.querySelector('[name=primary_color]').addEventListener('input', function() {
    document.getElementById('color-hex').value = this.value;
});

// Global confirmation modal
function showConfirmModal(message, onConfirm) {
    document.getElementById('confirm-message').innerHTML = message;
    document.getElementById('confirm-modal').classList.remove('hidden');
    document.getElementById('confirm-btn-confirm').onclick = () => {
        document.getElementById('confirm-modal').classList.add('hidden');
        onConfirm();
    };
}

function closeConfirmModal() {
    document.getElementById('confirm-modal').classList.add('hidden');
}
</script>
@endpush
