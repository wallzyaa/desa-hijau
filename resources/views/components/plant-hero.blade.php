@props(['plant'])

@php
    $famili = trim((string) $plant->famili);
    $genus = $plant->genus;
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

{{-- Pita atas halaman detail: teks kiri sejajar x-container, foto kanan menempel tepi layar (mulai lg). --}}
<section class="relative bg-green-50" aria-label="Ringkasan tanaman">
    <div class="lg:grid lg:min-h-[460px] lg:grid-cols-[45fr_55fr]">
        {{-- Foto: di HP paling atas (lebar penuh), di desktop kolom kanan sampai tepi layar. --}}
        <div class="relative aspect-[4/3] w-full overflow-hidden bg-green-50 lg:order-2 lg:aspect-auto lg:min-h-[460px]">
            @if ($tanpaFoto)
                <img src="{{ $plant->foto_src }}"
                     alt="Foto {{ $plant->nama_tanaman }} belum tersedia"
                     loading="eager"
                     fetchpriority="high"
                     class="absolute inset-0 h-full w-full object-contain p-6 sm:p-10">
            @else
                <img src="{{ $plant->foto_src }}"
                     alt="Foto {{ $plant->nama_tanaman }}"
                     loading="eager"
                     fetchpriority="high"
                     class="absolute inset-0 h-full w-full object-cover"
                     onerror="this.onerror=null;this.src='{{ asset('images/placeholder-tanaman.svg') }}';">
            @endif
        </div>

        {{-- Teks: padding kiri dihitung agar tepi teks sejajar x-container (max-w-7xl, px-8) di semua lebar. --}}
        <div class="lg:order-1 lg:flex lg:min-h-[460px] lg:flex-col lg:justify-center lg:pb-12 lg:pl-[max(2rem,calc(111.111%-38rem))] lg:pr-8 lg:pt-24">
            <div class="px-4 pb-6 pt-4 sm:px-6 lg:max-w-[34rem] lg:px-0 lg:pb-0 lg:pt-0">
                <div class="mb-3">
                    <x-back-link />
                </div>

                @if ($famili !== '')
                    <p class="text-sm italic text-green-800">{{ $famili }}@if ($genus) › {{ $genus }}@endif</p>
                @endif

                <div class="mt-2 flex flex-wrap items-center gap-2">
                    <x-badge :class="$plant->kategori_badge_class">{{ $plant->kategori }}</x-badge>
                    <x-badge :class="$plant->status_badge_class">
                        <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $plant->status_dot_class }}" aria-hidden="true"></span>{{ $plant->status }}
                    </x-badge>
                </div>

                <h1 class="mt-2 text-2xl font-bold leading-tight text-gray-900 sm:text-3xl lg:text-5xl">{{ $plant->nama_tanaman }}</h1>

                @if ($plant->nama_ilmiah)
                    <p class="mt-1 text-base italic text-gray-600 sm:text-lg lg:text-xl">{{ $plant->nama_ilmiah }}</p>
                @endif

                @if ($ringkas !== '')
                    <p class="mt-3 text-sm leading-relaxed text-gray-700 sm:text-base">{{ $ringkas }}</p>
                @endif

                @if ($famili !== '')
                    <x-classification :plant="$plant" class="mt-4" />
                @endif

                @if ($plant->link_bibit)
                    <div class="mt-5">
                        <x-button :href="$plant->link_bibit" target="_blank" rel="noopener noreferrer">
                            Beli bibit
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="ml-1.5 h-4 w-4" aria-hidden="true">
                                <path d="M7 17 17 7M9 7h8v8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </x-button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
