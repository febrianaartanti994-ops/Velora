<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="min-h-screen bg-velora-50 font-sans antialiased">
   
    <header class="sticky top-0 z-50 bg-velora-200 text-white shadow-sm">
        <nav class="bg-velora-200 text-white px-4 sm:px-8 py-3.5 shadow-sm relative">
                <div class="max-w-6xl mx-auto flex items-center justify-between">

                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 text-xl sm:text-2xl font-bold tracking-wide hover:opacity-90 transition">
                <img
                src="{{ asset('images/velora_logo.png') }}"
                alt="Logo Velora Greenhouse"
                class="h-8 w-auto sm:h-9"
                >
                <span>Velora</span>
               </a>

                    <div class="hidden md:flex items-center space-x-8 text-base font-medium">
                        <a href="{{ route('dashboard') }}" class="underline underline-offset-8 font-semibold">Dashboard</a>
                        <a href="{{ route('activity') }}" class="hover:text-velora-100 transition-colors">Activity</a>
                        <a href="{{ route('records') }}" class="hover:text-velora-100 transition-colors">Records</a>
                        <a href="{{ route('assistant') }}" class="hover:text-velora-100 transition-colors">AI Assistant</a>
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
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg bg-white/15 font-semibold">Dashboard</a>
                    <a href="{{ route('activity') }}" class="px-3 py-2 rounded-lg hover:bg-white/10 transition">Activity</a>
                    <a href="{{ route('records') }}" class="px-3 py-2 rounded-lg hover:bg-white/10 transition">Records</a>
                    <a href="{{ route('assistant') }}" class="px-3 py-2 rounded-lg hover:bg-white/10 transition">AI Assistant</a>
                </div>
            </nav>

        </div>
    </header>


    <div class="mx-auto max-w-6xl px-5 py-12 bg-velora-200 text-white">

        <div class="flex min-h-24 items-center justify-end">

            <div class="text-right">

                <div class="flex items-center justify-end gap-2">

                    <span class="text-4xl font-semibold">
                            26°
                    </span>

                </div>

                <p class="mt-1 text-sm">
                        Cuaca Berawan
                </p>

            </div>

        </div>


        <div class="mt-8 pb-1">

            <h1 class="text-base font-semibold sm:text-lg">
                    Kebun dalam Kondisi Baik
            </h1>

        </div>

    </div>
    
    <main class="mx-auto max-w-6xl bg-white px-4 py-6 sm:px-6">
        <h2 class="mb-3 text-sm font-semibold text-black">
                Monitoring
        </h2>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">

            <x-card title="Suhu" class="bg-velora-200 text-center min-h-35">
                <h2 class="text-3xl font-bold text-white text-center">
                    28°C
                </h2>

            </x-card>
    
            <x-card title="Kelembapan Udara" class="bg-velora-200 text-center min-h-35">
                <h2 class="text-3xl font-bold text-white text-center">
                    75%
                </h2>

            </x-card>

            <x-card title="Kelembapan Tanah" class="bg-velora-200 text-center min-h-35">
                <h2 class="text-3xl font-bold text-white text-center">
                    60%
                </h2>

            </x-card>

        </div>

        <div class="max-w-6xl mx-auto px-4 py-6">

    <h2 class="text-lg font-semibold mb-4">
        Grafik Monitoring
    </h2>

    <div class="swiper mySwiper max-w-4xl pb-10">

        <div class="swiper-wrapper">
      
                <div class="swiper-slide">
                    <div class="bg-velora-200 text-white p-6 min-h-52">
                        <h3 class="font-semibold text-lg">
                            Suhu
                        </h3>
                        <p>Grafik monitoring suhu kebun.</p>
                    </div>
                </div>

           
                <div class="swiper-slide">
                    <div class="bg-velora-200 text-white p-6 min-h-52">
                        <h3 class="font-semibold text-lg">
                            Kelembapan Udara
                        </h3>
                        <p>Grafik monitoring kelembapan udara.</p>
                    </div>
                </div>


                <div class="swiper-slide">
                    <div class="bg-velora-200 text-white p-6 min-h-52">
                        <h3 class="font-semibold text-lg">
                            Kelembapan Tanah
                        </h3>
                        <p>Grafik monitoring kelembapan tanah.</p>
                    </div>
                </div>

            </div>

            <div class="swiper-pagination"></div>

            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>

        </div>

    </div>


    </main>


</body>
</html>
