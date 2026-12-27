@extends('layouts.app')

@section('title', 'Beranda — Desa Hijau Sukajaya')

@section('content')
    <section class="bg-green-900 bg-cover bg-center"
             style="background-image: linear-gradient(rgba(5,46,22,.35), rgba(5,46,22,.85)), url('{{ asset('images/hero.jpg') }}')">
        <div class="mx-auto flex min-h-[380px] max-w-5xl flex-col justify-end px-4 py-8 text-white">
            <h1 class="max-w-md text-3xl font-bold sm:text-5xl">Kenali tanaman di sekitar desa kita</h1>
            <p class="mt-3 max-w-md text-sm text-green-50">Kenali jenis dan status tanam tanaman di Sukajaya.</p>
            <a href="{{ route('plants.index') }}"
               class="mt-5 block rounded-full bg-white px-6 py-3 text-center text-sm font-semibold text-green-900 sm:self-start">
                Lihat katalog tanaman
            </a>
        </div>
    </section>

    <div class="mx-auto max-w-5xl px-4 py-6">
        <h2 class="text-xl font-bold text-green-900">Jelajahi kategori</h2>
        <div class="mt-3 flex flex-wrap gap-2">
            @foreach (\App\Models\Plant::KATEGORI as $kategori)
                <a href="{{ route('plants.index', ['kategori' => $kategori]) }}"
                   class="rounded-full bg-green-100 px-4 py-2 text-sm font-semibold text-green-900">{{ $kategori }}</a>
            @endforeach
        </div>

        <h2 class="mt-8 text-xl font-bold text-green-900">Tanaman unggulan</h2>
        <p class="text-sm text-gray-600">
            {{ $unggulan->isNotEmpty() && $unggulan->every(fn ($p) => $p->status === \App\Models\Plant::STATUS_SUDAH)
                ? 'Pilihan tanaman yang sudah ditanam warga.'
                : 'Pilihan tanaman di Desa Hijau.' }}
        </p>

        <div class="mt-4 grid grid-cols-2 gap-3">
            @foreach ($unggulan as $plant)
                <a href="{{ route('plants.show', $plant) }}"
                   class="relative block h-40 overflow-hidden rounded-2xl bg-green-900 {{ $loop->first ? 'col-span-2 sm:h-64' : '' }}">
                    <img src="{{ $plant->foto_src }}" alt="Foto {{ $plant->nama_tanaman }}" class="h-full w-full object-cover">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-green-950 to-transparent p-3 pt-10 text-white">
                        <p class="text-[10px] font-semibold uppercase">{{ $plant->kategori }}</p>
                        <p class="font-bold">{{ $plant->nama_tanaman }}</p>
                        <p class="text-xs italic">{{ $plant->nama_ilmiah }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
@endsection
