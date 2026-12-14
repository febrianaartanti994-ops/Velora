<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Velora AI Assistant</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/assistant.js'])
</head>
<body class="bg-velora-50 min-h-screen flex flex-col font-sans text-gray-800 antialiased">

    <nav class="bg-velora-200 text-white px-4 sm:px-8 py-3.5 shadow-sm relative">
        <div class="max-w-6xl mx-auto flex items-center justify-between">

            <a href="{{ route('adminPage') }}" class="flex items-center gap-2.5 text-xl sm:text-2xl font-bold tracking-wide hover:opacity-90 transition">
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
                <a href="{{ route('assistant') }}" class="underline underline-offset-8 font-semibold">AI Assistant</a>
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

    <main class="flex-1 flex items-center justify-center p-2 sm:p-6">
        <div class="w-full max-w-5xl bg-white rounded-2xl shadow-md overflow-hidden flex flex-col h-[calc(100dvh-7.5rem)] sm:h-[78vh] border border-velora-200/25">
            
            <div class="bg-velora-200 px-4 sm:px-6 py-3.5 sm:py-4 flex items-center justify-between">
                <div class="flex items-center space-x-3 sm:space-x-4">
                    <div class="w-10 h-10 rounded-full bg-black/20 flex items-center justify-center text-white font-bold text-lg shrink-0">
                        V
                    </div>
                    <div>
                        <h1 class="text-white text-lg sm:text-xl font-bold leading-tight">Velora AI</h1>
                        <p class="text-velora-100 text-xs">Asisten agronomi</p>
                    </div>
                </div>

                <button type="button" id="clear-chat" class="text-xs bg-white/15 hover:bg-white/25 active:scale-95 text-white px-3 py-1.5 rounded-lg transition cursor-pointer">
                    Reset Chat
                </button>
            </div>

            <div id="chat-messages" data-greeting="{{ Auth::user()->name ?? 'Petani' }}" class="flex-1 p-4 sm:p-6 overflow-y-auto space-y-4 bg-white scroll-smooth">
                <div class="flex items-start space-x-2.5 sm:space-x-3 max-w-[90%] sm:max-w-2xl">
                    <div class="w-8 h-8 rounded-full bg-velora-200 text-white flex items-center justify-center text-sm font-bold shrink-0">
                        V
                    </div>
                    <div class="bg-velora-100 text-gray-800 px-4 py-3 rounded-2xl rounded-tl-none text-sm leading-relaxed shadow-xs break-words">
                        Halo, {{ Auth::user()->name ?? 'Petani' }}. Ada yang bisa saya bantu terkait kebun Anda?
                    </div>
                </div>
            </div>

            <div class="p-3 sm:p-4 bg-white">
                <form id="chat-form" data-endpoint="{{ route('ai.send') }}" class="bg-velora-50 border border-velora-200/30 focus-within:border-velora-200 focus-within:ring-2 focus-within:ring-velora-200/20 rounded-lg p-1.5 sm:p-2 flex items-center gap-2 sm:gap-3 transition-all">
                    <input 
                        type="text" 
                        id="chat-input" 
                        placeholder="Tanyakan kondisi tanaman, saran pupuk, atau hama..." 
                        class="flex-1 min-w-0 bg-transparent px-3 sm:px-4 py-2 text-gray-800 placeholder-gray-500 focus:outline-none text-sm"
                        autocomplete="off"
                        required
                    >
                    <button 
                        type="submit" 
                        id="send-btn"
                        class="bg-velora-200 hover:brightness-95 active:scale-95 text-white px-4 sm:px-5 py-2 sm:py-2.5 rounded-full font-medium text-sm transition-all flex items-center gap-1.5 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed shrink-0 shadow-xs"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                        </svg>
                    </button>
                </form>
            </div>

        </div>
    </main>

</body>
</html>