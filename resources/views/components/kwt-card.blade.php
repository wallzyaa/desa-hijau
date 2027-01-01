@props(['lokasi', 'index' => 0])

@php
    $terbalik = $index % 2 === 1;
    $tanpaFoto = str_ends_with($lokasi->foto_src, 'placeholder-tanaman.svg');
    $mapsHref = $lokasi->maps_href;
    $detailHref = route('kwt.show', $lokasi);
@endphp

<article {{ $attributes->merge(['class' => 'relative flex flex-col overflow-visible md:grid md:grid-cols-12 md:items-center']) }}>
    <div @class([
        'aspect-[16/10] w-full overflow-hidden rounded-2xl border border-line bg-surface shadow-md shadow-black/10 md:col-span-7',
        'md:order-2' => $terbalik,
        'md:order-1' => ! $terbalik,
    ])>
        <img src="{{ $lokasi->foto_src }}"
             alt="Foto {{ $lokasi->nama }}"
             loading="lazy"
             class="h-full w-full {{ $tanpaFoto ? 'object-contain p-6' : 'object-cover' }}"
             onerror="this.onerror=null;this.src='{{ asset('images/placeholder-tanaman.svg') }}';">
    </div>

    <div @class([
        'group relative z-10 -mt-8 mx-3 flex flex-col justify-center rounded-2xl border border-line border-b-[3px] border-b-accent bg-white p-5 shadow-lg shadow-black/10 transition-colors duration-200 hover:bg-accent-soft/40 sm:p-6 md:col-span-5 md:mx-0 md:mt-0 md:p-8',
        'md:order-1 md:-mr-10' => $terbalik,
        'md:order-2 md:-ml-10' => ! $terbalik,
    ])>
        @if (filled($lokasi->lokasi_label))
            <p class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-accent">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-3.5 w-3.5 shrink-0" aria-hidden="true">
                    <path d="M12 21s-7-5.2-7-11a7 7 0 1 1 14 0c0 5.8-7 11-7 11Z" stroke-linejoin="round" />
                    <circle cx="12" cy="10" r="2.5" />
                </svg>
                {{ $lokasi->lokasi_label }}
            </p>
        @endif

        <h3 class="mt-1.5 text-xl font-normal leading-snug text-brand sm:text-2xl">
            <a href="{{ $detailHref }}"
               class="transition-colors group-hover:text-accent after:absolute after:inset-0 after:rounded-2xl focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                {{ $lokasi->nama }}
            </a>
        </h3>

        @if (filled($lokasi->deskripsi))
            <p class="mt-2.5 text-sm font-light leading-relaxed text-muted sm:text-base">{{ $lokasi->deskripsi }}</p>
        @endif

        <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2">
            <span class="inline-flex items-center gap-1 text-sm font-semibold text-brand transition-colors group-hover:text-accent">
                Baca selengkapnya
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4 shrink-0" aria-hidden="true">
                    <path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </span>

            @if ($mapsHref)
                <a href="{{ $mapsHref }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="relative z-20 inline-flex items-center gap-1.5 border-b-2 border-brand pb-0.5 text-sm font-semibold text-brand transition hover:border-accent hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                    Lihat di Google Maps
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4 shrink-0" aria-hidden="true">
                        <path d="M7 17 17 7M9 7h8v8" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            @endif
        </div>
    </div>
</article>
