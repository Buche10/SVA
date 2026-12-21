<?php

namespace Tests\Feature;

use App\Support\Contenido;
use Tests\TestCase;

class ContenidoTest extends TestCase
{
    private function jsonLd(string $html): array
    {
        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $m);

        return json_decode($m[1], true, 512, JSON_THROW_ON_ERROR)['@graph'];
    }

    public function test_drafts_are_hidden_in_production_mode(): void
    {
        config(['contenido.mostrar_borradores' => false]);

        $this->get('/observatorio')->assertStatus(404);
        $this->get('/observatorio/necesita-mi-empresa-un-dpo')->assertStatus(404);
        $this->get('/glosario')->assertStatus(404);
        $this->get('/glosario/finiquito')->assertStatus(404);

        $home = $this->get('/')->getContent();
        $this->assertStringNotContainsString('Borrador', $home);
        $this->assertStringNotContainsString('id="planes"', $home);
        $this->assertStringNotContainsString('Ferretería Chim', $home);
        $this->assertStringNotContainsString('Observatorio', $home);

        $area = $this->get('/areas/proteccion-de-datos-lopdp')->getContent();
        $this->assertStringNotContainsString('Guía completa', $area);

        $sitemap = $this->get('/sitemap.xml')->getContent();
        $this->assertStringNotContainsString('/observatorio', $sitemap);
        $this->assertStringNotContainsString('/glosario', $sitemap);
    }

    public function test_published_piece_shows_in_production_without_draft_banner(): void
    {
        config(['contenido.mostrar_borradores' => false, 'contenido.observatorio.necesita-mi-empresa-un-dpo.estado' => 'publicado']);

        $response = $this->get('/observatorio/necesita-mi-empresa-un-dpo');
        $response->assertStatus(200);
        $this->assertStringNotContainsString('Pendiente de revisión', $response->getContent());
        $this->get('/observatorio')->assertStatus(200);
        $this->assertStringContainsString('/observatorio/necesita-mi-empresa-un-dpo', $this->get('/sitemap.xml')->getContent());
    }

    public function test_preview_mode_shows_drafts_with_banner(): void
    {
        config(['contenido.mostrar_borradores' => true]);

        $home = $this->get('/')->getContent();
        $this->assertStringContainsString('id="planes"', $home);
        $this->assertStringContainsString('id="observatorio"', $home);
        $this->assertStringContainsString('Ferretería Chim', $home);
        $this->assertStringContainsString('Borrador', $home);
    }

    public function test_full_area_pages_are_long_signed_and_have_article_schema(): void
    {
        config(['app.url' => 'https://svaconsultores.com', 'contenido.mostrar_borradores' => true]);

        foreach (['proteccion-de-datos-lopdp', 'cooperativas-seps', 'derecho-laboral'] as $slug) {
            $html = $this->get('/areas/'.$slug)->assertStatus(200)->getContent();
            $this->assertStringContainsString('Guía completa', $html);
            $this->assertStringContainsString('rel="author"', $html);

            preg_match('/<body.*<\/body>/s', $html, $body);
            $words = str_word_count(\Illuminate\Support\Str::ascii(strip_tags(preg_replace('/<script.*?<\/script>/s', '', $body[0]))));
            $this->assertGreaterThanOrEqual(800, $words, "La página {$slug} tiene {$words} palabras.");

            $graph = collect($this->jsonLd($html));
            $article = $graph->firstWhere('@type', 'Article');
            $this->assertNotNull($article);
            $this->assertStringStartsWith('https://svaconsultores.com/equipo/', $article['author']['url']);
            $this->assertCount(5, $graph->firstWhere('@type', 'FAQPage')['mainEntity']);
        }
    }

    public function test_observatory_and_glossary_render_with_schema(): void
    {
        config(['app.url' => 'https://svaconsultores.com', 'contenido.mostrar_borradores' => true]);
        $contenido = app(Contenido::class);

        $this->get('/observatorio')->assertStatus(200);
        foreach ($contenido->guias() as $guia) {
            $html = $this->get('/observatorio/'.$guia['slug'])->assertStatus(200)->getContent();
            $this->assertSame(1, substr_count($html, '<h1'));
            $this->assertNotNull(collect($this->jsonLd($html))->firstWhere('@type', 'Article'));
        }

        $terminos = $contenido->glosario();
        $this->assertGreaterThanOrEqual(15, count($terminos));
        $this->get('/glosario')->assertStatus(200);
        foreach ($terminos as $t) {
            $html = $this->get('/glosario/'.$t['slug'])->assertStatus(200)->getContent();
            $term = collect($this->jsonLd($html))->firstWhere('@type', 'DefinedTerm');
            $this->assertSame($t['termino'], $term['name']);
            foreach ($t['relacionados'] ?? [] as $rel) {
                $this->assertNotNull($contenido->termino($rel), "Relacionado inexistente: {$rel}");
            }
        }

        $this->get('/glosario/no-existe')->assertStatus(404);
    }

    public function test_figures_only_show_when_they_have_a_real_value(): void
    {
        $this->assertStringNotContainsString('La firma en cifras', $this->get('/')->getContent());

        $cifras = config('contenido.cifras');
        $cifras[0]['valor'] = 15;
        config(['contenido.cifras' => $cifras]);

        $html = $this->get('/')->getContent();
        $this->assertStringContainsString('La firma en cifras', $html);
        $this->assertStringContainsString('data-contador="15">15</span>+', $html);
    }

    public function test_content_config_is_consistent(): void
    {
        $team = array_column(config('firm.team'), 'slug');
        foreach (config('contenido.areas') as $slug => $meta) {
            $this->assertContains($meta['autor'], $team);
            $this->assertFileExists(resource_path("content/areas/{$slug}.md"));
        }
        foreach (config('contenido.observatorio') as $slug => $meta) {
            $this->assertContains($meta['autor'], $team);
            $this->assertFileExists(resource_path("content/observatorio/{$slug}.md"));
        }
    }
}
