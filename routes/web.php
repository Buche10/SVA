<?php

use App\Http\Controllers\ContactController;
use App\Support\FirmContent;
use App\Support\Sitemap;
use Illuminate\Support\Facades\Route;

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

Route::get('/sitemap.xml', function () {
    return response(Sitemap::xml(), 200, [
        'Content-Type' => 'application/xml; charset=UTF-8',
    ]);
})->name('sitemap');

// Captación de consultas. PÚBLICA y de escritura: limitador `contacto` (por minuto,
// por día/IP y por correo) + honeypot en el controlador frenan bots sin molestar
// a un humano que corrige y reenvía.
Route::post('/contacto', [ContactController::class, 'store'])
    ->middleware('throttle:contacto')
    ->name('contacto.store');
