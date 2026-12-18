<?php

namespace Tests\Feature;

use Tests\TestCase;

class NotFoundPageTest extends TestCase
{
    public function test_nonexistent_pages_return_branded_404_without_seo_tags(): void
    {
        foreach (['/areas/no-existe', '/pagina-inexistente'] as $path) {
            $response = $this->get($path);
            $response->assertStatus(404);

            $html = $response->getContent();
            $this->assertStringContainsString('No encontramos esta página', $html);
            $this->assertStringContainsString('<meta name="robots" content="noindex">', $html);
            $this->assertStringContainsString('Ir al inicio', $html);
            $this->assertStringContainsString('#areas', $html);
            $this->assertStringContainsString('#contacto', $html);
            $this->assertStringNotContainsString('application/ld+json', $html);
            $this->assertStringNotContainsString('rel="canonical"', $html);
        }
    }
}
