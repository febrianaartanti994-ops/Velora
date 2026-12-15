@props(['title' => null])

<div {{ $attributes->merge(['class' => 'border bg-velora-200 border-gray-200 p-6 shadow-sm']) }}>
    @if ($title)
        <h2 class="mb-2 text-lg font-semibold text-white">{{ $title }}</h2>
    @endif

    <div class="text-gray-600">
        {{ $slot }}
    </div>
</div>