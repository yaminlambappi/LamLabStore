# Deploy the launch content

Do this on the server after you pull `content/launch-offers`. It updates marketing rows only. It does not touch users, leads, messages, orders, uploads, or sessions.

From the release directory (`/var/www/lamlab/current` if you use the layout in `docs/DEPLOYMENT.md`):

```bash
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan lamlab:seed-content --dry-run
php artisan lamlab:seed-content
php artisan optimize:clear
php artisan optimize
sudo supervisorctl restart lamlab-worker:*
```

`npm run build` is only needed if this release changes CSS or JS and the built assets are not already in the release. This content release changes `resources/css/culture.css` (the brand line under the hero). Build assets if that file is part of the release you pulled:

```bash
npm ci
npm run build
```

## What the seeder clears

The command forgets `storefront:nav`, `storefront:footer`, and `storefront:sitemap-pages`, then clears compiled views. `php artisan optimize:clear` also clears config, route, and view caches. Restart the queue workers so inquiry mail uses the new code.

If Cloudflare is caching HTML, purge the home page, `/services`, `/offers`, and `/start` once in the dashboard. The app does not call the Cloudflare API.

## Dry-run first

`--dry-run` prints the report and writes nothing, including no snapshot. Read `SEED_REPORT.md` after a real run. The second real run should say `Changes: 0`.

## Smoke test

- Home hero is about customers getting an answer. The brand line is “Intelligence, Engineered.”
- `/services/ai-chat-agent` shows $299 and a booking link.
- `/offers/landing-pages` redirects to web applications.
- `/start?service=ai-chat-agent` pre-selects that service.
- Submit a test inquiry. It should arrive at `connect@lamlab.me` only if a queue worker is running. A visitor who replies to the acknowledgement reaches that same address.

## Rollback

Each real run writes `storage/seed-backups/content-YYYYMMDD-HHMMSS.json` before it changes rows.

```bash
php artisan lamlab:seed-content --rollback=storage/seed-backups/content-YYYYMMDD-HHMMSS.json
php artisan optimize:clear
```

That restores the rows from the snapshot and deletes rows that run created. It does not touch leads or users.

Editing seeded copy in the admin is temporary. The next seed overwrites rows with `managed_by = seeder`. Change the JSON, commit, pull, and seed again.
