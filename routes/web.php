<?php

use App\Http\Controllers\Accounting\CodSettlementController;
use App\Http\Controllers\Accounting\ExpenseController;
use App\Http\Controllers\Accounting\ProfitabilityController;
use App\Http\Controllers\Api\ApiKeyController;
use App\Http\Controllers\Billing\BillingController;
use App\Http\Controllers\Billing\BkashCallbackController;
use App\Http\Controllers\Billing\CheckoutController;
use App\Http\Controllers\Billing\SslcommerzCallbackController;
use App\Http\Controllers\Channels\ChannelConnectionController;
use App\Http\Controllers\Couriers\CourierAccountController;
use App\Http\Controllers\Customers\CustomerController;
use App\Http\Controllers\Customers\MergeCustomerController;
use App\Http\Controllers\Fraud\IpBlockController;
use App\Http\Controllers\Inventory\InventoryController;
use App\Http\Controllers\Inventory\PurchaseOrderController;
use App\Http\Controllers\Inventory\WarehouseController;
use App\Http\Controllers\Members\AcceptInvitationController;
use App\Http\Controllers\Members\InvitationController;
use App\Http\Controllers\Members\MemberController;
use App\Http\Controllers\Notifications\NotificationSettingsController;
use App\Http\Controllers\Orders\OrderController;
use App\Http\Controllers\Orders\OrderDocumentController;
use App\Http\Controllers\Products\CategoryController;
use App\Http\Controllers\Products\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Reporting\DashboardController;
use App\Http\Controllers\Reporting\ExportController;
use App\Http\Controllers\Shipments\BulkDispatchController;
use App\Http\Controllers\Shipments\DispatchController;
use App\Http\Controllers\Shipments\ShipmentController;
use App\Http\Controllers\Webhooks\ChannelWebhookController;
use App\Http\Controllers\Webhooks\CourierWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/charts/orders', [DashboardController::class, 'ordersChart'])->name('dashboard.charts.orders');
    Route::get('/dashboard/charts/channels', [DashboardController::class, 'channelsChart'])->name('dashboard.charts.channels');
    Route::get('/exports/orders.csv', [ExportController::class, 'orders'])->name('exports.orders');
    Route::get('/exports/inventory.csv', [ExportController::class, 'inventory'])->name('exports.inventory');
    Route::get('/exports/customers.csv', [ExportController::class, 'customers'])->name('exports.customers');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::patch('/members/{member}/deactivate', [MemberController::class, 'deactivate'])->name('members.deactivate');
    Route::patch('/members/{member}/activate', [MemberController::class, 'activate'])->name('members.activate');
    Route::post('/members/invitations', [InvitationController::class, 'store'])->name('members.invitations.store');
    Route::delete('/members/invitations/{invitation}', [InvitationController::class, 'destroy'])->name('members.invitations.destroy');

    Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
    Route::post('/billing/checkout', [CheckoutController::class, 'store'])->name('billing.checkout');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::patch('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');

    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory/adjust', [InventoryController::class, 'adjust'])->name('inventory.adjust');
    Route::post('/inventory/transfer', [InventoryController::class, 'transfer'])->name('inventory.transfer');

    Route::get('/warehouses', [WarehouseController::class, 'index'])->name('warehouses.index');
    Route::post('/warehouses', [WarehouseController::class, 'store'])->name('warehouses.store');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/transition', [OrderController::class, 'transition'])->name('orders.transition');
    Route::patch('/orders/{order}/assign', [OrderController::class, 'assign'])->name('orders.assign');
    Route::get('/orders/{order}/invoice', [OrderDocumentController::class, 'invoice'])->name('orders.invoice');
    Route::get('/orders/{order}/packing-slip', [OrderDocumentController::class, 'packingSlip'])->name('orders.packing-slip');
    Route::get('/orders/{order}/dispatch', [DispatchController::class, 'create'])->name('orders.dispatch.create');
    Route::post('/orders/{order}/dispatch', [DispatchController::class, 'store'])->name('orders.dispatch.store');
    Route::post('/orders/bulk-dispatch', BulkDispatchController::class)->name('orders.bulk-dispatch');

    Route::get('/couriers', [CourierAccountController::class, 'index'])->name('couriers.index');
    Route::post('/couriers', [CourierAccountController::class, 'store'])->name('couriers.store');
    Route::patch('/couriers/{account}/toggle', [CourierAccountController::class, 'toggle'])->name('couriers.toggle');
    Route::post('/couriers/{account}/sync-areas', [CourierAccountController::class, 'syncAreas'])->name('couriers.sync-areas');

    Route::get('/settlements', [CodSettlementController::class, 'index'])->name('settlements.index');
    Route::get('/settlements/create', [CodSettlementController::class, 'create'])->name('settlements.create');
    Route::post('/settlements', [CodSettlementController::class, 'store'])->name('settlements.store');
    Route::get('/settlements/{settlement}', [CodSettlementController::class, 'show'])->name('settlements.show');
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
    Route::get('/reports/profitability', ProfitabilityController::class)->name('reports.profitability');

    Route::get('/api-keys', [ApiKeyController::class, 'index'])->name('api-keys.index');
    Route::post('/api-keys', [ApiKeyController::class, 'store'])->name('api-keys.store');
    Route::patch('/api-keys/{apiKey}/revoke', [ApiKeyController::class, 'revoke'])->name('api-keys.revoke');

    Route::get('/notifications', [NotificationSettingsController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications', [NotificationSettingsController::class, 'update'])->name('notifications.update');

    Route::get('/fraud', [IpBlockController::class, 'index'])->name('fraud.index');
    Route::post('/fraud/ip-blocks', [IpBlockController::class, 'store'])->name('fraud.ip-blocks.store');
    Route::delete('/fraud/ip-blocks/{ipBlock}', [IpBlockController::class, 'destroy'])->name('fraud.ip-blocks.destroy');

    Route::get('/channels', [ChannelConnectionController::class, 'index'])->name('channels.index');
    Route::post('/channels', [ChannelConnectionController::class, 'store'])->name('channels.store');
    Route::post('/channels/{connection}/resync', [ChannelConnectionController::class, 'resync'])->name('channels.resync');
    Route::patch('/channels/{connection}/push-stock', [ChannelConnectionController::class, 'togglePushStock'])->name('channels.push-stock');
    Route::delete('/channels/{connection}', [ChannelConnectionController::class, 'destroy'])->name('channels.destroy');

    Route::post('/shipments/{shipment}/sync', [ShipmentController::class, 'sync'])->name('shipments.sync');
    Route::post('/shipments/{shipment}/retry', [ShipmentController::class, 'retry'])->name('shipments.retry');
    Route::get('/shipments/{shipment}/label', [ShipmentController::class, 'label'])->name('shipments.label');

    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
    Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    Route::patch('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
    Route::post('/customers/{customer}/merge', MergeCustomerController::class)->name('customers.merge');

    Route::get('/purchase-orders', [PurchaseOrderController::class, 'index'])->name('purchase-orders.index');
    Route::get('/purchase-orders/create', [PurchaseOrderController::class, 'create'])->name('purchase-orders.create');
    Route::post('/purchase-orders', [PurchaseOrderController::class, 'store'])->name('purchase-orders.store');
    Route::get('/purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'show'])->name('purchase-orders.show');
    Route::post('/purchase-orders/{purchaseOrder}/receive', [PurchaseOrderController::class, 'receive'])->name('purchase-orders.receive');
    Route::post('/purchase-orders/{purchaseOrder}/cancel', [PurchaseOrderController::class, 'cancel'])->name('purchase-orders.cancel');
});

// Payment gateway callbacks: hit by the gateways / user redirects, no session auth.
Route::post('/billing/callbacks/sslcommerz/{outcome}', [SslcommerzCallbackController::class, 'handle'])
    ->name('billing.callbacks.sslcommerz');
Route::post('/billing/callbacks/sslcommerz-ipn', [SslcommerzCallbackController::class, 'ipn'])
    ->name('billing.callbacks.sslcommerz-ipn');
Route::get('/billing/callbacks/bkash', BkashCallbackController::class)
    ->name('billing.callbacks.bkash');

// Courier status webhooks (secret-verified per account, CSRF-exempt).
Route::post('/webhooks/couriers/{courierAccount}', CourierWebhookController::class)
    ->middleware('ip.block')
    ->name('webhooks.couriers');

// Store order webhooks (signature-verified per connection, CSRF-exempt).
Route::post('/webhooks/channels/{channelConnection}', ChannelWebhookController::class)
    ->middleware('ip.block')
    ->name('webhooks.channels');

Route::middleware('guest')->group(function () {
    Route::get('/invitations/{token}', [AcceptInvitationController::class, 'show'])->name('invitations.accept.show');
    Route::post('/invitations/{token}', [AcceptInvitationController::class, 'store'])->name('invitations.accept.store');
});

require __DIR__.'/auth.php';
