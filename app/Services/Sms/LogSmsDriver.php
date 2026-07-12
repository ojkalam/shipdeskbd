<?php

namespace App\Services\Sms;

use App\Services\Sms\Contracts\SmsGateway;
use Illuminate\Support\Facades\Log;

class LogSmsDriver implements SmsGateway
{
    public function send(string $phone, string $message): SmsResult
    {
        Log::info('SMS (log driver)', ['to' => $phone, 'message' => $message]);

        return new SmsResult(successful: true, providerId: 'log');
    }
}
