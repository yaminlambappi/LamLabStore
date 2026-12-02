# Opportunity scoring

**Research date:** 11 November 2026  
**Method:** each factor is an integer from 0 to 10. The weighted score is Σ (score × weight) / 10, so a perfect row is 100. Weights are the ones in the brief.

| Factor | Weight |
|---|---:|
| Existing demand | 15% |
| Willingness to pay | 15% |
| Problem urgency | 10% |
| Buyer identification | 10% |
| Buyer accessibility | 10% |
| Outbound sales suitability | 15% |
| Competitive opportunity | 10% |
| Differentiation | 5% |
| Development feasibility | 5% |
| Long-term potential | 5% |

Scores are judgments made from the sources in [market-research.md](market-research.md). They are not measurements. A high demand score means public evidence that money is already spent or loudly discussed. It does not mean a search-volume number. Competitive opportunity is high only when a defined slice looks uncovered. Development feasibility is high when a small team can ship a sellable version after a paid test, not when a landing page is easy.

## Score guide

| Band | How it was used |
|---|---|
| 0–2 | Evidence against, or no way to find the buyer |
| 3–4 | Something exists, and it is crowded, cheap, or hard to reach |
| 5–6 | Mixed. Real signs, and a material hole |
| 7–8 | Strong public evidence on that factor |
| 9–10 | Not used. Nothing in this study was both proven and open |

No row received a 9 or a 10. Giving one would have overstated what a single pricing page or a single thread can prove.

## Scores

| Opportunity | Demand | Pay | Urgency | Identify | Access | Outbound | Compete | Differ | Build | Lasting | Weighted |
|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| Apparel decorator quote desk | 7 | 8 | 8 | 8 | 7 | 6 | 3 | 3 | 3 | 4 | **62.5** |
| Fixed-fee bookkeeping scope ledger | 5 | 5 | 6 | 8 | 7 | 8 | 4 | 6 | 7 | 6 | **61.5** |
| Remodeler proposal and change-order desk | 6 | 7 | 8 | 8 | 4 | 3 | 4 | 5 | 5 | 6 | **56.0** |
| Small agency change-order guard | 5 | 5 | 5 | 7 | 6 | 4 | 4 | 4 | 6 | 4 | **50.0** |
| Home inspector report alternative | 6 | 6 | 5 | 8 | 6 | 5 | 2 | 2 | 2 | 3 | **50.0** |
| Commercial video scope desk | 5 | 4 | 6 | 7 | 6 | 5 | 3 | 3 | 6 | 3 | **49.0** |
| Newsletter sponsorship desk | 4 | 2 | 4 | 8 | 8 | 7 | 3 | 3 | 7 | 3 | **49.0** |
| Interior design procurement tracker | 5 | 6 | 4 | 6 | 5 | 4 | 3 | 3 | 3 | 4 | **45.5** |
| Real estate listing and lead hub | 6 | 6 | 5 | 7 | 5 | 3 | 2 | 2 | 2 | 2 | **44.5** |
| Newsletter Operator OS | 4 | 2 | 3 | 6 | 7 | 6 | 3 | 2 | 8 | 2 | **43.0** |
| Video Editor Studio Ledger (as drafted) | 4 | 3 | 5 | 5 | 5 | 4 | 3 | 3 | 8 | 2 | **41.0** |
| Consultant business management system | 5 | 5 | 4 | 3 | 4 | 3 | 2 | 2 | 5 | 3 | **37.5** |
| Creative agency portfolio and client system | 3 | 3 | 2 | 6 | 6 | 3 | 2 | 2 | 8 | 2 | **35.5** |
| SaaS Founder Launch Kit | 5 | 6 | 3 | 3 | 3 | 2 | 2 | 2 | 3 | 3 | **34.5** |
| E-commerce brand growth vault | 3 | 2 | 2 | 6 | 5 | 3 | 2 | 2 | 7 | 2 | **32.5** |
| Ghostwriter Copywriting OS | 3 | 3 | 3 | 3 | 3 | 3 | 3 | 2 | 8 | 2 | **31.5** |
| UI/UX designer asset library | 4 | 5 | 2 | 4 | 3 | 2 | 2 | 2 | 3 | 3 | **31.5** |
| Solopreneur Operations OS | 3 | 2 | 2 | 2 | 2 | 2 | 2 | 2 | 8 | 2 | **24.5** |

Worked example, apparel, to show the arithmetic:

`(7×15 + 8×15 + 8×10 + 8×10 + 7×10 + 6×15 + 3×10 + 3×5 + 3×5 + 4×5) / 10 = 625 / 10 = 62.5`

Bookkeeping:

`(5×15 + 5×15 + 6×10 + 8×10 + 7×10 + 8×15 + 4×10 + 6×5 + 7×5 + 6×5) / 10 = 615 / 10 = 61.5`

## Why the highest score is not the recommendation

