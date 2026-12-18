<?php

namespace Tests\Feature;

use App\Support\FirmContent;
use Tests\TestCase;

class LlmsTxtTest extends TestCase
{
    public function test_llms_txt_includes_new_areas_software_and_matches_updated_at(): void
    {
        $updatedAt = app(FirmContent::class)->all()['updated_at'];
        $llms = file_get_contents(public_path('llms.txt'));

        $this->assertStringContainsString('Derecho Constitucional', $llms);
        $this->assertStringContainsString('Derecho Administrativo', $llms);
        $this->assertStringContainsString('Desarrollo de software a medida con cumplimiento legal', $llms);
        $this->assertStringContainsString("Última actualización: {$updatedAt}", $llms);
        $this->assertStringContainsString('Sitio: https://svaconsultores.com/', $llms);
        $this->assertStringContainsString('Agende una consulta', $llms);
        $this->assertStringNotContainsString('Agenda una consulta', $llms);

        $robots = file_get_contents(public_path('robots.txt'));
        $this->assertStringContainsString('Sitemap: https://svaconsultores.com/sitemap.xml', $robots);
    }
}
