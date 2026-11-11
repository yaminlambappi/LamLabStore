# Deploying LamLab

This guide covers a production deployment of LamLab on Google Cloud with Cloudflare-managed DNS. It assumes a single Compute Engine VM running Nginx and PHP-FPM, Cloud SQL for MySQL, and Cloud Storage for files. Adapt the paths if you use a different layout.

## 1. Architecture

```
Browser ──HTTPS──▶ Cloudflare (proxy, DNS) ──HTTPS (Full strict)──▶ Nginx ─▶ PHP-FPM (Laravel)
                                                                     │
                       Cloud SQL (MySQL 8) ◀─────────────────────────┤
                       Cloud Storage: public media bucket ◀──────────┤
                       Cloud Storage: private product files ◀────────┤
                       Queue worker (Supervisor) + cron scheduler ───┘
Gumroad ──HTTPS POST──▶ /webhooks/gumroad/{token}
```

- **Payments:** Gumroad handles checkout. LamLab never takes payment details. Orders are created only from verified Gumroad notifications, never from browser redirects.
- **Files:** product ZIPs and PDFs live in a private bucket (or a private local disk). Downloads are authorised per customer and served through short-lived signed URLs.
- **Queue:** emails and Gumroad webhook processing run on the queue. Without a running worker, nothing is delivered.

## 2. Server requirements

- PHP 8.2+ (8.3 recommended) with these extensions: `bcmath`, `ctype`, `curl`, `exif`, `fileinfo`, `gd`, `intl`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `zip` (and `redis` if you use Redis).
- Composer 2, Node.js 18+ and npm. Node is only needed at build time.
- MySQL 8 (Cloud SQL recommended), Nginx, Supervisor and cron.
- PHP limits that match your largest product file:
  ```ini
  upload_max_filesize = 512M
  post_max_size = 520M
  memory_limit = 256M
  max_execution_time = 120
  ```

## 3. First-time setup

```bash
# Directory layout used by deploy/scripts/deploy.sh
sudo mkdir -p /var/www/lamlab/{releases,shared}
sudo mkdir -p /var/www/lamlab/shared/storage/{app/public,app/private/assets,framework/{cache/data,sessions,views},logs}
sudo chown -R www-data:www-data /var/www/lamlab
cp .env.example /var/www/lamlab/shared/.env   # then edit, see section 4

# First release
REPO_URL=git@github.com:<you>/lamlab.git deploy/scripts/deploy.sh main

# Generate the key once and seed baseline data (roles, menus, permissions,
# superadmin, starter pages and FAQs). Seeders never overwrite existing records.
cd /var/www/lamlab/current
php artisan key:generate --force
php artisan db:seed --force
php artisan optimize

# Optional: create the ten launch product families as unpriced drafts
php artisan db:seed --class=ProductFamilySeeder --force
```

Then install the system services:

```bash
sudo cp deploy/nginx/lamlab.conf /etc/nginx/sites-available/lamlab && sudo ln -s ../sites-available/lamlab /etc/nginx/sites-enabled/
sudo cp deploy/supervisor/lamlab-worker.conf /etc/supervisor/conf.d/ && sudo supervisorctl reread && sudo supervisorctl update
sudo cp deploy/cron/lamlab /etc/cron.d/lamlab
sudo nginx -t && sudo systemctl reload nginx
```

Sign in at `https://lamlab.me/login` as `superadmin` with `SUPERADMIN_PASSWORD`, change the password immediately, then work through the dashboard's **launch checklist**.

## 4. Environment reference (production)

Secrets live only in `/var/www/lamlab/shared/.env`, never in git or the database.

