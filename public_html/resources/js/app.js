const menuToggle = document.querySelector('[data-nav-toggle]');
const navigation = document.querySelector('[data-primary-navigation]');

if (menuToggle instanceof HTMLButtonElement && navigation instanceof HTMLElement) {
    const setNavigationOpen = (isOpen) => {
        menuToggle.setAttribute('aria-expanded', String(isOpen));
        menuToggle.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
        navigation.classList.toggle('is-open', isOpen);
    };

    menuToggle.addEventListener('click', () => {
        const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';

        setNavigationOpen(!isExpanded);
    });

    navigation.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            setNavigationOpen(false);
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
            setNavigationOpen(false);
            menuToggle.focus();
        }
    });
}

const revealElements = document.querySelectorAll('[data-reveal]');
const counterElements = document.querySelectorAll('[data-counter]');
const headingElements = Array.from(document.querySelectorAll('main h1, main h2:not(.visually-hidden), main h3'));
const heroHeadings = headingElements.filter((heading) => heading.tagName === 'H1');
const sectionHeadings = headingElements.filter((heading) => heading.tagName === 'H2');
const minorHeadings = headingElements.filter((heading) => heading.tagName === 'H3');
const motionHeadingElements = [...sectionHeadings, ...minorHeadings];
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const gradientHeadingIds = new Set([
    'service-principles-title',
    'fleet-load-title',
    'clients-page-cta-title',
    'quotation-title',
]);

const heroAccentWords = {
    'services-page-title': ['movement'],
    'fleet-page-title': ['matters'],
    'clients-page-title': ['service'],
    'contact-hero-title': ['moving'],
};

const wrapHeroWords = (heading) => {
    const accentWords = new Set(heroAccentWords[heading.id] ?? []);

    const walker = document.createTreeWalker(heading, NodeFilter.SHOW_TEXT);
    const textNodes = [];
    let wordIndex = 0;

    while (walker.nextNode()) {
        textNodes.push(walker.currentNode);
    }

    textNodes.forEach((textNode) => {
        const parts = textNode.textContent.match(/\s+|[^\s]+/g);

        if (!parts) {
            return;
        }

        const fragment = document.createDocumentFragment();

        parts.forEach((part) => {
            if (/^\s+$/.test(part)) {
                fragment.append(document.createTextNode(part));

                return;
            }

            const word = document.createElement('span');
            const normalizedWord = part.replace(/[^\w]/g, '').toLowerCase();

            word.classList.add('hero-word');
            word.textContent = part;
            word.style.setProperty('--word-delay', `${wordIndex * 55}ms`);

            if (accentWords.has(normalizedWord)) {
                word.classList.add('hero-word--accent');
            }

            fragment.append(word);
            wordIndex += 1;
        });

        textNode.replaceWith(fragment);
    });
};

heroHeadings.forEach((heading) => {
    heading.classList.add('heading-motion', 'heading-motion--hero');
    wrapHeroWords(heading);
});

sectionHeadings.forEach((heading, index) => {
    heading.classList.add('heading-motion', 'heading-motion--section');
    heading.style.setProperty('--heading-delay', `${(index % 4) * 110}ms`);

    if (gradientHeadingIds.has(heading.id)) {
        heading.classList.add('heading-motion--gradient');
    }
});

minorHeadings.forEach((heading, index) => {
    heading.classList.add('heading-motion', 'heading-motion--minor');
    heading.style.setProperty('--heading-delay', `${(index % 3) * 75}ms`);
});

revealElements.forEach((element) => {
    const revealSiblings = Array.from(element.parentElement?.children ?? []).filter((sibling) => sibling.hasAttribute('data-reveal'));
    const siblingIndex = revealSiblings.indexOf(element);

    if (siblingIndex > 0) {
        element.style.setProperty('--reveal-delay', `${Math.min(siblingIndex, 5) * 90}ms`);
    }
});

/**
 * Slowly advances a horizontally scrollable row of duplicated items, looping
 * seamlessly and pausing while the visitor hovers, focuses or swipes it.
 */
