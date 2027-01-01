@php
    $namaApp = config('app.name');
    $judulHalaman = trim($__env->yieldContent('title', 'Beranda'));
    $judulLengkap = $judulHalaman.' | '.$namaApp;
    $deskripsiHalaman = trim($__env->yieldContent('meta_description')) ?: 'Katalog digital tanaman Desa Hijau Sukajaya: sayuran, buah, bunga, dan tanaman obat.';
    $ogType = trim($__env->yieldContent('og_type')) ?: 'website';
    $ogImage = trim($__env->yieldContent('og_image'));
    if ($ogImage === '') {
        if (is_file(public_path('images/og-default.png'))) {
            $ogImage = asset('images/og-default.png');
        } else {
            $ogImage = (string) (\App\Models\HeroSlide::query()->aktif()->urut()->first()?->gambar_src ?? '');
        }
    }
@endphp
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judulLengkap }}</title>
    <meta name="description" content="{{ $deskripsiHalaman }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">

    <meta property="og:title" content="{{ $judulLengkap }}">
    <meta property="og:description" content="{{ $deskripsiHalaman }}">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if ($ogImage !== '')
        <meta property="og:image" content="{{ $ogImage }}">
    @endif

    <meta name="twitter:card" content="{{ $ogImage !== '' ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $judulLengkap }}">
    <meta name="twitter:description" content="{{ $deskripsiHalaman }}">
    @if ($ogImage !== '')
        <meta name="twitter:image" content="{{ $ogImage }}">
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col bg-surface text-ink antialiased">
    <x-navbar />

    <main class="flex-1 {{ request()->routeIs('home', 'plants.show', 'program.show', 'kwt.show') ? '' : 'pt-20' }}">
        @yield('content')
    </main>

    <x-footer />
    <x-lightbox />
</body>
</html>
