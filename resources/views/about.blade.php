@extends('layouts.app')

@section('title', 'Tentang')

@section('content')
    @php($adaKontak = collect(config('desa_hijau'))->filter()->isNotEmpty())

    <x-container class="py-8">
        <div class="mx-auto max-w-3xl">
            <h1 class="text-2xl font-normal tracking-tight text-green-900 sm:text-3xl">Tentang Desa Hijau Sukajaya</h1>

            <p class="mt-4 text-base font-light leading-relaxed text-gray-700">
                Desa Hijau Sukajaya adalah program KKN yang mengajak warga mengenal dan merawat tanaman di sekitar Desa Sukajaya:
                sayuran, buah, bunga, dan tanaman obat keluarga (TOGA).
            </p>
            <p class="mt-3 text-base font-light leading-relaxed text-gray-700">
                Katalog digital ini memudahkan pengunjung melihat informasi setiap tanaman cukup dengan memindai QR code yang
                tertempel di dekat tanaman. Teks halaman ini masih contoh dan bisa diganti sesuai kebutuhan program.
            </p>

            @if ($adaKontak)
                <h2 class="mt-8 text-xl font-normal text-green-900">Kontak</h2>
                <x-contact-list class="mt-2" />
            @endif
        </div>
    </x-container>
@endsection
