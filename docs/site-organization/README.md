# LamLab storefront organization audit

**Approval gate · 9 December 2026.** On a 375px screen, a visitor scrolls about 2,102px to see the first homepage price. Visitors who already know what they want can book five packages, but the main navigation offers no way to compare them. The fastest improvement is to put an offers link in the hero, move the existing price rows directly below it, and give each row adjacent details and booking links. The current artwork, palette and component styles can support that change.

[Before screenshots and measured page sizes](before.md) · [Complete Laravel route register](routes.md)

## Baseline and coverage

- Started from a clean `storefront-launch` at `2e439f2` and created `site-organization`. The audit uses the local published MySQL content, built production assets and Chromium. Production content and server configuration may differ.
- `php artisan test` passed 75 tests and 455 assertions in 14.50s. `npm run build` passed in 1.17s with the existing Browserslist data-age notice. The storefront JavaScript baseline is 12.10 kB gzipped. Measure future additions separately against the 15 kB delta limit.
- Enumerated the registered routes, expanded the sitemap's published slugs, followed internal links and captured full pages at 1440 × 900 and 375 × 812 with reduced motion and settled fonts. This gives a repeatable reference for layout and poster art. Motion behavior and Lighthouse scores belong to the subsequent quality gate.
- The canonical storefront pages, seven CMS aliases, guest entry forms, linked inquiry variants and newsletter screens fitted the viewport at both widths. They reported no broken images or browser console errors during capture. That width check measures the document, so it did not detect the collapsed form layout described below.
- Across the first 35 captured routes, checked 589 distinct source–destination pairs covering 47 same-origin destination URLs, including fragment targets. The misleading destination was the old library link on FAQ, Support and Delivery (and their aliases where applicable). It returns 301 to the homepage. External destinations, live email and payment flows were outside this baseline.
- The local database reports two pending migrations, for lead booking fields and daily chatbot usage. Form GETs render. Submission and limit coverage comes from the isolated test database. No migrations were applied for this audit.

## Buying path and individual pages

