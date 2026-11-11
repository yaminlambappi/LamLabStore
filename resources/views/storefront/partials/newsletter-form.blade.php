@php($compact = $compact ?? false)
<div>
    @unless ($compact)
        <h2 class="section-title">{{ $integrations->newsletter_title }}</h2>
        <p class="mt-3 text-zinc-600">{{ $integrations->newsletter_body }}</p>
    @else
        <h2 class="text-sm font-semibold text-ink">{{ $integrations->newsletter_title }}</h2>
        <p class="mt-1 text-sm text-zinc-600">{{ $integrations->newsletter_body }}</p>
    @endunless

    @if (session('newsletter_status'))
        <p class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-800" role="status">{{ session('newsletter_status') }}</p>
    @else
        <form action="{{ route('storefront.newsletter.subscribe') }}" method="POST" class="{{ $compact ? 'mt-3' : 'mt-6' }} flex max-w-md flex-col gap-2 sm:flex-row">
            @csrf
            <input type="hidden" name="source" value="{{ $source ?? 'website' }}">
            <div class="hidden" aria-hidden="true"><label>Leave empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
            <label for="newsletter-email-{{ $source ?? 'site' }}" class="sr-only">Email address</label>
            <input id="newsletter-email-{{ $source ?? 'site' }}" type="email" name="email" required autocomplete="email" placeholder="you@example.com" class="input flex-1" value="{{ old('email') }}">
            <button type="submit" class="btn-primary shrink-0">Subscribe</button>
        </form>
        @error('email')
            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
        @enderror
    @endif
</div>
