# PROGRESS

## Current milestone: M3 — Products, Warehouses & Inventory

- [ ] M3.1 `products`, `product_variants` (SKU unique per tenant), `categories`; image upload
- [ ] M3.2 `warehouses`, `stock_levels`, `stock_movements` append-only ledger
- [ ] M3.3 Actions: AdjustStock, TransferStock (atomic); stock always ledger-derived
- [ ] M3.4 Purchase orders + receive flow (counts toward PO meter)
- [ ] M3.5 Product & inventory list UIs; low-stock badge
- [ ] M3.6 Tests: transfer atomicity, negative-stock guard, SKU-limit enforcement

### Done

- [x] M0.1–M0.5 Bootstrap & tooling (commits 30de3c8, 3b24ce2, 77f9a92)
- [x] M1.1–M1.6 Multi-tenant foundation (commit a0faa68)
- [x] M2.1 Plans + Nuport-tier seeder
- [x] M2.2 subscriptions / subscription_invoices / payments + trial support
- [x] M2.3 SSLCommerz hosted checkout w/ server-side validation
- [x] M2.4 bKash tokenized checkout w/ execute→query fallback
- [x] M2.5 UsageMeterService + plan-limit enforcement (users meter live; orders/POs/SKUs meters register in M3/M5)
- [x] M2.6 Billing UI (plan cards, usage bars, invoices)
- [x] M2.7 Tests: gateways faked, IPN idempotency, amount-mismatch rejection, user-limit enforcement
