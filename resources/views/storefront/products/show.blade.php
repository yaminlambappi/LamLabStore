@extends('storefront.layouts.app')

@use('App\Support\Markdown')

@php
    $discount = $pricing['discount'];
    $hasDetails = ! empty($product->features) || ! empty($product->benefits) || ! empty($product->use_cases);
    $sections = array_filter([
        'overview' => filled($product->description) ? 'Overview' : null,
        'features' => $hasDetails ? 'Features' : null,
        'included' => ! empty($product->deliverables) ? 'What\'s included' : null,
        'technical' => (! empty($product->requirements) || ! empty($product->technologies) || $product->versions->isNotEmpty()) ? 'Technical details' : null,
        'installation' => filled($product->installation_instructions) ? 'Installation' : null,
        'license' => 'License',
        'faq' => ! empty($product->faqs) ? 'FAQ' : null,
        'support' => 'Refunds & support',
    ]);
    $mainImage = $cover ?? $gallery->first();
    $images = collect([$cover])->filter()->merge($gallery);
@endphp

@section('content')
    @if ($preview)
        <div class="bg-amber-50 text-amber-900">
            <div class="container-page py-2 text-sm">Preview — this product is <strong>{{ \App\Models\Product::statuses()[$product->status] ?? $product->status }}</strong> and is only visible to signed-in staff.</div>
        </div>
    @endif

    <div class="container-page pt-8">
        @include('storefront.partials.breadcrumbs')
    </div>

    <section class="container-page grid gap-10 pb-16 pt-6 lg:grid-cols-12 lg:gap-12">
        {{-- Gallery --}}
        <div class="lg:col-span-7" data-gallery>
            @if ($mainImage)
                <button type="button" class="block w-full overflow-hidden rounded-2xl border border-zinc-200 bg-zinc-100" aria-label="Enlarge image">
                    <img data-gallery-main src="{{ $mainImage->hasGeneratedConversion('large') ? $mainImage->getUrl('large') : $mainImage->getUrl() }}" data-full="{{ $mainImage->getUrl() }}" alt="{{ $product->name }} — preview" class="aspect-[4/3] w-full object-cover" width="1920" height="1440" fetchpriority="high">
                </button>
                @if ($images->count() > 1)
                    <div class="mt-4 grid grid-cols-4 gap-3 sm:grid-cols-6">
                        @foreach ($images as $image)
                            <button type="button" data-gallery-thumb aria-current="{{ $loop->first ? 'true' : 'false' }}"
                                data-src="{{ $image->hasGeneratedConversion('large') ? $image->getUrl('large') : $image->getUrl() }}"
                                data-full="{{ $image->getUrl() }}" data-alt="{{ $image->name }}"
                                class="overflow-hidden rounded-xl border border-zinc-200 bg-zinc-100 aria-[current=true]:ring-2 aria-[current=true]:ring-ink">
                                <img src="{{ $image->hasGeneratedConversion('thumb') ? $image->getUrl('thumb') : $image->getUrl() }}" alt="{{ $image->name ?: $product->name }}" class="aspect-[4/3] w-full object-cover" loading="lazy" width="480" height="360">
                            </button>
                        @endforeach
                    </div>
                @endif
                <dialog data-lightbox class="max-h-[92vh] max-w-6xl rounded-2xl bg-transparent p-0 backdrop:bg-ink/80">
                    <img src="" alt="" class="max-h-[88vh] w-auto rounded-2xl">
                    <button type="button" data-lightbox-close class="absolute right-3 top-3 rounded-full bg-white/90 px-3 py-1 text-sm font-medium text-ink">Close</button>
                </dialog>
            @else
                <div class="flex aspect-[4/3] items-center justify-center rounded-2xl border border-zinc-200 bg-gradient-to-br from-zinc-50 to-zinc-100">
                    <span class="text-7xl font-semibold text-zinc-300">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($product->name, 0, 1)) }}</span>
                </div>
            @endif
        </div>

        {{-- Buy box --}}
        <div class="lg:col-span-5">
            <div class="lg:sticky lg:top-24">
                <div class="flex flex-wrap gap-2">
                    @foreach ($product->categories as $category)
                        <a href="{{ $category->url() }}" class="badge bg-zinc-100 text-zinc-700 hover:bg-zinc-200">{{ $category->name }}</a>
                    @endforeach
                </div>
                <h1 class="mt-4 text-3xl font-semibold leading-tight tracking-tight sm:text-4xl">{{ $product->name }}</h1>
                @if ($product->tagline)
                    <p class="mt-3 text-lg leading-7 text-zinc-600">{{ $product->tagline }}</p>
                @endif

                <div class="mt-6 rounded-2xl border border-zinc-200 p-6">
                    <div class="flex flex-wrap items-baseline gap-3">
                        <span class="text-3xl font-semibold tracking-tight text-ink">{{ money($pricing['price_cents']) }}</span>
                        @if ($pricing['price_cents'] < $product->price_cents)
                            <span class="text-lg text-zinc-400 line-through">{{ $product->formattedRegularPrice() }}</span>
                        @endif
                        @if ($discount)
                            <span class="badge bg-brand-50 text-brand-700">{{ $discount->code }} · {{ $discount->label() }}</span>
                        @elseif ($product->isOnSale())
                            <span class="badge bg-brand-50 text-brand-700">Sale{{ $product->sale_ends_at ? ' ends ' . $product->sale_ends_at->format('j M') : '' }}</span>
                        @endif
                    </div>
                    <p class="mt-2 text-xs text-zinc-500">{{ $store->tax_note }}</p>

                    @if ($checkoutUrl)
                        <a href="{{ $checkoutUrl }}" class="btn-accent btn-lg mt-6 w-full" rel="nofollow">Buy now</a>
                        <p class="mt-3 text-center text-xs text-zinc-500">You'll complete payment securely on Gumroad.</p>
                    @else
                        <span class="btn btn-lg mt-6 w-full cursor-not-allowed bg-zinc-100 text-zinc-500" aria-disabled="true">Not available for purchase yet</span>
                    @endif

                    <div class="mt-4 flex flex-wrap gap-3">
                        @if ($product->preview_url)
                            <a href="{{ $product->preview_url }}" target="_blank" rel="noopener nofollow" class="btn-secondary flex-1">Live preview</a>
                        @endif
                        @if ($product->documentation_url)
                            <a href="{{ $product->documentation_url }}" target="_blank" rel="noopener" class="btn-secondary flex-1">Documentation</a>
                        @endif
                    </div>

                    @if ($checkoutUrl)
                        <details class="group mt-5 border-t border-zinc-100 pt-4" @if (request()->filled('code')) open @endif>
                            <summary class="cursor-pointer list-none text-sm font-medium text-zinc-700 hover:text-ink">Have a discount code?</summary>
                            <form method="GET" action="{{ $product->url() }}" class="mt-3 flex gap-2">
                                <label for="code" class="sr-only">Discount code</label>
                                <input id="code" name="code" value="{{ request('code') }}" maxlength="50" class="input flex-1 uppercase" placeholder="CODE" autocomplete="off">
                                <button class="btn-secondary">Apply</button>
                            </form>
                            @if ($pricing['error'])
                                <p class="mt-2 text-sm text-red-700" role="alert">{{ $pricing['error'] }}</p>
                            @elseif ($discount)
                                <p class="mt-2 text-sm text-emerald-700" role="status">Code applied — the discount carries over to checkout.</p>
                            @endif
                        </details>
                    @endif
                </div>

                <ul class="mt-6 space-y-3 text-sm text-zinc-600">
                    <li class="flex gap-3"><svg class="mt-0.5 h-4 w-4 shrink-0 text-zinc-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 1a4.5 4.5 0 00-4.5 4.5V9H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2h-.5V5.5A4.5 4.5 0 0010 1zm3 8V5.5a3 3 0 10-6 0V9h6z" clip-rule="evenodd"/></svg>Secure checkout and instant download via Gumroad</li>
                    @if ($product->current_version)
                        <li class="flex gap-3"><svg class="mt-0.5 h-4 w-4 shrink-0 text-zinc-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M15.31 4.69a7 7 0 10.73 9.04.75.75 0 111.27.8A8.5 8.5 0 1116.5 4.1V2.75a.75.75 0 011.5 0v3.5a.75.75 0 01-.75.75h-3.5a.75.75 0 010-1.5h1.56z" clip-rule="evenodd"/></svg>Version {{ $product->current_version }}@if ($product->versions->first()?->released_at) · updated {{ $product->versions->first()->released_at->format('j M Y') }}@endif</li>
                    @endif
                    @if ($product->license_name)
                        <li class="flex gap-3"><svg class="mt-0.5 h-4 w-4 shrink-0 text-zinc-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm2 4h8a1 1 0 010 2H6a1 1 0 010-2zm0 4h5a1 1 0 010 2H6a1 1 0 010-2z"/></svg>{{ $product->license_name }} — <a href="#license" class="link">details</a></li>
                    @endif
                    <li class="flex gap-3"><svg class="mt-0.5 h-4 w-4 shrink-0 text-zinc-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M2 10a8 8 0 1116 0 8 8 0 01-16 0zm8-3a1 1 0 00-.87.51.75.75 0 11-1.3-.75 2.5 2.5 0 114.07 2.85c-.26.26-.57.45-.84.63l-.06.04V11a.75.75 0 01-1.5 0v-1c0-.48.33-.8.66-1.02.17-.11.36-.23.53-.39A1 1 0 0010 7zm0 7a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/></svg>Questions? <a href="{{ route('storefront.contact', ['type' => 'sales']) }}" class="link">Ask before you buy</a></li>
                </ul>
            </div>
        </div>
    </section>

    {{-- Section navigation --}}
    @if (count($sections) > 2)
        <nav class="sticky top-16 z-30 border-y border-zinc-200 bg-white/95 backdrop-blur" aria-label="Product sections">
            <div class="container-page flex gap-1 overflow-x-auto py-2 text-sm">
                @foreach ($sections as $id => $label)
                    <a href="#{{ $id }}" class="shrink-0 rounded-lg px-3 py-1.5 font-medium text-zinc-600 hover:bg-zinc-100 hover:text-ink">{{ $label }}</a>
                @endforeach
            </div>
        </nav>
    @endif

    <div class="container-page grid gap-12 py-14 lg:grid-cols-12">
        <div class="space-y-16 lg:col-span-8">
            @if (isset($sections['overview']))
                <section id="overview" class="scroll-mt-32">
                    <h2 class="section-title">Overview</h2>
                    <div class="prose-lamlab mt-6">{{ Markdown::render($product->description) }}</div>
                </section>
            @endif

            @if (isset($sections['features']))
                <section id="features" class="scroll-mt-32 space-y-10">
                    @if (! empty($product->features))
                        <div>
                            <h2 class="section-title">Features</h2>
                            <x-storefront.check-list :items="$product->features" :columns="2" class="mt-6" />
                        </div>
                    @endif
                    @if (! empty($product->benefits))
                        <div>
                            <h3 class="text-lg font-semibold">Benefits</h3>
                            <x-storefront.check-list :items="$product->benefits" class="mt-4" />
                        </div>
                    @endif
                    @if (! empty($product->use_cases))
                        <div>
                            <h3 class="text-lg font-semibold">Use cases</h3>
                            <x-storefront.check-list :items="$product->use_cases" class="mt-4" />
                        </div>
                    @endif
                </section>
            @endif

            @if (isset($sections['included']))
                <section id="included" class="scroll-mt-32">
                    <h2 class="section-title">What's included</h2>
                    <x-storefront.check-list :items="$product->deliverables" :columns="2" class="mt-6" />
                </section>
            @endif

            @if (isset($sections['technical']))
                <section id="technical" class="scroll-mt-32">
                    <h2 class="section-title">Technical details</h2>
                    <dl class="mt-6 divide-y divide-zinc-200 rounded-2xl border border-zinc-200">
                        @if (! empty($product->technologies))
                            <div class="grid gap-2 p-5 sm:grid-cols-3"><dt class="text-sm font-medium text-ink">Technologies</dt><dd class="flex flex-wrap gap-2 sm:col-span-2">@foreach ($product->technologies as $tech)<span class="badge bg-zinc-100 text-zinc-700">{{ $tech }}</span>@endforeach</dd></div>
                        @endif
                        @if (! empty($product->requirements))
                            <div class="grid gap-2 p-5 sm:grid-cols-3"><dt class="text-sm font-medium text-ink">Requirements</dt><dd class="sm:col-span-2"><ul class="space-y-1 text-sm text-zinc-700">@foreach ($product->requirements as $requirement)<li>{{ $requirement }}</li>@endforeach</ul></dd></div>
                        @endif
                        @if ($product->current_version)
                            <div class="grid gap-2 p-5 sm:grid-cols-3"><dt class="text-sm font-medium text-ink">Current version</dt><dd class="text-sm text-zinc-700 sm:col-span-2">{{ $product->current_version }}</dd></div>
                        @endif
                        @if ($product->tags->isNotEmpty())
                            <div class="grid gap-2 p-5 sm:grid-cols-3"><dt class="text-sm font-medium text-ink">Tags</dt><dd class="flex flex-wrap gap-2 sm:col-span-2">@foreach ($product->tags as $tag)<a href="{{ $tag->url() }}" class="badge border border-zinc-200 text-zinc-700 hover:border-zinc-300">{{ $tag->name }}</a>@endforeach</dd></div>
                        @endif
                    </dl>

                    @if ($product->versions->isNotEmpty())
                        <h3 class="mt-10 text-lg font-semibold">Changelog</h3>
                        <ol class="mt-4 space-y-6 border-l border-zinc-200 pl-6">
                            @foreach ($product->versions as $version)
                                <li class="relative">
                                    <span class="absolute -left-[29px] top-1.5 h-2.5 w-2.5 rounded-full border-2 border-white bg-zinc-400 ring-1 ring-zinc-300" aria-hidden="true"></span>
                                    <p class="text-sm font-semibold text-ink">Version {{ $version->version }} <span class="font-normal text-zinc-500">· {{ $version->released_at?->format('j M Y') }}</span></p>
                                    @if ($version->release_notes)
                                        <div class="prose-lamlab mt-2 text-sm">{{ Markdown::render($version->release_notes) }}</div>
                                    @endif
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </section>
            @endif

            @if (isset($sections['installation']))
                <section id="installation" class="scroll-mt-32">
                    <h2 class="section-title">Installation</h2>
                    <div class="prose-lamlab mt-6">{{ Markdown::render($product->installation_instructions) }}</div>
                </section>
            @endif

            <section id="license" class="scroll-mt-32">
                <h2 class="section-title">License</h2>
                <div class="mt-6 rounded-2xl border border-zinc-200 p-6">
                    @if ($product->license_name)
                        <p class="font-semibold text-ink">{{ $product->license_name }}</p>
                    @endif
                    @if ($product->license_summary)
                        <div class="prose-lamlab mt-2">{{ Markdown::render($product->license_summary) }}</div>
                    @endif
                    @if (in_array('licensing', $publishedPages, true))
                        <p class="mt-4 text-sm text-zinc-600">The full terms are in our <a href="{{ url('/licensing') }}" class="link">licensing &amp; usage terms</a>.</p>
                    @endif
                </div>
            </section>

            @if (isset($sections['faq']))
                <section id="faq" class="scroll-mt-32">
                    <h2 class="section-title">Frequently asked questions</h2>
                    <div class="mt-6 divide-y divide-zinc-200 rounded-2xl border border-zinc-200">
                        @foreach ($product->faqs as $faq)
                            <details class="group p-5">
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-medium text-ink">
                                    {{ $faq['question'] }}
                                    <svg class="h-5 w-5 shrink-0 text-zinc-400 transition-transform group-open:rotate-45" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z"/></svg>
                                </summary>
                                <div class="prose-lamlab mt-3">{{ Markdown::render($faq['answer']) }}</div>
                            </details>
                        @endforeach
                    </div>
                </section>
            @endif

            <section id="support" class="scroll-mt-32">
                <h2 class="section-title">Refunds &amp; support</h2>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl border border-zinc-200 p-6">
                        <h3 class="font-semibold">Support</h3>
                        <p class="mt-2 text-sm leading-6 text-zinc-600">Help with installation and documented usage{{ $store->support_response_time ? ', usually ' . $store->support_response_time : '' }}. <a href="{{ in_array('support', $publishedPages, true) ? url('/support') : route('storefront.contact', ['type' => 'support']) }}" class="link">Support details</a></p>
                    </div>
                    <div class="rounded-2xl border border-zinc-200 p-6">
                        <h3 class="font-semibold">Refunds</h3>
                        <p class="mt-2 text-sm leading-6 text-zinc-600">
                            Files are delivered instantly through Gumroad after payment.
                            @if (in_array('refund-policy', $publishedPages, true))
                                Read our <a href="{{ url('/refund-policy') }}" class="link">refund policy</a>@if (in_array('delivery-policy', $publishedPages, true)) and <a href="{{ url('/delivery-policy') }}" class="link">delivery policy</a>@endif before purchasing.
                            @else
                                Questions before buying? <a href="{{ route('storefront.contact', ['type' => 'sales']) }}" class="link">Ask us</a>.
                            @endif
                        </p>
                    </div>
                </div>
                @if ($product->support_info)
                    <div class="prose-lamlab mt-6">{{ Markdown::render($product->support_info) }}</div>
                @endif
            </section>
        </div>

        <aside class="lg:col-span-4">
            @if ($product->bundles->isNotEmpty())
                <div class="space-y-4 lg:sticky lg:top-32">
                    <h2 class="text-sm font-semibold text-ink">Save with a bundle</h2>
                    @foreach ($product->bundles as $bundle)
                        <x-storefront.bundle-card :bundle="$bundle" />
                    @endforeach
                </div>
            @endif
        </aside>
    </div>

    @if ($product->related->isNotEmpty())
        <section class="section border-t border-zinc-200 bg-zinc-50/60">
            <div class="container-page">
                <h2 class="section-title">Related products</h2>
                <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($product->related->take(3) as $related)
                        <x-storefront.product-card :product="$related" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Mobile purchase bar --}}
    @if ($checkoutUrl)
        <div class="sticky bottom-0 z-30 border-t border-zinc-200 bg-white/95 p-3 backdrop-blur lg:hidden">
            <div class="flex items-center gap-3">
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium text-ink">{{ $product->name }}</p>
                    <p class="text-sm text-zinc-600">{{ money($pricing['price_cents']) }}</p>
                </div>
                <a href="{{ $checkoutUrl }}" class="btn-accent" rel="nofollow">Buy now</a>
            </div>
        </div>
    @endif
@endsection
