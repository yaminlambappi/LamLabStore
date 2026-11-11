<?php

use App\Mail\AdminOrderNotificationMail;
use App\Mail\ContactEnquiryAcknowledgementMail;
use App\Mail\ContactEnquiryReceivedMail;
use App\Mail\CustomerLoginLinkMail;
use App\Mail\EnquiryReplyMail;
use App\Mail\NewsletterConfirmationMail;
use App\Mail\ProductUpdateMail;
use App\Mail\PurchaseConfirmationMail;
use App\Models\ContactEnquiry;
use App\Models\NewsletterSubscriber;
use App\Models\Product;
use App\Models\ProductVersion;

it('renders every email template with real data', function () {
    $product = Product::factory()->published()->create(['name' => 'Ghostwriter Copywriting OS', 'documentation_url' => 'https://docs.lamlab.me/ghostwriter']);
    $customer = customerOwning($product);
    $order = $customer->orders()->with('items.product', 'customer')->first();
    $enquiry = ContactEnquiry::factory()->create(['subject' => 'Licensing question', 'order_reference' => $order->reference]);
    $reply = $enquiry->replies()->create(['body' => 'Yes — **client work** is allowed.']);
    $version = ProductVersion::factory()->create(['product_id' => $product->id, 'version' => '1.2.0', 'release_notes' => '- New templates']);
    $subscriber = NewsletterSubscriber::factory()->create();

    expect((new PurchaseConfirmationMail($order, 'https://lamlab.test/account/authenticate/1/token'))->render())
        ->toContain($order->reference)->toContain('Ghostwriter Copywriting OS')->toContain('https://docs.lamlab.me/ghostwriter');
    expect((new CustomerLoginLinkMail($customer, 'https://lamlab.test/link', 30))->render())->toContain('30 minutes');
    expect((new AdminOrderNotificationMail($order, 'new'))->render())->toContain($customer->email);
    expect((new ContactEnquiryReceivedMail($enquiry))->render())->toContain('Licensing question');
    expect((new ContactEnquiryAcknowledgementMail($enquiry))->render())->toContain('Licensing question');
    expect((new EnquiryReplyMail($enquiry, $reply))->render())->toContain('client work</strong>');
    expect((new ProductUpdateMail($product, $version, 'https://lamlab.test/library'))->render())->toContain('1.2.0')->toContain('New templates');
    expect((new NewsletterConfirmationMail($subscriber))->render())->toContain(route('storefront.newsletter.confirm', $subscriber->token));
});
