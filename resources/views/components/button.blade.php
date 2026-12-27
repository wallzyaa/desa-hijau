@props(['href', 'variant' => 'primary'])

@php
    $kelasVarian = match ($variant) {
        'outline' => 'border border-green-800 text-green-900 hover:bg-green-50',
        'white' => 'bg-white text-green-900 hover:bg-green-50',
        default => 'bg-green-800 text-white hover:bg-green-900',
    };
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => "inline-flex h-11 items-center justify-center rounded-full px-5 text-sm font-semibold transition {$kelasVarian}"]) }}>
    {{ $slot }}
</a>
