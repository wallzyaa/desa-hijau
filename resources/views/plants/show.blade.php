@extends('layouts.app')

@section('title', $plant->nama_tanaman)
@section('meta_description', \Illuminate\Support\Str::limit((string) $plant->deskripsi, 150))
@section('og_type', 'article')
@section('og_image', filled($plant->foto_url) && ! str_ends_with($plant->foto_src, 'placeholder-tanaman.svg') ? $plant->foto_src : '')

@section('content')
    <x-plant-hero :plant="$plant" />

    <x-container class="pt-8 pb-5 sm:pb-8">
        <div class="grid grid-cols-1 gap-3 lg:grid-cols-2">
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

        <x-related-plants :plant="$plant" />

        <div class="mt-8 flex justify-center">
            <x-button :href="route('plants.index')" variant="outline">Lihat semua tanaman</x-button>
        </div>
    </x-container>
@endsection
