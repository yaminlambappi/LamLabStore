@props(['compact' => false])

@php
    $exhibits = [
        [
            'title' => 'Ask LamLab · Grounded AI Studio Assistant',
            'status' => 'Live System on This Site',
            'problem' => 'Visitors need immediate answers about services, scope boundaries, and published packages without hallucinated promises.',
            'architecture' => ['Visitor Prompt', 'Session Context', 'Gemini / Vertex AI', 'Catalog Guardrails', 'Prefilled Inquiry Draft'],
            'outcome' => 'Answers strictly from approved studio knowledge and passes a reviewable project brief directly into /start.',
            'url' => '/services/ai-chat-agent',
            'cta' => 'Inspect AI Chat Agent service',
        ],
        [
            'title' => 'VidGen · AI-Assisted Promotional Video Pipeline',
            'status' => 'Studio Production System',
            'problem' => 'Agencies and brands need polished 15s and 30s promotional cuts without waiting on multi-week traditional shoots.',
            'architecture' => ['Creative Brief', 'Scene Storyboard', 'AI Scene Generation', 'Human Editorial Polish', 'Multi-Format Master'],
            'outcome' => 'Delivers campaign-ready promotional films with human creative direction and fixed revision rounds.',
            'url' => '/services/ai-promo-video',
            'cta' => 'Inspect Promo Video service',
        ],
        [
            'title' => 'Vita-Origin & Commerce Architecture',
            'status' => 'Commerce & Operations Blueprint',
            'problem' => 'Growing brands outgrow fragile storefront themes and disconnected inventory/order spreadsheets.',
            'architecture' => ['Catalog & SKU Engine', 'Checkout & Webhooks', 'Inventory Ledger', 'Order Fulfillment', 'Daily Reporting'],
            'outcome' => 'Connects storefront conversion, payment verification, stock control, and operator reporting in one Laravel stack.',
            'url' => '/services/ecommerce-development',
            'cta' => 'Inspect E-commerce service',
        ],
        [
            'title' => 'LamLab Studio Engine & Content Platform',
            'status' => 'Live Production Codebase',
            'problem' => 'An engineering studio website must demonstrate real software craft while keeping every offer, service, and FAQ editable.',
            'architecture' => ['Laravel 12 & RBAC Admin', 'Idempotent Content Seeder', 'Parametric WebGL Stage', 'JSON-LD SEO Engine', 'Rate-Limited Intake'],
            'outcome' => 'Powers this storefront with sub-second server rendering, procedural WebGL/Canvas studies, and full admin control.',
            'url' => '/services/web-applications',
            'cta' => 'Inspect Web Application service',
        ],
    ];
@endphp

<div class="im-evidence-grid" role="list" aria-label="Engineered systems and architecture evidence">
    @foreach ($exhibits as $exhibit)
        <article class="im-evidence-card" role="listitem">
            <div>
                <div class="im-transform-card-head">
                    <span class="im-status-pill im-status-pill--ok">{{ $exhibit['status'] }}</span>
                    <span class="mono">System {{ sprintf('%02d', $loop->iteration) }}</span>
                </div>
                <h3 class="mt-3 font-bold text-xl" style="color:var(--im-paper)">{{ $exhibit['title'] }}</h3>
                <p class="mt-2 text-sm" style="color:#c5ccb8"><strong>Problem:</strong> {{ $exhibit['problem'] }}</p>
            </div>
            <div>
                <span class="mono" style="color:var(--im-lime)">Engineered Architecture Flow</span>
                <div class="im-arch-flow mt-2" aria-label="System architecture stages">
                    @foreach ($exhibit['architecture'] as $node)
                        <span class="im-arch-chip">{{ $node }}</span>
                        @unless ($loop->last)<span class="im-arch-arrow" aria-hidden="true">→</span>@endunless
                    @endforeach
                </div>
                <p class="mt-3 text-sm" style="color:var(--im-paper)"><strong>Verified Outcome:</strong> {{ $exhibit['outcome'] }}</p>
                <a class="text-link mt-2" href="{{ url($exhibit['url']) }}">{{ $exhibit['cta'] }} <span aria-hidden="true">↗</span></a>
            </div>
        </article>
    @endforeach
</div>
