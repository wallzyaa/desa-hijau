@props([])

<header class="sticky top-0 z-20 border-b border-green-100 bg-white/95 backdrop-blur">
    <div class="mx-auto flex h-14 max-w-5xl items-center justify-between gap-3 px-4">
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

        <div class="flex items-center gap-1.5">
            <a href="{{ route('plants.index', ['fokus' => 1]) }}"
               aria-label="Cari tanaman"
               class="flex h-11 w-11 items-center justify-center rounded-full text-green-900 transition hover:bg-green-50">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-3.5-3.5" stroke-linecap="round" />
                </svg>
            </a>
            <a href="{{ route('plants.index') }}"
               class="inline-flex h-11 items-center rounded-full bg-green-800 px-5 text-sm font-semibold text-white transition hover:bg-green-900">
                Katalog
            </a>
        </div>
    </div>
</header>
