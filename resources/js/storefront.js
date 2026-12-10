import {mountStudioAssistant} from './studio-assistant.js';
// Storefront interactions. Everything degrades gracefully without JavaScript.
import {mountDirector} from './director.js';
import {mountContours, mountResolve} from './graphics.js';
import {mountArrivals} from './arrive.js';

const onReady = (fn) => (document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', fn) : fn());

const scrollBehavior = () => (matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth');

function mountStageAndVideo() {
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const preference = () => !reduced.matches && localStorage.getItem('lamlab:motion') !== 'off';
    let motionOn = preference();
    const stage = mountDirector(motionOn);
    const video = navigator.connection?.saveData ? null : document.querySelector('[data-hero-video]');
    if (!stage && !video) return;

    let visible = false;
    const syncVideo = () => {
        if (!video) return;
        if (motionOn && visible && !document.hidden) {
            if (!video.hasAttribute('src')) video.src = video.dataset.heroVideo;
            video.play().catch(() => {});
        } else {
            video.pause();
        }
    };
    if (video) {
        new IntersectionObserver(([entry]) => {
            visible = entry.isIntersecting;
            syncVideo();
        }).observe(video);
        document.addEventListener('visibilitychange', syncVideo);
    }

    const toggles = [...document.querySelectorAll('[data-motion-toggle]')];
    const syncToggles = () => {
        toggles.forEach((button) => {
            button.hidden = reduced.matches;
            button.setAttribute('aria-pressed', String(!motionOn));
            button.setAttribute('aria-label', motionOn ? 'Pause motion' : 'Play motion');
            const label = button.querySelector('[data-motion-label]');
            if (label) label.textContent = motionOn ? 'Motion on' : 'Motion off';
        });
    };
    const updateMotion = () => {
        motionOn = preference();
        stage?.setMotion(motionOn);
        syncVideo();
        syncToggles();
    };
    toggles.forEach((button) => button.addEventListener('click', () => {
        localStorage.setItem('lamlab:motion', motionOn ? 'off' : 'on');
        updateMotion();
    }));
    reduced.addEventListener('change', updateMotion);
    syncToggles();
    return stage;
}

function mountGallery(gallery) {
    const track = gallery.querySelector('[data-gallery-track]');
    const slides = [...track.querySelectorAll('[data-gallery-slide]')];
    const filters = [...gallery.querySelectorAll('[data-gallery-filter]')];
    const previous = gallery.querySelector('[data-gallery-prev]');
    const next = gallery.querySelector('[data-gallery-next]');
    const position = gallery.querySelector('[data-gallery-position]');
    let visible = slides;
    let active = slides.find(slide => slide.classList.contains('is-active')) || slides[0];

    function select(slide) {
        active = slide;
        const index = visible.indexOf(slide);
        for (const item of slides) {
            item.classList.toggle('is-active', item === slide);
            item.inert = item !== slide;
            if (item !== slide) item.querySelector('video')?.pause();
        }
        position.textContent = [index + 1, visible.length].map(n => String(n).padStart(2, '0')).join(' / ');
        gallery.style.setProperty('--gallery-progress', (index + 1) / visible.length);
        previous.disabled = next.disabled = visible.length < 2;
    }

    function go(slide, behavior = scrollBehavior()) {
        select(slide);
        track.scrollTo({left: slide.offsetLeft, behavior});
    }

    function step(direction) {
        go(visible[(visible.indexOf(active) + direction + visible.length) % visible.length]);
    }

    previous.addEventListener('click', () => step(-1));
    next.addEventListener('click', () => step(1));
    for (const button of filters) {
        button.addEventListener('click', () => {
            for (const filter of filters) filter.setAttribute('aria-pressed', String(filter === button));
            const category = button.dataset.offerFilter ?? button.dataset.serviceFilter;
            visible = slides.filter(slide => category === 'all' || slide.dataset.category === category);
            for (const slide of slides) slide.hidden = !visible.includes(slide);
            go(visible[0], 'instant');
        });
    }

    // Native scroll snapping handles touch and trackpads. Update the controls when it settles.
    let settle;
    track.addEventListener('scroll', () => {
        clearTimeout(settle);
        settle = setTimeout(() => {
            const nearest = visible.reduce((best, slide) =>
                Math.abs(slide.offsetLeft - track.scrollLeft) < Math.abs(best.offsetLeft - track.scrollLeft) ? slide : best);
            if (nearest !== active) select(nearest);
        }, 120);
    }, {passive: true});
    new ResizeObserver(() => go(active, 'instant')).observe(track);
    gallery.dataset.ready = '';
    go(active, 'instant');
}

function mountWriteSlide(link) {
    const thumb = link.querySelector('.write-slide-thumb');
    const field = document.querySelector(link.hash);
    const focusField = () => field.focus();
    let startX = null;
    let travel = 0;

    link.addEventListener('dragstart', event => event.preventDefault());
    link.addEventListener('click', event => {
        event.preventDefault();
        focusField();
    });
    link.addEventListener('pointerdown', event => {
        if (!event.isPrimary || event.button !== 0) return;
        startX = event.clientX;
        travel = link.clientWidth - thumb.offsetWidth - 8;
        link.setPointerCapture(event.pointerId);
    });
    link.addEventListener('pointermove', event => {
        if (startX === null || !event.isPrimary) return;
        const distance = Math.max(0, Math.min(travel, event.clientX - startX));
        link.style.setProperty('--slide-distance', distance + 'px');
    });
    link.addEventListener('pointerup', event => {
        if (startX !== null && event.isPrimary && event.clientX - startX >= travel * .8) focusField();
    });
    link.addEventListener('lostpointercapture', () => {
        startX = null;
        link.style.removeProperty('--slide-distance');
    });
}

onReady(() => {
    mountStudioAssistant();
    document.querySelectorAll('[data-write-slide]').forEach(mountWriteSlide);
    try {
        mountArrivals();
    } catch (error) {
        document.documentElement.classList.remove('js');
        console.error(error);
    }

    document.querySelectorAll('[data-gallery]').forEach(mountGallery);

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

    if (mountStageAndVideo()) return;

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
