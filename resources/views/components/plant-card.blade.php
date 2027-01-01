@props(['plant'])

<a href="{{ route('plants.show', $plant) }}"
   aria-label="Lihat detail {{ $plant->nama_tanaman }}"
   {{ $attributes->merge(['class' => 'group block cursor-pointer overflow-hidden rounded-2xl border border-line bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-[0_12px_28px_rgba(0,0,0,0.25)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand']) }}>
    <div class="aspect-[4/3] overflow-hidden bg-green-50">
        <img src="{{ $plant->foto_src }}"
             alt="Foto {{ $plant->nama_tanaman }}"
             loading="lazy"
             class="h-full w-full object-cover"
             onerror="this.onerror=null;this.src='{{ asset('images/placeholder-tanaman.svg') }}';">
    </div>

    <div class="p-3 sm:p-4">
        <h3 class="line-clamp-2 min-h-[2.5rem] text-[18px] font-medium leading-snug text-ink transition-colors group-hover:text-brand">
            {{ $plant->nama_tanaman }}
        </h3>

        <p class="mt-0.5 truncate text-xs italic text-muted sm:text-sm">{{ $plant->nama_ilmiah ?: ' ' }}</p>

        <div class="mt-2 flex flex-wrap items-center gap-1.5">
            <x-badge :class="$plant->kategori_badge_class">{{ $plant->kategori }}</x-badge>
            <x-badge :class="$plant->status_badge_class">
                <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $plant->status_dot_class }}" aria-hidden="true"></span>{{ $plant->status }}
            </x-badge>
        </div>
    </div>
</a>
