@props([])

<header class="sticky top-0 z-20 px-3 pt-3">
    <div class="mx-auto flex max-w-5xl items-center justify-between gap-3 rounded-2xl bg-white px-3 py-2 shadow-md">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-green-900 text-white">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5" aria-hidden="true">
                    <path d="M5 19c0-9 6-14 15-14 0 9-5 15-14 14M5 19l8-8" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </span>
            <span class="leading-tight">
                <span class="block text-sm font-bold text-green-900">Desa Hijau</span>
                <span class="block text-[11px] font-semibold uppercase tracking-widest text-green-700">Sukajaya</span>
            </span>
        </a>

        <nav class="flex items-center gap-2" aria-label="Navigasi utama">
            <a href="{{ route('plants.index') }}" aria-label="Cari tanaman"
               class="flex h-9 w-9 items-center justify-center rounded-full bg-green-100 text-green-900">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-3.5-3.5" stroke-linecap="round" />
                </svg>
            </a>
            <a href="{{ route('plants.index') }}"
               class="rounded-full bg-green-900 px-4 py-2 text-sm font-semibold text-white">Katalog</a>
        </nav>
    </div>
</header>