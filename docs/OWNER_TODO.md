# Owner todo

Fill these before you rely on the public site. None of them are printed as `[[OWNER: ...]]` on the pages. Prices below are the defaults already seeded. Change them in the `prices` block of [database/content/lamlab.content.json](../database/content/lamlab.content.json) and run `php artisan lamlab:seed-content`.

## Confirm before you send the first invoice

- [ ] **Prices.** Chat agent $299 setup + $39/month. Automation $199 / $449. Management MVP $799. Web app from $1,200. Discovery $99, credited to custom software. Bug fix $79 / $199. Video $149 / $299. Starter Stack $549. Founding discount 15% for 5 spots. Starter Stack does not stack with the founding discount.
- [ ] **Founding spots.** Starts at 5. After you close one, lower `prices.founding_spots` and reseed. The site does not count leads for you.
- [x] **Inbox.** Public contact, staff notifications, and reply-to use `connect@lamlab.me`. On the server, set `MAIL_FROM_ADDRESS=connect@lamlab.me` and `MAIL_FROM_NAME=LamLab`.
- [ ] **Phone and WhatsApp.** Add them in Admin → Store settings. Leave WhatsApp blank to hide the link. Include the country code.
- [ ] **Demo links.** Each service has an empty `demo_url`. Add a URL in the content file when a demo exists. The page hides the link until then.

## After the first delivery

- [ ] Replace the founding-client block with a real case study and a real testimonial. Do not publish a quote the client has not approved.
- [ ] Add real portfolio projects in the admin. The portfolio page stays the engineer page until those exist.
- [ ] Have a lawyer read the pages at `/terms`, `/privacy-policy`, `/refund-policy`, `/delivery-policy`, and `/licensing`. They are a plain description of how the studio sells services.

## Optional

- [ ] `price_bdt` is null on every service. Add it in the content file if you want a taka figure stored. The public pages show USD.
- [ ] The admin Homepage settings tab is no longer a product shop, but the live homepage reads Studio settings, not that tab. Edit the JSON, not that tab, if you want the next deploy to keep your words.
