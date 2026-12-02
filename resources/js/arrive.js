// Scroll arrivals. Each heading, row and plate eases in as it crosses the
// viewport: lines rise out of a mask, rows lift, images unclip. The motion
// tracks the scroll and still settles if the visitor flicks past.

const SKIP = '.lane, .exhibit, .journal-entry, .method-track, .reason-list, .proof, .disclosure, .mobile-index';

const ease = (t) => 1 - (1 - Math.min(1, Math.max(0, t))) ** 4;
const clamp = (v, a, b) => Math.min(b, Math.max(a, v));

function progress(el) {
    const top = el.getBoundingClientRect().top;
    return clamp((innerHeight - top) / (innerHeight * 0.48), 0, 1);
}

function piecesOf(el) {
    const pieces = [];
    const pushText = (text) => {
        text.split(/(\n+)/).forEach((part) => {
            if (!part) return;
            if (part.includes('\n')) {
                pieces.push({break: true});
                return;
            }
            part.split(/(\s+)/).forEach((word) => {
                if (!word || /^\s+$/.test(word)) return;
                const span = document.createElement('span');
                span.className = 'ln-word';
                span.textContent = word;
                pieces.push({node: span});
            });
        });
    };
    for (const node of [...el.childNodes]) {
        if (node.nodeType === 3) pushText(node.textContent);
        else if (node.nodeType === 1) {
            if (node.tagName === 'BR') pieces.push({break: true});
            else {
                const span = document.createElement('span');
                span.className = 'ln-word';
                span.appendChild(node.cloneNode(true));
                pieces.push({node: span});
            }
        }
    }
    return pieces;
}

function presetLines(el) {
    const kids = [...el.childNodes].filter((node) => !(node.nodeType === 3 && !node.textContent.trim()));
    if (!kids.length || kids.some((node) => node.nodeType !== 1)) return null;
    const lined = kids.every((node) => node.classList?.contains('origin-line') || (el.classList.contains('room-title') && node.tagName === 'SPAN'));
    if (!lined) return null;
    return kids.map((span) => {
        span.classList.add('ln-line');
        const inner = document.createElement('span');
        inner.className = 'ln-inner';
        while (span.firstChild) inner.appendChild(span.firstChild);
        span.appendChild(inner);
        inner.style.transform = 'translate3d(0, 112%, 0)';
        return inner;
    });
}

function measureLines(el) {
    const pieces = piecesOf(el);
    if (!pieces.length) return [];
    el.replaceChildren();
    const words = [];
    pieces.forEach((piece) => {
        if (piece.break) words.push(null);
        else {
            el.appendChild(piece.node);
            el.appendChild(document.createTextNode(' '));
            words.push(piece.node);
        }
    });
    const groups = [];
    let current = [];
    let lastTop = null;
    words.forEach((word) => {
        if (!word) {
            if (current.length) groups.push(current);
            current = [];
            lastTop = null;
            return;
        }
        const top = word.offsetTop;
        if (lastTop != null && Math.abs(top - lastTop) > 3) {
            groups.push(current);
            current = [];
        }
        lastTop = top;
        current.push(word);
    });
    if (current.length) groups.push(current);
    el.replaceChildren();
    return groups.map((group) => {
        const line = document.createElement('span');
        line.className = 'ln-line';
        const inner = document.createElement('span');
        inner.className = 'ln-inner';
        group.forEach((word, index) => {
            const glue = /^[.,:;!?…]+$/.test(word.textContent.trim());
            if (index && !glue) inner.appendChild(document.createTextNode(' '));
            while (word.firstChild) inner.appendChild(word.firstChild);
        });
        inner.style.transform = 'translate3d(0, 112%, 0)';
        line.appendChild(inner);
        el.appendChild(line);
        return inner;
    });
}

function splitTitle(el) {
    if (!el.dataset.source) el.dataset.source = el.innerHTML;
    else el.innerHTML = el.dataset.source;
    const lines = presetLines(el) || measureLines(el);
    el.style.opacity = '1';
    return lines;
}

function siblingDelay(items) {
    const groups = new Map();
    items.forEach((item) => {
        const key = item.el.parentElement;
        if (!groups.has(key)) groups.set(key, []);
        groups.get(key).push(item);
    });
    groups.forEach((group) => {
        const tops = group.map((item) => item.el.offsetTop);
        const band = Math.min(...tops);
        let column = 0;
        group.forEach((item) => {
            if (Math.abs(item.el.offsetTop - band) < 28) {
                item.delay = column * 0.1;
                column += 1;
            } else item.delay = 0;
        });
    });
}

