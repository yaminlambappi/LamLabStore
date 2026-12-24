@props(['service'])

@php
    $slug = $service->slug;
    $pipelines = [
        'ai-automation' => [
            'badge' => 'Scoped AI Agent · Human-in-the-Loop',
            'label' => 'Interactive Agent Task Runner',
            'steps' => [
                ['title' => '01 · Objective & Trigger', 'meta' => 'Trigger: Inbound client inquiry or form submission', 'body' => 'A repeating operational job starts. The agent reads the incoming payload and extracts structured fields against your business rules.', 'output' => '{ job: "lead_followup", fields_extracted: 6, exception_flag: false }'],
                ['title' => '02 · Approved Tool Access', 'meta' => 'Connected tools: CRM + Shared Sheet + Inbox API', 'body' => 'Using scoped permissions, the agent updates your spreadsheet or CRM record and prepares a tailored response draft.', 'output' => 'Sheet row #142 updated · Draft reply generated from approved template'],
                ['title' => '03 · Human Approval Checkpoint', 'meta' => 'Safety boundary: Operator review before external send', 'body' => 'Sensitive steps pause for a 1-click human approval so your team stays in control of pricing and commitments.', 'output' => 'Checkpoint: APPROVED by operator · Ready to dispatch'],
                ['title' => '04 · Completed & Logged', 'meta' => 'Outcome: Capacity scaled without extra headcount', 'body' => 'The follow-up is sent, the status is updated across tools, and a clean execution log is stored.', 'output' => 'Status: DONE · Time saved: ~22 mins per run'],
            ],
        ],
        'business-process-automation' => [
            'badge' => 'Deterministic Multi-Tool Automation',
            'label' => 'Before / After Workflow Pipeline',
            'steps' => [
                ['title' => '01 · Manual State (Before)', 'meta' => 'Problem: Copy-paste across 4 disconnected tools', 'body' => 'Staff manually copy form entries into spreadsheets, create invoices by hand, and chase status updates in chat.', 'output' => 'BEFORE: 4 manual handoffs · High error risk · Delayed billing'],
                ['title' => '02 · Webhook & API Bridge', 'meta' => 'Connection: Native APIs + Webhooks + Validation', 'body' => 'LamLab connects your intake form, CRM, billing, and notification channels with deterministic validation rules.', 'output' => 'BRIDGE: Webhook verified → Payload normalized → Duplicate check passed'],
                ['title' => '03 · Automated Execution', 'meta' => 'Flow: Zero-touch data movement across systems', 'body' => 'Records sync automatically in seconds, with retry logic and instant operator alerts if an exception occurs.', 'output' => 'FLOW: CRM synced (120ms) → Invoice drafted (240ms) → Team notified'],
                ['title' => '04 · Documented Runbook (After)', 'meta' => 'Resolution: Owned workflow with monitoring', 'body' => 'Your team receives the live automation, error alerting rules, and a clear runbook for ongoing operation.', 'output' => 'AFTER: 100% automated handoff · Runbook & alerts active'],
            ],
        ],
        'ai-promo-video' => [
            'badge' => 'Studio-Directed Video Pipeline',
            'label' => 'Interactive Storyboard-to-Cut Studio',
            'steps' => [
                ['title' => '01 · Creative Brief & Hook', 'meta' => 'Day 1 · Audience, offer, and brand assets locked', 'body' => 'We lock the core message, target placement (web, social, pitch deck), and brand marks before production starts.', 'output' => 'BRIEF: 15s / 30s format locked · Brand palette & voiceover script approved'],
                ['title' => '02 · Visual Storyboard Sequence', 'meta' => 'Scene architecture: Problem → Proof → Offer CTA', 'body' => 'Every second is mapped to a visual beat so viewers understand the offer immediately.', 'output' => 'STORYBOARD: Scene 01 Hook (0-4s) → Scene 02 Product (4-11s) → Scene 03 CTA (11-15s)'],
                ['title' => '03 · AI-Assisted Production & Human Edit', 'meta' => 'Production days · Curated motion + editorial polish', 'body' => 'AI-assisted scene generation is combined with human creative direction, typography, pacing, and sound design.', 'output' => 'TIMELINE: 24fps master cut · Custom kinetic typography · Audio mastered'],
                ['title' => '04 · Multi-Format Final Delivery', 'meta' => 'Delivery week · 2 revision rounds included in scope', 'body' => 'Receive production-ready MP4 cuts formatted for landing pages, social feeds, and client campaigns.', 'output' => 'DELIVERED: 16:9 Web Master + 9:16 Vertical Cut · Ready to publish'],
            ],
        ],
        'business-website-design' => [
            'badge' => 'Editorial Design · Fast Performance · CMS',
            'label' => 'Interactive Website Engineering Preview',
            'steps' => [
                ['title' => '01 · Information Architecture & Messaging', 'meta' => 'Week 1 · Page inventory and conversion paths', 'body' => 'Clear page hierarchy and visual storytelling so visitors understand your offer in seconds.', 'output' => 'IA MAP: Hero clarity → Visual proof → Public offers → Direct inquiry'],
                ['title' => '02 · Responsive Visual Build', 'meta' => 'Build phase · Desktop & mobile art direction', 'body' => 'Custom responsive front-end engineered for speed, accessibility, and brand distinction.', 'output' => 'VIEWPORTS: Desktop + Tablet + Mobile touch-first layouts verified'],
                ['title' => '03 · Structured CMS Editing', 'meta' => 'Operations · Update copy and offers without code', 'body' => 'Sensible admin controls so your team can update pages, FAQs, and offers safely.', 'output' => 'CMS: Editable pages, services, FAQs & SEO metadata'],
                ['title' => '04 · Technical SEO & Launch QA', 'meta' => 'Go-live · Redirects, schema, and Core Web Vitals', 'body' => 'Launched with structured data, canonicals, sitemaps, analytics events, and fast load times.', 'output' => 'LAUNCH QA: JSON-LD Schema valid · Sitemap active · LCP < 2.5s'],
            ],
        ],
        'cloud-deployment-devops' => [
            'badge' => 'Calm Releases · CI/CD · Cloud Hygiene',
            'label' => 'Interactive Deployment & Infrastructure Pipeline',
            'steps' => [
                ['title' => '01 · Infrastructure & Risk Assessment', 'meta' => 'Discovery · Audit servers, secrets, and release pain', 'body' => 'We inspect your current hosting, environment variables, database backups, and deployment bottlenecks.', 'output' => 'AUDIT: Environment drift mapped · Secret storage & backup gaps identified'],
                ['title' => '02 · Automated CI/CD Pipeline', 'meta' => 'Build · Repeatable, tested deployments', 'body' => 'Replace manual FTP/SSH guesswork with an automated build, test, and release pipeline.', 'output' => 'CI/CD: Git push → Automated tests → Asset build → Atomic release'],
                ['title' => '03 · Hardening, Backups & Monitoring', 'meta' => 'Safeguards · Uptime checks and automated snapshots', 'body' => 'Configure SSL, firewall rules, queue supervisors, scheduled off-site backups, and health alerts.', 'output' => 'SAFEGUARDS: Daily encrypted backups · Queue worker supervisor · Health checks'],
                ['title' => '04 · Runbook & Incident Handoff', 'meta' => 'Handoff · Documented ownership for your team', 'body' => 'Your team gets a concise runbook covering deploys, rollbacks, and incident response.', 'output' => 'RUNBOOK: Deploy & rollback procedures documented and verified'],
            ],
        ],
        'web-applications' => [
            'badge' => 'Written Scope · Full Code Ownership',
            'label' => 'Interactive Application Architecture Builder',
            'steps' => [
                ['title' => '01 · Product Brief & Written Scope', 'meta' => 'Discovery · Users, roles, and first-release boundaries', 'body' => 'We turn your workflow into a written specification naming every screen, role, and acceptance test before build starts.', 'output' => 'SCOPE: Roles [Admin, Operator, Client] · 6 core workflows · Fixed milestone plan'],
                ['title' => '02 · Interface & Role Layer', 'meta' => 'Frontend · Responsive UI tailored to daily operations', 'body' => 'Clean, fast interfaces for sign-in, dashboards, approvals, and customer self-service—no bloated templates.', 'output' => 'UI LAYER: Authenticated portal + Role-based dashboards + Mobile-ready views'],
                ['title' => '03 · Backend, API & Database Schema', 'meta' => 'Engineering · Laravel + SQL + Queued Jobs', 'body' => 'Engineered domain logic, relational database migrations, API integrations, and automated test coverage.', 'output' => 'ARCHITECTURE: Laravel 12 · Relational SQL schema · REST/Webhook endpoints'],
                ['title' => '04 · Staging Review & Production Handoff', 'meta' => 'Release · Repository, deployment, and operating guide', 'body' => 'Click through the staging release, verify every workflow, and receive full repository ownership and deployment notes.', 'output' => 'RELEASED: Staging approved → Production live → Git repository handed over'],
            ],
        ],
        'ecommerce-development' => [
            'badge' => 'Conversion & Fulfillment Architecture',
            'label' => 'Interactive Commerce System Flow',
            'steps' => [
                ['title' => '01 · Catalog & Variant Architecture', 'meta' => 'Discovery · Clean SKU, pricing, and collection structure', 'body' => 'Structured product catalog, variant rules, and SEO-friendly URLs engineered for fast browsing and simple admin updates.', 'output' => 'CATALOG: Structured SKUs · Instant filtering · Schema.org Product markup'],
                ['title' => '02 · Frictionless Checkout Flow', 'meta' => 'Conversion · Fast mobile-first cart to payment', 'body' => 'Streamlined checkout path designed to eliminate drop-offs on mobile and desktop.', 'output' => 'CHECKOUT: Sub-second validation · Guest & account flows · Zero layout shift'],
                ['title' => '03 · Payment & Webhook Verification', 'meta' => 'Reliability · Idempotent gateway confirmation', 'body' => 'Secure payment gateway integration with verified webhook handling so paid orders never go missing.', 'output' => 'PAYMENT: Webhook signature verified → Order locked → Receipt dispatched'],
                ['title' => '04 · Inventory & Fulfillment Sync', 'meta' => 'Operations · Admin dashboard & stock control', 'body' => 'Orders flow directly into your fulfillment queue and stock levels update automatically.', 'output' => 'FULFILLMENT: Stock decremented → Packing slip ready → Operator trained'],
            ],
        ],
    ];
    $pipelines['custom-software-development'] = $pipelines['web-applications'];
    $activePipeline = $pipelines[$slug] ?? $pipelines['web-applications'];
