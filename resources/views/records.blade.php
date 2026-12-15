<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<<<<<<< HEAD
    <title>Velora - Records</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
=======
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Velora AI Assistant</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/assistant.js'])
>>>>>>> 72454fc41218590ac56cd9223de523023e2b7dbb
</head>
<body class="bg-velora-50 min-h-screen flex flex-col font-sans text-gray-800 antialiased">

    <nav class="bg-velora-200 text-white px-4 sm:px-8 py-3.5 shadow-sm relative">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
<<<<<<< HEAD
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 text-xl sm:text-2xl font-bold tracking-wide hover:opacity-90 transition">
                <img
                    src="{{ asset('images/velora_logo.png') }}"
                    alt="Logo Velora Greenhouse"
                    class="h-8 w-auto sm:h-9"
                >
                <span>Velora</span>
=======

            <a href="{{ route('dashboard') }}" class="text-xl sm:text-2xl font-bold tracking-wide hover:opacity-90 transition">
                Velora
>>>>>>> 72454fc41218590ac56cd9223de523023e2b7dbb
            </a>

            <div class="hidden md:flex items-center space-x-8 text-base font-medium">
                <a href="{{ route('dashboard') }}" class="hover:text-velora-100 transition-colors">Dashboard</a>
                <a href="{{ route('activity') }}" class="hover:text-velora-100 transition-colors">Activity</a>
<<<<<<< HEAD
                <a href="{{ route('records') }}" class="underline underline-offset-8 font-semibold">Records</a>
                <a href="{{ route('assistant') }}" class="hover:text-velora-100 transition-colors">AI Assistant</a>
=======
                <a href="{{ route('records') }}" class="hover:text-velora-100 transition-colors">Records</a>
                <a href="{{ route('assistant') }}" class="underline underline-offset-8 font-semibold">AI Assistant</a>
>>>>>>> 72454fc41218590ac56cd9223de523023e2b7dbb
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('user_flex') }}" class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-velora-100 flex items-center justify-center text-velora-200 font-bold hover:scale-105 active:scale-95 transition-transform shadow-xs shrink-0" title="Profil Petani">
                    {{ strtoupper(substr(Auth::user()->name ?? 'P', 0, 1)) }}
                </a>

<<<<<<< HEAD
                <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" aria-label="Buka Menu" class="md:hidden p-2 rounded-lg hover:bg-white/15 active:scale-95 transition cursor-pointer">
=======
                <button type="button" id="mobile-menu-btn" aria-label="Buka Menu" class="md:hidden p-2 rounded-lg hover:bg-white/15 active:scale-95 transition cursor-pointer">
>>>>>>> 72454fc41218590ac56cd9223de523023e2b7dbb
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden mt-3 pt-3 border-t border-white/15 flex flex-col space-y-2 text-sm font-medium">
            <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg hover:bg-white/10 transition">Dashboard</a>
            <a href="{{ route('activity') }}" class="px-3 py-2 rounded-lg hover:bg-white/10 transition">Activity</a>
