@props(['steps' => []])

@php
    $evolutionStages = [
        [
            'title' => '01 · Discovery & Conversation',
            'meta' => 'Artifact State: Raw Business Problem → Structured Brief',
            'body' => 'We start with a focused 20-minute conversation to isolate the bottleneck, the users involved, and whether a small offer or custom scope is the right fit.',
            'output' => 'ARTIFACT: Problem statement + Must-answer questions + Out-of-scope boundaries',
        ],
        [
            'title' => '02 · Written Scope & Architecture',
            'meta' => 'Artifact State: Structured Brief → Signed Blueprint & Fixed Price',
            'body' => 'Before any code is written, you receive a plain-language written scope naming deliverables, timeline, acceptance criteria, and commercial terms.',
            'output' => 'ARTIFACT: Written Scope + Fixed Package / Milestone Price + System Blueprint',
        ],
        [
            'title' => '03 · Engineering & Assembly',
            'meta' => 'Artifact State: Blueprint → Working Software / AI Agent',
            'body' => 'The engineer who took your call builds the system in reviewable increments—connecting approved knowledge, APIs, database schemas, or video scenes.',
            'output' => 'ARTIFACT: Staging Build + Connected Tooling + Reviewable Progress',
        ],
        [
            'title' => '04 · Validation & Verification',
            'meta' => 'Artifact State: Staging Build → Tested against Real Examples',
            'body' => 'We test the work against your real visitor questions, sample workflow runs, or production bug reproduction criteria before cutover.',
            'output' => 'ARTIFACT: Verified Staging Run + Two Included Revision Rounds',
        ],
        [
            'title' => '05 · Deployment & Support Handoff',
            'meta' => 'Artifact State: Verified System → Live Production & Ownership',
            'body' => 'We launch the system, hand over the repository, credentials, and a concise operating note so your team can run it confidently.',
            'output' => 'ARTIFACT: Live Deployment + Repository Access + Operator Runbook',
        ],
    ];
@endphp

<div class="im-sim-box mt-8" data-sim-runner>
    <div class="im-sim-header">
        <div class="im-transform-title">
            <span class="im-window-dots" aria-hidden="true"><i></i><i></i><i></i></span>
            <span>Visual Engineering Journey · From Conversation to Live System</span>
        </div>
        <button type="button" class="im-transform-btn is-active" style="background:var(--im-lime);color:var(--im-ink)" data-sim-play aria-pressed="false">
            <span>Trace Journey ▶</span>
        </button>
    </div>
    <div class="im-sim-body">
        <div class="im-sim-controls">
            <p class="mono" style="color:var(--im-lime)">Select a stage to inspect the evolving deliverable</p>
            <div class="im-runner-steps">
                @foreach ($evolutionStages as $stage)
                    <button type="button" class="im-runner-step{{ $loop->first ? ' is-active is-passed' : '' }}" data-sim-step aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                        data-step-title="{{ $stage['title'] }}"
                        data-step-meta="{{ $stage['meta'] }}"
                        data-step-body="{{ $stage['body'] }}"
                        data-step-output="{{ $stage['output'] }}">
                        <span class="im-runner-step-num">{{ sprintf('%02d', $loop->iteration) }}</span>
                        <span>{{ $stage['title'] }}</span>
                        <span aria-hidden="true">→</span>
                    </button>
                @endforeach
            </div>
        </div>
        <div class="im-sim-viewport" aria-live="polite">
            <div class="im-runner-progress"><i data-sim-progress></i></div>
            <div class="im-ui-mock">
                <p class="mono" style="color:var(--im-lime)" data-sim-detail-meta>{{ $evolutionStages[0]['meta'] }}</p>
                <h3 class="mt-2 font-bold text-lg" data-sim-detail-title>{{ $evolutionStages[0]['title'] }}</h3>
                <p class="mt-2" data-sim-detail-body>{{ $evolutionStages[0]['body'] }}</p>
            </div>
            <div class="im-ui-mock">
                <span class="mono" style="color:var(--im-lime)">What You Hold at This Stage</span>
                <pre class="mt-2 text-xs overflow-x-auto" data-sim-detail-output>{{ $evolutionStages[0]['output'] }}</pre>
            </div>
        </div>
    </div>
</div>
