@props([])

<header class="sticky top-0 z-20 border-b border-green-100 bg-white/90 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-green-800 text-white">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5" aria-hidden="true">
                    <path d="M12 21c0-6 3-11 9-13-1 7-4 11-9 13Z" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M12 21c0-4-2-8-7-10 0 6 3 9 7 10Z" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M12 21v-7" stroke-linecap="round" />
                </svg>
            </span>
            <span class="leading-tight">
                <span class="block text-sm font-bold tracking-tight text-gray-900">Desa Hijau</span>
                <span class="block text-[11px] font-medium uppercase tracking-widest text-green-700">Sukajaya</span>
            </span>
        </a>

        <nav class="flex items-center gap-1 text-sm font-medium sm:gap-2" aria-label="Navigasi utama">
            <a href="{{ route('home') }}"
               class="rounded-full px-3 py-2 {{ request()->routeIs('home') ? 'bg-green-50 text-green-900' : 'text-gray-600 hover:bg-green-50 hover:text-green-900' }}">
                Beranda
            </a>
            <a href="{{ route('plants.index') }}"
               class="rounded-full px-3 py-2 {{ request()->routeIs('plants.*') ? 'bg-green-50 text-green-900' : 'text-gray-600 hover:bg-green-50 hover:text-green-900' }}">
                Tanaman
            </a>
        </nav>
    </div>
</header>
