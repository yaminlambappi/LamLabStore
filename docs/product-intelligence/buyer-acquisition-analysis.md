# Buyer acquisition analysis

**Research date:** 11 November 2026  
**Sender assumption:** a single agent mailbox, `connect@lamlab.me`  
**Rule:** relevant business email to a published address, with a real opt-out. Not a purchased list, not a scraped directory form, not a contact-form campaign.

This file answers the same four questions for every concept: who buys, where they are, why they would buy now, and whether an email agent can actually sell. Opportunities that fail identification or intent are marked reject even if the product is easy to build.

## Compliance boundaries for every concept

This is an operating design, not a legal opinion. Before any send, a person has to confirm it against the rules that apply to LamLab and to the recipient.

- **First test geography: United States businesses only.** Canada’s CASL, and UK/EU PECR and GDPR, are stricter about unsolicited commercial email. Do not add those countries because a directory happens to include them.
- **Identity.** The message comes from `connect@lamlab.me`, names LamLab, uses a truthful subject line, and includes a postal address.
- **Opt-out.** Every message tells the recipient how to stop mail. Stops are honored. One shared suppression list. A reply of "no" is a stop, not a follow-up trigger.
- **Source.** The address was published by the business for business contact, on its own site. A directory that offers a contact form is used only to learn the firm's name, then the firm's site is checked. If the site has no email, skip the firm.
- **Volume.** Start at 20 first-touch emails per mailbox per day. Two follow-ups, then stop. No parallel mailboxes to multiply the cap.
- **Relevance.** The first sentence has to cite a specific public page of that business. If the page does not support the sentence, do not send.
- **No deception.** Do not imply a prior relationship, a mutual client, or that the message is a reply.

## Original ten

### Solopreneur Operations OS — reject

| Question | Finding |
|---|---|
| Who buys | Undefined. "Solopreneur" is not a business type. It includes coaches, designers, Etsy sellers, and people who will not pay. |
| Observable signal | None that says they need an operating system this month. A Twitter bio is not intent. |
| Where | Not a directory. Personal sites often have no business email. |
| Why now | There is no trigger. Organization is a permanent, low-urgency wish. |
| Outbound fit | Poor. The agent cannot tell a buyer from a browser. Gumroad already lists similar files at $15–$39, so a cold email is asking for a premium without a reason. |
| Cycle and proof | Impulse buy if it happens at all. Proof would be a working duplicate, which is exactly what the free alternatives provide. |

### SaaS Founder Launch Kit — reject

| Question | Finding |
|---|---|
| Who buys | Technical founders who have not yet wired auth and billing. |
| Signal | A public "building in public" post is a weak signal and a crowded inbox. |
| Where | Indie Hackers, X, Product Hunt. Emails are often absent or are `founders@` aliases that are not read as buying channels. |
| Why now | Only when they are about to implement billing. The agent cannot see that. |
| Outbound fit | Poor. This audience recognizes cold email and already has Cursor or a boilerplate option from a known author. |
| Proof | They will open the repository, not a landing-page promise. LamLab would be selling into a stack (Next.js boilerplates) it does not use. |

### Creative agency portfolio — reject

| Question | Finding |
|---|---|
| Who buys | A principal at a studio that wants a new site. |
| Signal | A dated or broken site. Easy to see, and widely used by low-quality outreach. Pointing it out reads as an insult, not a diagnosis. |
| Where | Clutch, agency sites, Google. Emails are often published. |
| Why now | A rebrand or a lost pitch. Not visible on a normal Tuesday. |
| Outbound fit | The address is reachable and the inbox is hostile. Agencies receive this pitch constantly. A template is an easy no. |
| Cycle | A website decision is not a Gumroad impulse. They will compare Framer templates at $0–$149 first. |

### Ghostwriter Copywriting OS — reject

| Question | Finding |
|---|---|
| Who buys | Freelance ghostwriters and small LinkedIn-content shops. |
| Signal | A services page that offers ghostwriting. Many sellers have no services page. |
| Where | LinkedIn and personal sites. Business email is inconsistent. |
| Why now | A messy client, which the agent cannot see. |
| Outbound fit | Weak list, and the product is a prompt-and-Notion bundle already listed at $27–$75. |
| Proof | They can rebuild it. The email has to overcome that, and it cannot. |

### Real estate listing and lead hub — reject

