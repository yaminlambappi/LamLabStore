@extends('storefront.layouts.app')

@php
    $field = fn (string $name) => $errors->has($name) ? 'aria-invalid=true aria-describedby=' . $name . '-error' : '';
@endphp

@section('content')
    <x-storefront.page-header title="Contact" eyebrow="Say hello" :seo="$seo">
        Questions about a product, licensing or an order? Send a message and a real person will reply by email.
    </x-storefront.page-header>

    <div class="container-page grid gap-8 py-12 lg:grid-cols-12 lg:gap-10">
        <div class="lg:col-span-7">
            <div class="surface p-6 sm:p-8">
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

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="label">Name</label>
                            <input id="name" name="name" value="{{ old('name') }}" required maxlength="150" autocomplete="name" class="input" {!! $field('name') !!}>
                            @error('name')<p id="name-error" class="field-error"><x-storefront.icon name="alert" class="h-4 w-4" />{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="label">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="190" autocomplete="email" class="input" {!! $field('email') !!}>
                            @error('email')<p id="email-error" class="field-error"><x-storefront.icon name="alert" class="h-4 w-4" />{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <fieldset>
                        <legend class="label">Topic</legend>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($types as $value => $label)
                                <label>
                                    <input type="radio" name="type" value="{{ $value }}" class="peer sr-only" @checked(old('type', request('type', 'general')) === $value)>
                                    <span class="chip">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('type')<p class="field-error"><x-storefront.icon name="alert" class="h-4 w-4" />{{ $message }}</p>@enderror
                    </fieldset>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="subject" class="label">Subject</label>
                            <input id="subject" name="subject" value="{{ old('subject') }}" required maxlength="200" class="input" {!! $field('subject') !!}>
                            @error('subject')<p id="subject-error" class="field-error"><x-storefront.icon name="alert" class="h-4 w-4" />{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="order_reference" class="label">Order reference <span class="font-normal text-muted">(optional)</span></label>
                            <input id="order_reference" name="order_reference" value="{{ old('order_reference') }}" maxlength="60" placeholder="LL-…" class="input">
                        </div>
                    </div>
                    <div>
                        <label for="message" class="label">Message</label>
                        <textarea id="message" name="message" rows="7" required maxlength="5000" class="input py-3" {!! $field('message') !!}>{{ old('message') }}</textarea>
                        @error('message')<p id="message-error" class="field-error"><x-storefront.icon name="alert" class="h-4 w-4" />{{ $message }}</p>@enderror
                        @error('form_token')<p class="field-error"><x-storefront.icon name="alert" class="h-4 w-4" />{{ $message }}</p>@enderror
                    </div>
                    <div class="flex flex-col gap-4 border-t border-line-soft pt-6 sm:flex-row sm:items-center sm:justify-between">
                        @if (in_array('privacy-policy', $publishedPages, true))
                            <p class="text-sm text-muted">By sending this form you agree to our <a href="{{ url('/privacy-policy') }}" class="link">privacy policy</a>.</p>
                        @else
                            <p class="text-sm text-muted">We only use your details to reply to you.</p>
                        @endif
                        <button type="submit" class="btn-accent btn-lg shrink-0" data-loading-text="Sending…">Send message</button>
                    </div>
                </form>
            </div>
        </div>

        <aside class="space-y-4 lg:col-span-5">
            <div class="surface-flat p-6">
                <h2 class="font-semibold text-ink">Before you write</h2>
                <ul class="mt-4 space-y-3 text-sm text-ink-soft">
                    <li class="flex gap-3"><x-storefront.icon name="book" class="h-[1.125rem] w-[1.125rem] shrink-0 text-brand-600" /><span><a href="{{ route('storefront.faq') }}" class="link">Read the FAQ</a> for quick answers.</span></li>
                    <li class="flex gap-3"><x-storefront.icon name="download" class="h-[1.125rem] w-[1.125rem] shrink-0 text-brand-600" /><span>Looking for your files? <a href="{{ route('storefront.account.login') }}" class="link">Open your library</a>.</span></li>
                    <li class="flex gap-3"><x-storefront.icon name="info" class="h-[1.125rem] w-[1.125rem] shrink-0 text-brand-600" /><span>For support, include the product name, version and your order reference.</span></li>
                </ul>
            </div>
            @if ($store->support_email || $store->contact_email || $store->support_hours || $store->support_response_time)
                <div class="surface-flat p-6">
                    <h2 class="font-semibold text-ink">Contact details</h2>
                    <dl class="mt-4 space-y-4 text-sm">
                        @if ($store->contact_email)<div><dt class="caption">General</dt><dd class="mt-1"><a href="mailto:{{ $store->contact_email }}" class="link">{{ $store->contact_email }}</a></dd></div>@endif
                        @if ($store->support_email)<div><dt class="caption">Support</dt><dd class="mt-1"><a href="mailto:{{ $store->support_email }}" class="link">{{ $store->support_email }}</a></dd></div>@endif
                        @if ($store->support_hours)<div><dt class="caption">Hours</dt><dd class="mt-1 text-ink">{{ $store->support_hours }}</dd></div>@endif
                        @if ($store->support_response_time)<div><dt class="caption">Typical reply</dt><dd class="mt-1 text-ink">{{ $store->support_response_time }}</dd></div>@endif
                    </dl>
                </div>
            @endif
        </aside>
    </div>
@endsection
