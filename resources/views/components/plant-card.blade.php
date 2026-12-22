@props(['plant'])

<article class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm transition hover:shadow-md">
    <a href="{{ route('plants.show', $plant) }}" class="block" aria-label="Lihat detail {{ $plant->nama_tanaman }}">
        <div class="aspect-[4/3] overflow-hidden bg-green-50">
            <img src="{{ $plant->foto_src }}"
                 alt="Foto {{ $plant->nama_tanaman }}"
                 loading="lazy"
                 class="h-full w-full object-cover"
                 onerror="this.onerror=null;this.src='{{ asset('images/placeholder-tanaman.svg') }}';">
        </div>
    </a>

    <div class="p-4">
        <div class="flex flex-wrap items-center gap-2">
            <span class="rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-medium text-green-800">{{ $plant->kategori }}</span>
            <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $plant->status_badge_class }}">{{ $plant->status }}</span>
        </div>

        <h3 class="mt-3 text-base font-semibold leading-snug text-gray-900">
            <a href="{{ route('plants.show', $plant) }}" class="hover:text-green-800">{{ $plant->nama_tanaman }}</a>
        </h3>

        @if ($plant->nama_ilmiah)
            <p class="mt-0.5 text-sm italic text-gray-500">{{ $plant->nama_ilmiah }}</p>
        @endif
    </div>
</article>
