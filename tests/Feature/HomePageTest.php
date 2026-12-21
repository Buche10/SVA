<?php

namespace Tests\Feature;

use App\Support\FirmContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_renders_full_seo_html_without_form(): void
    {
        config(['app.url' => 'https://svaconsultores.com']);
        $firm = app(FirmContent::class)->all();

        $response = $this->get('/');

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('<title>'.e($firm['seo']['title']).'</title>', $html);
        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertMatchesRegularExpression('/<h1[^>]*class="[^"]*display-xl[^"]*"/', $html);
        $this->assertStringContainsString('Soluciones legales y tecnológicas', $html);
        preg_match('/<header.*?<\/header>/s', $html, $header);
        $this->assertSame(1, substr_count($header[0], 'Soluciones legales y tecnológicas'));
        $this->assertStringNotContainsString('informáticas', $html);
        $this->assertStringContainsString('Abogados en Ecuador · Sede en Ambato', $html);
        $this->assertStringContainsString('<link rel="canonical" href="https://svaconsultores.com/">', $html);
        $this->assertStringContainsString('id="contacto"', $html);
        $this->assertStringContainsString('aria-label="Acciones rápidas"', $html);
        $this->assertStringContainsString('/branding/clients/el-sagrario', $html);
        $this->assertStringContainsString('alt="Cooperativa El Sagrario"', $html);
        $this->assertStringContainsString('<div id="reading-thread" class="reading-thread" aria-hidden="true">', $html);
        $this->assertStringNotContainsString('lg:block', $html);
        $this->assertMatchesRegularExpression('/<h2[^>]*class="[^"]*display-md[^"]*"[^>]*>.*?LOPDP/s', $html);
        $this->assertMatchesRegularExpression('/<script type="module" src="[^"]*app-[^"]*\.js"/', $html);
        $this->assertStringNotContainsString('Próximamente', $html);
        $this->assertStringNotContainsString('consulta sobre Derecho Constitucional', rawurldecode($html));
        $this->assertStringContainsString('href="'.route('privacy').'"', $html);
        $this->assertStringContainsString('href="'.route('cookies').'"', $html);
        $this->assertStringContainsString('href="'.route('labor-calculator').'"', $html);

        $appCss = file_get_contents(resource_path('css/app.css'));
        $this->assertStringContainsString('.reading-thread { display: none; }', $appCss);
        $this->assertMatchesRegularExpression('/@media\s*\(min-width:\s*1280px\)\s*\{[^}]*html\.js\s+\.reading-thread/s', $appCss);
        $this->assertStringNotContainsString("classList.remove('hidden')", file_get_contents(resource_path('js/reading-thread.js')));

        foreach ([
            ['01', 'Áreas de práctica'],
            ['02', 'Software'],
            ['03', 'El equipo'],
            ['04', 'Asesoría'],
            ['05', 'Preguntas'],
            ['06', 'Contacto'],
        ] as [$num, $label]) {
            $this->assertStringContainsString($num, $html);
            $this->assertStringContainsString($label, $html);
        }

        $progressJs = resource_path('js/progress.js');
        $this->assertFileExists($progressJs);
        $this->assertStringContainsString('export function progress(', file_get_contents($progressJs));

        foreach (['<form', '_token', 'name="email"', 'Diagnóstico LOPDP', 'Agendar diagnóstico'] as $forbidden) {
            $this->assertStringNotContainsString($forbidden, $html);
        }

        preg_match_all('/href="([^"]*wa\.me[^"]*)"/', $html, $waLinks);
        $this->assertNotEmpty($waLinks[1]);
        foreach ($waLinks[1] as $waHref) {
            $this->assertStringContainsString('?text=', $waHref);
        }

        $matches = [];
        preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $matches);
        $this->assertCount(1, $matches[1]);
        $decoded = json_decode($matches[1][0], true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame('https://schema.org', $decoded['@context']);
    }

    public function test_post_contacto_is_not_allowed_and_does_not_create_leads(): void
    {
        $response = $this->post('/contacto', [
            'first_name' => 'Test',
            'email' => 'test@example.com',
        ]);

        $this->assertContains($response->getStatusCode(), [404, 405]);
        $this->assertDatabaseCount('leads', 0);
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

        preg_match_all('/(?:href|src)="([^"]+)"/', $html, $matches);
        $this->assertNotEmpty($matches[1]);
        foreach ($matches[1] as $url) {
            $this->assertStringStartsNotWith('http://', $url, "Enlace o recurso inseguro encontrado: {$url}");
        }
    }
}
