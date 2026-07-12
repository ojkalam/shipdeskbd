<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\PurchaseOrder;
use App\Models\Tenant;
use App\Models\TenantInvitation;
use App\Models\User;
use App\Services\Billing\UsageMeterService;
use App\Services\Payments\BkashGateway;
use App\Services\Payments\PaymentManager;
use App\Services\Payments\SslcommerzGateway;
use Illuminate\Support\ServiceProvider;

class BillingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PaymentManager::class);

        $this->app->bind(SslcommerzGateway::class, function () {
            return new SslcommerzGateway(config('services.sslcommerz'));
        });

        $this->app->bind(BkashGateway::class, function () {
            return new BkashGateway(config('services.bkash'));
        });

        $this->app->singleton(UsageMeterService::class, function () {
            $meters = new UsageMeterService;

            // A "seat" is an active member or a pending invitation.
            $meters->register('users', function (Tenant $tenant): int {
                $members = User::withoutGlobalScopes()
                    ->where('tenant_id', $tenant->id)
                    ->where('is_active', true)
                    ->count();

                $pendingInvitations = TenantInvitation::withoutGlobalScopes()
                    ->where('tenant_id', $tenant->id)
                    ->whereNull('accepted_at')
                    ->where('expires_at', '>', now())
                    ->count();

                return $members + $pendingInvitations;
            });

            $meters->register('orders', function (Tenant $tenant): int {
                return Order::withoutGlobalScopes()
                    ->where('tenant_id', $tenant->id)
                    ->where('created_at', '>=', now()->startOfMonth())
                    ->count();
            });

            $meters->register('skus', function (Tenant $tenant): int {
                return ProductVariant::withoutGlobalScopes()
                    ->where('tenant_id', $tenant->id)
                    ->where('is_active', true)
                    ->count();
            });

            $meters->register('purchase_orders', function (Tenant $tenant): int {
                return PurchaseOrder::withoutGlobalScopes()
                    ->where('tenant_id', $tenant->id)
                    ->where('created_at', '>=', now()->startOfMonth())
                    ->count();
            });

            return $meters;
        });
    }
}
