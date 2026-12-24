/**
 * LAMLAB — INTELLIGENCE IN MOTION
 * Unified Visual Storytelling & Interactive Simulation Engine
 */

const isMotionAllowed = () =>
    !window.matchMedia('(prefers-reduced-motion: reduce)').matches &&
    !document.documentElement.classList.contains('motion-off');

function mountTransformationStages() {
    document.querySelectorAll('[data-transform-stage]').forEach((stage) => {
        const buttons = [...stage.querySelectorAll('[data-transform-mode]')];
        const panels = [...stage.querySelectorAll('[data-transform-panel]')];
        const status = stage.querySelector('[data-transform-status]');
        if (!buttons.length || !panels.length) return;

        let currentMode = buttons.find((b) => b.getAttribute('aria-pressed') === 'true')?.dataset.transformMode || buttons[0].dataset.transformMode;

        function setMode(mode, userInitiated = false) {
            currentMode = mode;
            stage.setAttribute('data-active-mode', mode);
            buttons.forEach((btn) => {
                const active = btn.dataset.transformMode === mode;
                btn.setAttribute('aria-pressed', String(active));
                btn.classList.toggle('is-active', active);
            });
            panels.forEach((panel) => {
                const active = panel.dataset.transformPanel === mode;
                panel.hidden = !active;
                panel.classList.toggle('is-active', active);
            });
            if (status && userInitiated) {
                const activeBtn = buttons.find((b) => b.dataset.transformMode === mode);
                status.textContent = activeBtn ? `Showing: ${activeBtn.textContent.trim()}` : '';
            }
        }

        buttons.forEach((btn) => btn.addEventListener('click', () => setMode(btn.dataset.transformMode, true)));
        stage.querySelector('[data-transform-flip]')?.addEventListener('click', () => {
            setMode(currentMode === 'problem' ? 'engineered' : 'problem', true);
        });
        setMode(currentMode, false);
    });
}

function mountCapabilityTheatre() {
    document.querySelectorAll('[data-capability-theatre]').forEach((theatre) => {
        const tabs = [...theatre.querySelectorAll('[data-capability-tab]')];
        const stages = [...theatre.querySelectorAll('[data-capability-panel]')];
        if (!tabs.length || !stages.length) return;

        function activateTab(targetTab, focusTab = false) {
            const key = targetTab.dataset.capabilityTab;
            tabs.forEach((tab) => {
                const selected = tab === targetTab;
                tab.setAttribute('aria-selected', String(selected));
                tab.setAttribute('tabindex', selected ? '0' : '-1');
                tab.classList.toggle('is-active', selected);
            });
            stages.forEach((panel) => {
                const active = panel.dataset.capabilityPanel === key;
                panel.hidden = !active;
                panel.classList.toggle('is-active', active);
            });
            if (focusTab) targetTab.focus({ preventScroll: true });
        }

        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => activateTab(tab, false));
            tab.addEventListener('keydown', (event) => {
                if (!['ArrowRight', 'ArrowLeft', 'Home', 'End'].includes(event.key)) return;
                event.preventDefault();
                const nextIndex =
                    event.key === 'ArrowRight' ? (index + 1) % tabs.length :
                    event.key === 'ArrowLeft' ? (index - 1 + tabs.length) % tabs.length :
                    event.key === 'Home' ? 0 : tabs.length - 1;
                activateTab(tabs[nextIndex], true);
            });
        });
    });
}

