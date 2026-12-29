@props(['judul', 'isi', 'jenis' => null])

@php
    $ikon = match ($jenis) {
        'deskripsi' => '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5" stroke-linecap="round"/>',
        'manfaat' => '<path d="M12 20s-7-4.35-7-10a4 4 0 0 1 7-2.65A4 4 0 0 1 19 10c0 5.65-7 10-7 10Z" stroke-linejoin="round"/>',
        'cara_tanam' => '<path d="M12 21v-8" stroke-linecap="round"/><path d="M12 13c0-4 3-7 8-8-1 5-4 8-8 8Z" stroke-linejoin="round"/><path d="M12 15c0-3-2-6-6-7 0 4 2 7 6 7Z" stroke-linejoin="round"/>',
        'perawatan' => '<path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11Z" stroke-linejoin="round"/>',
        'ciri_ciri' => '<path d="M4 7h16M4 12h16M4 17h10" stroke-linecap="round"/>',
        default => '<circle cx="12" cy="12" r="9"/>',
    };
@endphp

@if (filled($isi))
    <section {{ $attributes->merge(['class' => 'rounded-2xl border border-green-200 bg-green-50/70 p-4 sm:p-5']) }}>
        <div class="flex items-center gap-2">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-800">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">{!! $ikon !!}</svg>
            </span>
            <h2 class="text-base font-semibold text-green-900">{{ $judul }}</h2>
        </div>
        <p class="mt-2.5 text-base leading-relaxed text-gray-800">{!! nl2br(e($isi)) !!}</p>
    </section>
@endif
