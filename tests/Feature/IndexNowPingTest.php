<?php

namespace Tests\Feature;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class IndexNowPingTest extends TestCase
{
    public function test_sends_home_url_when_app_url_is_public(): void
    {
        config(['app.url' => 'https://svaconsultores.com', 'contenido.mostrar_borradores' => false]);
        Http::fake([
            'https://api.indexnow.org/indexnow' => Http::response('', 202),
        ]);

        $this->artisan('indexnow:ping')
            ->expectsOutputToContain('IndexNow: 14 URL enviadas')
            ->assertExitCode(0);

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.indexnow.org/indexnow'
                && $request['host'] === 'svaconsultores.com'
                && in_array('https://svaconsultores.com/', $request['urlList'], true);
        });
    }

    public function test_returns_failure_when_indexnow_returns_500(): void
    {
        config(['app.url' => 'https://svaconsultores.com']);
        Http::fake([
            'https://api.indexnow.org/indexnow' => Http::response('Error', 500),
        ]);

        $this->artisan('indexnow:ping')
            ->expectsOutputToContain('El despliegue ya se hizo; solo falló el aviso a IndexNow')
            ->assertExitCode(1);
    }

    public function test_returns_failure_on_connection_exception(): void
    {
        config(['app.url' => 'https://svaconsultores.com']);
        Http::fake(function () {
            throw new ConnectionException('Timeout');
        });

        $this->artisan('indexnow:ping')
            ->expectsOutputToContain('El despliegue ya se hizo; solo falló el aviso a IndexNow')
            ->assertExitCode(1);
    }

    public function test_refuses_to_ping_with_local_app_url(): void
    {
        config(['app.url' => 'http://localhost:8000']);
        Http::fake();

        $this->artisan('indexnow:ping')
            ->expectsOutputToContain('APP_URL no es el dominio público; no se avisa a IndexNow')
            ->assertExitCode(1);

        Http::assertNothingSent();
    }
}
