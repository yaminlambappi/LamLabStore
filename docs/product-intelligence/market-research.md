# Market research

**Research date:** 11 November 2026  
**Business:** LamLab (`lamlab.me`)  
**Question:** Which digital products are people already showing they will pay for, that LamLab can sell from its own site, with one email agent, without pretending a template is a product?

This file records what was checked, what it shows, and what it does not show. Scores are in [opportunity-scoring.md](opportunity-scoring.md). The decision is in [final-product-recommendation.md](final-product-recommendation.md).

## How evidence is labeled

| Label | Meaning |
|---|---|
| Primary | The vendor's own page, or another page, was opened on 11 November 2026. |
| Search capture | A search result quoted a specific page, often at length, but that URL was not opened in a separate fetch. |
| Secondary | A comparison article, review site, or forum. Useful for complaints and for prices the author says they checked. Not treated as the vendor's current list price unless the vendor page was also opened. |
| Vendor claim | A number the seller publishes about its own customers, savings, or ROI. Not an independent measurement. |
| Anecdote | One person's post. Evidence that the situation happens. Not evidence of how often. |
| Hypothesis | A conclusion this research draws. Not a measured fact. |

No keyword volumes, Gumroad unit sales, revenue figures, or market-size estimates were available from a trustworthy instrument. None are invented below. Search demand is described only as the kind of pages that exist: vendor pricing pages, comparison articles, directories, and public complaints.

`https://lamlab.me` timed out on fetch. Live merchandising was not reviewed. The product conclusions do not depend on the current homepage.

## What LamLab already is

The repository is a Laravel storefront and commerce back office. Checkout is Gumroad. Orders are created from Gumroad notifications, not from the browser returning from checkout. Customers get a library, downloads, and license keys. The admin copy says testimonials can be published only when they are genuine.

`database/seeders/ProductFamilySeeder.php` creates ten unpublished drafts at `price_cents = 0`. The seeder comment says prices and descriptions were deliberately not invented. The draft names map to the ten concepts as follows.

| Concept in this brief | Draft name in the seeder | Category assigned |
|---|---|---|
| Solopreneur Operations OS | Solopreneur Operations Template | Business Systems |
| SaaS Founder Launch Kit | SaaS Founder Boilerplate | SaaS Boilerplates |
| Creative Agency Portfolio & Client System | Creative Agency Portfolio Grid | Website Templates |
| Ghostwriter Copywriting OS | Ghostwriter Copywriting OS | Business Systems |
| Real Estate Listing & Lead Management Hub | Real Estate Listing Hub | Website Templates |
| E-commerce Brand Growth Vault | E-commerce Brand Growth Vault | Business Systems |
| Consultant Business Management System | Consultant Management System | Business Systems |
| Video Editor Studio Ledger | Video Editor Studio Ledger | Business Systems |
| UI/UX Designer Asset Library | UI/UX Designer Asset Library | UI/UX Assets |
| Newsletter Operator OS | Newsletter Operator Dashboard | Dashboards |

The seeder already frames several "OS" ideas as templates, a portfolio grid, a listing hub, or a dashboard. That framing matters. The public market for those formats is crowded and cheap. A buyer who needs payments, e-signature, a client portal, or live accounting data does not buy a template to get them.

## What a sellable product has to survive

Four filters were applied before a concept could stay in contention.

1. **Someone already pays** for this job, or a public discussion shows money being left on the table in a way a buyer would recognize. A large imagined audience is not demand.
2. **The buyer can be named** from a public website, directory, or listing, and a business email is often on that site. A contact-form-only directory is a lead list of names, not a list of inboxes.
3. **A specialist product does not already do the job at a low price.** The brief says not to fight a mature platform unless a defined segment is actually uncovered.
4. **ChatGPT, a free template, or a basic spreadsheet is an awkward substitute** for the ongoing record, not just for the first draft of an email.

Most of the original ten fail more than one filter.

## Original concepts

### 1. Solopreneur Operations OS

**Verdict: reject.**

Gumroad listings already sell this shape of product for less than $40. Examples opened through search on 11 November 2026:

