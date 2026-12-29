@extends('layouts.app')

@section('title', $plant->nama_tanaman)
@section('meta_description', \Illuminate\Support\Str::limit((string) $plant->deskripsi, 150))
@section('og_type', 'article')
@section('og_image', filled($plant->foto_url) && ! str_ends_with($plant->foto_src, 'placeholder-tanaman.svg') ? $plant->foto_src : '')

@section('content')
    <x-container class="py-5 sm:py-8">
        <div class="mb-4">
            <x-back-link />
        </div>

        <div class="lg:grid lg:grid-cols-12 lg:items-center lg:gap-8">
            <div class="overflow-hidden rounded-2xl bg-green-50 lg:col-span-7">
                <img src="{{ $plant->foto_src }}"
                     alt="Foto {{ $plant->nama_tanaman }}"
                     class="aspect-[4/3] w-full object-cover"
                     onerror="this.onerror=null;this.src='{{ asset('images/placeholder-tanaman.svg') }}';">
            </div>

            <div class="lg:col-span-5">
                <div class="mt-4 flex flex-wrap items-center gap-2 lg:mt-0">
                    <x-badge :class="$plant->kategori_badge_class">{{ $plant->kategori }}</x-badge>
                    <x-badge :class="$plant->status_badge_class">
                        <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $plant->status_dot_class }}" aria-hidden="true"></span>{{ $plant->status }}
                    </x-badge>
                </div>

                <h1 class="mt-2 text-2xl font-bold leading-tight text-gray-900 sm:text-3xl">{{ $plant->nama_tanaman }}</h1>

                @if ($plant->nama_ilmiah)
                    <p class="mt-1 text-base italic text-gray-500">{{ $plant->nama_ilmiah }}</p>
                @endif

                @if ($plant->link_bibit)
                    <div class="mt-4">
                        <x-button :href="$plant->link_bibit" target="_blank" rel="noopener noreferrer">
                            Beli bibit
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="ml-1.5 h-4 w-4" aria-hidden="true">
                                <path d="M7 17 17 7M9 7h8v8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </x-button>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-3 lg:grid-cols-2">
            <x-info-block jenis="deskripsi" judul="Deskripsi" :isi="$plant->deskripsi" />
            <x-info-block jenis="manfaat" judul="Manfaat" :isi="$plant->manfaat" />
            <x-info-block jenis="cara_tanam" judul="Cara tanam" :isi="$plant->cara_tanam" />
            <x-info-block jenis="perawatan" judul="Perawatan" :isi="$plant->perawatan" />
            <x-info-block jenis="ciri_ciri" judul="Ciri-ciri" :isi="$plant->ciri_ciri" class="lg:col-span-2" />
        </div>

        @if (filled($plant->bagian_dimanfaatkan) || filled($plant->estimasi_panen))
            <div class="mt-3 grid grid-cols-1 gap-3 min-[380px]:grid-cols-2">
                <x-info-fact jenis="bagian" label="Bagian yang dimanfaatkan" :nilai="$plant->bagian_dimanfaatkan" />
                <x-info-fact jenis="panen" label="Estimasi panen" :nilai="$plant->estimasi_panen" />
            </div>
        @endif

        @if ($plant->kategori === 'Tanaman Obat')
            <p class="mt-4 rounded-xl bg-sky-50 px-4 py-3 text-xs leading-relaxed text-sky-900">
                Informasi ini bersifat umum dan bukan pengganti saran tenaga kesehatan.
            </p>
        @endif

        <x-classification :plant="$plant" />

        <x-related-plants :plant="$plant" />

        <div class="mt-8 flex justify-center">
            <x-button :href="route('plants.index')" variant="outline">Lihat semua tanaman</x-button>
        </div>
    </x-container>
@endsection
