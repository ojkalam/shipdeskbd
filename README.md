# ShipDesk BD

A Nuport-style e-commerce fulfillment & order management SaaS for Bangladesh.

Multi-tenant Laravel application that unifies multi-channel order management
(manual, WooCommerce, Shopify, public API), multi-warehouse inventory with an
append-only stock ledger, courier aggregation (Pathao / Steadfast / RedX),
customer management with BD phone dedupe, fraud prevention (delivery success
meter + IP blocking), COD reconciliation with channel P&L, SMS notifications,
and SaaS billing via SSLCommerz and bKash.

**Stack:** Laravel 13 · PHP 8.4+ · PostgreSQL 16 · Redis + Horizon · Pest · PHPStan (level 6) · Pint · Blade + Alpine

## Setup

Requirements: PHP 8.4+, Composer, PostgreSQL 16, Redis, Node 20+ (only for rebuilding assets).

```bash
git clone https://github.com/ojkalam/shipdeskbd.git && cd shipdeskbd
composer install
cp .env.example .env
php artisan key:generate

# create databases (set DB_USERNAME/DB_PASSWORD in .env to your postgres user)
createdb shipdeskbd
createdb shipdeskbd_test

php artisan migrate --seed   # seeds plans + two demo tenants with full demo data
php artisan test             # full suite against shipdeskbd_test
```

Demo logins (password `password`): `owner@dhakatrends.test`, `owner@ctgbazar.test`.
The seeder prints a ready-to-use public API key for the Dhaka Trends tenant.

Serve locally with `php artisan serve` (or `composer dev` for server + queue +
logs + Vite in one terminal).

## Queues & scheduler

Queues run on Redis via [Horizon](https://laravel.com/docs/horizon); the
scheduler polls courier tracking hourly:

```bash
php artisan horizon
php artisan schedule:work
```

**Database fallback:** if Redis is unavailable set `QUEUE_CONNECTION=database`
and `CACHE_STORE=database`, then run `php artisan queue:work`. All jobs are
driver-agnostic.

## Development commands

| Command | What it does |
|---|---|
| `composer test` | Pest test suite |
| `composer stan` | PHPStan static analysis (level 6) |
| `composer lint` / `composer fix` | Pint check / auto-fix |
| `composer check` | lint + stan + test (run before every commit) |

## Environment variables

| Variable | Purpose |
|---|---|
| `DB_*` | PostgreSQL connection (`shipdeskbd` dev, `shipdeskbd_test` tests) |
| `QUEUE_CONNECTION` / `CACHE_STORE` | `redis` by default, `database` fallback |
| `SSLCOMMERZ_STORE_ID` / `SSLCOMMERZ_STORE_PASSWORD` / `SSLCOMMERZ_SANDBOX` | Subscription checkout. Sandbox signup: developer.sslcommerz.com/registration |
| `BKASH_APP_KEY` / `BKASH_APP_SECRET` / `BKASH_USERNAME` / `BKASH_PASSWORD` / `BKASH_SANDBOX` | bKash tokenized checkout. Sandbox: developer.bka.sh |
| `PATHAO_*`, `STEADFAST_*`, `REDX_*` | Platform-level sandbox courier creds for demos/tests only — runtime courier credentials are stored **per tenant, encrypted** (Couriers page) |
| `FRAUD_CHECK_DRIVER` (`null`/`http`) / `FRAUD_CHECK_ENDPOINT` / `FRAUD_CHECK_API_KEY` / `FRAUD_CACHE_TTL_HOURS` | Delivery-success checker (e.g. fraudbd.com-style aggregator) |
| `SMS_DRIVER` (`log`/`http`) / `SMS_ENDPOINT` / `SMS_API_KEY` / `SMS_SENDER_ID` / `SMS_INITIAL_CREDITS` | SMS notifications via any BD bulk-SMS HTTP gateway |
| `API_RATE_LIMIT` | Public API requests/minute per key (default 60) |
| `BILLING_TRIAL_PLAN` / `BILLING_TRIAL_DAYS` / `BILLING_PERIOD_DAYS` | Subscription behavior |

## Sandbox credentials how-to

- **SSLCommerz**: register at developer.sslcommerz.com/registration → store id +
  password go into `.env`; success/fail/cancel/IPN URLs are served under
  `/billing/callbacks/sslcommerz/*` (CSRF-exempt, server-side validated).
- **bKash**: request tokenized-checkout sandbox credentials at developer.bka.sh.
- **Pathao**: merchant.pathao.com → Developer API for client id/secret +
  user credentials; add them on the Couriers page (sandbox toggle available),
  then press *Sync areas* to cache the city→zone→area hierarchy.
- **Steadfast**: API key + secret from the portal.packzy.com dashboard.
- **RedX**: request an `API-ACCESS-TOKEN` at redx.com.bd/developer-api (sandbox
  environment supported via the account's sandbox toggle).

## Public API

Create keys under **API** in the app. Send `X-API-Key` (or a Bearer token) to
`/api/v1/...`. Full contract: [`docs/openapi.yaml`](docs/openapi.yaml).

## Webhooks

- Store orders: `POST /webhooks/channels/{connection}` — WooCommerce
  (`X-WC-Webhook-Signature`) and Shopify (`X-Shopify-Hmac-Sha256`) HMACs are
  verified per connection; ingestion is queued and idempotent by external ref.
- Courier status: `POST /webhooks/couriers/{account}` with an
  `X-Webhook-Secret` header matching the account's `webhook_secret` credential.

## Deployment notes

- Works on Forge/Ploi-style hosts: PHP-FPM + nginx, PostgreSQL 16, Redis;
  daemons for `php artisan horizon`; cron `* * * * * php artisan schedule:run`.
- Set `APP_ENV=production` (disables Eloquent strict mode) and `APP_DEBUG=false`.
- `php artisan config:cache route:cache view:cache event:cache` on deploy.
- Queue failures are logged at `critical`; wire a log channel (Slack/mail) for alerts.
- For Docker, any standard Laravel 13 image works (needs `pdo_pgsql`, `gd`, `intl`).

## Project documents

- `shipdeskbd.md` — full product spec and milestone plan (source of truth)
- `PROGRESS.md` — milestone checklists
- `DECISIONS.md` — architecture and pivot log
- `docs/openapi.yaml` — public API contract
