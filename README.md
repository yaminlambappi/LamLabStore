# LamLab

LamLab ([lamlab.me](https://lamlab.me)) is a digital-product storefront and commerce back office built on Laravel 12. Payments run through Gumroad, and the admin panel uses Metronic.

## What's included

**Storefront**
- **Discovery:** homepage, product catalogue with search, category and tag filters, sorting and pagination, category, tag and collection pages, bundles, and a blog.
- **Product pages:** galleries, live preview and documentation links, features, deliverables, requirements, changelog, installation guide, license, FAQ, refund and support information, server-side discount validation, and Gumroad checkout.
- **Information pages:** About, Support, Licensing, Privacy, Terms, Refund and Delivery pages (CMS-managed; legal pages ship as drafts for review), plus FAQ and a contact form with spam protection and rate limiting.
- **Newsletter:** double opt-in sign-up with one-click unsubscribe.
- **Customer library:** passwordless sign-in by one-time email link, purchased products, secure downloads, license keys and order history.
- **SEO:** titles, descriptions, canonical URLs, Open Graph, Product, Breadcrumb, FAQ and Article JSON-LD, an XML sitemap and `robots.txt`.

**Admin (Metronic)**
- **Catalog:** products (rich content, statuses including scheduled publishing, pricing and sales, versions, secure files, gallery, SEO), categories (hierarchical), tags, bundles and collections.
- **Sales:** orders (filters, CSV export, access control, item linking), customers (history, notes, status), discount codes, Gumroad mapping, and the webhook event log with retry.
- **Engagement:** contact enquiries (reply by email, message history) and newsletter subscribers.
- **Content:** pages, FAQs, blog posts, testimonials (only genuine ones can be published), and store settings (brand, homepage, SEO, analytics, newsletter).
- **Dashboard:** gross, refunds and net revenue, orders, customers, sales trend, product performance and conversion, discount usage and referrers, with date filters. It also shows a launch checklist and alerts.
- **Existing features:** user management, roles, permissions and menus (Admin Console), activity log and Sanctum API.

## Gumroad integration

Orders are created only from Gumroad notifications, never from browser redirects:
- Notifications are authenticated by a secret URL token and, when present, the `X-Gumroad-Signature` HMAC.
- Each sale is read back from the Gumroad Sales API when `GUMROAD_ACCESS_TOKEN` is set.
- Processing is idempotent per sale and event, handles refunds and disputes (including out-of-order delivery), and reconciles hourly.

See [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md#5-gumroad) for setup.

## Local development

```bash
composer install
npm install && npm run build

cp .env.example .env
php artisan key:generate

# create the database named in DB_DATABASE first
php artisan migrate --seed
php artisan storage:link
php artisan db:seed --class=ProductFamilySeeder   # optional: launch products as drafts

php artisan serve          # storefront at http://localhost:8000
php artisan queue:work     # emails and webhook processing
```

The admin panel is at `/admin`: sign in at `/login` as `superadmin` / `password` (or the `SUPERADMIN_PASSWORD` you set before seeding). Customers sign in at `/account`.

## Quality checks

```bash
php artisan test                                  # Pest suite (MySQL `testing` database)
./vendor/bin/phpstan analyse --memory-limit=2G    # static analysis
./vendor/bin/pint                                 # code style
npm run build                                     # production assets
```

## Permissions

Every admin controller action is a permission, such as `Commerce\ProductController@index`, assigned to roles in **Admin Console → User Roles**. Run `php artisan permissions:sync` after adding routes. Superusers bypass all checks.

## Deployment

Production setup on GCP with Cloudflare is covered in [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md): environment reference, Nginx, Supervisor and cron configs in `deploy/`, Cloud Storage, backups, rollback and health checks.