| Variable | Production value / notes |
|---|---|
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` (never `true` in production) |
| `APP_URL` | `https://lamlab.me` |
| `APP_KEY` | generated once with `php artisan key:generate`; keep a secure backup |
| `FORCE_HTTPS` | `true` |
| `TRUSTED_PROXIES` | `*` only if the origin accepts traffic **exclusively** from Cloudflare (enforce with a firewall); otherwise list Cloudflare's IP ranges |
| `SECURITY_HSTS` | `true` once HTTPS works everywhere |
| `SESSION_DRIVER` | `database` (or `redis`) |
| `SESSION_SECURE_COOKIE` | `true` |
| `LOG_LEVEL` | `warning` (or `error`) |
| `DB_*` | Cloud SQL credentials (private IP or Cloud SQL Auth Proxy) |
| `QUEUE_CONNECTION` | `database` (or `redis`) |
| `CACHE_STORE` | `database` (or `redis`) |
| `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_ENCRYPTION` | your transactional email provider (Postmark, SES, Mailgun, SMTP, …) |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | a verified sender on `lamlab.me` (configure SPF/DKIM/DMARC in Cloudflare DNS) |
| `MEDIA_DISK` | `gcs` (or `public` for local media) |
| `ASSETS_DISK` | `gcs_private` (or `assets` for private local storage) |
| `GCS_PROJECT_ID` | your GCP project ID |
| `GCS_KEY_FILE` | path to a service-account key, or empty to use the VM's attached service account |
| `GCS_PUBLIC_BUCKET`, `GCS_PUBLIC_URL` | public media bucket and its URL (e.g. `https://storage.googleapis.com/<bucket>`) |
| `GCS_PRIVATE_BUCKET` | private product-file bucket |
| `DOWNLOAD_URL_TTL_MINUTES` | lifetime of signed download URLs (default 5) |
| `GUMROAD_WEBHOOK_TOKEN` | long random string, e.g. `openssl rand -hex 32` |
| `GUMROAD_SIGNING_SECRET` | from Gumroad → Settings → Advanced, after enabling ping signing |
| `GUMROAD_ACCESS_TOKEN` | Gumroad application access token with the `view_sales` scope |
| `GUMROAD_SELLER_ID` | your Gumroad seller ID (shown by **Test API connection** on the Gumroad admin page) |
| `SUPERADMIN_EMAIL`, `SUPERADMIN_PASSWORD` | used only by the first `db:seed`; use a strong password |
| `USER_DEFAULT_PASSWORD` | temporary password for staff accounts created in the admin; change from the default |

Store settings that aren't secret (brand, contact details, SEO, analytics IDs, homepage content) are edited in **Admin → Content → Store settings**.

## 5. Gumroad

1. **Products:** create each product (and bundle) on Gumroad with the same price as in LamLab. Gumroad charges the price set on Gumroad.
2. **Mapping:** in **Admin → Sales → Gumroad**, enter each item's Gumroad product ID and product URL. With `GUMROAD_ACCESS_TOKEN` set, the IDs and URLs are suggested automatically.
3. **Ping:** in Gumroad → Settings → Advanced, set the **Ping endpoint** to the webhook URL shown on the Gumroad admin page (`https://lamlab.me/webhooks/gumroad/<GUMROAD_WEBHOOK_TOKEN>`), enable **ping signing** and copy the secret into `GUMROAD_SIGNING_SECRET`.
4. **Refunds and disputes:** subscribe the same URL to the refund resources. These notifications are not signed by Gumroad. LamLab authenticates them with the URL token and reads each sale back from the API.
   ```bash
   for r in refund dispute dispute_won; do
     curl https://api.gumroad.com/v2/resource_subscriptions \
       -d access_token="$GUMROAD_ACCESS_TOKEN" -d resource_name=$r \
       -d post_url="https://lamlab.me/webhooks/gumroad/$GUMROAD_WEBHOOK_TOKEN" -X PUT
   done
   ```
5. **Discount codes:** create each code in **Admin → Sales → Discount codes**, and an identical code in Gumroad (Checkout → Discounts). LamLab validates codes and sends buyers to `…/l/<permalink>/<CODE>?wanted=true`, and Gumroad applies the discount.
6. **Test:** use **Send test ping** in Gumroad. The event appears in **Admin → Sales → Webhook events**, and test purchases are recorded with a *Test* badge and excluded from revenue reports.

How LamLab processes notifications:
- Every request must carry the secret URL token. Signed pings must also pass HMAC-SHA256 verification with a 5-minute timestamp tolerance.
- Events are stored once per `sale_id` + `resource_name`. Duplicate deliveries are counted and acknowledged, and only a failed attempt is re-queued.
- When `GUMROAD_ACCESS_TOKEN` is set, each sale is read back from `GET /v2/sales/:id` and that data is treated as the truth. An hourly `gumroad:reconcile` job also catches pings Gumroad dropped after exhausting its retries.
- Unmapped products are still recorded and flagged as **needs attention**. Saving the mapping links those orders automatically.

## 6. Google Cloud Storage

