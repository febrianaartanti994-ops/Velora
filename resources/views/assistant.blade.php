<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Velora AI Assistant</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-velora-50 min-h-screen flex flex-col font-sans text-gray-800">

    <!-- Navbar Utama Velora -->
    <nav class="bg-velora-200 text-white px-8 py-4 flex items-center justify-between shadow-sm">
        <a href="{{ route('dashboard') }}" class="text-2xl font-bold tracking-wide">Velora</a>
        
        <div class="flex items-center space-x-8 text-base font-medium">
            <a href="{{ route('dashboard') }}" class="hover:text-velora-100 transition">Dashboard</a>
            <a href="{{ route('activity') }}" class="hover:text-velora-100 transition">Activity</a>
            <a href="{{ route('records') }}" class="hover:text-velora-100 transition">Records</a>
            <a href="{{ route('assistant') }}" class="underline underline-offset-8 font-semibold">AI Assistant</a>
        </div>

        <a href="{{ route('user_flex') }}" class="w-10 h-10 rounded-full bg-velora-100 flex items-center justify-center text-velora-200 font-bold hover:opacity-90 transition" title="Profil Petani">
            {{ strtoupper(substr(Auth::user()->name ?? 'P', 0, 1)) }}
        </a>
    </nav>

    <!-- Kontainer Utama Chat Panel -->
    <main class="flex-1 flex items-center justify-center p-6">
        <div class="w-full max-w-5xl bg-white rounded-xl shadow-md overflow-hidden flex flex-col h-[78vh] border border-velora-200/25">
            
            <!-- Header Panel Velora AI -->
            <div class="bg-velora-200 px-6 py-4 flex items-center space-x-4">
                <div class="w-10 h-10 rounded-full bg-black/20 flex items-center justify-center text-white font-bold text-lg">
                    V
                </div>
                <div>
                    <h1 class="text-white text-xl font-bold leading-tight">Velora AI</h1>
                    <p class="text-velora-100 text-xs">Asisten Agronomi & Monitoring Kebun</p>
                </div>
            </div>

            <!-- Area Riwayat Gelembung Chat -->
            <div id="chat-messages" class="flex-1 p-6 overflow-y-auto space-y-4 bg-white">
                <!-- Pesan Pembuka dari AI -->
                <div class="flex items-start space-x-3 max-w-2xl">
                    <div class="w-8 h-8 rounded-full bg-velora-200 text-white flex items-center justify-center text-sm font-bold shrink-0">
                        V
                    </div>
                    <div class="bg-velora-100 text-gray-800 px-4 py-3 rounded-2xl rounded-tl-none text-sm leading-relaxed shadow-sm">
                        Halo! Aku <strong>Velora AI</strong>. Ada yang bisa kubantu soal kondisi tanaman, jadwal pemupukan, atau potensi wabah di kebunmu hari ini?
                    </div>
                </div>
            </div>

            <!-- Form Input Pesan di Bagian Bawah -->
            <div class="p-4 bg-white border-t border-velora-100">
                <form id="chat-form" class="bg-velora-50 border border-velora-100 rounded-xl p-2 flex items-center space-x-3">
                    <input 
                        type="text" 
                        id="chat-input" 
                        placeholder="Tanyakan kondisi tanaman, saran pupuk, atau hama..." 
                        class="flex-1 bg-transparent px-4 py-2 text-gray-800 placeholder-gray-500 focus:outline-none text-sm"
                        autocomplete="off"
                        required
                    >
                    <button 
                        type="submit" 
                        id="send-btn"
                        class="bg-velora-200 hover:brightness-90 text-white px-5 py-2.5 rounded-lg font-medium text-sm transition flex items-center justify-center cursor-pointer disabled:opacity-50"
                    >
                        Kirim
                    </button>
                </form>
            </div>

        </div>
    </main>

    <!-- Script Komunikasi ke Laravel -> n8n -->
    <script>
        const chatForm = document.getElementById('chat-form');
        const chatInput = document.getElementById('chat-input');
        const chatMessages = document.getElementById('chat-messages');
        const sendBtn = document.getElementById('send-btn');

        function formatText(text) {
            return text
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                .replace(/\n/g, '<br>');
        }

        function appendUserMessage(text) {
            const wrapper = document.createElement('div');
            wrapper.className = 'flex justify-end';
            wrapper.innerHTML = `
                <div class="bg-velora-200 text-white px-4 py-3 rounded-2xl rounded-tr-none max-w-xl text-sm leading-relaxed shadow-sm">
                    ${formatText(text)}
                </div>
            `;
            chatMessages.appendChild(wrapper);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        function appendAiMessage(text, isError = false) {
            const wrapper = document.createElement('div');
            wrapper.className = 'flex items-start space-x-3 max-w-2xl';
            const bubbleColor = isError ? 'bg-red-100 text-red-700' : 'bg-velora-100 text-gray-800';
            
            wrapper.innerHTML = `
                <div class="w-8 h-8 rounded-full bg-velora-200 text-white flex items-center justify-center text-sm font-bold shrink-0">
                    V
                </div>
                <div class="${bubbleColor} px-4 py-3 rounded-2xl rounded-tl-none text-sm leading-relaxed shadow-sm">
                    ${formatText(text)}
                </div>
            `;
            chatMessages.appendChild(wrapper);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        function appendLoading() {
            const id = 'loading-' + Date.now();
            const wrapper = document.createElement('div');
            wrapper.id = id;
            wrapper.className = 'flex items-start space-x-3 max-w-2xl';
            wrapper.innerHTML = `
                <div class="w-8 h-8 rounded-full bg-velora-200 text-white flex items-center justify-center text-sm font-bold shrink-0">
                    V
                </div>
                <div class="bg-velora-100 text-gray-600 px-4 py-3 rounded-2xl rounded-tl-none text-sm italic">
                    Velora AI sedang menganalisis kebunmu...
                </div>
            `;
            chatMessages.appendChild(wrapper);
            chatMessages.scrollTop = chatMessages.scrollHeight;
            return id;
        }

        chatForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const message = chatInput.value.trim();
            if (!message) return;

            appendUserMessage(message);
            chatInput.value = '';
            chatInput.disabled = true;
            sendBtn.disabled = true;

            const loadingId = appendLoading();

            try {
                const response = await fetch("{{ route('ai.send') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ message: message })
                });

                const data = await response.json();
                document.getElementById(loadingId)?.remove();

                if (response.ok && data.status === 'success') {
                    appendAiMessage(data.reply);
                } else {
                    appendAiMessage(data.message || 'Gagal mendapatkan balasan dari AI.', true);
                }
            } catch (error) {
                document.getElementById(loadingId)?.remove();
                appendAiMessage('Terjadi kesalahan jaringan saat menghubungi server.', true);
            } finally {
                chatInput.disabled = false;
                sendBtn.disabled = false;
                chatInput.focus();
            }
        });
    </script>
</body>
</html>