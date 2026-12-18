<?php

namespace Tests\Feature;

use Illuminate\Contracts\Encryption\Encrypter;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    public static function validMatterTypesProvider(): array
    {
        return [
            ['civil'],
            ['laboral'],
            ['empresarial'],
            ['datos'],
            ['digital'],
            ['ia'],
            ['seps'],
            ['constitucional'],
            ['administrativo'],
            ['asesoria_empresas'],
            ['asesoria_politica'],
            ['software'],
            ['otro'],
        ];
    }

    #[DataProvider('validMatterTypesProvider')]
    public function test_valid_submission_accepts_every_matter_type(string $matterType): void
    {
        Http::fake();

        $response = $this->post('/contacto', [
            'first_name' => 'María',
            'last_name' => 'Pérez',
            'email' => 'maria@example.com',
            'phone' => '+593987654321',
            'matter_type' => $matterType,
            'message' => 'Consulta sobre área.',
            'consent' => '1',
        ]);

        $response->assertRedirect(rtrim(url('/'), '/').'/#contacto');
        $response->assertSessionHas('contact_status', 'sent');

        $this->assertDatabaseHas('leads', [
            'email' => 'maria@example.com',
            'source' => 'sitio-firma',
            'matter_type' => $matterType,
        ]);
    }

    public function test_forwards_matter_type_label_to_crm(): void
    {
        config([
            'services.ualdo_crm.url' => 'https://crm.example.com/intake',
            'services.ualdo_crm.secret' => 'test-secret',
        ]);
        Http::fake();

        $this->post('/contacto', [
            'first_name' => 'Carlos',
            'email' => 'carlos@example.com',
            'matter_type' => 'datos',
            'message' => 'Diagnóstico inicial',
            'consent' => '1',
        ])->assertRedirect(rtrim(url('/'), '/').'/#contacto');

        Http::assertSent(function ($request) {
            return $request->url() === 'https://crm.example.com/intake'
                && str_contains($request['message'], '[Área: Protección de Datos y Privacidad]');
        });
    }

    public function test_forwards_new_areas_and_software_label_to_crm(): void
    {
        config([
            'services.ualdo_crm.url' => 'https://crm.example.com/intake',
            'services.ualdo_crm.secret' => 'test-secret',
        ]);
        Http::fake();

        $this->post('/contacto', [
            'first_name' => 'Lucía',
            'email' => 'lucia@example.com',
            'matter_type' => 'constitucional',
            'message' => 'Acción de protección',
            'consent' => '1',
        ])->assertRedirect(rtrim(url('/'), '/').'/#contacto');

        $this->post('/contacto', [
            'first_name' => 'Pedro',
            'email' => 'pedro@example.com',
            'matter_type' => 'software',
            'message' => 'Sistema interno',
            'consent' => '1',
        ])->assertRedirect(rtrim(url('/'), '/').'/#contacto');

        Http::assertSent(fn ($request) => str_contains($request['message'], '[Área: Derecho Constitucional]'));
        Http::assertSent(fn ($request) => str_contains($request['message'], '[Área: Software a medida]'));
    }

    public function test_honeypot_submission_does_not_save_but_returns_sent(): void
    {
        Http::fake();

        $response = $this->post('/contacto', [
            'first_name' => 'Bot',
            'email' => 'bot@example.com',
            'matter_type' => 'otro',
            'consent' => '1',
            'website' => 'https://spam.example.com',
        ]);

        $response->assertRedirect(rtrim(url('/'), '/').'/#contacto');
        $response->assertSessionHas('contact_status', 'sent');
        $this->assertDatabaseCount('leads', 0);
    }

    public function test_invalid_submission_redirects_back_with_usted_errors_and_does_not_save(): void
    {
        Http::fake();

        $response = $this->from('/')->post('/contacto', [
            'first_name' => 'Ana',
            'email' => '',
            'matter_type' => 'invalido',
        ]);

        $response->assertRedirect(rtrim(url('/'), '/').'/#contacto');
        $response->assertSessionHasErrors([
            'email' => 'Déjenos un correo para poder responderle.',
            'matter_type',
            'consent' => 'Necesitamos su consentimiento para poder contactarle.',
        ]);

        $missingMatter = $this->from('/')->post('/contacto', [
            'first_name' => 'Ana',
            'email' => 'ana@example.com',
            'matter_type' => '',
            'consent' => '1',
        ]);
        $missingMatter->assertSessionHasErrors([
            'matter_type' => 'Indíquenos el tipo de asunto de su consulta.',
        ]);

        $this->assertDatabaseCount('leads', 0);
    }

    public function test_sixth_request_within_one_minute_is_throttled(): void
    {
        Http::fake();

        $payload = [
            'first_name' => 'Juan',
            'email' => 'juan@example.com',
            'matter_type' => 'civil',
            'consent' => '1',
        ];

        for ($i = 0; $i < 5; $i++) {
            $this->post('/contacto', $payload)->assertStatus(302);
        }

        $this->post('/contacto', $payload)->assertStatus(429);
    }

    public function test_request_without_csrf_token_returns_419(): void
    {
        $this->app->instance(ValidateCsrfToken::class, new class($this->app, $this->app->make(Encrypter::class)) extends ValidateCsrfToken
        {
            protected function runningUnitTests(): bool
            {
                return false;
            }
        });

        $this->post('/contacto', [
            'first_name' => 'Sin',
            'email' => 'sin@example.com',
            'matter_type' => 'otro',
            'consent' => '1',
        ])->assertStatus(419);
    }

    public function test_sixth_submission_for_same_email_in_a_day_is_throttled_across_ips(): void
    {
        Http::fake();

        for ($i = 1; $i <= 5; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => "10.0.0.{$i}"])
                ->post('/contacto', [
                    'first_name' => 'Mismo',
                    'email' => 'mismo@example.com',
                    'matter_type' => 'datos',
                    'consent' => '1',
                ])
                ->assertStatus(302);
        }

        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.99'])
            ->post('/contacto', [
                'first_name' => 'Mismo',
                'email' => 'mismo@example.com',
                'matter_type' => 'datos',
                'consent' => '1',
            ])
            ->assertStatus(429);
    }

    public function test_twenty_first_submission_from_same_ip_in_a_day_is_throttled(): void
    {
        Http::fake();

        for ($i = 1; $i <= 20; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => '10.1.0.1'])
                ->post('/contacto', [
                    'first_name' => 'Persona',
                    'email' => "persona{$i}@example.com",
                    'matter_type' => 'civil',
                    'consent' => '1',
                ])
                ->assertStatus(302);

            $this->travel(2)->minutes();
        }

        $this->withServerVariables(['REMOTE_ADDR' => '10.1.0.1'])
            ->post('/contacto', [
                'first_name' => 'Persona',
                'email' => 'persona21@example.com',
                'matter_type' => 'civil',
                'consent' => '1',
            ])
            ->assertStatus(429);
    }

    public function test_submissions_without_email_do_not_share_daily_email_throttle(): void
    {
        Http::fake();

        for ($i = 1; $i <= 6; $i++) {
            $this->from('/')
                ->withServerVariables(['REMOTE_ADDR' => "10.2.0.{$i}"])
                ->post('/contacto', [
                    'first_name' => 'SinCorreo',
                    'email' => '',
                    'matter_type' => 'civil',
                    'consent' => '1',
                ])
                ->assertStatus(302)
                ->assertSessionHasErrors(['email']);
        }
    }

    public function test_crm_failure_log_does_not_contain_personal_data(): void
    {
        config([
            'services.ualdo_crm.url' => 'https://crm.example.com/intake',
            'services.ualdo_crm.secret' => 'test-secret',
        ]);
        Http::fake([
            'https://crm.example.com/intake' => Http::response([
                'error' => 'Rechazado para cliente@privado.com y +593991112222',
            ], 422),
        ]);
        Log::spy();

        $this->post('/contacto', [
            'first_name' => 'Privado',
            'email' => 'cliente@privado.com',
            'phone' => '+593991112222',
            'matter_type' => 'datos',
            'message' => 'Mensaje confidencial del cliente',
            'consent' => '1',
        ])->assertStatus(302);

        Log::shouldHaveReceived('warning')
            ->once()
            ->withArgs(function (string $message, array $context) {
                $serialized = json_encode($context);

                return ! str_contains($serialized, 'cliente@privado.com')
                    && ! str_contains($serialized, '+593991112222')
                    && ! str_contains($serialized, 'Mensaje confidencial del cliente')
                    && isset($context['lead_id'])
                    && ($context['status'] ?? null) === 422;
            });
    }

    public function test_two_visitors_behind_same_cloudflare_node_are_rate_limited_separately(): void
    {
        Http::fake();

        for ($i = 1; $i <= 5; $i++) {
            $this->withServerVariables([
                'REMOTE_ADDR' => '10.0.0.5',
                'HTTP_X_FORWARDED_FOR' => '172.64.10.1',
                'HTTP_CF_CONNECTING_IP' => '203.0.113.7',
            ])->post('/contacto', [
                'first_name' => 'Visitante A',
                'email' => "visitante-a-{$i}@example.com",
                'matter_type' => 'datos',
                'consent' => '1',
            ])->assertStatus(302);
        }

        $this->withServerVariables([
            'REMOTE_ADDR' => '10.0.0.5',
            'HTTP_X_FORWARDED_FOR' => '172.64.10.1',
            'HTTP_CF_CONNECTING_IP' => '203.0.113.7',
        ])->post('/contacto', [
            'first_name' => 'Visitante A',
            'email' => 'visitante-a-6@example.com',
            'matter_type' => 'datos',
            'consent' => '1',
        ])->assertStatus(429);

        $this->withServerVariables([
            'REMOTE_ADDR' => '10.0.0.5',
            'HTTP_X_FORWARDED_FOR' => '172.64.10.1',
            'HTTP_CF_CONNECTING_IP' => '203.0.113.8',
        ])->post('/contacto', [
            'first_name' => 'Visitante B',
            'email' => 'visitante-b@example.com',
            'matter_type' => 'datos',
            'consent' => '1',
        ])->assertStatus(302);
    }

    public function test_lead_stores_real_visitor_ip_from_cf_connecting_ip(): void
    {
        Http::fake();

        $this->withServerVariables([
            'REMOTE_ADDR' => '10.0.0.5',
            'HTTP_X_FORWARDED_FOR' => '172.64.10.1',
            'HTTP_CF_CONNECTING_IP' => '203.0.113.7',
        ])->post('/contacto', [
            'first_name' => 'Real',
            'email' => 'real@example.com',
            'matter_type' => 'datos',
            'consent' => '1',
        ])->assertStatus(302);

        $this->assertDatabaseHas('leads', [
            'email' => 'real@example.com',
            'ip_address' => '203.0.113.7',
        ]);
    }

    public function test_valid_submission_behind_cloudflare_redirects_to_https_contact_anchor(): void
    {
        Http::fake();

        $response = $this->withServerVariables([
            'REMOTE_ADDR' => '10.0.0.5',
            'HTTP_X_FORWARDED_FOR' => '172.64.10.1',
            'HTTP_CF_CONNECTING_IP' => '203.0.113.7',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_HOST' => 'svaconsultores.com',
            'HTTP_X_FORWARDED_PORT' => '443',
        ])->post('/contacto', [
            'first_name' => 'Https',
            'email' => 'https@example.com',
            'matter_type' => 'datos',
            'consent' => '1',
        ]);

        $response->assertRedirect('https://svaconsultores.com/#contacto');
    }

    public static function invalidRedirectRefererProvider(): array
    {
        return [
            ['https://svaconsultores.com/', 'https://svaconsultores.com/#contacto'],
            ['https://svaconsultores.com/?area=datos', 'https://svaconsultores.com/?area=datos#contacto'],
            ['https://svaconsultores.com/areas/derecho-civil', 'https://svaconsultores.com/areas/derecho-civil#contacto'],
            ['https://svaconsultores.com/#contacto', 'https://svaconsultores.com/#contacto'],
        ];
    }

    #[DataProvider('invalidRedirectRefererProvider')]
    public function test_invalid_submission_preserves_path_and_query_and_avoids_duplicate_fragment(string $referer, string $expected): void
    {
        Http::fake();

        $response = $this->from($referer)->post('/contacto', [
            'first_name' => 'Ana',
            'email' => '',
            'matter_type' => 'datos',
            'consent' => '1',
        ]);

        $response->assertRedirect($expected);
        $response->assertSessionHasErrors(['email']);
    }
}