1. Create two buckets with **uniform bucket-level access**:
   - **Public media**, e.g. `lamlab-media`. Grant `allUsers` the *Storage Object Viewer* role, or put it behind Cloud CDN and set `GCS_PUBLIC_URL` to the CDN URL.
   - **Private files**, e.g. `lamlab-files`. Keep public access prevention **enforced** and enable object versioning.
2. Give the VM's service account (or the key in `GCS_KEY_FILE`) *Storage Object Admin* on both buckets. Signed download URLs also need the *Service Account Token Creator* role on that service account when no key file is used.
3. Set `MEDIA_DISK=gcs`, `ASSETS_DISK=gcs_private` and the `GCS_*` variables.

Files already uploaded to local disks are not moved automatically. Upload them again from the product admin, or copy them with `gsutil` and keep the stored paths.

## 7. Queue worker and scheduler

- **Worker:** `deploy/supervisor/lamlab-worker.conf` runs two `queue:work` processes. Jobs retry with backoff, and permanently failed jobs are listed by `php artisan queue:failed` and can be retried with `php artisan queue:retry all`.
- **Scheduler:** `deploy/cron/lamlab` runs `schedule:run` every minute. It handles scheduled publishing (every 5 minutes), Gumroad reconciliation (hourly), and queue and log pruning.
- **After every deploy:** `php artisan queue:restart` (the deploy script does this).

## 8. Deploying updates and rolling back

```bash
REPO_URL=git@github.com:<you>/lamlab.git /var/www/lamlab/current/deploy/scripts/deploy.sh <tag-or-branch>
```

The script clones into a new release directory, installs dependencies, builds assets, runs migrations, caches config, routes, views and events, switches the `current` symlink, reloads PHP-FPM and restarts workers. It keeps the last five releases.

To roll back:
1. Point `current` at the previous release: `ln -sfn /var/www/lamlab/releases/<previous> /var/www/lamlab/current`.
2. Reload PHP-FPM and run `php artisan queue:restart`.
3. Migrations are forward-only. If the bad release changed the schema, restore the database from a backup taken before the deploy instead of running `migrate:rollback` on live data.

## 9. Backups

- **Database:** enable Cloud SQL automated daily backups with point-in-time recovery, and take an on-demand backup before each deploy that includes migrations.
- **Files:** object versioning on both buckets. If you use local disks, back up `/var/www/lamlab/shared/storage/app` daily.
- **Secrets:** keep an offline copy of the production `.env`, especially `APP_KEY`. License keys are encrypted with it and can't be read without it.
- Test a restore regularly.

## 10. Health checks and monitoring

| Check | How |
|---|---|
| Application up | `GET https://lamlab.me/up` returns `200` (point an uptime monitor here) |
| Queue running | `supervisorctl status lamlab-worker:*`; `php artisan queue:monitor database:default --max=100` |
| Failed jobs | `php artisan queue:failed` (expect empty) |
| Scheduler running | **Admin → Sales → Webhook events** stays current; `storage/logs` shows no scheduler errors |
| Gumroad delivery | dashboard alerts for failed or rejected webhook events and unmapped orders |
| Errors | `storage/logs/laravel-*.log`, or the log viewer at `/log-viewer` (superusers only) |

## 11. Security checklist

- [ ] `APP_DEBUG=false` and `APP_ENV=production`.
- [ ] Cloudflare SSL/TLS mode is **Full (strict)** with an origin certificate, and "Always Use HTTPS" is on.
- [ ] The origin firewall only allows HTTP(S) from Cloudflare, and SSH is restricted.
- [ ] `FORCE_HTTPS=true`, `SESSION_SECURE_COOKIE=true`, `TRUSTED_PROXIES` configured.
- [ ] The private bucket enforces public access prevention, and the local `storage/app/private` directory is not web-served.
- [ ] The `superadmin` password has been changed, and staff have only the roles they need (**Admin → Admin Console → User Roles**).
- [ ] The log viewer (`/log-viewer`) and API docs (`/docs/api`) return `403` for non-superusers. This is enforced by gates.
- [ ] Legal pages have been reviewed and published.

## 12. Post-deploy verification

1. `https://lamlab.me/` and a product page load, and `view-source` shows a canonical URL and Product JSON-LD.
2. `https://lamlab.me/sitemap.xml` lists the published products, and `https://lamlab.me/robots.txt` disallows `/admin` and `/account`.
3. Send a Gumroad test ping and confirm a processed event plus a *Test* order.
4. Submit the contact form and confirm the notification email arrives.
5. Request a library sign-in link for a customer email and confirm the email arrives.
