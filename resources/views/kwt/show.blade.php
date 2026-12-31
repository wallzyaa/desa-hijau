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

    <section class="border-b border-[#0B1C14] bg-[#112A1E]" aria-label="Ringkasan Lahan KWT">
        <x-container class="lg:grid lg:grid-cols-2 lg:items-center lg:gap-10 lg:pb-10 lg:pt-24">
            <div class="relative -mx-4 aspect-[4/3] overflow-hidden bg-white ring-1 ring-white/15 shadow-lg shadow-black/25 sm:-mx-6 lg:order-2 lg:mx-0 lg:h-[380px] lg:aspect-auto lg:rounded-2xl">
                <img src="{{ $lokasi->foto_src }}"
                     alt="Foto {{ $lokasi->nama }}"
                     loading="eager"
                     class="absolute inset-0 h-full w-full {{ $tanpaFoto ? 'object-contain p-6' : 'object-cover' }}"
                     onerror="this.onerror=null;this.src='{{ asset('images/placeholder-tanaman.svg') }}';">
            </div>

            <div class="py-5 pb-6 lg:order-1 lg:py-0">
                <div class="lg:max-w-[34rem]">
                    <div class="mb-3">
                        <a href="{{ route('home') }}"
                           class="inline-flex items-center gap-1.5 rounded-full py-1 text-sm font-semibold text-white/90 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4" aria-hidden="true">
                                <path d="M19 12H5M11 6l-6 6 6 6" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Kembali ke beranda
                        </a>
                    </div>

                    @if (filled($lokasi->lokasi_label))
                        <p class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-[#A7F3D0]">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-3.5 w-3.5 shrink-0" aria-hidden="true">
                                <path d="M12 21s-7-5.2-7-11a7 7 0 1 1 14 0c0 5.8-7 11-7 11Z" stroke-linejoin="round" />
                                <circle cx="12" cy="10" r="2.5" />
                            </svg>
                            {{ $lokasi->lokasi_label }}
                        </p>
                    @endif

                    <h1 class="mt-2 text-2xl font-bold leading-tight text-white sm:text-3xl lg:text-5xl">{{ $lokasi->nama }}</h1>

                    @if (filled($lokasi->deskripsi))
                        <p class="mt-3 text-sm leading-relaxed text-white/85 sm:text-base">{{ $lokasi->deskripsi }}</p>
                    @endif

                    @if ($waHref || $mapsHref)
                        <div class="mt-5 flex flex-wrap gap-3">
                            @if ($waHref)
                                <a href="{{ $waHref }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex h-11 items-center justify-center gap-2 rounded-full bg-white px-5 text-sm font-semibold text-[#112A1E] transition hover:bg-[#A7F3D0] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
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
                                   class="inline-flex h-11 items-center justify-center gap-2 rounded-full border border-white/40 px-5 text-sm font-semibold text-white transition hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                    Lihat di Google Maps
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4 shrink-0" aria-hidden="true">
                                        <path d="M7 17 17 7M9 7h8v8" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </x-container>
    </section>

    <x-container class="py-8 sm:py-10">
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
            <section class="rounded-2xl border border-[#DCE5DC] border-b-[3px] border-b-[#C25934] bg-white p-5 sm:p-7 lg:col-span-2">
                <h2 class="text-lg font-bold text-[#14532D]">Tentang {{ $lokasi->nama }}</h2>

                @if (filled($lokasi->penjelasan_tampil))
                    <div class="mt-3 text-base leading-relaxed text-[#163020]">
                        <x-rich-text :teks="$lokasi->penjelasan_tampil" />
                    </div>
                @else
                    <p class="mt-3 text-sm text-[#526358]">Penjelasan lengkap untuk lahan ini belum ditambahkan.</p>
                @endif
            </section>

            <aside class="rounded-2xl border border-[#DCE5DC] border-b-[3px] border-b-[#C25934] bg-white p-5 sm:p-6">
                <h2 class="text-lg font-bold text-[#14532D]">Kontak &amp; Lokasi</h2>

                <dl class="mt-3 space-y-3 text-sm">
                    @if (filled($lokasi->lokasi_label))
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-[#526358]">Lokasi</dt>
                            <dd class="mt-0.5 font-medium text-[#163020]">{{ $lokasi->lokasi_label }}</dd>
                        </div>
                    @endif

                    @if (filled($lokasi->narahubung_nama))
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-[#526358]">Narahubung</dt>
                            <dd class="mt-0.5 font-medium text-[#163020]">{{ $lokasi->narahubung_nama }}</dd>
                        </div>
                    @endif
                </dl>

                @if ($waHref || $mapsHref)
                    <div class="mt-5 flex flex-col gap-2.5">
                        @if ($waHref)
                            <a href="{{ $waHref }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex h-11 items-center justify-center gap-2 rounded-full bg-[#14532D] px-4 text-sm font-semibold text-white transition hover:bg-[#112A1E] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#14532D]">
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
                               class="inline-flex h-11 items-center justify-center gap-2 rounded-full border border-[#DCE5DC] bg-white px-4 text-sm font-semibold text-[#14532D] transition hover:border-[#C25934] hover:text-[#C25934] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#14532D]">
                                Lihat di Google Maps
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4 shrink-0" aria-hidden="true">
                                    <path d="M7 17 17 7M9 7h8v8" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        @endif
                    </div>
                @elseif (blank($lokasi->narahubung_nama) && blank($lokasi->lokasi_label))
                    <p class="mt-3 text-sm text-[#526358]">Informasi kontak belum ditambahkan.</p>
                @endif
            </aside>
        </div>

        <div class="mt-8 flex justify-center">
            <x-button :href="route('plants.index')" variant="outline">Lihat katalog tanaman</x-button>
        </div>
    </x-container>
@endsection
