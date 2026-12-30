@props(['plant', 'gelap' => false])

@php
    $baris = array_filter([
        'Famili' => $plant->famili,
        'Genus' => $plant->genus,
        'Spesies' => $plant->nama_ilmiah,
    ], fn ($nilai) => filled($nilai));
@endphp

@if (filled($plant->famili) && $baris !== [])
    <dl {{ $attributes->merge(['class' => 'grid grid-cols-[auto_1fr] gap-x-3 gap-y-1 text-sm leading-snug']) }} aria-label="Klasifikasi ilmiah">
        @foreach ($baris as $label => $nilai)
            <dt class="{{ $gelap ? 'text-white/70' : 'text-gray-500' }}">{{ $label }}</dt>
            <dd class="{{ $gelap ? 'text-white' : 'text-gray-800' }} @if ($label === 'Spesies') italic @endif">{{ $nilai }}</dd>
        @endforeach
    </dl>
@endif
