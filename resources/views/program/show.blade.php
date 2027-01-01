@extends('layouts.app')

@section('title', $program->judul_tampil)
@section('meta_description', \Illuminate\Support\Str::limit(trim((string) preg_replace('/\s+/u', ' ', (string) ($program->penjelasan_tampil ?? $program->judul_tampil))), 150))
@section('og_type', 'article')

@section('content')
    @php
        $fotoUtama = $program->foto_src;
        $galeri = $program->galeri_src;
        $iconPath = match ($ikon ?? null) {
            'tunas' => '<path d="M12 21v-8" stroke-linecap="round"/><path d="M12 13c0-4 3-7 8-8-1 5-4 8-8 8Z" stroke-linejoin="round"/><path d="M12 15c0-3-2-6-6-7 0 4 2 7 6 7Z" stroke-linejoin="round"/>',
            'tetesan' => '<path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11Z" stroke-linejoin="round"/>',
            'daur_ulang' => '<path d="M4 12a8 8 0 0 1 13.7-5.6" stroke-linecap="round"/><path d="M18 3v4h-4" stroke-linecap="round" stroke-linejoin="round"/><path d="M20 12a8 8 0 0 1-13.7 5.6" stroke-linecap="round"/><path d="M6 21v-4h4" stroke-linecap="round" stroke-linejoin="round"/>',
            default => '<circle cx="12" cy="12" r="9"/>',
        };
    @endphp

    <section class="border-b border-[#0B1C14] bg-[#112A1E]" aria-label="Ringkasan Program Kerja">
        <x-container class="lg:grid lg:grid-cols-2 lg:items-center lg:gap-10 lg:pb-10 lg:pt-24">
            <div class="relative -mx-4 flex aspect-[4/3] items-center justify-center overflow-hidden bg-white ring-1 ring-white/15 shadow-lg shadow-black/25 sm:-mx-6 lg:order-2 lg:mx-0 lg:h-[380px] lg:aspect-auto lg:rounded-2xl">
                @if ($fotoUtama)
                    <img src="{{ $fotoUtama }}"
                         alt="Foto {{ $program->judul_tampil }}"
                         loading="eager"
                         class="absolute inset-0 h-full w-full object-cover">
                @else
                    <div class="flex flex-col items-center gap-3 p-6 text-center">
                        <span class="flex h-16 w-16 items-center justify-center rounded-full bg-green-100 text-green-800">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-8 w-8" aria-hidden="true">{!! $iconPath !!}</svg>
                        </span>
                        <span class="text-sm font-medium text-[#526358]">Foto belum tersedia</span>
                    </div>
                @endif
            </div>

            <div class="py-5 pb-6 lg:order-1 lg:py-0">
                <div class="lg:max-w-[34rem]">
                    <p class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-[#A7F3D0]">
                        Program Kerja
                    </p>

                    <h1 class="mt-2 text-2xl font-bold leading-tight text-white sm:text-3xl lg:text-5xl">{{ $program->judul_tampil }}</h1>

                    @if (filled($program->deskripsi_tampil))
                        <p class="mt-3 text-sm leading-relaxed text-white/85 sm:text-base">{{ $program->deskripsi_tampil }}</p>
                    @endif
                </div>
            </div>
        </x-container>
    </section>

    <x-container class="py-8 sm:py-10">
        <div class="space-y-6">
            <section class="rounded-2xl border border-[#DCE5DC] border-b-[3px] border-b-[#C25934] bg-white p-5 sm:p-7">
                <h2 class="text-lg font-bold text-[#14532D]">Tentang {{ $program->judul_tampil }}</h2>

                @if (filled($program->penjelasan_tampil))
                    <div class="mt-3 text-base leading-relaxed text-[#163020]">
                        <x-rich-text :teks="$program->penjelasan_tampil" />
                    </div>
                @else
                    <p class="mt-3 text-sm text-[#526358]">Penjelasan lengkap untuk program kerja ini belum ditambahkan.</p>
                @endif

                @if (filled($program->penulis))
                    <div class="mt-6 border-t border-[#DCE5DC] pt-4 text-sm text-[#526358]">
                        <span class="font-semibold text-[#14532D]">Penulis / Pelaksana:</span>
                        <span class="ml-1 text-[#163020]">{{ $program->penulis }}</span>
                    </div>
                @endif
            </section>

            @if ($galeri !== [])
                <section class="rounded-2xl border border-[#DCE5DC] border-b-[3px] border-b-[#C25934] bg-white p-5 sm:p-7" aria-label="Foto Kegiatan">
                    <h2 class="text-lg font-bold text-[#14532D]">Foto Kegiatan</h2>

                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($galeri as $i => $url)
                            <div class="overflow-hidden rounded-xl border border-[#DCE5DC] bg-green-50">
                                <div class="aspect-[4/3] w-full overflow-hidden">
                                    <img src="{{ $url }}"
                                         alt="Dokumentasi {{ $program->judul_tampil }} {{ $i + 1 }}"
                                         loading="lazy"
                                         class="h-full w-full object-cover">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <div class="mt-8 flex justify-center">
            <x-button :href="route('home').'#program'" variant="outline">Kembali ke beranda</x-button>
        </div>
    </x-container>
@endsection
