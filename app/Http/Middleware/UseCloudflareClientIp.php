<?php

namespace App\Http\Middleware;

use App\Support\CloudflareIps;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;
use Symfony\Component\HttpFoundation\Response;

/**
 * Conserva la IP real del visitante aunque Traefik reescriba X-Forwarded-For.
 * No modifica REMOTE_ADDR para que Traefik siga siendo proxy de confianza y
 * Symfony conserve X-Forwarded-Proto, X-Forwarded-Host y X-Forwarded-Port.
 * CF-Connecting-IP solo se acepta cuando la IP resuelta pertenece a Cloudflare.
 */
final class UseCloudflareClientIp
{
    public function handle(Request $request, Closure $next): Response
    {
        $resolved = $request->ip();
        $cfIp = $request->headers->get('CF-Connecting-IP');

        if (is_string($resolved) && is_string($cfIp)
            && IpUtils::checkIp($resolved, CloudflareIps::RANGES)
            && filter_var($cfIp, FILTER_VALIDATE_IP) !== false) {
            $request->headers->set('X-Forwarded-For', $cfIp.', '.$resolved);
        }

        return $next($request);
    }
}
