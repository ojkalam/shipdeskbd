<?php

namespace App\Jobs;

use App\Actions\Channels\UpsertChannelOrder;
use App\Models\ChannelConnection;
use App\Services\Channels\ChannelManager;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class IngestChannelOrder implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * @return array<int, int>
     */
    public function backoff(): array
    {
        return [30, 120];
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function __construct(
        public int $connectionId,
        public array $payload,
    ) {}

    public function handle(ChannelManager $channels, UpsertChannelOrder $upsert): void
    {
        $connection = ChannelConnection::withoutGlobalScopes()->findOrFail($this->connectionId);

        $normalized = $channels->connectorFor($connection)->mapOrder($this->payload);

        if ($normalized->externalRef === '') {
            return; // nothing identifiable to upsert
        }

        $upsert->handle($connection, $normalized);

        $connection->update(['last_synced_at' => now(), 'last_error' => null, 'status' => 'connected']);
    }

    public function failed(?\Throwable $exception): void
    {
        ChannelConnection::withoutGlobalScopes()
            ->whereKey($this->connectionId)
            ->update([
                'status' => 'error',
                'last_error' => mb_substr('Order ingestion failed: '.($exception?->getMessage() ?? 'unknown'), 0, 500),
            ]);
    }
}
