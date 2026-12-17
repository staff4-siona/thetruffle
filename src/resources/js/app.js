document.addEventListener('DOMContentLoaded', () => {
    // Preloader fade out
    const preloader = document.getElementById('truffle-preloader');
    if (preloader) {
        const hidePreloader = () => {
            preloader.classList.add('opacity-0', 'pointer-events-none');
            setTimeout(() => preloader.remove(), 400);
        };
        if (document.readyState === 'complete') {
            hidePreloader();
        } else {
            window.addEventListener('load', hidePreloader);
            setTimeout(hidePreloader, 1200);
        }
    }

    // Mobile menu toggle
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener('click', () => {
            const isOpen = !mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden');
            mobileToggle.setAttribute('aria-expanded', String(!isOpen));
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                mobileToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // Header search toggle
    const searchToggle = document.getElementById('search-toggle');
    const searchOverlay = document.getElementById('search-overlay');
    const searchClose = document.getElementById('search-close');
    const searchInput = document.getElementById('search-input');

    if (searchToggle && searchOverlay) {
        searchToggle.addEventListener('click', () => {
            searchOverlay.classList.remove('hidden');
            searchInput?.focus();
        });
        searchClose?.addEventListener('click', () => searchOverlay.classList.add('hidden'));
        searchOverlay.addEventListener('click', (e) => {
            if (e.target === searchOverlay) searchOverlay.classList.add('hidden');
        });
    }

    // Quote Carousel
    const slides = Array.from(document.querySelectorAll('[data-quote-slide]'));
    const dots = Array.from(document.querySelectorAll('[data-quote-dot]'));
    const prevBtn = document.getElementById('quote-prev');
    const nextBtn = document.getElementById('quote-next');

    if (slides.length > 0) {
        let current = 0;
        let timer = null;

        const showSlide = (idx) => {
            current = (idx + slides.length) % slides.length;
            slides.forEach((s, i) => {
                s.classList.toggle('opacity-100', i === current);
                s.classList.toggle('opacity-0', i !== current);
                s.classList.toggle('z-10', i === current);
                s.classList.toggle('z-0', i !== current);
            });
            dots.forEach((d, i) => {
                d.classList.toggle('bg-white', i === current);
                d.classList.toggle('bg-white/40', i !== current);
            });
        };

        const startAuto = () => {
            stopAuto();
            timer = setInterval(() => showSlide(current + 1), 5000);
        };
        const stopAuto = () => {
            if (timer) clearInterval(timer);
        };

        prevBtn?.addEventListener('click', () => { showSlide(current - 1); startAuto(); });
        nextBtn?.addEventListener('click', () => { showSlide(current + 1); startAuto(); });
        dots.forEach((dot, i) => {
            dot.addEventListener('click', () => { showSlide(i); startAuto(); });
        });

        showSlide(0);
        startAuto();
    }

    // Gallery Lightbox
    const lightbox = document.getElementById('gallery-lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const galleryTriggers = Array.from(document.querySelectorAll('[data-lightbox-index]'));
    const lbPrev = document.getElementById('lightbox-prev');
    const lbNext = document.getElementById('lightbox-next');
    const lbClose = document.getElementById('lightbox-close');

    if (lightbox && lightboxImg && galleryTriggers.length > 0) {
        let activeIdx = 0;
        const sources = galleryTriggers.map((el) => ({
            src: el.getAttribute('href'),
            alt: el.querySelector('img')?.getAttribute('alt') || 'Truffle Ice Cream',
        }));

        const openLightbox = (idx) => {
            activeIdx = (idx + sources.length) % sources.length;
            lightboxImg.src = sources[activeIdx].src;
            lightboxImg.alt = sources[activeIdx].alt;
            lightbox.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        };

        const closeLightbox = () => {
            lightbox.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        };

        galleryTriggers.forEach((el, idx) => {
            el.addEventListener('click', (e) => {
                e.preventDefault();
                openLightbox(idx);
            });
        });

        lbPrev?.addEventListener('click', () => openLightbox(activeIdx - 1));
        lbNext?.addEventListener('click', () => openLightbox(activeIdx + 1));
        lbClose?.addEventListener('click', closeLightbox);
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) closeLightbox();
        });

        document.addEventListener('keydown', (e) => {
            if (lightbox.classList.contains('hidden')) return;
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') openLightbox(activeIdx - 1);
            if (e.key === 'ArrowRight') openLightbox(activeIdx + 1);
        });
    }
});
