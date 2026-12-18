<?php

namespace Tests\Feature;

use App\Support\FirmContent;
use Tests\TestCase;

class AreaPagesTest extends TestCase
{
    public function test_all_seven_area_pages_render_complete_seo_html(): void
    {
        config(['app.url' => 'https://svaconsultores.com']);
        $firm = app(FirmContent::class)->all();
        $published = array_filter($firm['practice_areas'], fn (array $a) => ! empty($a['url_slug']));

        $this->assertCount(7, $published);

        foreach ($published as $area) {
            $url = '/areas/'.$area['url_slug'];
            $response = $this->get($url);
            $response->assertStatus(200);

            $html = $response->getContent();
            $this->assertStringContainsString('<title>'.e($area['seo_title']).'</title>', $html);
            $this->assertSame(1, substr_count($html, '<h1'));
            $this->assertStringContainsString(e($area['h1']), $html);
            $this->assertStringContainsString(e($area['intro']), $html);
            $this->assertStringContainsString(
                '<link rel="canonical" href="https://svaconsultores.com/areas/'.$area['url_slug'].'">',
                $html
            );

            foreach ($area['items'] as $item) {
                $this->assertStringContainsString(e($item), $html);
            }

            foreach ($area['faqs'] as $faq) {
                $this->assertStringContainsString(e($faq['q']), $html);
                $this->assertStringContainsString(e($faq['a']), $html);
            }

            $this->assertMatchesRegularExpression(
                '/<option value="'.preg_quote($area['slug'], '/').'"[^>]*selected>/',
                $html
            );
            $this->assertMatchesRegularExpression('/<a[^>]*min-h-\[44px\][^>]*>Inicio<\/a>/', $html);
            $this->assertMatchesRegularExpression('/<a[^>]*min-h-\[44px\][^>]*>Áreas<\/a>/', $html);
        }
    }

    public function test_unknown_or_malformed_area_slug_returns_404(): void
    {
        $this->get('/areas/no-existe')->assertStatus(404);
        $this->get('/areas/../etc')->assertStatus(404);
    }

    public function test_sitemap_and_home_include_all_seven_area_urls(): void
    {
        config(['app.url' => 'https://svaconsultores.com']);
        $firm = app(FirmContent::class)->all();
        $published = array_filter($firm['practice_areas'], fn (array $a) => ! empty($a['url_slug']));

        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertStatus(200);

        $home = $this->get('/');
        $home->assertStatus(200);
        $homeHtml = $home->getContent();

        foreach ($published as $area) {
            $fullUrl = 'https://svaconsultores.com/areas/'.$area['url_slug'];
            $sitemap->assertSee("<loc>{$fullUrl}</loc>", false);
            $this->assertStringContainsString("/areas/{$area['url_slug']}", $homeHtml);
        }

        $this->assertSame(7, substr_count($homeHtml, 'Ver el área'));
    }
}
