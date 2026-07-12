<?php

namespace App\Services\Fraud;

use App\Services\Couriers\DeliveryHistory;
use App\Services\Fraud\Contracts\FraudCheckDriver;
use Illuminate\Support\Facades\Http;

/**
 * Generic HTTP checker driver (fits fraudbd.com-style aggregators).
 *
 * Expects JSON either flat — {"total": n, "delivered": n, "returned": n} —
 * or per-courier — {"couriers": [{"total": n, "delivered": n, "returned": n}, ...]} —
 * which is summed.
 */
class HttpFraudCheckDriver implements FraudCheckDriver
{
    public function __construct(
        protected string $endpoint,
        protected ?string $apiKey,
    ) {}

    public function history(string $phone): ?DeliveryHistory
    {
        $data = Http::withHeaders(array_filter(['Authorization' => $this->apiKey ? 'Bearer '.$this->apiKey : null]))
            ->get($this->endpoint, ['phone' => $phone])
            ->throw()
            ->json();

        if (! is_array($data)) {
            return null;
        }

        $rows = isset($data['couriers']) && is_array($data['couriers']) ? $data['couriers'] : [$data];

        $total = 0;
        $delivered = 0;
        $returned = 0;
        $sawData = false;

        foreach ($rows as $row) {
            if (! is_array($row) || ! isset($row['total'])) {
                continue;
            }

            $sawData = true;
            $total += (int) $row['total'];
            $delivered += (int) ($row['delivered'] ?? 0);
            $returned += (int) ($row['returned'] ?? 0);
        }

        return $sawData ? new DeliveryHistory($total, $delivered, $returned) : null;
    }
}
