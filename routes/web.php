<?php

use App\Http\Controllers\FormularioController;
use App\Http\Controllers\GestionFormulariosController;
use App\Http\Controllers\VotacionController;
use App\Http\Middleware\ClaveGestion;
use App\Http\Middleware\PaginaPrivada;
use App\Support\CalculadoraLaboral;
use App\Support\Contenido;
use App\Support\FirmContent;
use App\Support\Sitemap;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;

// Sitio institucional público de Santamaría Velasco & Asociados (Blade SSR).
Route::get('/', function (FirmContent $content) {
    return view('firm.home', [
        'firm' => $content->all(),
        'schema' => $content->schema(),
    ]);
})->name('home');

Route::get('/areas/{urlSlug}', function (string $urlSlug, FirmContent $content) {
    $area = $content->area($urlSlug);
    if ($area === null) {
        abort(404);
    }

    $detalle = app(Contenido::class)->area($urlSlug);

    return view('firm.area', [
        'firm' => $content->all(),
        'area' => $area,
        'detalle' => $detalle,
        'schema' => $content->areaSchema($area, $detalle),
    ]);
})->where('urlSlug', '[a-z0-9-]+')->name('areas.show');

Route::get('/equipo/{slug}', function (string $slug, FirmContent $content) {
    $member = $content->member($slug);
    if ($member === null) {
        abort(404);
    }

    return view('firm.member', [
        'firm' => $content->all(),
        'member' => $member,
        'schema' => $content->memberSchema($member),
    ]);
})->where('slug', '[a-z0-9-]+')->name('team.show');

Route::get('/observatorio', function (FirmContent $content, Contenido $contenido) {
    $guias = $contenido->guias();
    abort_if($guias === [], 404);

    return view('firm.observatory.index', [
        'firm' => $content->all(),
        'guias' => $guias,
        'schema' => $content->pageSchema('observatorio', 'Observatorio LOPDP', 'CollectionPage'),
    ]);
})->name('observatory');

Route::get('/observatorio/{slug}', function (string $slug, FirmContent $content, Contenido $contenido) {
    $guia = $contenido->guia($slug);
    abort_if($guia === null, 404);

    $firm = $content->all();
    $siteUrl = rtrim((string) config('app.url'), '/').'/';
    $url = $siteUrl.'observatorio/'.$slug;
    $schema = $content->pageSchema('observatorio/'.$slug, $guia['titulo']);
    $schema['@graph'][0]['@type'] = 'WebPage';
    $schema['@graph'][1]['itemListElement'] = [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => $siteUrl],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Observatorio LOPDP', 'item' => $siteUrl.'observatorio'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $guia['titulo'], 'item' => $url],
    ];
    $schema['@graph'][] = $content->articleNode($firm, $siteUrl, $url, $guia['titulo'], $guia['resumen'], $guia['autor'], $guia['fecha'], $guia['palabras']);

    return view('firm.observatory.show', [
        'firm' => $firm,
        'guia' => $guia,
        'otras' => array_values(array_filter($contenido->guias(), fn (array $g) => $g['slug'] !== $slug)),
        'schema' => $schema,
    ]);
})->where('slug', '[a-z0-9-]+')->name('observatory.show');

Route::get('/glosario', function (FirmContent $content, Contenido $contenido) {
    $terminos = $contenido->glosario();
    abort_if($terminos === [], 404);

    $siteUrl = rtrim((string) config('app.url'), '/').'/';
    $schema = $content->pageSchema('glosario', 'Glosario jurídico de Ecuador', 'CollectionPage');
    $schema['@graph'][] = [
        '@type' => 'DefinedTermSet',
        '@id' => $siteUrl.'glosario#conjunto',
        'name' => 'Glosario jurídico de Ecuador',
        'url' => $siteUrl.'glosario',
        'inLanguage' => 'es-EC',
        'hasDefinedTerm' => array_map(fn (array $t) => ['@id' => $siteUrl.'glosario/'.$t['slug'].'#termino'], $terminos),
    ];

    return view('firm.glossary.index', [
        'firm' => $content->all(),
        'terminos' => $terminos,
        'schema' => $schema,
    ]);
})->name('glossary');

