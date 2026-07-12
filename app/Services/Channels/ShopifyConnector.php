<?php

namespace App\Services\Channels;

use App\Models\ChannelConnection;
use App\Services\Channels\Contracts\ChannelConnector;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ShopifyConnector implements ChannelConnector
{
    protected const API_VERSION = '2024-10';

    public function name(): string
    {
        return 'shopify';
    }

    protected function baseUrl(ChannelConnection $connection): string
    {
        return 'https://'.$connection->credential('shop_domain').'/admin/api/'.self::API_VERSION;
    }

    protected function client(ChannelConnection $connection): PendingRequest
    {
        return Http::withHeaders([
            'X-Shopify-Access-Token' => (string) $connection->credential('access_token'),
        ])->acceptJson()->retry(2, 1000, when: function ($exception) {
            // Admin API rate limit: back off and retry on 429s.
            return $exception instanceof RequestException
                && $exception->response->status() === 429;
        }, throw: false);
    }

    public function verifyWebhook(Request $request, ChannelConnection $connection): bool
    {
        $secret = $connection->credential('webhook_secret');

        if ($secret === null) {
            return false;
        }

        $expected = base64_encode(hash_hmac('sha256', $request->getContent(), $secret, true));

        return hash_equals($expected, (string) $request->header('X-Shopify-Hmac-Sha256'));
    }

    public function mapOrder(array $payload): NormalizedOrder
    {
        $shipping = (array) ($payload['shipping_address'] ?? []);
        $customer = (array) ($payload['customer'] ?? []);

        $name = trim((string) ($shipping['name']
            ?? trim(($customer['first_name'] ?? '').' '.($customer['last_name'] ?? ''))));

        $items = [];
        foreach ((array) ($payload['line_items'] ?? []) as $line) {
            $items[] = [
                'sku' => ($line['sku'] ?? '') !== '' ? (string) $line['sku'] : null,
                'name' => (string) ($line['title'] ?? 'Item'),
                'quantity' => max(1, (int) ($line['quantity'] ?? 1)),
                'unit_price_paisa' => (int) round(((float) ($line['price'] ?? 0)) * 100),
            ];
        }

        $deliveryCharge = 0;
        foreach ((array) ($payload['shipping_lines'] ?? []) as $line) {
            $deliveryCharge += (int) round(((float) ($line['price'] ?? 0)) * 100);
        }

        $gateways = array_map('strval', (array) ($payload['payment_gateway_names'] ?? []));
        $isCod = $payload['financial_status'] === 'pending'
            || in_array('cash_on_delivery', $gateways, true)
            || in_array('Cash on Delivery (COD)', $gateways, true);

        return new NormalizedOrder(
            externalRef: (string) ($payload['id'] ?? ''),
            customer: [
                'name' => $name !== '' ? $name : 'Guest Customer',
                'phone' => ($shipping['phone'] ?? $customer['phone'] ?? null) ?: null,
                'email' => ($payload['email'] ?? null) ?: null,
                'address_line' => ($shipping['address1'] ?? null) ?: null,
                'city' => ($shipping['city'] ?? null) ?: null,
            ],
            items: $items,
            deliveryChargePaisa: $deliveryCharge,
            discountPaisa: (int) round(((float) ($payload['total_discounts'] ?? 0)) * 100),
            paymentMethod: $isCod ? 'cod' : 'prepaid',
            notes: ($payload['note'] ?? '') !== '' ? (string) $payload['note'] : null,
            sourceIp: ($payload['browser_ip'] ?? '') !== '' ? (string) $payload['browser_ip'] : null,
            raw: $payload,
        );
    }

    public function registerWebhooks(ChannelConnection $connection): void
    {
        foreach (['orders/create', 'orders/updated'] as $topic) {
            $this->client($connection)->post($this->baseUrl($connection).'/webhooks.json', [
                'webhook' => [
                    'topic' => $topic,
                    'address' => route('webhooks.channels', $connection),
                    'format' => 'json',
                ],
            ])->throw();
        }
    }

    public function fetchRecentOrders(ChannelConnection $connection, int $limit = 20): array
    {
        $data = $this->client($connection)
            ->get($this->baseUrl($connection).'/orders.json', ['limit' => $limit, 'status' => 'any'])
            ->throw()
            ->json();

        return $data['orders'] ?? [];
    }

    public function pushStock(ChannelConnection $connection, string $sku, int $quantity): void
    {
        // Resolve the inventory item by SKU via GraphQL (one round trip).
        $data = $this->client($connection)->post($this->baseUrl($connection).'/graphql.json', [
            'query' => 'query($q: String!) { productVariants(first: 1, query: $q) { edges { node { inventoryItem { id } } } } }',
            'variables' => ['q' => 'sku:'.$sku],
        ])->throw()->json();

        $inventoryItemGid = $data['data']['productVariants']['edges'][0]['node']['inventoryItem']['id'] ?? null;

        if ($inventoryItemGid === null) {
            return; // SKU not present on the store
        }

        $inventoryItemId = (int) basename((string) $inventoryItemGid);

        $locationId = $connection->setting('shopify_location_id');

        if ($locationId === null) {
            $locations = $this->client($connection)
                ->get($this->baseUrl($connection).'/locations.json')
                ->throw()
                ->json();

            $locationId = $locations['locations'][0]['id'] ?? null;

            if ($locationId === null) {
                return;
            }

            $connection->update(['settings' => [...($connection->settings ?? []), 'shopify_location_id' => $locationId]]);
        }

        $this->client($connection)->post($this->baseUrl($connection).'/inventory_levels/set.json', [
            'location_id' => (int) $locationId,
            'inventory_item_id' => $inventoryItemId,
            'available' => $quantity,
        ])->throw();
    }
}
