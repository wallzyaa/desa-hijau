@props([])

<header class="fixed inset-x-0 top-3 z-30">
    <x-container>
        <div class="flex h-14 items-center justify-between gap-3 rounded-full border border-green-100 bg-white/95 px-4 shadow-lg shadow-green-900/5 backdrop-blur">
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

            <div class="flex items-center gap-1 sm:gap-2">
                <a href="{{ route('home') }}"
                   @class([
                       'inline-flex h-11 items-center rounded-full px-3 text-sm font-semibold transition',
                       'text-green-900 underline underline-offset-4' => request()->routeIs('home'),
                       'text-gray-600 hover:text-green-900' => ! request()->routeIs('home'),
                   ])
                   @if (request()->routeIs('home')) aria-current="page" @endif>
                    Beranda
                </a>
                <a href="{{ route('plants.index', ['fokus' => 1]) }}"
                   aria-label="Cari tanaman"
                   class="hidden h-11 w-11 items-center justify-center rounded-full text-green-900 transition hover:bg-green-50 sm:flex">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-3.5-3.5" stroke-linecap="round" />
                    </svg>
                </a>
                <a href="{{ route('plants.index') }}"
                   class="inline-flex h-11 items-center rounded-full bg-green-800 px-4 text-sm font-semibold text-white transition hover:bg-green-900 sm:px-5">
                    Katalog
                </a>
            </div>
        </div>
    </x-container>
</header>
