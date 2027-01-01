@props(['plant', 'embedded' => false])

@php
    $jalur = $plant->jalurKlasifikasi();
    $baris = array_filter([
        'Nama lokal' => $plant->nama_lokal,
        'Nama lain' => $plant->nama_lain,
        'Sinonim' => $plant->sinonim,
    ], fn ($nilai) => filled($nilai));
@endphp

@if ($jalur !== [] || $baris !== [])
    <details {{ $attributes->merge([
        'class' => $embedded
            ? 'py-4 sm:py-5'
            : 'mt-4 rounded-2xl border border-line bg-white p-4 sm:p-5',
    ]) }}>
        <summary class="cursor-pointer rounded text-base font-normal text-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">Identitas dan klasifikasi lengkap</summary>

        <div class="mt-3 space-y-3">
            @if ($jalur !== [])
                <p class="text-sm leading-relaxed text-muted">{{ implode(' › ', $jalur) }}</p>
            @endif

            @if ($baris !== [])
                <dl class="grid grid-cols-[auto_1fr] gap-x-3 gap-y-1 text-sm leading-snug">
                    @foreach ($baris as $label => $nilai)
                        <dt class="text-muted">{{ $label }}</dt>
                        <dd class="text-ink @if ($label === 'Sinonim') italic @endif">{{ $nilai }}</dd>
                    @endforeach
                </dl>
            @endif
        </div>
    </details>
@endif
