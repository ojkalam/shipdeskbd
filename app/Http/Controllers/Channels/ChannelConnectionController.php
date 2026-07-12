<?php

namespace App\Http\Controllers\Channels;

use App\Http\Controllers\Controller;
use App\Http\Requests\Channels\StoreChannelConnectionRequest;
use App\Jobs\SyncChannelOrders;
use App\Models\ChannelConnection;
use App\Models\Warehouse;
use App\Services\Channels\ChannelManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class ChannelConnectionController extends Controller
{
    public function index(ChannelManager $channels): View
    {
        Gate::authorize('viewAny', ChannelConnection::class);

        return view('channels.index', [
            'connections' => ChannelConnection::query()->orderBy('type')->get(),
            'channels' => $channels->available(),
            'credentialFields' => $channels->credentialFields(),
            'warehouses' => Warehouse::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreChannelConnectionRequest $request, ChannelManager $channels): RedirectResponse
    {
        $credentials = array_filter(
            (array) $request->input('credentials', []),
            fn ($value) => $value !== null && $value !== '',
        );

        $credentials['webhook_secret'] ??= Str::random(40);

        $connection = ChannelConnection::create([
            'type' => $request->string('type')->value(),
            'label' => $request->string('label')->value(),
            'credentials' => $credentials,
            'settings' => [
                'warehouse_id' => $request->input('warehouse_id'),
                'push_stock' => $request->boolean('push_stock'),
            ],
        ]);

        try {
            $channels->connectorFor($connection)->registerWebhooks($connection);
        } catch (Throwable $e) {
            $connection->update([
                'status' => 'error',
                'last_error' => mb_substr('Webhook registration failed: '.$e->getMessage(), 0, 500),
            ]);

            return back()->with('status', 'channel-connected-webhook-failed');
        }

        return back()->with('status', 'channel-connected');
    }

    public function resync(ChannelConnection $connection): RedirectResponse
    {
        Gate::authorize('update', $connection);

        SyncChannelOrders::dispatch($connection->id);

        return back()->with('status', 'channel-sync-queued');
    }

    public function togglePushStock(ChannelConnection $connection): RedirectResponse
    {
        Gate::authorize('update', $connection);

        $connection->update([
            'settings' => [
                ...($connection->settings ?? []),
                'push_stock' => ! (bool) $connection->setting('push_stock', false),
            ],
        ]);

        return back()->with('status', 'channel-updated');
    }

    public function destroy(ChannelConnection $connection): RedirectResponse
    {
        Gate::authorize('delete', $connection);

        $connection->delete();

        return back()->with('status', 'channel-disconnected');
    }
}
