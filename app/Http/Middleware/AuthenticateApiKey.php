<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use App\Models\Tenant;
use App\Support\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiKey
{
    public function __construct(protected TenantContext $context) {}

    /**
     * Authenticate public API requests via the X-API-Key header (or a
     * Bearer token) and set the tenant context for scoping.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $plain = $request->header('X-API-Key') ?? $request->bearerToken();

        if (! is_string($plain) || $plain === '') {
            abort(401, 'API key missing.');
        }

        $apiKey = ApiKey::findByPlainKey($plain);

        if ($apiKey === null) {
            abort(401, 'Invalid API key.');
        }

        $tenant = Tenant::query()->find($apiKey->tenant_id);

        if ($tenant === null || ! $tenant->isActive()) {
            abort(401, 'Tenant is not active.');
        }

        $this->context->set($tenant);
        $request->attributes->set('api_key', $apiKey);

        // Touch last_used_at at most once a minute to avoid write amplification.
        if ($apiKey->last_used_at === null || $apiKey->last_used_at->lt(now()->subMinute())) {
            $apiKey->forceFill(['last_used_at' => now()])->saveQuietly();
        }

        return $next($request);
    }
}
