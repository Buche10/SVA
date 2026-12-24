<?php

namespace Tests\Feature;

use App\Models\VotacionSala;
use App\Support\Sitemap;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class VotacionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['votacion.clave_hash' => hash('sha256', 'clave-de-prueba')]);
    }

    private function preguntas(): array
    {
        return [
            ['t' => 'Primera', 'emoji' => '🏆', 'color' => '#112233', 'op' => ['Uno', 'Dos', 'Tres']],
            ['t' => 'Segunda', 'emoji' => '🎬', 'color' => '#445566', 'op' => ['Sí', 'No']],
        ];
    }

    /** @return array{0: string, 1: array<string, string>} */
    private function sala(): array
    {
        $r = $this->postJson('/votar/sala', ['clave' => 'clave-de-prueba', 'preguntas' => $this->preguntas()])->assertCreated();

        return ['/votar/'.$r['codigo'], ['X-Anfitrion' => $r['anfitrion']]];
    }

    private function entra(string $url, string $apodo): array
    {
        return ['X-Votante' => $this->postJson($url.'/entrar', ['apodo' => $apodo])->assertCreated()['token']];
    }

    public function test_solo_abre_salas_quien_tiene_la_clave(): void
    {
        $this->postJson('/votar/sala', ['clave' => 'otra', 'preguntas' => $this->preguntas()])->assertForbidden();
        $this->postJson('/votar/sala', ['preguntas' => $this->preguntas()])->assertForbidden();
        $this->postJson('/votar/sala', ['clave' => 'clave-de-prueba', 'preguntas' => [['t' => 'x']]])->assertStatus(422);
        $this->assertSame(0, VotacionSala::count());
    }

    public function test_votacion_completa(): void
    {
        [$url, $host] = $this->sala();
        $ana = $this->entra($url, 'Ana');
        $luis = $this->entra($url, '  Luis  ');
        $this->postJson($url.'/entrar', ['apodo' => 'ANA'])->assertStatus(409);
        $this->postJson($url.'/entrar', ['apodo' => ' '])->assertStatus(422);

        $this->getJson($url.'/estado', $host)->assertOk()->assertJson(['fase' => 'espera', 'jugadores' => 2, 'apodos' => ['Ana', 'Luis']]);
        $this->getJson($url.'/estado', $ana)->assertOk()->assertJsonMissingPath('apodos')->assertJsonMissingPath('pregunta');

        $this->postJson($url.'/control', ['accion' => 'abrir', 'pregunta' => 0], $host)->assertJson(['fase' => 'pregunta', 'actual' => 0]);
        $this->postJson($url.'/voto', ['pregunta' => 0, 'opcion' => 1], $ana)->assertJson(['mio' => 1, 'votaron' => 1])->assertJsonMissingPath('conteos');
        $this->postJson($url.'/voto', ['pregunta' => 0, 'opcion' => 2], $ana)->assertJson(['mio' => 1, 'votaron' => 1]);
        $this->postJson($url.'/voto', ['pregunta' => 0, 'opcion' => 9], $luis)->assertJson(['mio' => null, 'votaron' => 1]);
        $this->postJson($url.'/voto', ['pregunta' => 1, 'opcion' => 0], $luis)->assertJson(['votaron' => 1]);
        $this->postJson($url.'/voto', ['pregunta' => 0, 'opcion' => 1], $luis)->assertJson(['mio' => 1, 'votaron' => 2]);

        $this->postJson($url.'/control', ['accion' => 'cerrar', 'pregunta' => 0], $host)->assertJson(['fase' => 'resultado', 'conteos' => [0, 2, 0]]);
        // Un segundo toque no salta la siguiente pregunta.
        $this->postJson($url.'/control', ['accion' => 'abrir', 'pregunta' => 1], $host)->assertJson(['actual' => 1]);
        $this->postJson($url.'/control', ['accion' => 'abrir', 'pregunta' => 2], $host)->assertJson(['fase' => 'pregunta', 'actual' => 1]);
        $this->postJson($url.'/control', ['accion' => 'terminar'], $host)->assertJson(['fase' => 'pregunta']);

        $this->travel(40)->seconds();
        $this->postJson($url.'/voto', ['pregunta' => 1, 'opcion' => 0], $ana)->assertJson(['mio' => null, 'votaron' => 0, 'restan' => 0]);
        $this->postJson($url.'/control', ['accion' => 'cerrar', 'pregunta' => 1], $host);
        $this->postJson($url.'/control', ['accion' => 'terminar'], $host)->assertJson(['fase' => 'fin', 'resumen' => [
            ['t' => 'Primera', 'ganan' => ['Dos'], 'votos' => 2, 'total' => 2], ['t' => 'Segunda', 'ganan' => [], 'votos' => 0],
        ]]);
        $this->getJson($url.'/estado', $luis)->assertJsonPath('resumen.0.ganan', ['Dos']);
        $this->postJson($url.'/entrar', ['apodo' => 'Tarde'])->assertStatus(409);
    }

    public function test_nadie_mas_controla_ni_mira_la_sala(): void
    {
        [$url, $host] = $this->sala();
        [$otra, $otroHost] = $this->sala();
        $ana = $this->entra($url, 'Ana');

        $this->getJson($url.'/estado')->assertForbidden();
        $this->getJson($otra.'/estado', $ana)->assertForbidden();
        $this->postJson($url.'/control', ['accion' => 'abrir', 'pregunta' => 0], $ana)->assertForbidden();
        $this->postJson($url.'/control', ['accion' => 'abrir', 'pregunta' => 0], $otroHost)->assertForbidden();
        $this->deleteJson($url, [], $ana)->assertForbidden();

        $this->deleteJson($url, [], $host)->assertOk();
        $this->getJson($url.'/estado', $ana)->assertNotFound();
        $this->assertSame(0, DB::table('votacion_jugadores')->count());
    }

    public function test_la_sala_caduca_y_los_textos_van_cifrados(): void
    {
        [$url, $host] = $this->sala();
        $this->entra($url, 'Ana');
        $this->assertStringNotContainsString('Primera', (string) DB::table('votacion_salas')->value('preguntas'));
        $this->assertStringNotContainsString('Ana', (string) DB::table('votacion_jugadores')->value('apodo'));

        $this->travel(49)->hours();
        $this->getJson($url.'/estado', $host)->assertNotFound();
        $this->get('/votar')->assertOk();
        $this->assertSame(0, VotacionSala::count());
    }

    public function test_la_pagina_es_privada(): void
    {
        $this->get('/votar')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive')->assertHeaderMissing('Set-Cookie');
        $this->get('/votar/abc234')->assertOk()->assertSee('ABC234');
        $this->get('/votar/corto')->assertNotFound();
        $this->assertStringNotContainsString('votar', Sitemap::xml());
        $this->get('/')->assertDontSee('/votar');
    }
}
