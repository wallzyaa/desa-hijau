@props([
    'items' => [],
    'judul' => 'Foto Kegiatan',
    'pengantar' => null,
    'konteks' => 'Kegiatan',
])

@php
    $isCarousel = count($items) > 1;
    $galleryId = $isCarousel ? 'activity-gallery-'.\Illuminate\Support\Str::random(8) : null;
@endphp

@if (! empty($items))
    <section class="border-y border-[#0B1C14] bg-brand-dark py-14 sm:py-16 lg:py-20" aria-label="{{ $judul }}">
        <x-container>
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-2xl font-normal text-white sm:text-3xl">{{ $judul }}</h2>

                @if (filled($pengantar))
                    <p class="mt-2.5 text-sm font-light leading-relaxed text-white/80 sm:text-base">{{ $pengantar }}</p>
                @endif
            </div>

            <div @if ($galleryId) id="{{ $galleryId }}" @endif
                 @class([
                     'mt-10',
                     'mx-auto grid max-w-xl grid-cols-1 gap-8 lg:gap-10' => ! $isCarousel,
                     'hero-track flex items-stretch gap-4 overflow-x-auto scroll-smooth pb-4 snap-x snap-mandatory md:grid md:grid-cols-2 md:gap-8 md:overflow-visible md:pb-0 lg:gap-10' => $isCarousel,
                 ])>
                @foreach ($items as $i => $item)
                    @php
                        $url = is_array($item) ? ($item['url'] ?? '') : (string) $item;
                        $judulAda = is_array($item) && filled($item['judul'] ?? null);
                        $keteranganAda = is_array($item) && filled($item['keterangan'] ?? null);
                        $judulItem = $judulAda ? $item['judul'] : ($keteranganAda ? null : "Dokumentasi {$konteks} ".($i + 1));
                        $keteranganItem = $keteranganAda ? $item['keterangan'] : ($judulAda ? null : "Dokumentasi kegiatan {$konteks}.");
                    @endphp

                    <article @class([
                        'flex flex-col',
                        'h-full' => ! $isCarousel,
                        'w-full shrink-0 snap-center self-stretch md:h-full md:w-auto md:shrink' => $isCarousel,
                    ])>
                        <div class="aspect-[16/10] w-full shrink-0 overflow-hidden rounded-2xl bg-green-950/40">
                            <button type="button"
                                    data-lightbox-src="{{ $url }}"
                                    data-lightbox-alt="{{ $judulItem ?? $keteranganItem ?? "Dokumentasi {$konteks} ".($i + 1) }}"
                                    data-lightbox-caption="{{ trim(($judulItem ? $judulItem : '').($judulItem && $keteranganItem ? ' — ' : '').($keteranganItem ? $keteranganItem : '')) }}"
                                    aria-label="Perbesar {{ $judulItem ?? "Dokumentasi {$konteks} ".($i + 1) }}"
                                    class="block h-full w-full cursor-zoom-in focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                <img src="{{ $url }}"
                                     alt="{{ $judulItem ?? $keteranganItem ?? "Dokumentasi {$konteks} ".($i + 1) }}"
                                     loading="lazy"
                                     class="h-full w-full object-cover transition duration-300 hover:scale-[1.03]">
                            </button>
                        </div>

                        <div class="relative z-10 mx-auto -mt-10 flex w-[88%] flex-1 flex-col items-center justify-center rounded-2xl bg-white px-5 pb-6 pt-5 text-center shadow-lg shadow-black/20 sm:px-6 sm:pb-7 sm:pt-6">
                            @if (filled($judulItem))
                                <h3 class="text-base font-normal leading-snug text-brand sm:text-lg">{{ $judulItem }}</h3>
                                <span class="mx-auto mt-2.5 block h-[3px] w-16 rounded-full bg-brand" aria-hidden="true"></span>
                            @endif

                            @if (filled($keteranganItem))
                                <p @class(['text-sm font-light leading-relaxed text-muted', 'mt-3' => filled($judulItem)])>{{ $keteranganItem }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($isCarousel)
                <div data-dots-for="{{ $galleryId }}" class="mt-2 flex justify-center gap-1.5 md:hidden" aria-label="Navigasi slide {{ $judul }}">
                    @foreach ($items as $i => $item)
                        <button type="button"
                                data-slide="{{ $i }}"
                                aria-label="Foto {{ $i + 1 }}"
                                aria-current="{{ $i === 0 ? 'true' : 'false' }}"
                                @class([
                                    'activity-dot h-1.5 rounded-full transition-all',
                                    'w-5 bg-white' => $i === 0,
                                    'w-1.5 bg-white/50' => $i !== 0,
                                ])></button>
                    @endforeach
                </div>

                <script>
                    (() => {
                        const track = document.getElementById(@json($galleryId));
                        if (!track) return;
                        const dotsWrap = document.querySelector(`[data-dots-for="${@json($galleryId)}"]`);
                        if (!dotsWrap) return;
                        const dots = Array.from(dotsWrap.querySelectorAll('.activity-dot'));
                        const slides = Array.from(track.querySelectorAll('article'));
                        if (dots.length < 2 || slides.length < 2) return;

                        let aktif = 0;

                        const tandai = (i) => {
                            aktif = i;
                            dots.forEach((d, n) => {
                                d.classList.toggle('w-5', n === i);
                                d.classList.toggle('bg-white', n === i);
                                d.classList.toggle('w-1.5', n !== i);
                                d.classList.toggle('bg-white/50', n !== i);
                                d.setAttribute('aria-current', n === i ? 'true' : 'false');
                            });
                        };

                        const deteksiAktif = () => {
                            const tengah = track.scrollLeft + track.clientWidth / 2;
                            let terdekat = 0;
                            let jarakMin = Infinity;

                            slides.forEach((slide, idx) => {
                                const pusatSlide = slide.offsetLeft + slide.offsetWidth / 2;
                                const jarak = Math.abs(pusatSlide - tengah);
                                if (jarak < jarakMin) {
                                    jarakMin = jarak;
                                    terdekat = idx;
                                }
                            });

                            if (terdekat !== aktif) tandai(terdekat);
                        };

                        track.addEventListener('scroll', deteksiAktif, { passive: true });

                        dots.forEach((dot) => {
                            dot.addEventListener('click', () => {
                                const i = Number(dot.dataset.slide);
                                const target = slides[i];
                                if (!target) return;
                                track.scrollTo({ left: target.offsetLeft - track.offsetLeft, behavior: 'smooth' });
                                tandai(i);
                            });
                        });
                    })();
                </script>
            @endif
        </x-container>
    </section>
@endif
