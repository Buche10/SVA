<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

/**
 * Protege el panel con autenticación básica HTTP: el sitio no usa sesión ni cookies.
 * Como el navegador reenvía la clave solo, los POST exigen venir del mismo sitio (CSRF).
 */
final class ClaveGestion
{
    public function handle(Request $request, Closure $next): Response
    {
        $clave = (string) config('formularios.clave');
        abort_if(strlen($clave) < 16, 404);

        $limite = 'gestion-formularios:'.$request->ip();
        abort_if(RateLimiter::tooManyAttempts($limite, 10), 429);

        if (! hash_equals(hash('sha256', $clave), hash('sha256', (string) $request->getPassword()))) {
            if ($request->getPassword() !== null) {
                RateLimiter::hit($limite, 900);
            }

            return response('Acceso restringido.', 401, ['WWW-Authenticate' => 'Basic realm="Formularios SVA", charset="UTF-8"']);
        }

        abort_unless($request->isMethodSafe() || $this->mismoOrigen($request), 403);

        return $next($request);
    }

    private function mismoOrigen(Request $request): bool
    {
        $sitio = $request->headers->get('Sec-Fetch-Site');
        if ($sitio !== null) {
            return $sitio === 'same-origin';
        }

        return $request->headers->get('Origin') === $request->getSchemeAndHttpHost();
    }
}
