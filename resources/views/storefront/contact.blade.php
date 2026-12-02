@extends('storefront.layouts.app')

@php
    $field = fn (string $name) => $errors->has($name) ? 'aria-invalid=true aria-describedby=' . $name . '-error' : '';
@endphp

@section('tone', 'ink')
@section('room', 'contact')

@section('content')
    <x-storefront.page-header
        title="Contact"
        eyebrow="Correspondence"
        scene="signal"
        place="0 0 1 0"
        shape="12 0.08 1.4 0"
        tone="1 0.5"
        plate="01"
        :plate-lines="['Direct message', 'A person replies by email']"
        :seo="$seo">
        Questions about a service, licensing, or work already underway? Send a message and a real person will reply by email.
    </x-storefront.page-header>

    <section class="scene contact-room" data-palette="paper" data-scene="spine" data-scene-shape="0.94 20 5 0" aria-label="Contact form">
        <div class="container-page contact-desk">
            <div class="brief-form transmit-field">
                @if (session('status'))
                    <div class="notice-success mb-6" role="status"><x-storefront.icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0" />{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="notice-error mb-6" role="alert"><x-storefront.icon name="alert" class="mt-0.5 h-5 w-5 shrink-0" />Please check the highlighted fields.</div>
                @endif

                <form method="POST" action="{{ route('storefront.contact.store') }}" class="space-y-5" novalidate data-loading-form>
                    @csrf
                    <input type="hidden" name="form_token" value="{{ $formToken }}">
                    <div class="hidden" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

                    <div class="brief-grid">
                        <div>
                            <label for="name" class="eyebrow">Name</label>
                            <input id="name" name="name" value="{{ old('name') }}" required maxlength="150" autocomplete="name" class="input" {!! $field('name') !!}>
                            @error('name')<p id="name-error" class="field-error"><x-storefront.icon name="alert" class="h-4 w-4" />{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="eyebrow">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="190" autocomplete="email" class="input" {!! $field('email') !!}>
                            @error('email')<p id="email-error" class="field-error"><x-storefront.icon name="alert" class="h-4 w-4" />{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <fieldset>
                        <legend class="eyebrow">Topic</legend>
                        <div class="topic-switch">
                            @foreach ($types as $value => $label)
                                <label>
                                    <input type="radio" name="type" value="{{ $value }}" class="peer sr-only" @checked(old('type', request('type', 'general')) === $value)>
                                    <span class="chip">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('type')<p class="field-error"><x-storefront.icon name="alert" class="h-4 w-4" />{{ $message }}</p>@enderror
                    </fieldset>

                    <div class="brief-grid">
                        <div>
                            <label for="subject" class="eyebrow">Subject</label>
                            <input id="subject" name="subject" value="{{ old('subject') }}" required maxlength="200" class="input" {!! $field('subject') !!}>
                            @error('subject')<p id="subject-error" class="field-error"><x-storefront.icon name="alert" class="h-4 w-4" />{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="order_reference" class="eyebrow">Order reference <span class="normal-case tracking-normal">(optional)</span></label>
                            <input id="order_reference" name="order_reference" value="{{ old('order_reference') }}" maxlength="60" placeholder="LL-…" class="input">
                        </div>
                    </div>
                    <div>
                        <label for="message" class="eyebrow">Message</label>
                        <textarea id="message" name="message" rows="7" required maxlength="5000" class="input" {!! $field('message') !!}>{{ old('message') }}</textarea>
                        @error('message')<p id="message-error" class="field-error"><x-storefront.icon name="alert" class="h-4 w-4" />{{ $message }}</p>@enderror
                        @error('form_token')<p class="field-error"><x-storefront.icon name="alert" class="h-4 w-4" />{{ $message }}</p>@enderror
                    </div>
                    <div class="contact-submit">
                        @if (in_array('privacy-policy', $publishedPages, true))
                            <p class="text-sm text-muted">By sending this form you agree to our <a href="{{ url('/privacy-policy') }}" class="text-link">privacy policy</a>.</p>
                        @else
                            <p class="text-sm text-muted">We only use your details to reply to you.</p>
                        @endif
                        <button type="submit" class="transmit" data-loading-text="Sending…"><span data-button-label>Send message</span><i aria-hidden="true"></i></button>
                    </div>
                </form>
            </div>

            <aside class="desk-aside">
                <div class="desk-plate" data-anchor>
                    <h2>Before you write</h2>
                    <ul class="desk-list">
                        <li><a href="{{ route('storefront.faq') }}">Read the FAQ</a> for quick answers.</li>
                        <li>Need something built? <a href="{{ route('storefront.inquiry') }}">Start a project</a>.</li>
                        <li>For a service question, name the service and give a short description of the work.</li>
                    </ul>
                </div>
                @if ($store->support_email || $store->contact_email || $store->support_hours || $store->support_response_time)
                    <div class="desk-plate">
                        <h2>Contact details</h2>
                        <dl class="fact-register">
                            @if ($store->contact_email)<div><dt class="mono">General</dt><dd><a href="mailto:{{ $store->contact_email }}">{{ $store->contact_email }}</a></dd></div>@endif
                            @if ($store->support_email)<div><dt class="mono">Support</dt><dd><a href="mailto:{{ $store->support_email }}">{{ $store->support_email }}</a></dd></div>@endif
                            @if ($store->support_hours)<div><dt class="mono">Hours</dt><dd>{{ $store->support_hours }}</dd></div>@endif
                            @if ($store->support_response_time)<div><dt class="mono">Typical reply</dt><dd>{{ $store->support_response_time }}</dd></div>@endif
                        </dl>
                    </div>
                @endif
            </aside>
        </div>
    </section>
@endsection
