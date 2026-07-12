<?php

namespace App\Services\Channels;

use App\Models\ChannelConnection;
use App\Services\Channels\Contracts\ChannelConnector;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WooCommerceConnector implements ChannelConnector
{
    public function name(): string
    {
        return 'woocommerce';
    }

    protected function client(ChannelConnection $connection): PendingRequest
    {
        return Http::baseUrl(rtrim((string) $connection->credential('store_url'), '/').'/wp-json/wc/v3')
            ->withBasicAuth(
                (string) $connection->credential('consumer_key'),
                (string) $connection->credential('consumer_secret'),
            )
            ->acceptJson();
    }

    public function verifyWebhook(Request $request, ChannelConnection $connection): bool
    {
        $secret = $connection->credential('webhook_secret');

        if ($secret === null) {
            return false;
        }

        $expected = base64_encode(hash_hmac('sha256', $request->getContent(), $secret, true));

        return hash_equals($expected, (string) $request->header('X-WC-Webhook-Signature'));
    }

    public function mapOrder(array $payload): NormalizedOrder
    {
        $billing = (array) ($payload['billing'] ?? []);
        $shipping = (array) ($payload['shipping'] ?? []);

        $name = trim(($shipping['first_name'] ?? $billing['first_name'] ?? '').' '.($shipping['last_name'] ?? $billing['last_name'] ?? ''));

        $items = [];
        foreach ((array) ($payload['line_items'] ?? []) as $line) {
            $quantity = max(1, (int) ($line['quantity'] ?? 1));
            $items[] = [
                'sku' => ($line['sku'] ?? '') !== '' ? (string) $line['sku'] : null,
                'name' => (string) ($line['name'] ?? 'Item'),
                'quantity' => $quantity,
                // Woo "total" is the line total after discounts; derive the unit price.
                'unit_price_paisa' => (int) round(((float) ($line['total'] ?? 0)) * 100 / $quantity),
            ];
        }

        return new NormalizedOrder(
            externalRef: (string) ($payload['id'] ?? $payload['number'] ?? ''),
            customer: [
                'name' => $name !== '' ? $name : 'Guest Customer',
                'phone' => ($billing['phone'] ?? '') !== '' ? (string) $billing['phone'] : null,
                'email' => ($billing['email'] ?? '') !== '' ? (string) $billing['email'] : null,
                'address_line' => trim(implode(', ', array_filter([
                    $shipping['address_1'] ?? $billing['address_1'] ?? null,
                    $shipping['address_2'] ?? null,
                ]))) ?: null,
                'city' => ($shipping['city'] ?? $billing['city'] ?? '') !== '' ? (string) ($shipping['city'] ?? $billing['city']) : null,
            ],
            items: $items,
            deliveryChargePaisa: (int) round(((float) ($payload['shipping_total'] ?? 0)) * 100),
            discountPaisa: (int) round(((float) ($payload['discount_total'] ?? 0)) * 100),
            paymentMethod: ($payload['payment_method'] ?? '') === 'cod' ? 'cod' : 'prepaid',
            notes: ($payload['customer_note'] ?? '') !== '' ? (string) $payload['customer_note'] : null,
            sourceIp: ($payload['customer_ip_address'] ?? '') !== '' ? (string) $payload['customer_ip_address'] : null,
            raw: $payload,
        );
    }

    public function registerWebhooks(ChannelConnection $connection): void
    {
        foreach (['order.created', 'order.updated'] as $topic) {
            $this->client($connection)->post('/webhooks', [
                'name' => 'ShipDesk BD '.$topic,
                'topic' => $topic,
                'delivery_url' => route('webhooks.channels', $connection),
                'secret' => $connection->credential('webhook_secret'),
            ])->throw();
        }
    }

    public function fetchRecentOrders(ChannelConnection $connection, int $limit = 20): array
    {
        $data = $this->client($connection)
            ->get('/orders', ['per_page' => $limit, 'orderby' => 'date', 'order' => 'desc'])
            ->throw()
            ->json();

        return is_array($data) ? $data : [];
    }

    public function pushStock(ChannelConnection $connection, string $sku, int $quantity): void
    {
        $products = $this->client($connection)
            ->get('/products', ['sku' => $sku])
            ->throw()
            ->json();

        $product = is_array($products) ? ($products[0] ?? null) : null;

        if ($product === null) {
            return; // SKU not present on the store
        }

        $endpoint = ! empty($product['parent_id'])
            ? '/products/'.$product['parent_id'].'/variations/'.$product['id']
            : '/products/'.$product['id'];

        $this->client($connection)->put($endpoint, [
            'manage_stock' => true,
            'stock_quantity' => $quantity,
        ])->throw();
    }
}
