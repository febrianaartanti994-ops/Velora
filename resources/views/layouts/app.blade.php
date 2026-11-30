<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Velora')</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="bg-velora-50 font-['Space_Grotesk']">

    <header class="bg-velora-500" style="view-transition-name: site-header">
        <div class="mx-auto grid h-[72px] max-w-7xl grid-cols-[1fr_auto_1fr] items-center px-10">

            <a href="{{ route('dashboard') }}" class="text-lg font-bold text-velora-50">
                Velora
            </a>

            <nav class="flex items-center gap-8">
                <x-nav-link route="dashboard">Dashboard</x-nav-link>
                <x-nav-link route="activity">Activity</x-nav-link>
                <x-nav-link route="records">Records</x-nav-link>
                <x-nav-link route="assistant">AI Assistant</x-nav-link>
            </nav>
            
            <div class="flex justify-end">
                <a href="{{ route('user_flex') }}" class="h-11 w-11 rounded-full bg-velora-100"></a>
            </div>

        </div>
    </header>

    <main class="mx-auto max-w-7xl p-10">
        @yield('content')
    </main>

</body>
</html>