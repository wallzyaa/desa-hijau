@props(['lokasi', 'index' => 0])

@php
    $terbalik = $index % 2 === 1;
    $tanpaFoto = str_ends_with($lokasi->foto_src, 'placeholder-tanaman.svg');
    $mapsHref = $lokasi->maps_href;
@endphp

<article {{ $attributes->merge(['class' => 'flex flex-col overflow-hidden rounded-2xl border border-[#DCE5DC] bg-white shadow-sm md:grid md:grid-cols-12 md:items-center md:overflow-visible md:rounded-none md:border-0 md:bg-transparent md:shadow-none']) }}>
    <div @class([
        'aspect-[16/10] w-full overflow-hidden bg-[#F7F8F4] md:col-span-7 md:rounded-2xl md:border md:border-[#DCE5DC] md:shadow-md md:shadow-black/10',
        'md:order-2 md:col-start-6' => $terbalik,
        'md:order-1 md:col-start-1' => ! $terbalik,
    ])>
        <img src="{{ $lokasi->foto_src }}"
             alt="Foto {{ $lokasi->nama }}"
             loading="lazy"
             class="h-full w-full {{ $tanpaFoto ? 'object-contain p-6' : 'object-cover' }}"
             onerror="this.onerror=null;this.src='{{ asset('images/placeholder-tanaman.svg') }}';">
    </div>

    <div @class([
        'relative z-10 flex flex-col justify-center bg-white p-5 sm:p-6 md:col-span-6 md:rounded-2xl md:border md:border-[#DCE5DC] md:border-b-[3px] md:border-b-[#C25934] md:p-8 md:shadow-lg md:shadow-black/10',
        'md:order-1 md:col-start-1 md:row-start-1 md:-mr-12' => $terbalik,
        'md:order-2 md:col-start-7 md:row-start-1 md:-ml-12' => ! $terbalik,
    ])>
        @if (filled($lokasi->lokasi_label))
            <p class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-[#B45309]">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-3.5 w-3.5 shrink-0" aria-hidden="true">
                    <path d="M12 21s-7-5.2-7-11a7 7 0 1 1 14 0c0 5.8-7 11-7 11Z" stroke-linejoin="round" />
                    <circle cx="12" cy="10" r="2.5" />
                </svg>
                {{ $lokasi->lokasi_label }}
            </p>
        @endif

        <h3 class="mt-1.5 text-xl font-bold leading-snug text-[#14532D] sm:text-2xl">{{ $lokasi->nama }}</h3>

        @if (filled($lokasi->deskripsi))
            <p class="mt-2.5 text-sm leading-relaxed text-[#526358] sm:text-base">{{ $lokasi->deskripsi }}</p>
        @endif

        @if ($mapsHref)
            <div class="mt-4">
                <a href="{{ $mapsHref }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 border-b-2 border-[#14532D] pb-0.5 text-sm font-semibold text-[#14532D] transition hover:border-[#C25934] hover:text-[#C25934] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#14532D]">
                    Lihat di Google Maps
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4 shrink-0" aria-hidden="true">
                        <path d="M7 17 17 7M9 7h8v8" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            </div>
        @endif
    </div>
</article>
