@extends('storefront.layouts.app')

@section('content')
    <section class="border-b border-zinc-200 bg-zinc-50/60">
        <div class="container-page py-10 sm:py-14">
            @include('storefront.partials.breadcrumbs')
            <h1 class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl">Contact</h1>
            <p class="mt-3 max-w-2xl text-lg text-zinc-600">Questions about a product, licensing or an order? Send a message and we'll reply by email.</p>
        </div>
    </section>

    <div class="container-page grid gap-12 py-12 lg:grid-cols-12">
        <div class="lg:col-span-7">
            @if (session('status'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">Please check the highlighted fields.</div>
            @endif

            <form method="POST" action="{{ route('storefront.contact.store') }}" class="space-y-5" novalidate>
                @csrf
                <input type="hidden" name="form_token" value="{{ $formToken }}">
                <div class="hidden" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="label">Name</label>
                        <input id="name" name="name" value="{{ old('name') }}" required maxlength="150" autocomplete="name" class="input" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                        @error('name')<p id="name-error" class="mt-1.5 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="label">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="190" autocomplete="email" class="input" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                        @error('email')<p id="email-error" class="mt-1.5 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="type" class="label">Topic</label>
                        <select id="type" name="type" class="input">
                            @foreach ($types as $value => $label)
                                <option value="{{ $value }}" @selected(old('type', request('type', 'general')) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="order_reference" class="label">Order reference <span class="font-normal text-zinc-500">(optional)</span></label>
                        <input id="order_reference" name="order_reference" value="{{ old('order_reference') }}" maxlength="60" placeholder="LL-…" class="input">
                    </div>
                </div>
                <div>
                    <label for="subject" class="label">Subject</label>
                    <input id="subject" name="subject" value="{{ old('subject') }}" required maxlength="200" class="input" @error('subject') aria-invalid="true" aria-describedby="subject-error" @enderror>
                    @error('subject')<p id="subject-error" class="mt-1.5 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="message" class="label">Message</label>
                    <textarea id="message" name="message" rows="7" required maxlength="5000" class="input" @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
                    @error('message')<p id="message-error" class="mt-1.5 text-sm text-red-700">{{ $message }}</p>@enderror
                    @error('form_token')<p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-wrap items-center gap-4">
                    <button type="submit" class="btn-primary btn-lg">Send message</button>
                    @if (in_array('privacy-policy', $publishedPages, true))
                        <p class="text-sm text-zinc-500">By sending this form you agree to our <a href="{{ url('/privacy-policy') }}" class="link">privacy policy</a>.</p>
                    @endif
                </div>
            </form>
        </div>

        <aside class="space-y-6 lg:col-span-5">
            <div class="card p-6">
                <h2 class="font-semibold">Before you write</h2>
                <ul class="mt-3 space-y-2 text-sm text-zinc-600">
                    <li><a href="{{ route('storefront.faq') }}" class="link">Read the FAQ</a> for quick answers.</li>
                    <li>Looking for your files? <a href="{{ route('storefront.account.login') }}" class="link">Open your library</a>.</li>
                    <li>For support, include the product name, version and your order reference.</li>
                </ul>
            </div>
            @if ($store->support_email || $store->contact_email || $store->support_hours || $store->support_response_time)
                <div class="card p-6">
                    <h2 class="font-semibold">Contact details</h2>
                    <dl class="mt-3 space-y-2 text-sm">
                        @if ($store->contact_email)<div><dt class="text-zinc-500">General</dt><dd><a href="mailto:{{ $store->contact_email }}" class="link">{{ $store->contact_email }}</a></dd></div>@endif
                        @if ($store->support_email)<div><dt class="text-zinc-500">Support</dt><dd><a href="mailto:{{ $store->support_email }}" class="link">{{ $store->support_email }}</a></dd></div>@endif
                        @if ($store->support_hours)<div><dt class="text-zinc-500">Hours</dt><dd class="text-ink">{{ $store->support_hours }}</dd></div>@endif
                        @if ($store->support_response_time)<div><dt class="text-zinc-500">Typical reply</dt><dd class="text-ink">{{ $store->support_response_time }}</dd></div>@endif
                    </dl>
                </div>
            @endif
        </aside>
    </div>
@endsection
