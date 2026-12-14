export function mountHeroInput() {
    const hero = document.querySelector('[data-hero-track]');
    if (!hero) return;
    const toggle = hero.querySelector('[data-hero-lock]');
    const mobile = matchMedia('(width < 992px) and (pointer: coarse)');
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    let available = false;

    function lock(enabled) {
        if (enabled) window.scrollTo({top: hero.offsetTop, behavior: 'instant'});
        hero.classList.toggle('hero-locked', enabled);
        document.documentElement.classList.toggle('hero-scroll-lock', enabled);
        toggle.setAttribute('aria-pressed', String(enabled));
        toggle.firstChild.textContent = enabled ? 'Back to scroll ' : 'Tap to lock ';
    }

    function sync() {
        toggle.hidden = !available || !mobile.matches || reduced.matches;
        if (toggle.hidden) lock(false);
    }

    hero.addEventListener('threadready', () => {
        available = true;
        sync();
    });
    hero.addEventListener('threadunavailable', () => {
        available = false;
        sync();
    });
    toggle.addEventListener('click', () => lock(toggle.getAttribute('aria-pressed') === 'false'));
    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || !hero.classList.contains('hero-locked')) return;
        lock(false);
        toggle.focus({preventScroll: true});
    });
    document.querySelector('[data-nav-toggle]')?.addEventListener('click', () => lock(false));
    hero.querySelector('.origin-scroll').addEventListener('click', () => lock(false));
    mobile.addEventListener('change', sync);
    reduced.addEventListener('change', sync);
    window.addEventListener('pagehide', () => lock(false));
}

export function mountStudioFans() {
    for (const fan of document.querySelectorAll('[data-studio-fan]')) {
        const cards = [...fan.querySelectorAll('.fan-card')];
        const last = cards.length - 1;
        const center = last / 2;

        function select(index) {
            for (const [position, card] of cards.entries()) {
                const distance = Math.abs(position - index);
                const taper = 1 - Math.abs(position - center) / center;
                const side = Math.sign(position - index);
                const inactive = index < 0;
                const selected = position === index;
                const shift = 8 * taper * (1 + .2 * Math.max(0, 3 - distance));
                card.style.setProperty('--fan-shift', inactive ? 0 : selected ? 0 : side * shift);
                card.style.setProperty('--fan-lift', inactive ? 0 : selected ? -2.5 : side < 0 ? 1 : position === last ? -1 : 0);
                card.style.setProperty('--fan-turn', inactive ? '0deg' : 3 * side / (distance + 1) + 'deg');
                card.style.setProperty('--fan-hover-scale', selected ? 1.08 : 1);
                card.classList.toggle('fan-selected', selected);
            }
        }

        cards.forEach((card, index) => {
            card.addEventListener('pointerenter', (event) => {
                if (event.pointerType === 'mouse') select(index);
            });
            card.addEventListener('focusin', () => select(index));
        });
        fan.addEventListener('pointerleave', () => select(-1));
        fan.addEventListener('focusout', (event) => {
            if (!fan.contains(event.relatedTarget)) select(-1);
        });

        if (!('IntersectionObserver' in window)) continue;
        const observer = new IntersectionObserver(([entry]) => {
            if (!entry.isIntersecting) return;
            fan.classList.add('fan-in-view');
            observer.disconnect();
        }, {rootMargin: '0px 0px -10% 0px'});
        observer.observe(fan);
    }
}

export function mountProcessMap() {
    const map = document.querySelector('[data-process-map]');
    if (!map) return;

    const stages = [...map.querySelectorAll('[data-process-stage]')];
    const rows = [...map.querySelectorAll('[data-process-pick]')];
    const name = map.querySelector('[data-process-name]');
    const controls = map.querySelector('[data-process-controls]');
    let active = 0;

    function show(index) {
        active = (index + stages.length) % stages.length;
        stages.forEach((stage, position) => { stage.hidden = position !== active; });
        rows.forEach((row, position) => {
            if (position === active) row.setAttribute('aria-current', 'step');
            else row.removeAttribute('aria-current');
        });
        name.textContent = stages[active].dataset.processStage;
        map.style.setProperty('--course-offset', -100 * active / stages.length);
    }

    const previous = controls.querySelector('[data-process-prev]');
    const next = controls.querySelector('[data-process-next]');
    previous.addEventListener('click', () => show(active - 1));
    next.addEventListener('click', () => show(active + 1));
    controls.hidden = stages.length < 2;

    for (const [index, row] of rows.entries()) {
        row.href = '#process-heading';
        row.addEventListener('click', (event) => {
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            show(index);
            const heading = stages[active].querySelector('h3');
            heading.setAttribute('tabindex', '-1');
            heading.focus({preventScroll: true});
            map.scrollIntoView();
        });
    }
    map.classList.add('process-ready');
    show(0);
}
