@extends('storefront.layouts.app')

@section('content')
    <x-storefront.page-header title="Frequently asked questions" eyebrow="Help" :seo="$seo" :narrow="true">
        Can't find what you're looking for? <a href="{{ route('storefront.contact') }}" class="link">Contact us</a> and a person will reply.
    </x-storefront.page-header>

    <div class="container-page max-w-3xl py-12">
        @if ($groups->count() > 1)
            <nav class="mb-10 flex flex-wrap gap-2" aria-label="FAQ topics">
                @foreach ($groups as $key => $group)
                    <a href="#faq-group-{{ $key }}" class="chip">{{ $group['label'] }}</a>
                @endforeach
            </nav>
        @endif

        @forelse ($groups as $key => $group)
            <section id="faq-group-{{ $key }}" class="scroll-mt-28 {{ $loop->first ? '' : 'mt-12' }}">
                <h2 class="caption">{{ $group['label'] }}</h2>
                <div class="surface mt-4 divide-y divide-line-soft">
                    @foreach ($group['items'] as $faq)
                        <details class="group px-6 py-5" id="faq-{{ $faq->id }}">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-medium text-ink">
                                {{ $faq->question }}
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-canvas text-ink-soft transition group-open:rotate-180 group-open:bg-brand-50 group-open:text-brand-700"><x-storefront.icon name="chevron-down" class="h-4 w-4" stroke="2" /></span>
                            </summary>
                            <div class="prose-lamlab mt-3 pr-10">{{ \App\Support\Markdown::render($faq->answer) }}</div>
                        </details>
                    @endforeach
                </div>
            </section>
        @empty
            <x-storefront.empty-state icon="chat" title="No questions published yet" body="Ask us directly and we'll help.">
                <a href="{{ route('storefront.contact') }}" class="btn-secondary">Contact us</a>
            </x-storefront.empty-state>
        @endforelse

        @if ($groups->isNotEmpty())
            <div class="surface mt-14 flex flex-col gap-5 p-7 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-ink">Still have a question?</h2>
                    <p class="mt-1 text-sm text-muted">Include your order reference if it's about a purchase.</p>
                </div>
                <a href="{{ route('storefront.contact') }}" class="btn-accent shrink-0">Contact us</a>
            </div>
        @endif
    </div>
@endsection
