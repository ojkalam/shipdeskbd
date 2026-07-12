<?php

namespace App\Services\Channels;

use App\Models\ChannelConnection;
use App\Services\Channels\Contracts\ChannelConnector;
use InvalidArgumentException;

class ChannelManager
{
    /**
     * @return array<string, string> type => label
     */
    public function available(): array
    {
        return [
            'woocommerce' => 'WooCommerce',
            'shopify' => 'Shopify',
        ];
    }

    /**
     * Credential fields required per channel (used by the connect form).
     *
     * @return array<string, array<int, string>>
     */
    public function credentialFields(): array
    {
        return [
            'woocommerce' => ['store_url', 'consumer_key', 'consumer_secret'],
            'shopify' => ['shop_domain', 'access_token'],
        ];
    }

    public function connectorFor(ChannelConnection $connection): ChannelConnector
    {
        return $this->connector($connection->type);
    }

    public function connector(string $type): ChannelConnector
    {
        return match ($type) {
            'woocommerce' => new WooCommerceConnector,
            'shopify' => new ShopifyConnector,
            default => throw new InvalidArgumentException("Unknown channel type [{$type}]."),
        };
    }
}
