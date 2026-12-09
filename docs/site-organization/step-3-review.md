# Steps 1–3 review

The homepage now shows the first price in the hero and puts the five package rows immediately beneath it. At 375px the first price starts at 428px, compared with 2,102px before. At 1440px it starts at 467px, compared with 2,211px before.

[Homepage comparison at 375px](comparisons/home-mobile.png) · [Intake comparison at 375px](comparisons/intake-mobile.png) · [Chatbot offer comparison at 1440px](comparisons/chatbot-desktop.png)

## Buying-path changes

- The header links to Offers, Services, Portfolio, About and Contact, with Start a project as the main action. Demos appears between Offers and Services when media is available. The stack and studio statement moved to About.
- The comparison page lists five packages. Four offer detail pages share deliverables, audience, illustrated process, sample or sample request, pricing, scope boundaries, payment, revisions, delivery, five questions and mobile booking. Both video tiers keep their existing booking keys.
- The sample gallery supports category links, portrait and landscape clips, optional captions and offer-specific previews. The local catalogue has zero clips. No demonstration recordings, client claims or testimonials were added.
- On mobile the intake fields use the full available 330px, and the submit button is 50px tall. Offer and sample links prefill the inquiry. The FAQ starts with five booking questions. Existing library URLs redirect to support contact, and recognized starter directions on Support, Delivery and FAQ were retired.
- The disabled Insights flag covers the footer, sitemap, index and article URLs. The existing “Body text.” post was moved back to draft in the local database. The portfolio no longer displays its default publishing-status sentence.

## Verification

- Compared the 51 baseline states with the same 1440 × 900 and 375 × 812 viewports, settled fonts and reduced motion. Added both widths for the two new routes. All 106 after screenshots fit their viewport widths. No browser errors appeared on successful responses. The three gated Insights URLs and the missing-page check intentionally returned 404.
- Followed the homepage offer link, opened the custom-system detail page, clicked Book this and typed into the correctly prefilled form with normal motion enabled at both widths. Checked 728 internal source–destination pairs covering 49 URLs and fragment targets, with no broken destination in that crawl.
- Laravel passed 77 tests and 478 assertions. The production build succeeded, and Pint passed all 265 files. Chatbot tests used a simulated provider; the local screenshots show the disabled state.
- The content migration and two previously pending booking/chatbot migrations ran on the local database. Production has not been changed. The remaining product-oriented legal wording identified in the baseline is still pending owner review.

## Full-page screenshots

Each row links to original screenshots. New pages have no baseline image. Subscriber screens use an isolated example identity. API documentation and health checks are included as utility references.

