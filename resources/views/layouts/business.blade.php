<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Looply</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/e2d123f69f.js" crossorigin="anonymous"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="h-full bg-gray-50 font-[Inter]">

<div class="flex h-full" x-data="{ sidebarOpen: false }">

    {{-- ── Sidebar ── --}}
    <aside class="fixed inset-y-0 left-0 z-40 w-64 bg-gray-900 flex flex-col transform transition-transform duration-200 ease-in-out"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

        {{-- Logo --}}
        <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-800">
            <div class="w-8 h-8 rounded-lg bg-indigo-500 flex items-center justify-center">
                <i class="fa-solid fa-heart text-white text-sm"></i>
            </div>
            <span class="text-white font-bold text-lg tracking-tight">Looply</span>
        </div>

        {{-- Business Info --}}
        @if(isset($currentBusiness))
        <div class="px-4 py-3 border-b border-gray-800">
            <div class="flex items-center gap-3">
                <img src="{{ $currentBusiness->logo_url }}" alt="" class="w-9 h-9 rounded-lg object-cover bg-gray-700">
                <div class="min-w-0">
                    <p class="text-white text-sm font-semibold truncate">{{ $currentBusiness->name }}</p>
                    <span class="text-xs px-1.5 py-0.5 rounded-full {{ $currentBusiness->status === 'active' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-yellow-500/20 text-yellow-400' }}">
                        {{ ucfirst($currentBusiness->status) }}
                    </span>
                </div>
            </div>
        </div>
        @endif

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">
            @php
                $nav = [
                    ['route' => 'business.dashboard',           'fa' => 'fa-solid fa-gauge',          'label' => 'Dashboard'],
                    ['route' => 'business.qr-codes.index',      'fa' => 'fa-solid fa-qrcode',         'label' => 'QR Codes'],
                    ['route' => 'business.customers.index',     'fa' => 'fa-solid fa-users',          'label' => 'Customers'],
                    ['route' => 'business.rewards.index',       'fa' => 'fa-solid fa-gift',           'label' => 'Rewards'],
                    ['route' => 'business.rewards.redemptions', 'fa' => 'fa-solid fa-ticket',         'label' => 'Redemptions'],
                    ['route' => 'business.upgrade.index',       'fa' => 'fa-solid fa-crown',          'label' => 'Upgrade Plan', 'badge' => 'New'],
                    ['route' => 'business.settings.index',      'fa' => 'fa-solid fa-gear',           'label' => 'Settings'],
                ];
            @endphp

            @foreach($nav as $item)
            @php
                $currentRoute = request()->route()->getName();
                if ($item['route'] === 'business.rewards.index') {
                    $active = $currentRoute === 'business.rewards.index';
                } elseif ($item['route'] === 'business.rewards.redemptions') {
                    $active = $currentRoute === 'business.rewards.redemptions';
                } else {
                    $active = request()->routeIs(rtrim($item['route'], '.index') . '*');
                }
            @endphp
            <a href="{{ route($item['route']) }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors {{ $active ? 'bg-indigo-600 text-white font-medium' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                <i class="{{ $item['fa'] }} w-5 text-center flex-shrink-0"></i>
                <span class="flex-1">{{ $item['label'] }}</span>
                @if(isset($item['badge']))
                <span class="ml-auto px-2 py-0.5 text-xs font-bold rounded-full {{ $active ? 'bg-indigo-500 text-white' : 'bg-indigo-600/20 text-indigo-300' }}">
                    {{ $item['badge'] }}
                </span>
                @endif
            </a>
            @endforeach
        </nav>

        {{-- Bottom: Plan badge + logout --}}
        <div class="p-4 border-t border-gray-800 space-y-2">
            @if(isset($currentBusiness) && $currentBusiness->plan)
            <div class="flex items-center gap-2 px-3 py-2 bg-gray-800 rounded-lg">
                <i class="fa-solid fa-crown text-xs text-indigo-400"></i>
                <span class="text-xs text-gray-400">Plan:</span>
                <span class="text-xs font-semibold text-indigo-400">{{ $currentBusiness->plan->name }}</span>
            </div>
            @endif
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-400 hover:bg-gray-800 hover:text-white transition-colors">
                    <i class="fa-solid fa-right-from-bracket w-5 text-center"></i>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Sidebar overlay (mobile) --}}
    <div class="fixed inset-0 z-30 bg-black/50 lg:hidden" x-show="sidebarOpen" @click="sidebarOpen=false" x-cloak></div>

    {{-- ── Main Content ── --}}
    <div class="flex-1 flex flex-col min-h-0 lg:pl-64">

        {{-- Top Bar --}}
        <header class="sticky top-0 z-20 bg-white border-b border-gray-200 px-4 lg:px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen=true" class="lg:hidden p-2 rounded-lg hover:bg-gray-100 text-gray-500">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div>
                    <h1 class="text-base font-semibold text-gray-900">@yield('page-title', 'Dashboard')</h1>
                    @hasSection('page-subtitle')
                    <p class="text-xs text-gray-500">@yield('page-subtitle')</p>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-3">
                <button onclick="document.getElementById('verify-modal').classList.remove('hidden')"
                    class="hidden sm:flex items-center gap-2 text-xs bg-indigo-50 text-indigo-600 hover:bg-indigo-100 px-3 py-2 rounded-lg font-medium transition-colors">
                    <i class="fa-solid fa-circle-check"></i>
                    Verify Code
                </button>
                <div class="flex items-center gap-2">
                    <img src="{{ auth()->user()->avatar_url }}" class="w-8 h-8 rounded-full" alt="">
                    <span class="hidden sm:block text-sm font-medium text-gray-700">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </header>

        {{-- Flash --}}
        @if(session('success'))
        <div class="mx-4 lg:mx-6 mt-4 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm" id="flash-success">
            <i class="fa-solid fa-circle-check text-emerald-500 flex-shrink-0"></i>
            {{ session('success') }}
            <button onclick="this.parentElement.remove()" class="ml-auto text-emerald-400 hover:text-emerald-600"><i class="fa-solid fa-xmark"></i></button>
        </div>
        @endif
        @if($errors->any())
        <div class="mx-4 lg:mx-6 mt-4 flex items-start gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
            <i class="fa-solid fa-circle-exclamation text-red-500 flex-shrink-0 mt-0.5"></i>
            <ul class="list-disc pl-4 space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- Page Content --}}
        <main class="flex-1 overflow-auto p-4 lg:p-6">
            @yield('content')
        </main>
    </div>
