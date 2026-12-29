@props(['plant'])

@php
    $terkait = \App\Models\Plant::query()
        ->where('kategori', $plant->kategori)
        ->whereKeyNot($plant->getKey())
        ->orderByRaw('status = ? desc', [\App\Models\Plant::STATUS_SUDAH])
        ->orderByDesc('created_at')
        ->orderBy('nama_tanaman')
        ->take(4)
        ->get();
@endphp

@if ($terkait->isNotEmpty())
    <section class="mt-10" aria-label="Tanaman lain">
        <h2 class="text-xl font-bold text-green-900">Tanaman lain</h2>
        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($terkait as $lain)
                <x-plant-card :plant="$lain" />
            @endforeach
        </div>
    </section>
@endif
