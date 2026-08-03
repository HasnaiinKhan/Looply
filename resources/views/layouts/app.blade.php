<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Looply') - Looply</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/e2d123f69f.js" crossorigin="anonymous"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="h-full bg-gray-50 font-[Inter]">

{{-- Flash Messages --}}
@if(session('success'))
<div id="toast-success" class="fixed top-4 right-4 z-50 flex items-center gap-3 bg-emerald-500 text-white px-5 py-3 rounded-xl shadow-lg text-sm font-medium animate-slide-in">
    <i class="fa-solid fa-circle-check w-5 flex-shrink-0"></i>
    {{ session('success') }}
    <button onclick="this.parentElement.remove()" class="ml-2 hover:opacity-75"><i class="fa-solid fa-xmark"></i></button>
</div>
@endif

@if(session('error') || $errors->any())
<div id="toast-error" class="fixed top-4 right-4 z-50 flex items-center gap-3 bg-red-500 text-white px-5 py-3 rounded-xl shadow-lg text-sm font-medium animate-slide-in max-w-sm">
    <i class="fa-solid fa-circle-exclamation w-5 flex-shrink-0"></i>
    <span>{{ session('error') ?? $errors->first() }}</span>
    <button onclick="this.parentElement.remove()" class="ml-2 hover:opacity-75"><i class="fa-solid fa-xmark"></i></button>
</div>
@endif

@yield('content')

<script>
setTimeout(() => {
    document.getElementById('toast-success')?.remove();
    document.getElementById('toast-error')?.remove();
}, 4000);
</script>
@stack('scripts')
</body>
</html>