</div>

{{-- ── Verify Redemption Code Modal ── --}}
<div id="verify-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-lg font-bold text-gray-900">Verify Reward Code</h3>
            <button onclick="document.getElementById('verify-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        <div id="verify-result" class="hidden mb-4 p-3 rounded-lg text-sm font-medium"></div>
        <input type="text" id="verify-code-input" placeholder="Enter 8-digit code e.g. AB12CD34"
            class="w-full border border-gray-300 rounded-xl px-4 py-3 text-center text-xl font-bold tracking-widest uppercase focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none">
        <button onclick="verifyRedemptionCode()"
            class="mt-4 w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-xl transition-colors">
            <i class="fa-solid fa-circle-check mr-2"></i>Verify &amp; Redeem
        </button>
    </div>
</div>

{{-- ── Global Confirmation Modal ── --}}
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

<script>
// Global confirmation modal functions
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
</script>

<script>
async function verifyRedemptionCode() {
    const code   = document.getElementById('verify-code-input').value.trim();
    const result = document.getElementById('verify-result');
    if (!code) return;
    try {
        const resp = await fetch('{{ route("business.rewards.verify-code") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ code })
        });
        const data = await resp.json();
        result.classList.remove('hidden', 'bg-red-50', 'text-red-700', 'bg-emerald-50', 'text-emerald-700');
        if (data.success) {
            result.classList.add('bg-emerald-50', 'text-emerald-700');
            result.innerHTML = `<i class="fa-solid fa-circle-check mr-1"></i><strong>${data.reward_name}</strong> redeemed for <strong>${data.customer}</strong>`;
            document.getElementById('verify-code-input').value = '';
        } else {
            result.classList.add('bg-red-50', 'text-red-700');
            result.textContent = data.message;
        }
    } catch(e) {
        result.classList.remove('hidden');
        result.className = 'mb-4 p-3 rounded-lg text-sm font-medium bg-red-50 text-red-700';
        result.textContent = 'Something went wrong. Please try again.';
    }
}
setTimeout(() => document.getElementById('flash-success')?.remove(), 5000);
</script>

@stack('scripts')
</body>
</html>