- Notion Solopreneur OS SA, $14.94, markdown pages that import into Notion ([stofficial.gumroad.com](https://stofficial.gumroad.com/l/notion-solopreneur-os-sa-digital-sellers)).
- Solopreneur OS, about $17.55 to $19.50, seven Notion modules, one-time ([notomantra.gumroad.com](https://notomantra.gumroad.com/l/solopreneur-os)).
- A "Notion Business OS" listed at $39, with the copy itself bundling prompt packs and a launch checklist ([rissani6.gumroad.com](https://rissani6.gumroad.com/l/Business)).

No sales counts were visible. The listings show supply and asking prices, not demand.

On 15 May 2026, r/Notion thread ["Is selling templates even still worth it?"](https://www.reddit.com/r/Notion/comments/1tdr149/is_selling_templates_even_still_worth_it/) the replies that address the market say generic productivity systems are oversupplied, Notion AI can now build workspaces, and the templates that still move are for a narrow job. That is practitioner opinion, not a sales report. It matches the shelf of $15–$39 products above.

A separate r/Notion post claims the author bought 50+ templates, spent $1,500, and surveyed 200+ people ([thread](https://www.reddit.com/r/Notion/comments/1qiemub/research_i_tested_50_notion_business_templates/)). Those counts are the author's unverified claims. The useful part is the complaint list: empty databases, multi-hour setup, broken relations after duplication, and systems built for a team the buyer does not have. Those are reasons a generic OS fails even when someone pays once.

There is no public directory of "solopreneurs" that yields a business email and a reason to write this week. Outbound would be guesswork.

### 2. SaaS Founder Launch Kit

**Verdict: reject.**

The paid market that still exists is code boilerplates, not a launch checklist. Secondary pricing checks in November 2026, not re-fetched from every vendor on this research date:

- ShipFast, one-time, reported at $199 / $249 / $299 ([justship.now](https://justship.now/blog/do-you-need-a-saas-boilerplate); [makerkit.dev comparison](https://makerkit.dev/makerkit-vs-shipfast)).
- MakerKit, reported at $349 and $649.
- supastarter, reported from $299–$349 solo up to agency tiers past $1,000.

[justship.now](https://justship.now/blog/do-you-need-a-saas-boilerplate) argues a boilerplate is worth it when auth, billing, and teams would otherwise cost a first-time builder weeks. That is a real job. It is also a job several funded products already sell, to developers, through Twitter and communities rather than cold email.

LamLab's codebase is Laravel. The boilerplate market these articles describe is Next.js. Cursor, which LamLab itself uses to build, is now part of how those boilerplates are sold ([MakerKit's Cursor tutorial](https://makerkit.dev/blog/tutorials/build-saas-cursor)). Selling a starter kit to people who already pay for an AI coding environment is a weakening pitch, not a launch plan. Founder inboxes are a poor cold-email channel: the recipient knows the tactic.

A "launch kit" of checklists, pitch decks, and prompts is the layer ChatGPT replaces. It is not the boilerplate layer, and LamLab should not enter the boilerplate layer either.

### 3. Creative Agency Portfolio & Client System

**Verdict: reject the portfolio. The client-system half is the generic consultant product, scored separately.**

The seeder puts this in Website Templates. On 18 October 2026, a Framer marketplace snapshot reported by [Template Checker](https://templatechecker.com/blog/how-to-price-a-framer-template) found the first 24 templates were 15 free and 9 paid, with paid prices from $39 to $149. The author presents that as a small snapshot, not a census. It is enough to show that a portfolio grid is a commodity, including at $0.

Cold email to an agency that already has a site, offering a new portfolio template, has a weak commercial reason to exist. The agency's problem is not the absence of a theme.

If the product is quietly redefined as "run the agency," it collides with HoneyBook, Dubsado, and Bonsai. Prices for those are in the competitor file. They take proposals, contracts, and payments. A portfolio template does not.

### 4. Ghostwriter Copywriting OS

**Verdict: reject.**

Current listed products are Notion systems and prompt libraries at $27–$75:

- GhostFlow OS Pro, $27, includes a "prompt engine" ([Notion template](https://www.notion.com/templates/ghostflow-os-pro)).
- Copywriter Client OS, $49 core / $79 pro, scoped around revision rounds and kill fees ([Notion template](https://www.notion.com/templates/copywriter-client-os)).
- A LinkedIn ghostwriter OS at $75 with a client approval view ([thoughtfold.app](https://ghostwriter.thoughtfold.app/)).

This is the category the brief says to avoid: prompts, templates, and a spreadsheet-shaped tracker. Ghostwriters are also a poor list. Many sell from a personal profile, not a business site with a stable role and a published email. The ones who do have sites are few relative to the work of finding them, and the product they would receive is something they can assemble in an afternoon.

The copywriter template's underlying pain, unpaid revision rounds, is real. It is the same pain as the video and agency notes below, and it is already being sold as a $49 Notion file. That is not a LamLab product.

### 5. Real Estate Listing & Lead Management Hub

**Verdict: reject.**

Agents already pay for customer-relationship tools that are tied to lead sources. Search captures, not re-fetched as official pricing pages:

- Follow Up Boss, reported from $69 per user per month on Grow, with a Pro tier cited around $499 per month for a team ([SelectHub](https://www.selecthub.com/real-estate-crm-software/kvcore-vs-follow-up-boss/); [ClosingScale](https://closingscale.com/follow-up-boss-pricing/)).
- kvCORE / BoldTrail, reported at a flat $499 per month in the same SelectHub comparison.

Complaints in those write-ups are about mobile speed, support, and price for solo agents. None of them say "a listing website template would have solved this." A listing hub without MLS/IDX data does not do the job agents pay Follow Up Boss to do, which is routing and working leads from portals. Building IDX compliance, lead routing, and a dialer is a brokerage-software company, not a Gumroad product.

Agents are also one of the most heavily pitched inboxes in small business. A new template has no credible outbound path.

### 6. E-commerce Brand Growth Vault

**Verdict: reject.**

Brands that spend serious money on "growth" spend it on live data. Triple Whale's own pricing page, fetched 11 November 2026, no longer shows dollar amounts for Foundation, Automate, or Enterprise. It says paid plans are 12-month subscriptions priced from annual GMV, and it sells attribution, creative, and landing pages ([triplewhale.com/pricing](https://www.triplewhale.com/pricing)). A secondary October 2026 note says an earlier public table ran from about $219 a month and that the Shopify listing later changed ([Enalitica, checked 5 November 2026](https://enalitica.com/blog/triple-whale-alternatives)). Those dollar figures are not treated here as the current price.

A vault of email flows, brand boards, and checklists does not connect to Shopify, ads, or contribution margin. Klaviyo's own academy and generic prompt packs cover the advice layer. The seeder places this product in Business Systems, which is where an SOP bundle would land. That is not a product a store owner will buy from a cold email when the expensive problem is measurement.

### 7. Consultant Business Management System

**Verdict: reject as a general product.**

Consultants, designers, photographers, and other solo service firms already have a category for proposals, contracts, scheduling, and getting paid. Secondary 2026 price trackers, which disagree on card fees and promotional prices and were not all re-opened on the vendor sites:

- HoneyBook, commonly cited at $36 / $59 / $129 per month on monthly billing and $29 / $49 / $109 on annual billing ([FreelanceAtlas](https://freelanceatlas.com/honeybook-vs-dubsado-vs-bonsai/); [Workspace369, checked into early November 2026](https://workspace369.com/research/client-work-software-price-tracker/)). Workspace369 also recorded a February 2025 increase and a short promotional price in early November 2026. Treat the sticker as moving.
- Dubsado, cited at $35 per month or $335 per year for Starter, and $55 per month or $525 per year for Premier.
- Bonsai, per user, cited from $15 to $59 per month on monthly billing, with invoicing not included on the cheapest plan ([Raoura's review of public pricing and of 151 reviews](https://www.raoura.com/blog/honeybook-and-bonsai-complaints)).

The repeated complaint is price rising faster than the product, slow payouts, and feature gates. That is real dissatisfaction. It is not a request for a Notion CRM. The feature those complaints sit on top of is getting the client's signature and the client's money. A template does not do that. A new LamLab suite that did would be a HoneyBook competitor, with support, payments compliance, and a sales cycle LamLab's current store is not built for.

The one consultant-like segment worth a separate test is fixed-fee bookkeeping, because the job is a recurring entitlement rather than a one-off proposal. It is scored as its own product, not as this concept.

### 8. Video Editor Studio Ledger

**Verdict: reject the ledger. The commercial version of the idea was checked and is also a poor entry. See "Commercial video scope desk" below.**

Editors publicly describe endless revision rounds. In r/VideoEditors on 25 April 2026, the highest-visibility reply to "clients asking for endless changes" is a contract: one correction included, then a stated fee ([thread](https://www.reddit.com/r/VideoEditors/comments/1sv80gc/clients_asking_for_endless_changes_how_do_you/)). A 24 July 2025 thread in r/VideoEditing says the same thing in more detail, including one editor's figure of $500 per extra revision round after picture lock ([thread](https://www.reddit.com/r/VideoEditing/comments/1m859yl/video_editors_how_do_you_handle_clients_who_keep/)). That $500 is one person's rate, not an industry price.

The prescribed fix in these threads is a scope document and a day rate, not software. A studio ledger template would restate advice they are already giving each other.

### 9. UI/UX Designer Asset Library

**Verdict: reject.**

Untitled UI's pricing page, captured 11 November 2026, lists a free Figma kit and a Pro Solo license at $129, reduced from a shown $149, with studio and business tiers at $399 and $999 on the captured page ([untitledui.com/pricing](https://www.untitledui.com/pricing)). Relume publishes a free Figma kit of 700+ components and charges for hosting and AI usage, with Launch hosting cited at $12 per site per month on annual billing ([relume.ai/pricing](https://www.relume.ai/pricing)).

So designers do pay for a kit, when the kit is deep and the seller is a known design brand. LamLab has no such brand, and the store is not where a designer goes to browse components. Cold email is a weak way to sell a visual file. The buyer wants to see it, duplicate it, and judge the layer structure. Free systems such as the Relume kit also cap what an unknown library can charge.

Cursor can help produce interface code. It does not produce a maintained 10,000-component Figma library that a stranger will trust. Development feasibility for a competitive kit is low, even though a thin icon pack would be easy to export.

### 10. Newsletter Operator OS

**Verdict: reject the OS. A sponsorship-pricing variant exists and is already cheap. See below.**

Operators who want ads already have marketplaces that take a cut of the spend rather than a software fee:

- Paved's publisher commission is described as 30% on marketplace bookings in a review that quotes Paved's own publisher terms ([EmailTooltester](https://www.emailtooltester.com/en/blog/paved-newsletter-sponsorship-marketplace/)). A February 2026 comment on r/beehiiv says Paved pays late relative to beehiiv ([thread](https://www.reddit.com/r/beehiiv/comments/1hk0fh9/anyone_have_experience_with_paved_ad_network/)).
- Passionfroot is described as charging creators 15% on network-sourced deals, and advertisers from $199 per month, in secondary write-ups ([SenderCircle](https://blog.sendercircle.com/p/top-7-passionfroot-and-paved-alternatives-for-newsletter-monetization); [EmailTooltester](https://www.emailtooltester.com/en/blog/paved-newsletter-sponsorship-marketplace/)). Those fee pages were not re-fetched here.
- beehiiv's ad network is described as requiring the Scale plan and, for advertisers, campaigns from $15,000 ([Dupple's comparison, figures through early November 2026](https://dupple.com/learn/newsletter-ad-marketplaces-compared)). The $15,000 figure is from that article's reading of beehiiv's advertiser page, not a page opened in this project.

The "OS" a small operator can actually buy today is a rate-card file:

- SponsorSheet, $39, two PDFs and a CSV ([Gumroad](https://chad0516.gumroad.com/l/qdijjl)).
- Newsletter Sponsor Pricing Lab, $39, an offline browser calculator ([Gumroad](https://waynekoorts.gumroad.com/l/newsletter-sponsor-pricing-lab)).
- A sheet-and-tracker at $7 ([Gumroad](https://emdjay23.gumroad.com/l/tsppo)).
- SponsorReady, listed at $19 in beta against a $39 launch price ([sponsorready.peculiar.systems](https://sponsorready.peculiar.systems/)).

Asking prices of $7–$39 are what this research could verify. They are a ceiling on what an unknown kit can charge. They are not proof of sales. An operator dashboard that does not book or bill a sponsor is a weaker offer than these kits, which are themselves easy to replace with a spreadsheet.

Newsletter sites are unusually good for finding a public email, often on an advertise page. That acquisition advantage cannot rescue a product the market already prices as a small file.

## Alternatives that were investigated

These five were not in the original ten. They were chosen because public pages show businesses paying monthly for a painful operational job, and because those businesses have websites.

### A. Fixed-fee bookkeeping scope ledger

**Verdict: the only concept worth a paid test. Not validated.**

Bookkeeping firms discuss underpricing in public. On 27 January 2026, r/Bookkeeping, a poster said they had quoted $90 a month with a one-hour minimum for a corporation with 15–30 transactions. Replies from other practitioners called that low and named personal minimums of $300 a month, and in one reply $300–$500 ([thread](https://www.reddit.com/r/Bookkeeping/comments/1qokt18/pricing_question/)). These are individual policies, not a fee survey. They show that practitioners treat a too-low monthly fee as a scope problem: chasing documents, payroll, extra entities, and cleanup were the examples in the replies.

Firms also pay for practice software:

- Financial Cents, primary pricing page, 11 November 2026: Solo is $19 per month billed annually, one user, and the plan card says all plans are a 12-month agreement. The included list contains proposals, engagement letters, time tracking, invoicing, QuickBooks Online, and retainers ([financial-cents.com/pricing](https://financial-cents.com/pricing/)). Month-End Close is a separate add-on. The visible FAQ on that page says $5 per client per month, billed annually, and describes it as managing uncategorized transactions. Embedded structured text in the same fetch said $4. Use $5 as the on-page FAQ figure and recheck before citing it in a sales email. The add-on is transaction cleanup, not a complexity-tier renewal. Vendor headline on the same page: firms save 56 hours a month and $19,200 a year. That is a vendor claim.
- Timebun, search capture of the product site: Starter is $15 per seat per month and includes retainers, hour rollover, overage at the client's hourly rate, Stripe billing, and a client portal ([timebun.com](https://timebun.com/)). This is an hours product. It is the closest direct competitor if the firm is willing to track time.
- Fathom, primary pricing page: the page prices by how many companies are connected. In the state returned on 11 November 2026 it showed Fathom Pro Gold at $450 per month for 25 companies ($18 per company on their arithmetic) and Fathom Portfolio at $67 per month for 100 companies. Lower entry tiers are described in secondary articles and were not confirmed in the fetched page state. Fathom is live reporting from the ledger, which this product must not pretend to be.
- Karbon is cited by a comparison article at $59 per user per month on annual Team billing ([Finpresso](https://finpresso.com/reviews/best-practice-management-software-for-accountants)). A September 2025 r/Bookkeeping thread about a 10-person Canadian firm calls the cost hard to justify; another commenter says an implementation went badly ([thread](https://www.reddit.com/r/Bookkeeping/comments/1n9f6q4/considering_karbon_for_my_firm_anyone_have_a_bad/)). Karbon is for firms that want email and workflow in one system. It is not the solo fixed-fee buyer.

A one-time workbook already aims at retainer math. Ardent Workshop sells an Excel and Google Sheets file for bookkeepers and virtual assistants that rolls hours forward, prices overage, and proposes a renewal fee ([product page](https://www.ardentworkshop.com/products/bookkeeping-virtual-assistant-service-client-and-retainer-workbook/)). The fetched page did not expose the price. The page is explicit that the file does not send invoices, track time automatically, or connect to accounting software. It is an hours workbook. Its existence cuts both ways: someone thought the job was worth packaging, and the current packaged form is a spreadsheet, which the brief says is usually not enough.

**The possible gap, which is a hypothesis:** some firms price a monthly fixed fee from complexity units rather than hours. Units named in the Reddit thread and in ordinary package pages include bank accounts, transaction volume, payroll, extra entities, and cleanup. Timebun and the Ardent workbook are built around hours. Financial Cents' retainer feature is part of a full practice suite on an annual agreement. A small record that stores those units, compares them with the month, and turns six months of actuals into a renewal number is not the same product as Timebun. It is also not proven that firms will pay for it rather than a sheet.

Intuit's Find-a-ProAdvisor directory is public and searchable by place and service. The page tells the visitor to connect through a contact form ([quickbooks.intuit.com/find-an-accountant](https://quickbooks.intuit.com/find-an-accountant/)). That directory is a way to discover firm names. It is not a source of emails to scrape, and the contact form is not an outreach channel. The firm's own website is.

### B. Remodeler proposal and change-order desk

**Verdict: do not build. Worth a small email-response test only, because the money job is real and the inbox may not be.**

Home-service software is a large, paid category. Jobber's pricing page was fetched and did not show dollar amounts. It did show vendor claims: more than 400,000 service pros, more than 100,000 businesses, and 44% average revenue growth in the first year ([jobber.com/pricing](https://www.jobber.com/pricing)). Those are vendor claims. Third-party pages cite Jobber entry prices anywhere from $29 to $69 a month. Because the official page did not confirm a number, this research uses no Jobber price.

What is usable is a job story. On 26 March 2026, in r/Contractor, one owner said they left Jobber for Housecall Pro because they could send several options on the same quote, and that a tankless water-heater upgrade sold in the first week paid for a year of the software ([thread](https://www.reddit.com/r/Contractor/comments/1s4e3wt/does_anyone_use_jobber/)). One job. It is still the clearest public example in this research of a quoting feature paying for itself. Another commenter in that thread said they would probably build their own pricing tools with an AI assistant. That is a warning for any thin estimating product.

Remodelers and kitchen-and-bath firms are findable: they have websites, Google Business profiles, and license listings. Many published emails go to an owner who lives on the phone. The acquisition plan's email agent is then aimed at the wrong habit. A test can measure that. A build cannot.

### C. Apparel decorator quote desk

**Verdict: highest raw demand score, and still a do-not-build.**

Screen printers, embroiderers, and DTG/DTF shops pay for quoting software, and they say so in public.

Printavo's pricing page, fetched 11 November 2026 ([printavo.com/pricing](https://www.printavo.com/pricing/)):

| Plan | Public price | Quote limit | Users |
|---|---|---|---|
| Lite | $109 per month | 20 quotes or invoices per month | 2 |
| Standard | $244 per month | Unlimited | 5 |
| Premium | Contact sales | Unlimited | 20 |

Printavo says it works with over 3,000 shops. That is a vendor claim.

Complaints are current. An August 2026 r/SCREENPRINTING thread includes a shop leaving at year end because the product felt outdated and expensive, and another calling search poor ([thread](https://www.reddit.com/r/SCREENPRINTING/comments/1w2sdim/anyone_still_frustrated_with_printavo/)). A January 2026 comment says a salesperson quoted 15% off for three months and then $460 a month ([thread](https://www.reddit.com/r/SCREENPRINTING/comments/1qqk5zn/anyone_using_printavo/)). A Signs101 shop said it was paying $500 a month and looking at alternatives ([thread](https://www.signs101.com/threads/looking-for-alternatives-to-printavo.179525/)). Those $460 and $500 figures are individual reports. They are not today's Lite or Standard list price. In a February 2026 thread, one printer says the spreadsheet-and-whiteboard setup holds until about 50 orders a month, and that quoting is the first piece worth automating ([thread](https://www.reddit.com/r/SCREENPRINTING/comments/1qy7ot5/what_shop_management_software_are_people_actually/)). "About 50" is that person's threshold.

The entry is closed by YoPrint. Its pricing page, fetched the same day ([yoprint.com/pricing](https://www.yoprint.com/pricing)):

| Plan | Price shown | What it includes that a new quoting tool would need |
|---|---|---|
| Basic | $69 per month, or $59 on annual billing, 1 user | Unlimited quotes, unlimited pricing matrices, SanMar / S&S / Alphabroder / Delta / Momentec catalogs updated daily, artwork approval, customer portal, payments, production calendar |
| Pro | $149 per month, or $129 on annual billing, 5 users | Live vendor stock, purchase orders, inventory, QuickBooks Online, sales tax |

YoPrint says 500+ businesses run on it, and quotes a shop that switched away from Printavo over payments. Both are vendor claims. The feature list is the point. A LamLab quote tool without supplier catalogs would be worse than Basic at $59–$69, and building those catalogs is a supply-partnership project, not a first digital product.

Public directories exist: [PRINTING United Alliance](https://directory.printing.org/) and [ScreenPrinting.com's decorator directory](https://www.screenprinting.com/pages/screen-printer-directory). Finding the buyer is not the constraint. Beating YoPrint is.

### D. Commercial video scope desk

**Verdict: reject as a build.**

The pain is documented in the editor threads above, and in a September 2024 r/agency post about a client adding 15-second and 30-second cuts that were not in a signed 45-second deliverable ([thread](https://www.reddit.com/r/agency/comments/1ffvotb/how_do_i_prevent_scope_creep_in_the_revision/)). Replies say to quote the extra and to define a round. Again the fix they trust is the document.

Specialist tools now cover the document:

- Video Rate Lab Pro, primary pricing page: $0 for quote math with one browser-saved project, $9 per month, or $79 once for the current Pro workspace. Pro connects quote, scope, revisions, payment terms, and a proposal. Data is stored in the browser, not as a synced cloud record ([videoratelab.com/pro/pricing](https://videoratelab.com/pro/pricing/)).
- Cutvey, primary pricing page: Solo is $29 per month billed yearly ($348 per year) or $49 month to month. Pro is $59 / $99. Studio is $119 / $199. Every paid plan lists proposals, contracts, e-signature, invoices, and payments to the customer's own Stripe account ([cutvey.com/pricing](https://cutvey.com/pricing)).

StudioBinder prices in secondary reviews conflict, and the official pricing page was not fetched, so no StudioBinder price is used. A third-party alternatives article claims StudioBinder's plans do not include client quotes or invoices ([CreativeBase](https://creativebase.ai/alternatives/studiobinder)). That claim was not audited on StudioBinder's site. It does not matter for the decision: Cutvey's fetched page already sells the money-plus-production bundle, and Video Rate Lab already sells the scope math for $79.

ProductionHUB's directory is public ([productionhub.com/directory](https://www.productionhub.com/directory)), so studios can be found. The product they would be asked to buy already has a $79 and a $29-per-month option.

### E. Small agency change-order guard

**Verdict: reject as a first product.**

Small agencies are told, by a 2026 buyer's guide, to stay on QuickBooks plus a time tracker plus a spreadsheet until they are past about 10 people or $1 million, because a full agency suite costs more to implement than it returns ([CentSight](https://centsight.com/blog/agency-accounting-software)). Scoro's public positioning in a May 2026 review: every plan has a five-seat minimum, with Essential cited at $26 per user per month and therefore $130 per month at the minimum ([Agiled's review, prices attributed to Scoro's page and checked 3 May 2026](https://agiled.app/blog/scoro-review)). Parakeeto's own FAQ says a profit assessment starts at $4,999 and that it does not take firms under $1 million ([parakeeto.com/faq](https://www.parakeeto.com/faq/)).

There is a real "too small for the suite" segment. The recommended substitute in that buyer's guide is a spreadsheet. Combined with HoneyBook's entry price for proposals, a new change-order app is competing with a spreadsheet the buyer's own advisors endorse, and with inboxes that receive vendor email all day. Identification is easy. A reply is not.

### F. Newsletter sponsorship desk

Covered under concept 10. Sharpening the OS into a rate card does not escape the $7–$39 shelf.

### G. Interior-design procurement tracker

**Verdict: reject.**

Studio Designer's own comparison, and a November 2026 alternatives article, put serious design-business tools in a band from about $55 to about $109 per user per month: DesignFiles, Mydoma, Programa, Studio Designer, Design Manager, Houzz Pro ([Studio Designer](https://www.studiodesigner.com/blog/the-best-interior-design-software/); [Mortar, fees checked November 2026](https://mortar.design/comparison/studio-designer-alternatives)). Capterra reviews complain about Studio Designer support and about DesignFiles' polish ([DesignFiles reviews](https://www.capterra.com/p/179202/DesignFiles/reviews/)). The job those products sell is the product catalog, the client board, procurement, and the invoice. A budget tracker without the catalog does not replace them, and building the catalog is the same class of work as YoPrint's supplier feeds.

Designers can be found through their sites and Houzz. They are not the constraint.

### H. Home-inspector reporting

**Verdict: reject. Useful only as a reminder that a great list is not a great product.**

Spectora's pricing page, via search capture, shows $109 per month or $1,090 per year, and $99 / $999 for an additional inspector ([spectora.com/pricing](https://www.spectora.com/pricing/)). Capterra's captured pricing summary gives Spectora 4.9 from 937 reviews and a value-for-money score of 4.8, and lists cheaper report writers from $19 per user ([Capterra](https://www.capterra.com/p/157144/Spectora/pricing/)). Inspectors are licensed and listed. They also already have a liked product and several cheaper ones. A new report writer is a mobile field product with liability for a missed defect. It is a bad fit for a first Gumroad release.

Monograph, for architecture firms, was checked for the same reason and dropped. Its pricing page publishes a range of $45–$490 per month and a vendor ROI claim ([monograph.com/pricing](https://monograph.com/pricing)). Software Advice's profile includes a March 2026 one-star review saying invoicing from pre-migration projects did not work ([Software Advice](https://www.softwareadvice.com/architecture/monograph-profile/)). Bugs at an incumbent are not a invitation to rebuild firm accounting.

## Cross-cutting findings

1. **The original ten, as drafted, are formats the market already discounts:** Notion systems at $15–$75, Framer templates at $0–$149, Figma kits from free to $129, newsletter files at $7–$39, and launch checklists that a model will draft. Supply is visible. Demand at a premium price is not.

2. **Where businesses pay $15–$244 a month, a specialist already sits on the exact job.** Financial Cents at $19, Timebun at $15 a seat, YoPrint at $59–$69, Video Rate Lab at $79, Cutvey from $29 a month on annual billing, HoneyBook from the high twenties on annual billing in secondary trackers. A new entrant has to name the slice those products do not do. In this research, that slice is narrow: fixed-fee bookkeeping priced on complexity units rather than hours, and even that slice has a spreadsheet competitor whose price was not visible.

3. **Buyer access and product access are different.** Print shops, inspectors, and studios can be listed. That did not make their categories open. Bookkeeping firms are both listable and email-native, which is why they survive to a test while print shops do not.

4. **Vendor ROI and customer counts are not demand.** Jobber's 44%, Financial Cents' 56 hours, Printavo's 3,000 shops, YoPrint's 500 businesses, and Fathom's 110,000 businesses stay labeled as vendor claims.

5. **One Reddit thread is not a market.** It is used only to show that a practitioner said a specific thing on a specific date.

## What would change this research

- A keyword or ads instrument with actual query counts.
- Five conversations with fixed-fee bookkeepers, on the record, about whether they reprice from accounts and transactions or from hours.
- YoPrint, Timebun, or Financial Cents raising the entry price sharply, or dropping the feature that currently blocks entry.
- A measured reply rate from a 50-firm email test. That test is the validation plan, not something this document pretends has been run.
