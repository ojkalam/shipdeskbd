<?php

namespace App\Providers;

use App\Models\ApiKey;
use App\Services\Fraud\Contracts\FraudCheckDriver;
use App\Services\Fraud\HttpFraudCheckDriver;
use App\Services\Fraud\NullFraudCheckDriver;
use App\Services\Sms\Contracts\SmsGateway;
use App\Services\Sms\HttpSmsDriver;
use App\Services\Sms\LogSmsDriver;
use App\Support\Tenancy\TenantContext;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(TenantContext::class);

        $this->app->bind(SmsGateway::class, function () {
            $endpoint = config('sms.endpoint');

            if (config('sms.driver') !== 'http' || ! $endpoint) {
                return new LogSmsDriver;
            }

            return new HttpSmsDriver(
                (string) $endpoint,
                config('sms.api_key'),
                config('sms.sender_id'),
            );
        });

        $this->app->bind(FraudCheckDriver::class, function () {
            $driver = (string) config('fraud.driver');
            $endpoint = config('fraud.endpoint');

            if ($driver === 'null' || $driver === '' || ($driver === 'http' && ! $endpoint)) {
                return new NullFraudCheckDriver;
            }

            return new HttpFraudCheckDriver((string) $endpoint, config('fraud.api_key'));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('api-key', function (Request $request) {
            $apiKey = $request->attributes->get('api_key');

            return Limit::perMinute((int) config('api.rate_limit'))
                ->by($apiKey instanceof ApiKey ? 'api-key:'.$apiKey->id : 'api-ip:'.$request->ip());
        });
    }
}
