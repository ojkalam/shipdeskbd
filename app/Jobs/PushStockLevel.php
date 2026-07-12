<?php

namespace App\Jobs;

use App\Models\ChannelConnection;
use App\Models\ProductVariant;
use App\Services\Channels\ChannelManager;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class PushStockLevel implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * @return array<int, int>
     */
    public function backoff(): array
    {
        return [60, 300];
    }

    public function __construct(
        public int $connectionId,
        public int $productVariantId,
    ) {}

    public function handle(ChannelManager $channels): void
    {
        $connection = ChannelConnection::withoutGlobalScopes()->findOrFail($this->connectionId);
        $variant = ProductVariant::withoutGlobalScopes()->findOrFail($this->productVariantId);

        if (! $connection->pushesStock()) {
            return;
        }

        $channels->connectorFor($connection)->pushStock(
            $connection,
            $variant->sku,
            $variant->totalStock(),
        );
    }
}
