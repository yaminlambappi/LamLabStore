{{-- Shared product grid with sorting. Expects $products (paginator), $sorts, $sort. --}}
<div class="flex flex-wrap items-center justify-between gap-4">
    <p class="text-sm text-zinc-500">
        @if ($products->total() > 0)
            Showing {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }} {{ \Illuminate\Support\Str::plural('product', $products->total()) }}
        @endif
    </p>
    @if ($products->total() > 1)
        <form method="GET" class="flex items-center gap-2">
            @foreach (request()->except(['sort', 'page']) as $key => $value)
                @if (is_string($value))
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endif
            @endforeach
            <label for="sort" class="text-sm text-zinc-500">Sort by</label>
            <select id="sort" name="sort" class="input w-auto py-2 pr-9" onchange="this.form.submit()">
                @foreach ($sorts as $value => $label)
                    <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <noscript><button class="btn-secondary">Apply</button></noscript>
        </form>
    @endif
</div>

@if ($products->isNotEmpty())
    <div class="mt-8 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($products as $product)
            <x-storefront.product-card :product="$product" heading-level="h2" />
        @endforeach
    </div>
    @include('storefront.partials.pagination', ['paginator' => $products])
@endif
