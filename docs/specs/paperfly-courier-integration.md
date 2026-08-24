# SPEC: Paperfly Courier Integration

## Problem Statement

E-commerce and D2C merchants in Bangladesh rely on multiple courier partners to maximize nationwide delivery coverage and optimize delivery rates across Dhaka, sub-districts, and remote Thanas. Currently, ShipDesk BD supports Steadfast, Pathao, and RedX. 

Merchants who maintain commercial accounts and negotiated volume rates with **Paperfly** (one of the largest doorstep delivery networks across all 64 districts in Bangladesh) cannot currently connect their Paperfly accounts, dispatch consignments, sync area hierarchies, print shipping labels, or automatically track Paperfly shipment statuses within ShipDesk BD.

## Solution

Add **Paperfly** as a native first-class courier partner in ShipDesk BD's courier aggregation layer. 

Merchants will be able to:
1. Connect their Paperfly merchant credentials (encrypted per tenant in `courier_accounts`).
2. Sync and cache Paperfly's nationwide District $\rightarrow$ Thana delivery points into `courier_areas`.
3. Dispatch single or bulk orders to Paperfly with automated consignment ID and tracking barcode generation.
4. Print thermal and standard PDF shipping labels with Code128 barcodes.
5. Ingest real-time delivery status updates via webhook callbacks and scheduled hourly polling (`PollShipmentStatus`).
6. Reconcile Paperfly COD payouts in the COD Settlements module with automatic delivery fee and cash collection matching.

---

## User Stories

1. As a store owner, I want to add my Paperfly merchant credentials (`username`, `password`, `paperfly_key`, `merchant_code`) in the Couriers dashboard, so that my store can connect to Paperfly's API.
2. As a store owner, I want my Paperfly credentials to be encrypted at rest in the database, so that sensitive API keys cannot be exposed.
3. As an admin, I want to sync and refresh Paperfly coverage areas (District $\rightarrow$ Thana points) with one click, so that dispatch area lookups always reflect Paperfly's latest service zones.
4. As a staff member dispatching an approved order, I want to select Paperfly as the courier and choose the customer's District and Thana from cascading dropdowns, so that Paperfly's routing engine accepts the consignment without errors.
5. As a staff member, I want the system to provide a sensible default parcel weight (e.g. 1.0 kg) while allowing me to override the weight for heavier parcels, so that Paperfly computes the correct shipping charge.
6. As a warehouse dispatcher, I want consignment creation to execute asynchronously in a queued background job with automated retry and backoff, so that temporary Paperfly API timeouts do not disrupt fulfillment operations.
7. As a warehouse dispatcher, I want to print a shipping label containing the Paperfly tracking barcode and customer details immediately after dispatch, so that parcels can be packed and handed over to Paperfly pickup agents.
8. As an operations lead, I want to select multiple approved orders and bulk-dispatch them to Paperfly in one action, so that high-volume daily shipments can be processed rapidly.
9. As a merchant, I want Paperfly's shipment statuses (`Order Placed`, `Picked`, `In Transit`, `Delivered`, `Partial Delivered`, `Returned`, `Cancelled`) to automatically normalize into ShipDesk BD's internal shipment lifecycle, so that our dashboard is always accurate.
10. As a store owner, I want an order to be automatically marked as `Delivered` when Paperfly confirms doorstep delivery, so that customer notifications and revenue metrics update seamlessly.
11. As a store owner, I want returned Paperfly parcels to automatically transition the order to `Returned` and restore inventory back to the warehouse ledger, so that stock counts remain accurate without manual intervention.
12. As an accountant, I want delivered Paperfly shipments with COD values and courier fees to appear in the COD Settlement reconciliation screen, so that courier payout disbursements can be verified and discrepancies flagged.
13. As a developer, I want all Paperfly API interactions to be governed by a strict adapter interface and faked via HTTP test suites, so that CI/CD runs deterministically without hitting live endpoints.

---

## Implementation Decisions

