<?php

namespace Tests\Feature;

use App\Models\Formulario;
use App\Models\FormularioInvitacion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class FormulariosPrivadosTest extends TestCase
{
    use RefreshDatabase;

    private const CLAVE = 'clave-de-prueba-suficiente';

    private const MISMO = ['Sec-Fetch-Site' => 'same-origin'];

    protected function setUp(): void
    {
        parent::setUp();
        config(['formularios.clave' => self::CLAVE]);
    }

    private function definicion(): array
    {
        return ['titulo' => 'Formulario ficticio', 'intro' => '', 'secciones' => [['titulo' => 'Uno', 'intro' => '', 'preguntas' => [
            ['id' => 'nombre', 'tipo' => 'texto', 'texto' => '¿Qué empresa?', 'ayuda' => '', 'obligatoria' => true],
            ['id' => 'areas', 'tipo' => 'varias', 'texto' => '¿Qué áreas?', 'obligatoria' => true, 'opciones' => ['Compras', 'Ventas'], 'otros' => true],
            ['id' => 'estado', 'tipo' => 'una', 'texto' => '¿En qué estado?', 'obligatoria' => true, 'opciones' => ['En uso', 'Previsto']],
            ['id' => 'nota', 'tipo' => 'texto', 'texto' => 'Comentario', 'obligatoria' => false],
        ]]]];
    }

    private function invitacion(): FormularioInvitacion
    {
        return FormularioInvitacion::crearPara(Formulario::create(['definicion' => $this->definicion()]), 'Empresa ficticia')->refresh();
    }

    private function completas(array $extra = []): array
    {
        return ['version' => 0, 'accion' => 'enviar', 'r' => $extra + [
            'nombre' => "Línea uno\r\nLínea dos",
            'areas' => ['opciones' => ['1', 'otros'], 'otros' => 'Bodega'],
            'estado' => ['opciones' => ['0']],
        ]];
    }

    public function test_only_a_valid_link_opens_the_form(): void
    {
        $i = $this->invitacion();

        $this->get('/formularios/'.$i->token)->assertOk()
            ->assertSee('¿Qué empresa?')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive')
            ->assertHeaderMissing('Set-Cookie');
        $this->assertStringContainsString('no-store', $this->get('/formularios/'.$i->token)->headers->get('Cache-Control'));
        $this->get('/formularios/'.str_repeat('a', 48))->assertNotFound();
        $this->get('/formularios')->assertNotFound();

        $i->forceFill(['anulado_at' => now()])->save();
        $this->get('/formularios/'.$i->token)->assertNotFound();
        $this->post('/formularios/'.$i->token, $this->completas())->assertNotFound();
    }

    public function test_public_pages_do_not_reveal_the_forms(): void
    {
        $this->invitacion();
        foreach (['/', '/sitemap.xml', '/llms.txt'] as $url) {
            $this->assertStringNotContainsString('/formularios', $this->get($url)->getContent());
        }
        $this->assertStringNotContainsString('/formularios', file_get_contents(public_path('robots.txt')));
    }

    public function test_draft_is_saved_and_shown_again(): void
    {
        $i = $this->invitacion();
        $this->post('/formularios/'.$i->token, ['version' => 0, 'accion' => 'guardar', 'r' => ['nombre' => 'Avance', 'ajeno' => 'x', 'areas' => ['opciones' => ['9']]]])
            ->assertStatus(303);

        $i->refresh();
        $this->assertSame(['nombre' => 'Avance'], $i->respuestas);
        $this->assertNull($i->enviado_at);
        $this->get('/formularios/'.$i->token)->assertSee('Avance');
    }

    public function test_incomplete_submission_keeps_the_draft(): void
    {
        $i = $this->invitacion();
        $this->post('/formularios/'.$i->token, ['version' => 0, 'accion' => 'enviar', 'r' => ['nombre' => 'Parcial']])
            ->assertStatus(422)->assertSee('todavía no se envió')->assertSee('Parcial');
        $this->assertNull($i->refresh()->enviado_at);
        $this->assertSame('Parcial', $i->respuestas['nombre']);
    }

    public function test_other_without_text_is_rejected(): void
    {
        $i = $this->invitacion();
        $this->post('/formularios/'.$i->token, $this->completas(['areas' => ['opciones' => ['otros']]]))
            ->assertStatus(422)->assertSee('escriba cuál');
        $this->assertNull($i->refresh()->enviado_at);
    }

    public function test_complete_submission_is_encrypted_and_locked(): void
    {
        $i = $this->invitacion();
        $this->post('/formularios/'.$i->token, $this->completas())->assertStatus(303);

        $i->refresh();
        $this->assertNotNull($i->enviado_at);
        $this->assertSame("Línea uno\nLínea dos", $i->respuestas['nombre']);
        $this->assertSame(['opciones' => [1], 'otros' => 'Bodega'], $i->respuestas['areas']);

        $crudo = json_encode([DB::table('formularios')->get(), DB::table('formulario_invitaciones')->get()], JSON_UNESCAPED_UNICODE);
        foreach (['Bodega', 'Línea', 'Empresa ficticia', 'Formulario ficticio', $i->token] as $secreto) {
            $this->assertStringNotContainsString($secreto, $crudo);
        }

        $this->get('/formularios/'.$i->token)->assertSee('Gracias por sus respuestas')->assertDontSee('Bodega');
        $this->post('/formularios/'.$i->token, ['version' => 1, 'accion' => 'guardar', 'r' => []])->assertStatus(303);
        $this->assertSame('Bodega', $i->refresh()->respuestas['areas']['otros']);
    }

    public function test_stale_version_does_not_overwrite_another_person(): void
    {
        $i = $this->invitacion();
        $this->post('/formularios/'.$i->token, ['version' => 0, 'accion' => 'guardar', 'r' => ['nombre' => 'Primera']]);
        $this->post('/formularios/'.$i->token, ['version' => 0, 'accion' => 'guardar', 'r' => ['nombre' => 'Segunda']])
            ->assertStatus(409)->assertSee('Segunda');
        $this->assertSame('Primera', $i->refresh()->respuestas['nombre']);
    }

    public function test_panel_requires_the_key(): void
    {
        $this->get('/gestion-formularios')->assertStatus(401)->assertHeader('WWW-Authenticate');
        $this->withBasicAuth('sva', 'otra')->get('/gestion-formularios')->assertStatus(401);
        $this->withBasicAuth('sva', self::CLAVE)->get('/gestion-formularios')->assertOk();

        config(['formularios.clave' => null]);
        $this->withBasicAuth('sva', '')->get('/gestion-formularios')->assertNotFound();
        config(['formularios.clave' => 'corta']);
        $this->withBasicAuth('sva', 'corta')->get('/gestion-formularios')->assertNotFound();
    }

    public function test_panel_blocks_after_repeated_failures(): void
    {
        for ($n = 0; $n < 10; $n++) {
            $this->withBasicAuth('sva', 'mala')->get('/gestion-formularios')->assertStatus(401);
        }
        $this->withBasicAuth('sva', self::CLAVE)->get('/gestion-formularios')->assertStatus(429);
    }

    public function test_panel_rejects_posts_from_other_sites(): void
    {
        $f = $this->invitacion()->formulario;
        $url = "/gestion-formularios/{$f->id}/eliminar";
        $this->withBasicAuth('sva', self::CLAVE);
        $this->post($url, ['confirmar' => 'ELIMINAR'])->assertForbidden();
        $this->post($url, ['confirmar' => 'ELIMINAR'], ['Sec-Fetch-Site' => 'cross-site'])->assertForbidden();
        $this->post($url, ['confirmar' => 'ELIMINAR'], ['Origin' => 'https://otro.test'])->assertForbidden();
        $this->assertSame(1, Formulario::count());
        $this->post($url, ['confirmar' => 'no'], self::MISMO)->assertStatus(422);
        $this->post($url, ['confirmar' => 'ELIMINAR'], self::MISMO)->assertStatus(303);
        $this->assertSame(0, FormularioInvitacion::count());
    }

    public function test_panel_loads_a_form_and_manages_links(): void
    {
        $this->withBasicAuth('sva', self::CLAVE);
        $archivo = fn (string $c) => ['archivo' => UploadedFile::fake()->createWithContent('f.json', $c)];

        $this->post('/gestion-formularios', $archivo('{mal'), self::MISMO)->assertStatus(422)->assertSee('JSON válido');
        $this->post('/gestion-formularios', $archivo('{"titulo":"x"}'), self::MISMO)->assertStatus(422);
        $this->post('/gestion-formularios', $archivo(json_encode($this->definicion())), self::MISMO)->assertStatus(303);

        $f = Formulario::sole();
        $this->post("/gestion-formularios/{$f->id}/invitar", ['etiqueta' => '=Empresa <b>'], self::MISMO)->assertStatus(303);
        $i = FormularioInvitacion::sole();
        $this->get("/gestion-formularios/{$f->id}")->assertSee($i->token)->assertSee('=Empresa <b>');

        $this->post('/formularios/'.$i->token, $this->completas());
        $this->get("/gestion-formularios/enlaces/{$i->id}")->assertSee('Otros: Bodega')->assertSee('Sin respuesta');

        $csv = $this->get("/gestion-formularios/{$f->id}/csv")->assertOk()->getContent();
        $this->assertStringContainsString("'=Empresa <b>", $csv);
        $this->assertStringContainsString('Ventas | Otros: Bodega', $csv);

        $this->post("/gestion-formularios/enlaces/{$i->id}", ['accion' => 'reabrir'], self::MISMO)->assertStatus(303);
        $this->get('/formularios/'.$i->token)->assertSee('Bodega');
        $this->post("/gestion-formularios/enlaces/{$i->id}", ['accion' => 'anular'], self::MISMO);
        $this->get('/formularios/'.$i->token)->assertNotFound();
    }
}
