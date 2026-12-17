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
