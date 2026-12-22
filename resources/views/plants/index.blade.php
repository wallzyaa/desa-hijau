@extends('layouts.app')

@section('title', 'Katalog Tanaman — Desa Hijau Sukajaya')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-8 sm:py-10">
        <header>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Katalog Tanaman</h1>
            <p class="mt-1 text-sm text-gray-600">{{ $total }} tanaman terdaftar di Desa Hijau Sukajaya.</p>
        </header>

        @if ($plants->isEmpty())
            <div class="mt-8 rounded-2xl border border-dashed border-green-200 bg-green-50/50 p-10 text-center text-sm text-gray-600">
                Belum ada data tanaman.
            </div>
        @else
            <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                @foreach ($plants as $plant)
                    <x-plant-card :plant="$plant" />
                @endforeach
            </div>

            <div class="mt-8">
                {{ $plants->links() }}
            </div>
        @endif
    </div>
@endsection
