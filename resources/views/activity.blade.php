<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/activity.js'])
</head>
<body class="min-h-screen bg-velora-50 font-sans antialiased">

    <header class="sticky top-0 z-50 bg-velora-200 text-white shadow-sm">
        <nav class="bg-velora-200 text-white px-4 sm:px-8 py-3.5 shadow-sm relative">
            <div class="max-w-6xl mx-auto flex items-center justify-between">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 text-xl sm:text-2xl font-bold tracking-wide hover:opacity-90 transition">
                    <img src="{{ asset('images/velora_logo.png') }}" alt="Logo Velora Greenhouse" class="h-8 w-auto sm:h-9">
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

                    <button type="button" id="mobile-menu-btn" aria-label="Buka Menu" aria-controls="mobile-menu" aria-expanded="false" class="md:hidden p-2 rounded-lg hover:bg-white/15 active:scale-95 transition cursor-pointer">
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
    </header>

    <main class="flex-1 w-full max-w-6xl mx-auto p-3 sm:p-6 md:p-10">
        @if (session('success'))
            <div class="mb-6 px-4 py-3 rounded bg-[#E8F0DF] border border-[#5A754B] text-[#2F4623] text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6 items-stretch">
            
            <section class="activity-calendar min-w-0 lg:col-span-7 bg-velora-200 p-4 sm:p-6 md:p-8 flex flex-col">
                <div class="flex items-center justify-between mb-4 sm:mb-6">
                    <a href="{{ route('activity', ['month' => $previousMonth]) }}" class="px-3 py-1 rounded bg-[#5A754B]/60 hover:bg-[#5A754B] text-white text-sm transition">
                        &larr;
                    </a>
                    <h2 class="text-center text-lg sm:text-xl font-medium text-white">
                        {{ $calendarTitle }}
                    </h2>
                    <a href="{{ route('activity', ['month' => $nextMonth]) }}" class="px-3 py-1 rounded bg-[#5A754B]/60 hover:bg-[#5A754B] text-white text-sm transition">
                        &rarr;
                    </a>
                </div>

                <div class="w-full border-t border-l border-[#5A754B] grid grid-cols-7 text-center text-xs sm:text-sm">
                    @foreach (['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'] as $day)
                        <div class="py-2 sm:py-3 border-r border-b border-[#5A754B] font-medium text-white/90">
                            {{ $day }}
                        </div>
                    @endforeach

                    @foreach ($calendarDays as $calendarDay)
                        @if ($calendarDay['is_current_month'])
                            <button 
                                type="button"
                                data-date="{{ $calendarDay['date_key'] }}"
                                data-schedule='@json($calendarDay['schedule'])'
                                class="calendar-day h-12 sm:h-14 md:h-16 border-r border-b border-[#5A754B] flex items-center justify-center hover:bg-[#668455] transition focus:outline-none cursor-pointer">
                                <span
                                    data-activity="{{ $calendarDay['schedule']->jenis_aktivitas ?? '' }}"
                                    class="day-badge w-8 h-8 sm:w-9 sm:h-9 flex items-center justify-center rounded-full text-xs sm:text-sm {{ $calendarDay['badge_class'] }} {{ ($calendarDay['schedule'] && $calendarDay['schedule']->is_completed) ? 'opacity-50 line-through' : '' }}">
                                    {{ $calendarDay['day_number'] }}
                                </span>
                            </button>
                        @else
                            <div class="h-12 sm:h-14 md:h-16 border-r border-b border-[#5A754B] flex items-center justify-center text-white/40 select-none">
                                {{ $calendarDay['day_number'] }}
                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="flex flex-wrap gap-x-3 sm:gap-x-4 gap-y-2 mt-3 sm:mt-4 text-[11px] sm:text-xs text-white/90">
                    <span class="flex items-center gap-1.5"><span class="activity-legend-dot w-3 h-3 rounded-full" data-activity="penyiraman"></span> Penyiraman</span>
                    <span class="flex items-center gap-1.5"><span class="activity-legend-dot w-3 h-3 rounded-full" data-activity="pemupukan"></span> Pemupukan</span>
                    <span class="flex items-center gap-1.5"><span class="activity-legend-dot w-3 h-3 rounded-full" data-activity="panen tanaman"></span> Panen Tanaman</span>
                    <span class="flex items-center gap-1.5"><span class="activity-legend-dot w-3 h-3 rounded-full" data-activity="panen kompos"></span> Panen Kompos</span>
                </div>
            </section>

            <section class="min-w-0 lg:col-span-5 bg-velora-200 p-4 sm:p-6 md:p-8 flex flex-col">
                <h2 class="text-center text-lg sm:text-xl font-medium mb-4 sm:mb-6 text-white">
                    Jadwal Mendatang
                </h2>

                <div class="flex-1 flex flex-col justify-between space-y-4">
                    @foreach ($upcomingScheduleSlots as $item)
                        @if ($item)
                            <button 
                                type="button"
                                data-target-date="{{ $item->tanggal_jadwal }}"
                                data-schedule='@json($item)'
                                class="schedule-item w-full min-h-12 sm:h-14 bg-[#E8F0DF] text-neutral-900 font-medium text-sm px-3 sm:px-4 flex items-center justify-center text-center hover:bg-[#dce7cf] transition cursor-pointer">
                                {{ $item->display_date }} &middot; {{ $item->display_activity }}
                            </button>
                        @else
                            <div class="w-full h-12 sm:h-14 bg-[#E8F0DF] px-3 sm:px-4"></div>
                        @endif
                    @endforeach
                </div>
            </section>

        </div>
    </main>

    <div id="schedule-modal" class="hidden fixed inset-0 z-50 bg-black/50 flex items-start sm:items-center justify-center overflow-y-auto p-3 sm:p-4" aria-hidden="true">
        <div class="bg-[#F4F8EF] border border-[#5A754B] rounded-lg max-w-md w-full max-h-[calc(100dvh-1.5rem)] sm:max-h-[calc(100dvh-2rem)] overflow-y-auto p-4 sm:p-6 text-neutral-900 shadow-xl" role="dialog" aria-modal="true" aria-labelledby="modal-title">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <span id="modal-source" class="inline-block text-[11px] uppercase tracking-wider px-2 py-0.5 rounded bg-[#749462] text-white font-semibold"></span>
                    <h3 id="modal-title" class="text-xl font-bold capitalize mt-1"></h3>
                </div>
                <button type="button" id="close-modal-x" class="text-neutral-500 hover:text-neutral-800 text-2xl leading-none cursor-pointer">&times;</button>
            </div>

            <div class="space-y-1.5 text-sm text-neutral-700 mb-4">
                <p><strong>Tanggal:</strong> <span id="modal-date"></span></p>
                <p id="modal-target-row" class="hidden"><strong>Target:</strong> <span id="modal-target"></span></p>
            </div>

            <div class="bg-white border border-[#5A754B]/30 rounded p-3.5 text-sm text-neutral-800 mb-5">
                <p class="text-xs font-semibold text-[#465C3A] mb-1">Catatan / Rekomendasi:</p>
                <p id="modal-note"></p>
            </div>

            <div class="flex flex-wrap justify-end gap-2">
                <button type="button" id="close-modal-btn" class="px-4 py-2 rounded border border-neutral-300 text-sm hover:bg-neutral-100 cursor-pointer">
                    Tutup
                </button>
                <form id="complete-form" method="POST" class="hidden">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="px-4 py-2 rounded bg-[#465C3A] hover:bg-[#36482c] text-white text-sm font-medium cursor-pointer">
                        Tandai Selesai
                    </button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>