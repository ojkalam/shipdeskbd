<?php

namespace App\Services\Fraud;

class FraudScore
{
    public function __construct(
        public readonly int $total,
        public readonly int $delivered,
        public readonly int $returned,
        public readonly ?float $successRate,
    ) {}

    /**
     * Badge band: green | yellow | red | unknown.
     */
    public function band(): string
    {
        if ($this->successRate === null) {
            return 'unknown';
        }

        if ($this->successRate >= (float) config('fraud.green_threshold')) {
            return 'green';
        }

        if ($this->successRate < (float) config('fraud.red_threshold')) {
            return 'red';
        }

        return 'yellow';
    }

    public static function unknown(): self
    {
        return new self(0, 0, 0, null);
    }
}
