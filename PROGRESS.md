# PROGRESS

## Current milestone: M1 — Multi-Tenant SaaS Foundation

- [ ] M1.1 Migrations/models/factories: `tenants`, `users` (tenant_id), `tenant_invitations`
- [ ] M1.2 Auth (Breeze), registration creates Tenant + owner User
- [ ] M1.3 Global `TenantScope` + `BelongsToTenant` trait; middleware sets current tenant from authenticated user
- [ ] M1.4 Roles/permissions (owner, admin, staff) with spatie/laravel-permission (teams = tenant)
- [ ] M1.5 Team invitations (email link → join tenant), member list UI, deactivate member
- [ ] M1.6 Tests: registration happy path, cross-tenant isolation test, permission denial test

### Done

- [x] M0.1 Laravel 13 + PostgreSQL + Asia/Dhaka tz + `.env.example` (commit 30de3c8)
- [x] M0.2 Pest, PHPStan level 6, Pint, composer scripts (commit 30de3c8)
- [x] M0.3 Redis (predis) + Horizon; database fallback in README (commit 30de3c8)
- [x] M0.4 git + GitHub Actions CI (commit 3b24ce2)
- [x] M0.5 Living docs (commit 77f9a92)