function mountChatSimulations() {
    document.querySelectorAll('[data-chat-sim]').forEach((sim) => {
        const scenarioButtons = [...sim.querySelectorAll('[data-chat-scenario]')];
        const visitorBubble = sim.querySelector('[data-chat-visitor]');
        const sourceBadge = sim.querySelector('[data-chat-source]');
        const guardrailBadge = sim.querySelector('[data-chat-guardrail]');
        const replyBubble = sim.querySelector('[data-chat-reply]');
        const leadState = sim.querySelector('[data-chat-lead]');
        const handoffState = sim.querySelector('[data-chat-handoff]');
        const pipelineSteps = [...sim.querySelectorAll('[data-chat-step]')];
        let timer = 0;

        function runScenario(btn) {
            clearTimeout(timer);
            scenarioButtons.forEach((b) => {
                const active = b === btn;
                b.setAttribute('aria-pressed', String(active));
                b.classList.toggle('is-active', active);
            });

            const q = btn.dataset.question || '';
            const source = btn.dataset.source || 'Approved studio pricing & FAQ';
            const guardrail = btn.dataset.guardrail || 'Verified against approved pages';
            const a = btn.dataset.answer || '';
            const lead = btn.dataset.lead || 'Lead intent captured';
            const handoff = btn.dataset.handoff || 'Ready for booking or human handoff';

            if (!isMotionAllowed()) {
                pipelineSteps.forEach((s) => s.classList.add('is-complete'));
                if (visitorBubble) visitorBubble.textContent = q;
                if (sourceBadge) sourceBadge.textContent = source;
                if (guardrailBadge) guardrailBadge.textContent = guardrail;
                if (replyBubble) replyBubble.textContent = a;
                if (leadState) leadState.textContent = lead;
                if (handoffState) handoffState.textContent = handoff;
                return;
            }

            pipelineSteps.forEach((s, idx) => s.classList.toggle('is-complete', idx === 0));
            if (visitorBubble) visitorBubble.textContent = q;
            if (sourceBadge) sourceBadge.textContent = 'Checking approved sources…';
            if (guardrailBadge) guardrailBadge.textContent = 'Verifying scope boundaries…';
            if (replyBubble) replyBubble.textContent = 'Generating grounded reply…';

            timer = window.setTimeout(() => {
                pipelineSteps.forEach((s, idx) => s.classList.toggle('is-complete', idx <= 1));
                if (sourceBadge) sourceBadge.textContent = source;
                if (guardrailBadge) guardrailBadge.textContent = guardrail;
                timer = window.setTimeout(() => {
                    pipelineSteps.forEach((s, idx) => s.classList.toggle('is-complete', idx <= 2));
                    if (replyBubble) replyBubble.textContent = a;
                    timer = window.setTimeout(() => {
                        pipelineSteps.forEach((s) => s.classList.add('is-complete'));
                        if (leadState) leadState.textContent = lead;
                        if (handoffState) handoffState.textContent = handoff;
                    }, 180);
                }, 180);
            }, 150);
        }

        scenarioButtons.forEach((btn) => btn.addEventListener('click', () => runScenario(btn)));
    });
}

function mountWorkflowRunners() {
    document.querySelectorAll('[data-sim-runner]').forEach((runner) => {
        const steps = [...runner.querySelectorAll('[data-sim-step]')];
        const detailTitle = runner.querySelector('[data-sim-detail-title]');
        const detailBody = runner.querySelector('[data-sim-detail-body]');
        const detailMeta = runner.querySelector('[data-sim-detail-meta]');
        const detailOutput = runner.querySelector('[data-sim-detail-output]');
        const runBtn = runner.querySelector('[data-sim-play]');
        const progressFill = runner.querySelector('[data-sim-progress]');
        if (!steps.length) return;

        let activeIndex = 0;
        let playTimer = 0;

        function selectStep(index) {
            activeIndex = (index + steps.length) % steps.length;
            steps.forEach((step, idx) => {
                const isSelected = idx === activeIndex;
                step.setAttribute('aria-pressed', String(isSelected));
                step.classList.toggle('is-active', isSelected);
                step.classList.toggle('is-passed', idx <= activeIndex);
            });
            const current = steps[activeIndex];
            if (detailTitle && current.dataset.stepTitle) detailTitle.textContent = current.dataset.stepTitle;
            if (detailBody && current.dataset.stepBody) detailBody.textContent = current.dataset.stepBody;
            if (detailMeta && current.dataset.stepMeta) detailMeta.textContent = current.dataset.stepMeta;
            if (detailOutput && current.dataset.stepOutput) detailOutput.textContent = current.dataset.stepOutput;
            if (progressFill) progressFill.style.setProperty('--sim-progress', ((activeIndex + 1) / steps.length).toFixed(3));
        }

        steps.forEach((step, idx) => {
            step.addEventListener('click', () => {
                clearInterval(playTimer);
                playTimer = 0;
                if (runBtn) runBtn.setAttribute('aria-pressed', 'false');
                selectStep(idx);
            });
        });

        if (runBtn) {
            runBtn.addEventListener('click', () => {
                if (playTimer) {
                    clearInterval(playTimer);
                    playTimer = 0;
                    runBtn.setAttribute('aria-pressed', 'false');
                    return;
                }
                if (!isMotionAllowed()) {
                    selectStep((activeIndex + 1) % steps.length);
                    return;
                }
                runBtn.setAttribute('aria-pressed', 'true');
                selectStep(0);
                let stepIdx = 0;
                playTimer = window.setInterval(() => {
                    stepIdx++;
                    if (stepIdx >= steps.length) {
                        clearInterval(playTimer);
                        playTimer = 0;
                        runBtn.setAttribute('aria-pressed', 'false');
                        return;
                    }
                    selectStep(stepIdx);
                }, 850);
            });
        }

        selectStep(0);
    });
}