### 1. Module Extension & Adapter Pattern
- Extend the courier aggregator module by creating a new `PaperflyAdapter` class implementing the standard `CourierAdapter` contract (`name`, `createShipment`, `getStatus`, `cancelShipment`, `coverageAreas`, `successRate`, `requiresAreaMapping`, `normalizeStatus`).
- Register `paperfly` in `CourierManager::available()` and define its credential fields (`username`, `password`, `paperfly_key`, `merchant_code`, and optional `sandbox` flag).

### 2. Area & Coverage Model
- Set `requiresAreaMapping() === true` on `PaperflyAdapter` because Paperfly's order booking endpoint strictly validates District and Thana names against their internal delivery points.
- Map Paperfly's point list into the standard schema (`type`, `external_id`, `name`, `parent_external_id`, `raw`) stored in the `courier_areas` table with `courier = 'paperfly'`.

### 3. Parcel Weight & Sizing Strategy
- Parcel weight is required in kilograms (KG).
- Support a configurable default parcel weight in `courier_accounts.settings['default_weight_kg']` (defaulting to `1.0`), while exposing an optional weight input in the Dispatch modal.

### 4. Status Normalization Mapping
Normalize Paperfly courier statuses into internal `ShipmentStatus` enums:
- `Order Placed` / `Pending` $\rightarrow$ `ShipmentStatus::Booked`
- `Picked` / `In Transit` / `Out for Delivery` $\rightarrow$ `ShipmentStatus::InTransit`
- `Delivered` $\rightarrow$ `ShipmentStatus::Delivered`
- `Returned` / `Return to Merchant` $\rightarrow$ `ShipmentStatus::Returned`
- `Cancelled` / `Rejected` $\rightarrow$ `ShipmentStatus::Cancelled`
- `Partial Delivered` $\rightarrow$ `ShipmentStatus::PartialDelivered`

### 5. Status Synchronization Pipeline
- Support dual synchronization:
  1. Inbound webhook endpoint (`POST /webhooks/couriers/{courierAccount}`) verified by the tenant account's webhook secret.
  2. Scheduled hourly polling job (`PollShipmentStatus`) to ensure status consistency across all open shipments.

### 6. Fraud & Delivery Reputation Hook
- `successRate(string $phone)` will return `null` since Paperfly does not expose a public phone rating endpoint. Fraud risk calculations for Paperfly shipments will seamlessly use phone risk caching, Pathao ratings, or configured third-party fraud drivers.

---

## Testing Decisions

### Test Boundaries & Seams
- Test at the highest possible seams:
  1. **Adapter Unit/Feature Seam**: Test `PaperflyAdapter` methods (`createShipment`, `getStatus`, `coverageAreas`, `normalizeStatus`) with recorded `Http::fake()` JSON payloads for both success and error responses.
  2. **Pipeline Feature Seam**: Test the entire dispatch pipeline (`POST /orders/{order}/dispatch` $\rightarrow$ queued `CreateConsignment` $\rightarrow$ shipment persistence $\rightarrow$ PDF label generation).
  3. **Status Ingestion Seam**: Test both webhook callbacks and `PollShipmentStatus` scheduled execution against faked responses, asserting order status transitions and inventory restoration on return.
  4. **Multi-Tenant Isolation**: Assert that Tenant A cannot access or dispatch through Tenant B's Paperfly courier account.

### Prior Art
- Existing courier adapter tests in `tests/Feature/Couriers/SteadfastCourierTest.php`, `tests/Feature/Couriers/PathaoCourierTest.php`, and `tests/Feature/Couriers/RedxCourierTest.php`.

---

## Out of Scope

- Paperfly Reverse / Return-pickup booking via customer portal (v1 handles return status updates and merchant stock returns).
- Custom Paperfly merchant invoice PDF generation (merchants use Paperfly's native merchant dashboard for formal tax invoices).
- Paperfly Air / International cross-border cargo booking.

---

## Further Notes

- Paperfly Sandbox environment URLs and test credentials should be configured in `.env.example` under `PAPERFLY_USERNAME=`, `PAPERFLY_PASSWORD=`, `PAPERFLY_KEY=`, and `PAPERFLY_SANDBOX=true`.
- The adapter will be ready for immediate live production activation as soon as a tenant inputs their production Paperfly credentials into their store settings.
