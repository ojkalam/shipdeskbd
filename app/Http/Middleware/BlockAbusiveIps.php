<?php

namespace App\Http\Middleware;

use App\Models\IpBlock;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class BlockAbusiveIps
{
    /**
     * Rejects requests from blocked IPs on public ingest paths. Global blocks
     * always apply; tenant blocks apply when the route carries a tenant-owned
     * model (e.g. a channel connection or API key context).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $ip = (string) $request->ip();

        if (IpBlock::isBlocked($ip, $this->resolveTenantId($request))) {
            Log::warning('Blocked IP rejected on public ingest path.', [
                'ip' => $ip,
                'path' => $request->path(),
            ]);

            abort(403, 'Your IP address is blocked.');
        }

        return $next($request);
    }

    protected function resolveTenantId(Request $request): ?int
    {
        foreach ($request->route()?->parameters() ?? [] as $parameter) {
            if ($parameter instanceof Model && $parameter->getAttribute('tenant_id') !== null) {
                return (int) $parameter->getAttribute('tenant_id');
            }
        }

        return null;
    }
}
