@props(['plant'])

@php
    $baris = array_filter([
        'Famili' => $plant->famili,
        'Genus' => $plant->genus,
        'Spesies' => $plant->nama_ilmiah,
    ], fn ($nilai) => filled($nilai));
@endphp

@if (filled($plant->famili) && $baris !== [])
    <section {{ $attributes->merge(['class' => 'mt-4 rounded-2xl border border-green-200 bg-green-50/70 p-4 sm:p-5']) }} aria-label="Klasifikasi ilmiah">
        <h2 class="text-base font-semibold text-green-900">Klasifikasi ilmiah</h2>
        <dl class="mt-2.5 space-y-1 text-sm sm:text-base">
            @foreach ($baris as $label => $nilai)
                <div class="flex gap-3">
                    <dt class="w-16 shrink-0 text-gray-500 sm:w-20">{{ $label }}</dt>
                    <dd class="text-gray-800 @if ($label === 'Spesies') italic @endif">{{ $nilai }}</dd>
                </div>
            @endforeach
        </dl>
    </section>
@endif
