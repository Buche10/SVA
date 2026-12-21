<?php

use App\Support\CalculadoraLaboral;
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

    return view('firm.area', [
        'firm' => $content->all(),
        'area' => $area,
        'schema' => $content->areaSchema($area),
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
