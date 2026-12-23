<?php

use App\Http\Middleware\UseCloudflareClientIp;
use App\Support\CloudflareIps;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Cadena de producción: cliente -> Cloudflare -> Traefik -> Laravel.
        // Confiar en los rangos privados (Traefik) y los de Cloudflare permite que
        // Laravel recorra X-Forwarded-For de derecha a izquierda y conserve la IP real.
        $middleware->trustProxies(at: [
            '127.0.0.1',
            '10.0.0.0/8',
            '172.16.0.0/12',
            '192.168.0.0/16',
            ...CloudflareIps::RANGES,
        ]);

        $middleware->append(UseCloudflareClientIp::class);

        // El sitio no usa sesión: los formularios privados van por enlace y su panel por autenticación HTTP.
        // Sin estos middleware no se envía ninguna cookie (ni de sesión ni XSRF-TOKEN),
        // que es lo que declara la política de cookies (/cookies).
        $middleware->web(remove: [
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
