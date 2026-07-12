# PROGRESS

## Current milestone: M4 — Customers

- [ ] M4.1 `customers` (BD phone validation, address fields, tags, notes)
- [ ] M4.2 Dedupe by phone on create; merge tool for duplicates
- [ ] M4.3 Customer profile page: order history, lifetime value, return rate
- [ ] M4.4 Tests: phone validation, dedupe behavior

### Done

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
