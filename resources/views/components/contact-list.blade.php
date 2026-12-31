@props(['gelap' => false])

@php
    $kontak = config('desa_hijau');
    $mediaSosial = array_filter([
        'Instagram' => filled($kontak['instagram'] ?? null) ? 'https://instagram.com/'.ltrim($kontak['instagram'], '@') : null,
        'Facebook' => filled($kontak['facebook'] ?? null) ? 'https://facebook.com/'.ltrim($kontak['facebook'], '@') : null,
        'YouTube' => filled($kontak['youtube'] ?? null) ? 'https://youtube.com/@'.ltrim($kontak['youtube'], '@') : null,
    ]);
    $kelasTeks = $gelap ? 'text-white/80' : 'text-gray-600';
    $kelasTautan = $gelap
        ? 'font-medium text-[#A7F3D0] underline hover:text-white'
        : 'font-medium text-green-800 underline';
@endphp

@if (filled($kontak['alamat'] ?? null) || filled($kontak['email'] ?? null) || filled($kontak['telepon'] ?? null) || filled($mediaSosial))
    <ul {{ $attributes->merge(['class' => 'space-y-1.5 text-sm '.$kelasTeks]) }}>
        @if (filled($kontak['alamat'] ?? null))
            <li>Alamat: {{ $kontak['alamat'] }}</li>
        @endif
        @if (filled($kontak['email'] ?? null))
            <li>Email: <a href="mailto:{{ $kontak['email'] }}" class="{{ $kelasTautan }}">{{ $kontak['email'] }}</a></li>
        @endif
        @if (filled($kontak['telepon'] ?? null))
            @php
                $nomorWa = preg_replace('/\D+/', '', (string) $kontak['telepon']);
                $nomorWa = str_starts_with($nomorWa, '0') ? '62'.substr($nomorWa, 1) : $nomorWa;
            @endphp
            <li>Telepon/WA: <a href="https://wa.me/{{ $nomorWa }}" target="_blank" rel="noopener" class="{{ $kelasTautan }}">{{ $kontak['telepon'] }}</a></li>
        @endif
        @if (filled($mediaSosial))
            <li class="flex flex-wrap gap-x-4 gap-y-1">
                @foreach ($mediaSosial as $nama => $url)
                    <a href="{{ $url }}" target="_blank" rel="noopener" class="{{ $kelasTautan }}">{{ $nama }}</a>
                @endforeach
            </li>
        @endif
    </ul>
@endif
