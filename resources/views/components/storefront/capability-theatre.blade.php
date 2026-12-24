@props(['startingPrice' => null])

<section class="scene im-theatre" data-palette="ink" aria-labelledby="intelligence-action-heading" data-capability-theatre>
    <div class="container-page">
        <header class="works-head">
            <div>
                <p class="im-chapter-badge"><span class="im-chapter-dot" aria-hidden="true"></span>Chapter 04 · Intelligence in Action</p>
                <h2 id="intelligence-action-heading" class="chapter-title" style="margin-top:.75rem">Interactive System Demonstrations<span class="accent-stop">.</span></h2>
            </div>
            <p class="works-note">Interact with each simulation below to see how LamLab engineers AI agents, workflows, operations systems, and application rescues.</p>
        </header>

        <div class="im-theatre-tabs" role="tablist" aria-label="Interactive capability demonstrations">
            <button type="button" role="tab" class="im-theatre-tab is-active" id="tab-sim-chat" aria-selected="true" aria-controls="panel-sim-chat" tabindex="0" data-capability-tab="chat">
                <span>01 · AI Website Chat Agent</span>
            </button>
            <button type="button" role="tab" class="im-theatre-tab" id="tab-sim-agent" aria-selected="false" aria-controls="panel-sim-agent" tabindex="-1" data-capability-tab="agent">
                <span>02 · Business Workflow Agent</span>
            </button>
            <button type="button" role="tab" class="im-theatre-tab" id="tab-sim-erp" aria-selected="false" aria-controls="panel-sim-erp" tabindex="-1" data-capability-tab="erp">
                <span>03 · Operations &amp; ERP System</span>
            </button>
            <button type="button" role="tab" class="im-theatre-tab" id="tab-sim-rescue" aria-selected="false" aria-controls="panel-sim-rescue" tabindex="-1" data-capability-tab="rescue">
                <span>04 · Application Rescue</span>
            </button>
        </div>

        {{-- Tab 01: AI Website Chat Agent Simulation --}}
        <div id="panel-sim-chat" role="tabpanel" aria-labelledby="tab-sim-chat" class="im-sim-box is-active" data-capability-panel="chat" data-chat-sim>
            <div class="im-sim-header">
                <div class="im-transform-title">
                    <span class="im-window-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                    <span>Interactive Simulation · Grounded Website Assistant</span>
                </div>
                <span class="im-status-pill im-status-pill--ok">Knowledge Guardrails Active</span>
            </div>
            <div class="im-sim-body">
                <div class="im-sim-controls">
                    <p class="mono" style="color:var(--im-lime)">Select a visitor question</p>
                    <div class="im-scenario-list" role="group" aria-label="Visitor questions">
                        <button type="button" class="im-scenario-btn is-active" data-chat-scenario aria-pressed="true"
                            data-question="Can you install an AI chat agent on our agency client's site?"
                            data-source="Source: Approved Service Scope & FAQ"
                            data-guardrail="Boundary check passed: White-label partner scope"
                            data-answer="Yes. We train the assistant strictly on the pages and FAQs you approve, match the client brand voice, and route captured leads to your chosen inbox or booking link."
                            data-lead="Captured: Agency partner inquiry · Timeline: 5–7 days"
                            data-handoff="Action: Routed to 20-minute scoping call">
                            <span>“Can you install this on a client’s site?”</span>
                            <span aria-hidden="true">→</span>
                        </button>
                        <button type="button" class="im-scenario-btn" data-chat-scenario aria-pressed="false"
                            data-question="Can you give me a 40% discount if we sign today?"
                            data-source="Source: Commercial Policy · Guardrail #02"
                            data-guardrail="Blocked unapproved discount · Escalating to human"
                            data-answer="I cannot invent discounts or alter published pricing. Share your email and project details, and I will pass your request directly to the studio engineer."
                            data-lead="Captured: Custom commercial inquiry"
                            data-handoff="Action: Human handoff triggered with transcript">
                            <span>“Can you give me a 40% discount today?”</span>
                            <span aria-hidden="true">→</span>
                        </button>
                        <button type="button" class="im-scenario-btn" data-chat-scenario aria-pressed="false"
                            data-question="Our checkout page fails on mobile. How fast can you fix it?"
                            data-source="Source: /services/bug-fix-rescue"
                            data-guardrail="Matched service: Single-Issue Rescue"
                            data-answer="Single-issue rescues usually land within 48–72 hours once reproduced. For a single reproducible bug, you pay after you see the fix working."
                            data-lead="Captured: Urgent production bug · Mobile checkout"
                            data-handoff="Action: Routed to /start?service=bug-fix-rescue">
                            <span>“Our checkout fails on mobile. How fast?”</span>
                            <span aria-hidden="true">→</span>
                        </button>
                    </div>
                </div>
                <div class="im-sim-viewport" aria-live="polite">
                    <div class="im-chat-pipeline">
                        <div class="im-chat-step is-complete" data-chat-step>01 · Visitor Input</div>
                        <div class="im-chat-step is-complete" data-chat-step>02 · Approved Source</div>
                        <div class="im-chat-step is-complete" data-chat-step>03 · Grounded Reply</div>
                        <div class="im-chat-step is-complete" data-chat-step>04 · Lead / Handoff</div>
                    </div>
                    <div class="im-chat-window">
                        <div class="im-chat-msg im-chat-msg--visitor" data-chat-visitor>Can you install an AI chat agent on our agency client's site?</div>
                        <div class="im-chat-msg im-chat-msg--agent" data-chat-reply>Yes. We train the assistant strictly on the pages and FAQs you approve, match the client brand voice, and route captured leads to your chosen inbox or booking link.</div>
                    </div>
                    <div class="im-chat-meta-grid">
                        <div class="im-chat-meta-card">
                            <span>Knowledge Retrieval</span>
                            <strong data-chat-source>Source: Approved Service Scope &amp; FAQ</strong>
                            <p class="text-xs mt-1" data-chat-guardrail>Boundary check passed: White-label partner scope</p>
                        </div>
                        <div class="im-chat-meta-card">
                            <span>Conversion Outcome</span>
                            <strong data-chat-lead>Captured: Agency partner inquiry · Timeline: 5–7 days</strong>
                            <p class="text-xs mt-1" data-chat-handoff>Action: Routed to 20-minute scoping call</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tab 02: Business Workflow Agent --}}
        <div id="panel-sim-agent" role="tabpanel" aria-labelledby="tab-sim-agent" class="im-sim-box" data-capability-panel="agent" data-sim-runner hidden>
            <div class="im-sim-header">
                <div class="im-transform-title">
                    <span class="im-window-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                    <span>Interactive Simulation · Scoped Business AI Agent</span>
                </div>
                <button type="button" class="im-transform-btn is-active" style="background:var(--im-lime);color:var(--im-ink)" data-sim-play aria-pressed="false">
                    <span>Run Sequence ▶</span>
                </button>
            </div>
            <div class="im-sim-body">
                <div class="im-sim-controls">
                    <p class="mono" style="color:var(--im-lime)">Step through agent execution</p>
                    <div class="im-runner-steps">
                        <button type="button" class="im-runner-step is-active is-passed" data-sim-step aria-pressed="true"
                            data-step-title="01 · Task Interpretation"
                            data-step-body="An inbound project inquiry arrives. The agent extracts contact fields, requested service, timeline, and budget against your schema."
                            data-step-meta="Tool access: Read-only webhook intake · Schema validated"
                            data-step-output="{ intent: 'service_quote', urgency: 'this_month', confidence: 'high' }">
                            <span class="im-runner-step-num">01</span>
                            <span>Task Interpretation</span>
                            <span aria-hidden="true">→</span>
                        </button>
                        <button type="button" class="im-runner-step" data-sim-step aria-pressed="false"
                            data-step-title="02 · Approved Tool Sync"
                            data-step-body="The agent logs the structured record into your CRM and updates the shared operations sheet without manual copy-paste."
                            data-step-meta="Tool access: Scoped CRM + Sheet write permission"
                            data-step-output="CRM Lead #408 created · Operations sheet row appended">
                            <span class="im-runner-step-num">02</span>
                            <span>Approved Tool Sync</span>
                            <span aria-hidden="true">→</span>
                        </button>
                        <button type="button" class="im-runner-step" data-sim-step aria-pressed="false"
                            data-step-title="03 · Human Checkpoint &amp; Approval"
                            data-step-body="Before sending any external commitment, the agent prepares a draft follow-up and pauses for a 1-click human approval."
                            data-step-meta="Safety control: Human-in-the-loop required for external send"
                            data-step-output="Draft queued · Waiting for operator approval [Approve / Edit]">
                            <span class="im-runner-step-num">03</span>
                            <span>Human Checkpoint</span>
                            <span aria-hidden="true">→</span>
                        </button>
                        <button type="button" class="im-runner-step" data-sim-step aria-pressed="false"
                            data-step-title="04 · Verified Outcome"
                            data-step-body="Reply sent, audit trail recorded, and team notified—saving manual coordination on every inquiry."
                            data-step-meta="Execution log saved · Full pause/override control"
                            data-step-output="Status: COMPLETED · Audit log #9921 stored">
                            <span class="im-runner-step-num">04</span>
                            <span>Verified Outcome</span>
                            <span aria-hidden="true">→</span>
                        </button>
                    </div>
                </div>
                <div class="im-sim-viewport" aria-live="polite">
                    <div class="im-runner-progress"><i data-sim-progress></i></div>
                    <div class="im-ui-mock">
                        <p class="mono" style="color:var(--im-lime)" data-sim-detail-meta>Tool access: Read-only webhook intake · Schema validated</p>
                        <h3 class="mt-2 font-bold text-lg" data-sim-detail-title>01 · Task Interpretation</h3>
                        <p class="mt-2" data-sim-detail-body>An inbound project inquiry arrives. The agent extracts contact fields, requested service, timeline, and budget against your schema.</p>
                    </div>
                    <div class="im-ui-mock">
                        <span class="mono" style="color:var(--im-lime)">Live Agent State Output</span>
                        <pre class="mt-2 text-xs overflow-x-auto" data-sim-detail-output>{ intent: 'service_quote', urgency: 'this_month', confidence: 'high' }</pre>
                    </div>
                </div>
            </div>

        {{-- Tab 03: Operations & ERP System --}}
        <div id="panel-sim-erp" role="tabpanel" aria-labelledby="tab-sim-erp" class="im-sim-box" data-capability-panel="erp" data-erp-sim hidden>
            <div class="im-sim-header">
                <div class="im-transform-title">
                    <span class="im-window-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                    <span>Interactive Simulation · Interconnected Operations &amp; ERP</span>
                </div>
                <span class="im-status-pill im-status-pill--ok">Single System of Record</span>
            </div>
            <div class="im-sim-body">
                <div class="im-sim-controls">
                    <p class="mono" style="color:var(--im-lime)">Trigger an operational event</p>
                    <p class="text-sm mt-1">See how one event updates inventory, orders, billing, and daily reporting together.</p>
                    <div class="im-scenario-list">
                        <button type="button" class="im-scenario-btn is-active" data-erp-action="order">
                            <span>+ Log New Customer Order (-2 stock, +$190)</span>
                            <span aria-hidden="true">→</span>
                        </button>
                        <button type="button" class="im-scenario-btn" data-erp-action="restock">
                            <span>+ Receive Supplier Restock (+15 stock)</span>
                            <span aria-hidden="true">→</span>
                        </button>
                        <button type="button" class="im-scenario-btn" data-erp-action="close-day">
                            <span>✓ Run End-of-Day Reconciliation</span>
                            <span aria-hidden="true">→</span>
                        </button>
                    </div>
                </div>
                <div class="im-sim-viewport" aria-live="polite">
                    <div class="im-erp-modules">
                        <div class="im-erp-module" data-erp-module="inventory">
                            <span>01 · Inventory &amp; Stock</span>
                            <strong data-erp-stock>42 units</strong>
                        </div>
                        <div class="im-erp-module" data-erp-module="orders">
                            <span>02 · Active Orders</span>
                            <strong data-erp-orders>18 active</strong>
                        </div>
                        <div class="im-erp-module" data-erp-module="billing">
                            <span>03 · Billing &amp; Invoices</span>
                            <strong data-erp-invoices>18 synced</strong>
                        </div>
                        <div class="im-erp-module" data-erp-module="reporting">
                            <span>04 · Daily Report</span>
                            <strong data-erp-revenue>$3,420</strong>
                        </div>
                    </div>
                    <div class="im-ui-mock">
                        <span class="mono" style="color:var(--im-lime)">Live System Bus Log</span>
                        <p class="text-sm mt-1" data-erp-log>All 4 operational modules synchronized. Click an action on the left to test state propagation.</p>
                    </div>
                </div>
            </div>
        </div>

        </div>


        {{-- Tab 04: Application Rescue --}}
        <div id="panel-sim-rescue" role="tabpanel" aria-labelledby="tab-sim-rescue" class="im-sim-box" data-capability-panel="rescue" data-rescue-sim data-rescue-current="broken" hidden>
            <div class="im-sim-header">
                <div class="im-transform-title">
                    <span class="im-window-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                    <span>Interactive Simulation · Application Rescue Sprint</span>
                </div>
                <span class="im-status-pill im-status-pill--ok" data-rescue-badge>STATUS: HTTP 500 · CHECKOUT FAILING</span>
            </div>
            <div class="im-sim-body">
                <div class="im-sim-controls">
                    <p class="mono" style="color:var(--im-lime)">Inspect rescue stages</p>
                    <div class="im-scenario-list">
                        <button type="button" class="im-scenario-btn is-active" data-rescue-state-btn="broken" aria-pressed="true">
                            <span>01 · Broken Production State</span>
                            <span aria-hidden="true">→</span>
                        </button>
                        <button type="button" class="im-scenario-btn" data-rescue-state-btn="diagnose" aria-pressed="false">
                            <span>02 · Reproduction &amp; Root-Cause Isolation</span>
                            <span aria-hidden="true">→</span>
                        </button>
                        <button type="button" class="im-scenario-btn" data-rescue-state-btn="restored" aria-pressed="false">
                            <span>03 · Verified Fix (Pay After Seeing It Work)</span>
                            <span aria-hidden="true">→</span>
                        </button>
                    </div>
                </div>
                <div class="im-sim-viewport" aria-live="polite">
                    <div class="im-ui-mock is-active" data-rescue-panel="broken">
                        <span class="mono" style="color:#ff8e7e">Failure State · Unhandled Webhook Timeout</span>
                        <p class="mt-2 text-sm">Customers click “Pay Now”, the spinner hangs, and orders fail to record in the database.</p>
                        <div class="im-ui-mock-row mt-3"><code>PaymentController@confirm</code><span style="color:#ff8e7e">500 Error</span></div>
                    </div>
                    <div class="im-ui-mock" data-rescue-panel="diagnose" hidden>
                        <span class="mono" style="color:#f5b942">Stage 02 · Safe Staging Reproduction</span>
                        <p class="mt-2 text-sm">Failure reproduced in an isolated environment. Missing idempotency guard and synchronous mail call identified.</p>
                        <div class="im-ui-mock-row mt-3"><code>Reproduction status</code><span style="color:#f5b942">Confirmed (no fee if not reproducible)</span></div>
                    </div>
                    <div class="im-ui-mock" data-rescue-panel="restored" hidden>
                        <span class="mono" style="color:var(--im-lime)">Stage 03 · Patched, Verified &amp; Documented</span>
                        <p class="mt-2 text-sm">Queue worker decoupled, regression test added, and fix demonstrated live on preview before the single-issue fee is due.</p>
                        <div class="im-ui-mock-row mt-3"><code>Verification</code><span style="color:var(--im-lime)">200 OK · Handover notes delivered</span></div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
