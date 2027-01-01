@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @php($heroUtama = $heroUtama ?? \App\Models\HeroSetting::utama())

    @if ($slides->isEmpty())
        <section class="bg-gradient-to-b from-green-900 to-green-800">
            <x-container class="flex min-h-[360px] flex-col justify-end py-8 text-white sm:min-h-[420px] lg:h-[72vh] lg:min-h-[560px] lg:py-24">
                <h1 class="max-w-md text-3xl font-normal leading-tight sm:text-5xl lg:max-w-[38rem] lg:text-6xl">{{ $heroUtama->judul_tampil }}</h1>
                <p class="mt-3 max-w-md text-sm font-light text-green-50 sm:text-base lg:max-w-[36rem] lg:text-lg">{{ $heroUtama->deskripsi_tampil }}</p>
                <x-button :href="$heroUtama->tombol_link_tampil" variant="white" class="mt-5 w-full sm:w-auto sm:self-start lg:mt-6">{{ $heroUtama->tombol_teks_tampil }}</x-button>
            </x-container>
        </section>
    @else
        <section class="relative bg-green-900" aria-label="Sorotan tanaman">
            <div id="hero-track" class="hero-track flex snap-x snap-mandatory overflow-x-auto scroll-smooth">
                @foreach ($slides as $i => $slide)
                    @php($teksSlide = $slide->tampilUntuk($heroUtama))
                    <div class="relative h-[420px] w-full shrink-0 snap-center sm:h-[480px] lg:h-[72vh] lg:min-h-[560px]">
                        <img src="{{ $slide->gambar_src }}"
                             alt="{{ $slide->teks_alternatif ?? '' }}"
                             class="absolute inset-0 h-full w-full object-cover"
                             @if ($i === 0) loading="eager" fetchpriority="high" @else loading="lazy" @endif>
                        <div class="absolute inset-0 bg-gradient-to-t from-green-950/85 via-green-950/50 to-green-950/25 lg:bg-gradient-to-r lg:from-green-950/90 lg:via-green-950/55 lg:to-green-950/15"></div>

                        <div class="pointer-events-none relative z-10 h-full">
                            <x-container class="flex h-full flex-col justify-end pb-14 text-white sm:pb-16 lg:pb-24">
                                <div data-slide-content="{{ $i }}"
                                     @class([
                                         'hero-slide-content transition-all duration-500 ease-out',
                                         'translate-y-0 opacity-100' => $i === 0,
                                         'translate-y-2 opacity-0' => $i !== 0,
                                     ])>
                                    @if ($i === 0)
                                        <h1 class="max-w-md text-3xl font-normal leading-tight sm:text-5xl lg:max-w-[38rem] lg:text-6xl">{{ $teksSlide['judul'] }}</h1>
                                    @else
                                        <h2 class="max-w-md text-3xl font-normal leading-tight sm:text-5xl lg:max-w-[38rem] lg:text-6xl">{{ $teksSlide['judul'] }}</h2>
                                    @endif
                                    <p class="mt-3 max-w-md text-sm font-light text-green-50 sm:text-base lg:max-w-[36rem] lg:text-lg">{{ $teksSlide['deskripsi'] }}</p>
                                    <x-button :href="$teksSlide['tombol_link']" variant="white" class="pointer-events-auto mt-5 w-full sm:w-auto sm:self-start lg:mt-6">{{ $teksSlide['tombol_teks'] }}</x-button>
                                </div>
                            </x-container>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($slides->count() > 1)
                <div id="hero-dots" class="absolute inset-x-0 bottom-5 z-20 flex justify-center gap-1.5">
                    @foreach ($slides as $i => $slide)
                        <button type="button" data-slide="{{ $i }}" aria-label="Slide {{ $i + 1 }}"
                                @class([
                                    'hero-dot h-1.5 rounded-full transition-all',
                                    'w-5 bg-white' => $i === 0,
                                    'w-1.5 bg-white/50' => $i !== 0,
                                ])></button>
                    @endforeach
                </div>
            @endif
        </section>
    @endif

    @if (($kwtLokasis ?? collect())->isNotEmpty())
        <section id="kwt" class="overflow-x-clip py-10 sm:py-12" aria-label="Lahan KWT">
            <x-container>
                <div class="space-y-6 md:space-y-10">
                    @foreach ($kwtLokasis as $i => $lokasi)
                        <x-kwt-card :lokasi="$lokasi" :index="$i" />
                    @endforeach
                </div>
            </x-container>
        </section>
    @endif

    @php($program = config('desa_hijau.program', []))

    @if (! empty($program['kegiatan']))
        @php($programFoto = \App\Models\ProgramFoto::untukProgram())

        <section id="program" class="border-y border-[#0B1C14] bg-brand-dark py-16 md:py-24" aria-label="{{ $program['judul'] ?? 'Program Kerja Desa Hijau' }}">
            <x-container>
                <div class="mx-auto max-w-2xl text-center">
                    <h2 class="text-2xl font-normal text-white sm:text-3xl lg:text-4xl">{{ $program['judul'] ?? 'Program Kerja Desa Hijau' }}</h2>

                    @if (filled($program['pengantar'] ?? null))
                        <p class="mt-2 text-sm font-light leading-relaxed text-white/80 sm:text-base">{{ $program['pengantar'] }}</p>
                    @endif
                </div>

                <div class="mt-8 grid grid-cols-1 gap-4 md:mt-10 md:grid-cols-3 md:gap-5">
                    @foreach ($program['kegiatan'] as $kegiatan)
                        @php($barisProgram = $programFoto->get($kegiatan['kunci'] ?? ''))
                        <x-program-card
                            :ikon="$kegiatan['ikon'] ?? null"
                            :judul="$barisProgram?->judul_tampil ?? ($kegiatan['judul'] ?? '')"
                            :deskripsi="$barisProgram?->deskripsi_tampil ?? ($kegiatan['deskripsi'] ?? null)"
                            :foto="$barisProgram?->foto_src"
                            :href="filled($kegiatan['kunci'] ?? null) ? route('program.show', $kegiatan['kunci']) : null" />
                    @endforeach
                </div>
            </x-container>
        </section>
    @endif

    <x-container class="pb-4 pt-10 sm:pb-6 sm:pt-12">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-2xl font-normal text-green-900 sm:text-3xl lg:text-4xl">Tanaman unggulan</h2>
        </div>

        @if ($unggulan->isEmpty())
            <p class="mt-5 rounded-2xl border border-dashed border-green-200 bg-green-50/50 p-6 text-center text-sm text-gray-600">
                Belum ada tanaman untuk ditampilkan.
            </p>
        @else
            <div class="mx-auto mt-6 grid max-w-5xl grid-cols-1 gap-4 md:grid-cols-3 md:gap-5">
                @foreach ($unggulan as $plant)
                    <x-plant-card :plant="$plant" />
                @endforeach
            </div>
        @endif

        <div class="mt-5 flex justify-center">
            <x-button :href="route('plants.index')" variant="outline">Lihat semua tanaman</x-button>
        </div>
    </x-container>

    @if ($slides->count() > 1)
        <script>
            (() => {
                const track = document.getElementById('hero-track');
                const dots = Array.from(document.querySelectorAll('.hero-dot'));
                const contents = Array.from(document.querySelectorAll('.hero-slide-content'));
                if (!track || dots.length < 2) return;

                const JEDA_SETELAH_DITEKAN = 3000;

                let index = 0;
                let timer = null;
                let jeda = null;

                const tandai = (i) => {
                    index = i;
                    dots.forEach((d, n) => {
                        d.classList.toggle('w-5', n === i);
                        d.classList.toggle('bg-white', n === i);
                        d.classList.toggle('w-1.5', n !== i);
                        d.classList.toggle('bg-white/50', n !== i);
                    });
                    contents.forEach((c, n) => {
                        c.classList.toggle('opacity-100', n === i);
                        c.classList.toggle('translate-y-0', n === i);
                        c.classList.toggle('opacity-0', n !== i);
                        c.classList.toggle('translate-y-2', n !== i);
                    });
                };

                const ke = (i) => {
                    track.scrollTo({ left: i * track.clientWidth, behavior: 'smooth' });
                    tandai(i);
                };

                const mulai = () => {
                    if (timer) return;
                    timer = setInterval(() => ke((index + 1) % dots.length), 5000);
                };

                const stop = () => {
                    if (timer) {
                        clearInterval(timer);
                        timer = null;
                    }
                };

                // Autoplay terus jalan saat kursor di atas carousel; berhenti hanya saat ditekan/digeser,
                // lalu lanjut lagi 3 detik setelah dilepas.
                const tahan = () => {
                    stop();
                    if (jeda) {
                        clearTimeout(jeda);
                        jeda = null;
                    }
                };

                const lepas = () => {
                    if (timer) return;
                    if (jeda) clearTimeout(jeda);
                    jeda = setTimeout(() => {
                        jeda = null;
                        mulai();
                    }, JEDA_SETELAH_DITEKAN);
                };

                track.addEventListener('scroll', () => {
                    const i = Math.round(track.scrollLeft / track.clientWidth);
                    if (i !== index) tandai(i);
                }, { passive: true });

                ['touchstart', 'pointerdown'].forEach((ev) => {
                    track.addEventListener(ev, tahan, { passive: true });
                });

                ['touchend', 'touchcancel', 'pointerup', 'pointercancel'].forEach((ev) => {
                    document.addEventListener(ev, lepas, { passive: true });
                });

                dots.forEach((dot) => {
                    dot.addEventListener('click', () => {
                        tahan();
                        ke(Number(dot.dataset.slide));
                        lepas();
                    });
                });

                mulai();
            })();
        </script>
    @endif
@endsection