| URL | Before 375px | After 375px | Before 1440px | After 1440px |
| --- | --- | --- | --- | --- |
| `/` | [Before](before/home-375.png) | [After](after/home-375.png) | [Before](before/home-1440.png) | [After](after/home-1440.png) |
| `/faq` | [Before](before/faq-375.png) | [After](after/faq-375.png) | [Before](before/faq-1440.png) | [After](after/faq-1440.png) |
| `/contact` | [Before](before/contact-375.png) | [After](after/contact-375.png) | [Before](before/contact-1440.png) | [After](after/contact-1440.png) |
| `/services` | [Before](before/services-375.png) | [After](after/services-375.png) | [Before](before/services-1440.png) | [After](after/services-1440.png) |
| `/portfolio` | [Before](before/portfolio-375.png) | [After](after/portfolio-375.png) | [Before](before/portfolio-1440.png) | [After](after/portfolio-1440.png) |
| `/start` | [Before](before/start-375.png) | [After](after/start-375.png) | [Before](before/start-1440.png) | [After](after/start-1440.png) |
| `/blog` | [Before](before/blog-375.png) | [After](after/blog-375.png) | [Before](before/blog-1440.png) | [After](after/blog-1440.png) |
| `/about` | [Before](before/about-375.png) | [After](after/about-375.png) | [Before](before/about-1440.png) | [After](after/about-1440.png) |
| `/support` | [Before](before/support-375.png) | [After](after/support-375.png) | [Before](before/support-1440.png) | [After](after/support-1440.png) |
| `/licensing` | [Before](before/licensing-375.png) | [After](after/licensing-375.png) | [Before](before/licensing-1440.png) | [After](after/licensing-1440.png) |
| `/privacy-policy` | [Before](before/privacy-policy-375.png) | [After](after/privacy-policy-375.png) | [Before](before/privacy-policy-1440.png) | [After](after/privacy-policy-1440.png) |
| `/terms` | [Before](before/terms-375.png) | [After](after/terms-375.png) | [Before](before/terms-1440.png) | [After](after/terms-1440.png) |
| `/refund-policy` | [Before](before/refund-policy-375.png) | [After](after/refund-policy-375.png) | [Before](before/refund-policy-1440.png) | [After](after/refund-policy-1440.png) |
| `/delivery-policy` | [Before](before/delivery-policy-375.png) | [After](after/delivery-policy-375.png) | [Before](before/delivery-policy-1440.png) | [After](after/delivery-policy-1440.png) |
| `/blog/setting-up-your-workspace` | [Before](before/blog--setting-up-your-workspace-375.png) | [After](after/blog--setting-up-your-workspace-375.png) | [Before](before/blog--setting-up-your-workspace-1440.png) | [After](after/blog--setting-up-your-workspace-1440.png) |
| `/blog/how-we-version-products` | [Before](before/blog--how-we-version-products-375.png) | [After](after/blog--how-we-version-products-375.png) | [Before](before/blog--how-we-version-products-1440.png) | [After](after/blog--how-we-version-products-1440.png) |
| `/services/custom-software-development` | [Before](before/services--custom-software-development-375.png) | [After](after/services--custom-software-development-375.png) | [Before](before/services--custom-software-development-1440.png) | [After](after/services--custom-software-development-1440.png) |
| `/services/full-stack-web-development` | [Before](before/services--full-stack-web-development-375.png) | [After](after/services--full-stack-web-development-375.png) | [Before](before/services--full-stack-web-development-1440.png) | [After](after/services--full-stack-web-development-1440.png) |
| `/services/backend-and-api-engineering` | [Before](before/services--backend-and-api-engineering-375.png) | [After](after/services--backend-and-api-engineering-375.png) | [Before](before/services--backend-and-api-engineering-1440.png) | [After](after/services--backend-and-api-engineering-1440.png) |
| `/services/ai-powered-solutions` | [Before](before/services--ai-powered-solutions-375.png) | [After](after/services--ai-powered-solutions-375.png) | [Before](before/services--ai-powered-solutions-1440.png) | [After](after/services--ai-powered-solutions-1440.png) |
| `/services/saas-and-product-engineering` | [Before](before/services--saas-and-product-engineering-375.png) | [After](after/services--saas-and-product-engineering-375.png) | [Before](before/services--saas-and-product-engineering-1440.png) | [After](after/services--saas-and-product-engineering-1440.png) |
| `/offers/ai-video-trailers` | [Before](before/offers--ai-video-trailers-375.png) | [After](after/offers--ai-video-trailers-375.png) | [Before](before/offers--ai-video-trailers-1440.png) | [After](after/offers--ai-video-trailers-1440.png) |
| `/offers/website-chatbots` | [Before](before/offers--website-chatbots-375.png) | [After](after/offers--website-chatbots-375.png) | [Before](before/offers--website-chatbots-1440.png) | [After](after/offers--website-chatbots-1440.png) |
| `/offers/landing-pages` | [Before](before/offers--landing-pages-375.png) | [After](after/offers--landing-pages-375.png) | [Before](before/offers--landing-pages-1440.png) | [After](after/offers--landing-pages-1440.png) |
| `/demos` | [Before](before/demos-375.png) | [After](after/demos-375.png) | [Before](before/demos-1440.png) | [After](after/demos-1440.png) |
| `/login` | [Before](before/login-375.png) | [After](after/login-375.png) | [Before](before/login-1440.png) | [After](after/login-1440.png) |
| `/forgot-password` | [Before](before/forgot-password-375.png) | [After](after/forgot-password-375.png) | [Before](before/forgot-password-1440.png) | [After](after/forgot-password-1440.png) |
| `/reset-password/audit-example` | [Before](before/reset-password--audit-example-375.png) | [After](after/reset-password--audit-example-375.png) | [Before](before/reset-password--audit-example-1440.png) | [After](after/reset-password--audit-example-1440.png) |
| `/pages/about` | [Before](before/pages--about-375.png) | [After](after/pages--about-375.png) | [Before](before/pages--about-1440.png) | [After](after/pages--about-1440.png) |
| `/pages/support` | [Before](before/pages--support-375.png) | [After](after/pages--support-375.png) | [Before](before/pages--support-1440.png) | [After](after/pages--support-1440.png) |
| `/pages/terms` | [Before](before/pages--terms-375.png) | [After](after/pages--terms-375.png) | [Before](before/pages--terms-1440.png) | [After](after/pages--terms-1440.png) |
| `/pages/licensing` | [Before](before/pages--licensing-375.png) | [After](after/pages--licensing-375.png) | [Before](before/pages--licensing-1440.png) | [After](after/pages--licensing-1440.png) |
| `/pages/refund-policy` | [Before](before/pages--refund-policy-375.png) | [After](after/pages--refund-policy-375.png) | [Before](before/pages--refund-policy-1440.png) | [After](after/pages--refund-policy-1440.png) |
| `/pages/privacy-policy` | [Before](before/pages--privacy-policy-375.png) | [After](after/pages--privacy-policy-375.png) | [Before](before/pages--privacy-policy-1440.png) | [After](after/pages--privacy-policy-1440.png) |
| `/pages/delivery-policy` | [Before](before/pages--delivery-policy-375.png) | [After](after/pages--delivery-policy-375.png) | [Before](before/pages--delivery-policy-1440.png) | [After](after/pages--delivery-policy-1440.png) |
| `/contact?type=support` | [Before](before/contact-type-support-375.png) | [After](after/contact-type-support-375.png) | [Before](before/contact-type-support-1440.png) | [After](after/contact-type-support-1440.png) |
| `/start?offer=custom-system` | [Before](before/start-offer-custom-system-375.png) | [After](after/start-offer-custom-system-375.png) | [Before](before/start-offer-custom-system-1440.png) | [After](after/start-offer-custom-system-1440.png) |
| `/start?offer=landing-page` | [Before](before/start-offer-landing-page-375.png) | [After](after/start-offer-landing-page-375.png) | [Before](before/start-offer-landing-page-1440.png) | [After](after/start-offer-landing-page-1440.png) |
| `/start?offer=sci-fi-teaser` | [Before](before/start-offer-sci-fi-teaser-375.png) | [After](after/start-offer-sci-fi-teaser-375.png) | [Before](before/start-offer-sci-fi-teaser-1440.png) | [After](after/start-offer-sci-fi-teaser-1440.png) |
| `/start?offer=sci-fi-trailer` | [Before](before/start-offer-sci-fi-trailer-375.png) | [After](after/start-offer-sci-fi-trailer-375.png) | [Before](before/start-offer-sci-fi-trailer-1440.png) | [After](after/start-offer-sci-fi-trailer-1440.png) |
| `/start?offer=website-chatbot` | [Before](before/start-offer-website-chatbot-375.png) | [After](after/start-offer-website-chatbot-375.png) | [Before](before/start-offer-website-chatbot-1440.png) | [After](after/start-offer-website-chatbot-1440.png) |
| `/start?service=1` | [Before](before/start-service-1-375.png) | [After](after/start-service-1-375.png) | [Before](before/start-service-1-1440.png) | [After](after/start-service-1-1440.png) |
| `/start?service=2` | [Before](before/start-service-2-375.png) | [After](after/start-service-2-375.png) | [Before](before/start-service-2-1440.png) | [After](after/start-service-2-1440.png) |
| `/start?service=3` | [Before](before/start-service-3-375.png) | [After](after/start-service-3-375.png) | [Before](before/start-service-3-1440.png) | [After](after/start-service-3-1440.png) |
| `/start?service=4` | [Before](before/start-service-4-375.png) | [After](after/start-service-4-375.png) | [Before](before/start-service-4-1440.png) | [After](after/start-service-4-1440.png) |
| `/start?service=5` | [Before](before/start-service-5-375.png) | [After](after/start-service-5-375.png) | [Before](before/start-service-5-1440.png) | [After](after/start-service-5-1440.png) |
| `/newsletter/confirm/audit-example` | [Before](before/newsletter--confirm--audit-example-375.png) | [After](after/newsletter--confirm--audit-example-375.png) | [Before](before/newsletter--confirm--audit-example-1440.png) | [After](after/newsletter--confirm--audit-example-1440.png) |
| `/newsletter/unsubscribe/audit-example` | [Before](before/newsletter--unsubscribe--audit-example-375.png) | [After](after/newsletter--unsubscribe--audit-example-375.png) | [Before](before/newsletter--unsubscribe--audit-example-1440.png) | [After](after/newsletter--unsubscribe--audit-example-1440.png) |
| `/docs/api` | [Before](before/docs--api-375.png) | [After](after/docs--api-375.png) | [Before](before/docs--api-1440.png) | [After](after/docs--api-1440.png) |
| `/up` | [Before](before/up-375.png) | [After](after/up-375.png) | [Before](before/up-1440.png) | [After](after/up-1440.png) |
| `/audit-missing` | [Before](before/audit-missing-375.png) | [After](after/audit-missing-375.png) | [Before](before/audit-missing-1440.png) | [After](after/audit-missing-1440.png) |
| `/offers` | New page | [After](after/offers-375.png) | New page | [After](after/offers-1440.png) |
| `/offers/custom-systems` | New page | [After](after/offers--custom-systems-375.png) | New page | [After](after/offers--custom-systems-1440.png) |
