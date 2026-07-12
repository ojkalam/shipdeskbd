<?php

namespace App\Jobs;

use App\Actions\Channels\UpsertChannelOrder;
use App\Models\ChannelConnection;
use App\Services\Channels\ChannelManager;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class SyncChannelOrders implements ShouldQueue
{
    use Queueable;

    public int $tries = 2;

    public function __construct(public int $connectionId) {}

    public function handle(ChannelManager $channels, UpsertChannelOrder $upsert): void
    {
        $connection = ChannelConnection::withoutGlobalScopes()->findOrFail($this->connectionId);
        $connector = $channels->connectorFor($connection);

        try {
            foreach ($connector->fetchRecentOrders($connection) as $payload) {
                $normalized = $connector->mapOrder($payload);

                if ($normalized->externalRef !== '') {
                    $upsert->handle($connection, $normalized);
                }
            }
        } catch (Throwable $e) {
            $connection->update([
                'status' => 'error',
                'last_error' => mb_substr('Sync failed: '.$e->getMessage(), 0, 500),
            ]);

            throw $e;
        }

        $connection->update(['last_synced_at' => now(), 'last_error' => null, 'status' => 'connected']);
    }
}
