# Brief 05 (corrección): limpieza de Breeze e Inertia y observaciones de la auditoría del brief 01

> Fecha: 2026-12-18 · Repo: `C:\laragon\www\santamaria-velasco`, rama `docs/briefs-01-03` (cambios del brief 01 aún sin commit). Alrededor de medio día. Corrige lo que encontró la auditoría del brief 01: no hubo hallazgos CRITICAL ni HIGH; aquí van los MEDIUM y LOW.

## Contexto

Este sitio es de **Santamaría Velasco & Asociados**, la firma de abogados, con marca propia (no Ualdo). Con el brief 01 el sitio público pasó de Inertia y Vue a Blade renderizado en el servidor y sin JavaScript:
- `routes/web.php` solo tiene `GET /`, `GET /sitemap.xml` y `POST /contacto` (throttle `5,1`).
- `vite.config.js` solo compila `resources/css/app.css`.
- `bootstrap/app.php` ya no registra `HandleInertiaRequests` y el middleware fue borrado.
- Los 45 tests pasan y `npm run build` termina sin errores.

La auditoría encontró:
1. **Código y dependencias de Breeze e Inertia que ya nada usa** (MEDIUM). `routes/auth.php` no se carga desde ningún sitio, pero sus controladores siguen en el repo. Si alguien vuelve a cargarlo, reaparecen el registro y el login públicos.
2. **Datos personales en el log** (LOW): `app/Http/Controllers/ContactController.php:73` registra `$e->getMessage()`. Si el CRM responde 4xx o 5xx, ese mensaje incluye parte del cuerpo de la respuesta, que puede repetir el correo o el teléfono del cliente.
3. **Límite de envíos solo por minuto e IP** (LOW): con `throttle:5,1` una sola IP puede crear unas 7.200 consultas al día, y cada una se reenvía al CRM.
4. **Variables del CRM sin documentar** (LOW): `UALDO_LEADS_URL` y `UALDO_LEADS_SECRET` (`config/services.php:44-45`) no están en `.env.example`. Si faltan, el reenvío se omite sin avisar.
5. **Enlaces sin barra** (LOW): `url('/')` genera `https://legal.ualdocorp.com?area=datos#contacto`, que no coincide con la canónica `https://legal.ualdocorp.com/`.
6. **Logo provisional** (LOW): `public/branding/sv-logo.svg` usa un `<text>` con Cormorant Garamond. Dentro de un `<img>` las fuentes web no se cargan, así que se ve en Georgia. Además usa el dorado antiguo `#c8ad82`, que ya no es un color de la marca.
7. **Nombre partido en el teléfono** (LOW): a 375 px la cabecera muestra "Santamaría Velasco &" en una línea y "Asociados" en otra.

Lee primero: `routes/web.php`, `bootstrap/app.php`, `app/Http/Controllers/ContactController.php`, `app/Providers/AppServiceProvider.php`, `resources/views/firm/partials/header.blade.php`, `Dockerfile`, `composer.json`, `package.json`, `tests/Feature/ContactTest.php`.

## Objetivo

En el repo no queda código ni dependencias de Breeze, Inertia, Vue ni Ziggy. El log de errores del CRM no guarda datos personales. El formulario tiene límites diarios. Las variables del CRM están documentadas, los enlaces internos llevan barra, el logo se ve igual en todos los navegadores y el nombre de la firma no se parte en el teléfono. Todo sigue en verde.

## Requerimientos

### 1. Quitar Breeze, Inertia, Vue y Ziggy
Borra:
- `routes/auth.php`
- `app/Http/Controllers/Auth/` (los 9 controladores) y `app/Http/Controllers/ProfileController.php`
- `app/Http/Requests/Auth/LoginRequest.php` (y la carpeta `Auth/` si queda vacía) y `app/Http/Requests/ProfileUpdateRequest.php`
- `resources/js/app.js`, `resources/js/bootstrap.js` y la carpeta `resources/js/` si queda vacía
- `jsconfig.json`

Dependencias:
- `composer remove inertiajs/inertia-laravel tightenco/ziggy` y `composer remove --dev laravel/breeze`.
- `npm uninstall @inertiajs/vue3 @vitejs/plugin-vue vue axios`.
- **No** toques `@tailwindcss/vite`, `tailwindcss`, `@tailwindcss/forms`, `postcss`, `autoprefixer`, `laravel-vite-plugin` ni `vite`.

