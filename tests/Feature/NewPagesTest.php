<?php

namespace Tests\Feature;

use App\Support\FirmContent;
use Tests\TestCase;

class NewPagesTest extends TestCase
{
    public function test_site_sends_no_cookies(): void
    {
        foreach (['/', '/privacidad', '/cookies', '/calculadora-laboral', '/equipo/jp-santamaria'] as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $this->assertSame([], $response->headers->getCookies(), "La ruta {$url} no debe enviar cookies.");
        }
    }

    public function test_team_profiles_render_with_person_schema(): void
    {
        config(['app.url' => 'https://svaconsultores.com']);
        $team = app(FirmContent::class)->all()['team'];

        foreach ($team as $member) {
            $response = $this->get('/equipo/'.$member['slug']);
            $response->assertStatus(200);
            $html = $response->getContent();

            $this->assertSame(1, substr_count($html, '<h1'));
            $this->assertStringContainsString(e($member['name']), $html);
            $this->assertStringContainsString('<link rel="canonical" href="https://svaconsultores.com/equipo/'.$member['slug'].'">', $html);
            foreach ($member['creds'] as $cred) {
                $this->assertStringContainsString(e($cred), $html);
            }

            preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $m);
            $graph = json_decode($m[1], true, 512, JSON_THROW_ON_ERROR)['@graph'];
            $person = collect($graph)->firstWhere('@type', 'Person');
            $this->assertSame('https://svaconsultores.com/equipo/'.$member['slug'], $person['url']);
            $this->assertSame(['@id' => 'https://svaconsultores.com/#firma'], $person['worksFor']);
            $this->assertStringStartsWith('https://svaconsultores.com/branding/team/', $person['image']);
        }

        $this->get('/equipo/no-existe')->assertStatus(404);
    }

    public function test_linkedin_is_published_only_when_configured(): void
    {
        config(['app.url' => 'https://svaconsultores.com']);
        $team = config('firm.team');
        $team[0]['linkedin'] = 'https://www.linkedin.com/in/ejemplo';
        config(['firm.team' => $team]);

        $html = $this->get('/equipo/'.$team[0]['slug'])->getContent();
        $this->assertStringContainsString('href="https://www.linkedin.com/in/ejemplo"', $html);
        $this->assertStringContainsString('"sameAs":["https://www.linkedin.com/in/ejemplo"]', $html);
    }

    public function test_optional_contact_data_flows_to_schema_and_footer(): void
    {
        config(['app.url' => 'https://svaconsultores.com']);
        config(['firm.contact.email' => 'contacto@example.com']);
        config(['firm.contact.street_address' => 'Calle Falsa 123']);
        config(['firm.contact.opening_hours' => ['Mo-Fr 08:30-17:30']]);
        config(['firm.contact.map_url' => 'https://maps.app.goo.gl/ejemplo']);

        $legal = app(FirmContent::class)->schema()['@graph'][0];
        $this->assertSame('contacto@example.com', $legal['email']);
        $this->assertSame('Calle Falsa 123', $legal['address']['streetAddress']);
        $this->assertSame(['Mo-Fr 08:30-17:30'], $legal['openingHours']);
        $this->assertSame('https://maps.app.goo.gl/ejemplo', $legal['hasMap']);
        $this->assertContains('https://maps.app.goo.gl/ejemplo', $legal['sameAs']);

        $html = $this->get('/')->getContent();
        $this->assertStringContainsString('mailto:contacto@example.com', $html);
        $this->assertStringContainsString('Ver en Google Maps', $html);
    }

    public function test_privacy_and_cookie_pages_render(): void
    {
        $privacy = $this->get('/privacidad');
        $privacy->assertStatus(200);
        $privacy->assertSee('Política de privacidad');
        $privacy->assertSee('Superintendencia de Protección de Datos Personales');

        $cookies = $this->get('/cookies');
        $cookies->assertStatus(200);
        $cookies->assertSee('no instala cookies propias', false);
    }

    public function test_labor_calculator_computes_on_the_same_page(): void
    {
        $this->get('/calculadora-laboral')->assertStatus(200)->assertSee('Calcular');

        $response = $this->post('/calculadora-laboral', [
            'ingreso' => '2021-03-01',
            'salida' => '2026-06-30',
            'sueldo' => '1000',
            'motivo' => 'despido',
            'region' => 'sierra',
        ]);

        $response->assertStatus(200);
        $response->assertHeader('Cache-Control', 'no-store, private');
        $response->assertSee('Total estimado');
        $response->assertSee('Indemnización por despido intempestivo (art. 188)');
        $response->assertSee('$6,000.00');
        $this->assertSame([], $response->headers->getCookies());
    }

    public function test_labor_calculator_shows_errors_without_session(): void
    {
        $response = $this->post('/calculadora-laboral', [
            'ingreso' => '2026-05-01',
            'salida' => '2026-04-01',
            'sueldo' => 'abc',
            'motivo' => 'despido',
            'region' => 'sierra',
        ]);

        $response->assertStatus(422);
        $response->assertSee('La fecha de salida no puede ser anterior a la de ingreso.');
        $response->assertDontSee('Total estimado');
    }

    public function test_labor_area_links_to_calculator(): void
    {
        $this->get('/areas/derecho-laboral')->assertSee('href="'.route('labor-calculator').'"', false);
    }
}
