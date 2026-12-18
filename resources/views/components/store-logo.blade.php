@props(['store', 'class' => 'w-12 h-12', 'text' => 'text-base'])
@php
    $palette = [
        ['bg' => '#FEE2E2', 'fg' => '#B91C1C'],
        ['bg' => '#DBEAFE', 'fg' => '#1D4ED8'],
        ['bg' => '#DCFCE7', 'fg' => '#15803D'],
        ['bg' => '#FEF3C7', 'fg' => '#B45309'],
        ['bg' => '#EDE9FE', 'fg' => '#6D28D9'],
        ['bg' => '#CFFAFE', 'fg' => '#0E7490'],
        ['bg' => '#FCE7F3', 'fg' => '#BE185D'],
    ];
    $color = $palette[abs(crc32($store->name)) % count($palette)];
    $words = preg_split('/\s+/', trim($store->name));
    $initials = mb_strtoupper(mb_substr($words[0] ?? '', 0, 1) . mb_substr($words[1] ?? '', 0, 1));
    $useImage = $store->logo && ! $store->is_demo && ! str_contains((string) $store->logo, 'demo-stores/');
@endphp
<div {{ $attributes->merge(['class' => $class . ' rounded-lg sm:rounded-none border border-outline-variant flex items-center justify-center shrink-0 overflow-hidden']) }}
     style="{{ $useImage ? '' : 'background-color: ' . $color['bg'] . ';' }}">
    @if($useImage)
        <img src="{{ asset('storage/' . $store->logo) }}" alt="{{ $store->name }}" loading="lazy" decoding="async" class="w-full h-full object-contain p-1 bg-surface">
    @else
        <span class="font-display {{ $text }} font-bold" style="color: {{ $color['fg'] }};" aria-label="{{ $store->name }}">{{ $initials }}</span>
    @endif
</div>
