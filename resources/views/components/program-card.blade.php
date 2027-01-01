@props(['ikon' => null, 'judul', 'deskripsi' => null, 'foto' => null, 'href' => null])

@php
    $path = match ($ikon) {
        'tunas' => '<path d="M12 21v-8" stroke-linecap="round"/><path d="M12 13c0-4 3-7 8-8-1 5-4 8-8 8Z" stroke-linejoin="round"/><path d="M12 15c0-3-2-6-6-7 0 4 2 7 6 7Z" stroke-linejoin="round"/>',
        'tetesan' => '<path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11Z" stroke-linejoin="round"/>',
        'daur_ulang' => '<path d="M4 12a8 8 0 0 1 13.7-5.6" stroke-linecap="round"/><path d="M18 3v4h-4" stroke-linecap="round" stroke-linejoin="round"/><path d="M20 12a8 8 0 0 1-13.7 5.6" stroke-linecap="round"/><path d="M6 21v-4h4" stroke-linecap="round" stroke-linejoin="round"/>',
        default => '<circle cx="12" cy="12" r="9"/>',
    };
    $cardTag = filled($href) ? 'a' : 'article';
    $hoverKelas = filled($href) ? ' group transition hover:-translate-y-0.5 hover:border-[#C25934] hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white' : '';
@endphp

@if (filled($foto))
    <{{ $cardTag }} @if (filled($href)) href="{{ $href }}" @endif {{ $attributes->merge(['class' => 'flex h-full flex-col overflow-hidden rounded-2xl border border-[#DCE5DC] border-b-[3px] border-b-[#C25934] bg-white'.$hoverKelas]) }}>
        <div class="aspect-[4/3] w-full overflow-hidden bg-green-100">
            <img src="{{ $foto }}" alt="Foto {{ $judul }}" loading="lazy" class="h-full w-full object-cover">
        </div>

        <div class="flex flex-1 flex-col p-4 sm:p-5">
            <h3 class="text-base font-normal leading-snug text-[#14532D]{{ filled($href) ? ' group-hover:underline' : '' }}">{{ $judul }}</h3>

            @if (filled($deskripsi))
                <p class="mt-1.5 text-sm font-light leading-relaxed text-[#526358]">{{ $deskripsi }}</p>
            @endif

            @if (filled($href))
                <span class="mt-auto inline-flex items-center gap-1 pt-4 text-sm font-semibold text-[#14532D] group-hover:text-[#C25934]">
                    Baca selengkapnya
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4 shrink-0" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
            @endif
        </div>
    </{{ $cardTag }}>
@else
    <{{ $cardTag }} @if (filled($href)) href="{{ $href }}" @endif {{ $attributes->merge(['class' => 'flex h-full gap-3 rounded-2xl border border-[#DCE5DC] border-b-[3px] border-b-[#C25934] bg-white p-4 sm:p-5 md:flex-col'.$hoverKelas]) }}>
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-800">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5" aria-hidden="true">{!! $path !!}</svg>
        </span>

        <div class="flex min-w-0 flex-1 flex-col">
            <h3 class="text-base font-normal leading-snug text-[#14532D]{{ filled($href) ? ' group-hover:underline' : '' }}">{{ $judul }}</h3>

            @if (filled($deskripsi))
                <p class="mt-1.5 text-sm font-light leading-relaxed text-[#526358]">{{ $deskripsi }}</p>
            @endif

            @if (filled($href))
                <span class="mt-auto inline-flex items-center gap-1 pt-4 text-sm font-semibold text-[#14532D] group-hover:text-[#C25934]">
                    Baca selengkapnya
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4 shrink-0" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
            @endif
        </div>
    </{{ $cardTag }}>
@endif
