<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Desa Hijau Sukajaya')</title>
    <meta name="description" content="@yield('meta_description', 'Katalog digital tanaman Desa Hijau Sukajaya: sayuran, buah, bunga, dan tanaman obat.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col bg-white text-gray-900 antialiased">
    <x-navbar />

    <main class="flex-1 {{ request()->routeIs('home') ? '' : 'pt-20' }}">
        @yield('content')
    </main>

    <x-footer />
</body>
</html>
