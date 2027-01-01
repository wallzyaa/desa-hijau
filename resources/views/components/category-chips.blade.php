@props(['aktif' => null, 'q' => null, 'tampilkanSemua' => true])

<nav aria-label="Filter kategori" class="flex flex-wrap gap-2">
    @if ($tampilkanSemua)
        <a href="{{ route('plants.index', array_filter(['q' => $q ?: null])) }}"
           @class([
               'inline-flex items-center rounded-full border px-4 py-2 text-sm font-medium transition',
               'border-green-800 bg-green-800 text-white' => blank($aktif),
               'border-[#9DB5A5] bg-white text-[#14532D] hover:bg-green-50' => filled($aktif),
           ])
           @if (blank($aktif)) aria-current="page" @endif>
            Semua
        </a>
    @endif

    @foreach (\App\Models\Plant::KATEGORI as $kategori)
        <a href="{{ route('plants.index', array_filter(['kategori' => $kategori, 'q' => $q ?: null])) }}"
           @class([
               'inline-flex items-center rounded-full border px-4 py-2 text-sm font-medium transition',
               'border-green-800 bg-green-800 text-white' => $aktif === $kategori,
               'border-[#9DB5A5] bg-white text-[#14532D] hover:bg-green-50' => $aktif !== $kategori,
           ])
           @if ($aktif === $kategori) aria-current="page" @endif>
            {{ $kategori }}
        </a>
    @endforeach
</nav>
