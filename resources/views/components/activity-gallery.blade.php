@props([
    'items' => [],
    'judul' => 'Foto Kegiatan',
    'pengantar' => null,
    'konteks' => 'Kegiatan',
])

@if (! empty($items))
    <section class="border-y border-[#0B1C14] bg-[#112A1E] py-14 sm:py-16 lg:py-20" aria-label="{{ $judul }}">
        <x-container>
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-2xl font-bold text-white sm:text-3xl">{{ $judul }}</h2>

                @if (filled($pengantar))
                    <p class="mt-2.5 text-sm leading-relaxed text-white/80 sm:text-base">{{ $pengantar }}</p>
                @endif
            </div>

            <div @class([
                'mt-10 grid gap-8 lg:gap-10',
                'mx-auto max-w-xl grid-cols-1' => count($items) === 1,
                'grid-cols-1 md:grid-cols-2' => count($items) > 1,
            ])>
                @foreach ($items as $i => $item)
                    @php
                        $url = is_array($item) ? ($item['url'] ?? '') : (string) $item;
                        $judulAda = is_array($item) && filled($item['judul'] ?? null);
                        $keteranganAda = is_array($item) && filled($item['keterangan'] ?? null);
                        $judulItem = $judulAda ? $item['judul'] : ($keteranganAda ? null : "Dokumentasi {$konteks} ".($i + 1));
                        $keteranganItem = $keteranganAda ? $item['keterangan'] : ($judulAda ? null : "Dokumentasi kegiatan {$konteks}.");
                    @endphp

                    <article class="flex h-full flex-col">
                        <div class="aspect-[16/10] w-full overflow-hidden rounded-2xl bg-green-950/40">
                            <img src="{{ $url }}"
                                 alt="{{ $judulItem ?? $keteranganItem ?? "Dokumentasi {$konteks} ".($i + 1) }}"
                                 loading="lazy"
                                 class="h-full w-full object-cover">
                        </div>

                        <div class="relative z-10 mx-auto -mt-10 flex w-[88%] flex-1 flex-col items-center justify-center rounded-2xl bg-white px-5 pb-6 pt-5 text-center shadow-lg shadow-black/20 sm:px-6 sm:pb-7 sm:pt-6">
                            @if (filled($judulItem))
                                <h3 class="text-base font-bold leading-snug text-[#14532D] sm:text-lg">{{ $judulItem }}</h3>
                                <span class="mx-auto mt-2.5 block h-[3px] w-16 rounded-full bg-[#14532D]" aria-hidden="true"></span>
                            @endif

                            @if (filled($keteranganItem))
                                <p @class(['text-sm leading-relaxed text-[#526358]', 'mt-3' => filled($judulItem)])>{{ $keteranganItem }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </x-container>
    </section>
@endif