function startAutoScroll(scroller, track) {
    const originalItemCount = track.children.length / 2;
    const pixelsPerSecond = prefersReducedMotion ? 22 : 38;
    let position = scroller.scrollLeft;
    let previousTime = null;
    let isPaused = false;
    let isOnScreen = true;
    let resumeTimer;

    const getLoopWidth = () => track.children[originalItemCount].offsetLeft - track.children[0].offsetLeft;

    const pause = () => {
        isPaused = true;
        window.clearTimeout(resumeTimer);
    };

    const resume = (delay = 0) => {
        window.clearTimeout(resumeTimer);
        resumeTimer = window.setTimeout(() => {
            position = scroller.scrollLeft;
            isPaused = false;
        }, delay);
    };

    const advance = (time) => {
        if (previousTime !== null && !isPaused && isOnScreen && !document.hidden) {
            const loopWidth = getLoopWidth();

            position += (pixelsPerSecond * Math.min(time - previousTime, 100)) / 1000;

            if (position >= loopWidth) {
                position -= loopWidth;
            }

            scroller.scrollLeft = position;
        }

        previousTime = time;
        window.requestAnimationFrame(advance);
    };

    scroller.addEventListener('scroll', () => {
        if (!isPaused) {
            return;
        }

        const loopWidth = getLoopWidth();

        if (scroller.scrollLeft >= loopWidth) {
            scroller.scrollLeft -= loopWidth;
        } else if (scroller.scrollLeft <= 0) {
            scroller.scrollLeft += loopWidth;
        }
    }, { passive: true });

    scroller.addEventListener('pointerenter', (event) => {
        if (event.pointerType === 'mouse') {
            pause();
        }
    });

    scroller.addEventListener('pointerleave', (event) => {
        if (event.pointerType === 'mouse') {
            resume();
        }
    });

    scroller.addEventListener('touchstart', pause, { passive: true });
    scroller.addEventListener('touchend', () => resume(2500), { passive: true });
    scroller.addEventListener('focusin', pause);
    scroller.addEventListener('focusout', () => resume());

    if ('IntersectionObserver' in window) {
        new IntersectionObserver((entries) => {
            isOnScreen = entries.some((entry) => entry.isIntersecting);
        }).observe(scroller);
    }

    window.requestAnimationFrame(advance);
}

document.querySelectorAll('[data-marquee-track]').forEach((track) => {
    Array.from(track.children).forEach((item) => {
        const clone = item.cloneNode(true);

        clone.setAttribute('aria-hidden', 'true');
        clone.removeAttribute('data-reveal');
        clone.querySelectorAll('a, button').forEach((control) => {
            control.setAttribute('tabindex', '-1');
        });
        track.append(clone);
    });

    if (track.parentElement instanceof HTMLElement) {
        startAutoScroll(track.parentElement, track);
    }
});

const setCounterValue = (element, value) => {
    const prefix = element.getAttribute('data-prefix') ?? '';
    const suffix = element.getAttribute('data-suffix') ?? '';

    element.textContent = `${prefix}${value}${suffix}`;
};

const revealImmediately = () => {
    revealElements.forEach((element) => {
        element.classList.add('is-visible');
    });

    headingElements.forEach((heading) => {
        heading.classList.add('is-visible');
    });

    counterElements.forEach((element) => {
        const target = Number(element.getAttribute('data-counter'));

        if (Number.isFinite(target)) {
            setCounterValue(element, target);
        }
    });
};

if (prefersReducedMotion || !('IntersectionObserver' in window)) {
    revealImmediately();
} else {
    document.documentElement.classList.add('has-scroll-reveal');

    const animateCounter = (element) => {
        const target = Number(element.getAttribute('data-counter'));

        if (!Number.isFinite(target)) {
            return;
        }

        const duration = 1100;
        let startTime = null;

        const updateCounter = (timestamp) => {
            startTime ??= timestamp;

            const progress = Math.min((timestamp - startTime) / duration, 1);
            const easedProgress = 1 - ((1 - progress) ** 3);

            setCounterValue(element, Math.round(target * easedProgress));

            if (progress < 1) {
                window.requestAnimationFrame(updateCounter);
            }
        };

        window.requestAnimationFrame(updateCounter);
    };

    const observer = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            entry.target.classList.add('is-visible');

            if (entry.target.hasAttribute('data-counter')) {
                animateCounter(entry.target);
            }

            currentObserver.unobserve(entry.target);
        });
    }, { threshold: 0.14, rootMargin: '0px 0px -32px 0px' });

    revealElements.forEach((element) => {
        observer.observe(element);
    });

    motionHeadingElements.forEach((heading) => {
        observer.observe(heading);
    });

    counterElements.forEach((element) => {
        observer.observe(element);
    });
}

const fleetOrbit = document.querySelector('[data-fleet-orbit]');

if (fleetOrbit instanceof HTMLElement && !prefersReducedMotion && 'IntersectionObserver' in window) {
    const fleetOrbitObserver = new IntersectionObserver(([entry]) => {
        fleetOrbit.classList.toggle('is-paused', !entry.isIntersecting);
    }, { rootMargin: '80px 0px' });

    fleetOrbitObserver.observe(fleetOrbit);
}

