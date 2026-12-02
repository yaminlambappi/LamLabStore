# Top five product specifications

**Research date:** 11 November 2026

These are the five highest weighted scores in [opportunity-scoring.md](opportunity-scoring.md): apparel quoting (62.5), the bookkeeping ledger (61.5), remodeler proposals (56.0), and the agency and home-inspector rows (50.0 each). The sections below are numbered in the order LamLab should think about them, not in score order. A specification is not a decision to build. Apparel and home-inspection software are specified so the size of a real competitor is visible. Only the bookkeeping ledger is a candidate for a paid test, and only the remodeler desk is a candidate for a later channel test.

Nothing here should be coded as part of this research. The storefront and the Gumroad integration stay as they are.

## 1. Fixed-fee bookkeeping scope ledger

**Weighted score:** 61.5  
**Decision:** the product to validate. Do not build the app until the validation payments exist.

### Ideal customer

Owner of a United States bookkeeping firm with one to five people. The firm sells monthly fixed fees. The public services page talks about bookkeeping, and usually payroll, catch-up, or extra entities. The firm is not advertising that it runs on hourly retainers inside Timebun or a similar timer.

Not the customer: a tax-only practice, a 15-person firm on Karbon, a virtual assistant who sells hours, a founder who wants "a Notion for my firm."

### The problem

