// Directs the stage from the page. Sections declare a form with data-scene and
// optional data-scene-place / -turn / -shape / -tone (with -sm variants under
// 768px). Elements marked data-anchor inside a scene route bus lanes and pinch
// points. Elements marked data-palette tell the threads which ground they are
// drawn on, so a line changes ink exactly at a section edge.

import {createRenderer, DEFAULTS, FORMS, rotation} from './stage.js';

const STORE = 'lamlab:stage';
const MOTION = 'lamlab:motion';

function ease(x) {
    const t = Math.min(1, Math.max(0, x));
    return t * t * (3 - 2 * t);
}

function readList(el, key, fallback, small) {
    const raw = (small && el.dataset[key + 'Sm']) || el.dataset[key];
    if (!raw) return fallback.slice();
    const values = raw.trim().split(/\s+/).map(Number);
    return fallback.map((value, index) => (Number.isFinite(values[index]) ? values[index] : value));
}

export function mountDirector() {
    const elements = [...document.querySelectorAll('[data-scene]')];
    if (!elements.length || !('WebGLRenderingContext' in window) || navigator.connection?.saveData) return null;

    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const finePointer = matchMedia('(pointer: fine)');
    const header = document.querySelector('.studio-header');
    const toggles = [...document.querySelectorAll('[data-motion-toggle]')];
    let small = innerWidth < 768;

    const back = document.createElement('canvas');
    back.className = 'stage-canvas stage-back';
    back.setAttribute('aria-hidden', 'true');
    document.body.prepend(back);
    const wantsFront = elements.some((el) => el.dataset.sceneFront != null);
    const front = wantsFront ? document.createElement('canvas') : null;
    if (front) {
        front.className = 'stage-canvas stage-front';
        front.setAttribute('aria-hidden', 'true');
        document.body.append(front);
    }

    const size = small ? {threads: 44, samples: 300, packets: 70} : {threads: 64, samples: 520, packets: 140};
    const backRenderer = createRenderer(back, size);
    const frontRenderer = front ? createRenderer(front, size) : null;
    if (!backRenderer) {
        back.remove();
        front?.remove();
        return null;
    }
    document.documentElement.classList.add('stage-on');

    let ratio = Math.min(devicePixelRatio || 1, small ? 1.5 : 1.75);
    const resizeCanvases = () => {
        backRenderer.resize(ratio);
        frontRenderer?.resize(ratio);
    };
    resizeCanvases();

    const parse = (el) => {
        const form = el.dataset.scene in FORMS ? el.dataset.scene : 'spine';
        const base = DEFAULTS[form];
        const frontValue = small && el.dataset.sceneFrontSm === 'off' ? null : el.dataset.sceneFront;
        return {
            el,
            form,
            id: FORMS[form],
            place: readList(el, 'scenePlace', base.place, small),
            turn: readList(el, 'sceneTurn', base.turn, small),
            shape: readList(el, 'sceneShape', base.shape, small),
            tone: readList(el, 'sceneTone', base.tone, small),
            cut: readList(el, 'sceneCut', [0, 0], small),
            front: frontValue != null ? Number(frontValue) : null,
            anchors: [...el.querySelectorAll('[data-anchor]')],
            hover: -1,
            explode: null,
            explodeTarget: null,
            dissolve: 0,
            dissolveTarget: 0,
            converge: null,
            convergeTarget: null,
            rect: null,
        };
    };
    let scenes = elements.map(parse);
    const palettes = [...document.querySelectorAll('[data-palette]')];
    const defaultInk = document.body.dataset.paletteDefault === 'ink' ? 1 : 0;

    let motionOn = !reduced.matches && localStorage.getItem(MOTION) !== 'off';
    const pointer = {x: 0, y: 0, tx: 0, ty: 0};
    let time = 0;
    let intro = null;
    try {
        const saved = JSON.parse(sessionStorage.getItem(STORE) || 'null');
        if (saved && Date.now() - saved.at < 15 * 60 * 1000) {
            time = saved.time || 0;
            if (!reduced.matches) intro = {from: saved, start: null};
        }
    } catch {
        // Session storage can be unavailable; the stage simply starts fresh.
    }

    const syncToggles = () => {
        toggles.forEach((button) => {
            button.hidden = reduced.matches;
            button.setAttribute('aria-pressed', String(!motionOn));
            button.setAttribute('aria-label', motionOn ? 'Pause motion' : 'Play motion');
            const label = button.querySelector('[data-motion-label]');
            if (label) label.textContent = motionOn ? 'Motion on' : 'Motion off';
        });
    };
    syncToggles();

    const anchorPoints = (scene, vw, vh) => {
        const points = [];
        for (const el of scene.anchors) {
            const r = el.getBoundingClientRect();
            if (!r.width && !r.height) continue;
            const mode = el.dataset.anchor;
            const x = mode === 'left' ? r.left : mode === 'right' ? r.right : r.left + r.width / 2;
            const y = mode === 'bottom' ? r.bottom : mode === 'top' ? r.top : r.top + r.height / 2;
            points.push([(x / vw) * 2 - 1, 1 - (y / vh) * 2]);
        }
        if (scene.form === 'pinch') {
            const vertical = scene.shape[0] > 0.5;
            points.sort((a, b) => (vertical ? b[1] - a[1] : a[0] - b[0]));
        }
        return points.slice(0, 8);
    };

    const resolve = (scene, vw, vh) => {
        const anchors = anchorPoints(scene, vw, vh);
        const place = scene.place.slice();
        const shape = scene.shape.slice();
        if (anchors.length) {
            if (scene.form === 'bus') place[1] = anchors.reduce((sum, a) => sum + a[1], 0) / anchors.length;
            else if (scene.form === 'pinch') {
                if (scene.shape[0] > 0.5) place[0] = anchors[0][0];
                else place[1] = anchors[0][1];
            } else if (scene.form === 'spine') shape[0] = anchors[0][0];
            else {
                place[0] = anchors[0][0];
                place[1] = anchors[0][1];
            }
        }
        if (scene.explode != null) place[3] = scene.explode;
        if (scene.converge != null) shape[3] = scene.converge;
        const parallax = finePointer.matches && motionOn ? pointer : {x: 0, y: 0};
        return {
            id: scene.id,
            place,
            turn: [scene.turn[0] + time * scene.turn[3] + parallax.x * 0.14, scene.turn[1] + parallax.y * 0.09, scene.turn[2], 0],
            shape,
            tone: [scene.tone[0], scene.tone[1]],
            hover: scene.hover,
            dissolve: scene.dissolve,
            cut: scene.cut,
            anchors,
            front: scene.front,
        };
    };

    const pack = (r) => {
        const list = new Float32Array(16);
        r.anchors.forEach(([x, y], i) => {
            list[i * 2] = x;
            list[i * 2 + 1] = y;
        });
        return {
            form: r.id,
            place: new Float32Array(r.place),
            rot: rotation(r.turn[0], r.turn[1], r.turn[2]),
            shape: new Float32Array(r.shape),
            extra: new Float32Array([r.tone[0], motionOn ? r.tone[1] : 0, r.hover, r.dissolve]),
            cut: new Float32Array(r.cut),
            anchors: list,
            count: r.anchors.length,
        };
    };

    const choose = (vh) => {
        const focal = vh * 0.48;
        const width = Math.min(vh * 0.72, 620);
        let i = 0;
        for (let n = 0; n < scenes.length; n++) if (scenes[n].rect.top <= focal) i = n;
        const current = scenes[i];
        const next = scenes[i + 1];
        if (next && next.rect.top - focal < width / 2) return [current, next, 0.5 - (next.rect.top - focal) / width];
        if (i > 0 && focal - current.rect.top < width / 2) return [scenes[i - 1], current, 0.5 + (focal - current.rect.top) / width];
        return [current, current, 0];
    };

    const bandData = new Float32Array(32);
    const bands = (cssHeight, ratioY) => {
        let count = 0;
        bandData.fill(0);
        for (const el of palettes) {
            if (count >= 8) break;
            const r = el.getBoundingClientRect();
            if (r.bottom <= 0 || r.top >= cssHeight) continue;
            bandData[count * 4] = (cssHeight - r.bottom) * ratioY;
            bandData[count * 4 + 1] = (cssHeight - r.top) * ratioY;
            bandData[count * 4 + 2] = el.dataset.palette === 'ink' ? 1 : 0;
            count++;
        }
        return count;
    };

    const headerTone = (vh) => {
        if (!header) return;
        const probe = header.getBoundingClientRect().bottom + 2;
        let ink = defaultInk === 1;
        for (const el of palettes) {
            const r = el.getBoundingClientRect();
            if (r.top <= probe && r.bottom > probe) ink = el.dataset.palette === 'ink';
        }
        header.classList.toggle('header-ink', ink);
    };

    let lastResolved = null;
    let frame = 0;
    let last = 0;
    let slow = 0;

    const knotSceneIndex = scenes.findIndex((scene) => scene.el.hasAttribute('data-cycle-knot'));
    const knotStates = ['woven', 'exposed', 'dissolved'];
    let currentKnotState = 'woven';
    let remainingKnotStates = ['exposed', 'dissolved'];
    let knotElapsed = 0;

    function advanceKnot(scene) {
        if (!remainingKnotStates.length) remainingKnotStates = [...knotStates];
        const choices = remainingKnotStates.filter((state) => state !== currentKnotState);
        currentKnotState = choices[Math.floor(Math.random() * choices.length)];
        remainingKnotStates.splice(remainingKnotStates.indexOf(currentKnotState), 1);
        scene.explode ??= scene.place[3];
        scene.explodeTarget = currentKnotState === 'exposed' ? 0.9 : currentKnotState === 'dissolved' ? 0.25 : 0;
        scene.dissolveTarget = currentKnotState === 'dissolved' ? 0.62 : 0;
    }

    const tweening = () => scenes.some((s) => (s.explodeTarget != null && Math.abs((s.explode ?? 0) - s.explodeTarget) > 0.002)
        || Math.abs(s.dissolve - s.dissolveTarget) > 0.002
        || (s.convergeTarget != null && Math.abs((s.converge ?? 0) - s.convergeTarget) > 0.002));

    function tick(now) {
        frame = 0;
        if (document.hidden) return;
        const dt = last ? Math.min(now - last, 64) : 16;
        if (motionOn && last) {
            time += dt / 1000;
            slow = dt > 26 ? slow + 1 : Math.max(0, slow - 1);
            if (slow > 40 && ratio > 1) {
                ratio = Math.max(1, ratio - 0.25);
                slow = 0;
                resizeCanvases();
            }
        }
        last = now;
        const k = reduced.matches ? 1 : 1 - Math.pow(0.001, dt / 1000);
        pointer.x += (pointer.tx - pointer.x) * Math.min(1, k * 2.5);
        pointer.y += (pointer.ty - pointer.y) * Math.min(1, k * 2.5);
        for (const s of scenes) {
            if (s.explodeTarget != null) s.explode = s.explode == null ? s.explodeTarget : s.explode + (s.explodeTarget - s.explode) * Math.min(1, k * 2);
            s.dissolve += (s.dissolveTarget - s.dissolve) * Math.min(1, k * 2);
            if (s.convergeTarget != null) s.converge = s.converge == null ? s.convergeTarget : s.converge + (s.convergeTarget - s.converge) * Math.min(1, k * 2);
        }

        const vw = back.clientWidth || innerWidth;
        const vh = back.clientHeight || innerHeight;
        for (const s of scenes) s.rect = s.el.getBoundingClientRect();
        let [A, B, m] = choose(innerHeight);
        const knot = scenes[knotSceneIndex];
        if (motionOn && knot && knot === (m < 0.5 ? A : B)) {
            knotElapsed += dt;
            if (knotElapsed >= 4000) {
                advanceKnot(knot);
                knotElapsed = 0;
            }
        }
        if (reduced.matches) m = m < 0.5 ? 0 : 1;
        let a = resolve(A, vw, vh);
        let b = B === A ? a : resolve(B, vw, vh);
        let mix = ease(m);
        if (intro) {
            if (intro.start == null) intro.start = now;
            const p = (now - intro.start) / 1300;
            const target = m < 0.5 ? a : b;
            if (p >= 1) {
                intro = null;
            } else {
                a = intro.from;
                b = target;
                mix = ease(p);
            }
        }
        lastResolved = mix < 0.5 ? a : b;
        const live = mix < 0.5 ? A : B;
        if (live.el.dataset.live !== '1') {
            for (const s of scenes) {
                const on = s === live;
                s.el.classList.toggle('scene-live', on);
                s.el.dataset.live = on ? '1' : '0';
            }
        }

        const frontAmount = (a.front != null ? 1 : 0) * (1 - mix) + (b.front != null ? 1 : 0) * mix;
        const splitBase = a.front ?? b.front ?? 0;
        const split = splitBase + (1 - frontAmount) * 3;
        const ratioY = back.height / Math.max(1, back.clientHeight);
        const count = bands(back.clientHeight, ratioY);
        const state = {
            time,
            mix,
            a: pack(a),
            b: pack(b),
            bands: bandData,
            bandCount: count,
            defaultInk,
            side: frontRenderer && frontAmount > 0.001 ? 0 : -1,
            split,
            packets: (a.tone[1] > 0 || b.tone[1] > 0) && motionOn,
        };
        backRenderer.draw(state);
        if (frontRenderer) {
            frontRenderer.draw({...state, side: 1, skip: frontAmount <= 0.001, packets: false});
        }
        headerTone(vh);

        if (motionOn || intro || tweening()) frame = requestAnimationFrame(tick);
    }

    const invalidate = () => {
        if (!frame && !document.hidden) frame = requestAnimationFrame(tick);
    };

    const reparse = () => {
        const wasSmall = small;
        small = innerWidth < 768;
        if (wasSmall !== small) {
            scenes = elements.map((el, i) => Object.assign(parse(el), {
                explodeTarget: scenes[i].explodeTarget,
                explode: scenes[i].explode,
                dissolveTarget: scenes[i].dissolveTarget,
                dissolve: scenes[i].dissolve,
                convergeTarget: scenes[i].convergeTarget,
                converge: scenes[i].converge,
            }));
            bindAnchors();
        }
        resizeCanvases();
        invalidate();
    };

    function bindAnchors() {
        scenes.forEach((scene) => {
            scene.anchors.forEach((el, index) => {
                const target = el.closest('a, button, [tabindex]') || el;
                if (target.dataset.stageBound === String(scenes.indexOf(scene))) return;
                target.dataset.stageBound = String(scenes.indexOf(scene));
                const on = () => { scene.hover = index; invalidate(); };
                const off = () => { if (scene.hover === index) scene.hover = -1; invalidate(); };
                target.addEventListener('pointerenter', on);
                target.addEventListener('pointerleave', off);
                target.addEventListener('focusin', on);
                target.addEventListener('focusout', off);
            });
        });
    }
    bindAnchors();

    document.querySelectorAll('[data-scene-converge]').forEach((el) => {
        const scene = scenes.find((s) => s.el === el) || scenes.find((s) => s.el.contains(el));
        const form = document.querySelector(el.dataset.sceneConverge);
        if (!scene || !form) return;
        const required = [...form.querySelectorAll('[required]')];
        const measure = () => {
            const done = required.filter((field) => field.value && field.checkValidity()).length;
            scene.convergeTarget = required.length ? (done / required.length) * 0.82 : 0;
            if (scene.converge == null || reduced.matches) scene.converge = scene.convergeTarget;
            invalidate();
        };
        form.addEventListener('input', measure);
        form.addEventListener('change', measure);
        form.addEventListener('submit', () => {
            scene.convergeTarget = 1;
            invalidate();
        });
        measure();
    });

    toggles.forEach((button) => button.addEventListener('click', () => {
        motionOn = !motionOn;
        localStorage.setItem(MOTION, motionOn ? 'on' : 'off');
        last = 0;
        syncToggles();
        invalidate();
    }));

    reduced.addEventListener('change', () => {
        motionOn = !reduced.matches && localStorage.getItem(MOTION) !== 'off';
        syncToggles();
        invalidate();
    });

    window.addEventListener('pointermove', (event) => {
        if (!finePointer.matches) return;
        pointer.tx = (event.clientX / innerWidth) * 2 - 1;
        pointer.ty = (event.clientY / innerHeight) * 2 - 1;
        if (!motionOn) return;
        invalidate();
    }, {passive: true});
    window.addEventListener('scroll', invalidate, {passive: true});
    window.addEventListener('resize', reparse);
    new ResizeObserver(invalidate).observe(document.body);
    document.addEventListener('visibilitychange', () => {
        last = 0;
        invalidate();
    });
    back.addEventListener('webglcontextlost', (event) => {
        event.preventDefault();
        cancelAnimationFrame(frame);
        document.documentElement.classList.remove('stage-on');
        back.hidden = true;
        if (front) front.hidden = true;
    });

    window.addEventListener('pagehide', () => {
        if (!lastResolved) return;
        try {
            sessionStorage.setItem(STORE, JSON.stringify({...lastResolved, time, at: Date.now()}));
        } catch {
            // Ignore storage failures.
        }
    });
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            last = 0;
            invalidate();
        }
    });

    invalidate();
    return {invalidate};
}
