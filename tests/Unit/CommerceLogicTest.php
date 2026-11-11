<?php

use App\Models\Discount;
use App\Models\Product;
use App\Services\Commerce\CheckoutUrl;
use App\Services\Gumroad\InvalidWebhookException;
use App\Services\Gumroad\PingSignature;
use App\Services\Gumroad\SaleData;
use App\Support\Markdown;
use App\Support\Money;

it('verifies Gumroad ping signatures', function () {
    $body = 'sale_id=abc&price=4900';
    $now = 1_751_472_000;
    $header = PingSignature::sign($body, 'secret', $now);

    expect(PingSignature::verify($header, $body, 'secret', 300, $now))->toBe(PingSignature::VALID)
        ->and(PingSignature::verify($header, $body . '&tampered=1', 'secret', 300, $now))->toBe(PingSignature::INVALID)
        ->and(PingSignature::verify($header, $body, 'other-secret', 300, $now))->toBe(PingSignature::INVALID)
        ->and(PingSignature::verify($header, $body, 'secret', 300, $now + 301))->toBe(PingSignature::STALE)
        ->and(PingSignature::verify('t=abc,v1=zz', $body, 'secret', 300, $now))->toBe(PingSignature::INVALID)
        ->and(PingSignature::verify(null, $body, 'secret'))->toBe(PingSignature::ABSENT)
        ->and(PingSignature::verify($header, $body, null))->toBe(PingSignature::NOT_CONFIGURED);
});

it('builds Gumroad checkout links with offer codes', function () {
    $product = new Product(['gumroad_url' => 'https://lamlab.gumroad.com/l/solo-ops/']);
    $discount = new Discount(['code' => 'save20']);

    expect(CheckoutUrl::for($product))->toBe('https://lamlab.gumroad.com/l/solo-ops?wanted=true')
        ->and(CheckoutUrl::for($product, $discount))->toBe('https://lamlab.gumroad.com/l/solo-ops/SAVE20?wanted=true')
        ->and(CheckoutUrl::for(new Product(['gumroad_url' => 'http://insecure.test/l/x'])))->toBeNull()
        ->and(CheckoutUrl::for(new Product(['gumroad_url' => null])))->toBeNull()
        ->and(CheckoutUrl::permalink('https://lamlab.gumroad.com/l/solo-ops'))->toBe('solo-ops')
        ->and(CheckoutUrl::permalink('https://store.lamlab.me/solo-ops'))->toBe('solo-ops');
});

it('calculates percentage and fixed discounts without going negative', function () {
    $percent = new Discount(['type' => 'percent', 'value' => 25]);
    $fixed = new Discount(['type' => 'fixed', 'value' => 1500]);

    expect($percent->discountedCents(10000))->toBe(7500)
        ->and($fixed->discountedCents(10000))->toBe(8500)
        ->and($fixed->discountedCents(1000))->toBe(0)
        ->and(Discount::normalizeCode(' launch-2026! '))->toBe('LAUNCH2026');
});

it('reports why a discount is unavailable', function () {
    expect((new Discount(['is_active' => false]))->unavailableReason())->toContain('not active')
        ->and((new Discount(['is_active' => true, 'starts_at' => now()->addDay()]))->unavailableReason())->toContain('not valid yet')
        ->and((new Discount(['is_active' => true, 'ends_at' => now()->subDay()]))->unavailableReason())->toContain('expired')
        ->and((new Discount(['is_active' => true, 'usage_limit' => 2, 'used_count' => 2]))->unavailableReason())->toContain('usage limit')
        ->and((new Discount(['is_active' => true, 'used_count' => 0]))->unavailableReason())->toBeNull();
});

it('applies sale prices only inside the sale window', function () {
    $product = new Product(['price_cents' => 5000, 'sale_price_cents' => 3000]);
    expect($product->effectivePriceCents())->toBe(3000);

    $product->sale_ends_at = now()->subMinute();
    expect($product->effectivePriceCents())->toBe(5000);

    $product->sale_ends_at = null;
    $product->sale_starts_at = now()->addDay();
    expect($product->effectivePriceCents())->toBe(5000);

    $product->sale_starts_at = null;
    $product->sale_price_cents = 6000;
    expect($product->isOnSale())->toBeFalse();
});

it('formats money', function () {
    expect(Money::format(4900))->toBe('$49')
        ->and(Money::format(4950))->toBe('$49.50')
        ->and(Money::toCents('49.99'))->toBe(4999)
        ->and(Money::toCents(''))->toBeNull()
        ->and(Money::toDecimal(4999))->toBe('49.99');
});

it('parses Gumroad ping payloads defensively', function () {
    $sale = SaleData::fromPing([
        'sale_id' => 'abc', 'email' => ' Buyer@Example.COM ', 'product_id' => 'p1', 'price' => '4900', 'currency' => 'usd',
        'refunded' => 'false', 'test' => 'true', 'ip_country' => 'bd', 'quantity' => '2', 'offer_code' => 'SAVE',
    ]);

    expect($sale->email)->toBe('buyer@example.com')
        ->and($sale->priceCents)->toBe(4900)
        ->and($sale->listedCurrency)->toBe('USD')
        ->and($sale->isTest)->toBeTrue()
        ->and($sale->refunded)->toBeFalse()
        ->and($sale->ipCountry)->toBe('BD')
        ->and($sale->quantity)->toBe(2)
        ->and($sale->resource)->toBe('sale');

    expect(fn () => SaleData::fromPing(['email' => 'x@example.com', 'product_id' => 'p']))->toThrow(InvalidWebhookException::class)
        ->and(fn () => SaleData::fromPing(['sale_id' => 'a', 'email' => 'x@example.com']))->toThrow(InvalidWebhookException::class);

    $refund = SaleData::fromPing(['sale_id' => 'a', 'email' => 'x@example.com', 'product_id' => 'p', 'price' => '1000', 'resource_name' => 'refund']);
    expect($refund->refunded)->toBeTrue()->and($refund->refundedCents())->toBe(1000);
});

it('computes partial refunds from the API sale', function () {
    $sale = SaleData::fromApi(['id' => 's', 'email' => 'x@example.com', 'price' => 5000, 'currency' => 'usd', 'partially_refunded' => true, 'amount_refundable_in_currency' => '30.00']);

    expect($sale->partiallyRefunded)->toBeTrue()->and($sale->refundedCents())->toBe(2000);
});

it('strips HTML and unsafe links from markdown', function () {
    $html = (string) Markdown::render('**Bold** <img src=x onerror=alert(1)> [x](javascript:alert(1)) [ok](https://example.com)');

    expect($html)->toContain('<strong>Bold</strong>')
        ->not->toContain('onerror')
        ->not->toContain('javascript:')
        ->toContain('href="https://example.com"')
        ->toContain('rel="noopener noreferrer"');
});
