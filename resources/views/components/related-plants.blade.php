@props(['plant'])

@php
    $terkait = $plant->relatedPlants();
    $mode = $terkait['mode'];
    $daftar = $terkait['plants'];
@endphp

@if ($mode !== null && $daftar->isNotEmpty())
    <section class="mt-10" aria-label="{{ $mode === 'sekeluarga' ? 'Tanaman sekeluarga' : 'Tanaman lain' }}">
        <h2 class="text-xl font-bold text-green-900">{{ $mode === 'sekeluarga' ? 'Tanaman sekeluarga' : 'Tanaman lain' }}</h2>

        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($daftar as $lain)
                <x-plant-card :plant="$lain" />
            @endforeach
        </div>
    </section>
@endif
