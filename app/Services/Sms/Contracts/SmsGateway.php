<?php

namespace App\Services\Sms\Contracts;

use App\Services\Sms\SmsResult;

interface SmsGateway
{
    /**
     * Send one SMS to a normalized BD phone number.
     */
    public function send(string $phone, string $message): SmsResult;
}