`Dockerfile`:
- En la etapa `assets`, quita `jsconfig.json` del `COPY vite.config.js tailwind.config.js postcss.config.js jsconfig.json ./`.
- Cambia el comentario de las líneas 34-35 para que diga solo que Tailwind escanea las vistas de paginación de Laravel dentro de `vendor/`. **Mantén** el `COPY --from=vendor /app/vendor ./vendor`, porque `tailwind.config.js` lo necesita.

Mantén `app/Models/User.php`, sus migraciones y `laravel/sanctum`. No forman parte de esta limpieza.

Después de borrar, `git grep -n "Inertia\|inertia\|Ziggy\|ziggy\|Breeze\|breeze" -- app bootstrap config routes resources tests Dockerfile vite.config.js package.json composer.json` no debe devolver nada.

### 2. Log del CRM sin datos personales
En `ContactController::forwardToCrm`, cambia el `Log::warning` para que no incluya `$e->getMessage()`:
```php
Log::warning('No se pudo reenviar la consulta al CRM de Ualdo.', [
    'lead_id' => $lead->id,
    'exception' => $e::class,
    'status' => $e instanceof \Illuminate\Http\Client\RequestException ? $e->response->status() : null,
]);
```
Ningún dato del formulario (nombre, correo, teléfono, mensaje) puede llegar al log.

### 3. Límites del formulario
- En `AppServiceProvider::boot`, define un limitador `contacto` con `RateLimiter::for('contacto', ...)` que devuelva:
  - `Limit::perMinute(5)->by($request->ip())`
  - `Limit::perDay(20)->by($request->ip())`
  - solo si el campo `email` viene con texto: `Limit::perDay(5)->by('email:'.mb_strtolower(trim((string) $request->input('email'))))`. El limitador cuenta también los envíos con errores de validación, por eso el margen es de 5 y no de 3: una persona que corrige el formulario un par de veces no debe quedar bloqueada. Sin correo no se aplica este límite (todos los envíos sin correo compartirían la misma clave).
- En `routes/web.php`, cambia `->middleware('throttle:5,1')` por `->middleware('throttle:contacto')`. Actualiza el comentario de esa ruta.
- Al superar un límite la respuesta sigue siendo 429, como hoy.

### 4. Variables del CRM en `.env.example`
Agrega al final, sin valores:
```
UALDO_LEADS_URL=
UALDO_LEADS_SECRET=
```
En `docs/DESPLIEGUE.md` agrega una sección corta "Reenvío al CRM": las dos variables deben estar configuradas en Coolify; si falta alguna, las consultas se guardan en la base local pero no llegan al CRM.

### 5. Enlaces internos con barra
En `hero.blade.php` (líneas 21 y 25), `cta.blade.php:7`, `tools.blade.php:18` y `software.blade.php:36`, cambia `{{ url('/') }}?area=...` por `{{ route('home') }}/?area=...`, o usa un helper Blade que genere `rtrim(url('/'), '/').'/?area=...'`. El `href` final debe quedar `https://legal.ualdocorp.com/?area=datos#contacto`. No cambies los valores de `area`.

### 6. Logo provisional sin depender de fuentes
Mientras la firma no entregue el logo oficial:
- Reemplaza `public/branding/sv-logo.svg` por un monograma "SV" **dibujado con trazados** (`<path>`), sin `<text>` ni fuentes. Bastan dos letras de palo seco o con remates simples, trazadas a mano. No copies los contornos de una fuente con licencia.
- Color `#7d5f41` (`sv-bronce-texto`), sin fondo, `viewBox` ajustado al dibujo, `role="img"` y `aria-label="Santamaría Velasco & Asociados"`.
- Pesa menos de 2 KB.
- Anota en el resumen final que sigue siendo provisional.

### 7. Nombre de la firma en el teléfono
En `resources/views/firm/partials/header.blade.php`, el nombre no puede partirse entre "&" y "Asociados":
- Envuelve "& Asociados" en un `whitespace-nowrap` (o usa `&nbsp;` entre "&" y "Asociados").
- Por debajo de `sm`, oculta la línea "Soluciones legales e informáticas" (`hidden sm:block`) para que el nombre tenga espacio.
- A 375 px el nombre debe ocupar como mucho dos líneas: "Santamaría Velasco" y "& Asociados".

