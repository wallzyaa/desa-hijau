@props([])

{{-- Kontainer bersama untuk semua bagian halaman publik. Ubah lebar maksimal konten di sini. --}}
<div {{ $attributes->merge(['class' => 'mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8']) }}>
    {{ $slot }}
</div>
