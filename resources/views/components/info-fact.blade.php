@props(['label', 'nilai', 'jenis' => null])

@php
    $ikon = match ($jenis) {
        'bagian' => '<path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8Z" stroke-linejoin="round"/><circle cx="7.5" cy="7.5" r="1.2"/>',
        'panen' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 10h18" stroke-linecap="round"/>',
        default => '<circle cx="12" cy="12" r="9"/>',
    };
@endphp

@if (filled($nilai))
    <div {{ $attributes->merge(['class' => 'rounded-2xl border border-[#DCE5DC] border-b-[3px] border-b-[#C25934] bg-white p-4']) }}>
        <div class="flex items-center gap-1.5 text-[#B45309]">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 shrink-0" aria-hidden="true">{!! $ikon !!}</svg>
            <p class="text-xs font-medium leading-tight text-[#526358]">{{ $label }}</p>
        </div>
        <p class="mt-2 text-base font-semibold leading-snug text-[#163020]">{!! nl2br(e($nilai)) !!}</p>
        @if (! $slot->isEmpty())
            {{ $slot }}
        @endif
    </div>
@endif
