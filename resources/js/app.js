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

    const contactPanel = document.querySelector('[data-contact-panel]');
    const contactBackdrop = document.querySelector('[data-contact-backdrop]');

    if (contactPanel && contactBackdrop) {
        const contactForm = contactPanel.querySelector('[data-contact-form]');
        const requestTypeInput = contactPanel.querySelector('[data-contact-request-type]');
        const panelTitle = contactPanel.querySelector('[data-contact-title]');
        const panelIntro = contactPanel.querySelector('[data-contact-intro]');
        const submitButton = contactPanel.querySelector('[data-contact-submit]');
        const triggers = Array.from(document.querySelectorAll('[data-contact-trigger]'));
        let activeTrigger = null;
        let closeTimer = null;

        const backgroundSections = () => {
            const sections = [];

            let branch = contactPanel;
            while (branch && branch !== document.body) {
                const parent = branch.parentElement;
                if (!parent) break;
                Array.from(parent.children).forEach((sibling) => {
                    if (sibling !== branch) sections.push(sibling);
                });
                branch = parent;
            }

            return sections;
        };

        const openContactPanel = (mode = 'general_enquiry', trigger = null) => {
            const isTrial = mode === 'trial' || mode === 'free_trial';

            window.clearTimeout(closeTimer);
            activeTrigger = trigger || document.activeElement;
            requestTypeInput.value = isTrial ? 'free_trial' : 'general_enquiry';
            panelTitle.textContent = isTrial ? 'Request a Free Trial' : 'Contact Us';
            panelIntro.textContent = isTrial
                ? 'Tell us about your learner and the support you are looking for. We will follow up to arrange a free session.'
                : 'Send us your question and our team will be in touch.';
            submitButton.textContent = isTrial ? 'Request Free Trial' : 'Send Message';
            contactPanel.setAttribute('aria-hidden', 'false');
            triggers.forEach((item) => item.setAttribute('aria-expanded', String(item === trigger)));
            backgroundSections().forEach((section) => { section.inert = true; });
            document.body.classList.add('contact-panel-open');
            contactPanel.hidden = false;
            contactBackdrop.hidden = false;

            window.requestAnimationFrame(() => {
                contactPanel.classList.add('is-open');
                contactBackdrop.classList.add('is-open');
                const successMessage = contactPanel.querySelector('.contact-form-success');
                const focusTarget = successMessage || contactPanel.querySelector('[aria-invalid="true"]') || contactPanel.querySelector('[data-contact-autofocus]');
                focusTarget?.focus();
            });
        };

        const closeContactPanel = () => {
            contactPanel.classList.remove('is-open');
            contactBackdrop.classList.remove('is-open');
            contactPanel.setAttribute('aria-hidden', 'true');
            triggers.forEach((item) => item.setAttribute('aria-expanded', 'false'));
            backgroundSections().forEach((section) => { section.inert = false; });
            document.body.classList.remove('contact-panel-open');
            if (activeTrigger instanceof HTMLElement) activeTrigger.focus();
            closeTimer = window.setTimeout(() => {
                contactPanel.hidden = true;
                contactBackdrop.hidden = true;
                activeTrigger = null;
            }, 300);
        };

        triggers.forEach((trigger) => {
            trigger.addEventListener('click', (event) => {
                event.preventDefault();
                openContactPanel(trigger.dataset.contactTrigger, trigger);
            });
        });

        contactPanel.querySelector('[data-contact-close]')?.addEventListener('click', closeContactPanel);
        contactBackdrop.addEventListener('click', closeContactPanel);

        document.addEventListener('keydown', (event) => {
            if (contactPanel.hidden) return;

            if (event.key === 'Escape') {
                event.preventDefault();
                closeContactPanel();
                return;
            }

            if (event.key !== 'Tab') return;

            const focusableElements = Array.from(contactPanel.querySelectorAll(
                'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
            )).filter((element) => !element.closest('[aria-hidden="true"]'));
            const firstElement = focusableElements[0];
            const lastElement = focusableElements[focusableElements.length - 1];

            if (!firstElement || !lastElement) {
                event.preventDefault();
                contactPanel.focus();
            } else if (event.shiftKey && document.activeElement === firstElement) {
                event.preventDefault();
                lastElement.focus();
            } else if (!event.shiftKey && document.activeElement === lastElement) {
                event.preventDefault();
                firstElement.focus();
            }
        });

        contactForm?.addEventListener('submit', () => {
            submitButton.disabled = true;
            submitButton.textContent = 'Sending…';
        });

        if (contactPanel.dataset.contactAutoOpen === 'true') {
            openContactPanel(requestTypeInput.value);
        }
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
