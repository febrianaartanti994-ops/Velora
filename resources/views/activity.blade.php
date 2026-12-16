<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
                        <a href="{{ route('dashboard') }}" class="hover:text-velora-100 transition-colors">Dashboard</a>
                        <a href="{{ route('activity') }}" class="underline underline-offset-8 font-semibold">Activity</a>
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
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg hover:bg-white/10 transition">Dashboard</a>
                    <a href="{{ route('activity') }}" class="px-3 py-2 rounded-lg bg-white/15 font-semibold">Activity</a>
                    <a href="{{ route('records') }}" class="px-3 py-2 rounded-lg hover:bg-white/10 transition">Records</a>
                    <a href="{{ route('assistant') }}" class="px-3 py-2 rounded-lg hover:bg-white/10 transition">AI Assistant</a>
                </div>
            </nav>

        </div>
    </header>

    <main class="flex-1 w-full max-w-6xl mx-auto p-6 md:p-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            
            <section class="lg:col-span-7 bg-[#749462] p-6 md:p-8 flex flex-col">
                <h2 class="text-center text-xl font-medium mb-6 text-white">
                    November 2026
                </h2>

                <div class="w-full border-t border-l border-[#5A754B] grid grid-cols-7 text-center text-sm">
                  
                    @foreach (['Su', 'Mo', 'Tu', 'We', 'Th', 'Tr', 'Sa'] as $day)
                        <div class="py-3 border-r border-b border-[#5A754B] font-medium text-white/90">
                            {{ $day }}
                        </div>
                    @endforeach

                
                    @for ($date = 1; $date <= 30; $date++)
                        <button 
                            type="button"
                            data-date="{{ $date }}"
                            class="calendar-day h-14 md:h-16 border-r border-b border-[#5A754B] flex items-center justify-center hover:bg-[#668455] transition focus:outline-none">
                            <span class="day-badge w-9 h-9 flex items-center justify-center rounded-full {{ $date === 26 ? 'border border-[#465C3A] text-[#465C3A] font-semibold' : 'text-white' }}">
                                {{ $date }}
                            </span>
                        </button>
                    @endfor

                   
                    @for ($nextDate = 1; $nextDate <= 5; $nextDate++)
                        <div class="h-14 md:h-16 border-r border-b border-[#5A754B] flex items-center justify-center text-white/40 select-none">
                            {{ $nextDate }}
                        </div>
                    @endfor
                </div>
            </section>

           
            <section class="lg:col-span-5 bg-[#749462] p-6 md:p-8 flex flex-col">
                <h2 class="text-center text-xl font-medium mb-6 text-white">
                    Jadwal Mendatang
                </h2>

                <div class="flex-1 flex flex-col justify-between space-y-4">
                    
                    @php
                        $schedules = [
                            ['date' => 23, 'label' => '23 Nov · Pemupukan'],
                            ['date' => 25, 'label' => '25 Nov · Pemanenan'],
                            ['date' => 28, 'label' => '28 Nov · Pemupukan'],
                        ];
                    @endphp

                    @foreach ($schedules as $item)
                        <button 
                            type="button"
                            data-target-date="{{ $item['date'] }}"
                            class="schedule-item w-full h-14 bg-[#E8F0DF] text-neutral-900 font-medium text-sm px-4 flex items-center justify-center hover:bg-[#dce7cf] transition cursor-pointer">
                            {{ $item['label'] }}
                        </button>
                    @endforeach

                    <div class="w-full h-14 bg-[#E8F0DF] px-4"></div>

                    <button 
                        type="button"
                        class="w-full h-14 bg-[#E8F0DF] text-neutral-900 font-bold tracking-widest px-4 flex items-center justify-center hover:bg-[#dce7cf] transition cursor-pointer">
                    </button>
                </div>
            </section>

        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const dayButtons = document.querySelectorAll('.calendar-day');
            const scheduleButtons = document.querySelectorAll('.schedule-item');

            function selectDate(dateNumber) {
                dayButtons.forEach(btn => {
                    const badge = btn.querySelector('.day-badge');
                    if (parseInt(btn.dataset.date) === parseInt(dateNumber)) {
                        badge.classList.add('border', 'border-[#465C3A]', 'text-[#465C3A]', 'font-semibold');
                        badge.classList.remove('text-white');
                    } else {
                        badge.classList.remove('border', 'border-[#465C3A]', 'text-[#465C3A]', 'font-semibold');
                        badge.classList.add('text-white');
                    }
                });
            }

            dayButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    selectDate(btn.dataset.date);
                });
            });


            scheduleButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    selectDate(btn.dataset.targetDate);
                });
            });
        });
    </script>
</body>
</html>
