# SaaS Founder Boilerplate — deep research

**Research date:** 11 November 2026  
**Listing:** published, featured, **$149**, Gumroad mapped (admin catalog screenshot the same day)  
**Question:** Can this product sell, and should LamLab treat it as the flagship?

Short answer: the category is real and has made a lot of money for sellers who already had an audience. It is a poor flagship for LamLab. A $149 Next.js or Laravel kit from a store with no developer audience is entering a market whose best-known product now sells about a thousand dollars a month after a lifetime of more than a million. Cold email will not fix that.

## What a buyer is actually purchasing

A SaaS boilerplate is a codebase: authentication, billing, a database, email, and a few pages, plus docs and updates. It is not a launch checklist, a prompt pack, or a course.

ShipFast’s own homepage describes the download as the Next.js starter, documentation, and, on the higher plan, Discord and partner discounts ([shipfa.st](https://shipfa.st/), search capture 11 November 2026). SaaSykit describes a Laravel 13 app with plans, teams, admin, blog, and several payment providers ([saasykit.com](https://saasykit.com/), page capture the same day). Laravel Spark is narrower: a billing portal and subscription configuration, installed with Composer, not a full application ([spark.laravel.com](https://spark.laravel.com/), fetched the same day).

If LamLab’s $149 file is a PDF, a checklist, or a thin Laravel skeleton, it is not in this market. The rest of this note assumes the product would have to be a maintained repo to deserve the name on the listing.

## What the leading kit earns now

TrustMRR’s ShipFast page, fetched 11 November 2026, said revenue is connected with a Stripe API key and was last updated that morning at 08:00 ([trustmrr.com/startup/shipfast](https://trustmrr.com/startup/shipfast)):

| Figure on that page | Value |
|---|---|
| All-time revenue | $1,273,191 |
| Last 30 days, in the page title | $1,146 |
| Active subscriptions | None. It is a one-time product |
| Listed prices | Starter $199, All-in $249, bundle with CodeFast $299 |
| Founder | Marc Lou, 423.5k followers on X |
| Users | About 8,433, as displayed on TrustMRR |
| Founded | July 2023 |

TrustMRR is Marc Lou’s own product. A Stripe connection is stronger than a screenshot and weaker than an audit. Refunds, ads, and support cost are not on the page. The 8,433 users figure is a profile field, not a count this project verified in Stripe.

Marc Lou’s own post, preserved on his site and dated 20 October 2026, gives selected monthly levels, not a full year: $0 in 2023, $126,000 in 2024, $25,000 in 2025, $2,000 in 2026 ([marclou.com](https://marclou.com/tweets/shipfast-went-from-0-mo-to-126-000-mo-then-back-down)). Those are his chosen snapshots. They match the direction of the TrustMRR 30-day number, not a precise monthly average.

A secondary write-up dated around 1 November 2026 claims the trailing month was about five sales and about $0.07 per visitor on roughly 19,000 visits ([Jimmy Decodes](https://www.jimmydecodes.com/en/cases/datafast-shipfast/)). That breakdown was not on the TrustMRR page fetched here. Use it as someone else’s reading, not as a LamLab fact. The useful confirmed point is enough: the famous kit still has a huge audience and is no longer producing large monthly sales.

At $149, $1,146 in a month is about eight sales if every buyer paid LamLab’s price. ShipFast’s mix is $199–$299, so its recent month is on the order of a handful of orders. That is the ceiling signal for a product whose founder has hundreds of thousands of followers. LamLab does not.

## Prices a $149 kit would sit next to

Captured 11 November 2026. Promotional strikethroughs are common. Recheck before quoting a competitor in a sales email.

| Product | Stack | Price evidence | What the money buys |
|---|---|---|---|
| ShipFast | Next.js | Homepage capture: $199, $249, and $299, shown against higher strikethroughs. Same numbers on TrustMRR | Auth, Stripe or Lemon Squeezy, MongoDB or Supabase, blog, components, lifetime updates on the plans that say so. No refund after repo access |
| Laravel Spark | Laravel, billing only | Fetched: **$99 per project** or **$199 unlimited**, each with **one year** of updates | Subscriptions, invoices, per-seat billing, Stripe and Paddle. The author is the creator of Laravel |
| SaaSykit | Laravel 13 | Page capture: **$239**, tenancy **$269**, Complete shown at **$299** against $399.99 | Full starter: plans, teams, admin, blog, Stripe, Paddle, Lemon Squeezy, Polar, Creem. “Pay once, build unlimited projects” |
| Larafast | Laravel 13, Livewire or Vue, Filament | Homepage ROI graphic says **$199**. Lemon Squeezy catalog the same day listed Livewire and Vue at **$299**, multitenancy at **$399**, and a full package at **$349** against $499. Their own September 2026 pricing article says checkout promos move the number inside roughly $169–$499 | Admin panel, several payment gateways, blog, lifetime updates claimed on the homepage |
| MakerKit | Next.js and other JS kits | Secondary tables in 2026 cluster around **$299–$349** Pro and **$599–$649** for a small team. Not re-fetched from makerkit.dev on this pass | Multi-tenancy, roles, billing. Frequent updates are the usual praise. Price and migration between major versions are the usual complaints |
| supastarter | Next.js, Nuxt, or TanStack | Secondary: about **$349 / $799 / $1,499** by seats | Breadth: several frameworks and payment providers |
| Free starters | next-forge, Open SaaS, and others | A November 2026 comparison lists both as free MIT kits ([UseDeploy](https://usedeploy.dev/blog/best-nextjs-saas-boilerplates-2026)) | Enough of a base that “I need any boilerplate” is no longer a reason to pay |

$149 undercuts ShipFast’s $199 and SaaSykit’s $239. It does not undercut Spark’s $99 single project, and it does not undercut free. A discount only matters if the repo is obviously better for a buyer who already lives in that stack.

## What buyers say after they pay

These are individual posts, not a survey.

- A December 2025 r/SaaS post says the author bought seven kits, spent about $500 and 40 hours, and concluded a matching stack can save roughly 20–30 hours. ShipFast felt generic and Mongo-bound. The same post says a technical founder with time should build the plumbing themselves ([thread](https://www.reddit.com/r/SaaS/comments/1pcl75d/i_spent_500_and_40_hours_testing_7_saas/)). The spend and the hour counts are the author’s.
- A February 2026 r/SaaS post from a freelance developer says client repos bought as “production ready” were bloated, and removing the unused auth and Stripe assumptions cost more than writing a small app ([thread](https://www.reddit.com/r/SaaS/comments/1r0smcs/90_of_the_saas_boilerplates_you_buy_are_scamming/)). One client story.
- An older honest review of ShipFast says it helps a middling developer and disappoints both experts and people who expected a finished SaaS. One commenter called the code and docs a disappointment and said the founder was absent from Discord ([thread](https://www.reddit.com/r/SaaS/comments/1d9kr5v/an_honest_review_of_shipfast/)).
- A 2024 blog argued ShipFast had public security issues and a weak response ([kristianfreeman.com](https://kristianfreeman.com/blog/shipfast-vulnerabilities)). That post is old relative to the codebase. The durable point is that buyers of a paid kit expect security patches, and a one-person shop inherits that duty.

The job that still gets paid is specific: teams, roles, seat billing, and a stack the buyer already uses, maintained when the framework moves. “Ship in five minutes” is the claim that generates refunds-in-spirit and angry posts. ShipFast’s terms say the repo is not refundable once access is granted.

## Cursor changes the pitch, not the whole job

MakerKit and others now sell `AGENTS.md`, Cursor rules, and MCP servers so an agent can work inside the kit. A secondary comparison argues the remaining value is edge-case fixes and an update stream, which a one-shot generation does not keep ([boilerplatehub.com](https://boilerplatehub.com/blog/cursor-saas-boilerplate)). Prices on that page ($129–$149 for ShipFast, $169–$199 for Larafast) disagree with the vendor pages captured the same season. Ignore those directory prices. The mechanism point still stands.

LamLab uses Cursor to build. So do the buyers. A kit that is only “auth plus Stripe, generated once” is what the buyer can ask Cursor to draft. A kit that stays current across Laravel releases, payment-provider API changes, and tenancy bugs is a product. That second version is a maintenance business.

## Laravel versus Next.js

LamLab’s store is Laravel. The demand center of this category is Next.js. ShipFast, MakerKit, and supastarter are JavaScript. The Laravel shelf is smaller and already occupied:

- Spark, from the framework author, at $99 or $199, for billing.
- SaaSykit at $239–$299, for a full Laravel 13 SaaS.
- Larafast, with public prices in the same band, for Livewire or Vue plus Filament.

A Laravel kit can be the right product for a PHP developer. It is the wrong product to advertise as a general “SaaS founder” boilerplate. A Next.js kit from a team whose daily codebase is Laravel starts behind MakerKit on every convention a Cursor agent needs.

Shipping both stacks doubles the update burden. Pick one only if this product is actually pursued. The evidence says it should not be the first pursuit.

## Who buys, and whether email can reach them

| Question | Finding |
|---|---|
| Buyer | A developer about to start a SaaS, usually a solo indie hacker. Not a non-technical founder. The kits say so, and the angry reviews are from people who expected otherwise |
| Trigger | A new repo this month. Invisible from outside |
| Where they look | The author’s X account, YouTube, boilerplate directories, Google, Reddit. ShipFast’s distribution is the founder’s audience. TrustMRR shows that audience and still shows about $1,146 in the last 30 days |
| Public email | Rare, personal, and hostile to “buy my boilerplate” |
| Proof before purchase | A public repo structure, a demo, docs, and recent commits. A Gumroad thumbnail is not proof |
| Sales cycle | Same day if the buyer already trusts the author. Never, if they do not |
| After the sale | Setup support, Discord or email, security fixes, framework upgrades. Lifetime updates are a cost, not a slogan |

This fails LamLab’s acquisition model. One agent writing from `connect@lamlab.me` cannot reproduce a 400,000-follower distribution channel, and the people who buy kits are unusually good at recognizing that email.

## What $149 would have to include to be honest

Compared with SaaSykit at $239 and Spark at $99–$199, a $149 Laravel kit is only coherent if it is obviously narrower than SaaSykit and more of an application than Spark.

A minimum a developer would compare:

- Laravel current release, one front end only.
- Email and password, one social provider, password reset.
- Stripe subscriptions and a working webhook, tested.
- A customer billing page and an admin list of users.
- Transactional email with a real provider, not a log driver only.
- A README that gets a stranger to a login in under an hour.
- A license that says one buyer, unlimited of their own apps, no resale of the kit.
- A written update window, for example 12 months, instead of an unfunded “lifetime.”

Leave out of version one: multi-tenancy, five payment providers, a blog, AI features, and a Discord. Those are how feature lists get long and how the February 2026 “bloat” complaint starts.

Gumroad fits a zip or a private GitHub invite. It does not fit ongoing pull-request support unless that labor is priced in. ShipFast refuses refunds after access. LamLab’s store has a refund culture in its product pages. A code product with a casual refund and a public repo will be bought, copied, and refunded. The policy has to be decided before the first sale: short refund only before the repo is opened, or no public code until payment clears.

## Maintenance this listing hides

A boilerplate is not a finished download. Laravel 13 is what SaaSykit and Larafast are advertising now. The next major version will break starter kits that are not updated. Stripe API versions do the same. Buyers of a $149 kit will write when checkout webhooks fail. That support is the product.

ShipFast’s collapse from the founder’s $126,000 month to a TrustMRR month of $1,146 is what a one-time code product looks like after the launch audience is exhausted. There is no subscription base to fall back on. TrustMRR shows no active subscriptions for ShipFast.

## Verdict

**Do not feature this, and do not build it next.**

The market has already paid, mostly in 2023–2025, mostly to people with an audience. The current run-rate of the category leader is small. Laravel buyers can already choose Spark, SaaSykit, or Larafast. Next.js buyers can choose ShipFast, MakerKit, supastarter, or a free starter. LamLab’s $149 price is not a strategy. Distribution and maintenance are the strategy, and both are missing.

Keep the listing unpublished, or leave it published only if the repo already meets the minimum above and the team accepts support. Do not spend the outbound agent on it. The bookkeeping scope-ledger test remains the better use of those emails, because those buyers can be named from their websites and the purchase is not a code-quality argument with a developer.

If a boilerplate is revisited later, the only version worth a build is a narrow Laravel billing starter with a 12-month update promise, sold to developers LamLab can already reach without cold email. That is a different go-to-market from the one in the product-intelligence recommendation, and it should wait until that recommendation is either validated or killed.