function mountErpSimulators() {
    document.querySelectorAll('[data-erp-sim]').forEach((erp) => {
        const actions = [...erp.querySelectorAll('[data-erp-action]')];
        const stockEl = erp.querySelector('[data-erp-stock]');
        const ordersEl = erp.querySelector('[data-erp-orders]');
        const invoiceEl = erp.querySelector('[data-erp-invoices]');
        const revenueEl = erp.querySelector('[data-erp-revenue]');
        const logEl = erp.querySelector('[data-erp-log]');
        const modules = [...erp.querySelectorAll('[data-erp-module]')];
        const state = { stock: 42, orders: 18, invoices: 18, revenue: 3420 };

        function render(activeModules = [], message = '') {
            if (stockEl) stockEl.textContent = `${state.stock} units`;
            if (ordersEl) ordersEl.textContent = `${state.orders} active`;
            if (invoiceEl) invoiceEl.textContent = `${state.invoices} synced`;
            if (revenueEl) revenueEl.textContent = `$${state.revenue.toLocaleString()}`;
            if (logEl && message) logEl.textContent = message;
            modules.forEach((mod) => mod.classList.toggle('is-pulsing', activeModules.includes(mod.dataset.erpModule)));
        }

        actions.forEach((btn) => {
            btn.addEventListener('click', () => {
                const type = btn.dataset.erpAction;
                actions.forEach((b) => b.classList.toggle('is-active', b === btn));
                if (type === 'order') {
                    state.stock = Math.max(4, state.stock - 2);
                    state.orders += 1;
                    state.invoices += 1;
                    state.revenue += 190;
                    render(['orders', 'inventory', 'billing', 'reporting'], `Order #10${state.orders} logged → -2 units Inventory → Invoice #${state.invoices} created → Report updated.`);
                } else if (type === 'restock') {
                    state.stock += 15;
                    render(['procurement', 'inventory', 'reporting'], 'Procurement batch received → +15 units added to Inventory → Stock alert cleared.');
                } else if (type === 'close-day') {
                    render(['orders', 'inventory', 'billing', 'reporting'], `Daily close verified: ${state.orders} orders matched to ${state.invoices} invoices, ${state.stock} units in stock.`);
                }
            });
        });
    });
}

function mountRescueSimulators() {
    document.querySelectorAll('[data-rescue-sim]').forEach((rescue) => {
        const buttons = [...rescue.querySelectorAll('[data-rescue-state-btn]')];
        const panels = [...rescue.querySelectorAll('[data-rescue-panel]')];
        const badge = rescue.querySelector('[data-rescue-badge]');
        if (!buttons.length || !panels.length) return;

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const state = btn.dataset.rescueStateBtn;
                rescue.setAttribute('data-rescue-current', state);
                buttons.forEach((b) => {
                    const active = b === btn;
                    b.setAttribute('aria-pressed', String(active));
                    b.classList.toggle('is-active', active);
                });
                panels.forEach((p) => {
                    const active = p.dataset.rescuePanel === state;
                    p.hidden = !active;
                    p.classList.toggle('is-active', active);
                });
                if (badge) {
                    badge.textContent =
                        state === 'broken' ? 'STATUS: HTTP 500 · CHECKOUT FAILING' :
                        state === 'diagnose' ? 'STATUS: REPRODUCED ON STAGING' :
                        'STATUS: 200 OK · VERIFIED WORKING';
                }
            });
        });
    });
}

export function mountIntelligenceMotion() {
    mountTransformationStages();
    mountCapabilityTheatre();
    mountChatSimulations();
    mountWorkflowRunners();
    mountErpSimulators();
    mountRescueSimulators();
}
