# PROJECT TASKS — "ShipDesk BD" (working name)
### A Nuport-style E-Commerce Fulfillment & Order Management SaaS for Bangladesh
**Stack:** Laravel 11+ · PostgreSQL 16 · Redis · Horizon (queues) · Pest/PHPUnit · PHPStan · Pint · Blade + Livewire (or Inertia/Vue) · Git/GitHub

This document is the single source of truth for building the product. It is written to be executed
milestone-by-milestone by an engineer (or coding agent) following the Engineering Loop in Section 2.
Product scope is reverse-engineered from public research on Nuport (nuport.io): platform features,
pricing/metering model, public API shape, app-store changelogs, and BD courier/payment ecosystems.

---

## 1. PRODUCT CHARTER

**What we are building:** A multi-tenant SaaS for Bangladeshi e-commerce / f-commerce / D2C merchants that unifies:

1. Multi-channel order management (manual entry, website, Shopify, WooCommerce, social/phone orders) in one dashboard, with team assignment and rich filtering.
2. Multi-warehouse inventory management with stock movements, transfers, and real-time levels.
3. Courier aggregation — create consignments, print labels, and track status with Pathao, Steadfast, RedX (MVP), then eCourier, Paperfly, Carrybee.
4. Customer management — profiles, purchase history, tags, SMS notifications.
5. Fraud prevention — phone-number delivery-success check (delivery success meter), IP blocking, order approval workflow.
6. COD reconciliation & accounting — courier payout matching, expenses, per-channel profitability.
7. SaaS billing — tiered subscriptions metered on sales orders/month, users, purchase orders, and SKUs (mirrors Nuport's Lite ৳2,500 / Basic ৳5,000 / Pro ৳10,000 / Advanced ৳15,000 tiers), paid via SSLCommerz and bKash.
8. Public REST API with API-key auth mirroring Nuport's endpoint set (upsert order, upsert products/inventory/customers, get delivery partners, get pickup locations).

**Locale requirements:** BDT currency, Asia/Dhaka timezone, Bangladeshi phone format `01XXXXXXXXX` validation, English UI first with `bn` locale scaffolding.

**Non-goals (v1):** physical 3PL/warehouse operations software, route planning, Magento/BigCommerce connectors, mobile apps, AI insights (stub the reporting layer for later).

---

## 2. THE ENGINEERING LOOP (how you must work)

Operate in this loop for every milestone, without exception:

```
PLAN → BUILD → TEST → VERIFY → FIX → COMMIT → NEXT
```

1. **PLAN** — Before writing code for a milestone, write/update `PROGRESS.md` with a task checklist for that milestone.
2. **BUILD** — Implement the smallest complete vertical slice (migration → model → policy → service/action → controller → route → UI → test).
3. **TEST** — Run the full test suite (`php artisan test`) plus static analysis (`vendor/bin/phpstan analyse`) and code style (`vendor/bin/pint --test`). Never skip this step.
4. **VERIFY** — Check the milestone's exit criteria (Section 8). Exercise the feature via feature tests or `php artisan tinker`.
5. **FIX** — If anything fails, fix it now. No deferring, no skipped tests, no `TODO`, no placeholder implementations, no mocked business logic in production code.
6. **COMMIT** — Atomic git commit with a conventional message (`feat:`, `fix:`, `test:` ...). Check off completed items in `PROGRESS.md`.
7. **NEXT** — Move to the next unchecked item. When all milestones are checked, run the Final Completion Gate (Section 9). Only then are you done.

**Loop invariants (never violate):**

* Test suite green at every commit.
* Every model has a factory; every feature has feature tests for the happy path, an authorization failure, and a validation failure.
* Every schema change is a new migration; never edit committed migrations.
* Every user input goes through a Form Request; every resource access through a Policy.
* Bugs found in earlier work are fixed immediately in the same iteration.
* If a command/approach fails 3 times, pivot to a different approach and record it in `DECISIONS.md`.

**Additional invariants for this project:**

* Every external API (courier, payment, SMS, store) is called only through an adapter class implementing a project contract; all adapters are faked in tests with `Http::fake()` — never hit live endpoints from the suite.
* All third-party credentials live in `.env` / `config/services.php`; never hard-code keys. Commit a maintained `.env.example`.
* Every tenant-owned table carries `tenant_id` with a compound index, and all Eloquent queries are tenant-scoped via a global scope. A cross-tenant access test exists for every resource.
* Money is stored as `bigint` paisa (or `decimal(12,2)` — decide once in M0 and record in `DECISIONS.md`); never floats.
* All external calls run in queued jobs with retry/backoff; webhook ingestion is idempotent (unique event keys).

---

## 3. REPOSITORY & GIT CONVENTIONS

* `git init` in M0; GitHub remote `origin`; default branch `main`.
* One commit (or small series) per completed task; conventional commits: `feat:`, `fix:`, `test:`, `chore:`, `refactor:`, `docs:`, `ci:`.
* Commit message body references the milestone/task ID, e.g. `feat(orders): assignment + assignee filter [M5.4]`.
* Push to GitHub after each milestone's exit criteria pass: `git push origin main`.
* Tag each completed milestone: `git tag m5-orders-core && git push --tags`.
* CI (GitHub Actions): run Pint, PHPStan (level 6+), and full test suite against PostgreSQL service container on every push. CI red = milestone not done.
* Maintain three living documents at repo root: `PROGRESS.md` (checklists), `DECISIONS.md` (architecture/pivot log), `README.md` (setup + run instructions).

---

## 4. ARCHITECTURE OVERVIEW

```
app/
  Models/               (Tenant, User, Plan, Subscription, Product, Variant, Warehouse,
                         StockLevel, StockMovement, Customer, Order, OrderItem, Shipment,
                         CourierAccount, Payment, CodSettlement, Expense, ApiKey, ...)
  Http/Requests/        (one Form Request per write endpoint)
  Policies/             (one Policy per model)
  Actions/              (single-purpose business actions, e.g. CreateOrder, DispatchShipment)
  Services/
    Couriers/           (CourierManager + contracts + PathaoAdapter, SteadfastAdapter, RedxAdapter)
    Payments/           (PaymentManager + SslcommerzGateway, BkashGateway)
    Channels/           (ChannelManager + WooCommerceConnector, ShopifyConnector)
    Sms/                (SmsManager + gateway drivers)
    Fraud/              (FraudScoreService: phone success-rate + IP rules)
  Jobs/                 (SyncChannelOrders, CreateConsignment, PollShipmentStatus, SendOrderSms, ...)
routes/
  web.php  api.php  webhooks.php
```

**Key contracts (define in M6/M2/M7, keep stable):**

```php
interface CourierAdapter {
    public function createShipment(Shipment $shipment): CourierResponse;   // returns consignment/tracking id + fee
    public function getStatus(Shipment $shipment): ShipmentStatus;
    public function cancelShipment(Shipment $shipment): CourierResponse;
    public function coverageAreas(): Collection;                            // cities/zones/areas cache
    public function successRate(string $phone): ?DeliveryHistory;           // null if unsupported
}

interface PaymentGateway {
    public function initiate(SubscriptionInvoice $invoice): RedirectResponse; // hosted checkout URL
    public function verify(Request $callback): PaymentResult;                 // IPN / execute+query
    public function refund(Payment $payment, int $amountPaisa): RefundResult;
}
```

**Core data model (ERD in words):**
Tenant 1-N Users (role: owner/admin/staff via spatie/laravel-permission, team-scoped) · Tenant 1-1 active Subscription N-1 Plan · Plan has limits: `monthly_order_limit`, `user_limit`, `monthly_po_limit`, `sku_limit` · Tenant 1-N Warehouses 1-N StockLevels N-1 ProductVariants N-1 Products · StockMovement ledger rows (type: purchase/sale/transfer_in/transfer_out/adjustment, qty, reference) · Tenant 1-N Customers 1-N Orders 1-N OrderItems · Order N-1 assignee(User), N-1 channel (manual/woocommerce/shopify/api), status enum (pending → approved → packed → shipped → delivered / returned / cancelled), payment_method (cod/prepaid), `cod_amount` · Order 1-N Shipments N-1 CourierAccount (per-tenant credentials per courier), fields: consignment_id, tracking_id, courier_status, delivery_fee, cod_collected_at · CodSettlement groups Shipments for payout reconciliation · Payment records subscription charges (gateway, trx_id, status) · ApiKey per tenant for public API · IpBlock, PhoneRiskCache for fraud.

---

## 5. MILESTONES & TASK CHECKLISTS

Copy each milestone's checklist into `PROGRESS.md` at PLAN time. IDs are stable — reference them in commits.

### M0 — Bootstrap & Tooling
- [ ] M0.1 `laravel new` (latest LTS-line), configure PostgreSQL connection, `.env.example`, Asia/Dhaka tz, BDT money convention → record money decision in `DECISIONS.md`
- [ ] M0.2 Install & configure Pest (or PHPUnit), PHPStan (larastan, level ≥ 6), Pint; add composer scripts `test`, `stan`, `lint`
- [ ] M0.3 Redis + Horizon for queues; database queue fallback documented
- [ ] M0.4 `git init`, initial commit, create GitHub repo, push, add GitHub Actions CI (pgsql service, pint --test, phpstan, artisan test)
- [ ] M0.5 Create `PROGRESS.md`, `DECISIONS.md`, `README.md`

### M1 — Multi-Tenant SaaS Foundation
- [ ] M1.1 Migrations/models/factories: `tenants`, `users` (tenant_id), invitation flow tables
- [ ] M1.2 Auth (Breeze/Fortify), registration creates Tenant + owner User
- [ ] M1.3 Global `TenantScope` + `BelongsToTenant` trait; middleware sets current tenant from authenticated user
- [ ] M1.4 Roles/permissions (owner, admin, staff) with spatie/laravel-permission (teams = tenant)
- [ ] M1.5 Team invitations (email link → join tenant), member list UI, deactivate member
- [ ] M1.6 Tests: registration happy path, cross-tenant isolation test, permission denial test

### M2 — Plans, Subscriptions & BD Payment Gateways
- [ ] M2.1 `plans` (Lite/Basic/Pro/Advanced/Custom with the four limit columns + monthly price in BDT paisa), seeder mirroring Nuport tiers
- [ ] M2.2 `subscriptions`, `subscription_invoices`, `payments` migrations + models + factories; trial period support
- [ ] M2.3 `PaymentGateway` contract + **SSLCommerz** hosted-checkout gateway (initiate session → redirect → success/fail/cancel/IPN routes with CSRF exceptions → server-side validation of trx before activating) — sandbox creds from developer.sslcommerz.com
- [ ] M2.4 **bKash** tokenized-checkout gateway (grant token → create payment → execute → query fallback) — sandbox creds from developer.bka.sh
- [ ] M2.5 Usage metering service: count current-month sales orders, POs, active SKUs, users; enforcement middleware/gate that blocks creation beyond plan limit with upgrade prompt
- [ ] M2.6 Billing UI: current plan, usage bars, invoice history, upgrade/downgrade flow
- [ ] M2.7 Tests: gateway adapters fully faked (`Http::fake`), IPN idempotency test, limit-enforcement tests for all four meters

### M3 — Products, Warehouses & Inventory
- [ ] M3.1 `products`, `product_variants` (SKU unique per tenant), `categories`; image upload via Laravel filesystem
- [ ] M3.2 `warehouses`, `stock_levels` (variant × warehouse), `stock_movements` append-only ledger
- [ ] M3.3 Actions: AdjustStock, TransferStock (atomic, movement rows both sides), stock recalculation is always ledger-derived
- [ ] M3.4 Purchase orders: `purchase_orders` + items, receive flow increments stock (counts toward PO plan meter)
- [ ] M3.5 Product & inventory list UIs with search/filter; low-stock threshold badge
- [ ] M3.6 Tests: transfer atomicity, negative-stock guard, SKU-limit enforcement

### M4 — Customers
- [ ] M4.1 `customers` (name, phone [BD format validated], address fields: city/zone/area text + courier-area mapping columns), tags (json or pivot), notes
- [ ] M4.2 Dedupe by phone on create; merge tool for duplicates
- [ ] M4.3 Customer profile page: order history, lifetime value, return rate
- [ ] M4.4 Tests: phone validation, dedupe behavior

### M5 — Orders Core (the heart of the product)
- [ ] M5.1 `orders`, `order_items` migrations; status enum + state machine (guard invalid transitions); channel enum; payment_method + cod_amount
- [ ] M5.2 Manual order creation UI: pick/create customer by phone, add line items from products, delivery charge, discount, totals; stock reserved on approval
- [ ] M5.3 Order list: filters by status, channel, assignee, delivery partner, date range, customer tag (mirrors Nuport app changelog features); pagination + search
- [ ] M5.4 Team assignment: assignee on create/edit, "my orders" filter, activity log (spatie/laravel-activitylog) on every order mutation
- [ ] M5.5 Invoice + packing-slip PDF (dompdf/browsershot), order timeline UI
- [ ] M5.6 Order status transitions decrement/restore stock correctly (cancel restores, return restores to chosen warehouse)
- [ ] M5.7 Tests: state-machine guards, stock side-effects, filter query tests, policy tests (staff vs admin)

### M6 — Courier Aggregation Layer
- [ ] M6.1 `courier_accounts` (per-tenant encrypted credentials per courier), `shipments` table; `CourierAdapter` contract + `CourierManager` (driver resolution)
- [ ] M6.2 **Steadfast adapter** (simplest REST: portal.packzy.com/api/v1 — create_order, status_by_cid, get_balance; api-key + secret headers) with coverage-free address model
- [ ] M6.3 **Pathao adapter** (OAuth password-grant token via merchant Developer API; store list, city→zone→area lookups cached in `courier_areas` table; create order with delivery_type 48/12, item_type, amount_to_collect; order details by consignment id)
- [ ] M6.4 **RedX adapter** (Bearer API-ACCESS-TOKEN; v1.0.0-beta/parcel create, parcel/info/{tracking_id}, areas endpoint, pickup stores; sandbox first)
- [ ] M6.5 Dispatch flow UI: from an approved order → choose courier account → map customer address to courier area (searchable dropdown fed by cached areas) → create shipment (queued job, retries, failure surfaced on order) → store consignment/tracking id + fee → print label (PDF with barcode of tracking id)
- [ ] M6.6 Status sync: scheduled `PollShipmentStatus` job per courier + webhook endpoints where supported; normalize courier statuses into internal enum; auto-move order to delivered/returned
- [ ] M6.7 Bulk dispatch (select N approved orders → one courier) with per-row result report
- [ ] M6.8 Tests: every adapter method faked against recorded response shapes; area-mapping unit tests; idempotent status ingestion; job retry behavior

### M7 — Store Connectors (WooCommerce, then Shopify)
- [ ] M7.1 `channel_connections` table (type, credentials encrypted, webhook secrets, sync state)
- [ ] M7.2 **WooCommerce**: connect via store URL + REST consumer key/secret; register webhooks (order.created/updated); ingest orders → create/patch local Order + Customer idempotently (external_id unique); optional product import; push stock level updates back
- [ ] M7.3 **Shopify**: private/custom-app token auth; webhooks orders/create, orders/updated; same idempotent ingestion; inventory level push via Admin API (rate-limit aware)
- [ ] M7.4 Sync dashboard: connection health, last sync, error log, manual re-sync button
- [ ] M7.5 Tests: webhook signature verification, idempotent replay (same payload twice = one order), mapping edge cases (guest checkout, partial data)

### M8 — Fraud Prevention & Order Approval
- [ ] M8.1 `ip_blocks` (tenant-scoped + global), middleware on public API/store-ingest paths; per-order captured IP stored
- [ ] M8.2 Delivery Success Meter: `FraudScoreService` — query courier success history per phone (Pathao rating + Steadfast/RedX counts via adapters where available, or pluggable third-party checker API as a driver), cache results in `phone_risk_cache` (TTL), compute success %, render badge (green/yellow/red) on order approval screen
- [ ] M8.3 Approval workflow: new-channel orders land as `pending`; approve/reject screen showing risk badge, duplicate-order warning (same phone + similar total within 24h)
- [ ] M8.4 Tests: scoring math, cache TTL, blocked-IP rejection, approval gate on state machine

### M9 — COD Reconciliation & Accounting
- [ ] M9.1 `cod_settlements` + pivot to shipments; record courier payout (date, amount, reference) and match against expected `cod_amount − delivery_fee` per delivered shipment; variance report
- [ ] M9.2 `expenses` (category, channel, amount, date) CRUD
- [ ] M9.3 Profitability report per channel: revenue (delivered orders) − COGS (variant cost price) − delivery fees − expenses; monthly view
- [ ] M9.4 Tests: settlement matching math, variance detection, report numbers from seeded fixture data

### M10 — Notifications (SMS + Email)
- [ ] M10.1 `SmsGateway` contract + one BD bulk-SMS driver (config-driven HTTP driver so any provider endpoint/key works) + log driver for dev
- [ ] M10.2 Notification events: order confirmed, shipped (with tracking link), delivered; per-tenant toggle + template editor with placeholders
- [ ] M10.3 Queued sending with per-tenant SMS credit counter
- [ ] M10.4 Tests: template rendering, toggle respected, queue dispatch assertions

### M11 — Dashboard & Reporting
- [ ] M11.1 KPI dashboard: today/7d/30d orders, revenue, delivery success rate, pending approvals, low stock count, courier performance table (success % per courier)
- [ ] M11.2 Charts (orders/revenue over time, channel split) via a JS chart lib fed by cached query endpoints
- [ ] M11.3 CSV export for orders/inventory/customers
- [ ] M11.4 Tests: metric queries against seeded fixtures, export contents

### M12 — Public REST API (mirror of Nuport's public API surface)
- [ ] M12.1 `api_keys` per tenant (hashed), `auth:api-key` guard/middleware, rate limiting per key
- [ ] M12.2 Endpoints: `POST /api/v1/orders` (upsert by external ref), `GET /api/v1/orders/{ref}`, `POST /api/v1/products/bulk`, `POST /api/v1/inventory/bulk`, `GET /api/v1/inventory`, `GET /api/v1/products`, `POST /api/v1/customers/bulk`, `GET /api/v1/pickup-locations`, `GET /api/v1/delivery-partners`
- [ ] M12.3 Versioned JSON resources, consistent error envelope, OpenAPI spec generated (scribe or similar) and committed to `docs/`
- [ ] M12.4 Tests: auth failures, upsert idempotency, plan-limit enforcement over API, rate-limit test

### M13 — Hardening & Release
- [ ] M13.1 Full demo seeder (tenant with products, orders in all states, shipments, settlements) for instant demo environments
- [ ] M13.2 N+1 audit (enable `Model::shouldBeStrict()` in non-prod), add missing indexes (EXPLAIN the order-list filters), queue failure alerts
- [ ] M13.3 Security pass: policy coverage report, mass-assignment audit, webhook signature enforcement everywhere, encrypted casts on all credential columns
- [ ] M13.4 `README.md` finalized (setup, env vars table, sandbox credential how-to for SSLCommerz/bKash/couriers), deployment notes (Forge/Ploi/Docker)
- [ ] M13.5 Run Section 9 Final Completion Gate; tag `v1.0.0`; push

---

## 6. INTEGRATION REFERENCE (researched sources — verify before coding each adapter)

### Couriers
| Service | Docs / entry point | Notes | Community packages (reference, don't blindly depend) |
|---|---|---|---|
| Pathao | Merchant panel → Developer API: https://merchant.pathao.com/courier/developer-api | OAuth client_id/secret + user credentials; city→zone→area hierarchy; delivery_type 48 (normal)/12 (on-demand); item_type 1 doc/2 parcel; returns consignment_id + delivery fee | github.com/enuenan/pathao-courier · github.com/codeboxrcodehub/pathao-courier |
| Steadfast | Base: https://portal.packzy.com/api/v1 (create_order, status_by_cid/{id}, get_balance) | Api-Key + Secret-Key headers; simplest to integrate — do it first; credentials from Steadfast merchant dashboard | wordpress.org/plugins/steadfast-api (endpoint reference) |
| RedX | https://redx.com.bd/developer-api/ | JWT `API-ACCESS-TOKEN: Bearer …`; sandbox + production environments; `POST /v1.0.0-beta/parcel`, `GET /v1.0.0-beta/parcel/info/{tracking_id}`; area ids; pickup stores; status webhook/updates documented | github.com/codeboxrcodehub/redx-courier |
| eCourier (phase 2) | Credentials: API-KEY, API-SECRET, USER-ID; city/thana lookups | | github.com/arif98741/multicourier (multi-courier Laravel lib incl. eCourier/Pathao/Steadfast/RedX) |
| Paperfly / Carrybee (phase 2) | Merchant API via their sales/merchant onboarding | Request docs during merchant signup | — |
| Fraud/success check | e.g. https://fraudbd.com/api-documentation (aggregated Pathao rating + Steadfast/Paperfly/RedX delivery counts by phone, sandbox key available) | Implement as a swappable driver behind FraudScoreService | — |

### Payments (for SaaS subscription billing; optionally exposed to merchants later)
| Gateway | Docs | Notes | Packages |
|---|---|---|---|
| SSLCommerz | Sandbox registration: https://developer.sslcommerz.com/registration/ | Hosted checkout: init session → GatewayPageURL redirect → success/fail/cancel + IPN posts (exclude from CSRF) → always server-side validate trx/amount before fulfilling | Official: github.com/sslcommerz/SSLCommerz-Laravel · modern alternative: github.com/iRaziul/sslcommerz-laravel (init, validate, refund, hash verify) |
| bKash | Developer portal: https://developer.bka.sh (Tokenized Checkout) | Flow: grant token → create payment → user authorizes → execute payment → query payment as fallback; sandbox app credentials required | Search packagist for maintained `bkash tokenized checkout laravel` wrappers; keep our own thin gateway class regardless |

### Store connectors
* WooCommerce REST API (consumer key/secret, webhooks) — https://woocommerce.github.io/woocommerce-rest-api-docs/
* Shopify Admin API + webhooks (custom app token) — https://shopify.dev/docs/api/admin

### Nuport references that shaped this spec
* Platform features & pricing tiers: https://www.nuport.io/
* Integrations list: https://www.nuport.io/integrations
* Public API shape (upsert pattern, endpoint set): https://nuport.readme.io/reference/introduction (llms.txt index available)
* Order assignment/filter features: Nuport Ecommerce Suite app-store changelogs

---

## 7. ENVIRONMENT VARIABLES (maintain in `.env.example` from M0)

```
DB_CONNECTION=pgsql ...
QUEUE_CONNECTION=redis
SSLCOMMERZ_STORE_ID= / SSLCOMMERZ_STORE_PASSWORD= / SSLCOMMERZ_SANDBOX=true
BKASH_APP_KEY= / BKASH_APP_SECRET= / BKASH_USERNAME= / BKASH_PASSWORD= / BKASH_SANDBOX=true
# Courier creds are PER-TENANT (stored encrypted in courier_accounts), but keep
# platform-level sandbox creds for tests/demo:
PATHAO_CLIENT_ID= / PATHAO_CLIENT_SECRET= / PATHAO_USERNAME= / PATHAO_PASSWORD= / PATHAO_SANDBOX=true
STEADFAST_API_KEY= / STEADFAST_SECRET_KEY=
REDX_ACCESS_TOKEN= / REDX_SANDBOX=true
FRAUD_CHECK_DRIVER=null|fraudbd / FRAUD_CHECK_API_KEY=
SMS_DRIVER=log / SMS_ENDPOINT= / SMS_API_KEY= / SMS_SENDER_ID=
```

---

## 8. MILESTONE EXIT CRITERIA (VERIFY step checks these)

A milestone is complete only when ALL of the following are true:

**Global (every milestone):**
1. `php artisan test` green; `vendor/bin/phpstan analyse` clean; `vendor/bin/pint --test` clean; CI green on GitHub.
2. Every new model has a factory and is covered by the tenant-isolation test.
3. Every new write endpoint has a Form Request and Policy, with tests for happy path + authz failure + validation failure.
4. `PROGRESS.md` boxes checked; commits pushed; milestone tag created.

**Milestone-specific:**
* **M0:** fresh clone → `composer install && cp .env.example .env && php artisan key:generate && php artisan migrate && php artisan test` all succeed; CI passes on GitHub.
* **M1:** two seeded tenants; tenant A user cannot read/write any tenant B resource (test proves it); invitation email flow works via log mailer.
* **M2:** in sandbox mode, a tenant can complete an SSLCommerz payment (faked in tests, manual sandbox verified once) and a bKash payment; subscription activates only after server-side validation; creating the (limit+1)th order/user/PO/SKU is blocked with an upgrade message; IPN replay does not double-activate.
* **M3:** transferring stock between warehouses leaves ledger sum consistent (property test); stock can never go below zero via any exposed path.
* **M4:** creating a customer with an existing phone attaches instead of duplicating; invalid BD phone rejected.
* **M5:** an order walked through pending→approved→packed→shipped→delivered updates stock exactly once; cancel restores stock; every documented filter returns correct rows against fixtures; PDF invoice renders.
* **M6:** with faked HTTP, dispatching an order to each of Steadfast/Pathao/RedX stores consignment + fee and renders a label; a simulated status callback/poll marks the order delivered; bulk dispatch reports per-row success/failure; one real sandbox consignment manually verified per courier where sandbox exists (record evidence in `DECISIONS.md`).
* **M7:** replaying the same WooCommerce/Shopify webhook twice yields exactly one order; invalid signature rejected with 401; stock push job dispatches on stock change.
* **M8:** a phone with poor faked history shows red badge and requires explicit override to approve; blocked IP's API order attempt returns 403 and is logged.
* **M9:** seeded fixture of 10 delivered COD shipments + one payout reconciles with a computed variance of exactly the planted discrepancy; channel P&L matches hand-computed fixture numbers.
* **M10:** approving an order queues an SMS with correctly rendered template; disabling the toggle sends nothing.
* **M11:** dashboard numbers match SQL hand-checks against the demo seeder; CSV export row count equals filtered query count.
* **M12:** all public endpoints return 401 without a key; order upsert with the same external ref twice creates one order and updates it; OpenAPI file committed and valid; per-key rate limit enforced (test).
* **M13:** demo seeder gives a fully navigable app in <2 min; strict-mode run surfaces zero N+1 on the five main list screens.

---

## 9. FINAL COMPLETION GATE (run once, after all milestones)

1. Fresh environment build from README instructions only (no tribal knowledge) — must reach a working app with demo data.
2. Full suite: tests + PHPStan + Pint + CI green; coverage report generated; every Policy and every adapter method exercised by at least one test.
3. End-to-end scripted walkthrough (as feature tests): register tenant → subscribe via faked SSLCommerz → create product + stock → connect faked WooCommerce → ingest webhook order → fraud badge → approve → dispatch to faked Pathao → status → delivered → SMS queued → COD settlement → P&L shows the order → same order visible via public API with an API key.
4. Grep gates: zero `TODO|FIXME|dd(|dump(|->withoutMiddleware` in `app/`; zero skipped/incomplete tests; `.env.example` complete.
5. Security checklist re-run (Section M13.3) documented in `DECISIONS.md`.
6. `git tag v1.0.0 && git push --tags`; GitHub release notes summarizing milestones.

---

## 10. FILE TEMPLATES

**PROGRESS.md skeleton:**
```markdown
# PROGRESS
## Current milestone: M_
- [ ] task id — description
### Done
- [x] M0.1 ... (commit abc1234)
```

**DECISIONS.md entry format:**
```markdown
## 2026-07-12 — Money storage
Context: … Options: integer paisa vs decimal. Decision: integer paisa. Consequences: …
## 2026-07-13 — PIVOT: Pathao token refresh
Attempted X three times (failures: …). Pivoted to Y because …
```
