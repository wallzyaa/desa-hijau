@props([])

<header class="fixed inset-x-0 top-3 z-30">
    <x-container>
        <div class="flex h-14 items-center justify-between gap-2 rounded-full border border-green-100 bg-white/95 px-3 shadow-lg shadow-green-900/5 backdrop-blur sm:gap-3 sm:px-4">
            <a href="{{ route('home') }}" class="flex items-center gap-1.5 sm:gap-2">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-green-800 text-white sm:h-9 sm:w-9">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5" aria-hidden="true">
                        <path d="M12 21c0-6 3-11 9-13-1 7-4 11-9 13Z" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M12 21c0-4-2-8-7-10 0 6 3 9 7 10Z" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M12 21v-7" stroke-linecap="round" />
                    </svg>
                </span>
                <span class="leading-tight">
                    <span class="block text-[13px] font-bold tracking-tight text-gray-900 sm:text-sm">Desa Hijau</span>
                    <span class="block text-[10px] font-medium uppercase tracking-widest text-green-700 sm:text-[11px]">Sukajaya</span>
                </span>
            </a>

            <div class="flex items-center gap-0.5 sm:gap-2">
                <a href="{{ route('home') }}"
                   @class([
                       'inline-flex h-11 items-center rounded-full px-2 text-[13px] font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#14532d] sm:px-3 sm:text-sm',
                       'text-[#14532d] underline decoration-[#14532d]/60 decoration-[1.5px] underline-offset-4' => request()->routeIs('home'),
                       'text-[#14532d]/70 hover:text-[#14532d] hover:underline hover:decoration-[#14532d]/60 hover:decoration-[1.5px] hover:underline-offset-4' => ! request()->routeIs('home'),
                   ])
                   @if (request()->routeIs('home')) aria-current="page" @endif>
                    Beranda
                </a>
                <a href="{{ route('plants.index') }}"
                   @class([
                       'inline-flex h-11 items-center rounded-full px-2 text-[13px] font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#14532d] sm:px-3 sm:text-sm',
                       'text-[#14532d] underline decoration-[#14532d]/60 decoration-[1.5px] underline-offset-4' => request()->routeIs('plants.*'),
                       'text-[#14532d]/70 hover:text-[#14532d] hover:underline hover:decoration-[#14532d]/60 hover:decoration-[1.5px] hover:underline-offset-4' => ! request()->routeIs('plants.*'),
                   ])
                   @if (request()->routeIs('plants.*')) aria-current="page" @endif>
                    Katalog
                </a>
                @unless (request()->routeIs('plants.index'))
                    <a href="{{ route('plants.index', ['fokus' => 1]) }}"
                       aria-label="Cari tanaman"
                       class="hidden h-11 w-11 items-center justify-center rounded-full text-[#14532d] transition hover:bg-[#14532d]/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#14532d] sm:flex">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-3.5-3.5" stroke-linecap="round" />
                        </svg>
                    </a>
                @endunless
                <a href="{{ url('/admin') }}"
                   aria-label="Masuk admin"
                   title="Masuk admin"
                   class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-[#14532d] transition hover:bg-[#14532d]/5 focus-visible:bg-[#14532d]/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#14532d] sm:h-11 sm:w-11">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                        <polyline points="10 17 15 12 10 7" />
                        <line x1="15" x2="3" y1="12" y2="12" />
                    </svg>
                </a>
            </div>
        </div>
    </x-container>
</header>