## Restricciones técnicas
- CERO EMOJIS, sin excepción: ni en interfaz, textos, código, comentarios, logs, consola, commits, docs, tests, datos semilla o nombres de archivo. Iconos solo en SVG.
- Marca de la firma (tokens `sv-*` de `tailwind.config.js`). No uses la marca Ualdo.
- No cambies textos, el diseño, el JSON-LD, el sitemap, `llms.txt`, `robots.txt` ni la lógica de IndexNow.
- Seguridad: el formulario mantiene `@csrf`, el señuelo `website` y el reenvío al CRM; el log no guarda datos personales; sin secretos en el código ni en `.env.example`.
- Diseño: funciones de menos de 50 líneas, archivos de menos de 800 líneas, sin anidación de más de 4 niveles, inmutabilidad.
- Sin dependencias nuevas: solo se quitan.
- No toques archivos fuera de los listados.

## Tests (PHPUnit)

`tests/Feature/ContactTest.php` (amplía):
- La sexta petición en un minuto desde la misma IP sigue recibiendo 429.
- El sexto envío del mismo correo en un día recibe 429, aunque cada envío venga de otra IP (usa `withServerVariables(['REMOTE_ADDR' => ...])`).
- El vigésimo primer envío de una misma IP en un día recibe 429 (usa correos distintos y avanza el reloj con `$this->travel(2)->minutes()` entre envíos para no chocar con el límite por minuto).
- Un envío sin correo recibe el error de validación, no un 429, aunque antes haya habido otros envíos sin correo desde otras IP.
- Con `Http::fake()` devolviendo 422 con un cuerpo que contiene el correo del cliente, `Log::spy()` (o `Log::shouldReceive`) confirma que el `warning` no contiene el correo, el teléfono ni el mensaje, y sí `lead_id` y `status = 422`.

`tests/Feature/HomePageTest.php` (amplía):
- Los enlaces con `?area=` del HTML empiezan por `https://legal.ualdocorp.com/?area=` (con `config(['app.url' => 'https://legal.ualdocorp.com'])`).
- `GET /login`, `GET /register` y `GET /profile` responden 404.

`tests/Unit/LogoTest.php` (nuevo): `public/branding/sv-logo.svg` no contiene `<text`, contiene al menos un `<path`, contiene `aria-label` y pesa menos de 2048 bytes.

Todos los tests existentes siguen pasando.

## Verificación final
En este orden, todo en verde:
```bash
composer install
```
```bash
npm ci
```
```bash
php artisan test
```
```bash
npm run build
```
```bash
php artisan route:list
```
(solo deben aparecer `/`, `sitemap.xml`, `contacto`, `up` y las de `storage/`)
```bash
git grep -n "Inertia\|inertia\|Ziggy\|ziggy\|Breeze\|breeze" -- app bootstrap config routes resources tests Dockerfile vite.config.js package.json composer.json
```
(no debe devolver nada)
```bash
git grep --untracked -I -nP "[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]" -- app config resources routes public tests docs
```
(no debe devolver nada)
```bash
docker build -t sv-check .
```
(la imagen se construye sin `jsconfig.json`)

Revisión visual a 375 y 1440 px: logo visible en bronce y nombre de la firma en dos líneas como máximo en el teléfono.

## Criterios de aceptación
- [ ] Sin controladores, rutas, requests, JavaScript ni dependencias de Breeze, Inertia, Vue o Ziggy; `/login`, `/register` y `/profile` dan 404.
- [ ] El `Dockerfile` construye sin `jsconfig.json` y sin el comentario de Ziggy.
- [ ] El log del CRM solo guarda `lead_id`, la clase de la excepción y el código HTTP.
- [ ] Límite `contacto`: 5 por minuto y 20 por día por IP, y 5 por día por correo (solo cuando hay correo).
- [ ] `UALDO_LEADS_URL` y `UALDO_LEADS_SECRET` en `.env.example` y explicadas en `docs/DESPLIEGUE.md`.
- [ ] Todos los enlaces con `?area=` llevan la barra antes del `?`.
- [ ] Logo provisional con trazados, en `#7d5f41`, sin `<text>`, de menos de 2 KB.
- [ ] Nombre de la firma sin partir entre "&" y "Asociados" a 375 px.
- [ ] Todos los tests pasan; build sin errores; cero emojis; ninguna dependencia nueva.

## Pendiente (no es parte de este brief)
- Logo oficial de la firma: cuando llegue, reemplaza el provisional.
- Confirmación de `updated_at` por la firma, `indexnow:ping` en Coolify, alta en Bing Webmaster Tools y revisión de Cloudflare (pasos manuales del brief 01).