| Question | Finding |
|---|---|
| Who buys | Agents and small team leaders who live in a lead feed. |
| Signal | An active listing site, a Zillow profile, a team page. Easy to find. Intent to buy a new hub is not. |
| Where | Brokerage sites, Realtor.com, state licensing lookups. Emails are common and heavily mailed. |
| Why now | When a portal lead source changes contract. That is a relationship sale into Follow Up Boss or the brokerage's stack, not a template sale. |
| Outbound fit | Identification is high. Suitability is low. The product also cannot deliver IDX/MLS, which is the feature the job requires. |
| Cycle | Agents delay, ask the broker, and compare a $69/user tool. A template does not survive that comparison. |

### E-commerce brand growth vault — reject

| Question | Finding |
|---|---|
| Who buys | A store owner or head of growth at a Shopify brand. |
| Signal | A live store. That signal is shared with every app salesperson. |
| Where | The store's contact email, often `support@` or `hello@`, read by customer service rather than by the buyer of analytics. |
| Why now | When ads get expensive. The purchase that follows is an app with store data, not a vault. |
| Outbound fit | Poor. The inbox is trained to ignore "quick idea for your brand." |
| Proof | They will ask what it connects to. The honest answer, for a vault, is nothing. |

### Consultant business management system — reject as a general offer

| Question | Finding |
|---|---|
| Who buys | Almost every independent professional. The category is too wide to write one true sentence. |
| Signal | A services page plus a Calendly link. That describes the whole coaching and freelance internet. |
| Where | Personal sites. Emails vary. |
| Why now | A new retainer, a late invoice, a tax season. The agent does not know which. |
| Outbound fit | Mediocre addresses, weak intent, and HoneyBook/Dubsado/Bonsai already occupy "run my client work." |
| Cycle | If they are unhappy with a price increase they still need payments. They will trial the incumbent, not buy an unknown suite. |

The bookkeeping-specific version is in the next section. Do not email "consultants" as a class.

### Video editor studio ledger — reject