The monthly fee was set from a picture of the work. The work changes: another account, a Shopify payout feed, a second state, payroll, a cleanup that was supposed to be one-off. The owner either absorbs it or renegotiates from memory. Practitioners on r/Bookkeeping, 27 January 2026, treated a $90 monthly quote for a small corporation as too low and named their own floors around $300 ([thread](https://www.reddit.com/r/Bookkeeping/comments/1qokt18/pricing_question/)). Those numbers are their policies, not a national average. They are the shape of the loss.

### Existing alternatives

- Financial Cents Solo, $19 per month billed annually, includes retainers inside a full practice suite on a 12-month agreement ([pricing](https://financial-cents.com/pricing/)).
- Timebun Starter, $15 per seat per month, hour balances, rollover, and Stripe ([timebun.com](https://timebun.com/), search capture).
- A hours-based Excel/Sheets workbook from Ardent Workshop ([product](https://www.ardentworkshop.com/products/bookkeeping-virtual-assistant-service-client-and-retainer-workbook/)). Price not visible in the fetch.
- Fathom and similar tools, for live reports from the ledger. Different job. Do not build this.

### Their weakness, for this one buyer

Timebun and the workbook assume the unit is an hour. Financial Cents assumes the firm will adopt workflow, portal, and billing. A firm that prices "up to two bank accounts and 150 transactions" and refuses a timer is not looking at a missing feature inside those products so much as a different unit. That distinction is a hypothesis. The validation plan exists to kill it.

### Proposed product

A hosted record for fixed-fee packages.

The firm defines tiers in its own units: bank and credit-card accounts, monthly transaction band, payroll headcount, entities, sales-tax states, and a catch-up flag. Each client is on one tier. Once a month the firm types what actually happened. The product shows included versus actual, the dollar difference at the firm's own overage prices, and a renewal proposal from the last six months. The client can open a link that shows only the month result and an approve or decline, not the firm's margin.

Optional, not required for the first version: emailing that link. The owner can copy it.

Explicitly absent from version one: timers, QuickBooks or Xero sync, tax, engagement-letter legal templates sold as advice, payment collection, and a second user role beyond the owner.

### Deliverables after validation, not before

- Firm account redeemed from a Gumroad annual purchase.
- Tier builder and client list.
- Monthly actuals and a six-month history.
- Renewal figure: proposed fee and proposed included units, using rules the firm set (step size, maximum increase).
- Client link for one month's result.
- Export of the firm's data.

### Architecture

A small multi-tenant Laravel app, separate from the marketing site. LamLab's store sells the year of access through the Gumroad flow it already has. The app checks that the sale is active. Client links are unguessable tokens. Client names and scope counts are confidential; the app needs encrypted transport, access limited to that firm, a backup, and a way to export and delete. It does not need a SOC 2 program to run a paid pilot of five firms, and it does need a plain privacy note that says what is stored.

Do not put client books in the storefront database.

### Effort and maintenance

Validation is outreach, not code. After at least five paid pilots, version one is on the order of four to six weeks for one developer using Cursor, if scope stays inside the list above. Maintenance is support email, hosting, and the occasional rule bug. It becomes a different company if version two adds QuickBooks OAuth.

### Differentiation

The record uses the units on a fixed-fee package, keeps six months, and produces a renewal number and a client-visible month. It is not a practice suite and it is not an hour bank. If a prospect says a spreadsheet already does this, they are not the customer. If most prospects say that, the product is not differentiated and the work stops.

### Pricing

**$149 for the first year**, sold as a paid pilot with a delivery date and a refund rule. See the validation plan.

The price is below one year of Timebun for a solo seat at the captured $15 rate ($180), because LamLab's version is narrower and unproven. It is also high enough that a refund-seeker is not the only buyer. Do not "validate" at $29. That price collides with template products and does not pay for hosting or support.

If the pilot holds, the renewal price can move to $228 a year, which matches one year of Financial Cents Solo and is easier to justify only after the record has been used on real clients. Do not announce $228 before anyone has finished a month inside the product.

### Sales position

"Your monthly package is a set of units. This keeps the actuals and turns them into the renewal. It does not replace QuickBooks or your practice system."

Not: "all-in-one OS for bookkeepers."

### Acquisition

Owner-only campaign from `connect@lamlab.me` to published firm emails, United States, qualification rules in the validation plan. One campaign. No parallel apparel or agency campaign sharing the daily cap.

## 2. Remodeler proposal and change-order desk

**Weighted score:** 56.0  
**Decision:** do not build. A 50-email channel test is allowed only after the bookkeeping test is killed for lack of payment, not in parallel.

### Ideal customer

Office of a residential remodeling or kitchen-and-bath company that already writes multi-thousand-dollar proposals. Not a solo handyman.

### Problem

Single-price quotes hide the upgrade. One contractor, 26 March 2026, said moving to a tool that could put several options on one quote sold a tankless water heater in the first week and paid for a year of that software ([thread](https://www.reddit.com/r/Contractor/comments/1s4e3wt/does_anyone_use_jobber/)). Change orders after the deposit are the second leak. Both are real jobs.

### Alternatives

Jobber's fetched pricing page lists no dollars ([jobber.com/pricing](https://www.jobber.com/pricing)). Third parties disagree, so this spec uses no Jobber price. Housecall Pro, Buildertrend, and JobTread are the category. They also schedule crews and take payment. A proposal generator that does neither is a document.

### What an excellent product would contain

A phone-usable builder for good/better/best, allowance versus fixed, and a change order that the homeowner approves before work continues, with the deposit schedule on the same record. Photos, cost library for that trade, and a payment link.

### Why LamLab should not build it yet

That excellent product is field-service software. The buyers who need it most are the least dependable email respondents. Development feasibility in the score is a 5 because a pretty PDF is easy and the real product is not. Building the PDF and calling it the product repeats the template mistake.

### If a later test is ever justified

Price hypothesis, not an offer: a paid pilot at $249 for 90 days, only after emails to published company addresses get substantive replies. Kill the idea if they do not. Positioning would be the options quote, not "Jobber replacement."

## 3. Apparel decorator quote desk

**Weighted score:** 62.5, the highest in the study  
**Decision:** do not build.

### Ideal customer

A custom apparel shop doing screen print, embroidery, or DTG, quoting more than a spreadsheet comfortably holds and not yet willing to pay Printavo Standard at $244 a month.

### Problem

Quote math: quantity breaks, locations, colors, stitch counts, and an approval the customer will sign. Shops describe this as the first automation worth paying for, and they already pay.

### What already exists

Printavo Lite is $109 a month and stops at 20 quotes. YoPrint Basic is $59 a month on annual billing or $69 month to month and includes unlimited quotes, unlimited matrices, daily catalogs from the major blank suppliers, artwork approval, a customer portal, and payments ([YoPrint pricing](https://www.yoprint.com/pricing), [Printavo pricing](https://www.printavo.com/pricing/)).

### What "excellent" would have to mean

To be better than YoPrint Basic, a new product would need equal catalogs, a cleaner mixed embroidery-and-print path, reliable search, and a price at or under $59. The catalogs are commercial integrations, not a weekend build. Support during a production week is part of the product. LamLab's current store does not staff that.

### Differentiation available to LamLab

None that a shop would switch for. A matrix without SanMar and S&S is a spreadsheet with a login.

### Pricing if someone ignored this advice

There is no honest premium. Undercutting $59 without catalogs is a worse product at a similar price.

### Acquisition

Directories make a list easy ([PRINTING United](https://directory.printing.org/), [ScreenPrinting.com](https://www.screenprinting.com/pages/screen-printer-directory)). Do not spend the outbound cap here.

## 4. Small agency change-order guard

**Weighted score:** 50.0  
**Decision:** do not build and do not mail.

### Ideal customer

Owner of a two-to-eight-person web or brand studio, below the size where a five-seat agency suite is rational.

### Problem

Revision rounds and extra pages are given away. The same story appears in agency and video threads. The advice those threads trust is a written round limit and a quote for the extra.

### Alternatives

HoneyBook, Dubsado, and Bonsai sell the proposal and the payment (secondary 2026 prices in the competitor file). Scoro's cited five-seat minimum leaves small shops out of that suite. Parakeeto will not take firms under $1 million and starts a project at $4,999 ([FAQ](https://www.parakeeto.com/faq/)). A 2026 buyer's guide tells shops under about $1 million to stay on accounting software, a time tracker, and a spreadsheet ([CentSight](https://centsight.com/blog/agency-accounting-software)).

### What an excellent narrow product would contain

A scope in deliverables and rounds, a change request the client accepts before the work, and a simple margin view from hours the studio already tracks. No resource planning, no general ledger.

### Why it loses

The excellent narrow product is still a document plus a spreadsheet, which is the incumbent recommendation, in an inbox that does not welcome vendor mail. Differentiation against HoneyBook requires taking payment. That is a larger product than the score's "build" cell assumes.

### Price hypothesis

Not offered. A $199 template would land on the shelf LamLab is supposed to avoid.

## 5. Home inspector reporting alternative

**Weighted score:** 50.0, tied with the agency guard  
**Decision:** do not build. Included because the weighted list puts it in the top five and the list of buyers is a trap.

### Ideal customer

A working home inspector who dislikes the current report tool.

### Problem

Reports are the product the inspector's client sees. Time on site and a clean PDF matter.

### Alternatives

Spectora's pricing page, via search capture: $109 per month or $1,090 per year. Capterra's captured summary: 4.9 from 937 reviews, value for money 4.8, and cheaper products listed from the low tens of dollars per user ([Spectora](https://www.spectora.com/pricing/), [Capterra](https://www.capterra.com/p/157144/Spectora/pricing/)). The review count was not re-audited.

### What excellent would require

Offline mobile capture, photo markup, a comment library, agent delivery, and scheduling. Liability for a bad report is part of the design. This is not a PDF theme.

### Why the score is a false friend

Identification is an 8 because inspectors are licensed and listed. Competitive opportunity and development feasibility are 2s. The weights let the list quality keep the row in the top five. LamLab should not collect those addresses.

## What was left out of this file on purpose

Commercial video scope software scored 49.0. Video Rate Lab Pro is $79 once and Cutvey Solo is $29 per month on annual billing. A specification would describe those products, not a LamLab build. Original concepts 1 through 7, 9, and 10 scored under 45 and are rejected in the market file.

The next file turns section 1 into a test that can fail.
