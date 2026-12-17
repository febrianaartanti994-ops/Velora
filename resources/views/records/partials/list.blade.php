<section class="bg-velora-200 text-white rounded-xl p-5 sm:p-6 flex-1 flex flex-col shadow-sm min-h-[340px]">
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
