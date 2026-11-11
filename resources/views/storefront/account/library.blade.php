@extends('storefront.layouts.app', ['private' => true])

@section('content')
    <section class="border-b border-zinc-200 bg-zinc-50/60">
        <div class="container-page flex flex-wrap items-end justify-between gap-4 py-10">
            <div>
                <p class="text-sm text-zinc-500">Signed in as {{ $customer->email }}</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight">Your library</h1>
            </div>
            <form method="POST" action="{{ route('storefront.account.logout') }}">
                @csrf
                <button class="btn-secondary">Sign out</button>
            </form>
        </div>
    </section>

    <div class="container-page py-10">
        <h2 class="text-lg font-semibold">Products</h2>
        @if ($products->isNotEmpty())
            <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($products as $product)
                    <a href="{{ route('storefront.account.product', $product->slug) }}" class="card group flex flex-col overflow-hidden hover:border-zinc-300">
                        @if ($cover = $product->coverUrl('thumb'))
                            <img src="{{ $cover }}" alt="" class="aspect-[4/3] w-full border-b border-zinc-100 object-cover" loading="lazy" width="480" height="360">
                        @endif
                        <div class="flex flex-1 flex-col p-5">
                            <h3 class="font-semibold text-ink group-hover:underline underline-offset-4">{{ $product->name }}</h3>
                            <p class="mt-1 text-sm text-zinc-500">
                                {{ $product->assets->count() }} {{ \Illuminate\Support\Str::plural('file', $product->assets->count()) }}
                                @if ($product->current_version) · v{{ $product->current_version }} @endif
                            </p>
                            <span class="mt-auto pt-4 text-sm font-medium text-brand-700">Open →</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="mt-5 rounded-2xl border border-dashed border-zinc-300 px-6 py-10 text-center text-zinc-600">
                No active products in your library. If you've just purchased, your library updates as soon as Gumroad confirms the payment. Your Gumroad receipt always contains your download link.
            </div>
        @endif

        <h2 class="mt-14 text-lg font-semibold">Order history</h2>
        <div class="mt-5 overflow-x-auto rounded-2xl border border-zinc-200">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50 text-zinc-500">
                    <tr><th class="px-4 py-3 font-medium">Order</th><th class="px-4 py-3 font-medium">Product</th><th class="px-4 py-3 font-medium">Date</th><th class="px-4 py-3 font-medium">Amount</th><th class="px-4 py-3 font-medium">Status</th></tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="px-4 py-3 font-medium text-ink">{{ $order->reference }}</td>
                            <td class="px-4 py-3">{{ $order->product_name }}</td>
                            <td class="px-4 py-3">{{ $order->purchased_at->format('j M Y') }}</td>
                            <td class="px-4 py-3">{{ $order->formattedAmount() }}</td>
                            <td class="px-4 py-3">
                                @php($label = \App\Models\Order::STATUSES[$order->status] ?? $order->status)
                                <span @class(['badge', 'bg-emerald-50 text-emerald-700' => $order->grantsAccess(), 'bg-zinc-100 text-zinc-600' => ! $order->grantsAccess()])>{{ $order->access_revoked_at ? 'Access revoked' : $label }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-zinc-500">No orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p class="mt-4 text-sm text-zinc-500">Need help with an order? <a href="{{ route('storefront.contact', ['type' => 'support']) }}" class="link">Contact support</a> and include the order reference.</p>
    </div>
@endsection
