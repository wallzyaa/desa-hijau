@props(['judul', 'isi' => null, 'jenis' => null, 'rich' => false])

@php
    $ikon = match ($jenis) {
        'deskripsi' => '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5" stroke-linecap="round"/>',
        'manfaat' => '<path d="M12 20s-7-4.35-7-10a4 4 0 0 1 7-2.65A4 4 0 0 1 19 10c0 5.65-7 10-7 10Z" stroke-linejoin="round"/>',
        'cara_tanam' => '<path d="M12 21v-8" stroke-linecap="round"/><path d="M12 13c0-4 3-7 8-8-1 5-4 8-8 8Z" stroke-linejoin="round"/><path d="M12 15c0-3-2-6-6-7 0 4 2 7 6 7Z" stroke-linejoin="round"/>',
        'perawatan' => '<path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11Z" stroke-linejoin="round"/>',
        'ciri_ciri' => '<path d="M4 7h16M4 12h16M4 17h10" stroke-linecap="round"/>',
        'syarat_tumbuh' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" stroke-linecap="round"/>',
        'masa_panen' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 10h18" stroke-linecap="round"/>',
        'hama' => '<circle cx="12" cy="13" r="5"/><path d="M12 8V5M9 6l1.5 2M15 6l-1.5 2M7 13H4M20 13h-3M7.5 17 5 19M16.5 17 19 19M7.5 9 5 7M16.5 9 19 7" stroke-linecap="round"/>',
        'tips' => '<path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.5 10.9c.6.5.9 1.1.9 1.8V16h5.2v-.3c0-.7.3-1.3.9-1.8A6 6 0 0 0 12 3Z" stroke-linejoin="round"/>',
        default => '<circle cx="12" cy="12" r="9"/>',
    };
    $ikonHangat = in_array($jenis, ['syarat_tumbuh', 'masa_panen', 'hama', 'tips'], true);
    $kelasIkon = $ikonHangat
        ? 'bg-[#B45309]/10 text-[#B45309]'
        : 'bg-[#14532D]/10 text-[#14532D]';
@endphp

@if (filled($isi) || ! $slot->isEmpty())
    <section {{ $attributes->merge(['class' => 'rounded-2xl border border-[#DCE5DC] border-b-[3px] border-b-[#C25934] bg-white p-4 sm:p-5']) }}>
        <div class="flex items-center gap-2">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $kelasIkon }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">{!! $ikon !!}</svg>
            </span>
            <h2 class="text-base font-normal text-[#14532D]">{{ $judul }}</h2>
        </div>

        @if (! $slot->isEmpty())
            <div class="mt-2.5 text-[17px] font-light leading-relaxed text-[#163020]">{{ $slot }}</div>
        @elseif ($rich)
            <div class="mt-2.5 text-[17px] font-light leading-relaxed text-[#163020]">
                <x-rich-text :teks="$isi" />
            </div>
        @else
            <p class="mt-2.5 text-[17px] font-light leading-relaxed text-[#163020]">{!! nl2br(e($isi)) !!}</p>
        @endif
    </section>
@endif
