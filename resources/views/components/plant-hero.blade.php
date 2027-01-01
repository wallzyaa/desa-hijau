@props(['plant'])

@php
    $famili = trim((string) $plant->famili);
    $tanpaFoto = str_ends_with($plant->foto_src, 'placeholder-tanaman.svg');

    // Ringkasan deskripsi: maksimal ~180 karakter, dipotong di akhir kalimat atau batas kata.
    $deskripsi = trim((string) preg_replace('/\s+/u', ' ', (string) $plant->deskripsi));
    $ringkas = $deskripsi;

    if (mb_strlen($deskripsi) > 180) {
        $potong = mb_substr($deskripsi, 0, 180);
        $akhirKalimat = 0;

        foreach (['. ', '! ', '? '] as $tanda) {
            $posisi = mb_strrpos($potong, $tanda);

            if ($posisi !== false) {
                $akhirKalimat = max($akhirKalimat, $posisi + 1);
            }
        }

        if ($akhirKalimat >= 60) {
            $ringkas = mb_substr($deskripsi, 0, $akhirKalimat);
        } else {
            $spasi = mb_strrpos($potong, ' ');
            $ringkas = rtrim(mb_substr($potong, 0, $spasi !== false ? $spasi : 180), ' ,;:.-').'…';
        }
    }
@endphp

{{-- Pita atas halaman detail: split 50:50 selebar layar di desktop; foto penuh di kanan menempel tepi. --}}
<section class="w-full border-b border-[#0B1C14] bg-[#112A1E] lg:grid lg:min-h-[420px] lg:grid-cols-2" aria-label="Ringkasan tanaman">
    {{-- Foto: di HP selebar layar (260px) di atas teks; di desktop memenuhi penuh setengah kanan. --}}
    <div class="relative h-[260px] w-full overflow-hidden {{ $tanpaFoto ? 'bg-green-50' : 'bg-[#0B1C14]' }} lg:order-2 lg:h-full lg:min-h-[420px]">
        @if ($tanpaFoto)
            <img src="{{ $plant->foto_src }}"
                 alt="Foto {{ $plant->nama_tanaman }} belum tersedia"
                 loading="eager"
                 fetchpriority="high"
                 class="h-full w-full object-contain">
        @else
            <img src="{{ $plant->foto_src }}"
                 alt="Foto {{ $plant->nama_tanaman }}"
                 loading="eager"
                 fetchpriority="high"
                 class="h-full w-full object-cover"
                 onerror="this.onerror=null;this.src='{{ asset('images/placeholder-tanaman.svg') }}';">
        @endif
    </div>

    {{-- Teks: di tengah secara vertikal, rata kiri, tepi kiri sejajar container navbar. --}}
    <div class="flex items-center px-4 py-6 sm:px-6 lg:order-1 lg:ml-auto lg:w-full lg:max-w-[40rem] lg:pb-12 lg:pl-8 lg:pr-10 lg:pt-24">
        <div class="w-full lg:max-w-[34rem]">
            <h1 class="text-2xl font-light leading-tight text-white sm:text-3xl lg:text-5xl">{{ $plant->nama_tanaman }}</h1>

            @if ($plant->nama_ilmiah)
                <p class="mt-1 text-base font-light italic text-white/80 sm:text-lg lg:text-xl">{{ $plant->nama_ilmiah }}</p>
            @endif

            @if ($ringkas !== '')
                <p class="mt-3 text-sm font-light leading-relaxed text-white/85 sm:text-base">{{ $ringkas }}</p>
            @endif

            @if ($famili !== '')
                <x-classification :plant="$plant" :gelap="true" class="mt-4" />
            @endif

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <x-badge :class="$plant->kategori_badge_class">{{ $plant->kategori }}</x-badge>
                <x-badge :class="$plant->status_badge_class">
                    <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $plant->status_dot_class }}" aria-hidden="true"></span>{{ $plant->status }}
                </x-badge>
            </div>
        </div>
    </div>
</section>
