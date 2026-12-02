@extends('storefront.layouts.app')

@section('tone', 'ink')
@section('room', 'faq')

@section('content')
    <x-storefront.page-header
        title="Frequently asked questions"
        eyebrow="Help"
        scene="pinch"
        place="0.1 0 0.5 0"
        shape="1 80 0 0"
        tone="1 0.5"
        :narrow="true"
        plate="01"
        :plate-lines="['Common questions', 'A person still answers']"
        :seo="$seo">
        Can't find what you're looking for? <a href="{{ route('storefront.contact') }}" class="text-link">Contact us</a> and a person will reply.
    </x-storefront.page-header>

    <section class="scene faq-room" data-palette="paper" data-scene="pinch" data-scene-shape="1 96 0 0" data-scene-tone="1 0.35" aria-label="FAQ">
        <div class="container-page faq-desk">
            @if ($groups->count() > 1)
                <nav class="topic-index" aria-label="FAQ topics">
                    @foreach ($groups as $key => $group)
                        <a href="#faq-group-{{ $key }}" data-anchor>{{ $group['label'] }}</a>
                    @endforeach
                </nav>
            @endif

            @forelse ($groups as $key => $group)
                <section id="faq-group-{{ $key }}" class="disclosure-set {{ $loop->first ? '' : 'disclosure-set-next' }}">
                    <h2 class="eyebrow">{{ $group['label'] }}</h2>
                    @foreach ($group['items'] as $faq)
                        <x-storefront.disclosure :question="$faq->question" :id="'faq-'.$faq->id">
                            <div class="prose-lamlab">{{ \App\Support\Markdown::render($faq->answer) }}</div>
                        </x-storefront.disclosure>
                    @endforeach
                </section>
            @empty
                <x-storefront.empty-state icon="chat" title="No questions published yet" body="Ask us directly and we'll help.">
                    <a href="{{ route('storefront.contact') }}" class="transmit"><span>Contact us</span><i aria-hidden="true"></i></a>
                </x-storefront.empty-state>
            @endforelse

            @if ($groups->isNotEmpty())
                <aside class="desk-plate faq-followup" data-anchor>
                    <h2>Still have a question?</h2>
                    <p>Send a note and a person will reply. Include a reference if you have already written to the studio.</p>
                    <a href="{{ route('storefront.contact') }}" class="transmit"><span>Contact us</span><i aria-hidden="true"></i></a>
                </aside>
            @endif
        </div>
    </section>
@endsection
