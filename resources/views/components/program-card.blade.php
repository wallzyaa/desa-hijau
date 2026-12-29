@props(['ikon' => null, 'judul', 'deskripsi' => null, 'tautan' => null])

@php
    $path = match ($ikon) {
        'tunas' => '<path d="M12 21v-8" stroke-linecap="round"/><path d="M12 13c0-4 3-7 8-8-1 5-4 8-8 8Z" stroke-linejoin="round"/><path d="M12 15c0-3-2-6-6-7 0 4 2 7 6 7Z" stroke-linejoin="round"/>',
        'tetesan' => '<path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11Z" stroke-linejoin="round"/>',
        'daur_ulang' => '<path d="M4 12a8 8 0 0 1 13.7-5.6" stroke-linecap="round"/><path d="M18 3v4h-4" stroke-linecap="round" stroke-linejoin="round"/><path d="M20 12a8 8 0 0 1-13.7 5.6" stroke-linecap="round"/><path d="M6 21v-4h4" stroke-linecap="round" stroke-linejoin="round"/>',
        default => '<circle cx="12" cy="12" r="9"/>',
    };
@endphp

<article {{ $attributes->merge(['class' => 'flex h-full gap-3 rounded-2xl border border-green-200 bg-green-50/70 p-4 sm:p-5 md:flex-col']) }}>
    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-800">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5" aria-hidden="true">{!! $path !!}</svg>
    </span>

    <div class="flex min-w-0 flex-1 flex-col">
        <h3 class="text-base font-bold leading-snug text-green-900">{{ $judul }}</h3>

        @if (filled($deskripsi))
            <p class="mt-1.5 text-sm leading-relaxed text-gray-700">{{ $deskripsi }}</p>
        @endif

        @if ($tautan)
            <div class="mt-auto pt-3">
                <a href="{{ $tautan['url'] }}"
                   class="inline-flex items-center gap-1 rounded-full py-1.5 pr-1 text-sm font-semibold text-green-800 transition hover:text-green-950">
                    {{ $tautan['teks'] }}
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            </div>
        @endif
    </div>
</article>
