@props(['plant'])

@php
    $terkait = $plant->relatedPlants();
    $mode = $terkait['mode'];
    $daftar = $terkait['plants'];
    $isCarousel = $daftar->count() > 1;
    $carouselId = $isCarousel ? 'related-plants-'.\Illuminate\Support\Str::random(8) : null;
@endphp

@if ($mode !== null && $daftar->isNotEmpty())
    <section class="mt-6 rounded-2xl border border-[#DCE5DC] border-b-[3px] border-b-[#C25934] bg-white p-4 sm:p-5" aria-label="{{ $mode === 'sekeluarga' ? 'Tanaman sekeluarga' : 'Tanaman lain' }}">
        <h2 class="text-xl font-normal text-green-900">{{ $mode === 'sekeluarga' ? 'Tanaman sekeluarga' : 'Tanaman lain' }}</h2>

        <div @if ($carouselId) id="{{ $carouselId }}" @endif
             @class([
                 'mt-4',
                 'grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4' => ! $isCarousel,
                 'hero-track flex items-stretch gap-3 overflow-x-auto scroll-smooth pb-2 snap-x snap-mandatory md:grid md:grid-cols-3 md:gap-3 md:overflow-visible md:pb-0 lg:grid-cols-4' => $isCarousel,
             ])>
            @foreach ($daftar as $lain)
                <div @class([
                    'w-[82%] shrink-0 snap-start md:w-auto md:shrink' => $isCarousel,
                ])>
                    <x-plant-card :plant="$lain" class="h-full" />
                </div>
            @endforeach
        </div>

        @if ($isCarousel)
            <div data-dots-for="{{ $carouselId }}" class="mt-3 flex justify-center gap-1.5 md:hidden" aria-label="Navigasi tanaman terkait">
                @foreach ($daftar as $i => $lain)
                    <button type="button"
                            data-slide="{{ $i }}"
                            aria-label="Tanaman {{ $i + 1 }}"
                            aria-current="{{ $i === 0 ? 'true' : 'false' }}"
                            @class([
                                'related-dot h-1.5 rounded-full transition-all',
                                'w-5 bg-[#14532D]' => $i === 0,
                                'w-1.5 bg-[#14532D]/30' => $i !== 0,
                            ])></button>
                @endforeach
            </div>

            <script>
                (() => {
                    const track = document.getElementById(@json($carouselId));
                    if (!track) return;
                    const dotsWrap = document.querySelector(`[data-dots-for="${@json($carouselId)}"]`);
                    if (!dotsWrap) return;
                    const dots = Array.from(dotsWrap.querySelectorAll('.related-dot'));
                    const slides = Array.from(track.children);
                    if (dots.length < 2 || slides.length < 2) return;

                    let aktif = 0;

                    const tandai = (i) => {
                        aktif = i;
                        dots.forEach((d, n) => {
                            d.classList.toggle('w-5', n === i);
                            d.classList.toggle('bg-[#14532D]', n === i);
                            d.classList.toggle('w-1.5', n !== i);
                            d.classList.toggle('bg-[#14532D]/30', n !== i);
                            d.setAttribute('aria-current', n === i ? 'true' : 'false');
                        });
                    };

                    const deteksiAktif = () => {
                        let terdekat = 0;
                        let jarakMin = Infinity;

                        slides.forEach((slide, idx) => {
                            const jarak = Math.abs(slide.offsetLeft - track.offsetLeft - track.scrollLeft);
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
    </section>
@endif
