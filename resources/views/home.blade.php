@extends('layouts.app')

@section('title', 'Beranda — Desa Hijau Sukajaya')

@section('content')
    @php($adaHero = is_file(public_path('images/hero.jpg')))

    <section @class([
        'bg-cover bg-center',
        'bg-green-900' => $adaHero,
        'bg-gradient-to-b from-green-900 to-green-800' => ! $adaHero,
    ])
    @if ($adaHero)
        style="background-image: linear-gradient(rgba(5,46,22,.35), rgba(5,46,22,.85)), url('{{ asset('images/hero.jpg') }}')"
    @endif>
        <div class="mx-auto flex min-h-[360px] max-w-5xl flex-col justify-end px-4 py-8 text-white sm:min-h-[420px]">
            <h1 class="max-w-md text-3xl font-bold leading-tight sm:text-5xl">Kenali tanaman di sekitar desa kita</h1>
            <p class="mt-3 max-w-md text-sm text-green-50 sm:text-base">Kenali jenis dan status tanam tanaman di Sukajaya.</p>
            <x-button :href="route('plants.index')" variant="white" class="mt-5 w-full sm:w-auto sm:self-start">Lihat katalog tanaman</x-button>
        </div>
    </section>

    <div class="mx-auto max-w-5xl px-4 py-6">
        <h2 class="text-xl font-bold text-green-900">Jelajahi kategori</h2>
        <x-category-chips :tampilkan-semua="false" class="mt-3" />

        <h2 class="mt-8 text-xl font-bold text-green-900">Tanaman unggulan</h2>

        @if ($unggulan->isEmpty())
            <p class="mt-2 rounded-2xl border border-dashed border-green-200 bg-green-50/50 p-6 text-center text-sm text-gray-600">
                Belum ada tanaman untuk ditampilkan.
            </p>
        @else
            <p class="mt-1 text-sm text-gray-600">
                {{ $unggulan->every(fn ($p) => $p->status === \App\Models\Plant::STATUS_SUDAH)
                    ? 'Pilihan tanaman yang sudah ditanam warga.'
                    : 'Pilihan tanaman di Desa Hijau.' }}
            </p>

            <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach ($unggulan as $plant)
                    <x-plant-card :plant="$plant" />
                @endforeach
            </div>
        @endif

        <div class="mt-6 flex justify-center">
            <x-button :href="route('plants.index')" variant="outline">Lihat semua tanaman</x-button>
        </div>
    </div>
@endsection
