@props([])

@php
    $tahunMulai = (int) config('desa_hijau.tahun_mulai', 2026);
    $tahunSekarang = (int) date('Y');
    $tahun = $tahunSekarang > $tahunMulai ? $tahunMulai.'-'.$tahunSekarang : (string) $tahunMulai;
    $kredit = trim((string) config('desa_hijau.kredit'));
@endphp

<footer class="mt-14 border-t border-green-100 bg-green-50/70">
    <x-container class="py-8">
        <div class="grid gap-6 sm:grid-cols-2 sm:gap-8">
            <div>
                <p class="text-base font-bold text-green-900">Desa Hijau Sukajaya</p>
                <p class="mt-1 max-w-md text-sm text-gray-600">
                    Katalog digital tanaman warga Desa Sukajaya.
                </p>
            </div>

            <nav aria-label="Navigasi footer" class="flex flex-wrap gap-x-5 gap-y-2 text-sm font-semibold text-green-900 sm:justify-end">
                <a href="{{ route('home') }}" class="hover:underline">Beranda</a>
                <a href="{{ route('plants.index') }}" class="hover:underline">Katalog Tanaman</a>
                <a href="{{ route('about') }}" class="hover:underline">Tentang &amp; Kontak</a>
            </nav>
        </div>

        <x-contact-list class="mt-4" />

        <p class="mt-6 text-xs text-gray-500">
            © {{ $tahun }} Desa Hijau Sukajaya.@if ($kredit !== '') {{ $kredit }}@endif
        </p>
    </x-container>
</footer>