| Question | Finding |
|---|---|
| Who buys | Freelance editors and small commercial studios. |
| Signal | A portfolio with a business email. Studios are easier to qualify than freelance reel pages. |
| Where | ProductionHUB, studio sites, Google "commercial video production" plus a city. [ProductionHUB](https://www.productionhub.com/directory) is a public directory. |
| Why now | An unpaid extra cut. Real, and invisible to the agent until they describe it. |
| Outbound fit | Reachable. The offer is weak because Video Rate Lab is $79 once and Cutvey Solo is $29/month on annual billing, and peer advice is "put it in the contract." |
| Proof | They will ask to see a proposal that understands cutdowns and usage. A ledger template will not pass. |

### UI/UX asset library — reject

| Question | Finding |
|---|---|
| Who buys | Product designers and design engineers, mostly at companies or established freelancers. |
| Signal | A Dribbble or portfolio site. Taste, not pain. |
| Where | Portfolios. Email is inconsistent. The buying motion for Untitled UI is browsing a pricing page, not answering a stranger. |
| Why now | A new design system at work. Procurement or a team license may be required above the $129 solo kit. |
| Outbound fit | Poor. Visual products are judged visually, and free kits exist. |
| Cycle | Short if the file is trusted. Trust is the missing asset. |

### Newsletter operator OS — reject

| Question | Finding |
|---|---|
| Who buys | An operator who already sells, or is about to sell, sponsorships. |
| Signal | A public advertise, sponsor, or media-kit page. This is one of the best intent signals in the whole study. |
| Where | The newsletter's own site. The advertise address is published in order to receive commercial mail. |
| Why now | An unsold issue or a sponsor asking for rates. |
| Outbound fit | The channel fits. The product does not. Kits already ask $7–$39, and marketplaces take a cut in exchange for demand the operator does not have to hunt. An "OS" does not bring a sponsor. |
| Cycle | Could be same-week for a $19 file. That is not a business LamLab should staff. |

## Alternatives

### Fixed-fee bookkeeping scope ledger — test

| Question | Finding |
|---|---|
| Who buys | The owner of a US bookkeeping firm of one to five people that sells monthly fixed fees. Not a tax-only CPA mill, not a 30-person firm on Karbon, not a freelancer who bills hourly on purpose. |
| Business characteristics | Services page offers monthly bookkeeping, and often payroll or catch-up. Pricing is either vague ("packages from") or tiered by accounts, transactions, or entities. Team page is small. QuickBooks is mentioned. |
| Intent signals the agent can actually see | Published language such as "monthly bookkeeping," "cleanup," "catch-up," "payroll," "additional entities," or a package list without a numeric cap. A page that already shows a strict cap and an overage rate is a weaker lead: they may have solved it. A page that says "we track time in Timebun / Financial Cents" is a skip. |
| Where | Google queries for bookkeeping services plus a city. Intuit's [Find-a-ProAdvisor](https://quickbooks.intuit.com/find-an-accountant/) to discover names, then the firm's own website for a published email. State society directories only where the listing is clearly public and the follow-up is on the firm's site. |
| Email availability | Often `hello@`, `info@`, or a named partner on the contact page. Many ProAdvisor profiles do not expose an email; they expose a form. Skip those unless the firm site adds an address. Expect a meaningful share of names to be unusable. That is a constraint, not a reason to use the form. |
| Decision maker | At one to five people, the owner reads the mail. A larger firm may route `info@` to an admin. Prefer a named partner when it is published. |
| Personalization material | The services paragraph, the package names, the cities they serve, and whether they mention payroll or multiple entities. Do not invent their client count or their rates. |
| Why now | Renewal season, a client who added a sales channel, or a new entity. The agent cannot see the client's books. The honest trigger in the email is the firm's own published package language, plus an invitation to price one fictional month. Urgency is moderate. Many owners have tolerated leakage for years. |
| What the money is | One underpriced monthly client. The January 2026 Reddit thread has practitioners calling $90/month too low and naming $300 as their own minimum ([thread](https://www.reddit.com/r/Bookkeeping/comments/1qokt18/pricing_question/)). That is an illustration of the conversation, not a measured average loss. |
| Objections | "I absorb variance until renewal." "I already have Financial Cents." "I will not track hours." "Another login." "This is a spreadsheet." The product has to answer the last three. The first objection means the buyer may still want a renewal number and not a mid-month bill. The pitch should allow either. |
| Outbound fit | Best of the set. They live in email because their clients do. They are pitched less than agencies and agents. A specific note about their published packages can be legitimate. A generic "quick question" cannot. |
| Will they buy from LamLab | Only if the first screen shows their kind of package, not a timer, and the price is a card purchase. They will not sit through a demo-and-implement cycle for a $149 product. |
| Cycle | Hypothesis: 7–21 days for an owner, if a sample month is in the first email. Longer if a partner must agree. Unproven. |
| Proof before they pay | A sample month built from a fictional client that matches the structure of their public tiers, a renewal number, and a refund if they cannot run three of their own clients on it. Not a testimonial LamLab does not have. The admin product already forbids publishing testimonials that are not genuine. Keep that rule. |

**List-building procedure for the first 50** is in [commercial-validation-plan.md](commercial-validation-plan.md). The short version: US cities, firm website, published email, fixed-fee language, no evidence they already run a retainer tool, stop at 50 qualified firms. Do not buy a list to fill the gap.

### Remodeler proposal and change-order desk — channel test only

| Question | Finding |
|---|---|
| Who buys | A residential remodeler or kitchen-and-bath firm that writes project proposals, not a one-van handyman and not a production builder with an estimating department. |
| Signal | A services page for kitchens, baths, or additions, and a project range if they publish one. "Email us for a quote" is a reaching signal. It is also a signal they may be happy in email. |
| Where | Google Maps and the company site. License boards can confirm the firm exists. Use the board to verify, not as a place to harvest personal mobile numbers. |
| Email | Often published, and often unread by the owner during the day. The reader, if anyone, may be an office manager. That is the person who might care about proposal templates. It is a hypothesis. |
| Why now | Every unsold estimate. Strong operational urgency. The agent cannot see the open estimates. |
| Money | The one public story is a tankless upgrade that paid for a year of field-service software ([Reddit](https://www.reddit.com/r/Contractor/comments/1s4e3wt/does_anyone_use_jobber/)). Do not generalize it into a market size. |
| Objections | "We use Jobber." "I'll call you." "Send a PDF." "My estimator already has Excel." |
| Outbound fit | Weak until a test says otherwise. If 50 emails produce almost no replies, the category is rejected regardless of how good the quoting job is. |
| Cycle | Owners who do buy software often need to see it on a phone, on a job. That is a longer cycle than Gumroad is good at. |

### Apparel decorator quote desk — do not pursue

| Question | Finding |
|---|---|
| Who buys | A screen-print, embroidery, or DTG shop quoting custom apparel. |
| Signal | A quote form, a blank-apparel catalog mention, or a services list of print locations and stitch counts. |
| Where | Shop sites, [PRINTING United directory](https://directory.printing.org/), [ScreenPrinting.com decorator directory](https://www.screenprinting.com/pages/screen-printer-directory). |
| Email | Frequently published because customers send art to it. This is a genuinely monitored inbox. |
| Why now | Quote turnaround. Printers described quoting math as the first thing worth automating ([Reddit](https://www.reddit.com/r/SCREENPRINTING/comments/1qy7ot5/what_shop_management_software_are_people_actually/)). |
| Money | They already pay $109 or $244 a month to Printavo, or $59–$69 to YoPrint. Willingness to pay is not the issue. |
| Outbound fit | Good channel, closed product. An email that says "you might be overpaying Printavo" loses to YoPrint's free trial, which includes catalogs LamLab cannot match. |
| Decision | Do not build a list for this until YoPrint's Basic plan no longer includes unlimited matrices and supplier catalogs. |

### Commercial video scope desk — do not pursue

| Question | Finding |
|---|---|
| Who buys | A commercial or corporate video studio, or a busy editor with a studio site. Not a wedding videographer already inside HoneyBook, and not a film student. |
| Signal | A services page that lists brand films, cutdowns, or usage. An advertise-style "work with us" email. |
| Where | Studio sites and [ProductionHUB](https://www.productionhub.com/directory). |
| Why now | A client adding formats. Real, and already answered by a contract, by Video Rate Lab at $79, and by Cutvey from $29/month annual. |
| Outbound fit | Reachable, and the recipient can forward the mail to a producer. The offer is late. |
| Decision | Do not mail this campaign. It spends the same 20-a-day cap the bookkeeping test needs. |

### Small agency change-order guard — do not pursue first

| Question | Finding |
|---|---|
| Who buys | Owner of a 2–8 person web, brand, or dev shop under the size where Scoro's five-seat minimum makes sense. |
| Signal | A services page and a case-study list. Almost no public signal of margin trouble. |
| Where | Clutch, Google, the studio site. Emails are easy. |
| Why now | A project that slipped. Invisible from outside. |
| Outbound fit | The list is easy and the culture is hostile. They sell email for a living. A tool that duplicates a spreadsheet their own industry guides recommend will be ignored. |
| Decision | Park. Revisit only if the bookkeeping test proves the agent can earn replies at all, and even then pick one niche (for example Shopify implementation shops) rather than "agencies." |

### Newsletter sponsorship desk — do not pursue

| Question | Finding |
|---|---|
| Who buys | Operators with an advertise page. |
| Signal | That page is the best intent signal in this study. |
| Where | The page itself. |
| Why now | Rates, or an empty issue. |
| Outbound fit | Excellent access, insufficient price. $7–$39 products already occupy the shelf. Mailing them spends reputation on a product that cannot support LamLab. |

### Interior designers — do not pursue

Findable through studio sites. Already served from about $55/month upward by DesignFiles, Studio Designer, and Houzz Pro (secondary and vendor comparison pages, November 2026). A procurement sheet does not replace a trade catalog. Skip.

### Home inspectors — do not pursue

Licensing lists make them unusually easy to identify. Spectora at $109/month, with a high public rating on Capterra's pricing summary, plus cheaper report writers, means the list would be used to sell into a satisfied market. Skip. Do not collect inspector emails "in case."

## What the agent cannot do

- It cannot see who is unhappy, who is renewing, or who just lost a client. Public pages are a weak proxy. Write them that way.
- It cannot turn a directory form into consent.
- It cannot manufacture a buyer in a category where the product is a $19 file.
- It should not run five campaigns at once. The daily cap is the scarce resource. The bookkeeping test uses it. The remodeler test uses it only if the first test is killed.
- It will be wrong about fit often. The qualification step before send is part of the product, not a preface to it.

## Acquisition effort, by concept

| Concept | Research per qualified prospect | Sales complexity | Use the agent's time? |
|---|---|---|---|
| Bookkeeping scope ledger | 5–8 minutes: site, package language, email, skip rules | Low if the sample month is templated. Owner can pay by card | Yes, first |
| Remodeler desk | 5–7 minutes, plus a guess about whether email is read | High. Phone habit, incumbent software | Only as a 50-email channel test |
| Apparel quoting | 5 minutes, and the fit is often obvious | High. They will compare YoPrint on catalogs | No |
| Video scope | 6 minutes | Medium. They will compare $79 Video Rate Lab | No |
| Agency change orders | 5 minutes | High. Skeptical readers | No |
| Newsletter kit | 3 minutes. Advertise pages are fast | Low, and the price is low | No |
| Solopreneur, ghostwriter, UI kit, launch kit | High time, low hit rate | Low intent | No |
| Real estate, generic consultant OS, e-commerce vault | Fast to find, poor intent | They compare a platform | No |

The constraint is not imagination. It is a few dozen careful emails a day from one address, to people whose public site shows the problem the product actually handles.
