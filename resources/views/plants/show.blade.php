@extends('layouts.app')

@section('title', $plant->nama_tanaman.' — Desa Hijau Sukajaya')
@section('meta_description', \Illuminate\Support\Str::limit((string) $plant->deskripsi, 150))

@section('content')
    <div class="mx-auto max-w-4xl px-4 py-6 sm:py-10">
        <a href="{{ route('plants.index') }}" class="text-sm font-medium text-green-800 hover:underline">&larr; Kembali ke katalog</a>

        <div class="mt-4 grid gap-6 sm:grid-cols-2 sm:gap-8">
            <div class="aspect-square overflow-hidden rounded-2xl bg-green-50">
                <img src="{{ $plant->foto_src }}"
                     alt="Foto {{ $plant->nama_tanaman }}"
                     class="h-full w-full object-cover"
                     onerror="this.onerror=null;this.src='{{ asset('images/placeholder-tanaman.svg') }}';">
            </div>

            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-medium text-green-800">{{ $plant->kategori }}</span>
                    <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $plant->status_badge_class }}">{{ $plant->status }}</span>
                </div>

                <h1 class="mt-3 text-3xl font-bold tracking-tight text-gray-900">{{ $plant->nama_tanaman }}</h1>

                @if ($plant->nama_ilmiah)
                    <p class="mt-1 text-base italic text-gray-500">{{ $plant->nama_ilmiah }}</p>
                @endif

                @if ($plant->link_bibit)
                    <a href="{{ $plant->link_bibit }}" target="_blank" rel="noopener noreferrer"
                       class="mt-5 inline-flex items-center gap-2 rounded-full bg-green-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-green-900">
                        Cek / beli bibit
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4" aria-hidden="true">
                            <path d="M7 17 17 7M9 7h8v8" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                @endif
            </div>
        </div>

        <div class="mt-8 grid gap-4 sm:grid-cols-2">
            @php
                $bagian = [
                    'Deskripsi' => $plant->deskripsi,
                    'Ciri-ciri' => $plant->ciri_ciri,
                    'Bagian yang dimanfaatkan' => $plant->bagian_dimanfaatkan,
                    'Manfaat' => $plant->manfaat,
                    'Cara tanam' => $plant->cara_tanam,
                    'Perawatan' => $plant->perawatan,
                    'Estimasi panen' => $plant->estimasi_panen,
                ];
            @endphp

            @foreach ($bagian as $judul => $isi)
                <section class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-green-800">{{ $judul }}</h2>
                    <p class="mt-2 text-sm leading-relaxed text-gray-700">
                        {!! $isi ? nl2br(e($isi)) : '&mdash;' !!}
                    </p>
                </section>
            @endforeach
        </div>
    </div>
@endsection
