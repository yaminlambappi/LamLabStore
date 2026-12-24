@props(['studioCopy' => []])

<div class="im-transform-stage" data-transform-stage data-active-mode="problem">
    <div class="im-transform-toolbar">
        <div class="im-transform-title">
            <span class="im-window-dots" aria-hidden="true"><i></i><i></i><i></i></span>
            <span>Chapter 02 → 03 · Operational State Inspector</span>
        </div>
        <div class="im-transform-switch" role="group" aria-label="Compare business state before and after LamLab">
            <button type="button" class="im-transform-btn is-active" data-transform-mode="problem" aria-pressed="true">
                <span>01 · Unengineered Friction</span>
            </button>
            <button type="button" class="im-transform-btn" data-transform-mode="engineered" aria-pressed="false">
                <span>02 · Engineered by LamLab</span>
            </button>
        </div>
        <span class="sr-only" aria-live="polite" data-transform-status></span>
    </div>

    <div class="im-transform-grid is-active" data-transform-panel="problem">
        <article class="im-transform-card">
            <div class="im-transform-card-head">
                <span class="mono">Website Chat · 23:42</span>
                <span class="im-status-pill im-status-pill--alert">Unanswered</span>
            </div>
            <div class="im-ui-mock">
                <div class="im-ui-mock-row"><strong>Visitor:</strong><span>“Do you have availability next week?”</span></div>
                <div class="im-ui-mock-row"><span class="mono">Desk status</span><span style="color:#ff8e7e">Offline · 0 replies</span></div>
                <div class="im-ui-mock-row"><span class="mono">Outcome</span><span>Visitor left after 90s</span></div>
            </div>
            <p class="text-sm">After-hours visitors leave when common pricing and booking questions sit unanswered.</p>
        </article>

        <article class="im-transform-card">
            <div class="im-transform-card-head">
                <span class="mono">Operations · Inbox → Sheet</span>
                <span class="im-status-pill im-status-pill--alert">Manual Copy-Paste</span>
            </div>
            <div class="im-ui-mock">
                <div class="im-ui-mock-row"><span>14 unread inquiries</span><span style="color:#f5b942">Waiting on owner</span></div>
                <div class="im-ui-mock-row"><span>leads_v4.xlsx</span><span>3 rows out of sync</span></div>
                <div class="im-ui-mock-row"><span>Follow-up email</span><span>Drafted by hand</span></div>
            </div>
            <p class="text-sm">Senior hours disappear into repetitive triage, spreadsheet updates, and status chasing.</p>
        </article>

        <article class="im-transform-card">
            <div class="im-transform-card-head">
                <span class="mono">Production App · Checkout</span>
                <span class="im-status-pill im-status-pill--alert">HTTP 500 Fault</span>
            </div>
            <div class="im-ui-mock">
                <div class="im-ui-mock-row"><code>POST /checkout</code><span style="color:#ff8e7e">Failed (502)</span></div>
                <div class="im-ui-mock-row"><span>Previous builder</span><span>No handover notes</span></div>
                <div class="im-ui-mock-row"><span>Release flow</span><span>Manual FTP upload</span></div>
            </div>
            <p class="text-sm">Fragile or half-finished software blocks orders and erodes customer trust.</p>
        </article>
    </div>

    <div class="im-transform-grid" data-transform-panel="engineered" hidden>
        <article class="im-transform-card">
            <div class="im-transform-card-head">
                <span class="mono">AI Website Chat Agent</span>
                <span class="im-status-pill im-status-pill--ok">Answered in 1.2s</span>
            </div>
            <div class="im-ui-mock">
                <div class="im-ui-mock-row"><strong>Source:</strong><span style="color:var(--im-lime)">Approved pricing &amp; FAQ</span></div>
                <div class="im-ui-mock-row"><span>Lead captured</span><span>Name + Email + Intent</span></div>
                <div class="im-ui-mock-row"><span>Next step</span><span>Routed to 20-min call</span></div>
            </div>
            <p class="text-sm">Answers strictly from approved material, captures the lead, and escalates to a person when needed.</p>
        </article>

        <article class="im-transform-card">
            <div class="im-transform-card-head">
                <span class="mono">Scoped Workflow Agent</span>
                <span class="im-status-pill im-status-pill--ok">Automated + Checkpoint</span>
            </div>
            <div class="im-ui-mock">
                <div class="im-ui-mock-row"><span>Trigger: New lead</span><span style="color:var(--im-lime)">Parsed &amp; classified</span></div>
                <div class="im-ui-mock-row"><span>CRM &amp; Sheet</span><span>Synced automatically</span></div>
                <div class="im-ui-mock-row"><span>Human review</span><span>1-click approval</span></div>
            </div>
            <p class="text-sm">One repeating workflow runs end-to-end across your tools with human oversight.</p>
        </article>

        <article class="im-transform-card">
            <div class="im-transform-card-head">
                <span class="mono">Verified System &amp; Rescue</span>
                <span class="im-status-pill im-status-pill--ok">200 OK · Verified</span>
            </div>
            <div class="im-ui-mock">
                <div class="im-ui-mock-row"><code>POST /checkout</code><span style="color:var(--im-lime)">Verified on staging</span></div>
                <div class="im-ui-mock-row"><span>Ownership</span><span>Written scope &amp; repo</span></div>
                <div class="im-ui-mock-row"><span>Single-issue fix</span><span>Pay after seeing it work</span></div>
            </div>
            <p class="text-sm">Reproduced, patched, and verified with clean documentation and repository ownership.</p>
        </article>
    </div>

    <div class="im-bridge-bar">
        <div class="im-bridge-flow" aria-label="LamLab transformation pipeline">
            <span class="im-bridge-node">Disconnected Business Problem</span>
            <span class="im-arch-arrow" aria-hidden="true">→</span>
            <span class="im-bridge-node im-bridge-node--accent">LamLab Engineering Layer</span>
            <span class="im-arch-arrow" aria-hidden="true">→</span>
            <span class="im-bridge-node">Verified Operational System</span>
        </div>
        <button type="button" class="text-link" data-transform-flip>
            <span>Compare before &amp; after</span> <span aria-hidden="true">⇄</span>
        </button>
    </div>
</div>
