<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Velora AI Assistant</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/assistant.js'])
</head>
<body class="bg-velora-50 min-h-screen flex flex-col font-sans text-gray-800 antialiased">

    <nav class="bg-velora-200 text-white px-4 sm:px-8 py-3.5 shadow-sm relative">
        <div class="max-w-6xl mx-auto flex items-center justify-between">

            <a href="{{ route('dashboard') }}" class="text-xl sm:text-2xl font-bold tracking-wide hover:opacity-90 transition">
                Velora
            </a>

            <div class="hidden md:flex items-center space-x-8 text-base font-medium">
                <a href="{{ route('dashboard') }}" class="hover:text-velora-100 transition-colors">Dashboard</a>
                <a href="{{ route('activity') }}" class="hover:text-velora-100 transition-colors">Activity</a>
                <a href="{{ route('records') }}" class="hover:text-velora-100 transition-colors">Records</a>
                <a href="{{ route('assistant') }}" class="underline underline-offset-8 font-semibold">AI Assistant</a>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('user_flex') }}" class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-velora-100 flex items-center justify-center text-velora-200 font-bold hover:scale-105 active:scale-95 transition-transform shadow-xs shrink-0" title="Profil Petani">
                    {{ strtoupper(substr(Auth::user()->name ?? 'P', 0, 1)) }}
                </a>

                <button type="button" id="mobile-menu-btn" aria-label="Buka Menu" class="md:hidden p-2 rounded-lg hover:bg-white/15 active:scale-95 transition cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden mt-3 pt-3 border-t border-white/15 flex flex-col space-y-2 text-sm font-medium">
            <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg hover:bg-white/10 transition">Dashboard</a>
            <a href="{{ route('activity') }}" class="px-3 py-2 rounded-lg hover:bg-white/10 transition">Activity</a>
            <a href="{{ route('records') }}" class="px-3 py-2 rounded-lg hover:bg-white/10 transition">Records</a>
            <a href="{{ route('assistant') }}" class="px-3 py-2 rounded-lg bg-white/15 font-semibold">AI Assistant</a>
        </div>
    </nav>
<main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-8 py-6 sm:py-8">

    @if (session('success'))
        <div class="mb-5 bg-velora-100 border border-velora-200/40 text-velora-200 px-4 py-3 rounded-xl text-sm font-medium flex items-center justify-between">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="font-bold cursor-pointer">&times;</button>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <div class="lg:col-span-8 flex flex-cols gap-6">
            <div class="grid grid-cols-1 sm:grid-cols3 gap-4 sm:gap-5">
                <div class="bg-velora-200 text-white rounded-xl p-5 min-h-[135px] flex-col items-center justify-center text-center shadow-sm hover:brightness-95 transition">
                    <p class="text-sm font-semibold leading-snug">Tanaman yang ditanam</p>
                    <p class="text-2xk sm:text-3xl font-bold mt-2">{{ $stats['tanaman']??0 }}</p>
                    <span class="text-xs text-velora-100 mt-1">Jenis / Blok</span>
                </div>

                <div class="bg-velora-200 text-white rounded-xl p-5 min-h-[135]">
                    <p class="text-sm font-semibold leading-snug">Kompos yang diproses</p>
                    <p class="text-2xk sm:text-3xl font-bold mt-2">{{ $stats['kompos']??0 }}</p>
                    <span class="text-xs text-velora-100 mt-1">Total batch</span>
                </div>

                <div class="bg-velora-200 text-white rounded-xl p-5 min-h-[135]">
                    <p class="text-sm font-semibold leading-snug">Estimasi panen</p>
                    <p class="text-2xk sm:text-3xl font-bold mt-2">{{ $stats['estimasi_panen']??0 }}</p>
                    <span class="text-xs text-velora-100 mt-1">Perkiraan terdekat</span>
                </div>
            </div>
        </div>

    </div>

</main>

</body>
</html>