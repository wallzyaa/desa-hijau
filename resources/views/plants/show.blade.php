@extends('layouts.app')

@section('title', $plant->nama_tanaman)
@section('meta_description', \Illuminate\Support\Str::limit(trim((string) preg_replace('/\s+/u', ' ', (string) $plant->deskripsi)), 150))
@section('og_type', 'article')
@section('og_image', filled($plant->foto_url) && ! str_ends_with($plant->foto_src, 'placeholder-tanaman.svg') ? $plant->foto_src : '')

@section('content')
    <x-plant-hero :plant="$plant" />

    @php
        $teksHst = \Illuminate\Support\Str::upper((string) $plant->estimasi_panen.' '.(string) $plant->masa_panen);
        $adaHst = \Illuminate\Support\Str::contains($teksHst, 'HST');
        $perawatan = (string) $plant->perawatan;
        $adaDosisLahan = \Illuminate\Support\Str::contains(\Illuminate\Support\Str::lower($perawatan), ['per hektare', 'ton/ha']);
        $adalahObat = $plant->kategori === 'Tanaman Obat';
        $manfaatAda = filled($plant->manfaat);
    @endphp

    <x-container class="pt-8 pb-5 sm:pb-8">
        <div class="grid grid-cols-1 gap-3 lg:grid-cols-2">
            <x-info-block jenis="deskripsi" judul="Deskripsi">
                <x-rich-text :teks="$plant->deskripsi" />
                @if (filled($plant->catatan))
                    <p class="mt-2 text-sm italic text-gray-600">{{ $plant->catatan }}</p>
                @endif
            </x-info-block>

            @if ($manfaatAda)
                <x-info-block jenis="manfaat" judul="Manfaat">
                    <x-rich-text :teks="$plant->manfaat" />
                    @if ($adalahObat)
                        <p class="mt-3 border-t border-gray-200 pt-2.5 text-xs leading-relaxed text-gray-500">
                            Informasi ini bersifat umum dan bukan pengganti saran tenaga kesehatan.
                        </p>
                    @endif
                </x-info-block>
            @endif

            <x-info-block jenis="syarat_tumbuh" judul="Syarat tumbuh" :isi="$plant->syarat_tumbuh" :rich="true" />

            @if (filled($plant->masa_panen) || $adaHst)
                <x-info-block jenis="masa_panen" judul="Masa panen">
                    @if (filled($plant->masa_panen))
                        <x-rich-text :teks="$plant->masa_panen" />
                    @endif
                    @if ($adaHst)
                        <p class="mt-3 border-t border-gray-200 pt-2.5 text-xs leading-relaxed text-gray-500">
                            HST = hari setelah tanam (pindah tanam), bukan setelah semai. Semua waktu adalah perkiraan, tergantung varietas, lingkungan, dan teknik budidaya.
                        </p>
                    @endif
                </x-info-block>
            @endif

            <x-info-block jenis="cara_tanam" judul="Cara tanam" :isi="$plant->cara_tanam" :rich="true" />

            @if (filled($plant->perawatan) || $adaDosisLahan)
                <x-info-block jenis="perawatan" judul="Perawatan">
                    @if (filled($plant->perawatan))
                        <x-rich-text :teks="$plant->perawatan" />
                    @endif
                    @if ($adaDosisLahan)
                        <p class="mt-3 border-t border-gray-200 pt-2.5 text-xs leading-relaxed text-gray-500">
                            Dosis per hektare berlaku untuk lahan. Untuk pot, ikuti takaran pada label pupuk.
                        </p>
                    @endif
                </x-info-block>
            @endif

            <x-info-block jenis="ciri_ciri" judul="Ciri-ciri" :isi="$plant->ciri_ciri" :rich="true" class="lg:col-span-2" />

            <x-info-block jenis="hama" judul="Hama dan penyakit" class="lg:col-span-2">
                <x-hama-table :teks="$plant->hama_penyakit" :catatan="$plant->catatan_hama_penyakit" />
            </x-info-block>

            <x-info-block jenis="tips" judul="Tips budidaya" class="lg:col-span-2">
                <x-tips-list :teks="$plant->tips_budidaya" />
            </x-info-block>
        </div>

        @if (filled($plant->bagian_dimanfaatkan) || filled($plant->estimasi_panen))
            <div class="mt-3 grid grid-cols-1 gap-3 min-[380px]:grid-cols-2">
                <x-info-fact jenis="bagian" label="Bagian yang dimanfaatkan" :nilai="$plant->bagian_dimanfaatkan">
                    @if ($adalahObat && ! $manfaatAda)
                        <p class="mt-3 border-t border-gray-200 pt-2.5 text-xs leading-relaxed text-gray-500">
                            Informasi ini bersifat umum dan bukan pengganti saran tenaga kesehatan.
                        </p>
                    @endif
                </x-info-fact>
                <x-info-fact jenis="panen" label="Estimasi panen" :nilai="$plant->estimasi_panen" />
            </div>
        @endif

        <x-plant-identity :plant="$plant" />

        <x-plant-share :plant="$plant" />

        <x-related-plants :plant="$plant" />

        <div class="mt-8 flex justify-center">
            <x-button :href="route('home')" variant="outline">Kembali ke Beranda</x-button>
        </div>
    </x-container>
@endsection
