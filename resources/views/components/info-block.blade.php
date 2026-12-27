@props(['judul', 'isi'])

@if (filled($isi))
    <section {{ $attributes->merge(['class' => 'rounded-2xl border border-gray-100 bg-white p-4 shadow-sm']) }}>
        <h2 class="text-sm font-semibold uppercase tracking-wide text-green-800">{{ $judul }}</h2>
        <p class="mt-1.5 text-base leading-relaxed text-gray-700">{!! nl2br(e($isi)) !!}</p>
    </section>
@endif
