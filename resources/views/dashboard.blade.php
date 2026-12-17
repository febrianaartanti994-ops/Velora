<!DOCTYPE html>
<html lang="id">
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

                <div class="mx-auto flex w-full items-center justify-between px-5 py-1">

                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 text-xl font-bold tracking-tight text-white">
                        <img
                            src="{{ asset('images/velora_logo.png') }}"
                            alt="Logo Velora Greenhouse"
                            class="h-15 w-auto"
                        >
                        <span>Velora</span>

            <div class="mx-auto flex max-w-6xl items-center justify-between">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 text-xl sm:text-2xl font-bold tracking-wide hover:opacity-90 transition">
                    <img src="{{ asset('images/velora_logo.png') }}" alt="Logo Velora Greenhouse" class="h-8 w-auto sm:h-9">
                    <span>Velora</span>
                </a>

                <div class="hidden items-center space-x-8 text-base font-medium md:flex">
                    <a href="{{ route('dashboard') }}" class="underline underline-offset-8 font-semibold">Dashboard</a>
                    <a href="{{ route('activity') }}" class="hover:text-velora-100 transition-colors">Activity</a>
                    <a href="{{ route('records') }}" class="hover:text-velora-100 transition-colors">Records</a>
                    <a href="{{ route('assistant') }}" class="hover:text-velora-100 transition-colors">AI Assistant</a>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('user_flex') }}" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-velora-100 font-bold text-velora-200 shadow-xs transition-transform hover:scale-105 active:scale-95 sm:h-10 sm:w-10" title="Profil Petani">
                        {{ strtoupper(substr(Auth::user()->name ?? 'P', 0, 1)) }}
                    </a>

                    <button type="button" id="mobile-menu-btn" aria-label="Buka Menu" class="cursor-pointer rounded-lg p-2 transition hover:bg-white/15 active:scale-95 md:hidden">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>

        </nav>

    </header>

    <div class="bg-velora-200 py-8 text-white">
        <div class="flex min-h-24 items-center justify-end">
            <div class="text-right">
                <div class="flex items-center justify-end gap-2">
                    <span class="text-4xl font-semibold">
                            26°
                    </span>

            </div>

            <div id="mobile-menu" class="mt-3 hidden flex-col space-y-2 border-t border-white/15 pt-3 text-sm font-medium md:hidden">
                <a href="{{ route('dashboard') }}" class="rounded-lg bg-white/15 px-3 py-2 font-semibold">Dashboard</a>
                <a href="{{ route('activity') }}" class="rounded-lg px-3 py-2 transition hover:bg-white/10">Activity</a>
                <a href="{{ route('records') }}" class="rounded-lg px-3 py-2 transition hover:bg-white/10">Records</a>
                <a href="{{ route('assistant') }}" class="rounded-lg px-3 py-2 transition hover:bg-white/10">AI Assistant</a>
            </div>
        </nav>
    </header>

    <section class="bg-velora-200 text-white">
        <div class="mx-auto min-h-56 max-w-6xl px-5 py-8 sm:min-h-64 sm:px-8 sm:py-10">
            <div class="flex items-center justify-end">
                <div class="text-right">
                    <div class="flex items-center justify-end gap-3">
                        <svg class="h-10 w-10 stroke-[1.8] text-white sm:h-12 sm:w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 14.76V5a2 2 0 1 0-4 0v9.76a4 4 0 1 0 4 0Z" />
                            <path stroke-linecap="round" d="M12 7v8" />
                        </svg>
                        <span class="text-5xl font-semibold leading-none tracking-tight sm:text-6xl">
                            {{ $weather->temp }}°
                        </span>
                    </div>
                    <p class="mt-2 text-sm font-medium sm:text-base">
                        {{ $weather->desc }}
                    </p>

                </div>
            </div>


        </div>


        <div class="mt-8 pb-1">
            <h1 class="text-base font-semibold sm:text-lg">
                    Kebun dalam Kondisi Baik
            </h1>

            <div class="mt-12 sm:mt-16">
                <div class="flex items-center gap-2.5">
                    @if ($aiBanner->status === 'Waspada')
                        <span class="h-2.5 w-2.5 animate-pulse rounded-full bg-amber-300"></span>
                    @elseif ($aiBanner->status === 'Bahaya')
                        <span class="h-2.5 w-2.5 animate-pulse rounded-full bg-red-400"></span>
                    @endif

                    <h1 class="text-xl font-semibold leading-tight sm:text-2xl">
                        {{ $aiBanner->headline }}
                    </h1>
                </div>

                @if ($aiBanner->subtext)
                    <p class="mt-2 max-w-2xl text-sm text-white/85 sm:text-base">
                        {{ $aiBanner->subtext }}
                    </p>
                @endif
            </div>

        </div>
    </section>


    </div>
    
    <main class="mx-auto w-full max-w-6xl bg-white px-5 py-8 sm:px-8 lg:px-12">
        <h2 class="mb-3 font-semibold text-black">

    <main class="mx-auto max-w-6xl bg-white px-5 py-7 sm:px-8 sm:py-8">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-lg font-semibold text-black sm:text-xl">

                Monitoring
            </h2>
            @if ($latestSensor)
                <span class="text-xs text-neutral-500 sm:text-sm">
                    Update terakhir: {{ \Carbon\Carbon::parse($latestSensor->created_at)->diffForHumans() }}
                </span>
            @endif
        </div>


        <div class="grid grid-cols-3 gap-3 sm:gap-6">

            <x-card title="Suhu" class="bg-velora-200 text-center aspect-square flex flex-col items-center justify-center">
                <h2 class="text-3xl font-bold text-white text-center">
                    28°C

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            <x-card title="Suhu" class="flex min-h-36 flex-col justify-between bg-velora-200 text-center md:min-h-44">
                <h2 class="text-3xl font-bold text-white sm:text-4xl">
                    {{ $latestSensor ? number_format($latestSensor->air_temp, 1) . '°C' : '--' }}

                </h2>
            </x-card>

    
            <x-card title="Kelembapan Udara" class="bg-velora-200 text-center aspect-square flex flex-col items-center justify-center">
                <h2 class="text-3xl font-bold text-white text-center">
                    75%
                </h2>


            <x-card title="Kelembapan Udara" class="flex min-h-36 flex-col justify-between bg-velora-200 text-center md:min-h-44">
                <h2 class="text-3xl font-bold text-white sm:text-4xl">
                    {{ $latestSensor ? round($latestSensor->air_humidity) . '%' : '--' }}
                </h2>
            </x-card>


            <x-card title="Kelembapan Tanah" class="bg-velora-200 text-center aspect-square flex flex-col items-center justify-center">
                <h2 class="text-3xl font-bold text-white text-center">
                    60%

            <x-card title="Kelembapan Tanah" class="flex min-h-36 flex-col justify-between bg-velora-200 text-center md:min-h-44 md:col-span-2 lg:col-span-1">
                <h2 class="text-3xl font-bold text-white sm:text-4xl">
                    {{ $latestSensor ? round($latestSensor->soil_moisture) . '%' : '--' }}

                </h2>
            </x-card>
        </div>

        <div class="w-full py-8">

            <h2 class="mb-3 font-semibold text-black">
                Grafik Monitoring
            </h2>

            <div class="swiper mySwiper w-full px-10 pb-10 md:px-14">
                <div class="swiper-wrapper">
            
                        <div class="swiper-slide">
                            <div class="bg-velora-200 text-white p-6 min-h-72 md:min-h-96">
                                <h3 class="font-semibold text-lg">
                                    Suhu
                                </h3>
                                <p>Grafik monitoring suhu kebun.</p>
                            </div>
                        </div>

                
                        <div class="swiper-slide">
                            <div class="bg-velora-200 text-white p-6 min-h-72 md:min-h-96">
                                <h3 class="font-semibold text-lg">
                                    Kelembapan Udara
                                </h3>
                                <p>Grafik monitoring kelembapan udara.</p>
                            </div>
                        </div>


                        <div class="swiper-slide">
                            <div class="bg-velora-200 text-white p-6 min-h-72 md:min-h-96">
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


        <section class="py-7 sm:py-8">
            <h2 class="mb-4 text-lg font-semibold sm:text-xl">
                Grafik Monitoring
            </h2>

            <div class="swiper mySwiper w-full pb-10">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="min-h-72 bg-velora-200 p-5 text-white sm:min-h-80 sm:p-7">
                            <h3 class="text-lg font-semibold">Suhu</h3>
                            <p class="mb-3 text-xs text-white/80 sm:text-sm">Grafik monitoring suhu kebun.</p>
                            <div class="h-52 sm:h-60"><canvas id="chartTemp"></canvas></div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="min-h-72 bg-velora-200 p-5 text-white sm:min-h-80 sm:p-7">
                            <h3 class="text-lg font-semibold">Kelembapan Udara</h3>
                            <p class="mb-3 text-xs text-white/80 sm:text-sm">Grafik monitoring kelembapan udara.</p>
                            <div class="h-52 sm:h-60"><canvas id="chartHumidity"></canvas></div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="min-h-72 bg-velora-200 p-5 text-white sm:min-h-80 sm:p-7">
                            <h3 class="text-lg font-semibold">Kelembapan Tanah</h3>
                            <p class="mb-3 text-xs text-white/80 sm:text-sm">Grafik monitoring kelembapan tanah.</p>
                            <div class="h-52 sm:h-60"><canvas id="chartSoil"></canvas></div>
                        </div>
                    </div>
                </div>

                <div class="swiper-pagination"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
        </section>
        main
    </main>

    <div id="chart-data" data-chart-data="{{ json_encode($chartData) }}" hidden></div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mobileBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileBtn && mobileMenu) {
                mobileBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
            }

            const chartData = JSON.parse(document.getElementById('chart-data').dataset.chartData);

            function renderLineChart(canvasId, label, dataValues) {
                const ctx = document.getElementById(canvasId);
                if (!ctx) return;

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: chartData.labels,
                        datasets: [{
                            label: label,
                            data: dataValues,
                            borderColor: '#FFFFFF',
                            backgroundColor: 'rgba(255, 255, 255, 0.2)',
                            borderWidth: 2,
                            tension: 0.35,
                            fill: true,
                            pointRadius: 3,
                            pointBackgroundColor: '#FFFFFF'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            x: {
                                ticks: { color: 'rgba(255,255,255,0.85)', font: { size: 11 } },
                                grid: { color: 'rgba(255,255,255,0.1)' }
                            },
                            y: {
                                ticks: { color: 'rgba(255,255,255,0.85)', font: { size: 11 } },
                                grid: { color: 'rgba(255,255,255,0.15)' }
                            }
                        }
                    }
                });
            }

            renderLineChart('chartTemp', 'Suhu (°C)', chartData.temp);
            renderLineChart('chartHumidity', 'Kelembapan Udara (%)', chartData.humidity);
            renderLineChart('chartSoil', 'Kelembapan Tanah (%)', chartData.soil);
        });
    </script>
</body>
</html>