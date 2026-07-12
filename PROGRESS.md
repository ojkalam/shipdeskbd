# PROGRESS

## Current milestone: M5 — Orders Core

- [ ] M5.1 `orders`, `order_items`; status state machine; channel enum; payment_method + cod_amount
- [ ] M5.2 Manual order creation UI (customer by phone, line items, charges, stock reserved on approval)
- [ ] M5.3 Order list filters: status, channel, assignee, delivery partner, date range, customer tag
- [ ] M5.4 Team assignment + "my orders" + activity log on order mutations
- [ ] M5.5 Invoice + packing-slip PDF, order timeline UI
- [ ] M5.6 Status transitions adjust stock correctly (cancel/return restore)
- [ ] M5.7 Tests: state machine guards, stock side-effects, filters, policies
- [ ] M5.x Carried from M4.3: order history / lifetime value / return rate on customer profile

### Done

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
