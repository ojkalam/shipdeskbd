# PROGRESS

## v1.0.0 — ALL MILESTONES COMPLETE

### Done

- [x] M13.1 DemoTenantSeeder: catalog, stock, customers, orders in all 7 states, shipments, reconciled settlement w/ planted variance, expenses, printed API key
- [x] M13.2 Model::shouldBeStrict outside production (fixed one mass-assignment bug), hardening indexes (orders/customers phone, shipments courier), Queue::failing critical log alert
- [x] M13.3 Security pass documented in DECISIONS.md (policies, mass assignment, webhook signatures, encrypted creds)
- [x] M13.4 README finalized: setup, env table, sandbox how-to, webhooks, deployment notes
- [x] M13.5 Final gate: E2E walkthrough feature test (register → subscribe → catalog → Woo ingest → fraud override → Pathao dispatch → delivered → SMS → settlement → P&L → public API); grep gates clean; v1.0.0 tagged

- [x] M12.1 api_keys (sha256-hashed, prefix display, revoke), auth.apikey middleware sets tenant context, per-key rate limiting (config API_RATE_LIMIT)
- [x] M12.2 POST/GET orders (upsert by external_ref), products bulk+list, inventory bulk (absolute → ledger delta)+list, customers bulk, pickup-locations, delivery-partners
- [x] M12.3 Versioned /api/v1 JSON resources, JSON error envelope (401/402/422/429), docs/openapi.yaml committed
- [x] M12.4 Tests: 401 matrix, upsert idempotency, plan limits → 402, rate limit → 429, tenant scoping, spec validity/coverage, key UI

- [x] M11.1 KPI dashboard: orders/revenue today-7d-30d, delivery success %, pending approvals, low stock, courier performance table (5-min cache)
- [x] M11.2 Chart.js orders/revenue timeline + channel doughnut fed by cached JSON endpoints
- [x] M11.3 Streamed CSV exports (orders w/ filters, inventory, customers)
- [x] M11.4 Fixture-checked metric tests, chart JSON tests, export row/parity tests, isolation

- [x] M10.1 SmsGateway contract; log driver + provider-agnostic HTTP driver (config-driven)
- [x] M10.2 order_confirmed/shipped/delivered events; per-tenant toggles + template editor w/ placeholders
- [x] M10.3 Queued SendOrderSms (afterCommit) with atomic per-tenant credit decrement, zero-credit skip, guest-phone skip
- [x] M10.4 Tests: rendering, toggles, queue assertions, http driver shape + failure, credits

- [x] M9.1 cod_settlements + shipment pivot (settle-once unique), ReconcileCodSettlement with expected = Σ(cod − fee), variance = payout − expected
- [x] M9.2 expenses CRUD (category, channel, month filter)
- [x] M9.3 Per-channel P&L (delivered_at-based revenue − COGS from cost price − courier fees − expenses; general expenses separate)
- [x] M9.4 Tests: 10-shipment fixture reconciles to the planted −৳50 variance; settle-once; eligibility; hand-computed P&L

- [x] M8.1 ip_blocks (global + tenant) + ip.block middleware on webhook ingest; buyer IP captured from Woo/Shopify payloads
- [x] M8.2 FraudScoreService: pluggable checker driver (null/http), phone_risk_cache w/ TTL, stale-cache fallback, green/yellow/red bands
- [x] M8.3 Approval screen: success meter badge, duplicate-order warning (same phone ±10% total in 24h), red requires explicit override
- [x] M8.4 Tests: band math, cache TTL/refetch, checker outage fallback, blocked-IP 403+log, approval gate, IP capture

- [x] M7.1 channel_connections (encrypted creds, webhook secrets, sync state)
- [x] M7.2 WooCommerce connector: HMAC webhook verify, webhook registration, order map, stock push by SKU
- [x] M7.3 Shopify connector: HMAC verify, webhook registration, order map, GraphQL SKU→inventory push w/ 429 retry
- [x] M7.4 Channels dashboard: health, last sync, last error, re-sync, push-stock toggle, disconnect
- [x] M7.5 Tests: signatures, idempotent replay (one order), guest checkout placeholder phone, patch-not-duplicate, cross-channel refs, stock push dispatch

- [x] M6.1 courier_accounts (encrypted:array creds) + shipments + CourierAdapter/CourierManager
- [x] M6.2 Steadfast adapter (create_order, status_by_cid, status map)
- [x] M6.3 Pathao adapter (token grant cached, area hierarchy cache, orders, info)
- [x] M6.4 RedX adapter (parcel, parcel/info, areas)
- [x] M6.5 Dispatch UI (cascading area selects), queued CreateConsignment (retry/backoff), label PDF w/ Code128
- [x] M6.6 Hourly poll scheduler + ApplyShipmentStatus normalization → auto delivered/returned (+stock restore); secret-verified webhooks
- [x] M6.7 Bulk dispatch using cached customer area maps w/ per-row report
- [x] M6.8 38 courier tests: adapters faked, idempotent ingestion, retry, isolation

- [x] M5.1 orders/order_items, OrderStatus state machine, channel + payment enums
- [x] M5.2 Manual order creation (customer by phone, items, charges; stock reserved on approval)
- [x] M5.3 Filters: status/channel/assignee/date-range/customer-tag/search (delivery partner filter lands with M6)
- [x] M5.4 Assignment + "my orders" + spatie/laravel-activitylog timeline
- [x] M5.5 dompdf invoice + packing slip; timeline UI
- [x] M5.6 Approve reserves stock, cancel/return restore (chosen warehouse)
- [x] M5.7 State machine, stock side-effect, filter, policy (staff vs admin), PDF tests
- [x] M4.3 carryover: customer profile order history + LTV + return rate

- [x] M4.1 customers with BD phone rule (normalization), address, tags, notes
- [x] M4.2 FindOrCreateCustomer dedupe-by-phone + MergeCustomers tool
- [x] M4.3 Customer profile page (order stats wired in M5 when orders exist)
- [x] M4.4 Phone validation + dedupe + merge + isolation tests

- [x] M3.1 categories/products/product_variants + image upload
- [x] M3.2 warehouses/stock_levels/stock_movements append-only ledger
- [x] M3.3 AdjustStock/TransferStock/RecalculateStock atomic actions
- [x] M3.4 Purchase orders + receive flow + PO meter
- [x] M3.5 Product/inventory/warehouse/PO UIs with low-stock badge
- [x] M3.6 Tests: atomicity, negative-stock guard, SKU & PO limit enforcement

- [x] M0.1–M0.5 Bootstrap & tooling (commits 30de3c8, 3b24ce2, 77f9a92)
- [x] M1.1–M1.6 Multi-tenant foundation (commit a0faa68)
- [x] M2.1 Plans + Nuport-tier seeder
- [x] M2.2 subscriptions / subscription_invoices / payments + trial support
- [x] M2.3 SSLCommerz hosted checkout w/ server-side validation
- [x] M2.4 bKash tokenized checkout w/ execute→query fallback
- [x] M2.5 UsageMeterService + plan-limit enforcement (users meter live; orders/POs/SKUs meters register in M3/M5)
- [x] M2.6 Billing UI (plan cards, usage bars, invoices)
- [x] M2.7 Tests: gateways faked, IPN idempotency, amount-mismatch rejection, user-limit enforcement
