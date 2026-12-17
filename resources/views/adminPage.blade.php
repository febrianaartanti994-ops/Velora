<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
</head>
<body class="min-h-screen bg-velora-50 font-sans antialiased">
    
   <nav class="bg-velora-200 text-white px-4 sm:px-8 py-3.5 shadow-sm relative">
        <div class="max-w-6xl mx-auto flex items-center justify-between">

            <a href="{{ route('adminPage') }}" class="flex items-center gap-2.5 text-xl sm:text-2xl font-bold tracking-wide hover:opacity-90 transition">
                <img
                src="{{ asset('images/velora_logo.png') }}"
                alt="Logo Velora Greenhouse"
                class="h-8 w-auto sm:h-9">
                <span>Velora</span> 
            </a>

            <div class="hidden md:flex items-center space-x-8 text-base font-medium">
                <a href="{{ route('dashboard') }}" class="hover:text-velora-100 transition-colors">Dashboard</a>
                <a href="{{ route('activity') }}" class="hover:text-velora-100 transition-colors">User Management</a>
            </div>

             <button type="button" id="mobile-menu-btn" aria-label="Buka Menu" class="md:hidden p-2 rounded-lg hover:bg-white/15 active:scale-95 transition cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
            </button>

        </div>

        <div id="mobile-menu" class="hidden md:hidden mt-3 pt-3 border-t border-white/15 flex flex-col space-y-2 text-sm font-medium">
            <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg hover:bg-white/10 transition">Dashboard</a>
            <a href="{{ route('activity') }}" class="px-3 py-2 rounded-lg hover:bg-white/10 transition">User Management</a>
        </div>
    </nav>

    <section class="bg-velora-200 py-6 sm:py-8">
        <div class="mx-auto grid max-w-6xl grid-cols-12 gap-4 px-4 sm:gap-6 sm:px-6">

            <div class="col-span-12 flex flex-col justify-center rounded-sm bg-primary p-5 text-white sm:col-span-4 sm:p-6">
                <span class="text-sm font-medium opacity-90">Total User</span>
                <span class="mt-2 text-3xl font-bold sm:text-4xl">{{ $totalUser }}</span>
            </div>

            <div class="col-span-12 flex flex-col justify-center rounded-sm bg-primary p-5 text-white sm:col-span-8 sm:p-6">
                <span class="text-sm font-medium opacity-90">Status Keaktifan User</span>
                <div class="mt-2 flex flex-wrap items-baseline gap-x-6 gap-y-1">
                    <span class="text-2xl font-bold sm:text-3xl">
                        {{ $userAktif }} <span class="text-sm font-normal opacity-90">Aktif</span>
                    </span>
                    <span class="text-2xl font-bold opacity-75 sm:text-3xl">
                        {{ $userTdkAktif }} <span class="text-sm font-normal">Tidak Aktif</span>
                    </span>
                </div>
            </div>

        </div>
    </section>

    <main class="py-6 sm:py-8">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="overflow-hidden rounded-sm bg-velora-200 text-white">

                <div class="flex flex-col justify-between gap-3 border-b border-black/20 px-4 py-4 sm:flex-row sm:items-center sm:px-6">
                    <h2 class="text-base font-semibold">Tabel Database User</h2>

                    <form method="GET" action="{{ route('adminPage') }}" class="w-full sm:w-auto">
                        <input type="text" 
                        name="search" 
                        value="{{ request('search') }}"
                        placeholder="Cari username atau email..."
                        class="w-full rounded-sm bg-white/15 px-3 py-1.5 text-sm text-white placeholder-white/70 focus:outline-none focus:ring-1 focus:ring-white s,:w-64">
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-white/20 bg-black/10 text-xs uppercase whitespace-nowrap">
                            <tr>
                                <th class="px-6 py-3 sm:px-6">ID</th>
                                <th class="px-6 py-3 sm:px-6">Username</th>
                                <th class="px-6 py-3 sm:px-6">Email</th>
                                <th class="px-6 py-3 sm:px-6">Status</th>
                                <th class="px-6 py-3 sm:px-6">Terakhir Aktif</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/15 whitespace-nowrap">
                            @forelse($users as $user)
                            <tr class="hover:bg-white/10">
                                <td class="px-6 py-3.5 font-mono text-xs sm:px-6">{{ $user->id }}</td>
                                <td class="px-6 py-3.5 font-medium sm:px-6">{{ $user->username }}</td>
                                <td class="px-6 py-3.5 opacity-90 sm:px-6">{{ $user->email }}</td>
                                <td class="px-6 py-3.5">
                                    @if($user->status)
                                        <span class="rounded-sm bg-white/20 px-2.5 py-0.5  text-xs font-medium">Aktif</span>
                                    @else 
                                        <span class="rounded-sm bg-black/20 px-2.5 py-0.5 text-xs font-medium opacity-80">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 opacity-80 sm:px-6">
                                    {{ $user->updated_at ? $user->updated_at->diffForHumans() : '-' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center opacity-80 sm:px-6">
                                    Tidak ada data user yang ditemukan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </main>

</body>
</html>