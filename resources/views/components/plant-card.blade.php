@props(['plant'])

<article class="group overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm transition hover:border-green-200 hover:shadow-md">
    <a href="{{ route('plants.show', $plant) }}" class="block" aria-label="Lihat detail {{ $plant->nama_tanaman }}">
        <div class="aspect-[4/3] overflow-hidden bg-green-50">
            <img src="{{ $plant->foto_src }}"
                 alt="Foto {{ $plant->nama_tanaman }}"
                 loading="lazy"
                 class="h-full w-full object-cover"
                 onerror="this.onerror=null;this.src='{{ asset('images/placeholder-tanaman.svg') }}';">
        </div>
    </a>

    <div class="p-3 transition-colors duration-200 group-hover:bg-green-50 sm:p-4">
        <h3 class="line-clamp-2 min-h-[2.5rem] text-sm font-semibold leading-snug text-gray-900 sm:text-base">
            <a href="{{ route('plants.show', $plant) }}" class="hover:text-green-800">{{ $plant->nama_tanaman }}</a>
        </h3>

        <p class="mt-0.5 truncate text-xs italic text-gray-500 sm:text-sm">{{ $plant->nama_ilmiah ?: ' ' }}</p>

        <div class="mt-2 flex flex-wrap items-center gap-1.5">
            <x-badge :class="$plant->kategori_badge_class">{{ $plant->kategori }}</x-badge>
            <x-badge :class="$plant->status_badge_class">
                <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $plant->status_dot_class }}" aria-hidden="true"></span>{{ $plant->status }}
            </x-badge>
        </div>
    </div>
</article>