Route::get('/glosario/{slug}', function (string $slug, FirmContent $content, Contenido $contenido) {
    $termino = $contenido->termino($slug);
    abort_if($termino === null, 404);

    $siteUrl = rtrim((string) config('app.url'), '/').'/';
    $url = $siteUrl.'glosario/'.$slug;
    $schema = $content->pageSchema('glosario/'.$slug, $termino['termino']);
    $schema['@graph'][1]['itemListElement'] = [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => $siteUrl],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Glosario', 'item' => $siteUrl.'glosario'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $termino['termino'], 'item' => $url],
    ];
    $schema['@graph'][] = array_filter([
        '@type' => 'DefinedTerm',
        '@id' => $url.'#termino',
        'name' => $termino['termino'],
        'alternateName' => $termino['nombre'] ?? null,
        'description' => $termino['resumen'],
        'url' => $url,
        'inDefinedTermSet' => ['@id' => $siteUrl.'glosario#conjunto'],
    ]);

    $relacionados = array_values(array_filter(array_map(
        fn (string $s) => $contenido->termino($s),
        $termino['relacionados'] ?? []
    )));

    return view('firm.glossary.show', [
        'firm' => $content->all(),
        'termino' => $termino,
        'relacionados' => $relacionados,
        'schema' => $schema,
    ]);
})->where('slug', '[a-z0-9-]+')->name('glossary.show');

Route::get('/privacidad', fn (FirmContent $content) => view('firm.legal.privacy', [
    'firm' => $content->all(),
    'schema' => $content->pageSchema('privacidad', 'Política de privacidad'),
]))->name('privacy');

Route::get('/cookies', fn (FirmContent $content) => view('firm.legal.cookies', [
    'firm' => $content->all(),
    'schema' => $content->pageSchema('cookies', 'Política de cookies'),
]))->name('cookies');

// Calculadora laboral: calcula en el servidor y no guarda nada. Se usa POST para que
// el sueldo y las fechas no queden en la URL ni en los registros de acceso.
$calculadora = function (Request $request, FirmContent $content) {
    $resultado = null;
    $errores = [];
    $datos = [];

    if ($request->isMethod('post')) {
        // Sin sesión no hay redirección con errores: se validan aquí y se muestran en la misma respuesta.
        $validator = Validator::make($request->all(), [
            'ingreso' => ['required', 'date_format:Y-m-d', 'after_or_equal:1960-01-01'],
            'salida' => ['required', 'date_format:Y-m-d', 'after_or_equal:ingreso', 'before_or_equal:'.now()->addYear()->toDateString()],
            'sueldo' => ['required', 'numeric', 'min:1', 'max:100000'],
            'motivo' => ['required', 'in:'.implode(',', array_keys(CalculadoraLaboral::MOTIVOS))],
            'region' => ['required', 'in:'.implode(',', array_keys(CalculadoraLaboral::REGIONES))],
            'decimo_tercero_mensual' => ['nullable', 'in:1'],
            'decimo_cuarto_mensual' => ['nullable', 'in:1'],
        ], [
            'required' => 'Falta completar: :attribute.',
            'date_format' => 'La :attribute no es una fecha válida.',
            'ingreso.after_or_equal' => 'Revise la fecha de ingreso.',
            'salida.after_or_equal' => 'La fecha de salida no puede ser anterior a la de ingreso.',
            'salida.before_or_equal' => 'Revise la fecha de salida.',
            'numeric' => 'El :attribute debe ser un número.',
            'min' => 'El :attribute debe ser mayor a cero.',
            'max' => 'Revise el valor del :attribute.',
            'in' => 'Elija una opción válida en :attribute.',
        ], [
            'ingreso' => 'fecha de ingreso',
            'salida' => 'fecha de salida',
            'sueldo' => 'último sueldo',
            'motivo' => 'motivo de salida',
            'region' => 'región',
            'decimo_tercero_mensual' => 'décimo tercero',
            'decimo_cuarto_mensual' => 'décimo cuarto',
        ]);

        $datos = $request->only(['ingreso', 'salida', 'sueldo', 'motivo', 'region', 'decimo_tercero_mensual', 'decimo_cuarto_mensual']);
    }

    if ($request->isMethod('post') && $validator->fails()) {
        $errores = $validator->errors()->all();
    } elseif ($request->isMethod('post')) {
        $resultado = CalculadoraLaboral::fromConfig()->calcular(
            new DateTimeImmutable($datos['ingreso']),
            new DateTimeImmutable($datos['salida']),
            (float) $datos['sueldo'],
            $datos['motivo'],
            $datos['region'],
            ! empty($datos['decimo_tercero_mensual']),
            ! empty($datos['decimo_cuarto_mensual']),
        );
    }

    return response()->view('firm.tools.labor-calculator', [
        'firm' => $content->all(),
        'schema' => $content->pageSchema('calculadora-laboral', 'Calculadora de liquidación laboral en Ecuador', 'WebApplication'),
        'datos' => $datos,
        'resultado' => $resultado,
        'errores' => $errores,
    ], $errores === [] ? 200 : 422)->header('Cache-Control', $request->isMethod('post') ? 'no-store' : 'public, max-age=300');
};

