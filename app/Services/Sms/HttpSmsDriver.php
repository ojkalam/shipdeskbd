<?php

namespace App\Services\Sms;

use App\Services\Sms\Contracts\SmsGateway;
use Illuminate\Support\Facades\Http;

/**
 * Provider-agnostic HTTP driver for BD bulk-SMS gateways: POSTs api_key,
 * senderid, number, and message to the configured endpoint. Works with the
 * common bulksmsbd-style APIs; adjust env vars per provider.
 */
class HttpSmsDriver implements SmsGateway
{
    public function __construct(
        protected string $endpoint,
        protected ?string $apiKey,
        protected ?string $senderId,
    ) {}

    public function send(string $phone, string $message): SmsResult
    {
        $response = Http::asForm()->post($this->endpoint, [
            'api_key' => $this->apiKey,
            'senderid' => $this->senderId,
            'number' => $phone,
            'message' => $message,
        ]);

        $data = $response->json();
        $successful = $response->successful()
            && ! in_array(strtolower((string) ($data['status'] ?? 'success')), ['error', 'failed'], true);

        return new SmsResult(
            successful: $successful,
            providerId: isset($data['message_id']) ? (string) $data['message_id'] : null,
            message: $successful ? null : 'SMS gateway error: '.$response->body(),
            raw: is_array($data) ? $data : ['body' => $response->body()],
        );
    }
}
