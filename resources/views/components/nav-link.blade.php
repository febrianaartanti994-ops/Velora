@props(['route'])

@php
    $active = request()->routeIs($route);
@endphp

<a href="{{ route($route) }}"
   {{ $attributes->class([
       'relative py-1 text-white transition hover:text-white/80',
       'font-semibold' => $active,
   ]) }}>
    {{ $slot }}

    @if ($active)
        <span class="absolute inset-x-0 -bottom-2 h-0.5 rounded bg-white"
              style="view-transition-name: nav-underline"></span>
    @endif
</a>