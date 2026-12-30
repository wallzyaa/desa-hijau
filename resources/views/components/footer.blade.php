@props([])

@php
    $tahunMulai = (int) config('desa_hijau.tahun_mulai', 2026);
    $tahunSekarang = (int) date('Y');
    $tahun = $tahunSekarang > $tahunMulai ? $tahunMulai.'-'.$tahunSekarang : (string) $tahunMulai;
    $kredit = trim((string) config('desa_hijau.kredit'));
    $lokasi = trim((string) config('desa_hijau.alamat')) ?: 'Desa Sukajaya, Kec. Telukjambe Timur, Kab. Karawang';
@endphp

<footer class="mt-14 border-t border-[#0B1C14] bg-[#112A1E] text-white">
    <x-container class="py-10">
        <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
            <div>
                <p class="text-base font-bold text-white">Desa Hijau Sukajaya</p>
                <p class="mt-2 max-w-xs text-sm leading-relaxed text-white/80">
                    Katalog digital tanaman warga Desa Sukajaya.
                </p>
                <p class="mt-4 text-xs text-white/60">
                    © {{ $tahun }} Desa Hijau Sukajaya.@if ($kredit !== '') {{ $kredit }}@endif
                </p>
            </div>

            <nav aria-label="Navigasi footer" class="flex flex-col gap-2 text-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#A7F3D0]">Tautan</p>
                <a href="{{ route('home') }}" class="w-fit font-medium text-white/90 transition hover:text-white hover:underline">Beranda</a>
                <a href="{{ route('plants.index') }}" class="w-fit font-medium text-white/90 transition hover:text-white hover:underline">Katalog Tanaman</a>
                <a href="{{ route('about') }}" class="w-fit font-medium text-white/90 transition hover:text-white hover:underline">Tentang &amp; Kontak</a>
                <a href="https://sukajaya.id"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="mt-1 w-fit font-medium text-[#A7F3D0] transition hover:text-white hover:underline">
                    sukajaya.id
                    <span class="block text-xs font-normal text-white/70">Website resmi Desa Sukajaya</span>
                </a>
            </nav>

            <div class="text-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#A7F3D0]">Lokasi desa</p>
                <p class="mt-2 max-w-xs leading-relaxed text-white/80">{{ $lokasi }}</p>
            </div>
        </div>
    </x-container>
</footer>