| Page | What a visitor encounters now | Proposed change |
| --- | --- | --- |
| Home `/` | The two hero actions are Start a project and Engineer portfolio. Five service lanes precede prices. The first price is 2,211px down on desktop. Technology, the studio statement and engineer profile repeat material elsewhere. There is no buyer FAQ. | Lead with a concrete offer summary and the two requested actions. Follow with the five price rows, eligible samples, process, reasons, five questions and the closing invitation. Move the stack and studio narrative to About. |
| `/offers` | No index. Home and Services provide rows, but the three details links sit separately below them. The custom package has no detail page. | Add a comparison page backed by the existing catalogue. On each row, link the name to details and Book this to the prefilled inquiry. |
| `/offers/ai-video-trailers` | The name promises sci-fi, while the brief asks for promotional video. The first price appears 1,045px down on mobile. Both cuts have a booking link, but no preview. | Confirm the offer's scope. Lead with the result, starting price and timing. Compare both durations in one table and retain distinct booking selections. |
| `/offers/website-chatbots` | The recurring fee and seven-day delivery first appear below the hero, around 1,070px down at 375px. The disabled demo gives an inquiry link. | Put setup and recurring charges together in the hero. Keep the existing capped widget and fallback. Add audience, boundaries, sample request and a mobile booking action. |
| `/offers/landing-pages` | The hero says “Landing pages.” The five-day promise, $400 and booking action are farther down. The first price starts at 957px on mobile. | Lead with the five-day outcome and price. Show the start condition for the clock and distinguish supplied content from included build work. |
| Custom system | The “from $1,500” row books directly. A visitor cannot inspect scope or examples first. | Add `/offers/custom-systems` using the same offer template, with timing and the final quote agreed in writing. |
| `/demos` | The config is empty. The direct page says videos are coming soon. The current player assumes landscape tiles and the README prefers WebP posters. | Keep the empty route unpromoted and noindex. Show the free-sample card on offers. When real clips exist, label them Sample work, add category filters, portrait dimensions and JPG poster instructions. |
| `/services` | The index groups five capabilities, repeats the package rows and tells mobile visitors to hover a lane. | Give services a clear role for bespoke inquiries. Shorten the introduction and link to the price comparison. Let the lane label work for keyboard and touch. |
| `/services/custom-software-development` | The written-scope copy says there is no published rate card, with no pointer to the advertised starting price. | Explain custom scoping and link to the custom-system offer with its starting price. |
| `/services/full-stack-web-development` | Laravel and Django are clear, but the link from a web need to a packaged landing page or a custom app is missing. | Put those two paths after the deliverables, ahead of the repeated FAQ. |
| `/services/backend-and-api-engineering` | Useful integration examples end in the same generic scope copy and three questions as the other capabilities. | Lead with the API deliverable, link to custom systems and retain a service-prefilled inquiry. |
| `/services/ai-powered-solutions` | Automation, agents and LLM integrations share one description. A buyer cannot tell where the fixed chatbot offer fits. | Distinguish the website widget from custom integrations and link to the matching offers. |
| `/services/saas-and-product-engineering` | Architecture, deployment and modernization are grouped together above generic pricing and FAQ text. | Explain the scoped first release, give the next action and link to the custom-system detail. |
| `/portfolio` | A real portrait and skills are present. The introduction says experience, education and project details will be added later. No published project detail was discoverable. | Keep verified profile content, use a configured bio with a short fallback, suppress publishing-status prose, show projects only when published and use the shared final CTA. |
| `/portfolio/{slug}`, `/portfolio/resume` | No published project URL or downloadable CV in this snapshot. The resume endpoint returns 404. | Preserve publication/file checks. Verify genuine records when available. Do not display example clients or an empty CV link. |
| `/about` | The page describes a digital-product company, starter kits, Gumroad and buying downloads. The final invitation offers custom development. | Replace the conflicting introduction with the studio bio, real stack and working method. Reuse the invitation band. |
| `/start` | Offer, budget, timeline, deadline and reference fields already exist. At 375px the form is 330px wide, ordinary fields are 110px wide, and Send inquiry stretches to about 73 × 868px beside the fields. The offer selector follows timeline. | Stack the field group, description and submit button vertically on small screens. Put the selected offer near the top, group the schedule fields and preserve validation, honeypot, rate limit and mail behavior. |
| `/contact` | Product support, licensing and order reference dominate a general contact form. The project link appears after it. Desktop navigation omits Contact while the mobile index includes it. | Add Contact to both menus, distinguish project from support before the form and use service-appropriate topic and reference labels. |
| `/faq` | Questions cover discounts, downloads, product updates and a library link that leads home. | Put the five service-buying questions first (scope, start date, revisions, payment and handoff). Keep relevant support answers below and link to booking. |
| `/support` | The copy sends visitors to Gumroad receipts and an obsolete account library. The useful FAQ and contact actions follow a long reading section. | Lead with current support channels and what to include in a request. Confirm whether historical purchasers need a separate support path. |
| `/blog` | Two published posts cause the sitemap and footer to expose Insights even when the main navigation flag is off. | Apply one visibility rule across navigation, footer, home, sitemap and index/detail discovery. Preserve records for editorial review. |
| `/blog/setting-up-your-workspace` | The published article body literally reads “Body text.” | Suppress public discovery until the author supplies a complete post. |
| `/blog/how-we-version-products` | The article is two short statements about product release notes and sends readers to the placeholder article. | Keep behind the same gate pending editorial approval. Only link to approved related posts. |

## Legal pages

Every local legal page displays an editorial instruction asking for the policy to be checked before publication. The same dates appear in the header and artwork plate. Use one consistent reading width, heading rhythm and date position. Retain the published policy text for this project and refer these specific wording issues to the owner.

| Page | Wording needing owner review |
| --- | --- |
| `/licensing` | Grants product-use rights and describes product source-file redistribution. |
| `/privacy-policy` | Describes Gumroad purchase data, downloads and purchase confirmations. |
| `/terms` | Contains a “Digital products” section, product purchases and account terms. |
| `/refund-policy` | Assumes immediate digital delivery, Gumroad refunds and revocation of library downloads. |
| `/delivery-policy` | Titled “Digital Product Delivery Policy.” Promises instant download after Gumroad checkout and refers to the retired library. |

