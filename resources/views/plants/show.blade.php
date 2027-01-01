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
        $bagianAda = filled($plant->bagian_dimanfaatkan);
        $jalurIdentitas = $plant->jalurKlasifikasi();
        $identitasAda = $jalurIdentitas !== []
            || filled($plant->nama_lokal)
            || filled($plant->nama_lain)
            || filled($plant->sinonim);

        $adaTentang = $manfaatAda || $bagianAda || $identitasAda;

        $syaratAda = filled($plant->syarat_tumbuh);
        $perawatanAda = filled($plant->perawatan) || $adaDosisLahan;
        $masaPanenAda = filled($plant->masa_panen) || $adaHst;
        $tipsAda = \App\Models\Plant::daftarLangkah($plant->tips_budidaya) !== [];

        $adaBudidaya = $syaratAda || $perawatanAda || $masaPanenAda || $tipsAda;

        $hamaData = \App\Models\Plant::hamaPenyakit($plant->hama_penyakit);
        $adaHama = $hamaData['tabel'] !== [] || $hamaData['paragraf'] !== [] || filled($plant->catatan_hama_penyakit);

        $tabs = [];
        if ($adaTentang) {
            $tabs[] = ['id' => 'tentang', 'label' => 'Tentang'];
        }
        if ($adaBudidaya) {
            $tabs[] = ['id' => 'budidaya', 'label' => 'Budidaya'];
        }
        if ($adaHama) {
            $tabs[] = ['id' => 'hama', 'label' => 'Hama & Penyakit'];
        }

        $tabAktifAwal = $tabs[0]['id'] ?? null;

        $bagianLabels = $bagianAda
            ? array_values(array_filter(array_map('trim', explode(',', (string) $plant->bagian_dimanfaatkan))))
            : [];
    @endphp

    <x-container class="pt-8 pb-5 sm:pb-8">
        @if ($tabs !== [])
            <section class="overflow-hidden rounded-2xl border border-line bg-white shadow-sm" aria-label="Informasi detail tanaman" data-plant-tabs>
                <div role="tablist" aria-label="Kategori informasi tanaman" class="hero-track flex overflow-x-auto bg-brand px-2 pt-2 sm:px-4">
                    @foreach ($tabs as $tab)
                        @php($aktif = $tab['id'] === $tabAktifAwal)
                        <button type="button"
                                role="tab"
                                id="tab-{{ $tab['id'] }}"
                                aria-controls="panel-{{ $tab['id'] }}"
                                aria-selected="{{ $aktif ? 'true' : 'false' }}"
                                data-tab-target="{{ $tab['id'] }}"
                                @class([
                                    'shrink-0 cursor-pointer whitespace-nowrap rounded-t-lg border-t-[3px] px-4 py-3 text-[15px] font-medium transition-colors focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-white sm:px-5 sm:text-base',
                                    'border-t-accent bg-white text-brand' => $aktif,
                                    'border-t-transparent bg-transparent text-white hover:bg-white/10' => ! $aktif,
                                ])>
                            {{ $tab['label'] }}
                        </button>
                    @endforeach
                </div>

                <div class="px-5 py-6 sm:px-8 sm:py-7">
                    {{-- Tab: Tentang --}}
                    @if ($adaTentang)
                        <div id="panel-tentang"
                             role="tabpanel"
                             aria-labelledby="tab-tentang"
                             data-tab-panel="tentang"
                             @if ($tabAktifAwal !== 'tentang') hidden @endif
                             class="divide-y divide-line">
                            @if ($manfaatAda)
                                <section class="py-5 first:pt-0 last:pb-0">
                                    <div class="flex items-center gap-2.5">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-accent-soft text-accent">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                                                <path d="M12 20s-7-4.35-7-10a4 4 0 0 1 7-2.65A4 4 0 0 1 19 10c0 5.65-7 10-7 10Z" stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                        <h2 class="text-[20px] font-medium text-brand">Manfaat</h2>
                                    </div>
                                    <div class="mt-3 text-[17px] font-light leading-relaxed text-ink">
                                        <x-rich-text :teks="$plant->manfaat" />
                                    </div>
                                    @if ($adalahObat)
                                        <p class="mt-3.5 border-l-[3px] border-l-accent pl-3 text-xs leading-relaxed text-muted">
                                            Informasi ini bersifat umum dan bukan pengganti saran tenaga kesehatan.
                                        </p>
                                    @endif
                                </section>
                            @endif

                            @if ($bagianAda)
                                <section class="py-5 first:pt-0 last:pb-0">
                                    <div class="flex items-center gap-2.5">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-accent-soft text-accent">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                                                <path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8Z" stroke-linejoin="round" />
                                                <circle cx="7.5" cy="7.5" r="1.2" />
                                            </svg>
                                        </span>
                                        <h2 class="text-[20px] font-medium text-brand">Bagian yang dimanfaatkan</h2>
                                    </div>
                                    <div class="mt-3 flex flex-wrap gap-2">
                                        @foreach ($bagianLabels as $label)
                                            <span class="inline-flex items-center rounded-full bg-accent-soft px-3 py-1 text-sm font-medium text-accent-dark">{{ $label }}</span>
                                        @endforeach
                                    </div>
                                    @if ($adalahObat && ! $manfaatAda)
                                        <p class="mt-3.5 border-l-[3px] border-l-accent pl-3 text-xs leading-relaxed text-muted">
                                            Informasi ini bersifat umum dan bukan pengganti saran tenaga kesehatan.
                                        </p>
                                    @endif
                                </section>
                            @endif

                            @if ($identitasAda)
                                <x-plant-identity :plant="$plant" :embedded="true" class="first:pt-0 last:pb-0" />
                            @endif
                        </div>
                    @endif

                    {{-- Tab: Budidaya --}}
                    @if ($adaBudidaya)
                        <div id="panel-budidaya"
                             role="tabpanel"
                             aria-labelledby="tab-budidaya"
                             data-tab-panel="budidaya"
                             @if ($tabAktifAwal !== 'budidaya') hidden @endif
                             class="divide-y divide-line">
                            @if ($syaratAda)
                                <section class="py-5 first:pt-0 last:pb-0">
                                    <div class="flex items-center gap-2.5">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-accent-soft text-accent">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                                                <circle cx="12" cy="12" r="4" />
                                                <path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" stroke-linecap="round" />
                                            </svg>
                                        </span>
                                        <h2 class="text-[20px] font-medium text-brand">Syarat tumbuh</h2>
                                    </div>
                                    <div class="mt-3 text-[17px] font-light leading-relaxed text-ink">
                                        <x-rich-text :teks="$plant->syarat_tumbuh" />
                                    </div>
                                </section>
                            @endif

                            @if ($perawatanAda)
                                <section class="py-5 first:pt-0 last:pb-0">
                                    <div class="flex items-center gap-2.5">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-accent-soft text-accent">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                                                <path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11Z" stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                        <h2 class="text-[20px] font-medium text-brand">Perawatan</h2>
                                    </div>
                                    @if (filled($plant->perawatan))
                                        <div class="mt-3 text-[17px] font-light leading-relaxed text-ink">
                                            <x-rich-text :teks="$plant->perawatan" />
                                        </div>
                                    @endif
                                    @if ($adaDosisLahan)
                                        <p class="mt-3 border-t border-gray-200 pt-2.5 text-xs leading-relaxed text-gray-500">
                                            Dosis per hektare berlaku untuk lahan. Untuk pot, ikuti takaran pada label pupuk.
                                        </p>
                                    @endif
                                </section>
                            @endif

                            @if ($masaPanenAda)
                                <section class="py-5 first:pt-0 last:pb-0">
                                    <div class="flex items-center gap-2.5">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-accent-soft text-accent">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                                                <rect x="3" y="5" width="18" height="16" rx="2" />
                                                <path d="M8 3v4M16 3v4M3 10h18" stroke-linecap="round" />
                                            </svg>
                                        </span>
                                        <h2 class="text-[20px] font-medium text-brand">Masa panen</h2>
                                    </div>
                                    @if (filled($plant->masa_panen))
                                        <div class="mt-3 text-[17px] font-light leading-relaxed text-ink">
                                            <x-rich-text :teks="$plant->masa_panen" />
                                        </div>
                                    @endif
                                    @if ($adaHst)
                                        <p class="mt-3 border-t border-gray-200 pt-2.5 text-xs leading-relaxed text-gray-500">
                                            HST = hari setelah tanam (pindah tanam), bukan setelah semai. Semua waktu adalah perkiraan, tergantung varietas, lingkungan, dan teknik budidaya.
                                        </p>
                                    @endif
                                </section>
                            @endif

                            @if ($tipsAda)
                                <section class="py-5 first:pt-0 last:pb-0">
                                    <div class="flex items-center gap-2.5">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-accent-soft text-accent">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                                                <path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.5 10.9c.6.5.9 1.1.9 1.8V16h5.2v-.3c0-.7.3-1.3.9-1.8A6 6 0 0 0 12 3Z" stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                        <h2 class="text-[20px] font-medium text-brand">Tips budidaya</h2>
                                    </div>
                                    <div class="mt-3 text-[17px] font-light leading-relaxed text-ink">
                                        <x-tips-list :teks="$plant->tips_budidaya" />
                                    </div>
                                </section>
                            @endif
                        </div>
                    @endif

                    {{-- Tab: Hama & Penyakit --}}
                    @if ($adaHama)
                        <div id="panel-hama"
                             role="tabpanel"
                             aria-labelledby="tab-hama"
                             data-tab-panel="hama"
                             @if ($tabAktifAwal !== 'hama') hidden @endif>
                            <div class="mb-4 flex items-center gap-2.5">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-accent-soft text-accent">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true">
                                        <circle cx="12" cy="13" r="5" />
                                        <path d="M12 8V5M9 6l1.5 2M15 6l-1.5 2M7 13H4M20 13h-3M7.5 17 5 19M16.5 17 19 19M7.5 9 5 7M16.5 9 19 7" stroke-linecap="round" />
                                    </svg>
                                </span>
                                <h2 class="text-[20px] font-medium text-brand">Hama dan penyakit</h2>
                            </div>
                            <x-hama-table :teks="$plant->hama_penyakit" :catatan="$plant->catatan_hama_penyakit" />
                        </div>
                    @endif
                </div>
            </section>

            @if (count($tabs) > 1)
                <script>
                    (() => {
                        document.querySelectorAll('[data-plant-tabs]').forEach((wrap) => {
                            if (wrap.dataset.tabsReady) return;
                            wrap.dataset.tabsReady = '1';

                            const buttons = Array.from(wrap.querySelectorAll('[data-tab-target]'));
                            const panels = Array.from(wrap.querySelectorAll('[data-tab-panel]'));

                            const pilih = (targetId) => {
                                buttons.forEach((btn) => {
                                    const aktif = btn.dataset.tabTarget === targetId;
                                    btn.setAttribute('aria-selected', aktif ? 'true' : 'false');
                                    btn.classList.toggle('border-t-accent', aktif);
                                    btn.classList.toggle('bg-white', aktif);
                                    btn.classList.toggle('text-brand', aktif);
                                    btn.classList.toggle('border-t-transparent', !aktif);
                                    btn.classList.toggle('bg-transparent', !aktif);
                                    btn.classList.toggle('text-white', !aktif);
                                    btn.classList.toggle('hover:bg-white/10', !aktif);
                                });

                                panels.forEach((panel) => {
                                    panel.hidden = panel.dataset.tabPanel !== targetId;
                                });
                            };

                            buttons.forEach((btn) => {
                                btn.addEventListener('click', () => pilih(btn.dataset.tabTarget));
                            });
                        });
                    })();
                </script>
            @endif
        @endif

        <x-plant-share :plant="$plant" />

        <x-related-plants :plant="$plant" />

        <div class="mt-8 flex justify-center">
            <a href="{{ route('home') }}"
               class="inline-flex h-11 items-center justify-center rounded-full border border-brand bg-transparent px-6 text-sm font-medium text-brand transition hover:bg-brand hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                Kembali ke Beranda
            </a>
        </div>
    </x-container>
@endsection