const parallaxElements = Array.from(document.querySelectorAll('[data-parallax]'));
const scrollProgress = document.querySelector('[data-scroll-progress]');

if (!prefersReducedMotion && (parallaxElements.length > 0 || scrollProgress instanceof HTMLElement)) {
    let isScrollFrameQueued = false;

    const updateScrollEffects = () => {
        const viewportHeight = window.innerHeight;

        parallaxElements.forEach((element) => {
            const bounds = element.parentElement?.getBoundingClientRect();

            if (!bounds || bounds.bottom < 0 || bounds.top > viewportHeight) {
                return;
            }

            const speed = Number(element.getAttribute('data-parallax')) || 0;
            const distanceFromCentre = bounds.top + (bounds.height / 2) - (viewportHeight / 2);

            element.style.setProperty('--parallax-y', `${(distanceFromCentre * -speed).toFixed(1)}px`);
        });

        if (scrollProgress instanceof HTMLElement) {
            const scrollableHeight = document.documentElement.scrollHeight - viewportHeight;
            const progress = scrollableHeight > 0 ? window.scrollY / scrollableHeight : 0;

            scrollProgress.style.setProperty('--scroll-progress', progress.toFixed(4));
        }

        isScrollFrameQueued = false;
    };

    const queueScrollEffects = () => {
        if (!isScrollFrameQueued) {
            isScrollFrameQueued = true;
            window.requestAnimationFrame(updateScrollEffects);
        }
    };

    window.addEventListener('scroll', queueScrollEffects, { passive: true });
    window.addEventListener('resize', queueScrollEffects);
    updateScrollEffects();
}

if (!prefersReducedMotion && window.matchMedia('(hover: hover)').matches) {
    document.addEventListener('pointermove', (event) => {
        const card = event.target instanceof Element ? event.target.closest('.home-page .service-card, .home-page .growth-card') : null;

        if (!(card instanceof HTMLElement)) {
            return;
        }

        const bounds = card.getBoundingClientRect();

        card.style.setProperty('--spot-x', `${event.clientX - bounds.left}px`);
        card.style.setProperty('--spot-y', `${event.clientY - bounds.top}px`);
    }, { passive: true });
}

document.querySelectorAll('[data-submit-once]').forEach((form) => {
    if (!(form instanceof HTMLFormElement)) {
        return;
    }

    const showFieldFeedback = (control) => {
        const field = control.closest('.form-field, .newsletter-form');
        const feedback = field?.querySelector('[data-field-feedback]');
        const serverError = field?.querySelector('.form-field__error');

        if (!(feedback instanceof HTMLElement)) {
            return;
        }

        let message = '';

        if (control.validity.valueMissing) {
            message = 'This field is required.';
        } else if (control.name === 'phone' && control.validity.patternMismatch) {
            message = 'Enter a valid 10-digit Indian mobile number.';
        } else if (control.validity.typeMismatch && control.type === 'email') {
            message = 'Enter a valid email address.';
        } else if (control.validity.typeMismatch && control.type === 'url') {
            message = 'Enter a valid website URL.';
        }

        feedback.textContent = message;

        if (message) {
            control.setAttribute('aria-invalid', 'true');
        } else {
            control.removeAttribute('aria-invalid');
        }

        if (serverError instanceof HTMLElement && !message) {
            serverError.hidden = true;
        }
    };

    form.querySelectorAll('[data-live-validate]').forEach((control) => {
        if (!(control instanceof HTMLInputElement || control instanceof HTMLSelectElement || control instanceof HTMLTextAreaElement)) {
            return;
        }

        control.addEventListener('blur', () => {
            control.dataset.touched = 'true';
            showFieldFeedback(control);
        });

        control.addEventListener('input', () => {
            control.dataset.touched = 'true';
            showFieldFeedback(control);
        });

        control.addEventListener('change', () => {
            control.dataset.touched = 'true';
            showFieldFeedback(control);
        });

        control.addEventListener('invalid', () => {
            control.dataset.touched = 'true';
            showFieldFeedback(control);
        });
    });

    form.addEventListener('invalid', (event) => {
        if (event.target instanceof HTMLInputElement || event.target instanceof HTMLSelectElement || event.target instanceof HTMLTextAreaElement) {
            showFieldFeedback(event.target);
        }
    }, true);

    form.addEventListener('submit', () => {
        const submitButton = form.querySelector('button[type="submit"]');

        if (submitButton instanceof HTMLButtonElement) {
            submitButton.disabled = true;
            submitButton.setAttribute('aria-busy', 'true');
            submitButton.setAttribute('aria-label', submitButton.getAttribute('data-loading-label') ?? 'Submitting...');
            submitButton.classList.add('is-loading');
        }
    });
});
