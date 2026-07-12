<?php

namespace App\Services\Channels\Contracts;

use App\Models\ChannelConnection;
use App\Services\Channels\NormalizedOrder;
use Illuminate\Http\Request;

interface ChannelConnector
{
    /**
     * The channel identifier ("woocommerce" | "shopify").
     */
    public function name(): string;

    /**
     * Verify a webhook request's signature against the connection's secret.
     */
    public function verifyWebhook(Request $request, ChannelConnection $connection): bool;

    /**
     * Map a raw store order payload into the normalized shape.
     *
     * @param  array<string, mixed>  $payload
     */
    public function mapOrder(array $payload): NormalizedOrder;

    /**
     * Register order webhooks on the store pointing back at us.
     */
    public function registerWebhooks(ChannelConnection $connection): void;

    /**
     * Fetch recent orders for manual re-sync.
     *
     * @return array<int, array<string, mixed>>
     */
    public function fetchRecentOrders(ChannelConnection $connection, int $limit = 20): array;

    /**
     * Push a variant's total stock quantity back to the store (matched by SKU).
     * Silently returns when the SKU does not exist on the store.
     */
    public function pushStock(ChannelConnection $connection, string $sku, int $quantity): void;
}
