# DECISIONS

## 2026-07-12 — Money storage

Context: All monetary amounts (order totals, COD amounts, plan prices, delivery fees,
settlements, expenses) need exact arithmetic in BDT.
Options: integer paisa (`bigint`) vs `decimal(12,2)`.
**Decision: integer paisa stored as `bigint`** (1 BDT = 100 paisa). Column names are
suffixed `_paisa` (e.g. `total_paisa`, `cod_amount_paisa`, `monthly_price_paisa`).
Consequences: no float rounding errors, cheap integer math and aggregation; display layer
divides by 100 and formats as `৳`. All money passed through code as `int`.

## 2026-07-12 — Framework versions

Laravel 13.19 (latest stable at bootstrap time; spec required 11+), PHP 8.5, PostgreSQL 16,
Pest 4 for tests, Larastan (PHPStan 2.x) level 6, Pint for style. Redis client is `predis`
(the `phpredis` PHP extension is not installed on the dev machine).

## 2026-07-12 — PHPStan parallel workers disabled locally

PHPStan's parallel worker processes fail silently in the local sandboxed environment
(exit 1, no output). `phpstan.neon` pins `parallel.maximumNumberOfProcesses: 1`.
Analysis is identical, just single-process. CI runs the same config.

## 2026-07-12 — Plan limits when no subscription exists

Context: enforcement needs a rule for tenants with no current subscription (trial expired,
plans not seeded in dev, or between subscriptions).
Decision: **no current subscription ⇒ no limits enforced** (grace state). Every real tenant
gets a 14-day trial at registration (`StartTrial`), so this only affects lapsed tenants;
a hard subscription gate (block app access when lapsed) is deferred to M13 hardening.
Consequences: M1 tests and bare environments work without seeding plans.

## 2026-07-12 — Subscription periods are rows, not mutations

Paying an invoice cancels any current subscription row and inserts a fresh `active` row
with a 30-day period (`ActivateSubscription`). History is preserved; renewal == upgrade.

## 2026-07-12 — Courier sandbox verification pending credentials

M6 exit criteria ask for one real sandbox consignment per courier. Adapters and the
dispatch pipeline are fully covered by Http::fake tests against the documented response
shapes (Steadfast portal.packzy.com/api/v1, Pathao courier-api-sandbox.pathao.com, RedX
sandbox.redx.com.bd). Real sandbox verification requires merchant sandbox credentials the
project does not have; when they are added to `.env`, verify one consignment per courier
via `php artisan tinker` and record the consignment ids here.

## 2026-07-12 — Courier cancellation

None of Steadfast/Pathao/RedX expose a public cancellation API. `cancelShipment()` returns
an unsuccessful CourierResponse with guidance instead; the internal Cancelled status exists
for webhook/poll ingestion of courier-side cancellations.

## 2026-07-12 — M13 security checklist (v1.0.0)

Re-ran per spec M13.3:

- **Policy coverage**: every routed resource is guarded — Product, Warehouse,
  PurchaseOrder, Customer (+merge), Order (view/create/update/transition/assign),
  CourierAccount, Shipment, ChannelConnection, TenantInvitation, User (member
  management) have Policies; settings surfaces (billing, fraud, accounting,
  notifications, api-keys) gate on spatie permissions. Cross-tenant access 404s
  via the tenant-scoped route binding (tested per resource).
- **Mass assignment**: all models use explicit `$fillable` / `#[Fillable]`;
  Eloquent strict mode (`Model::shouldBeStrict`) runs in every non-production
  environment, so discarded attributes throw in tests (caught one real bug:
  `email_verified_at` on User).
- **Webhook signatures**: WooCommerce + Shopify HMACs verified per connection;
  courier webhooks require the per-account `webhook_secret` (hash_equals);
  SSLCommerz callbacks are never trusted — server-side validator API with
  amount/currency match before activation; bKash executes/queries server-side.
- **Encrypted credentials**: `courier_accounts.credentials` and
  `channel_connections.credentials` use `encrypted:array` casts (tested at the
  raw-column level); API keys stored as sha256 hashes only.
- **Grep gates**: zero TODO/FIXME/dd(/dump(/withoutMiddleware in app/; zero
  skipped tests; `.env.example` covers every integration variable.

## 2026-07-12 — Coverage report

`php artisan test --coverage` requires Xdebug/PCOV, which the dev machine does
not have installed. Coverage runs are wired for CI (pcov can be enabled in the
GitHub Actions PHP setup); every Policy and adapter method is exercised by at
least one test per the M13 review.

## 2026-07-12 — GitHub pushes

`gh` CLI is not installed. Remote `origin` is configured
(https://github.com/ojkalam/shipdeskbd.git); pushes/tags are attempted with plain git and
may require the user's stored credentials. If a push fails it is recorded here and retried
at the next milestone boundary.
