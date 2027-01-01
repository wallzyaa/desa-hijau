@extends('layouts.app')

@section('title', $program->judul_tampil)
@section('meta_description', \Illuminate\Support\Str::limit(trim((string) preg_replace('/\s+/u', ' ', (string) ($program->deskripsi ?? $program->judul_tampil))), 150))
@section('og_type', 'article')

@section('content')
    @php
        $fotoUtama = $program->foto_src;
        $tanggal = $program->tanggal_tampil;
        $deskripsiSingkat = filled($program->deskripsi) ? trim((string) $program->deskripsi) : null;
        $penulis = filled($program->penulis) ? trim((string) $program->penulis) : null;
        $blokKonten = $program->konten_blok;
        $galeriItems = $program->galeri_items;
        $paragrafIndex = 0;
    @endphp

    {{-- 1. Header hijau tua selebar layar --}}
    <section class="w-full bg-brand-dark pb-12 pt-28 text-center text-white sm:pb-14 sm:pt-32 lg:pb-16 lg:pt-36" aria-label="Header Program Kerja">
        <x-container>
            <div class="mx-auto max-w-3xl text-center">
                @if ($tanggal)
                    <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-white/90 sm:text-[13px]">
                        {{ $tanggal }}
                    </p>
                @endif

                <h1 class="text-3xl font-light leading-tight tracking-tight text-white sm:text-5xl lg:text-[3.25rem]">
                    {{ $program->judul_tampil }}
                </h1>

                @if ($deskripsiSingkat)
                    <p class="mx-auto mt-4 max-w-2xl text-sm leading-relaxed text-white/85 sm:text-base">
                        {{ $deskripsiSingkat }}
                    </p>
                @endif
            </div>
        </x-container>
    </section>

    {{-- 2. Penulis (latar putih, rata tengah) --}}
    @if ($penulis)
        <div class="w-full bg-white py-5 text-center sm:py-6">
            <x-container>
                <p class="text-xs font-medium uppercase tracking-[0.14em] text-muted sm:text-[13px]">
                    OLEH <span class="font-bold text-brand">{{ $penulis }}</span>
                </p>
            </x-container>
        </div>
    @endif

    {{-- 3. Foto utama selebar layar --}}
    @if ($fotoUtama)
        <div class="w-full overflow-hidden bg-brand-dark">
            <img src="{{ $fotoUtama }}"
                 alt="Foto {{ $program->judul_tampil }}"
                 loading="eager"
                 class="h-[260px] w-full object-cover lg:h-[500px]">
        </div>
    @endif

    {{-- 4. Deskripsi lengkap (latar putih bersih, tanpa kartu/border/bayangan) --}}
    @if ($blokKonten !== [])
        <article class="w-full overflow-x-hidden bg-white pb-10 pt-7 md:pb-16 md:pt-12">
            <div class="mx-auto w-full max-w-[720px] space-y-5 px-5 text-left md:px-0">
                @foreach ($blokKonten as $blok)
                    @if ($blok['type'] === 'paragraf')
                        @php($isFirst = $paragrafIndex === 0)
                        @php($paragrafIndex++)

                        <p @class([
                            'whitespace-pre-line font-light text-ink',
                            'text-[18px] leading-[1.65] md:text-[21px] md:leading-[1.7]' => $isFirst,
                            'text-[16px] leading-[1.65] md:text-[18px] md:leading-[1.7]' => ! $isFirst,
                        ])>{{ $blok['teks'] }}</p>
                    @elseif ($blok['type'] === 'gambar')
                        <figure class="my-6 md:my-8">
                            <button type="button"
                                    data-lightbox-src="{{ $blok['url'] }}"
                                    data-lightbox-alt="{{ $blok['keterangan'] ?? 'Gambar '.$program->judul_tampil }}"
                                    data-lightbox-caption="{{ $blok['keterangan'] ?? '' }}"
                                    aria-label="Perbesar {{ $blok['keterangan'] ?? 'Gambar '.$program->judul_tampil }}"
                                    class="block w-full cursor-zoom-in overflow-hidden rounded-xl focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                                <img src="{{ $blok['url'] }}"
                                     alt="{{ $blok['keterangan'] ?? 'Gambar '.$program->judul_tampil }}"
                                     loading="lazy"
                                     class="block w-full rounded-xl object-cover">
                            </button>

                            @if (filled($blok['keterangan']))
                                <figcaption class="mt-2.5 text-center text-sm text-muted">
                                    {{ $blok['keterangan'] }}
                                </figcaption>
                            @endif
                        </figure>
                    @endif
                @endforeach
            </div>
        </article>
    @endif

    {{-- 5. Galeri foto kegiatan --}}
    <x-activity-gallery
        :items="$galeriItems"
        judul="Foto Kegiatan"
        :pengantar="'Dokumentasi kegiatan '.$program->judul_tampil.' bersama masyarakat Desa Sukajaya.'"
        :konteks="$program->judul_tampil" />

    <x-container class="py-5 sm:py-6">
        <div class="flex justify-center">
            <a href="{{ route('home').'#program' }}"
               class="inline-flex h-11 items-center justify-center rounded-full border border-brand bg-transparent px-6 text-sm font-medium text-brand transition hover:bg-brand hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                Kembali ke beranda
            </a>
        </div>
    </x-container>
@endsection
