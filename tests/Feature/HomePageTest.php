<?php

namespace Tests\Feature;

use App\Support\FirmContent;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_renders_full_seo_html_from_server(): void
    {
        config(['app.url' => 'https://svaconsultores.com']);
        $firm = app(FirmContent::class)->all();

        $response = $this->get('/');

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('<title>'.e($firm['seo']['title']).'</title>', $html);
        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertStringContainsString('para la era', $html);
        $this->assertStringContainsString('datos.', $html);
        $this->assertStringContainsString('Firma de abogados en Ambato · Cobertura nacional', $html);
        $this->assertStringContainsString('<link rel="canonical" href="https://svaconsultores.com/">', $html);
        $this->assertStringContainsString('<span>Menú</span>', $html);

        foreach (['Años de experiencia', 'Agenda tu', 'Cuéntanos', 'Escríbenos', 'Puedes'] as $forbidden) {
            $this->assertStringNotContainsString($forbidden, $html);
        }

        preg_match('/<section id="inicio".*?<\/section>/s', $html, $heroMatch);
        $this->assertStringNotContainsString('15 años', $heroMatch[0]);

        foreach ($firm['practice_areas'] as $area) {
            $this->assertStringContainsString(e($area['title']), $html);
        }

        foreach ($firm['team'] as $member) {
            $this->assertStringContainsString(e($member['name']), $html);
        }

        foreach ($firm['faqs'] as $faq) {
            $this->assertStringContainsString(e($faq['a']), $html);
        }

        $this->assertStringContainsString('Información actualizada al <time datetime="'.$firm['updated_at'].'">', $html);
        $this->assertStringContainsString('Cotizar un proyecto', $html);
        $this->assertStringContainsString('https://svaconsultores.com/?area=software#contacto', $html);
        $this->assertSame(7, substr_count($html, '<span>Ver servicios</span>'));
        $this->assertStringNotContainsString('Confían en nosotros', $html);
        $this->assertStringNotContainsString('#clientes', $html);

        preg_match('/<section id="equipo".*?<\/section>/s', $html, $teamMatch);
        $this->assertStringContainsString('px-6 pt-6', $teamMatch[0]);
        $this->assertStringContainsString('bg-sv-bronce', $teamMatch[0]);
        $this->assertStringContainsString('aspect-square', $teamMatch[0]);
        $this->assertStringContainsString('rounded-tarjeta', $teamMatch[0]);

        preg_match_all('/href="([^"]*\?area=[^"]*)"/', $html, $areaLinks);
        $this->assertNotEmpty($areaLinks[1]);
        foreach ($areaLinks[1] as $href) {
            $this->assertStringStartsWith('https://svaconsultores.com/?area=', $href);
        }

        $matches = [];
        preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $matches);
        $this->assertCount(1, $matches[1]);
        $decoded = json_decode($matches[1][0], true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame('https://schema.org', $decoded['@context']);
    }

    public function test_hero_has_no_img_when_hero_photo_is_null(): void
    {
        config(['firm.hero.photo' => null]);
        $html = $this->get('/')->getContent();

        $this->assertMatchesRegularExpression('/<section id="inicio".*?<\/section>/s', $html);
        preg_match('/<section id="inicio".*?<\/section>/s', $html, $heroMatch);
        $this->assertStringNotContainsString('<img', $heroMatch[0]);
    }

    public function test_area_query_param_preselects_only_valid_values_and_keeps_canonical(): void
    {
        config(['app.url' => 'https://svaconsultores.com']);

        $valid = $this->get('/?area=datos');
        $valid->assertStatus(200);
        $valid->assertSee('<link rel="canonical" href="https://svaconsultores.com/">', false);
        $valid->assertSee('<option value="datos" class="text-sv-navy-900" selected>Protección de Datos y Privacidad</option>', false);

        foreach (['software', 'constitucional'] as $areaSlug) {
            $areaResponse = $this->get('/?area='.$areaSlug);
            $areaResponse->assertStatus(200);
            $this->assertMatchesRegularExpression(
                '/<option value="'.preg_quote($areaSlug, '/').'"[^>]*selected>/',
                $areaResponse->getContent()
            );
        }

        foreach (['xyz', '<script>'] as $invalidArea) {
            $invalid = $this->get('/?area='.urlencode($invalidArea));
            $invalid->assertStatus(200);
            $invalidHtml = $invalid->getContent();
            $this->assertStringNotContainsString('selected>', $invalidHtml);
            $this->assertStringNotContainsString('<script>alert', $invalidHtml);
            $this->assertStringNotContainsString('value="'.$invalidArea.'"', $invalidHtml);
        }
    }

    public function test_clients_strip_renders_when_clients_are_configured(): void
    {
        $dir = public_path('branding/clients');
        $logoFile = $dir.DIRECTORY_SEPARATOR.'test-client.png';
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents($logoFile, 'png-placeholder');

        try {
            config([
                'firm.clients' => [
                    ['name' => 'Cliente Autorizado S.A.', 'logo' => '/branding/clients/test-client.png'],
                ],
            ]);

            $response = $this->get('/');
            $response->assertStatus(200);
            $response->assertSee('Confían en nosotros');
            $response->assertSee('alt="Cliente Autorizado S.A."', false);
            $response->assertSee('#clientes', false);
        } finally {
            @unlink($logoFile);
            @rmdir($dir);
        }
    }

    public function test_google_site_verification_meta_is_conditional(): void
    {
        config(['firm.seo.google_site_verification' => null]);
        $this->get('/')->assertDontSee('name="google-site-verification"', false);

        config(['firm.seo.google_site_verification' => 'verify-token-123']);
        $this->get('/')->assertSee('<meta name="google-site-verification" content="verify-token-123">', false);
    }

    public function test_sitemap_xml_uses_updated_at_as_lastmod(): void
    {
        config(['app.url' => 'https://svaconsultores.com']);
        $updatedAt = app(FirmContent::class)->all()['updated_at'];

        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee("<lastmod>{$updatedAt}</lastmod>", false);
        $response->assertSee('<loc>https://svaconsultores.com/</loc>', false);
    }

    public function test_llms_and_robots_contain_expected_entries(): void
    {
        $updatedAt = app(FirmContent::class)->all()['updated_at'];

        $llms = file_get_contents(public_path('llms.txt'));
        $this->assertStringContainsString("Última actualización: {$updatedAt}", $llms);

        $robots = file_get_contents(public_path('robots.txt'));
        $this->assertStringContainsString('User-agent: ChatGPT-User', $robots);
        $this->assertStringContainsString('User-agent: Bingbot', $robots);
    }

    public function test_breeze_auth_and_profile_routes_return_404(): void
    {
        $this->get('/login')->assertStatus(404);
        $this->get('/register')->assertStatus(404);
        $this->get('/profile')->assertStatus(404);
    }

    public function test_home_emits_https_assets_and_zero_http_links_behind_cloudflare_and_traefik(): void
    {
        config(['app.url' => 'https://svaconsultores.com']);

        $response = $this->withServerVariables([
            'REMOTE_ADDR' => '10.0.0.5',
            'HTTP_X_FORWARDED_FOR' => '172.64.10.1',
            'HTTP_CF_CONNECTING_IP' => '203.0.113.7',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_HOST' => 'svaconsultores.com',
            'HTTP_X_FORWARDED_PORT' => '443',
        ])->get('/');

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertMatchesRegularExpression('/href="https:\/\/svaconsultores\.com\/build\/assets\/app-[^"]+\.css"/', $html);
        $this->assertMatchesRegularExpression('/<summary[^>]*min-h-\[44px\][^>]*>.*?<span>Menú<\/span>/s', $html);
        $this->assertMatchesRegularExpression('/<summary[^>]*min-h-\[44px\][^>]*>.*?<span>Ver servicios<\/span>/s', $html);
        $this->assertMatchesRegularExpression('/<a[^>]*min-h-\[44px\][^>]*>.*?Ver el área/s', $html);

        preg_match_all('/(?:href|src)="([^"]+)"/', $html, $matches);
        $this->assertNotEmpty($matches[1]);
        foreach ($matches[1] as $url) {
            $this->assertStringStartsNotWith('http://', $url, "Enlace o recurso inseguro encontrado: {$url}");
        }
    }
}
