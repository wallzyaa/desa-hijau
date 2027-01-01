<div id="image-lightbox"
     hidden
     role="dialog"
     aria-modal="true"
     aria-label="Pratinjau foto"
     class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 p-4 backdrop-blur-xs">
    <button type="button"
            data-lightbox-close
            aria-label="Tutup pratinjau foto"
            class="absolute right-4 top-4 inline-flex h-11 w-11 cursor-pointer items-center justify-center rounded-full bg-white/15 text-white transition hover:bg-white/25 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-6 w-6" aria-hidden="true">
            <path d="M6 6l12 12M18 6 6 18" stroke-linecap="round" />
        </svg>
    </button>

    <figure class="flex max-h-[90vh] max-w-5xl flex-col items-center">
        <img data-lightbox-img src="" alt="" class="max-h-[80vh] w-auto max-w-full rounded-xl object-contain shadow-2xl">
        <figcaption data-lightbox-caption class="mt-3 max-w-2xl text-center text-sm font-light text-white/90"></figcaption>
    </figure>
</div>

<script>
    (() => {
        const modal = document.getElementById('image-lightbox');
        if (!modal || modal.dataset.ready) return;
        modal.dataset.ready = '1';

        const img = modal.querySelector('[data-lightbox-img]');
        const caption = modal.querySelector('[data-lightbox-caption]');
        const closeBtn = modal.querySelector('[data-lightbox-close]');
        let lastTrigger = null;

        const buka = (src, alt, ket, trigger) => {
            lastTrigger = trigger;
            img.src = src;
            img.alt = alt || '';
            caption.textContent = ket || '';
            caption.hidden = !ket;
            modal.hidden = false;
            document.body.style.overflow = 'hidden';
            closeBtn?.focus();
        };

        const tutup = () => {
            if (modal.hidden) return;
            modal.hidden = true;
            img.src = '';
            document.body.style.overflow = '';
            lastTrigger?.focus?.();
            lastTrigger = null;
        };

        document.addEventListener('click', (e) => {
            const trigger = e.target.closest('[data-lightbox-src]');
            if (!trigger) return;
            e.preventDefault();
            buka(
                trigger.dataset.lightboxSrc,
                trigger.dataset.lightboxAlt || trigger.getAttribute('alt') || '',
                trigger.dataset.lightboxCaption || '',
                trigger,
            );
        });

        closeBtn?.addEventListener('click', tutup);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) tutup();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') tutup();
        });
    })();
</script>
