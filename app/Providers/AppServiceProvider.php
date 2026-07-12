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
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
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
        // Surface N+1 queries, discarded attributes, and missing attributes
        // everywhere except production.
        Model::shouldBeStrict(! $this->app->isProduction());

        // Queue failure alert hook (extend with mail/Slack per deployment).
        Queue::failing(function (JobFailed $event): void {
            Log::critical('Queued job failed.', [
                'connection' => $event->connectionName,
                'job' => $event->job->resolveName(),
                'exception' => $event->exception->getMessage(),
            ]);
        });

        RateLimiter::for('api-key', function (Request $request) {
            $apiKey = $request->attributes->get('api_key');

            return Limit::perMinute((int) config('api.rate_limit'))
                ->by($apiKey instanceof ApiKey ? 'api-key:'.$apiKey->id : 'api-ip:'.$request->ip());
        });
    }
}
