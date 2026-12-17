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
