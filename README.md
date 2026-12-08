# EdyTech Website & Admin Portal

Laravel application for the EdyTech public website, admin dashboard and repair booking intake.
Built from the SRS v1.0. This repository currently holds the **application layer** (migrations,
models, seeders, controllers, views, tests). It is meant to be laid over a fresh Laravel install,
as described below.

> **Status:** first vertical slice. It has **not been executed yet** — the authoring environment
> could not reach Packagist, so nothing here has been run beyond PHP syntax checks. Expect to fix
> small things on first boot, and please report them. Run `php artisan test` first.

## Setup

Requires PHP 8.3+, Composer, Node 20+ and MySQL 8 (SQLite works for local dev and tests).

```bash
# 1. Fresh Laravel 12 skeleton in a temp folder
composer create-project laravel/laravel edytech-skeleton

# 2. Lay this repository's files over it (this repo wins on conflicts:
#    app/Models/User.php, app/Providers/AppServiceProvider.php, routes/web.php,
#    resources/css/app.css, resources/js/app.js, database/seeders/DatabaseSeeder.php)
rsync -a --exclude .git --exclude README.md ./ ../edytech-skeleton/

cd ../edytech-skeleton

# 3. Dependencies
composer require spatie/laravel-permission
npm install alpinejs vanilla-cookieconsent

# 4. Publish the permissions package migration (creates roles/permissions tables)
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"

# 5. Configure .env (DB_*, APP_URL, MAIL_*), then:
php artisan key:generate
php artisan migrate
# makes uploaded logos and service images publicly reachable
php artisan storage:link

# 6. Seed roles, permissions, starter content, and your first Super Administrator
ADMIN_EMAIL=you@example.com ADMIN_PASSWORD='choose-a-strong-one' php artisan db:seed

# 6b. Optional: load the EdyTech launch content (services, FAQs, categories).
#     Run it ONCE: it updates by slug/title, so re-running overwrites later admin edits.
php artisan db:seed --class=EdyTechLaunchContentSeeder

# 7. Run
# use one of these two (do not paste the comment after the command)
npm run dev
# npm run build
php artisan serve
```

The Spatie permissions migration (step 4) must be published before you run `php artisan migrate`,
so the `roles`/`permissions` tables exist when seeding. Migrations then run in timestamp order.

Admin login: `/admin/login`. The public site is at `/`.

Tests: `php artisan test` (uses in-memory SQLite by default in Laravel's `phpunit.xml`).

## What is in this slice

| Area | Status |
|---|---|
| Admin auth (rate limited, deactivated users blocked, session regeneration) | Done |
| Roles & granular permissions (6 roles from SRS 13.1, Super Admin bypass) | Done |
| Audit log (`activity_logs`) for logins, service/FAQ edits, booking changes | Done |
| Website settings screen (company, contact, WhatsApp, hero text, default SEO, notification address) | Done (`manage settings` permission; logo/favicon upload not yet) |
| Email notifications (queued): booking confirmation, staff alerts, status updates | Done, see "Email and queues" below |
| Services: categories, public list/detail, admin CRUD, publish permission, soft delete | Done (category CRUD and image uploads not yet) |
| FAQs: categories, public accordion + search, admin CRUD | Done |
| Booking intake: validation, honeypot, throttle, `EDY-YYYY-NNNNN` reference, status history | Done |
| Booking admin: filters, status, internal notes, assignment, history | Done |
| Customers: conservative matching, duplicate flagging | Done (no admin screen yet) |
| Contact form storing messages | Public done; **no admin inbox yet** |
| Testimonials (approval gate) | Model + homepage display; no admin screen yet |
| Dashboard with live counts | Done (no charts yet) |

## Email and queues

Mails are queued (`ShouldQueue`), so a slow mail server never delays a page. Which mails are sent:

| Event | Recipient |
|---|---|
| New booking | Customer (only if they gave an email) and staff alert address |
| Status becomes Appointment Scheduled, Awaiting Device or Cancelled | Customer |
| Contact form message | Staff alert address (reply-to is the sender) |

The staff address is **Settings > Notifications > Staff alert email**, falling back to the public email.
Mail failures are logged and never block a booking or show the visitor an error.

For local development, in `.env`:

```
MAIL_MAILER=log          # emails are written to storage/logs/laravel.log
QUEUE_CONNECTION=sync    # send immediately, no worker needed
```

For production use real SMTP or a transactional provider (`MAIL_*`), `QUEUE_CONNECTION=database` or
`redis`, and keep a worker running under Supervisor: `php artisan queue:work --tries=3`.

## Design decisions worth knowing

- **Booking references** come from a per-year counter row locked inside the booking transaction,
  so concurrent submissions cannot receive the same number.
- **Customer matching is deliberately conservative** (SRS 12.10). A returning customer is reused only
  when the normalised phone number *and* the name match. A phone match with a different name creates a
  new customer flagged `possible_duplicate_of`; nothing is merged automatically.
- **Publishing is a separate permission** from editing. Staff without `publish services` / `publish faqs`
  can save drafts but cannot flip the published flag.
- **Support Staff only see bookings assigned to them**; roles with `assign bookings` see all.
- **No default credentials.** The first Super Administrator is created from `ADMIN_EMAIL`/`ADMIN_PASSWORD`.
- **Seeded content is placeholder and unpublished.** Prices are `null`. Nothing goes live until staff
  confirm and publish it (SRS section 27 lists what EdyTech must supply).
- **All user-supplied text is escaped** in Blade (`{{ }}`); rich text will need a sanitiser when the
  blog/editor is added.
- Repair-system link is a plain `repair_job_ref` string for now. Nothing talks to the existing system
  until its schema/API has been inspected (SRS Phase 5).

## Not built yet (next slices)

1. Homepage/section management, About, team, pages, navigation
2. Media library, image uploads (services, cases, logo), private booking attachments
3. Repair cases portfolio, blog, testimonials admin, contact inbox, customers screen
5. Training/courses (information + enquiries; LMS is a later phase)
6. SEO: sitemap, robots, structured data, redirects
7. Repair Management System integration (needs access to that app's schema or API)
8. User & role management screens, 2FA, CSV export
9. Design pass on the public site (current styling is functional scaffolding)

## Search engines (sitemap, robots.txt, structured data)

- `/sitemap.xml` lists the public pages and **published** services only (no admin, thank-you pages, drafts or archived items).
- `/robots.txt` is generated by the app. **Delete `public/robots.txt`** (Laravel ships one) or the web server will serve that file instead.
  Outside `APP_ENV=production` it disallows everything, so local and staging sites are never indexed.
  In production it hides `/admin` and the thank-you pages and points to the sitemap.
- JSON-LD structured data: the homepage describes the business (`LocalBusiness` only when an address is set in
  Website Settings, otherwise `Organization`), service pages emit `Service` + `BreadcrumbList`, and the FAQ page
  emits `FAQPage` for published questions only. No prices are emitted, because the currency is not recorded.
- The booking and training thank-you pages carry `noindex`.
- After launch, submit `https://your-domain/sitemap.xml` in Google Search Console.
