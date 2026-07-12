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

## 2026-07-12 — GitHub pushes

`gh` CLI is not installed. Remote `origin` is configured
(https://github.com/ojkalam/shipdeskbd.git); pushes/tags are attempted with plain git and
may require the user's stored credentials. If a push fails it is recorded here and retried
at the next milestone boundary.
