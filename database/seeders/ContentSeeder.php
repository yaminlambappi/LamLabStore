<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Page;
use Illuminate\Database\Seeder;

/**
 * Starter storefront content. Existing pages and FAQs are never overwritten.
 * Legal pages are created as drafts: review them for your business and
 * jurisdiction before publishing.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->pages() as $slug => $page) {
            Page::firstOrCreate(['slug' => $slug], $page);
        }

        if (Faq::query()->doesntExist()) {
            foreach ($this->faqs() as $index => [$group, $question, $answer]) {
                Faq::create(['group' => $group, 'question' => $question, 'answer' => $answer, 'sort_order' => $index, 'is_published' => true]);
            }
        }
    }

    private function pages(): array
    {
        $legalNote = "> **Draft for review.** Have this policy checked for your business and jurisdiction before publishing.\n\n";

        return [
            'about' => [
                'title' => 'About LamLab',
                'summary' => 'An independent studio building premium digital products for founders, creators and teams.',
                'footer_group' => 'company',
                'sort_order' => 1,
                'is_published' => true,
                'body' => <<<'MD'
LamLab is an independent digital-product company. We design and build templates, starter kits, SaaS boilerplates, business systems and UI/UX asset libraries for people who would rather spend their time on their own work than on rebuilding the same foundations.

## How we work

- **Focused products.** Each product starts from a specific job to be done.
- **Careful engineering.** Clean structure, consistent conventions and sensible defaults.
- **Real documentation.** Setup guides and reference material ship with every product.
- **Versioned releases.** Every update comes with a changelog.

## Buying from LamLab

Checkout and payments are handled securely by [Gumroad](https://gumroad.com). You get instant access to your files after purchase, and your LamLab library keeps your downloads, documentation and license details in one place.

Questions? [Get in touch](/contact).
MD,
            ],
            'support' => [
                'title' => 'Support',
                'summary' => 'Help with setup, downloads, licensing and purchases.',
                'footer_group' => 'support',
                'sort_order' => 1,
                'is_published' => true,
                'body' => <<<'MD'
## Before you contact us

- **Downloads:** your Gumroad receipt email contains your download link. You can also sign in to your [LamLab library](/account) with the email address you purchased with.
- **Documentation:** each product page links to its documentation and installation guide.
- **Common questions:** see the [FAQ](/faq).

## Contact support

Use the [contact form](/contact) and choose **Product support**. Include your order reference (it starts with `LL-` and appears in your confirmation email) or the email address you purchased with, the product name and version, and a description of what you're seeing.

## What support covers

Support covers questions about installing and using a product as documented, and problems with downloads or purchases. Custom development and changes to your own code are not included.
MD,
            ],
            'licensing' => [
                'title' => 'Licensing & usage terms',
                'summary' => 'How you may use LamLab products.',
                'footer_group' => 'legal',
                'sort_order' => 1,
                'is_published' => false,
                'body' => $legalNote . <<<'MD'
Each product page states the license that applies to it. Unless a product page says otherwise, the following terms apply.

## What you can do

- Use the product to create projects for yourself or for a client.
- Modify the product and combine it with your own work.

## What you can't do

- Resell, redistribute, sublicense or share the product's source files, in original or modified form, including as part of another template, kit or asset library.
- Make the product's files publicly available, for example in a public code repository.
- Claim the original product as your own work.

## Ownership

LamLab retains ownership of the products. Purchasing grants you a license to use them under these terms; it does not transfer ownership.

## Questions

If you're unsure whether your use is covered, [contact us](/contact) before using the product.
MD,
            ],
            'privacy-policy' => [
                'title' => 'Privacy Policy',
                'summary' => 'What personal data we collect and how we use it.',
                'footer_group' => 'legal',
                'sort_order' => 2,
                'is_published' => false,
                'body' => $legalNote . <<<'MD'
## Who we are

LamLab ("we", "us") operates this website. Contact us through the [contact page](/contact).

## Data we collect

- **Purchases:** when you buy through Gumroad, Gumroad shares your email address, name (if provided), purchase details and country with us so we can provide your products and support. Gumroad processes your payment; we never receive your full card details.
- **Contact and support:** your name, email address and the content of your message.
- **Newsletter:** your email address and confirmation status, only if you subscribe and confirm.
- **Usage data:** basic server logs and aggregated page-view counts used to improve the site.

## How we use it

To deliver products and downloads, provide support, send transactional emails (such as purchase confirmations and sign-in links), send the newsletter if you opted in, prevent fraud and abuse, and meet legal obligations.

## Sharing

We share data only with service providers that help us run the business (such as Gumroad, email delivery and hosting providers) or when required by law. We do not sell personal data.

## Retention

We keep purchase records for as long as needed for accounting and legal purposes, and other data only as long as necessary for the purposes above.

## Your rights

Depending on where you live, you may have the right to access, correct, delete or export your data, and to object to or restrict certain processing. To make a request, [contact us](/contact). You can unsubscribe from the newsletter at any time using the link in every email.

## Changes

We will update this page when our practices change.
MD,
            ],
            'terms' => [
                'title' => 'Terms and Conditions',
                'summary' => 'The terms that apply when you use this website and buy our products.',
                'footer_group' => 'legal',
                'sort_order' => 3,
                'is_published' => false,
                'body' => $legalNote . <<<'MD'
## Agreement

By using this website or purchasing a product, you agree to these terms, our [licensing terms](/licensing), [refund policy](/refund-policy) and [privacy policy](/privacy-policy).

## Purchases

Products are sold through Gumroad, which acts as the payment processor and merchant of record for checkout. Prices are shown in US dollars; applicable taxes are calculated at checkout. Your purchase is complete when Gumroad confirms payment.

## Digital products

Products are delivered digitally as described in our [delivery policy](/delivery-policy). Product descriptions, previews and documentation describe what is included; we aim to keep them accurate and up to date.

## Accounts

Your LamLab library is accessed with one-time sign-in links sent to your purchase email address. Keep access to that mailbox secure.

## Acceptable use

Don't misuse the website, attempt to access other customers' data or files, or interfere with the service.

## Liability

Products are provided as described. To the extent permitted by law, we are not liable for indirect or consequential losses arising from their use.

## Changes

We may update these terms. The version published on this page applies.
MD,
            ],
            'refund-policy' => [
                'title' => 'Refund Policy',
                'summary' => 'When and how refunds are available.',
                'footer_group' => 'legal',
                'sort_order' => 4,
                'is_published' => false,
                'body' => $legalNote . <<<'MD'
Because our products are digital and delivered instantly, please review the product page, preview and documentation before purchasing.

## Requesting a refund

If a product doesn't work as described and we can't resolve the problem, [contact us](/contact) within **14 days** of purchase with your order reference and a description of the issue.

## How refunds are issued

Approved refunds are processed through Gumroad to your original payment method. When a purchase is refunded, access to the product's downloads in your LamLab library ends.

## Statutory rights

This policy does not affect any rights you have under the consumer law that applies to you.
MD,
            ],
            'delivery-policy' => [
                'title' => 'Digital Product Delivery Policy',
                'summary' => 'How and when you receive your products.',
                'footer_group' => 'legal',
                'sort_order' => 5,
                'is_published' => false,
                'body' => $legalNote . <<<'MD'
## Instant delivery

All LamLab products are digital. No physical goods are shipped.

1. Complete checkout on Gumroad.
2. Gumroad emails your receipt with download access immediately after payment.
3. Once Gumroad confirms the payment to us, we email a confirmation with a link to your LamLab library, where your files, documentation and license details are available.

## If you haven't received your files

Check your spam folder for emails from Gumroad and LamLab. You can request a new library sign-in link at [/account](/account) using your purchase email address. If you still can't access your purchase, [contact support](/contact) with your Gumroad receipt.

## Updates

When we release a new version of a product you own, the latest files are made available through Gumroad and your LamLab library.
MD,
            ],
        ];
    }

    private function faqs(): array
    {
        return [
            ['purchasing', 'How do I pay?', 'Checkout is handled by Gumroad, which accepts major credit and debit cards and PayPal where available. Prices are in US dollars, and any applicable taxes are calculated at checkout.'],
            ['purchasing', 'Can I use a discount code?', 'Yes. Enter the code on the product page to see your discounted price, then continue to checkout — the code is applied automatically. Codes may be limited to certain products or dates.'],
            ['delivery', 'How do I get my files after buying?', 'Gumroad emails your receipt with download access immediately. We also email a link to your LamLab library, where your files, documentation and license key (if any) are kept together.'],
            ['delivery', 'How do I sign in to my library?', 'Go to [your account](/account) and enter the email address you purchased with. We will email you a one-time sign-in link — no password needed.'],
            ['licensing', 'Can I use a product for client work?', 'Each product page states its license. Most products allow use in your own and client projects, but not reselling or redistributing the source files. See [Licensing](/licensing) for details.'],
            ['support', 'Do I get updates?', 'When a new version of a product you own is released, the updated files are available in your library and through Gumroad, and we email you a summary of what changed.'],
            ['support', 'How do I get help?', 'Use the [contact form](/contact) and choose "Product support". Include your order reference so we can help quickly.'],
        ];
    }
}
