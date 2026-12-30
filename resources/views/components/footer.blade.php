@props([])

@php
    $tahunMulai = (int) config('desa_hijau.tahun_mulai', 2026);
    $tahunSekarang = (int) date('Y');
    $tahun = $tahunSekarang > $tahunMulai ? $tahunMulai.'-'.$tahunSekarang : (string) $tahunMulai;
    $kredit = trim((string) config('desa_hijau.kredit'));
@endphp

<footer class="mt-14 border-t border-[#0B1C14] bg-[#112A1E] text-white">
    <x-container class="py-8">
        <div class="grid gap-6 sm:grid-cols-2 sm:gap-8">
            <div>
                <p class="text-base font-bold text-white">Desa Hijau Sukajaya</p>
                <p class="mt-1 max-w-md text-sm text-white/80">
                    Katalog digital tanaman warga Desa Sukajaya.
                </p>
            </div>

            <nav aria-label="Navigasi footer" class="flex flex-wrap gap-x-5 gap-y-2 text-sm font-semibold text-white sm:justify-end">
                <a href="{{ route('home') }}" class="text-white/90 transition hover:text-white hover:underline">Beranda</a>
                <a href="{{ route('plants.index') }}" class="text-white/90 transition hover:text-white hover:underline">Katalog Tanaman</a>
                <a href="{{ route('about') }}" class="text-white/90 transition hover:text-white hover:underline">Tentang &amp; Kontak</a>
            </nav>
        </div>

        <x-contact-list :gelap="true" class="mt-4" />

        <p class="mt-6 text-xs text-white/60">
            © {{ $tahun }} Desa Hijau Sukajaya.@if ($kredit !== '') {{ $kredit }}@endif
        </p>
    </x-container>
</footer>
