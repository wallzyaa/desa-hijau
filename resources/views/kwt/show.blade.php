@extends('layouts.app')

@section('title', $lokasi->nama)
@section('meta_description', \Illuminate\Support\Str::limit(trim((string) preg_replace('/\s+/u', ' ', (string) ($lokasi->penjelasan_tampil ?? $lokasi->nama))), 150))
@section('og_type', 'article')

@section('content')
    @php
        $tanpaFoto = str_ends_with($lokasi->foto_src, 'placeholder-tanaman.svg');
        $mapsHref = $lokasi->maps_href;
        $waHref = $lokasi->whatsapp_href;
    @endphp

    <section class="bg-white pb-8 pt-24 text-center sm:pb-10 sm:pt-24 lg:pb-12 lg:pt-24" aria-label="Ringkasan Lahan KWT">
        <x-container>
            <div class="mx-auto max-w-3xl text-center">
                <h1 class="text-3xl font-light leading-tight tracking-tight text-[#14532D] sm:text-5xl lg:text-[3.25rem]">
                    {{ $lokasi->nama }}
                </h1>

                @if (filled($lokasi->deskripsi))
                    <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-[#526358] sm:text-base">
                        {{ $lokasi->deskripsi }}
                    </p>
                @endif
            </div>
        </x-container>
    </section>

    <div class="relative w-full overflow-hidden bg-[#112A1E]">
        @if (! $tanpaFoto)
            <div class="h-[260px] w-full sm:h-[380px] lg:h-[460px] xl:h-[520px]">
                <img src="{{ $lokasi->foto_src }}"
                     alt="Foto {{ $lokasi->nama }}"
                     loading="eager"
                     class="h-full w-full object-cover"
                     onerror="this.onerror=null;this.src='{{ asset('images/placeholder-tanaman.svg') }}';">
            </div>
        @else
            <div class="flex h-[220px] w-full flex-col items-center justify-center gap-3 bg-green-50 p-6 text-center sm:h-[280px]">
                <img src="{{ $lokasi->foto_src }}"
                     alt="Foto {{ $lokasi->nama }}"
                     loading="eager"
                     class="h-24 w-24 object-contain">
                <span class="text-sm font-medium text-[#526358]">Foto belum tersedia</span>
            </div>
        @endif
    </div>

    <x-container class="py-10 sm:py-12 lg:py-14">
        <section class="w-full overflow-hidden rounded-2xl border border-[#DCE5DC] bg-white shadow-[0_14px_38px_-12px_rgba(17,42,30,0.18)]">
            <div class="px-6 pb-7 pt-8 sm:px-10 sm:pb-8 sm:pt-10 lg:px-16 lg:pb-10 lg:pt-12">
                <div class="text-center">
                    <h2 class="text-xl font-normal text-[#14532D] sm:text-2xl">Tentang {{ $lokasi->nama }}</h2>
                    <span class="mx-auto mt-2.5 block h-[3px] w-16 rounded-full bg-[#14532D]" aria-hidden="true"></span>
                </div>

                @if (filled($lokasi->penjelasan_tampil))
                    <div class="mt-6 text-justify text-[17px] font-light leading-relaxed text-[#163020]">
                        <x-rich-text :teks="$lokasi->penjelasan_tampil" />
                    </div>
                @else
                    <p class="mt-5 text-center text-sm text-[#526358]">Penjelasan lengkap untuk lahan ini belum ditambahkan.</p>
                @endif
            </div>

            <aside class="border-t-2 border-t-[#C25934] bg-[#FAFBF9] px-6 py-5 sm:px-10 sm:py-6 lg:px-16" aria-label="Kontak dan Lokasi">
                <h2 class="text-center text-base font-normal text-[#14532D] sm:text-lg">Kontak &amp; Lokasi</h2>

                @if (filled($lokasi->lokasi_label) || filled($lokasi->narahubung_nama))
                    <dl class="mt-3 flex flex-wrap items-center justify-center gap-x-8 gap-y-2 text-center text-sm">
                        @if (filled($lokasi->lokasi_label))
                            <div>
                                <dt class="inline text-xs font-semibold uppercase tracking-wider text-[#526358]">Lokasi:</dt>
                                <dd class="ml-1 inline font-medium text-[#163020]">{{ $lokasi->lokasi_label }}</dd>
                            </div>
                        @endif

                        @if (filled($lokasi->narahubung_nama))
                            <div>
                                <dt class="inline text-xs font-semibold uppercase tracking-wider text-[#526358]">Narahubung:</dt>
                                <dd class="ml-1 inline font-medium text-[#163020]">{{ $lokasi->narahubung_nama }}</dd>
                            </div>
                        @endif
                    </dl>
                @endif

                @if ($waHref || $mapsHref)
                    <div class="mt-4 flex flex-col justify-center gap-2.5 sm:flex-row sm:flex-wrap">
                        @if ($waHref)
                            <a href="{{ $waHref }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex h-11 items-center justify-center gap-2 rounded-full bg-[#14532D] px-5 text-sm font-semibold text-white transition hover:bg-[#112A1E] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#14532D]">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 shrink-0" aria-hidden="true">
                                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                Hubungi via WhatsApp
                            </a>
                        @endif

                        @if ($mapsHref)
                            <a href="{{ $mapsHref }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex h-11 items-center justify-center gap-2 rounded-full border border-[#DCE5DC] bg-white px-5 text-sm font-semibold text-[#14532D] transition hover:border-[#C25934] hover:text-[#C25934] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#14532D]">
                                Lihat di Google Maps
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4 shrink-0" aria-hidden="true">
                                    <path d="M7 17 17 7M9 7h8v8" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        @endif
                    </div>
                @elseif (blank($lokasi->narahubung_nama) && blank($lokasi->lokasi_label))
                    <p class="mt-2 text-center text-sm text-[#526358]">Informasi kontak belum ditambahkan.</p>
                @endif
            </aside>
        </section>
    </x-container>

    <x-activity-gallery
        :items="$lokasi->galeri_items"
        judul="Foto Kegiatan"
        :pengantar="'Dokumentasi kegiatan '.$lokasi->nama.' bersama warga Desa Sukajaya.'"
        :konteks="$lokasi->nama" />

    <x-container class="py-5 sm:py-6">
        <div class="flex justify-center">
            <x-button :href="route('home').'#kwt'" variant="outline">Kembali ke beranda</x-button>
        </div>
    </x-container>
@endsection
