# Storefront launch

Use the existing [GCP and Cloudflare deployment guide](DEPLOYMENT.md). Prepare a new release for the approved Git ref so the previous checkout remains available.

## Before deploying

- [ ] Confirm the delivery commitments in **Studio → Offers**. The seeded packages use 3 business days for the teaser, 5 business days for the trailer, 7 business days for the chatbot, and 5 days for the landing page. Timing begins when scope, deposit, and materials are ready. Scope and timing for custom systems are confirmed in writing.
- [ ] Back up Cloud SQL and record the current release directory. Keep the current `APP_KEY` and production credentials in `/var/www/lamlab/shared/.env`.
- [ ] Configure the existing mail transport with `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_ENCRYPTION`, `MAIL_FROM_ADDRESS`, and `MAIL_FROM_NAME` as required by the mail provider. Use a verified sender address. Set `MAIL_FROM_ADDRESS=connect@lamlab.me` and `MAIL_FROM_NAME=LamLab`. Project notifications and acknowledgement replies use `connect@lamlab.me`.
- [ ] Use the deployment guide's `QUEUE_CONNECTION=database` or `redis` and running Supervisor workers. Use a shared `CACHE_STORE=database` or `redis` for the IP rate limit and verify the origin's Cloudflare client IP configuration. The global cap is in MySQL and resets at midnight in `APP_TIMEZONE`.
- [ ] Leave `CHATBOT_ENABLED=false` until a staging request succeeds with the production model, transport, and credentials. Set `GEMINI_API_KEY` in the shared environment and `CHATBOT_DAILY_CAP=200` or your preferred limit. Accepted provider attempts count toward the cap even when Gemini is unavailable. [Gemini model reference](https://aistudio.google.com/docs/models/gemini-3.1-flash-lite)
- [ ] Leave `PAYMENT_INSTRUCTIONS_URL` blank to use the written-scope message, or supply an HTTPS instructions page. Turn on `INSIGHTS_ENABLED` when published posts are ready for the main navigation and homepage. Set `ENGINEER_AVAILABILITY_LINE` if you want to replace the existing engineer sentence.
- [ ] Add any approved clips using [the Sample work README](../public/demos/README.md).

## Release

- [ ] Deploy the approved remote branch or tag with `REPO_URL=<git-remote> /var/www/lamlab/current/deploy/scripts/deploy.sh <ref>`. The script installs locked dependencies, builds assets, applies migrations, rebuilds Laravel caches, switches `current`, and reloads PHP-FPM and the queue workers.
- [ ] Confirm the nullable booking columns and the daily-usage table were created with `sudo -u www-data php artisan migrate:status` from the active release. The catalogue migration installs the default offer records and preserves the original booking keys. Later edits are made in Studio → Offers.
- [ ] Apply the `/demos` location from [deploy/nginx/lamlab.conf](../deploy/nginx/lamlab.conf) to the active Nginx site. Keep the installed certificate and PHP-FPM settings. Validate with `sudo nginx -t` and reload Nginx. That location sends the gallery URL through Laravel while clips and posters are served from `public/demos`.
- [ ] After any environment changes, run `sudo -u www-data php artisan config:clear` and `sudo -u www-data php artisan optimize` from the active release, then use `bash deploy/scripts/reload-runtime.sh`. This also refreshes the route and view caches.
- [ ] Check `/up`, `/sitemap.xml`, and `/robots.txt`. Open each published offer page, use a booking link, and submit one inquiry from a team-controlled email address. Confirm the admin lead, delivery to the studio inbox, and acknowledgement. Check `supervisorctl status` and `php artisan queue:failed` if either message is delayed.
- [ ] Verify the empty gallery state or play an approved sample. Verify the chatbot's inquiry link while disabled, then enable only after checking one successful Gemini reply and the daily-cap fallback in staging.

## Rollback

1. Set `CHATBOT_ENABLED=false` and rebuild config if the demo is the issue.
2. To roll back the full release, drain pending storefront mail jobs on the current code if possible. Point `/var/www/lamlab/current` to the recorded release and run that release's `deploy/scripts/reload-runtime.sh`. Hold jobs that still need the new acknowledgement class for replay on a compatible release.
3. Leave both additive migrations applied. The previous code can run with the extra nullable columns and the usage table. This preserves inquiries received since launch. Follow the [database recovery procedure](DEPLOYMENT.md#8-backups) if a separate database incident requires recovery.
4. Verify `/up`, the main pages and intake form. Purge any cached public HTML or sitemap in Cloudflare if needed.
