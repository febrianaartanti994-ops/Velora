<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Velora - Records</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-velora-50 min-h-screen flex flex-col font-sans text-gray-800 antialiased">
    @include('records.partials.navigation')

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-8 py-6 sm:py-8">
        @if(session('success'))
            <div class="mb-5 bg-velora-100 border border-velora-200/40 text-velora-200 px-4 py-3 rounded-xl text-sm font-medium flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="font-bold cursor-pointer" aria-label="Tutup">&times;</button>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm" role="alert">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <div class="lg:col-span-8 flex flex-col gap-6">
                @include('records.partials.summary')
                @include('records.partials.list')
            </div>

            <div class="lg:col-span-4">
                @include('records.partials.form')
            </div>
        </div>
    </main>

    <script>
        const activityType = document.getElementById('jenis_aktivitas');
        const plantTarget = document.getElementById('plant-target');
        const compostTarget = document.getElementById('compost-target');

        function toggleActivityTarget() {
            const isCompostHarvest = activityType.value === 'panen kompos';
            plantTarget.classList.toggle('hidden', isCompostHarvest);
            compostTarget.classList.toggle('hidden', !isCompostHarvest);
            document.getElementById('user_plant_id').disabled = isCompostHarvest;
            document.getElementById('compost_id').disabled = !isCompostHarvest;
        }

        activityType.addEventListener('change', toggleActivityTarget);
        toggleActivityTarget();
    </script>
</body>
</html>