Route::get('/calculadora-laboral', $calculadora)->name('labor-calculator');
Route::post('/calculadora-laboral', $calculadora)->middleware('throttle:30,1');

Route::get('/sitemap.xml', function () {
    return response(Sitemap::xml(), 200, [
        'Content-Type' => 'application/xml; charset=UTF-8',
    ]);
})->name('sitemap');

// Página privada con el contenido cifrado: sin la clave del enlace no se puede leer. No va en el menú ni en el sitemap.
Route::get('/regalo', fn () => view('privado.regalo', [
    'archivo' => '/privado/contenido.bin?v='.substr((string) md5_file(public_path('privado/contenido.bin')), 0, 12),
]))->middleware(PaginaPrivada::class)->name('regalo');

// Votación en vivo: la sala se abre con una clave y la gente entra con el código o el QR. No va en el menú ni en el sitemap.
Route::middleware(PaginaPrivada::class)->prefix('votar')->name('votar.')->controller(VotacionController::class)->group(function () {
    Route::post('/sala', 'crear')->middleware('throttle:20,1,votar-sala')->name('crear');
    Route::get('/{codigo?}', 'pagina')->where('codigo', '[A-Za-z0-9]{6}')->name('pagina');
    Route::where(['codigo' => '[A-Za-z0-9]{6}'])->group(function () {
        // El límite es amplio porque en una reunión todos salen por la misma IP.
        Route::post('/{codigo}/entrar', 'entrar')->middleware('throttle:120,1,votar-entrar')->name('entrar');
        Route::get('/{codigo}/estado', 'estado')->name('estado');
        Route::post('/{codigo}/voto', 'votar')->name('voto');
        Route::post('/{codigo}/control', 'controlar')->name('control');
        Route::delete('/{codigo}', 'borrar')->name('borrar');
    });
});

// Formularios privados: solo se abren con un enlace de invitación. No van en el menú ni en el sitemap.
Route::middleware([PaginaPrivada::class, 'throttle:60,1'])->group(function () {
    Route::get('/formularios/{token}', [FormularioController::class, 'ver'])->where('token', '[A-Za-z0-9]{48}')->name('formulario');
    Route::post('/formularios/{token}', [FormularioController::class, 'guardar'])->where('token', '[A-Za-z0-9]{48}');
});

Route::middleware([PaginaPrivada::class, ClaveGestion::class])
    ->prefix('gestion-formularios')->name('gestion.')->controller(GestionFormulariosController::class)
    ->group(function () {
        Route::get('/', 'inicio')->name('inicio');
        Route::post('/', 'crear');
        Route::get('/{formulario}', 'formulario')->whereNumber('formulario')->name('formulario');
        Route::get('/{formulario}/csv', 'csv')->whereNumber('formulario')->name('csv');
        Route::post('/{formulario}/invitar', 'invitar')->whereNumber('formulario')->name('invitar');
        Route::post('/{formulario}/eliminar', 'eliminar')->whereNumber('formulario')->name('eliminar');
        Route::get('/enlaces/{invitacion}', 'respuestas')->whereNumber('invitacion')->name('respuestas');
        Route::post('/enlaces/{invitacion}', 'cambiar')->whereNumber('invitacion')->name('cambiar');
    });