The seven `/pages/{slug}` aliases render the same content as their root counterparts, including the issues above. Retain inbound compatibility and prefer the existing root canonicals throughout public links.

## Proposed site map

| Location | Purpose |
| --- | --- |
| `/` | Numbered homepage sequence: hero → offers → Sample work when populated → Brief / Scope / Build / Deliver → Why LamLab → FAQ → Start a project. Number visible sections consecutively. |
| `/offers` | Five purchasable rows. The 15s and 30s video tiers share a detail page. |
| `/offers/ai-video-trailers`, `/offers/website-chatbots`, `/offers/landing-pages`, `/offers/custom-systems` | Four outcome and pricing pages. Preserve the three live paths and all five existing booking keys. |
| `/demos` | Filterable Sample work gallery. Navigation and homepage placement depend on actual playable clips and posters. |
| `/services` and the five current detail URLs | Explore capabilities and request work that requires scoping. |
| `/portfolio`, `/portfolio/{slug}`, `/about` | Verified engineer profile, published projects and studio approach. |
| `/contact`, `/start?offer=…` | General/support correspondence and project booking respectively. Keep existing service-prefill links. |
| Footer | FAQ, Support, the five legal pages and contact information. Insights becomes discoverable only after editorial approval and activation of the existing flag. |

Primary navigation order: **Offers · Demos (when populated) · Services · Portfolio · About · Contact**, followed by the existing **Start a project** button. The wordmark returns home.

## One shared page pattern

1. **Hero strip.** Use the existing container, olive ground, thread artwork, eyebrow and one H1. Place a short outcome and primary action in the same reading column. On offers, price, delivery and Book this belong here. Keep long copy off the artwork.
2. **Numbered sections.** Use the existing gutters, numeral, H2, lane/list and disclosure components. Keep a single alignment for headings and body copy; stack columns on mobile. For offers use this sequence: What you get (4–6 bullets), audience sentence, illustrated steps, genuine example or sample request, pricing table, inclusions and exclusions, revisions/payment/delivery, five FAQs. Reuse the booking link for the mobile sticky bar.
3. **Closing invitation and footer.** Reuse the current invitation artwork, short written-scope promise and Start a project button on the requested informational pages. A form page should end its task with its own submit/receipt action. Preserve the existing footer appearance.

Preserve the current Archivo Black and Inter typography, type scale, colors including `--ink: #24281c`, thread posters, controls and footer. Keep layout and motion additions in named stylesheets. The existing culture stylesheet already opts into cross-document View Transitions and names the header. Extend that implementation for a stable footer, reduced motion and normal navigation. Retain existing server-rendered art and visible content without scripting.

## Decisions requested before implementation

1. Approve the site map, page pattern and staged priorities above. The current catalogue sells sci-fi teasers/trailers; the requested label broadens that to AI promo video. Approve broader promotional work at $149/$249 on the existing video URL, or keep the sci-fi scope.
2. The current delivery promises are 3 business days for 15s, 5 business days for 30s, 7 business days for chatbots, 5 days for landing pages, and written scope for custom work. Confirm these for prominent placement.
3. For Insights, the proposed disabled state omits all public discovery and returns 404 on the index and article URLs until enabled. Approve this treatment of the two published posts, or keep direct links working while hidden.
4. “Free 10-second sample on request” also appears in the brief for non-video offers. Proposed meaning there: a short walkthrough clip of the agreed concept, supplied on request. Confirm that commitment.
5. The motion brief asks for a literal SVG stroke-dashoffset animation and also restricts animation to transform and opacity. Approve an exception for the thread stroke only, or choose a transform-based reveal. The proposal uses the existing easing, 300–700ms for section effects and the separately specified ~250ms for navigation.

The old product-support flow needs a decision before Step 6 if it still serves historical buyers. Legal wording goes to the owner separately. After Steps 1–3 the next review is due before motion, transitions and remaining-page work.
