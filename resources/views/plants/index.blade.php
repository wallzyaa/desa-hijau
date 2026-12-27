@extends('layouts.app')

@section('title', 'Katalog Tanaman — Desa Hijau Sukajaya')

@section('content')
    <div class="mx-auto max-w-5xl px-4 py-5 sm:py-8">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Katalog Tanaman</h1>

        <form method="GET" action="{{ route('plants.index') }}" role="search" class="mt-4">
            @if ($kategori)
                <input type="hidden" name="kategori" value="{{ $kategori }}">
            @endif
            <label for="cari" class="sr-only">Cari nama tanaman</label>
            <div class="flex gap-2">
                <input id="cari" type="search" name="q" value="{{ $q }}"
                       placeholder="Cari nama tanaman"
                       autocomplete="off"
                       @if (request()->boolean('fokus')) autofocus @endif
                       class="h-11 min-w-0 flex-1 rounded-full border border-green-200 bg-white px-4 text-base text-gray-900 placeholder:text-gray-400 focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100">
                <button type="submit" class="h-11 shrink-0 rounded-full bg-green-800 px-5 text-sm font-semibold text-white transition hover:bg-green-900">
                    Cari
                </button>
            </div>
        </form>

        <div class="mt-3">
            <x-category-chips :aktif="$kategori" :q="$q ?: null" />
        </div>

        <p class="mt-4 text-sm text-gray-600">{{ $total }} tanaman ditemukan</p>
        <p class="mt-1 text-xs text-gray-500">Tanaman Obat (TOGA) = tanaman obat keluarga yang ditanam di pekarangan</p>

        @if ($plants->isEmpty())
            <div class="mt-4 flex flex-col items-center gap-2 rounded-2xl border border-dashed border-green-200 bg-green-50/40 px-4 py-12 text-center">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="h-8 w-8 text-green-700" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-3.5-3.5" stroke-linecap="round" />
                </svg>
                <p class="text-base font-medium text-gray-700">Tanaman tidak ditemukan</p>
            </div>
        @else
            <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                @foreach ($plants as $plant)
                    <x-plant-card :plant="$plant" />
                @endforeach
            </div>

            @if ($adaLagi)
                <div class="mt-6 flex justify-center">
                    <x-button :href="route('plants.index', array_filter(['q' => $q ?: null, 'kategori' => $kategori, 'batas' => $batas + 12]))" variant="outline">
                        Muat lebih banyak
                    </x-button>
                </div>
            @endif
        @endif
    </div>
@endsection