export function mountArrivals() {
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const root = document.querySelector('main');
    if (!root) return;
    if (reduced.matches) {
        document.documentElement.classList.remove('js');
        return;
    }

    const titleEls = [...root.querySelectorAll('h1, h2, h3, .statement-text')].filter((el) => !el.classList.contains('eyebrow') && !el.closest(SKIP));
    const riseEls = [...root.querySelectorAll([
        '.scene .eyebrow',
        '.room-lead',
        '.origin-brief',
        '.works-note',
        '.founder-intro',
        '.founder-role',
        '.close-brief',
        '.prose-lamlab > p',
        '.prose-lamlab > ul',
        '.prose-lamlab > ol',
        '.prose-lamlab > blockquote',
        '.lane',
        '.cut-list > li',
        '.method-track > li',
        '.register-list > div',
        '.reason-list > li',
        '.proof',
        '.exhibit',
        '.journal-entry',
        '.disclosure',
    ].join(','))];
    const clipEls = [...root.querySelectorAll('.founder-plate img, .founder-plate canvas, .exhibit-plate img, .exhibit-plate canvas, .journal-plate img, .journal-plate canvas, .article-field')];
    const numerals = [...root.querySelectorAll('.index-numeral')];

    const titles = titleEls.map((el) => ({el, lines: splitTitle(el), clock: 0}));
    const rises = riseEls.filter((el) => !el.closest('.disclosure-a, .mobile-index')).map((el) => ({el, clock: 0, delay: 0}));
    const clips = clipEls.map((el) => ({el, clock: 0}));
    siblingDelay(rises);

    let last = 0;
    let frame = 0;
    let timer = 0;
    const follow = (item, target, dt) => {
        const k = 1 - Math.exp(-dt / 460);
        item.clock += (target - item.clock) * k;
        return Math.abs(item.clock - target) > 0.004;
    };

    const tick = (now) => {
        frame = 0;
        const dt = last ? Math.min(48, now - last) : 16;
        last = now;
        let moving = false;

        for (const group of titles) {
            const step = group.lines.length > 5 ? 0.065 : 0.11;
            moving = follow(group, progress(group.el), dt) || moving;
            group.lines.forEach((inner, index) => {
                const shown = ease(clamp((group.clock - index * step) / 0.4, 0, 1));
                inner.style.transform = `translate3d(0, ${(1 - shown) * 112}%, 0)`;
                inner.querySelectorAll('em').forEach((em) => {
                    em.style.setProperty('--mark', String(clamp((shown - 0.62) / 0.38, 0, 1)));
                });
            });
        }

        for (const item of rises) {
            const target = clamp(progress(item.el) - item.delay, 0, 1);
            moving = follow(item, target, dt) || moving;
            const shown = ease(item.clock);
            item.el.style.opacity = String(shown);
            item.el.style.transform = `translate3d(0, ${(1 - shown) * 2.15}rem, 0)`;
        }

        for (const item of clips) {
            moving = follow(item, progress(item.el), dt) || moving;
            const shown = ease(item.clock);
            item.el.style.clipPath = `inset(${(1 - shown) * 100}% 0 0 0)`;
            item.el.style.transform = `translate3d(0, ${(1 - shown) * 12}%, 0) scale(${1.08 - shown * 0.08})`;
        }

        for (const numeral of numerals) {
            const r = numeral.getBoundingClientRect();
            const shown = clamp((innerHeight - r.top) / (innerHeight * 0.7), 0, 1);
            const shift = (0.5 - r.top / innerHeight) * 22;
            numeral.style.opacity = String(Math.min(1, shown * 1.4));
            numeral.style.transform = `translate3d(0, ${shift}px, 0)`;
        }

        if (moving) request();
    };

    const request = () => {
        if (frame) return;
        frame = requestAnimationFrame(tick);
        // Embedded previews sometimes never fire animation frames. A short
        // timer keeps the entrance moving, and cancels itself when the frame ran.
        clearTimeout(timer);
        timer = setTimeout(() => {
            if (!frame) return;
            cancelAnimationFrame(frame);
            tick(performance.now());
        }, 72);
    };

    let width = innerWidth;
    window.addEventListener('resize', () => {
        if (Math.abs(innerWidth - width) < 8) return;
        width = innerWidth;
        titles.forEach((group) => {
            const clock = group.clock;
            group.lines = splitTitle(group.el);
            group.clock = clock;
        });
        siblingDelay(rises);
        last = 0;
        request();
    });
    window.addEventListener('scroll', request, {passive: true});
    reduced.addEventListener('change', () => {
        if (!reduced.matches) return;
        document.documentElement.classList.remove('js');
        titles.forEach((group) => group.lines.forEach((inner) => { inner.style.transform = 'none'; }));
        rises.forEach((item) => { item.el.style.opacity = ''; item.el.style.transform = ''; });
        clips.forEach((item) => { item.el.style.clipPath = ''; item.el.style.transform = ''; });
    });
    request();
}
