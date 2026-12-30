@props(['plant'])

@php
    $qr = app(\App\Support\PlantQrCode::class);
    $url = $qr->url($plant);
    $ringkas = \Illuminate\Support\Str::limit(trim((string) preg_replace('/\s+/u', ' ', (string) $plant->deskripsi)), 120);
    $pesanWa = trim($plant->nama_tanaman.($ringkas !== '' ? ' — '.$ringkas : '')."\n".$url);
    $waUrl = 'https://wa.me/?text='.rawurlencode($pesanWa);
@endphp

<section {{ $attributes->merge(['class' => 'mt-6 rounded-2xl border border-green-200 bg-green-50/70 p-4 sm:p-5']) }} aria-label="Bagikan tanaman" data-plant-share>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0 flex-1">
            <h2 class="text-base font-bold text-green-900">Bagikan tanaman</h2>
            <p class="mt-1 text-sm text-gray-600">Bagikan informasi {{ $plant->nama_tanaman }} ke warga atau pindai QR code di samping.</p>

            <div class="mt-3 flex flex-wrap gap-2">
                <a href="{{ $waUrl }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center justify-center gap-1.5 rounded-full bg-green-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-700">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 shrink-0" aria-hidden="true">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    WhatsApp
                </a>

                <button type="button"
                        data-copy-btn
                        data-copy-url="{{ $url }}"
                        class="inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-full border border-green-300 bg-white px-4 py-2 text-sm font-semibold text-green-900 transition hover:bg-green-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-700">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 shrink-0" aria-hidden="true">
                        <rect x="9" y="9" width="13" height="13" rx="2" stroke-linejoin="round" />
                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span data-copy-label>Salin tautan</span>
                </button>

                <button type="button"
                        data-share-btn
                        data-share-title="{{ $plant->nama_tanaman }}"
                        data-share-text="{{ $ringkas !== '' ? $ringkas : $plant->nama_tanaman }}"
                        data-share-url="{{ $url }}"
                        hidden
                        class="inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-full border border-green-300 bg-white px-4 py-2 text-sm font-semibold text-green-900 transition hover:bg-green-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-700">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 shrink-0" aria-hidden="true">
                        <circle cx="18" cy="5" r="3" />
                        <circle cx="6" cy="12" r="3" />
                        <circle cx="18" cy="19" r="3" />
                        <path d="M8.6 13.5 15.4 17.5M15.4 6.5 8.6 10.5" stroke-linecap="round" />
                    </svg>
                    Bagikan
                </button>
            </div>

            <div data-copy-fallback hidden class="mt-3 max-w-full">
                <label for="plant-share-url-{{ $plant->slug }}" class="sr-only">Tautan halaman {{ $plant->nama_tanaman }}</label>
                <input id="plant-share-url-{{ $plant->slug }}"
                       type="text"
                       readonly
                       value="{{ $url }}"
                       data-copy-input
                       class="w-full min-w-0 rounded-lg border border-green-300 bg-white px-3 py-1.5 text-xs text-gray-700 focus:border-green-700 focus:outline-none">
            </div>
        </div>

        <div class="flex shrink-0 flex-col items-start gap-2 sm:items-center">
            <div class="h-32 w-32 overflow-hidden rounded-xl border border-green-200 bg-white p-2 shadow-xs [&_svg]:h-full [&_svg]:w-full"
                 role="img"
                 aria-label="QR code untuk {{ $plant->nama_tanaman }}">
                {!! $qr->svgInline($plant, 6) !!}
            </div>

            <a href="{{ route('plants.qr', $plant) }}"
               class="inline-flex items-center justify-center gap-1.5 rounded-full border border-green-300 bg-white px-3 py-1.5 text-xs font-semibold text-green-900 transition hover:bg-green-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-700">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-3.5 w-3.5 shrink-0" aria-hidden="true">
                    <path d="M12 3v12m0 0-4-4m4 4 4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Unduh QR
            </a>
        </div>
    </div>
</section>

<script>
    (() => {
        document.querySelectorAll('[data-plant-share]').forEach((box) => {
            if (box.dataset.shareReady) return;
            box.dataset.shareReady = '1';

            const copyBtn = box.querySelector('[data-copy-btn]');
            const copyLabel = box.querySelector('[data-copy-label]');
            const fallback = box.querySelector('[data-copy-fallback]');
            const input = box.querySelector('[data-copy-input]');

            if (copyBtn && copyLabel) {
                const defaultLabel = copyLabel.textContent;
                let timer = null;

                const markCopied = () => {
                    copyLabel.textContent = 'Tersalin!';
                    if (timer) clearTimeout(timer);
                    timer = setTimeout(() => {
                        copyLabel.textContent = defaultLabel;
                    }, 2000);
                };

                copyBtn.addEventListener('click', async () => {
                    const url = copyBtn.dataset.copyUrl || window.location.href;

                    if (navigator.clipboard && window.isSecureContext) {
                        try {
                            await navigator.clipboard.writeText(url);
                            markCopied();
                            return;
                        } catch (_) {}
                    }

                    if (fallback && input) {
                        fallback.hidden = false;
                        input.focus();
                        input.select();
                    }
                });
            }

            const shareBtn = box.querySelector('[data-share-btn]');

            if (shareBtn && typeof navigator.share === 'function') {
                shareBtn.hidden = false;
                shareBtn.addEventListener('click', async () => {
                    try {
                        await navigator.share({
                            title: shareBtn.dataset.shareTitle || document.title,
                            text: shareBtn.dataset.shareText || '',
                            url: shareBtn.dataset.shareUrl || window.location.href,
                        });
                    } catch (_) {}
                });
            }
        });
    })();
</script>
