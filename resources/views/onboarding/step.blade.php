@extends('layouts.app')
@section('title', 'Setup Your Business - Step ' . $step)

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 flex items-center justify-center p-4">
    <div class="w-full max-w-lg">

        {{-- Header --}}
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 mb-4">
                <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center">
                    <i class="fa-solid fa-heart text-white text-sm"></i>
                </div>
                <span class="text-xl font-bold text-gray-900">Looply</span>
            </a>
            <p class="text-sm text-gray-500">Let's set up your business in 7 easy steps</p>
        </div>

        {{-- Progress bar --}}
        <div class="mb-8">
            <div class="flex justify-between text-xs text-gray-400 mb-2">
                <span>Step {{ $step }} of 7</span>
                <span>{{ round(($step/7)*100) }}% complete</span>
            </div>
            <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                <div class="h-full bg-indigo-500 rounded-full transition-all duration-500" style="width: {{ ($step/7)*100 }}%"></div>
            </div>
            <div class="flex justify-between mt-3">
                @foreach(range(1,7) as $s)
                <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-semibold
                    {{ $s < $step ? 'bg-indigo-600 text-white' : ($s == $step ? 'bg-indigo-100 text-indigo-600 ring-2 ring-indigo-500' : 'bg-gray-100 text-gray-400') }}">
                    @if($s < $step)
                    <i class="fa-solid fa-check text-xs"></i>
                    @else
                    {{ $s }}
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">

            @if($errors->any())
            <div class="mb-5 flex items-start gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                <i class="fa-solid fa-circle-exclamation mt-0.5 flex-shrink-0"></i>
                <div>@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
            </div>
            @endif

            <form action="{{ route('onboarding.save', $step) }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Step 1: Business Name --}}
                @if($step === 1)
                <div class="text-center mb-6">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center mx-auto mb-3">
                        <i class="fa-solid fa-store text-indigo-500 text-2xl"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900">What's your business name?</h2>
                    <p class="text-gray-500 text-sm mt-1">This will appear on your customer loyalty cards.</p>
                </div>
                <input type="text" name="business_name" value="{{ old('business_name', $business?->name) }}"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3.5 text-lg text-center font-semibold focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                    placeholder="e.g. The Daily Grind Cafe" autofocus required>
                @endif

                {{-- Step 2: Category --}}
                @if($step === 2)
                <div class="text-center mb-6">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center mx-auto mb-3">
                        <i class="fa-solid fa-layer-group text-indigo-500 text-2xl"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900">What type of business?</h2>
                    <p class="text-gray-500 text-sm mt-1">We'll tailor the experience for your category.</p>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    @foreach($categories as $cat)
                    <label class="relative cursor-pointer">
                        <input type="radio" name="business_category_id" value="{{ $cat->id }}"
                            {{ old('business_category_id', $business?->business_category_id) == $cat->id ? 'checked' : '' }}
                            class="sr-only peer" required>
                        <div class="flex flex-col items-center gap-1.5 p-3 rounded-xl border-2 border-gray-200 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 hover:border-gray-300 transition-all text-center">
                            <i class="fa-solid fa-store text-indigo-400 text-lg"></i>
                            <span class="text-xs font-medium text-gray-700">{{ $cat->name }}</span>
                        </div>
                        <div class="absolute top-1.5 right-1.5 w-4 h-4 rounded-full bg-indigo-500 hidden peer-checked:flex items-center justify-center">
                            <i class="fa-solid fa-check text-white" style="font-size:8px"></i>
                        </div>
                    </label>
                    @endforeach
                </div>
                @endif

                {{-- Step 3: Logo --}}
                @if($step === 3)
                <div class="text-center mb-6">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center mx-auto mb-3">
                        <i class="fa-solid fa-image text-indigo-500 text-2xl"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900">Upload your logo</h2>
                    <p class="text-gray-500 text-sm mt-1">Shown on QR scan pages. You can skip this for now.</p>
                </div>
                <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-indigo-400 transition-colors">
                    @if($business?->logo)
                    <img src="{{ asset('storage/' . $business->logo) }}" class="w-20 h-20 rounded-xl object-cover mx-auto mb-3">
                    @else
                    <div class="w-16 h-16 rounded-xl bg-gray-100 flex items-center justify-center mx-auto mb-3">
                        <i class="fa-solid fa-image text-gray-400 text-3xl"></i>
                    </div>
                    @endif
                    <p class="text-sm text-gray-500 mb-2">PNG, JPG, WEBP up to 2MB</p>
                    <label for="logo-input" class="cursor-pointer text-indigo-600 text-sm font-medium hover:text-indigo-500">
                        <i class="fa-solid fa-folder-open mr-1"></i>Browse file
                    </label>
                    <input type="file" name="logo" id="logo-input" accept="image/*" class="sr-only" onchange="previewLogo(this)">
                    <img id="logo-preview" class="hidden w-20 h-20 rounded-xl object-cover mx-auto mt-3">
                </div>
                @endif

                {{-- Step 4: Phone --}}
                @if($step === 4)
                <div class="text-center mb-6">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center mx-auto mb-3">
                        <i class="fa-solid fa-phone text-indigo-500 text-2xl"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900">Business phone number</h2>
                    <p class="text-gray-500 text-sm mt-1">Customers can reach you at this number.</p>
                </div>
                <input type="tel" name="phone" value="{{ old('phone', $business?->phone) }}"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3.5 text-center text-lg font-semibold focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                    placeholder="+91 98765 43210" required>
                @endif

                {{-- Step 5: Email --}}
                @if($step === 5)
                <div class="text-center mb-6">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center mx-auto mb-3">
                        <i class="fa-solid fa-envelope text-indigo-500 text-2xl"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900">Business email</h2>
                    <p class="text-gray-500 text-sm mt-1">For notifications and customer communication.</p>
                </div>
                <input type="email" name="email" value="{{ old('email', $business?->email) }}"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3.5 text-center text-lg font-semibold focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                    placeholder="hello@mybusiness.com" required>
                @endif

                {{-- Step 6: Address --}}
                @if($step === 6)
                <div class="text-center mb-6">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center mx-auto mb-3">
                        <i class="fa-solid fa-location-dot text-indigo-500 text-2xl"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900">Your business address</h2>
                </div>
                <div class="space-y-4">
                    <input type="text" name="address" value="{{ old('address', $business?->address) }}"
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                        placeholder="Street address" required>
                    <input type="text" name="city" value="{{ old('city', $business?->city) }}"
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none"
                        placeholder="City" required>
                </div>
                @endif

                {{-- Step 7: Loyalty Program --}}
                @if($step === 7)
                <div class="text-center mb-6">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center mx-auto mb-3">
                        <i class="fa-solid fa-star text-indigo-500 text-2xl"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900">Set up your loyalty program</h2>
                    <p class="text-gray-500 text-sm mt-1">You can change this anytime in settings.</p>
                </div>
                <div class="space-y-3" id="loyalty-options">
                    @php
                        $loyaltyTypes = [
                            ['value' => 'visit_based',  'fa' => 'fa-solid fa-trophy',       'title' => 'Visit-Based',  'desc' => 'Reward customers after X visits. Simple and effective.'],
                            ['value' => 'points_based', 'fa' => 'fa-solid fa-star',          'title' => 'Points-Based', 'desc' => 'Earn points per visit or purchase. Redeem for rewards.'],
                            ['value' => 'spend_based',  'fa' => 'fa-solid fa-indian-rupee-sign', 'title' => 'Spend-Based','desc' => 'Unlock levels based on total spending.'],
                        ];
                    @endphp
                    @foreach($loyaltyTypes as $type)
                    <label class="relative cursor-pointer block">
                        <input type="radio" name="loyalty_type" value="{{ $type['value'] }}"
                            {{ old('loyalty_type', 'visit_based') === $type['value'] ? 'checked' : '' }}
                            class="sr-only peer" onchange="toggleLoyaltyFields()">
                        <div class="flex items-center gap-4 p-4 rounded-xl border-2 border-gray-200 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 hover:border-gray-300 transition-all">
                            <div class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center flex-shrink-0">
                                <i class="{{ $type['fa'] }} text-indigo-500"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-sm text-gray-900">{{ $type['title'] }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $type['desc'] }}</p>
                            </div>
                            <div class="ml-auto w-5 h-5 rounded-full border-2 border-gray-300 peer-checked:border-indigo-500 flex-shrink-0 flex items-center justify-center">
                                <div class="w-2.5 h-2.5 rounded-full bg-indigo-500 hidden peer-checked:block"></div>
                            </div>
                        </div>
                    </label>
                    @endforeach
                </div>

                <div id="visit-fields" class="mt-5 p-4 bg-gray-50 rounded-xl">
                    <label class="block text-sm font-medium text-gray-700 mb-2">How many visits to earn a reward?</label>
                    <div class="flex items-center gap-3">
                        <input type="number" name="visits_per_reward" value="{{ old('visits_per_reward', 10) }}" min="1" max="100"
                            class="w-24 border border-gray-300 rounded-lg px-3 py-2 text-center font-bold text-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        <span class="text-sm text-gray-600">visits = 1 reward</span>
                    </div>
                </div>
                <div id="points-fields" class="mt-5 p-4 bg-gray-50 rounded-xl hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Points earned per visit</label>
                    <div class="flex items-center gap-3">
                        <input type="number" name="points_per_visit" value="{{ old('points_per_visit', 10) }}" min="1"
                            class="w-24 border border-gray-300 rounded-lg px-3 py-2 text-center font-bold text-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        <span class="text-sm text-gray-600">points per visit</span>
                    </div>
                </div>
                @endif

                <div class="flex items-center gap-3 mt-8">
                    @if($step > 1)
                    <a href="{{ route('onboarding.step', $step - 1) }}"
                        class="flex-1 text-center py-3 rounded-xl border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition-colors">
                        <i class="fa-solid fa-arrow-left mr-1"></i> Back
                    </a>
                    @endif
                    @if($step === 3)
                    <a href="{{ route('onboarding.save', $step) }}" onclick="event.preventDefault(); document.querySelector('form').submit();"
                        class="text-sm text-gray-400 hover:text-gray-600 px-4 py-3">Skip</a>
                    @endif
                    <button type="submit"
                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-xl transition-colors text-sm">
                        @if($step === 7)
                        <i class="fa-solid fa-rocket mr-1"></i> Complete Setup
                        @else
                        Continue <i class="fa-solid fa-arrow-right ml-1"></i>
                        @endif
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewLogo(input) {
    const preview = document.getElementById('logo-preview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { preview.src = e.target.result; preview.classList.remove('hidden'); };
        reader.readAsDataURL(input.files[0]);
    }
}
function toggleLoyaltyFields() {
    const type = document.querySelector('input[name="loyalty_type"]:checked')?.value;
    document.getElementById('visit-fields').classList.toggle('hidden', type !== 'visit_based');
    document.getElementById('points-fields').classList.toggle('hidden', type !== 'points_based');
}
</script>
@endpush
