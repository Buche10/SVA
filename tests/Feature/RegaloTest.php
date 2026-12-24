<?php

namespace Tests\Feature;

use App\Support\Sitemap;
use Tests\TestCase;

class RegaloTest extends TestCase
{
    public function test_la_pagina_privada_abre_y_pide_no_indexar(): void
    {
        $this->get('/regalo')
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive')
            ->assertSee('contenido.bin?v=', false);
    }

    public function test_no_aparece_en_el_sitio_publico(): void
    {
        $this->assertStringNotContainsString('regalo', Sitemap::xml());
        $this->get('/')->assertOk()->assertDontSee('/regalo');
    }

    public function test_el_contenido_subido_no_es_legible(): void
    {
        $datos = (string) file_get_contents(public_path('privado/contenido.bin'));
        $this->assertGreaterThan(1000, strlen($datos));
        $this->assertStringNotContainsStringIgnoringCase('<html', $datos);
        $this->assertFalse(@gzdecode(substr($datos, 12)));
    }
}
