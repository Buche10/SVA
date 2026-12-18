<?php

namespace Tests\Unit;

use App\Support\FirmContent;
use InvalidArgumentException;
use Tests\TestCase;

class FirmContentTest extends TestCase
{
    public function test_config_content_passes_validation(): void
    {
        $firm = app(FirmContent::class)->all();

        $this->assertArrayHasKey('seo', $firm);
        $this->assertArrayHasKey('updated_at', $firm);
        $this->assertCount(9, $firm['practice_areas']);
        $this->assertCount(3, $firm['team']);
        $this->assertCount(6, $firm['faqs']);
    }

    public function test_existing_area_with_empty_items_is_rejected_while_revision_areas_pass(): void
    {
        $areas = config('firm.practice_areas');
        $areas[0]['items'] = [];
        config(['firm.practice_areas' => $areas]);

        $this->expectException(InvalidArgumentException::class);
        app(FirmContent::class)->all();
    }

    public function test_client_logo_must_be_under_branding_clients_and_exist(): void
    {
        config(['firm.clients' => [['name' => 'Test', 'logo' => '/branding/otro.png']]]);
        try {
            app(FirmContent::class)->all();
            $this->fail('Se esperaba InvalidArgumentException para ruta fuera de /branding/clients/.');
        } catch (InvalidArgumentException) {
        }

        config(['firm.clients' => [['name' => 'Test', 'logo' => '/branding/clients/no-existe.png']]]);
        $this->expectException(InvalidArgumentException::class);
        app(FirmContent::class)->all();
    }

    public function test_rejects_title_over_65_chars(): void
    {
        config(['firm.seo.title' => str_repeat('a', 66)]);

        $this->expectException(InvalidArgumentException::class);
        app(FirmContent::class)->all();
    }

    public function test_rejects_description_over_160_chars(): void
    {
        config(['firm.seo.description' => str_repeat('a', 161)]);

        $this->expectException(InvalidArgumentException::class);
        app(FirmContent::class)->all();
    }

    public function test_rejects_empty_text(): void
    {
        config(['firm.seo.site_name' => '   ']);

        $this->expectException(InvalidArgumentException::class);
        app(FirmContent::class)->all();
    }

    public function test_rejects_invalid_or_nonexistent_or_future_updated_at(): void
    {
        config(['firm.updated_at' => '18-12-2026']);
        try {
            app(FirmContent::class)->all();
            $this->fail('Se esperaba InvalidArgumentException para formato inválido.');
        } catch (InvalidArgumentException) {
        }

        config(['firm.updated_at' => '2026-02-30']);
        try {
            app(FirmContent::class)->all();
            $this->fail('Se esperaba InvalidArgumentException para fecha inexistente.');
        } catch (InvalidArgumentException) {
        }

        config(['firm.updated_at' => '2099-01-01']);
        $this->expectException(InvalidArgumentException::class);
        app(FirmContent::class)->all();
    }

    public function test_schema_contains_expected_graph_nodes_and_dates(): void
    {
        config(['app.url' => 'https://svaconsultores.com']);
        $content = app(FirmContent::class);
        $firm = $content->all();
        $schema = $content->schema();

        $this->assertSame('https://schema.org', $schema['@context']);
        $graph = collect($schema['@graph'])->keyBy('@type');

        $this->assertTrue($graph->has('LegalService'));
        $this->assertTrue($graph->has('WebSite'));
        $this->assertTrue($graph->has('FAQPage'));

        $legal = $graph->get('LegalService');
        $this->assertArrayNotHasKey('sameAs', $legal);
        $this->assertArrayNotHasKey('dateModified', $legal);
        $this->assertArrayNotHasKey('priceRange', $legal);
        $this->assertArrayNotHasKey('price', $legal);
        $this->assertSame('https://svaconsultores.com/', $legal['url']);

        $offerNames = array_map(
            fn (array $offer) => $offer['itemOffered']['name'],
            $legal['hasOfferCatalog']['itemListElement']
        );
        $this->assertContains('Desarrollo de software a medida con cumplimiento legal', $offerNames);
        foreach ($legal['hasOfferCatalog']['itemListElement'] as $offer) {
            $this->assertArrayNotHasKey('price', $offer);
        }

        $website = $graph->get('WebSite');
        $this->assertSame($firm['updated_at'], $website['dateModified']);

        $faqPage = $graph->get('FAQPage');
        $this->assertSame($firm['updated_at'], $faqPage['dateModified']);
        $this->assertCount(count($firm['faqs']), $faqPage['mainEntity']);

        foreach ($firm['faqs'] as $index => $faq) {
            $this->assertSame($faq['q'], $faqPage['mainEntity'][$index]['name']);
            $this->assertSame($faq['a'], $faqPage['mainEntity'][$index]['acceptedAnswer']['text']);
        }
    }

    public function test_area_validation_rules_and_area_schema(): void
    {
        $content = app(FirmContent::class);
        $firm = $content->all();

        $published = array_values(array_filter($firm['practice_areas'], fn ($a) => ! empty($a['url_slug'])));
        $this->assertCount(7, $published);
        $this->assertCount(7, array_unique(array_column($published, 'url_slug')));

        $datos = $content->area('proteccion-de-datos-lopdp');
        $this->assertNotNull($datos);
        $schema = $content->areaSchema($datos);
        $graph = collect($schema['@graph'])->keyBy('@type');
        $this->assertTrue($graph->has('Service'));
        $this->assertTrue($graph->has('BreadcrumbList'));
        $this->assertTrue($graph->has('FAQPage'));

        $baseAreas = config('firm.practice_areas');

        $dup = $baseAreas;
        $dup[1]['url_slug'] = $dup[0]['url_slug'];
        config(['firm.practice_areas' => $dup]);
        $this->expectException(InvalidArgumentException::class);
        $content->all();
    }

    public function test_area_rejects_invalid_seo_title_description_slug_and_faq_count(): void
    {
        $content = app(FirmContent::class);
        $base = config('firm.practice_areas');

        $cases = [
            fn ($a) => array_replace($a, ['seo_title' => str_repeat('x', 66)]),
            fn ($a) => array_replace($a, ['seo_description' => str_repeat('x', 161)]),
            fn ($a) => array_replace($a, ['url_slug' => 'Derecho Civil']),
            fn ($a) => array_replace($a, ['faqs' => [$a['faqs'][0]]]),
            fn ($a) => array_replace($a, ['faqs' => [$a['faqs'][0], $a['faqs'][1], $a['faqs'][0]]]),
        ];

        foreach ($cases as $mutator) {
            $areas = $base;
            $areas[0] = $mutator($areas[0]);
            config(['firm.practice_areas' => $areas]);

            try {
                $content->all();
                $this->fail('Se esperaba InvalidArgumentException.');
            } catch (InvalidArgumentException $e) {
                $this->assertNotEmpty($e->getMessage());
            }
        }
    }

    public function test_schema_output_matches_saved_fixture_byte_for_byte(): void
    {
        config(['app.url' => 'https://svaconsultores.com']);
        $expected = file_get_contents(base_path('tests/fixtures/schema-home.json'));
        $actual = json_encode((new FirmContent)->schema(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

        $this->assertSame($expected, $actual);
    }
}
