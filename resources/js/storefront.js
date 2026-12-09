// Storefront interactions. Everything degrades gracefully without JavaScript.
import {mountDirector} from './director.js';
import {mountContours, mountResolve} from './graphics.js';
import {mountArrivals} from './arrive.js';

const onReady = (fn) => (document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', fn) : fn());

const scrollBehavior = () => (matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth');

const mountOfferCarousels = () => {
    document.querySelectorAll('[data-offer-carousel]').forEach((carousel) => {
        const track = carousel.querySelector('[data-offer-track]');
        let slides = [...carousel.querySelectorAll('[data-offer-slide]')];
        const filters = [...carousel.querySelectorAll('[data-offer-filter]')];
        if (!track || !slides.length) return;

        let activeSlide = slides.find((slide) => slide.classList.contains('is-active')) || slides[0];
        let activeFilter = 'all';
        let framePending = false;
        let moving = false;
        let moveTimer;
        let scrollEndHandler;
        const matchingSlides = () => slides.filter((slide) => activeFilter === 'all' || slide.dataset.category === activeFilter);
        const visibleSlides = () => matchingSlides().filter((slide) => !slide.hidden);

        const cancelPendingMove = () => {
            if (moveTimer) clearTimeout(moveTimer);
            if (scrollEndHandler) track.removeEventListener('scrollend', scrollEndHandler);
            moveTimer = undefined;
            scrollEndHandler = undefined;
            moving = false;
        };

        const placeSlideAtStart = (slide) => {
            const visible = visibleSlides();
            const index = visible.indexOf(slide);
            if (index < 0 || visible.length < 2) return;
            [...visible.slice(index), ...visible.slice(0, index)].forEach((item) => track.append(item));
            slides = [...track.querySelectorAll('[data-offer-slide]')];
        };

        const moveToSlide = (slide) => {
            if (!slide) return;
            cancelPendingMove();
            moving = true;
            activate(slide, true);

            const finishMove = () => {
                cancelPendingMove();
                placeSlideAtStart(slide);
                alignSlide(slide, 'instant');
            };

            if (scrollBehavior() === 'auto') {
                finishMove();
                return;
            }
            scrollEndHandler = finishMove;
            track.addEventListener('scrollend', finishMove, {once: true});
            moveTimer = setTimeout(finishMove, 700);
        };

        const alignSlide = (slide, behavior) => {
            const trackRect = track.getBoundingClientRect();
            const slideRect = slide.getBoundingClientRect();
            const left = track.scrollLeft + slideRect.left - trackRect.left;
            track.scrollTo({left, behavior});
        };

        const activate = (slide, shouldScroll = false) => {
            if (!slide || slide.hidden) return;
            activeSlide = slide;
            slides.forEach((item) => item.classList.toggle('is-active', item === slide));
            if (shouldScroll) alignSlide(slide, scrollBehavior());
        };

        const syncActive = () => {
            framePending = false;
            if (moving) return;
            const visible = visibleSlides();
            if (!visible.length) return;
            const trackLeft = track.getBoundingClientRect().left + track.clientLeft;
            const closest = visible.reduce((best, slide) => {
                const rect = slide.getBoundingClientRect();
                const bestRect = best.getBoundingClientRect();
                return Math.abs(rect.left - trackLeft) < Math.abs(bestRect.left - trackLeft) ? slide : best;
            }, visible[0]);
            activate(closest);
        };

        const setFilter = (filter, shouldScroll = true) => {
            cancelPendingMove();
            activeFilter = filter;
            filters.forEach((button) => {
                const selected = button.dataset.offerFilter === filter;
                button.classList.toggle('is-active', selected);
                button.setAttribute('aria-pressed', String(selected));
            });
            slides.forEach((slide) => {
                slide.hidden = filter !== 'all' && slide.dataset.category !== filter;
            });
            const firstVisible = visibleSlides()[0];
            if (firstVisible) placeSlideAtStart(firstVisible);
            activate(firstVisible);
            if (shouldScroll && firstVisible) alignSlide(firstVisible, scrollBehavior());
        };

        filters.forEach((button) => {
            button.addEventListener('click', () => setFilter(button.dataset.offerFilter || 'all'));
        });
        carousel.querySelector('[data-offer-prev]')?.addEventListener('click', () => {
            const visible = visibleSlides();
            const currentIndex = visible.indexOf(activeSlide);
            const target = visible[(currentIndex - 1 + visible.length) % visible.length];
            moveToSlide(target);
        });
        carousel.querySelector('[data-offer-next]')?.addEventListener('click', () => {
            const visible = visibleSlides();
            const currentIndex = visible.indexOf(activeSlide);
            const target = visible[(currentIndex + 1) % visible.length];
            moveToSlide(target);
        });
        slides.forEach((slide) => {
            slide.addEventListener('focusin', () => {
                placeSlideAtStart(slide);
                activate(slide, true);
            });
        });
        track.addEventListener('scroll', () => {
            if (framePending) return;
            framePending = true;
            requestAnimationFrame(syncActive);
        }, {passive: true});
        window.addEventListener('resize', syncActive, {passive: true});

        const initialSlide = activeSlide;
        setFilter(activeFilter, false);
        placeSlideAtStart(initialSlide);
        activate(initialSlide);
        alignSlide(activeSlide, 'auto');
    });
};

const mountServiceSliders = () => {
    document.querySelectorAll('[data-service-slider]').forEach((slider) => {
        const track = slider.querySelector('[data-service-track]');
        const panels = [...slider.querySelectorAll('[data-service-panel]')];
        const filters = [...slider.querySelectorAll('[data-service-filter]')];
        if (!track || !panels.length) return;

        let activePanel = panels.find((panel) => panel.classList.contains('is-active')) || panels[0];
        let activeFilter = 'all';
        const matchingPanels = () => panels.filter((panel) => activeFilter === 'all' || panel.dataset.category === activeFilter);
        const visiblePanels = () => matchingPanels().filter((panel) => !panel.hidden);

        const activate = (panel, shouldScroll = false) => {
            if (!panel || panel.hidden) return;
            activePanel = panel;
            panels.forEach((item) => item.classList.toggle('is-active', item === panel));
            if (shouldScroll) centerPanel(panel, scrollBehavior());
        };

        const centerPanel = (panel, behavior) => {
            const trackRect = track.getBoundingClientRect();
            const panelRect = panel.getBoundingClientRect();
            const left = track.scrollLeft + panelRect.left - trackRect.left + panelRect.width / 2 - track.clientWidth / 2;
            track.scrollTo({left, behavior});
        };

        let framePending = false;
        const syncActive = () => {
            framePending = false;
            const visible = visiblePanels();
            if (!visible.length) return;
            const trackRect = track.getBoundingClientRect();
            const center = trackRect.left + track.clientWidth / 2;
            const closest = visible.reduce((best, panel) => {
                const rect = panel.getBoundingClientRect();
                const bestRect = best.getBoundingClientRect();
                return Math.abs(rect.left + rect.width / 2 - center) < Math.abs(bestRect.left + bestRect.width / 2 - center) ? panel : best;
            }, visible[0]);
            activate(closest);
        };

        const setFilter = (filter, shouldScroll = true) => {
            activeFilter = filter;
            filters.forEach((button) => {
                const selected = button.dataset.serviceFilter === filter;
                button.classList.toggle('is-active', selected);
                button.setAttribute('aria-pressed', String(selected));
            });
            panels.forEach((panel) => {
                panel.hidden = filter !== 'all' && panel.dataset.category !== filter;
            });
            const firstVisible = visiblePanels()[0];
            activate(firstVisible);
            if (shouldScroll && firstVisible) centerPanel(firstVisible, scrollBehavior());
        };

        filters.forEach((button) => {
            button.addEventListener('click', () => setFilter(button.dataset.serviceFilter || 'all'));
        });
        slider.querySelector('[data-service-prev]')?.addEventListener('click', () => {
            const visible = visiblePanels();
            const currentIndex = visible.indexOf(activePanel);
            activate(visible[(currentIndex - 1 + visible.length) % visible.length], true);
        });
        slider.querySelector('[data-service-next]')?.addEventListener('click', () => {
            const visible = visiblePanels();
            const currentIndex = visible.indexOf(activePanel);
            activate(visible[(currentIndex + 1) % visible.length], true);
        });
        panels.forEach((panel) => {
            panel.addEventListener('focusin', () => activate(panel, true));
        });

        const initialPanel = activePanel;
        setFilter(activeFilter, false);
        activate(initialPanel);
        track.addEventListener('scroll', () => {
            if (framePending) return;
            framePending = true;
            requestAnimationFrame(syncActive);
        }, {passive: true});
        window.addEventListener('resize', syncActive, {passive: true});
        centerPanel(activePanel, 'auto');
    });
};

onReady(() => {
    try {
        mountArrivals();
    } catch (error) {
        document.documentElement.classList.remove('js');
        console.error(error);
    }

    mountOfferCarousels();
    mountServiceSliders();

    // Navigation: a full-height index on small screens.
    const navToggle = document.querySelector('[data-nav-toggle]');
    const navMenu = document.querySelector('[data-nav-menu]');
    if (navToggle && navMenu) {
        const setMenuOpen = (open) => {
            navToggle.setAttribute('aria-expanded', String(open));
            navMenu.classList.toggle('hidden', !open);
            document.documentElement.classList.toggle('menu-open', open);
            navToggle.querySelector('[data-nav-open]')?.classList.toggle('hidden', open);
            navToggle.querySelector('[data-nav-close]')?.classList.toggle('hidden', !open);
        };
        navToggle.addEventListener('click', () => setMenuOpen(navToggle.getAttribute('aria-expanded') !== 'true'));
        const header = navToggle.closest('header');
        header.addEventListener('focusout', (event) => {
            if (event.relatedTarget && !header.contains(event.relatedTarget)) setMenuOpen(false);
        });
        header.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape' || navToggle.getAttribute('aria-expanded') !== 'true') return;
            setMenuOpen(false);
            navToggle.focus();
        });
        matchMedia('(min-width: 900px)').addEventListener('change', () => setMenuOpen(false));
    }

    // Prevent double submits and show a busy label on submit buttons.
    document.querySelectorAll('form[data-loading-form]').forEach((form) => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('[data-loading-text]');
            if (!button) return;
            button.disabled = true;
            button.setAttribute('aria-busy', 'true');
            const label = button.querySelector('[data-button-label]') || button;
            label.textContent = button.dataset.loadingText;
        });
    });

    const openHashedDisclosure = () => {
        const id = decodeURIComponent(location.hash.replace(/^#/, ''));
        const details = id ? document.getElementById(id) : null;
        if (details instanceof HTMLDetailsElement) details.open = true;
    };
    openHashedDisclosure();
    window.addEventListener('hashchange', openHashedDisclosure);

    const gallery = document.querySelector('[data-case-gallery]');
    const dialog = gallery?.querySelector('dialog');
    if (dialog && typeof dialog.showModal === 'function') {
        gallery.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', (event) => {
                if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
                event.preventDefault();
                const image = dialog.querySelector('img');
                image.src = link.href;
                image.alt = link.getAttribute('aria-label').replace(/^Enlarge /, '');
                dialog.showModal();
            });
        });
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) dialog.close();
        });
    }

    mountContours();
    mountResolve();

    if (mountDirector()) return;

    // Without the stage, the header still follows the ground beneath it.
    const header = document.querySelector('.studio-header');
    const palettes = [...document.querySelectorAll('[data-palette]')];
    if (!header || !palettes.length) return;
    let queued = false;
    const tone = () => {
        queued = false;
        const probe = header.getBoundingClientRect().bottom + 2;
        let ink = document.body.dataset.paletteDefault === 'ink';
        for (const el of palettes) {
            const r = el.getBoundingClientRect();
            if (r.top <= probe && r.bottom > probe) ink = el.dataset.palette === 'ink';
        }
        header.classList.toggle('header-ink', ink);
    };
    tone();
    window.addEventListener('scroll', () => {
        if (queued) return;
        queued = true;
        requestAnimationFrame(tone);
    }, {passive: true});
});
