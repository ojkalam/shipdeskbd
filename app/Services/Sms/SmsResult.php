<?php

namespace App\Services\Sms;

class SmsResult
{
    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(
        public readonly bool $successful,
        public readonly ?string $providerId = null,
        public readonly ?string $message = null,
        public readonly array $raw = [],
    ) {}
}
