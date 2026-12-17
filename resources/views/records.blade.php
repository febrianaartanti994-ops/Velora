<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Velora - Records</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-velora-50 min-h-screen flex flex-col font-sans text-gray-800 antialiased">

    <nav class="bg-velora-200 text-white px-4 sm:px-8 py-3.5 shadow-sm relative">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 text-xl sm:text-2xl font-bold tracking-wide hover:opacity-90 transition">
                <img src="{{ asset('images/velora_logo.png') }}" alt="Logo Velora Greenhouse" class="h-8 w-auto sm:h-9">
                <span>Velora</span>
            </a>

            <div class="hidden md:flex items-center space-x-8 text-base font-medium">
                <a href="{{ route('dashboard') }}" class="hover:text-velora-100 transition-colors">Dashboard</a>
                <a href="{{ route('activity') }}" class="hover:text-velora-100 transition-colors">Activity</a>
                <a href="{{ route('records') }}" class="underline underline-offset-8 font-semibold">Records</a>
                <a href="{{ route('assistant') }}" class="hover:text-velora-100 transition-colors">AI Assistant</a>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('user_flex') }}" class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-velora-100 flex items-center justify-center text-velora-200 font-bold hover:scale-105 active:scale-95 transition-transform shadow-xs shrink-0" title="Profil Petani">
                    {{ strtoupper(substr(Auth::user()->name ?? 'P', 0, 1)) }}
                </a>
                <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" aria-label="Buka Menu" class="md:hidden p-2 rounded-lg hover:bg-white/15 active:scale-95 transition cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden mt-3 pt-3 border-t border-white/15 flex flex-col space-y-2 text-sm font-medium">
            <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg hover:bg-white/10 transition">Dashboard</a>
            <a href="{{ route('activity') }}" class="px-3 py-2 rounded-lg hover:bg-white/10 transition">Activity</a>
            <a href="{{ route('records') }}" class="px-3 py-2 rounded-lg bg-white/15 font-semibold">Records</a>
            <a href="{{ route('assistant') }}" class="px-3 py-2 rounded-lg hover:bg-white/10 transition">AI Assistant</a>
        </div>
    </nav>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-8 py-6 sm:py-8">
        @if(session('success'))
            <div class="mb-5 bg-velora-100 border border-velora-200/40 text-velora-200 px-4 py-3 rounded-xl text-sm font-medium flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="font-bold cursor-pointer" aria-label="Tutup">&times;</button>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm" role="alert">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <div class="lg:col-span-8 flex flex-col gap-6 min-w-0">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
                    <div class="bg-velora-200 text-white rounded-xl p-5 min-h-[135px] flex flex-col items-center justify-center text-center shadow-sm">
                        <p class="text-sm font-semibold leading-snug">Tanaman yang ditanam</p>
                        <p class="text-2xl sm:text-3xl font-bold mt-2">{{ $stats['tanaman'] }}</p>
                        <span class="text-xs text-velora-100 mt-1">Total tanaman</span>
                    </div>

                    <div class="bg-velora-200 text-white rounded-xl p-5 min-h-[135px] flex flex-col items-center justify-center text-center shadow-sm">
                        <p class="text-sm font-semibold leading-snug">Batch kompos</p>
                        <p class="text-2xl sm:text-3xl font-bold mt-2">{{ $stats['kompos'] }}</p>
                        <span class="text-xs text-velora-100 mt-1">Total batch tercatat</span>
                    </div>

                    <div class="bg-velora-200 text-white rounded-xl p-5 min-h-[135px] flex flex-col items-center justify-center text-center shadow-sm">
                        <p class="text-sm font-semibold leading-snug">Estimasi pemanenan</p>
                        <p class="text-xl sm:text-2xl font-bold mt-2">{{ $stats['estimasi_panen'] }}</p>
                        <span class="text-xs text-velora-100 mt-1">Perkiraan terdekat</span>
                    </div>
                </div>

                <section class="bg-velora-200 text-white rounded-xl p-5 sm:p-6 flex-1 flex flex-col shadow-sm min-h-[340px] min-w-0">
                    <h1 class="text-xl sm:text-2xl font-bold">Riwayat Kegiatan</h1>

                    <div class="mt-4 space-y-3 flex-1 overflow-y-auto pr-1">
                        @forelse($records as $item)
                            <article class="bg-white/12 hover:bg-white/18 transition rounded-xl p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="bg-velora-100 text-velora-200 text-xs font-bold px-2.5 py-0.5 rounded-full">
                                            {{ ucfirst($item->jenis_aktivitas) }}
                                        </span>
                                        <span class="font-semibold text-sm">{{ $item->nama_target }}</span>
                                    </div>
                                    @if(!empty($item->catatan))
                                        <p class="text-xs text-velora-100 mt-1.5 leading-relaxed">{{ $item->catatan }}</p>
                                    @endif
                                    <span class="text-xs text-velora-100">
                                        {{ $item->is_completed ? 'Selesai' : 'Terjadwal' }}
                                    </span>
                                </div>
                                <time class="text-xs text-velora-100 whitespace-nowrap shrink-0">
                                    {{ \Carbon\Carbon::parse($item->tanggal_dilakukan ?? $item->tanggal_jadwal)->format('d M Y') }}
                                </time>
                            </article>
                        @empty
                            <div class="h-full flex flex-col items-center justify-center text-center py-12 text-velora-100">
                                <p class="text-base font-medium">Belum ada catatan kegiatan kebun.</p>
                                <p class="text-xs mt-1 opacity-85">Tambahkan kegiatan melalui formulir di sebelah kanan.</p>
                            </div>
                        @endforelse
                    </div>

                    @if($records->hasPages())
                        <div class="pt-4 mt-3 border-t border-white/15 text-xs">
                            {{ $records->links() }}
                        </div>
                    @endif
                </section>
            </div>

            <div class="lg:col-span-4 min-w-0">
                <section class="bg-velora-200 text-white rounded-xl p-6 shadow-sm h-full">
                    <h2 class="text-xl sm:text-2xl font-bold text-center mb-6">Catatan Kegiatan</h2>

                    <form action="{{ route('records.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label for="jenis_aktivitas" class="block text-sm font-medium mb-1.5">Jenis Kegiatan</label>
                            <select id="jenis_aktivitas" name="jenis_aktivitas" required class="w-full bg-white text-gray-800 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-velora-100">
                                @foreach(['penyiraman', 'pemupukan', 'panen tanaman', 'panen kompos'] as $activity)
                                    <option value="{{ $activity }}" @selected(old('jenis_aktivitas', 'penyiraman') === $activity)>{{ ucfirst($activity) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div id="plant-target">
                            <label for="user_plant_id" class="block text-sm font-medium mb-1.5">Tanaman (opsional)</label>
                            <select id="user_plant_id" name="user_plant_id" class="w-full bg-white text-gray-800 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-velora-100">
                                <option value="">Pilih tanaman</option>
                                @foreach($plants as $plant)
                                    <option value="{{ $plant['id'] }}" @selected((string) old('user_plant_id') === (string) $plant['id'])>{{ $plant['nama_tanaman'] }}</option>
                                @endforeach
                            </select>
                            @error('user_plant_id')<p class="text-xs text-red-100 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div id="compost-target" class="{{ old('jenis_aktivitas', 'penyiraman') === 'panen kompos' ? '' : 'hidden' }}">
                            <label for="compost_id" class="block text-sm font-medium mb-1.5">Batch kompos (opsional)</label>
                            <select id="compost_id" name="compost_id" class="w-full bg-white text-gray-800 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-velora-100">
                                <option value="">Pilih batch kompos</option>
                                @foreach($composts as $compost)
                                    <option value="{{ $compost['id'] }}" @selected((string) old('compost_id') === (string) $compost['id'])>{{ $compost['nama_batch'] ?: 'Batch #' . $compost['id'] }}</option>
                                @endforeach
                            </select>
                            @error('compost_id')<p class="text-xs text-red-100 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="tanggal_jadwal" class="block text-sm font-medium mb-1.5">Tanggal Kegiatan</label>
                            <input type="date" id="tanggal_jadwal" name="tanggal_jadwal" value="{{ old('tanggal_jadwal', date('Y-m-d')) }}" required class="w-full bg-white text-gray-800 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-velora-100">
                        </div>

                        <div>
                            <label for="catatan" class="block text-sm font-medium mb-1.5">Catatan Tambahan</label>
                            <textarea id="catatan" name="catatan" rows="3" maxlength="500" placeholder="Dosis pupuk atau kondisi tanaman..." class="w-full bg-white text-gray-800 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-velora-100 resize-none">{{ old('catatan') }}</textarea>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full bg-velora-100 hover:brightness-95 active:scale-95 text-gray-900 font-bold py-2.5 px-4 rounded-lg text-sm transition cursor-pointer shadow-xs">
                                Simpan catatan
                            </button>
                        </div>
                    </form>
                </section>
            </div>
        </div>

    </main>

    <script>
        const activityType = document.getElementById('jenis_aktivitas');
        const plantTarget = document.getElementById('plant-target');
        const compostTarget = document.getElementById('compost-target');

        function toggleActivityTarget() {
            const isCompostHarvest = activityType.value === 'panen kompos';
            plantTarget.classList.toggle('hidden', isCompostHarvest);
            compostTarget.classList.toggle('hidden', !isCompostHarvest);
            document.getElementById('user_plant_id').disabled = isCompostHarvest;
            document.getElementById('compost_id').disabled = !isCompostHarvest;
        }

        activityType.addEventListener('change', toggleActivityTarget);
        toggleActivityTarget();
    </script>
</body>
</html>
