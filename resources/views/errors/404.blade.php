@extends('layouts.app')

@section('title', 'Halaman tidak ditemukan')

@section('content')
    <div class="mx-auto flex max-w-3xl flex-col items-center px-4 py-16 text-center sm:py-24">
        <p class="text-sm font-semibold uppercase tracking-widest text-green-700">404</p>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Halaman tidak ditemukan</h1>
        <p class="mt-3 max-w-md text-base text-gray-600">Halaman yang kamu cari tidak ada atau sudah dipindahkan.</p>
        <div class="mt-6 flex flex-wrap justify-center gap-3">
            <x-button :href="route('plants.index')">Lihat katalog tanaman</x-button>
            <x-button :href="route('home')" variant="outline">Ke beranda</x-button>
        </div>
    </div>
@endsection
