document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.mobile-menu-toggle');
    const navigation = document.querySelector('#primary-navigation');

    if (toggle && navigation) {
        const closeMenu = () => {
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Open navigation menu');
            navigation.classList.remove('is-open');
        };

        toggle.addEventListener('click', () => {
            const isExpanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!isExpanded));
            toggle.setAttribute('aria-label', isExpanded ? 'Open navigation menu' : 'Close navigation menu');
            navigation.classList.toggle('is-open', !isExpanded);
        });

        navigation.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeMenu));

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') closeMenu();
        });
    }

    document.querySelectorAll('[data-hero-carousel]').forEach((carousel) => {
        const slides = Array.from(carousel.querySelectorAll('[data-hero-slide]'));

        if (slides.length < 2) return;

        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let activeIndex = Math.max(0, slides.findIndex((slide) => slide.classList.contains('is-active')));
        let rotationPaused = reducedMotion;
        let rotationTimer = null;

        const showSlide = (requestedIndex) => {
            activeIndex = (requestedIndex + slides.length) % slides.length;

            slides.forEach((slide, index) => {
                const isActive = index === activeIndex;
                slide.classList.toggle('is-active', isActive);
                slide.setAttribute('aria-hidden', String(!isActive));
            });
        };

        const stopRotation = () => {
            if (rotationTimer !== null) {
                window.clearInterval(rotationTimer);
                rotationTimer = null;
            }
        };

        const startRotation = () => {
            if (rotationPaused || rotationTimer !== null || document.hidden) return;
            rotationTimer = window.setInterval(() => showSlide(activeIndex + 1), 6000);
        };

        let touchStart = null;

        carousel.addEventListener('pointerdown', (event) => {
            if (!event.isPrimary || !['touch', 'pen'].includes(event.pointerType)) return;

            touchStart = { pointerId: event.pointerId, x: event.clientX, y: event.clientY };
            stopRotation();

            try {
                carousel.setPointerCapture(event.pointerId);
            } catch {
                // Pointer capture is best-effort; pointercancel also releases the hold.
            }
        });

        carousel.addEventListener('pointerup', (event) => {
            if (!touchStart || event.pointerId !== touchStart.pointerId) return;

            const deltaX = event.clientX - touchStart.x;
            const deltaY = event.clientY - touchStart.y;
            touchStart = null;

            if (Math.abs(deltaX) >= 45 && Math.abs(deltaX) > Math.abs(deltaY)) {
                showSlide(activeIndex + (deltaX < 0 ? 1 : -1));
            }

            startRotation();
        });

        const releaseTouch = (event) => {
            if (!touchStart || event.pointerId !== touchStart.pointerId) return;
            touchStart = null;
            startRotation();
        };

        carousel.addEventListener('pointercancel', releaseTouch);
        carousel.addEventListener('lostpointercapture', releaseTouch);
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) stopRotation();
            else startRotation();
        });

        showSlide(activeIndex);
        startRotation();
    });
});
