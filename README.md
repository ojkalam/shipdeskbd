# ShipDesk BD

A Nuport-style e-commerce fulfillment & order management SaaS for Bangladesh.

Multi-tenant Laravel application that unifies multi-channel order management,
multi-warehouse inventory, courier aggregation (Pathao / Steadfast / RedX),
customer management, fraud prevention, COD reconciliation, and SaaS billing
via SSLCommerz and bKash.

**Stack:** Laravel 13 · PHP 8.4+ · PostgreSQL 16 · Redis + Horizon · Pest · PHPStan (level 6) · Pint · Blade

## Setup

Requirements: PHP 8.4+, Composer, PostgreSQL 16, Redis, Node 20+.

```bash
git clone https://github.com/ojkalam/shipdeskbd.git && cd shipdeskbd
composer install
cp .env.example .env
php artisan key:generate

# create databases (adjust user to your local postgres user)
createdb shipdeskbd
createdb shipdeskbd_test

php artisan migrate
php artisan test
```

Set `DB_USERNAME` / `DB_PASSWORD` in `.env` to your local PostgreSQL credentials.

## Queues

Queues run on Redis via [Horizon](https://laravel.com/docs/horizon):

```bash
php artisan horizon
```

**Database fallback:** if Redis is not available, set `QUEUE_CONNECTION=database` and
`CACHE_STORE=database` in `.env` and run `php artisan queue:work` instead of Horizon.
All jobs are driver-agnostic.

## Development commands

| Command | What it does |
|---|---|
| `composer test` | Run the Pest test suite |
| `composer stan` | PHPStan static analysis (level 6) |
| `composer lint` | Pint code-style check (no changes) |
| `composer fix` | Pint auto-fix |
| `composer check` | lint + stan + test (run before every commit) |

## Environment variables

See `.env.example` for the full list. Third-party integrations (SSLCommerz, bKash,
Pathao, Steadfast, RedX, fraud check, SMS) are configured in `config/services.php`
and read only from env — no keys in code. Courier credentials used at runtime are
per-tenant and stored encrypted; the env-level courier credentials are for sandbox
tests and demos only.

## Project documents

- `shipdeskbd.md` — full product spec and milestone plan (source of truth)
- `PROGRESS.md` — live milestone checklists
- `DECISIONS.md` — architecture and pivot log
