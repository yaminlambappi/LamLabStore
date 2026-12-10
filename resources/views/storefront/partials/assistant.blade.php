<div class="studio-agent" data-studio-agent data-endpoint="{{ route('storefront.assistant.message', [], false) }}" data-conversation="{{ route('storefront.assistant.conversation', [], false) }}" data-inquiry="{{ route('storefront.inquiry', [], false) }}" hidden>
    <div class="agent-nudge" data-agent-nudge hidden>
        <button type="button" data-open-assistant>Have a project in mind? I can help you find a starting point.</button>
        <button type="button" data-dismiss-nudge aria-label="Dismiss welcome message">×</button>
    </div>
    <section id="studio-agent-panel" class="agent-panel" aria-labelledby="studio-agent-title" hidden>
        <header><img class="agent-mark" src="{{ asset('img/threads/knot-ink.svg') }}" width="32" height="32" alt=""><h2 id="studio-agent-title">LamLab AI studio assistant</h2><button type="button" data-agent-close aria-label="Close assistant">×</button></header>
        <div class="agent-scroll">
            <p class="agent-intro">What would you like your website to do for your customers?</p>
            <div class="agent-prompts">
                @foreach (['Show me an assistant for my business', 'Help me choose an offer', 'Help me scope a project'] as $prompt)
                    <button type="button" data-agent-prompt>{{ $prompt }}</button>
                @endforeach
            </div>
            <div class="agent-log" role="log" aria-label="Conversation" aria-live="polite"></div>
            <p data-agent-status role="status"></p>
        </div>
        <form class="agent-compose">
            <label class="sr-only" for="agent-message">Message the studio assistant</label>
            <input id="agent-message" type="text" maxlength="1000" required autocomplete="off" placeholder="Tell me about your idea…">
            <button type="submit">Send</button>
        </form>
        <small>AI replies via Google Gemini. Keep personal details out of chat.</small>
    </section>
    <button type="button" class="agent-launch" data-agent-launch aria-expanded="false" aria-controls="studio-agent-panel"><img class="agent-mark" src="{{ asset('img/threads/knot-ink.svg') }}" width="32" height="32" alt=""> Ask LamLab</button>
</div>
