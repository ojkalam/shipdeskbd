# PROGRESS

## Current milestone: M8 — Fraud Prevention & Order Approval

- [ ] M8.1 `ip_blocks` middleware on public ingest paths; per-order captured IP
- [ ] M8.2 Delivery Success Meter: FraudScoreService + phone_risk_cache + badge
- [ ] M8.3 Approval workflow: risk badge + duplicate-order warning on approval screen
- [ ] M8.4 Tests: scoring math, cache TTL, blocked-IP rejection, approval gate

### Done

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