@endphp

<section class="scene im-theatre" data-palette="ink" aria-labelledby="service-sim-heading">
    <div class="container-page">
        <header class="works-head">
            <div>
                <p class="im-chapter-badge"><span class="im-chapter-dot" aria-hidden="true"></span>Interactive Service Demonstration</p>
                <h2 id="service-sim-heading" class="chapter-title" style="margin-top:.75rem">See how {{ $service->name }} works<span class="accent-stop">.</span></h2>
            </div>
            <p class="works-note">Interact with the functional simulation below to trace how this service operates from initial input to delivered outcome.</p>
        </header>

        @if ($slug === 'ai-chat-agent')
            <div class="im-sim-box" data-chat-sim>
                <div class="im-sim-header">
                    <div class="im-transform-title">
                        <span class="im-window-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                        <span>Website Simulation · Grounded AI Chat Agent</span>
                    </div>
                    <span class="im-status-pill im-status-pill--ok">Approved Knowledge Only</span>
                </div>
                <div class="im-sim-body">
                    <div class="im-sim-controls">
                        <p class="mono" style="color:var(--im-lime)">Test a visitor scenario</p>
                        <div class="im-scenario-list" role="group" aria-label="Sample visitor questions">
                            <button type="button" class="im-scenario-btn is-active" data-chat-scenario aria-pressed="true"
                                data-question="What does setup include, and how long does it take?"
                                data-source="Source: Approved Service Scope & FAQ"
                                data-guardrail="Verified: Answers strictly from approved pages"
                                data-answer="Setup trains one website chat agent on your approved pages and FAQs, configures lead capture, and sets up human handoff rules in about 5–7 days."
                                data-lead="Lead captured: Name + Email + Timeline intent"
                                data-handoff="Action: Routed to booking link or team inbox">
                                <span>“What does setup include, and how long?”</span>
                                <span aria-hidden="true">→</span>
                            </button>
                            <button type="button" class="im-scenario-btn" data-chat-scenario aria-pressed="false"
                                data-question="Can you approve a custom discount right now?"
                                data-source="Source: Escalation Rule #01 · Pricing Guardrail"
                                data-guardrail="Escalation triggered: Custom quote required"
                                data-answer="I only quote approved package prices and cannot invent discounts. Share your email and scope, and I will pass this conversation to the team."
                                data-lead="Lead captured: Custom pricing escalation"
                                data-handoff="Action: Human handoff with full conversation log">
                                <span>“Can you approve a custom discount right now?”</span>
                                <span aria-hidden="true">→</span>
                            </button>
                            <button type="button" class="im-scenario-btn" data-chat-scenario aria-pressed="false"
                                data-question="Can our agency install this on a client's website?"
                                data-source="Source: Agency Partner Delivery Policy"
                                data-guardrail="Verified: White-label agency partner workflow"
                                data-answer="Yes. Your agency leads the client relationship while we configure the approved knowledge base, brand voice, and lead routing behind the scenes."
                                data-lead="Lead captured: Agency partner deployment"
                                data-handoff="Action: Ready for 20-minute partner scoping call">
                                <span>“Can our agency install this for a client?”</span>
                                <span aria-hidden="true">→</span>
                            </button>
                        </div>
                    </div>
                    <div class="im-sim-viewport" aria-live="polite">
                        <div class="im-chat-pipeline">
                            <div class="im-chat-step is-complete" data-chat-step>01 · Visitor Arrives</div>
                            <div class="im-chat-step is-complete" data-chat-step>02 · Approved Retrieval</div>
                            <div class="im-chat-step is-complete" data-chat-step>03 · Grounded Reply</div>
                            <div class="im-chat-step is-complete" data-chat-step>04 · Lead &amp; Handoff</div>
                        </div>
                        <div class="im-chat-window">
                            <div class="im-chat-msg im-chat-msg--visitor" data-chat-visitor>What does setup include, and how long does it take?</div>
                            <div class="im-chat-msg im-chat-msg--agent" data-chat-reply>Setup trains one website chat agent on your approved pages and FAQs, configures lead capture, and sets up human handoff rules in about 5–7 days.</div>
                        </div>
                        <div class="im-chat-meta-grid">
                            <div class="im-chat-meta-card">
                                <span>Knowledge Boundary</span>
                                <strong data-chat-source>Source: Approved Service Scope &amp; FAQ</strong>
                                <p class="text-xs mt-1" data-chat-guardrail>Verified: Answers strictly from approved pages</p>
                            </div>
                            <div class="im-chat-meta-card">
                                <span>Business Outcome</span>
                                <strong data-chat-lead>Lead captured: Name + Email + Timeline intent</strong>
                                <p class="text-xs mt-1" data-chat-handoff>Action: Routed to booking link or team inbox</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @elseif ($slug === 'business-management-system')
            <div class="im-sim-box" data-erp-sim>
                <div class="im-sim-header">
                    <div class="im-transform-title">
                        <span class="im-window-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                        <span>Operations Simulation · Interconnected ERP Modules</span>
                    </div>
                    <span class="im-status-pill im-status-pill--ok">Single System of Record</span>
                </div>
                <div class="im-sim-body">
                    <div class="im-sim-controls">
                        <p class="mono" style="color:var(--im-lime)">Simulate daily business operations</p>
                        <div class="im-scenario-list">
                            <button type="button" class="im-scenario-btn is-active" data-erp-action="order">
                                <span>+ Log Customer Order (-2 stock, +$190)</span>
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
                            <span class="mono" style="color:var(--im-lime)">Operational Event Bus</span>
                            <p class="text-sm mt-1" data-erp-log>All 4 modules connected. Trigger an event on the left to watch stock, orders, billing, and reports update in sync.</p>
                        </div>
                    </div>
                </div>
            </div>
        @elseif ($slug === 'bug-fix-rescue')
            <div class="im-sim-box" data-rescue-sim data-rescue-current="broken">
                <div class="im-sim-header">
                    <div class="im-transform-title">
                        <span class="im-window-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                        <span>Diagnostic Simulation · Application Rescue &amp; Repair</span>
                    </div>
                    <span class="im-status-pill im-status-pill--ok" data-rescue-badge>STATUS: HTTP 500 · CHECKOUT FAILING</span>
                </div>
                <div class="im-sim-body">
                    <div class="im-sim-controls">
                        <p class="mono" style="color:var(--im-lime)">Step through the rescue lifecycle</p>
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
                            <span class="mono" style="color:#ff8e7e">Failure State · Production Error</span>
                            <p class="mt-2 text-sm">Checkout, form submission, or authentication is failing in production and blocking orders.</p>
                            <div class="im-ui-mock-row mt-3"><code>POST /checkout/confirm</code><span style="color:#ff8e7e">500 Error</span></div>
                        </div>
                        <div class="im-ui-mock" data-rescue-panel="diagnose" hidden>
                            <span class="mono" style="color:#f5b942">Stage 02 · Safe Staging Reproduction</span>
                            <p class="mt-2 text-sm">Failure reproduced safely against production evidence. Root cause isolated without risking live data.</p>
                            <div class="im-ui-mock-row mt-3"><code>Reproduction</code><span style="color:#f5b942">Confirmed (no fee if not reproducible)</span></div>
                        </div>
                        <div class="im-ui-mock" data-rescue-panel="restored" hidden>
                            <span class="mono" style="color:var(--im-lime)">Stage 03 · Patched, Verified &amp; Documented</span>
                            <p class="mt-2 text-sm">Fix demonstrated working on staging/production with written handover notes on what changed.</p>
                            <div class="im-ui-mock-row mt-3"><code>Verification</code><span style="color:var(--im-lime)">200 OK · Verified Working</span></div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="im-sim-box" data-sim-runner>
                <div class="im-sim-header">
                    <div class="im-transform-title">
                        <span class="im-window-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                        <span>{{ $activePipeline['label'] }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="im-status-pill im-status-pill--ok">{{ $activePipeline['badge'] }}</span>
                        <button type="button" class="im-transform-btn is-active" style="background:var(--im-lime);color:var(--im-ink)" data-sim-play aria-pressed="false">
                            <span>Run Sequence ▶</span>
                        </button>
                    </div>
                </div>
                <div class="im-sim-body">
                    <div class="im-sim-controls">
                        <p class="mono" style="color:var(--im-lime)">Select or run each engineering stage</p>
                        <div class="im-runner-steps">
                            @foreach ($activePipeline['steps'] as $step)
                                <button type="button" class="im-runner-step{{ $loop->first ? ' is-active is-passed' : '' }}" data-sim-step aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                                    data-step-title="{{ $step['title'] }}"
                                    data-step-meta="{{ $step['meta'] }}"
                                    data-step-body="{{ $step['body'] }}"
                                    data-step-output="{{ $step['output'] }}">
                                    <span class="im-runner-step-num">{{ sprintf('%02d', $loop->iteration) }}</span>
                                    <span>{{ $step['title'] }}</span>
                                    <span aria-hidden="true">→</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                    <div class="im-sim-viewport" aria-live="polite">
                        <div class="im-runner-progress"><i data-sim-progress></i></div>
                        <div class="im-ui-mock">
                            <p class="mono" style="color:var(--im-lime)" data-sim-detail-meta>{{ $activePipeline['steps'][0]['meta'] }}</p>
                            <h3 class="mt-2 font-bold text-lg" data-sim-detail-title>{{ $activePipeline['steps'][0]['title'] }}</h3>
                            <p class="mt-2" data-sim-detail-body>{{ $activePipeline['steps'][0]['body'] }}</p>
                        </div>
                        <div class="im-ui-mock">
                            <span class="mono" style="color:var(--im-lime)">System State &amp; Deliverable Output</span>
                            <pre class="mt-2 text-xs overflow-x-auto" data-sim-detail-output>{{ $activePipeline['steps'][0]['output'] }}</pre>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
