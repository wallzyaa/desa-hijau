@props(['plant'])

@php
    $jalur = $plant->jalurKlasifikasi();
    $baris = array_filter([
        'Nama lokal' => $plant->nama_lokal,
        'Nama lain' => $plant->nama_lain,
        'Sinonim' => $plant->sinonim,
    ], fn ($nilai) => filled($nilai));
@endphp

@if ($jalur !== [] || $baris !== [])
    <details {{ $attributes->merge(['class' => 'mt-4 rounded-2xl border border-[#DCE5DC] bg-white p-4 sm:p-5']) }}>
        <summary class="cursor-pointer rounded text-base font-semibold text-[#14532D] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#B45309]">Identitas dan klasifikasi lengkap</summary>

        <div class="mt-3 space-y-3">
            @if ($jalur !== [])
                <p class="text-sm leading-relaxed text-[#526358]">{{ implode(' › ', $jalur) }}</p>
            @endif

            @if ($baris !== [])
                <dl class="grid grid-cols-[auto_1fr] gap-x-3 gap-y-1 text-sm leading-snug">
                    @foreach ($baris as $label => $nilai)
                        <dt class="text-[#526358]">{{ $label }}</dt>
                        <dd class="text-[#163020] @if ($label === 'Sinonim') italic @endif">{{ $nilai }}</dd>
                    @endforeach
                </dl>
            @endif
        </div>
    </details>
@endif
