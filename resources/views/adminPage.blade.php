<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-velora-50 font-sans antialiased">
    
    <header class="sticky top-0 z-50 bg-velora-200 text-white shadow-sm">
        <div class="mx-auto flex w-full items-center justify-between px-5 py-1">

            <a href="{{ route('adminPage') }}" class="flex items-center gap-2.5 text-xl font-bold tracking-tight text-white">
                <img
                src="{{ asset('images/velora_logo.png') }}"
                alt="Logo Velora Greenhouse"
                class="h-15 w-auto"
            >
                <span>Velora</span> 
            </a>
            <nav class="flex items-center text-sm font-medium gap-5">
                <a href="{{ route('adminPage') }}" class="underline underline-offset-4">Dashboard</a>
                <a href="#" class="opacity-85 hover:opacity-100">User Management</a>
            </nav>
        </div>
    </header>

    <section class="bg-velora-200 py-8">
        <div class="mx-auto grid max-w-6xl grid-cols-12 gap-6 px-6">

            <div class="col-span-5 flex flex-col justify-center rounded-sm bg-primary p-6 text-white sm:col-span-4">
                <span class="text-sm font-medium opacity-90">Total User</span>
                <span class="mt-2 text-3xl font-bold sm:text-4xl">{{ $totalUser }}</span>
            </div>

            <div class="col-span-7 flex flex-col justify-center rounded-sm bg-primary p-6 text-white sm:col-span-8">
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

    <main class="py-8">
        <div class="mx-auto max-w-6xl px-6">
            <div class="overflow-hidden rounded-sm bg-velora-200 text-white">

                <div class="flex flex-col justify-between gap-3 border-b border-black/20 px-6 py-4 sm:flex-row sm:items-center">
                    <h2 class="text-base font-semibold">Tabel Database User</h2>

                    <form method="GET" action="{{ route('adminPage') }}">
                        <input type="text" 
                        name="search" 
                        value="{{ request('search') }}"
                        placeholder="Cari username atau email..."
                        class="rounded-sm bg-white/15 px-3 py-1.5 text-sm text-white placeholder-white/70 focus:outline-none focus:ring-1 focus:ring-white">
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-white/20 bg-black/10 text-xs uppercase">
                            <tr>
                                <th class="px-6 py-3">ID</th>
                                <th class="px-6 py-3">Username</th>
                                <th class="px-6 py-3">Email</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Terakhir Aktif</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/15">
                            @forelse($users as $user)
                            <tr class="hover:bg-white/10">
                                <td class="px-6 py-3.5 font-mono text-xs">{{ $user->id }}</td>
                                <td class="px-6 py-3.5 font-medium">{{ $user->username }}</td>
                                <td class="px-6 py-3.5 opacity-90">{{ $user->email }}</td>
                                <td class="px-6 py-3.5">
                                    @if($user->status)
                                        <span class="rounded-sm bg-white/20 px-2.5 py-0.5  text-xs font-medium">Aktif</span>
                                    @else 
                                        <span class="rounded-sm bg-black/20 px-2.5 py-0.5 text-xs font-medium opacity-80">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 opacity-80">
                                    {{ $user->updated_at ? $user->updated_at->diffForHumans() : '-' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-6 text-center opacity-80">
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