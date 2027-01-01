@extends('layouts.app')

@section('title', $program->judul_tampil)
@section('meta_description', \Illuminate\Support\Str::limit(trim((string) preg_replace('/\s+/u', ' ', (string) ($program->penjelasan_tampil ?? $program->judul_tampil))), 150))
@section('og_type', 'article')

@section('content')
    @php
        $fotoUtama = $program->foto_src;
        $galeriItems = $program->galeri_items;
        $iconPath = match ($ikon ?? null) {
            'tunas' => '<path d="M12 21v-8" stroke-linecap="round"/><path d="M12 13c0-4 3-7 8-8-1 5-4 8-8 8Z" stroke-linejoin="round"/><path d="M12 15c0-3-2-6-6-7 0 4 2 7 6 7Z" stroke-linejoin="round"/>',
            'tetesan' => '<path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11Z" stroke-linejoin="round"/>',
            'daur_ulang' => '<path d="M4 12a8 8 0 0 1 13.7-5.6" stroke-linecap="round"/><path d="M18 3v4h-4" stroke-linecap="round" stroke-linejoin="round"/><path d="M20 12a8 8 0 0 1-13.7 5.6" stroke-linecap="round"/><path d="M6 21v-4h4" stroke-linecap="round" stroke-linejoin="round"/>',
            default => '<circle cx="12" cy="12" r="9"/>',
        };
    @endphp

    <section class="bg-white pb-8 pt-24 text-center sm:pb-10 sm:pt-24 lg:pb-12 lg:pt-24" aria-label="Ringkasan Program Kerja">
        <x-container>
            <div class="mx-auto max-w-3xl text-center">
                <h1 class="text-3xl font-semibold leading-tight tracking-tight text-[#14532D] sm:text-5xl lg:text-[3.25rem]">
                    {{ $program->judul_tampil }}
                </h1>

                @if (filled($program->deskripsi_tampil))
                    <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-[#526358] sm:text-base">
                        {{ $program->deskripsi_tampil }}
                    </p>
                @endif
            </div>
        </x-container>
    </section>

    <div class="relative w-full overflow-hidden bg-[#112A1E]">
        @if ($fotoUtama)
            <div class="h-[260px] w-full sm:h-[380px] lg:h-[460px] xl:h-[520px]">
                <img src="{{ $fotoUtama }}"
                     alt="Foto {{ $program->judul_tampil }}"
                     loading="eager"
                     class="h-full w-full object-cover">
            </div>
        @else
            <div class="flex h-[220px] w-full flex-col items-center justify-center gap-3 bg-green-50 p-6 text-center sm:h-[280px]">
                <span class="flex h-16 w-16 items-center justify-center rounded-full bg-green-100 text-[#14532D]">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-8 w-8" aria-hidden="true">{!! $iconPath !!}</svg>
                </span>
                <span class="text-sm font-medium text-[#526358]">Foto belum tersedia</span>
            </div>
        @endif
    </div>

    <x-container class="py-10 sm:py-12 lg:py-14">
        <section class="w-full overflow-hidden rounded-2xl border border-[#DCE5DC] bg-white shadow-[0_14px_38px_-12px_rgba(17,42,30,0.18)]">
            <div class="px-6 pb-7 pt-8 sm:px-10 sm:pb-8 sm:pt-10 lg:px-16 lg:pb-10 lg:pt-12">
                <div class="text-center">
                    <h2 class="text-xl font-bold text-[#14532D] sm:text-2xl">Tentang {{ $program->judul_tampil }}</h2>
                    <span class="mx-auto mt-2.5 block h-[3px] w-16 rounded-full bg-[#14532D]" aria-hidden="true"></span>
                </div>

                @if (filled($program->penjelasan_tampil))
                    <div class="mt-6 text-justify text-base leading-relaxed text-[#163020]">
                        <x-rich-text :teks="$program->penjelasan_tampil" />
                    </div>
                @else
                    <p class="mt-5 text-center text-sm text-[#526358]">Penjelasan lengkap untuk program kerja ini belum ditambahkan.</p>
                @endif
            </div>

            @if (filled($program->penulis))
                <div class="border-t-2 border-t-[#C25934] bg-[#FAFBF9] px-6 py-3 text-center text-sm text-[#526358] sm:px-10 sm:py-3.5">
                    <span class="font-semibold text-[#14532D]">Penulis / Pelaksana:</span>
                    <span class="ml-1 text-[#163020]">{{ $program->penulis }}</span>
                </div>
            @endif
        </section>
    </x-container>

    <x-activity-gallery
        :items="$galeriItems"
        judul="Foto Kegiatan"
        :pengantar="'Dokumentasi kegiatan '.$program->judul_tampil.' bersama masyarakat Desa Sukajaya.'"
        :konteks="$program->judul_tampil" />

    <x-container class="py-5 sm:py-6">
        <div class="flex justify-center">
            <x-button :href="route('home').'#program'" variant="outline">Kembali ke beranda</x-button>
        </div>
    </x-container>
@endsection
