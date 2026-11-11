// Storefront interactions: mobile navigation, product gallery, copy buttons.

document.addEventListener('DOMContentLoaded', () => {
    // Mobile navigation
    const toggle = document.querySelector('[data-nav-toggle]');
    const menu = document.querySelector('[data-nav-menu]');
    if (toggle && menu) {
        toggle.addEventListener('click', () => {
            const open = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!open));
            menu.classList.toggle('hidden', open);
        });
    }

    // Product gallery: thumbnails swap the main image; the main image opens a lightbox.
    document.querySelectorAll('[data-gallery]').forEach((gallery) => {
        const main = gallery.querySelector('[data-gallery-main]');
        const thumbs = gallery.querySelectorAll('[data-gallery-thumb]');
        thumbs.forEach((thumb) => {
            thumb.addEventListener('click', () => {
                main.src = thumb.dataset.src;
                main.dataset.full = thumb.dataset.full;
                main.alt = thumb.dataset.alt || '';
                thumbs.forEach((t) => t.setAttribute('aria-current', 'false'));
                thumb.setAttribute('aria-current', 'true');
            });
        });

        const dialog = document.querySelector('[data-lightbox]');
        if (main && dialog && typeof dialog.showModal === 'function') {
            const image = dialog.querySelector('img');
            main.closest('button')?.addEventListener('click', () => {
                image.src = main.dataset.full || main.src;
                image.alt = main.alt;
                dialog.showModal();
            });
            dialog.addEventListener('click', (event) => {
                if (event.target === dialog || event.target.closest('[data-lightbox-close]')) {
                    dialog.close();
                }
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
