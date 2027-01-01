@extends('layouts.app')

@section('title', $lokasi->nama)
@section('meta_description', \Illuminate\Support\Str::limit(trim((string) preg_replace('/\s+/u', ' ', (string) ($lokasi->penjelasan_tampil ?? $lokasi->nama))), 150))
@section('og_type', 'article')

@section('content')
    @php
        $tanpaFoto = str_ends_with($lokasi->foto_src, 'placeholder-tanaman.svg');
        $mapsHref = $lokasi->maps_href;
        $waHref = $lokasi->whatsapp_href;
        $galeriItems = $lokasi->galeri_items;
        $tanamanList = $lokasi->plants()->get();

        $infoSingkat = array_values(array_filter([
            ['label' => 'Tahun berdiri', 'nilai' => filled($lokasi->tahun_berdiri) ? trim((string) $lokasi->tahun_berdiri) : null],
            ['label' => 'Jumlah anggota', 'nilai' => filled($lokasi->jumlah_anggota) ? trim((string) $lokasi->jumlah_anggota) : null],
            ['label' => 'Ketua', 'nilai' => filled($lokasi->ketua) ? trim((string) $lokasi->ketua) : null],
            ['label' => 'Jadwal kegiatan', 'nilai' => filled($lokasi->jadwal_kegiatan) ? trim((string) $lokasi->jadwal_kegiatan) : null],
        ], fn (array $item): bool => $item['nilai'] !== null));

        $galeriId = count($galeriItems) > 1 ? 'kwt-galeri-'.\Illuminate\Support\Str::random(8) : null;
        $tanamanId = $tanamanList->count() > 1 ? 'kwt-tanaman-'.\Illuminate\Support\Str::random(8) : null;
    @endphp

    <section class="bg-white pb-8 pt-24 text-center sm:pb-10 sm:pt-24 lg:pb-12 lg:pt-24" aria-label="Ringkasan Lahan KWT">
        <x-container>
            <div class="mx-auto max-w-3xl text-center">
                <h1 class="text-3xl font-light leading-tight tracking-tight text-brand sm:text-5xl lg:text-[3.25rem]">
                    {{ $lokasi->nama }}
                </h1>

                @if (filled($lokasi->deskripsi))
                    <p class="mx-auto mt-3 max-w-2xl text-sm font-light leading-relaxed text-muted sm:text-base">
                        {{ $lokasi->deskripsi }}
                    </p>
                @endif
            </div>
        </x-container>
    </section>

    <div class="relative w-full overflow-hidden bg-brand-dark">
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
                <span class="text-sm font-medium text-muted">Foto belum tersedia</span>
            </div>
        @endif
    </div>

    <x-container class="pt-8 pb-6 lg:pt-12 lg:pb-10">
        {{-- Layout 2 kolom di desktop: kiri 2/3 (Tentang + info singkat), kanan 1/3 sticky (Kontak & Lokasi) --}}
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3 lg:items-start lg:gap-10">
            <div class="space-y-8 lg:col-span-2">
                <section aria-label="Tentang {{ $lokasi->nama }}">
                    <h2 class="text-left text-[28px] font-normal leading-tight text-brand">Tentang {{ $lokasi->nama }}</h2>

                    @if (filled($lokasi->penjelasan_tampil))
                        <div class="mt-5 text-left text-[16px] font-light leading-[1.7] text-ink md:text-[18px]">
                            <x-rich-text :teks="$lokasi->penjelasan_tampil" />
                        </div>
                    @else
                        <p class="mt-5 text-left text-[16px] font-light leading-[1.7] text-muted md:text-[18px]">Penjelasan lengkap untuk lahan ini belum ditambahkan.</p>
                    @endif
                </section>

                @if ($infoSingkat !== [])
                    <section aria-label="Info singkat KWT">
                        <div class="rounded-2xl border border-line bg-white p-5 shadow-sm sm:p-6">
                            <dl class="grid grid-cols-2 gap-x-5 gap-y-4 md:grid-cols-4">
                                @foreach ($infoSingkat as $item)
                                    <div>
                                        <dt class="text-xs font-medium uppercase tracking-wider text-muted">{{ $item['label'] }}</dt>
                                        <dd class="mt-1 text-base font-medium leading-snug text-ink">{{ $item['nilai'] }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                    </section>
                @endif
            </div>

            <aside class="overflow-hidden rounded-2xl border border-line bg-white text-left shadow-sm lg:sticky lg:top-24 lg:col-span-1" aria-label="Kontak dan Lokasi">
                <div class="bg-brand px-6 py-4">
                    <h2 class="text-left text-[20px] font-normal text-white">Kontak &amp; Lokasi</h2>
                </div>

                <div class="p-6">
                    @if (filled($lokasi->lokasi_label) || filled($lokasi->narahubung_nama))
                        <dl class="divide-y divide-line">
                            @if (filled($lokasi->lokasi_label))
                                <div class="flex items-center gap-3.5 pb-4 first:pt-0">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-accent-soft text-accent" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
                                            <path d="M12 21s-7-5.2-7-11a7 7 0 1 1 14 0c0 5.8-7 11-7 11Z" stroke-linejoin="round" />
                                            <circle cx="12" cy="10" r="2.5" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <dt class="text-xs font-normal text-muted">Lokasi</dt>
                                        <dd class="mt-0.5 text-base font-normal text-ink">{{ $lokasi->lokasi_label }}</dd>
                                    </div>
                                </div>
                            @endif

                            @if (filled($lokasi->narahubung_nama))
                                <div class="flex items-center gap-3.5 py-4 first:pt-0 last:pb-0">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-accent-soft text-accent" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5">
                                            <circle cx="12" cy="8" r="4" />
                                            <path d="M5 20a7 7 0 0 1 14 0" stroke-linecap="round" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <dt class="text-xs font-normal text-muted">Narahubung</dt>
                                        <dd class="mt-0.5 text-base font-normal text-ink">{{ $lokasi->narahubung_nama }}</dd>
                                    </div>
                                </div>
                            @endif
                        </dl>
                    @endif

                    @if ($waHref || $mapsHref)
                        <div class="mt-5 flex flex-col gap-3">
                            @if ($waHref)
                                <a href="{{ $waHref }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-full bg-accent px-5 text-sm font-medium text-white transition hover:bg-accent-dark focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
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
                                   class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-full border border-brand bg-white px-5 text-sm font-medium text-brand transition hover:bg-brand hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                                    Lihat di Google Maps
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4 shrink-0" aria-hidden="true">
                                        <path d="M7 17 17 7M9 7h8v8" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </a>
                            @endif
                        </div>
                    @elseif (blank($lokasi->narahubung_nama) && blank($lokasi->lokasi_label))
                        <p class="text-sm text-muted">Informasi kontak belum ditambahkan.</p>
                    @endif
                </div>
            </aside>
        </div>

        {{-- 3. Galeri Kegiatan --}}
        @if ($galeriItems !== [])
            <section class="mt-10" aria-label="Galeri Kegiatan">
                <div class="text-center">
                    <h2 class="text-center text-[24px] font-normal text-brand md:text-[28px]">Galeri Kegiatan</h2>
                </div>

                @php
                    $galeriCarousel = count($galeriItems) > 1;
                @endphp
                <div @if ($galeriId) id="{{ $galeriId }}" @endif
                     @class([
                         'mt-6',
                         'mx-auto grid max-w-xl grid-cols-1 gap-5' => ! $galeriCarousel,
                         'hero-track flex items-stretch gap-4 overflow-x-auto scroll-smooth pb-2 snap-x snap-mandatory md:grid md:grid-cols-3 md:gap-5 md:overflow-visible md:pb-0' => $galeriCarousel,
                     ])>
                    @foreach ($galeriItems as $i => $item)
                        @php
                            $url = is_array($item) ? ($item['url'] ?? '') : (string) $item;
                            $judulItem = is_array($item) && filled($item['judul'] ?? null) ? $item['judul'] : null;
                            $ketItem = is_array($item) && filled($item['keterangan'] ?? null) ? $item['keterangan'] : null;
                            $alt = $judulItem ?? $ketItem ?? "Dokumentasi {$lokasi->nama} ".($i + 1);
                        @endphp

                        <figure @class([
                            'flex flex-col overflow-hidden rounded-2xl border border-line bg-white shadow-sm',
                            'w-[88%] shrink-0 snap-center md:w-auto md:shrink' => $galeriCarousel,
                        ])>
                            <div class="aspect-[4/3] w-full overflow-hidden bg-green-50">
                                <button type="button"
                                        data-lightbox-src="{{ $url }}"
                                        data-lightbox-alt="{{ $alt }}"
                                        data-lightbox-caption="{{ trim(($judulItem ? $judulItem : '').($judulItem && $ketItem ? ' — ' : '').($ketItem ? $ketItem : '')) }}"
                                        aria-label="Perbesar {{ $alt }}"
                                        class="block h-full w-full cursor-zoom-in focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                                    <img src="{{ $url }}"
                                         alt="{{ $alt }}"
                                         loading="lazy"
                                         class="h-full w-full object-cover transition duration-300 hover:scale-[1.03]">
                                </button>
                            </div>

                            @if ($judulItem || $ketItem)
                                <figcaption class="flex-1 p-4 text-center">
                                    @if ($judulItem)
                                        <p class="text-base font-medium text-brand">{{ $judulItem }}</p>
                                    @endif
                                    @if ($ketItem)
                                        <p @class(['text-sm font-light leading-relaxed text-muted', 'mt-1' => $judulItem])>{{ $ketItem }}</p>
                                    @endif
                                </figcaption>
                            @endif
                        </figure>
                    @endforeach
                </div>

                @if ($galeriCarousel)
                    <div data-dots-for="{{ $galeriId }}" class="mt-3 flex justify-center gap-1.5 md:hidden" aria-label="Navigasi galeri kegiatan">
                        @foreach ($galeriItems as $i => $item)
                            <button type="button"
                                    data-slide="{{ $i }}"
                                    aria-label="Foto {{ $i + 1 }}"
                                    aria-current="{{ $i === 0 ? 'true' : 'false' }}"
                                    @class([
                                        'kwt-dot h-1.5 rounded-full transition-all',
                                        'w-5 bg-accent' => $i === 0,
                                        'w-1.5 bg-brand/30' => $i !== 0,
                                    ])></button>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        {{-- 4. Tanaman di Kebun Kami --}}
        @if ($tanamanList->isNotEmpty())
            <section class="mt-10" aria-label="Tanaman di Kebun Kami" data-kwt-tanaman>
                <div class="text-center">
                    <h2 class="text-center text-[24px] font-normal text-brand md:text-[28px]">Tanaman di Kebun Kami</h2>
                </div>

                @php
                    $tanamanCarousel = $tanamanList->count() > 1;
                    $adaLebih = $tanamanList->count() > 3;
                @endphp
                <div @if ($tanamanId) id="{{ $tanamanId }}" @endif
                     @class([
                         'mt-6',
                         'grid grid-cols-1 justify-items-center gap-4' => ! $tanamanCarousel,
                         'hero-track flex items-stretch gap-4 overflow-x-auto scroll-smooth pb-2 snap-x snap-mandatory md:grid md:grid-cols-3 md:gap-5 md:overflow-visible md:pb-0' => $tanamanCarousel,
                     ])>
                    @foreach ($tanamanList as $idx => $plant)
                        <div @if ($idx >= 3) data-kwt-extra @endif
                             @class([
                                 'w-full max-w-[320px]' => ! $tanamanCarousel,
                                 'w-[82%] shrink-0 snap-start md:w-auto md:shrink' => $tanamanCarousel,
                                 'md:hidden' => $idx >= 3,
                             ])>
                            <x-plant-card :plant="$plant" class="h-full" />
                        </div>
                    @endforeach
                </div>

                @if ($tanamanCarousel)
                    <div data-dots-for="{{ $tanamanId }}" class="mt-3 flex justify-center gap-1.5 md:hidden" aria-label="Navigasi tanaman KWT">
                        @foreach ($tanamanList as $i => $plant)
                            <button type="button"
                                    data-slide="{{ $i }}"
                                    aria-label="Tanaman {{ $i + 1 }}"
                                    aria-current="{{ $i === 0 ? 'true' : 'false' }}"
                                    @class([
                                        'kwt-dot h-1.5 rounded-full transition-all',
                                        'w-5 bg-accent' => $i === 0,
                                        'w-1.5 bg-brand/30' => $i !== 0,
                                    ])></button>
                        @endforeach
                    </div>
                @endif

                @if ($adaLebih)
                    <div class="mt-6 hidden justify-center md:flex">
                        <button type="button"
                                data-kwt-toggle-plants
                                class="inline-flex h-11 cursor-pointer items-center justify-center rounded-full border border-brand px-5 text-sm font-medium text-brand transition hover:bg-white">
                            Lihat semua
                        </button>
                    </div>
                @endif
            </section>
        @endif

        {{-- 5. Kembali ke beranda --}}
        <div class="mt-10 flex justify-center">
            <a href="{{ route('home').'#kwt' }}"
               class="inline-flex h-11 items-center justify-center rounded-full border border-brand bg-transparent px-6 text-sm font-medium text-brand transition hover:bg-brand hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                Kembali ke beranda
            </a>
        </div>
    </x-container>

    @if ($galeriId || $tanamanId || ($tanamanList->count() > 3))
        <script>
            (() => {
                document.querySelectorAll('[data-dots-for]').forEach((dotsWrap) => {
                    const trackId = dotsWrap.dataset.dotsFor;
                    const track = document.getElementById(trackId);
                    if (!track) return;
                    const dots = Array.from(dotsWrap.querySelectorAll('.kwt-dot'));
                    const slides = Array.from(track.children);
                    if (dots.length < 2 || slides.length < 2) return;

                    let aktif = 0;

                    const tandai = (i) => {
                        aktif = i;
                        dots.forEach((d, n) => {
                            d.classList.toggle('w-5', n === i);
                            d.classList.toggle('bg-accent', n === i);
                            d.classList.toggle('w-1.5', n !== i);
                            d.classList.toggle('bg-brand/30', n !== i);
                            d.setAttribute('aria-current', n === i ? 'true' : 'false');
                        });
                    };

                    track.addEventListener('scroll', () => {
                        const tengah = track.scrollLeft + track.clientWidth / 2;
                        let terdekat = 0;
                        let jarakMin = Infinity;

                        slides.forEach((slide, idx) => {
                            const pusat = slide.offsetLeft - track.offsetLeft + slide.offsetWidth / 2;
                            const jarak = Math.abs(pusat - tengah);
                            if (jarak < jarakMin) {
                                jarakMin = jarak;
                                terdekat = idx;
                            }
                        });

                        if (terdekat !== aktif) tandai(terdekat);
                    }, { passive: true });

                    dots.forEach((dot) => {
                        dot.addEventListener('click', () => {
                            const i = Number(dot.dataset.slide);
                            const target = slides[i];
                            if (!target) return;
                            track.scrollTo({ left: target.offsetLeft - track.offsetLeft, behavior: 'smooth' });
                            tandai(i);
                        });
                    });
                });

                const toggleBtn = document.querySelector('[data-kwt-toggle-plants]');
                if (toggleBtn) {
                    const extras = Array.from(document.querySelectorAll('[data-kwt-extra]'));
                    let terbuka = false;
                    toggleBtn.addEventListener('click', () => {
                        terbuka = !terbuka;
                        extras.forEach((el) => el.classList.toggle('md:hidden', !terbuka));
                        toggleBtn.textContent = terbuka ? 'Tampilkan lebih sedikit' : 'Lihat semua';
                    });
                }
            })();
        </script>
    @endif
@endsection