The weights put 40% on demand, willingness to pay, and urgency, and only 15% on competitive opportunity plus differentiation. Apparel scores 62.5 because shops provably pay $59–$244 a month and can be found. Competitive opportunity is a 3 and development feasibility is a 3, and those cells cannot outweigh the demand cells under this formula.

The brief also says not to compete with a mature platform unless a defined segment is uncovered. YoPrint Basic, fetched 11 November 2026, is that segment's product: unlimited quotes, pricing matrices, daily blank catalogs, approvals, a portal, and payments, at $59 per month on annual billing or $69 month to month. The formula does not know that. The decision file does.

Home inspectors are the same pattern at a lower score. They are easy to list, and Spectora is already well regarded. A 50 does not mean "build a report writer."

The bookkeeping ledger scores 61.5 with demand and willingness to pay held at 5. Those 5s are deliberate. Firms pay $15–$19 a month for adjacent tools, and they discuss underpricing in public. Nobody in the sources was shown buying a complexity-tier renewal desk from LamLab. Competitive opportunity is only a 4 because Timebun and a spreadsheet already cover the hours version of the job. Outbound is an 8 because the buyer is an email-native owner with a public site. That is the factor this company's distribution can actually use.

## Factor notes that keep the scores from drifting

**Existing demand.** Apparel, remodelers, inspectors, and real-estate tools have public pricing pages and review volume. Newsletter files and Notion systems have asking prices only. Asking price is not demand. Bookkeeping demand is for practice tools and for "charge more," not for this exact screen.

**Willingness to pay.** A $109 Printavo plan is stronger evidence than a $39 Gumroad file. Video Rate Lab at $79 once is evidence that video scope will not support a premium new brand. Bookkeeping willingness is inferred from neighboring subscriptions. Inference is why that cell is 5, not 8.

**Urgency.** Quoting and revising are per-job. A messy solopreneur workspace is not. Bookkeeping leakage is monthly, and owners often live with it, so urgency is 6 rather than 8.

**Identification and access.** Directories and services pages score high. "Solopreneurs" and "ghostwriters" do not. Access is lower than identification wherever the likely email is a form, a `support@` queue, or a phone-first owner. Remodelers are an 8 on identification and a 4 on access for that reason.

**Outbound suitability.** This is not "can we find an email." It is "would a relevant email from an unknown company plausibly be read and answered." Bookkeepers and newsletter advertise addresses score highest. Agencies, agents, and contractors score low. Apparel inboxes are monitored and already full of supplier mail, so outbound is a 6, not an 8.

**Competitive opportunity and differentiation.** These were scored down hard wherever a fetched pricing page already includes the core job. They are the reason several high-demand rows are rejected in the recommendation.

**Development feasibility.** Notion templates score 8 because they are easy and still should not be built. Apparel and inspectors score 2–3 because a credible product needs catalogs or a mobile inspection engine. The bookkeeping version-one scores 7 only because it refuses QuickBooks sync, payments, and a timer. The moment the spec adds those, the 7 is wrong.

**Long-term potential.** A hosted record that is revisited at renewal can last. A template shelf races to $19. Nothing here scored above 6, because LamLab has no distribution advantage yet and the specialist tools will copy a narrow feature if it matters.

## Weak evidence, flagged

| Opportunity | What is weak | What that means |
|---|---|---|
| Fixed-fee bookkeeping scope ledger | No proof anyone will pay for complexity units specifically. Timebun at $15/seat may be "close enough." Ardent's price was not visible | Paid test, then kill or build. Do not treat 61.5 as validation |
| Apparel decorator quote desk | Strong evidence of spend, weak evidence LamLab can differentiate | Do not build. The score is a market score |
| Remodeler desk | One public job story. Jobber's price was not on the fetched page. Email response is unknown | Channel test only |
| Commercial video | Pain is well discussed. Payment for a new tool is contradicted by a $79 product and by "use a contract" | Reject |
| Newsletter sponsorship | Best intent signal, worst price evidence | Reject |
| Solopreneur OS through UI kit | Either cheap substitutes, or buyers the agent cannot select | Reject |
| Home inspectors | Ratings come from a Capterra capture, not a fresh audit of 937 reviews | Enough to stay away. Not enough to quote the rating in an ad |

## Rank used for the decision

Raw weighted rank, for the record:

1. Apparel decorator quote desk, 62.5, do not build.
2. Fixed-fee bookkeeping scope ledger, 61.5, paid test.
3. Remodeler proposal desk, 56.0, email-response test only if the bookkeeping test is killed.
4. Small agency change-order guard, 50.0, do not start.
5. Home inspector alternative, 50.0, do not build.

The five product write-ups in [top-five-product-specifications.md](top-five-product-specifications.md) are these five, so the high scores are specified honestly, including the ones that should not be built. Commercial video (49.0) is covered in the market and competitor files as the salvage of original concept 8. It is not specified again as a build.

A score under 45, which includes every original concept except the real-estate hub at 44.5, is a reject without a build spec. Real estate is rejected in prose because the product cannot do the job the score's demand cells refer to.
