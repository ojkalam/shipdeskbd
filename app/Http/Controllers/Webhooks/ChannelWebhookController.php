<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Jobs\IngestChannelOrder;
use App\Models\ChannelConnection;
use App\Services\Channels\ChannelManager;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ChannelWebhookController extends Controller
{
    /**
     * Store order webhooks (WooCommerce order.created/updated,
     * Shopify orders/create|updated). Signature-verified, queued, idempotent.
     */
    public function __invoke(
        Request $request,
        ChannelConnection $channelConnection,
        ChannelManager $channels,
    ): Response {
        $connector = $channels->connectorFor($channelConnection);

        abort_unless($connector->verifyWebhook($request, $channelConnection), 401, 'Invalid webhook signature.');

        $payload = $request->json()->all();

        // Woo pings a verification request when registering webhooks — ack it.
        if ($payload === [] || (count($payload) === 1 && isset($payload['webhook_id']))) {
            return response('Webhook acknowledged');
        }

        IngestChannelOrder::dispatch($channelConnection->id, $payload);

        return response('Webhook queued');
    }
}
