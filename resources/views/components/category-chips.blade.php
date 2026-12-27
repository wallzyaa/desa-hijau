@props(['aktif' => null, 'q' => null, 'tampilkanSemua' => true])

<nav aria-label="Filter kategori" class="flex flex-wrap gap-2">
    @if ($tampilkanSemua)
        <a href="{{ route('plants.index', array_filter(['q' => $q ?: null])) }}"
           @class([
               'inline-flex items-center rounded-full px-4 py-2 text-sm font-semibold transition',
               'bg-green-800 text-white' => blank($aktif),
               'bg-green-50 text-green-900 hover:bg-green-100' => filled($aktif),
           ])
           @if (blank($aktif)) aria-current="page" @endif>
            Semua
        </a>
    @endif

    @foreach (\App\Models\Plant::KATEGORI as $kategori)
        <a href="{{ route('plants.index', array_filter(['kategori' => $kategori, 'q' => $q ?: null])) }}"
           @class([
               'inline-flex items-center rounded-full px-4 py-2 text-sm font-semibold transition',
               'bg-green-800 text-white' => $aktif === $kategori,
               'bg-green-50 text-green-900 hover:bg-green-100' => $aktif !== $kategori,
           ])
           @if ($aktif === $kategori) aria-current="page" @endif>
            {{ $kategori }}
        </a>
    @endforeach
</nav>
