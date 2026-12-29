@props(['plant'])

@php
    $terkait = $plant->relatedPlants();
    $mode = $terkait['mode'];
    $daftar = $terkait['plants'];
    $kerabat = $daftar->take(2)->pluck('nama_tanaman');
@endphp

@if ($mode !== null && $daftar->isNotEmpty())
    <section class="mt-10" aria-label="{{ $mode === 'sekeluarga' ? 'Tanaman sekeluarga' : 'Tanaman lain' }}">
        @if ($mode === 'sekeluarga')
            <h2 class="text-xl font-bold text-green-900">Tanaman sekeluarga</h2>
            <p class="mt-1 text-sm text-green-800">
                Famili {{ $plant->famili }} — kerabat {{ $kerabat->implode(' & ') }}
            </p>
            <p class="mt-0.5 text-xs text-gray-500">Famili = kelompok tanaman yang berkerabat dekat</p>
        @else
            <h2 class="text-xl font-bold text-green-900">Tanaman lain</h2>
        @endif

        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($daftar as $lain)
                <x-plant-card :plant="$lain" />
            @endforeach
        </div>
    </section>
@endif
