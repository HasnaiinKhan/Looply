<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Loyalty Cards — Looply</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/e2d123f69f.js" crossorigin="anonymous"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-[Inter] min-h-screen pb-12">
<div class="max-w-sm mx-auto">

    <div class="bg-gradient-to-br from-indigo-600 to-purple-700 text-white px-5 pt-12 pb-8">
        <div class="flex items-center justify-between mb-4">
            <div>
                <p class="text-white/70 text-sm">Welcome back</p>
                <h1 class="text-2xl font-bold">{{ $customer->name }}</h1>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="text-white/60 hover:text-white text-xs border border-white/30 px-3 py-1.5 rounded-lg">
                    <i class="fa-solid fa-right-from-bracket mr-1"></i>Logout
                </button>
            </form>
        </div>
        <p class="text-white/70 text-sm">
            <i class="fa-solid fa-store mr-1"></i>
            {{ $loyalties->count() }} {{ Str::plural('business', $loyalties->count()) }} joined
        </p>
    </div>

    <div class="px-4 -mt-4 space-y-3">
        @forelse($loyalties as $cb)
        <a href="{{ route('customer.loyalty-card', $cb->business->code) }}"
           class="flex items-center gap-4 bg-white rounded-2xl shadow-sm border border-gray-100 p-4 hover:shadow-md transition-shadow">
            <img src="{{ $cb->business->logo_url }}" class="w-12 h-12 rounded-xl object-cover flex-shrink-0" alt="">
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-gray-900 truncate">{{ $cb->business->name }}</p>
                <div class="flex items-center gap-2 mt-0.5">
                    @if($cb->loyaltyLevel)
                    <span class="text-xs font-medium px-2 py-0.5 rounded-full"
                        style="background: {{ $cb->loyaltyLevel->color }}22; color: {{ $cb->loyaltyLevel->color }}">
                        <i class="fa-solid fa-medal mr-0.5"></i>{{ $cb->loyaltyLevel->name }}
                    </span>
                    @endif
                    <span class="text-xs text-gray-400">
                        <i class="fa-solid fa-location-dot mr-0.5"></i>{{ $cb->total_visits }} {{ Str::plural('visit', $cb->total_visits) }}
                    </span>
                </div>
                @if($cb->last_visit_at)
                <p class="text-xs text-gray-400 mt-0.5">
                    <i class="fa-solid fa-clock mr-0.5"></i>Last visit: {{ $cb->last_visit_at->diffForHumans() }}
                </p>
                @endif
            </div>
            <div class="text-right flex-shrink-0">
                <p class="text-lg font-bold text-indigo-600">{{ number_format($cb->available_points) }}</p>
                <p class="text-xs text-gray-400">points</p>
            </div>
        </a>
        @empty
        <div class="bg-white rounded-2xl border border-gray-100 p-8 text-center mt-4">
            <i class="fa-solid fa-qrcode text-4xl text-gray-200 mb-3"></i>
            <p class="font-semibold text-gray-800">No loyalty cards yet</p>
            <p class="text-sm text-gray-500 mt-1">Scan a QR code at any participating business to get started.</p>
        </div>
        @endforelse
    </div>

    <div class="text-center mt-8">
        <p class="text-xs text-gray-400">
            Powered by <i class="fa-solid fa-heart text-indigo-400 mx-0.5"></i>
            <span class="font-semibold text-indigo-500">Looply</span>
        </p>
    </div>
</div>
</body>
</html>
