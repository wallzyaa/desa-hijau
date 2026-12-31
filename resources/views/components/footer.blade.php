@props([])

@php
    $tahunMulai = (int) config('desa_hijau.tahun_mulai', 2027);
    $tahunSekarang = (int) date('Y');
    $tahun = $tahunSekarang > $tahunMulai ? $tahunMulai.'-'.$tahunSekarang : (string) $tahunMulai;
    $kredit = trim((string) config('desa_hijau.kredit'));
    $lokasi = trim((string) config('desa_hijau.alamat')) ?: 'Kec. Sukatani, Kab. Purwakarta';
@endphp

<footer class="mt-14 border-t border-[#0B1C14] bg-[#112A1E] text-white">
    <x-container class="py-10">
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <p class="text-base font-bold text-white">Desa Hijau Sukajaya</p>
                <p class="mt-2 max-w-xs text-sm leading-relaxed text-white/80">
                    Katalog digital tanaman warga Desa Sukajaya.
                </p>
            </div>

            <div class="text-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#A7F3D0]">Lokasi desa</p>
                <p class="mt-2 leading-relaxed text-white/80">{{ $lokasi }}</p>
            </div>

            <nav aria-label="Navigasi footer" class="flex flex-col gap-2 text-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#A7F3D0]">Tautan</p>
                <a href="{{ route('home') }}" class="w-fit font-medium text-white/90 transition hover:text-white hover:underline">Beranda</a>
                <a href="{{ route('plants.index') }}" class="w-fit font-medium text-white/90 transition hover:text-white hover:underline">Katalog Tanaman</a>
                <a href="{{ route('about') }}" class="w-fit font-medium text-white/90 transition hover:text-white hover:underline">Tentang &amp; Kontak</a>
            </nav>

            <div class="text-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#A7F3D0]">Website desa</p>
                <a href="https://sukajaya.id"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="mt-2 inline-block font-semibold text-white transition hover:text-[#A7F3D0] hover:underline">
                    sukajaya.id
                </a>
                <p class="mt-1 leading-relaxed text-white/75">
                    Website resmi dan informasi pelayanan Desa Sukajaya.
                </p>
            </div>
        </div>

        <div class="mt-8 border-t border-white/15 pt-6 text-center">
            <p class="text-sm text-white/75">
                © {{ $tahun }} Desa Hijau Sukajaya. Hak Cipta Dilindungi{{ $kredit !== '' ? ' — '.$kredit : '' }}
            </p>
        </div>
    </x-container>
</footer>
