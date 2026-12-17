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
