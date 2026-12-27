@props([])

<footer class="mt-16 bg-green-950 text-sm text-green-50">
    <div class="mx-auto max-w-5xl space-y-5 px-4 py-8">
        <div>
            <p class="font-bold">Desa Hijau Sukajaya</p>
            <p class="text-xs text-green-200">Kec. Sukatani, Kab. Purwakarta</p>
            <p class="mt-3">Katalog tanaman Desa Sukajaya, hasil KKN.</p>
        </div>

        <div>
            <p class="font-bold">Hubungi Kami</p>
            {{-- Tambahkan email setelah dipastikan asli --}}
            <p class="mt-1">Gunung Sembung, Sukajaya, Sukatani, Purwakarta</p>
        </div>

        <div>
            <p class="font-bold">Tautan Navigasi</p>
            <div class="mt-1 flex flex-wrap gap-4">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('plants.index') }}">Katalog</a>
                @foreach (\App\Models\Plant::KATEGORI as $kategori)
                    <a href="{{ route('plants.index', ['kategori' => $kategori]) }}">{{ $kategori }}</a>
                @endforeach
            </div>
        </div>

        <p class="border-t border-green-800 pt-4 text-xs text-green-200">&copy; {{ date('Y') }} Desa Hijau Sukajaya. Hak cipta dilindungi.</p>
    </div>
</footer>