<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Looply - Turn One-Time Customers Into Loyal Fans</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/e2d123f69f.js" crossorigin="anonymous"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-[Inter] bg-white">

{{-- Nav --}}
<nav class="sticky top-0 z-50 bg-white/90 backdrop-blur-sm border-b border-gray-100 px-6 py-4">
    <div class="max-w-6xl mx-auto flex items-center justify-between">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center">
                <i class="fa-solid fa-heart text-white text-sm"></i>
            </div>
            <span class="font-bold text-lg text-gray-900">Looply</span>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900 font-medium px-4 py-2">Sign In</a>
            <a href="{{ route('register') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-colors">
                Start Free Trial
            </a>
        </div>
    </div>
</nav>

{{-- Hero --}}
<section class="py-20 px-6">
    <div class="max-w-4xl mx-auto text-center">
        <div class="inline-flex items-center gap-2 bg-indigo-50 text-indigo-600 text-sm font-medium px-4 py-2 rounded-full mb-6">
            <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse inline-block"></span>
            14-day free trial, no credit card required
        </div>
        <h1 class="text-5xl md:text-6xl font-black text-gray-900 leading-tight mb-6">
            Turn one-time customers<br>into <span class="text-indigo-600">loyal fans</span>
        </h1>
        <p class="text-xl text-gray-500 max-w-2xl mx-auto mb-8 leading-relaxed">
            Looply is a QR-based customer loyalty platform built for cafes, restaurants, salons, gyms, and local businesses. No app required.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-4">
            <a href="{{ route('register') }}"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-8 py-4 rounded-2xl text-lg transition-colors shadow-lg shadow-indigo-200">
                Get started free <i class="fa-solid fa-arrow-right ml-2"></i>
            </a>
            <a href="#how-it-works" class="text-gray-600 hover:text-gray-900 font-medium px-8 py-4">
                See how it works <i class="fa-solid fa-arrow-down ml-1"></i>
            </a>
        </div>
    </div>
</section>

{{-- How it works --}}
<section id="how-it-works" class="py-16 px-6 bg-gray-50">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">The complete loyalty journey</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @php
                $steps = [
                    ['fa' => 'fa-solid fa-qrcode',       'title' => 'Scan',     'desc' => 'Customer scans your QR code at any touchpoint'],
                    ['fa' => 'fa-solid fa-mobile-screen', 'title' => 'Identify', 'desc' => 'Enter phone number - no app, no download'],
                    ['fa' => 'fa-solid fa-star',          'title' => 'Earn',     'desc' => 'Collect stamps or points on every visit'],
                    ['fa' => 'fa-solid fa-gift',          'title' => 'Reward',   'desc' => 'Unlock rewards and come back for more'],
                ];
            @endphp
            @foreach($steps as $i => $step)
            <div class="text-center">
                <div class="w-16 h-16 rounded-2xl bg-white shadow-sm border border-gray-100 flex items-center justify-center mx-auto mb-3">
                    <i class="{{ $step['fa'] }} text-indigo-500 text-2xl"></i>
                </div>
                <div class="w-6 h-6 rounded-full bg-indigo-600 text-white text-xs font-bold flex items-center justify-center mx-auto mb-2">{{ $i+1 }}</div>
                <h3 class="font-bold text-gray-900 mb-1">{{ $step['title'] }}</h3>
                <p class="text-sm text-gray-500">{{ $step['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Pricing --}}
<section class="py-16 px-6">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-3xl font-bold text-gray-900 text-center mb-3">Simple pricing</h2>
        <p class="text-gray-500 text-center mb-12">Start free for 14 days. No credit card needed.</p>
        <div class="grid md:grid-cols-3 gap-6">
            @php
                $pricingPlans = [
                    ['name' => 'Starter',  'price' => '499',  'desc' => '1 branch · 1,000 customers · QR + Loyalty + Basic analytics',     'highlight' => false],
                    ['name' => 'Growth',   'price' => '999',  'desc' => '5 branches · 10,000 customers · Campaigns · Referrals · Analytics', 'highlight' => true],
                    ['name' => 'Pro',      'price' => '1,999','desc' => 'Unlimited · Auto re-engagement · WhatsApp · API access',            'highlight' => false],
                ];
            @endphp
            @foreach($pricingPlans as $plan)
            <div class="rounded-2xl border-2 {{ $plan['highlight'] ? 'border-indigo-500 shadow-lg shadow-indigo-100' : 'border-gray-200' }} p-6 relative">
                @if($plan['highlight'])
                <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-indigo-600 text-white text-xs font-bold px-4 py-1 rounded-full">
                    <i class="fa-solid fa-star mr-1"></i>Most Popular
                </div>
                @endif
                <h3 class="font-bold text-xl text-gray-900 mb-1">{{ $plan['name'] }}</h3>
                <div class="flex items-end gap-1 mb-3">
                    <span class="text-3xl font-black text-gray-900">₹{{ $plan['price'] }}</span>
                    <span class="text-gray-400 text-sm mb-1">/mo</span>
                </div>
                <p class="text-sm text-gray-500 mb-5">{{ $plan['desc'] }}</p>
                <a href="{{ route('register') }}"
                    class="{{ $plan['highlight'] ? 'bg-indigo-600 hover:bg-indigo-700 text-white' : 'bg-gray-100 hover:bg-gray-200 text-gray-800' }} block text-center font-semibold py-3 rounded-xl transition-colors text-sm">
                    Start free trial
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-16 px-6 bg-indigo-600">
    <div class="max-w-3xl mx-auto text-center">
        <h2 class="text-3xl font-bold text-white mb-3">Ready to grow your loyal customer base?</h2>
        <p class="text-indigo-200 mb-8">Join hundreds of local businesses using Looply to retain customers.</p>
        <a href="{{ route('register') }}"
            class="inline-block bg-white text-indigo-600 font-bold px-8 py-4 rounded-2xl text-lg hover:bg-indigo-50 transition-colors">
            Start your free 14-day trial
        </a>
    </div>
</section>

<footer class="py-6 px-6 border-t border-gray-100 text-center text-sm text-gray-400">
    <i class="fa-solid fa-heart text-indigo-400 mr-1"></i> © {{ date('Y') }} Looply. Built for local businesses.
</footer>

</body>
</html>
