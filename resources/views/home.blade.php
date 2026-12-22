@extends('layouts.app')

@section('title', 'Beranda — Desa Hijau Sukajaya')

@section('content')
    <section class="bg-gradient-to-b from-green-50 to-white">
        <div class="mx-auto max-w-5xl px-4 py-14 text-center sm:py-20">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-green-700">Program KKN &middot; Desa Sukajaya</p>
            <h1 class="mt-3 text-3xl font-bold tracking-tight text-gray-900 sm:text-5xl">Desa Hijau Sukajaya</h1>
            <p class="mx-auto mt-4 max-w-xl text-base text-gray-600">
                Katalog digital tanaman warga: sayuran, bunga, dan TOGA. Pindai QR di dekat tanaman untuk langsung membuka informasinya.
            </p>
            <div class="mt-8 flex justify-center">
                <a href="{{ route('plants.index') }}"
                   class="rounded-full bg-green-800 px-6 py-3 text-sm font-semibold text-white transition hover:bg-green-900">
                    Lihat Katalog Tanaman
                </a>
            </div>
        </div>
    </section>
@endsection
