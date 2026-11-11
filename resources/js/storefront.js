// Storefront interactions. Everything degrades gracefully without JavaScript.

const onReady = (fn) => (document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', fn) : fn());

onReady(() => {
    // Mobile navigation
    const navToggle = document.querySelector('[data-nav-toggle]');
    const navMenu = document.querySelector('[data-nav-menu]');
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            const open = navToggle.getAttribute('aria-expanded') !== 'true';
            navToggle.setAttribute('aria-expanded', String(open));
            navMenu.classList.toggle('hidden', !open);
            navToggle.querySelector('[data-nav-open]')?.classList.toggle('hidden', open);
            navToggle.querySelector('[data-nav-close]')?.classList.toggle('hidden', !open);
        });
    }

    // Dropdowns (header "Products" menu)
    const dropdowns = [...document.querySelectorAll('[data-dropdown]')];
    const closeDropdown = (dropdown, focusTrigger = false) => {
        const trigger = dropdown.querySelector('[data-dropdown-trigger]');
        dropdown.querySelector('[data-dropdown-menu]').hidden = true;
        trigger.setAttribute('aria-expanded', 'false');
        trigger.querySelector('svg')?.classList.remove('rotate-180');
        if (focusTrigger) trigger.focus();
    };
    dropdowns.forEach((dropdown) => {
        const trigger = dropdown.querySelector('[data-dropdown-trigger]');
        const menu = dropdown.querySelector('[data-dropdown-menu]');
        trigger.addEventListener('click', (event) => {
            event.stopPropagation();
            const open = menu.hidden;
            dropdowns.forEach((other) => other !== dropdown && closeDropdown(other));
            menu.hidden = !open;
            trigger.setAttribute('aria-expanded', String(open));
            trigger.querySelector('svg')?.classList.toggle('rotate-180', open);
            if (open) menu.querySelector('a')?.focus({ preventScroll: true });
        });
        dropdown.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !menu.hidden) closeDropdown(dropdown, true);
        });
        dropdown.addEventListener('focusout', (event) => {
            if (!dropdown.contains(event.relatedTarget)) closeDropdown(dropdown);
        });
    });
    document.addEventListener('click', (event) => {
        dropdowns.forEach((dropdown) => !dropdown.contains(event.target) && closeDropdown(dropdown));
    });

    // Catalogue filter panel on small screens
    const filterToggle = document.querySelector('[data-filter-toggle]');
    const filterPanel = document.querySelector('[data-filter-panel]');
    if (filterToggle && filterPanel) {
        filterToggle.addEventListener('click', () => {
            const open = filterToggle.getAttribute('aria-expanded') !== 'true';
            filterToggle.setAttribute('aria-expanded', String(open));
            filterPanel.classList.toggle('hidden', !open);
        });
    }

    // Prevent double submits and show a loading label on submit buttons.
    document.querySelectorAll('form[data-loading-form]').forEach((form) => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('[data-loading-text]');
            if (!button) return;
            button.disabled = true;
            button.setAttribute('aria-busy', 'true');
            button.textContent = button.dataset.loadingText;
        });
    });

    // Product gallery: thumbnails swap the main image; the main image opens a lightbox.
    document.querySelectorAll('[data-gallery]').forEach((gallery) => {
        const main = gallery.querySelector('[data-gallery-main]');
        const thumbs = gallery.querySelectorAll('[data-gallery-thumb]');
        thumbs.forEach((thumb) => {
            thumb.addEventListener('click', () => {
                main.src = thumb.dataset.src;
                main.dataset.full = thumb.dataset.full;
                main.alt = thumb.dataset.alt || main.alt;
                thumbs.forEach((t) => t.setAttribute('aria-current', 'false'));
                thumb.setAttribute('aria-current', 'true');
            });
        });

        const dialog = gallery.querySelector('[data-lightbox]');
        if (main && dialog && typeof dialog.showModal === 'function') {
            const image = dialog.querySelector('img');
            main.closest('button')?.addEventListener('click', () => {
                image.src = main.dataset.full || main.src;
                image.alt = main.alt;
                dialog.showModal();
            });
            dialog.addEventListener('click', (event) => {
                if (event.target === dialog || event.target.closest('[data-lightbox-close]')) dialog.close();
            });
        }
    });

    // Copy-to-clipboard buttons (license keys)
    document.querySelectorAll('[data-copy]').forEach((button) => {
        button.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(button.dataset.copy);
                const label = button.textContent;
                button.textContent = 'Copied';
                setTimeout(() => { button.textContent = label; }, 1500);
            } catch {
                // Clipboard access denied; the value is still visible to copy manually.
            }
        });
    });
});
