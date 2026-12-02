// Storefront interactions. Everything degrades gracefully without JavaScript.
import {mountDirector} from './director.js';
import {mountContours, mountResolve} from './graphics.js';
import {mountArrivals} from './arrive.js';

const onReady = (fn) => (document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', fn) : fn());

onReady(() => {
    try {
        mountArrivals();
    } catch (error) {
        document.documentElement.classList.remove('js');
        console.error(error);
    }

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

    const director = mountDirector();
    if (director) {
        document.querySelectorAll('[data-stage-controls]').forEach((controls) => { controls.hidden = false; });
        return;
    }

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
