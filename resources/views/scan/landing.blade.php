<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $business->name }} - Loyalty Program</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/e2d123f69f.js" crossorigin="anonymous"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .hero-gradient { background: linear-gradient(135deg, {{ $business->primary_color ?? '#6366f1' }}22, {{ $business->primary_color ?? '#6366f1' }}08); }
        .brand-btn { background-color: {{ $business->primary_color ?? '#6366f1' }}; }
        .brand-btn:hover { filter: brightness(0.9); }
        .brand-text { color: {{ $business->primary_color ?? '#6366f1' }}; }
    </style>
</head>
<body class="min-h-screen bg-gray-50 font-[Inter]">

<div class="max-w-sm mx-auto min-h-screen flex flex-col">

    {{-- ── Hero Section ── --}}
    <div class="hero-gradient px-6 pt-12 pb-8 text-center">
        {{-- Business Logo --}}
        <div class="relative inline-block mb-4">
            <img src="{{ $business->logo_url }}" alt="{{ $business->name }}"
                class="w-24 h-24 rounded-2xl object-cover shadow-lg mx-auto ring-4 ring-white">
            <div class="absolute -bottom-2 -right-2 w-7 h-7 rounded-full brand-btn flex items-center justify-center">
                <i class="fa-solid fa-heart text-white text-xs"></i>
            </div>
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mt-2">{{ $business->name }}</h1>

        @if($business->category)
        <p class="text-sm text-gray-500 mt-1"><i class="fa-solid fa-store mr-1"></i>{{ $business->category->name }}</p>
        @endif

        @if($qrCode)
        <span class="inline-flex items-center gap-1 bg-white/80 text-gray-500 text-xs px-3 py-1 rounded-full mt-2 border border-gray-200">
            <i class="fa-solid fa-location-dot w-3.5 h-3.5"></i>
            {{ $qrCode->name }}
        </span>
        @endif
    </div>

    {{-- ── Welcome Card ── --}}
    <div class="flex-1 px-4 -mt-4">
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">

            {{-- Benefits preview --}}
            <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                @php
                    $program = $business->loyaltyProgram;
                @endphp
                <div class="text-center flex-1">
                    <p class="text-2xl font-bold text-gray-900">
                        @if($program?->isVisitBased()) {{ $program->visits_per_reward ?? 10 }}
                        @elseif($program?->isPointsBased()) {{ $program->points_per_visit ?? 10 }}
                        @else ∞
                        @endif
                    </p>
                    <p class="text-xs text-gray-500 mt-0.5">
                        @if($program?->isPointsBased()) Points/Visit
                        @else Visits to reward
                        @endif
                    </p>
                </div>
                <div class="h-10 w-px bg-gray-200"></div>
                <div class="text-center flex-1">
                    <p class="text-2xl font-bold text-gray-900">{{ $business->rewards()->where('is_active', true)->count() }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">Active Rewards</p>
                </div>
                <div class="h-10 w-px bg-gray-200"></div>
                <div class="text-center flex-1">
                    <p class="text-2xl font-bold text-gray-900">{{ $business->customerBusinesses()->count() }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">Members</p>
                </div>
            </div>

            {{-- Welcome message --}}
            <p class="text-gray-700 text-sm text-center mb-6 leading-relaxed">
                {{ $business->welcome_message ?? 'Welcome! Join our loyalty program and start earning rewards today.' }}
            </p>

            {{-- Error message --}}
            <div id="error-msg" class="hidden mb-4 bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-xl"></div>

            {{-- Phone Input Form --}}
            <div id="identify-form">
                <p class="text-sm font-semibold text-gray-800 mb-3 text-center">Enter your mobile number to continue</p>

                <div class="space-y-3">
                    <input type="tel" id="phone-input" placeholder="+91 98765 43210"
                        class="w-full border border-gray-300 rounded-2xl px-4 py-4 text-xl text-center font-bold tracking-wider focus:ring-2 focus:border-transparent outline-none transition"
                        style="--tw-ring-color: {{ $business->primary_color ?? '#6366f1' }}"
                        oninput="this.value=this.value.replace(/[^0-9+\s]/g,'')">

                    <input type="text" id="name-input" placeholder="Your name (optional)"
                        class="w-full border border-gray-200 rounded-2xl px-4 py-3 text-sm text-center focus:ring-2 focus:border-transparent outline-none transition bg-gray-50"
                        style="--tw-ring-color: {{ $business->primary_color ?? '#6366f1' }}">
                </div>

                <button id="identify-btn" onclick="identifyCustomer()"
                    class="brand-btn w-full text-white font-bold py-4 rounded-2xl mt-4 transition-all text-base active:scale-95">
                    <i class="fa-solid fa-right-to-bracket mr-2"></i>Join &amp; Earn Rewards
                </button>
            </div>

            {{-- Loading state --}}
            <div id="loading-state" class="hidden text-center py-6">
                <i class="fa-solid fa-spinner fa-spin text-3xl brand-text"></i>
                <p class="text-sm text-gray-500 mt-3">Finding your account…</p>
            </div>

        </div>

        {{-- Powered by --}}
        <div class="text-center py-6">
        <p class="text-xs text-gray-400">Powered by <a href="{{ route('home') }}" class="brand-text font-semibold">
            <i class="fa-solid fa-heart mr-0.5"></i>Looply</a>
        </p>
        </div>
    </div>
</div>

<script>
async function identifyCustomer() {
    const phone = document.getElementById('phone-input').value.trim();
    const name  = document.getElementById('name-input').value.trim();

    if (!phone || phone.replace(/[^0-9]/g, '').length < 10) {
        showError('Please enter a valid mobile number (min. 10 digits).');
        document.getElementById('phone-input').focus();
        return;
    }

    // Show loading
    document.getElementById('identify-form').classList.add('hidden');
    document.getElementById('loading-state').classList.remove('hidden');
    document.getElementById('error-msg').classList.add('hidden');

    try {
        const resp = await fetch('{{ route("scan.identify", $scanCode) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ phone, name })
        });

        const data = await resp.json();

        if (data.success) {
            window.location.href = data.redirect;
        } else {
            document.getElementById('identify-form').classList.remove('hidden');
            document.getElementById('loading-state').classList.add('hidden');
            showError(data.message || 'Something went wrong. Please try again.');
        }
    } catch(e) {
        document.getElementById('identify-form').classList.remove('hidden');
        document.getElementById('loading-state').classList.add('hidden');
        showError('Network error. Please check your connection.');
    }
}

function showError(msg) {
    const el = document.getElementById('error-msg');
    el.textContent = msg;
    el.classList.remove('hidden');
}

// Allow Enter key to submit
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('name-input').addEventListener('keydown', e => {
        if (e.key === 'Enter') identifyCustomer();
    });
    document.getElementById('phone-input').addEventListener('keydown', e => {
        if (e.key === 'Enter') document.getElementById('name-input').focus();
    });
});
</script>
</body>
</html>
