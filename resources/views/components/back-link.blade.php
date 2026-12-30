@props(['gelap' => false])

@php
    $sekarang = url()->current();
    $sebelumnya = url()->previous();
    $basis = rtrim(url('/'), '/');
    $referer = (string) request()->headers->get('referer');

    // Kembali ke halaman sebelumnya hanya kalau masih di situs ini (path internal atau Beranda).
    $internal = $sebelumnya !== $sekarang && str_starts_with($sebelumnya, $basis.'/');
    $dariBeranda = $referer !== '' && rtrim($referer, '/') === $basis;

    $tujuan = ($internal || $dariBeranda) ? $sebelumnya : route('plants.index');
    $kelasWarna = $gelap
        ? 'text-white/90 hover:text-white focus-visible:outline-white'
        : 'text-green-800 hover:text-green-950';
@endphp

<a href="{{ $tujuan }}" {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full py-1 text-sm font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2 '.$kelasWarna]) }}>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4" aria-hidden="true">
        <path d="M19 12H5M11 6l-6 6 6 6" stroke-linecap="round" stroke-linejoin="round" />
    </svg>
    Kembali
</a>
