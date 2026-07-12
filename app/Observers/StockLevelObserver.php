<?php

namespace App\Observers;

use App\Jobs\PushStockLevel;
use App\Models\ChannelConnection;
use App\Models\StockLevel;

class StockLevelObserver
{
    public function updated(StockLevel $stockLevel): void
    {
        if ($stockLevel->wasChanged('quantity')) {
            $this->pushToChannels($stockLevel);
        }
    }

    protected function pushToChannels(StockLevel $stockLevel): void
    {
        ChannelConnection::withoutGlobalScopes()
            ->where('tenant_id', $stockLevel->tenant_id)
            ->where('status', 'connected')
            ->get()
            ->filter(fn (ChannelConnection $connection) => $connection->pushesStock())
            ->each(fn (ChannelConnection $connection) => PushStockLevel::dispatch(
                $connection->id,
                $stockLevel->product_variant_id,
            ));
    }
}
