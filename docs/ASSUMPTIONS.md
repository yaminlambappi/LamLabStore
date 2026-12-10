# Assumptions

Decisions made so the launch content could ship without another round of questions. Change the prices in `database/content/lamlab.content.json` and reseed. The public site never shows `[[OWNER: ...]]` markers.

1. **Founding spots start at 5.** The seeder writes `studio_settings.founding_spots_remaining`. It does not count leads. Change `prices.founding_spots` and run `php artisan lamlab:seed-content` again.
2. **Starter Stack is $549.** Chat setup $299 + one automation $199 + a 15-second video $149 = $647. The bundle is 15% off, rounded to the dollar. The founding-client 15% does not stack on this bundle.
3. **Video and chat prices follow the brief.** A 30-second video with three cuts is $299 (the live site said $249). The website chat agent is $299 setup and $39/month (the live site said $450 + $49/month).
4. **Landing pages leave the catalog.** `/offers/landing-pages` redirects to web application development. `/offers/custom-systems` redirects to custom software. `/offers/ai-video-trailers` redirects to AI Promo Video. `/offers/website-chatbots` redirects to the AI Chat Agent.
5. **Old service URLs redirect.** `custom-software-development` stays. `full-stack-web-development` and `saas-and-product-engineering` redirect to web applications. `backend-and-api-engineering` redirects to custom software. `ai-powered-solutions` redirects to the AI Chat Agent.
6. **`is_published` is the public flag.** The content file calls it `is_active`. No column was renamed.
7. **JSON wins for `managed_by = seeder`.** An admin edit to those rows is replaced on the next seed. Edit the JSON, then seed. Rows with any other `managed_by` value are left alone.
8. **Phone and WhatsApp render only when General settings has them.** Empty stays empty. The studio inbox is `connect@lamlab.me`. The seeder writes that address into contact, notification, and support email when those fields are empty, still `hello@example.com`, or still the old `hello@lamlab.me` address.
9. **Paid discovery ($99, credited) applies to custom software.** Fix It Fast: the first fix is shown working, then the sprint price is due. If the bug cannot be reproduced, there is no fee.
10. **The header button says “Book a call”.** The hero, service pages, offers, and closing section say “Book a free 20-minute call”. The header is too narrow for the full sentence.
11. **Sample work stays on the homepage only when real demo files exist.** No placeholder clips are invented.
12. **Legal pages are a plain-language draft for a services studio.** They remove Gumroad and download-library language. They are not a lawyer’s opinion. Review is listed in `docs/OWNER_TODO.md`.
13. **The unused admin “Homepage” settings tab is updated** so it no longer describes a digital-product shop. The live homepage reads `studio_settings`, not those fields.
14. **`price_bdt` stays null.** USD is the public currency.
