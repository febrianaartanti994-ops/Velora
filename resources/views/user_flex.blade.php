<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Velora User Flex</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/assistant.js'])
</head>
<body class="bg-velora-50 min-h-screen flex flex-col font-sans text-gray-800 antialiased">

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
                <a href="{{ route('activity') }}" class="hover:text-velora-100 transition-colors">Activity</a>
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
            <a href="{{ route('activity') }}" class="px-3 py-2 rounded-lg hover:bg-white/10 transition">Activity</a>
            <a href="{{ route('records') }}" class="px-3 py-2 rounded-lg hover:bg-white/10 transition">Records</a>
            <a href="{{ route('assistant') }}" class="px-3 py-2 rounded-lg bg-white/15 font-semibold">AI Assistant</a>
        </div>
    </nav>

    <div class="flex min-h-[calc(100vh-152px)] flex-col lg:flex-row">

        <div class="flex w-full flex-col items-center justify-center gap-4 bg-white p-8 lg:w-2/5">
            <div class="flex h-40 w-40 items-center justify-center rounded-full bg-velora-100">
                <svg class="h-24 w-24 text-velora-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4" />
                    <path stroke-linecap="round" d="M4 21c0-4 3.5-6 8-6s8 2 8 6" />
                </svg>
            </div>
            <p class="text-xl font-bold">{{$user->name ?? '-'}}</p>
        </div>

        <div class="flex w-full items-center justify-center bg-velora-200 p-8 lg:w-3/5">
            <div class="w-full max-w-md rounded-sm bg-white p-8">

                <h1 class="mb-4 text-2xl font-bold">Informasi Petani</h1>

                <form action="{{route('user.update')}}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="mb-1 block text-sm font-semibold">Nama Petani:</label>
                        <input type="text" name="name" value="{{ $user->name ?? ' '}}" 
                        class="w-full rounded-md border border-gray-800 px-2 py-1 text-sm text-gray-500 focus:outline-none focus:ring-2 focus:ring-velora-500">
                    </div>

                    <div class="mb-3">
                        <label class="mb-1 block text-sm font-semibold">Username:</label>
                        <input type="text" name="username" value ="{{  $user->username ?? ' '}}"
                            class="w-full rounded-md border border-gray-800 px-2 py-1 text-sm text-gray-500 focus:outline-none focus:ring-2 focus:ring-velora-500">
                    </div>

                    <div class="mb-3">
                        <label class="mb-1 block text-sm font-semibold">Email:</label>
                        <input type="email" name="email" value = "{{ $user->email ?? ' '}}" 
                            class="w-full rounded-md border border-gray-800 px-2 py-1 text-sm text-gray-500 focus:outline-none focus:ring-2 focus:ring-velora-500">
                    </div>

                    <div class="mb-3">
                        <label class="mb-1 block text-sm font-semibold">Lokasi:</label>
                        <input type="text" name="lokasi" value = "{{ $user->lokasi ?? ' '}}" 
                            class="w-full rounded-md border border-gray-800 px-2 py-1 text-sm text-gray-500 focus:outline-none focus:ring-2 focus:ring-velora-500">
                    </div>

                    <div class="mb-6">
                        <label class="mb-1 block text-sm font-semibold">Jenis Tanaman:</label>
                        <input type="text" name="tanaman" value = "{{ $plant ?? ' '}}" 
                            class="w-full rounded-md border border-gray-800 px-2 py-1 text-sm text-gray-500 focus:outline-none focus:ring-2 focus:ring-velora-500">
                    </div>

                    <div class="mx-auto w-4/5">
                   <button type="submit"
                    class="w-full rounded-sm bg-velora-200 py-1.5 text-sm font-semibold text-white hover:scale-95 transition duration-200 hover:bg-velora-200">
                    Simpan Perubahan
                    </button>
                 </div>
                 </form>

                <form action="{{ route('logout') }}" method="POST">
                @csrf
                <div class="mx-auto mt-2 w-4/5">
                <button type="submit"
                   class="w-full rounded-sm bg-velora-200 py-1.5 text-sm font-semibold text-white hover:scale-95 transition duration-200 hover:bg-velora-200">
                  Logout
                  </button>
                 </div>
                </form>

            </div>
        </div>

    </div>

</body>
</html>