<<<<<<< HEAD
            <a href="{{ route('records') }}" class="px-3 py-2 rounded-lg bg-white/15 font-semibold">Records</a>
            <a href="{{ route('assistant') }}" class="px-3 py-2 rounded-lg hover:bg-white/10 transition">AI Assistant</a>
        </div>
    </nav>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-8 py-6 sm:py-8">

        @if(session('success'))
            <div class="mb-5 bg-velora-100 border border-velora-200/40 text-velora-200 px-4 py-3 rounded-xl text-sm font-medium flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="font-bold cursor-pointer">&times;</button>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

            <div class="lg:col-span-8 flex flex-col gap-6">

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
                    <div class="bg-velora-200 text-white rounded-xl p-5 min-h-[135px] flex flex-col items-center justify-center text-center shadow-sm hover:brightness-95 transition">
                        <p class="text-sm font-semibold leading-snug">Tanaman yang ditanam</p>
                        <p class="text-2xl sm:text-3xl font-bold mt-2">{{ $stats['tanaman'] ?? 0 }}</p>
                        <span class="text-xs text-velora-100 mt-1">Jenis / Blok</span>
                    </div>

                    <div class="bg-velora-200 text-white rounded-xl p-5 min-h-[135px] flex flex-col items-center justify-center text-center shadow-sm hover:brightness-95 transition">
                        <p class="text-sm font-semibold leading-snug">Kompos yang diproses</p>
                        <p class="text-2xl sm:text-3xl font-bold mt-2">{{ $stats['kompos'] ?? 0 }} <span class="text-sm font-normal">kg</span></p>
                        <span class="text-xs text-velora-100 mt-1">Total batch</span>
                    </div>

                    <div class="bg-velora-200 text-white rounded-xl p-5 min-h-[135px] flex flex-col items-center justify-center text-center shadow-sm hover:brightness-95 transition">
                        <p class="text-sm font-semibold leading-snug">Estimasi pemanenan</p>
                        <p class="text-xl sm:text-2xl font-bold mt-2">{{ $stats['estimasi_panen'] ?? '-' }}</p>
                        <span class="text-xs text-velora-100 mt-1">Perkiraan terdekat</span>
                    </div>
                </div>

                <div class="bg-velora-200 text-white rounded-xl p-5 sm:p-6 flex-1 flex flex-col shadow-sm min-h-[340px]">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-white/15">
                        <h2 class="text-lg sm:text-xl font-bold">Riwayat Catatan Kebun</h2>
                        <a href="{{ route('records.export') }}" class="text-xs bg-velora-100 text-velora-200 font-semibold px-3 py-1.5 rounded-lg hover:opacity-90 active:scale-95 transition self-start sm:self-auto">
                            Ekspor CSV
                        </a>
                    </div>

                    <div class="mt-4 space-y-3 flex-1 overflow-y-auto pr-1">
                        @forelse($records as $item)
                            <div class="bg-white/12 hover:bg-white/18 transition rounded-xl p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="bg-velora-100 text-velora-200 text-xs font-bold px-2.5 py-0.5 rounded-full">
                                            {{ $item->jenis_kegiatan }}
                                        </span>
                                        <span class="font-semibold text-sm">{{ $item->tanaman }}</span>
                                    </div>
                                    @if(!empty($item->catatan_tambahan))
                                        <p class="text-xs text-velora-100 mt-1.5 leading-relaxed">{{ $item->catatan_tambahan }}</p>
                                    @endif
                                </div>
                                <span class="text-xs text-velora-100 whitespace-nowrap shrink-0">
                                    {{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('d M Y') }}
                                </span>
                            </div>
                        @empty
                            <div class="h-full flex flex-col items-center justify-center text-center py-12 text-velora-100">
                                <p class="text-base font-medium">Belum ada catatan kegiatan kebun.</p>
                                <p class="text-xs mt-1 opacity-85">Isi formulir di sebelah kanan untuk mulai mencatat.</p>
                            </div>
                        @endforelse
                    </div>

                    @if(isset($records) && $records->hasPages())
                        <div class="pt-4 mt-3 border-t border-white/15 text-xs">
                            {{ $records->links() }}
                        </div>
                    @endif
                </div>

            </div>

            <div class="lg:col-span-4">
                <div class="bg-velora-200 text-white rounded-xl p-6 shadow-sm h-full flex flex-col justify-between">
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-center mb-6">Catatan Kegiatan</h2>

                        <form action="{{ route('records.store') }}" method="POST" class="space-y-4">
                            @csrf

                            <div>
                                <label for="jenis_kegiatan" class="block text-sm font-medium mb-1.5">Jenis Kegiatan</label>
                                <input
                                    type="text"
                                    id="jenis_kegiatan"
                                    name="jenis_kegiatan"
                                    placeholder="Contoh: Penanaman, Pemupukan, Panen"
                                    required
                                    class="w-full bg-white text-gray-800 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-velora-100"
                                >
                            </div>

                            <div>
                                <label for="tanaman" class="block text-sm font-medium mb-1.5">Tanaman</label>
                                <input
                                    type="text"
                                    id="tanaman"
                                    name="tanaman"
                                    placeholder="Contoh: Cabai Rawit, Tomat"
                                    required
                                    class="w-full bg-white text-gray-800 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-velora-100"
                                >
                            </div>

                            <div>
                                <label for="tanggal_kegiatan" class="block text-sm font-medium mb-1.5">Tanggal Kegiatan</label>
                                <input
                                    type="date"
                                    id="tanggal_kegiatan"
                                    name="tanggal_kegiatan"
                                    value="{{ date('Y-m-d') }}"
                                    required
                                    class="w-full bg-white text-gray-800 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-velora-100"
                                >
                            </div>

                            <div>
                                <label for="catatan_tambahan" class="block text-sm font-medium mb-1.5">Catatan Tambahan</label>
                                <textarea
                                    id="catatan_tambahan"
                                    name="catatan_tambahan"
                                    rows="3"
                                    placeholder="Dosis pupuk, kondisi daun, atau estimasi panen..."
                                    class="w-full bg-white text-gray-800 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-velora-100 resize-none"
                                ></textarea>
                            </div>

                            <div class="pt-4">
                                <button
                                    type="submit"
                                    class="w-full bg-velora-100 hover:brightness-95 active:scale-95 text-gray-900 font-bold py-2.5 px-4 rounded-lg text-sm transition cursor-pointer shadow-xs"
                                >
                                    Simpan catatan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </main>
=======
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
>>>>>>> 72454fc41218590ac56cd9223de523023e2b7dbb

</body>
</html>