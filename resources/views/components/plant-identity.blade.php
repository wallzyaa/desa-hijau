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
    <details {{ $attributes->merge(['class' => 'mt-4 rounded-2xl border border-green-200 bg-green-50/70 p-4 sm:p-5']) }}>
        <summary class="cursor-pointer text-base font-semibold text-green-900">Identitas dan klasifikasi lengkap</summary>

        <div class="mt-3 space-y-3">
            @if ($jalur !== [])
                <p class="text-sm leading-relaxed text-gray-700">{{ implode(' › ', $jalur) }}</p>
            @endif

            @if ($baris !== [])
                <dl class="grid grid-cols-[auto_1fr] gap-x-3 gap-y-1 text-sm leading-snug">
                    @foreach ($baris as $label => $nilai)
                        <dt class="text-gray-500">{{ $label }}</dt>
                        <dd class="text-gray-800 @if ($label === 'Sinonim') italic @endif">{{ $nilai }}</dd>
                    @endforeach
                </dl>
            @endif
        </div>
    </details>
@endif
