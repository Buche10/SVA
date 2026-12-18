# Brief 06 (corrección): franja del equipo, página 404, estilo y observaciones de la auditoría de los briefs 01 a 05

> Fecha: 2026-12-18 · Repo: `C:\laragon\www\santamaria-velasco`, rama `docs/briefs-01-03` (briefs 01 a 05 construidos, sin commit). Alrededor de 2 a 3 horas. Corrige lo que encontró la auditoría conjunta: no hubo hallazgos CRITICAL ni HIGH; aquí van uno MEDIUM y cuatro LOW.

## Contexto

Este sitio es de **Santamaría Velasco & Asociados**, la firma de abogados, con marca propia (no Ualdo). Es Laravel 12 con Blade renderizado en el servidor y sin JavaScript. Tailwind 3 tiene los tokens de la firma en `tailwind.config.js`:

| Token | Valor |
|---|---|
| `sv-navy-800` / `sv-navy-900` | #1e2b45 / #141d33 |
| `sv-fondo` | #f7f5f1 |
| `sv-bronce` | #b49372 (solo fondos) |
| `sv-bronce-texto` | #7d5f41 |
| `sv-tinta-suave` | #5b6474 |
| `sv-filete` | #dcd6cc |

Esquinas `rounded-boton` (2 px) y `rounded-tarjeta` (4 px). Tipografía Source Sans 3, y Cormorant Garamond solo para el nombre de la firma y las citas. Trato de usted. El texto sobre `sv-bronce` va siempre en marino.

Hoy pasan los 64 tests, `npm run build` termina sin errores y no hay emojis. La auditoría encontró:
1. **La franja bronce del equipo no se ve** (MEDIUM). En `resources/views/firm/partials/team.blade.php:14-17`, la foto ocupa todo el cuadro (`h-full w-full object-cover`) y tapa la franja `bg-sv-bronce` que debería asomar en la mitad inferior. No se cumple el punto 2.4 del brief 03.
2. **El lint falla** (LOW): `./vendor/bin/pint --dirty --test` marca 10 archivos con problemas de formato (`concat_space`, `not_operator_with_successor_space`, `ordered_imports`, etc.).
3. **Una función demasiado larga** (LOW): `FirmContent::legalServiceNode` (`app/Support/FirmContent.php:314`) mide 63 líneas y la regla es menos de 50.
4. **La página 404 es la de Laravel** (LOW). Con las URL `/areas/{slug}`, un enlace mal escrito muestra "404 NOT FOUND" sin la marca ni un camino de vuelta.
5. **`llms.txt` tutea** (LOW): la línea 26 dice "Agenda una consulta desde el formulario del sitio.".

Lee primero: `resources/views/firm/partials/team.blade.php`, `resources/views/layouts/firm.blade.php`, `resources/views/firm/partials/header.blade.php`, `app/Support/FirmContent.php`, `public/llms.txt`, `tests/Unit/FirmContentTest.php`, `tests/Feature/HomePageTest.php`.

## Objetivo

La franja bronce del equipo se ve detrás de la mitad inferior de cada foto. Pint pasa sin cambios pendientes. Ninguna función de `FirmContent` llega a 50 líneas y el JSON-LD sale idéntico. Una URL inexistente muestra una página 404 con la marca y enlaces de vuelta, sin indexarse. `llms.txt` está en usted.

## Requerimientos

### 1. Franja bronce del equipo (`team.blade.php`)
- El contenedor de la foto pasa a ser un marco con margen: `relative bg-sv-fondo px-6 pt-6` (sin `aspect-square` ni `overflow-hidden` en el marco).
- Dentro, la franja queda igual (`absolute inset-x-0 bottom-0 h-1/2 bg-sv-bronce`), detrás de la foto.
- La foto: `relative z-10 block aspect-square w-full object-cover object-center rounded-tarjeta`, con el mismo `alt`.
- Resultado: la foto queda cuadrada y centrada, y la franja bronce asoma 24 px a cada lado en su mitad inferior, sin espacio debajo de la foto.
- No cambies los textos ni el resto de la tarjeta.

### 2. Lint
- Ejecuta `./vendor/bin/pint --dirty` (solo los archivos con cambios sin commit). No ejecutes Pint sobre todo el repo.
- Ejecuta la suite completa después. Pint solo cambia formato; si algún test falla, revierte ese archivo y avisa en el resumen.

### 3. `FirmContent::legalServiceNode` en partes
Divide la función sin cambiar su salida:
- `private const KNOWS_ABOUT = [...]`: la lista actual de `knowsAbout`, en el mismo orden.
- `private function postalAddress(): array`: el bloque `address`.
- `private function offerCatalog(array $firm): array`: el `OfferCatalog` con las áreas y el servicio de software.
- `private function founders(array $team): array`: el arreglo `founder`.
- `legalServiceNode` arma el nodo con esas piezas y debe quedar en menos de 40 líneas.

Antes de tocar el código, agrega a `tests/Unit/FirmContentTest.php` un test que guarde `json_encode((new FirmContent)->schema())` con la configuración actual y compare la salida después del cambio. Hazlo con un valor esperado escrito en el test, o con un archivo en `tests/fixtures/schema-home.json` creado antes del refactor. El JSON debe ser idéntico, byte a byte.

### 4. Página 404 con la marca
- Crea `resources/views/errors/404.blade.php`. **No** uses `layouts.firm`: ese layout necesita `$firm` y `$schema`, y una página de error no debe llevar JSON-LD ni URL canónica.
- HTML propio y mínimo:
  - `lang="es"`, `<title>Página no encontrada | Santamaría Velasco & Asociados</title>`, `<meta name="robots" content="noindex">`.
  - La misma hoja de fuentes de bunny.net que `layouts/firm.blade.php` y `@vite(['resources/css/app.css'])`.
  - Fondo `sv-fondo`; arriba, el logo (`/branding/sv-logo.svg`) y el nombre de la firma como en la cabecera, enlazados a la home.
  - Título en Source Sans 3 800: "No encontramos esta página".
  - Texto en `sv-tinta-suave`: "Es posible que la dirección esté mal escrita o que la página ya no exista."
  - Tres enlaces: "Ir al inicio" (botón `sv-bronce` con texto marino, a `route('home')`), "Ver las áreas de práctica" (a `route('home')` + `#areas`) y "Agendar una consulta" (a `route('home')` + `#contacto`).
  - Sin JavaScript, sin emojis, todo texto con `{{ }}`.
- La respuesta mantiene el código 404.

### 5. `llms.txt` en usted
En `public/llms.txt`, línea 26, cambia "Agenda una consulta desde el formulario del sitio." por "Agende una consulta desde el formulario del sitio.". No cambies nada más del archivo ni `updated_at`: es un cambio de redacción, no de contenido de la firma.

## Restricciones técnicas
- CERO EMOJIS, sin excepción: ni en interfaz, textos, código, comentarios, logs, consola, commits, docs, tests, datos semilla o nombres de archivo. Iconos solo en SVG.
- Marca de la firma con los tokens de la tabla. No uses la marca Ualdo. Ningún texto blanco sobre `sv-bronce` ni `sv-bronce` como color de texto sobre fondo claro.
- No cambies textos jurídicos, el JSON-LD (salvo la reorganización interna del punto 3, con salida idéntica), el sitemap, `robots.txt`, IndexNow ni el formulario.
- Diseño: funciones de menos de 50 líneas, archivos de menos de 800 líneas, sin anidación de más de 4 niveles, inmutabilidad.
- Sin JavaScript y sin dependencias nuevas.
- No toques archivos fuera de los listados.

## Tests (PHPUnit)

`tests/Unit/FirmContentTest.php` (amplía): el test de salida idéntica del JSON-LD del punto 3.

`tests/Feature/HomePageTest.php` (amplía):
- El HTML de la sección `#equipo` contiene el marco `px-6 pt-6`, la franja `bg-sv-bronce` y cada foto con `aspect-square` y `rounded-tarjeta`.

`tests/Feature/NotFoundPageTest.php` (nuevo):
- `GET /areas/no-existe` y `GET /pagina-inexistente` responden 404.
- La respuesta contiene "No encontramos esta página", `<meta name="robots" content="noindex">` y los tres enlaces (inicio, `#areas`, `#contacto`).
- No contiene `application/ld+json` ni `rel="canonical"`.

`tests/Feature/LlmsTxtTest.php` (amplía): `llms.txt` contiene "Agende una consulta" y no contiene "Agenda una consulta".

Todos los tests existentes siguen pasando.

## Verificación final
En este orden, todo en verde:
```bash
./vendor/bin/pint --dirty --test
```
(sin archivos pendientes)
```bash
php artisan test
```
```bash
npm run build
```
```bash
git grep --untracked -I -nP "[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]" -- app config resources routes public tests docs
```
(no debe devolver nada)

Revisión visual a 375 y 1440 px:
- En `/#equipo`, la franja bronce se ve a los lados de la mitad inferior de cada foto.
- `/areas/no-existe` muestra la página 404 con la marca, sin desborde horizontal.

## Criterios de aceptación
- [ ] La franja bronce del equipo es visible y las fotos siguen cuadradas, centradas y con su `alt`.
- [ ] `pint --dirty --test` sin archivos pendientes.
- [ ] `legalServiceNode` con menos de 40 líneas; ninguna función de `FirmContent` llega a 50; JSON-LD idéntico byte a byte.
- [ ] Página 404 con la marca, `noindex`, sin JSON-LD ni canónica, con los tres enlaces y código 404.
- [ ] `llms.txt` en usted.
- [ ] Todos los tests pasan; build sin errores; cero emojis; sin dependencias nuevas.

## Pendiente (no es parte de este brief)
- Logo oficial de la firma, que reemplaza al provisional.
- Aprobaciones y datos de la firma: `updated_at`, textos en usted, áreas nuevas, software (quién lo presta), autorizaciones y logos de clientes, foto de la portada.
- Pasos manuales: `indexnow:ping` en Coolify, Bing Webmaster Tools y revisión de Cloudflare.
- Antes del commit: renombrar la rama `docs/briefs-01-03`, que ya contiene los briefs 01 a 05 construidos (por ejemplo, `feat/sitio-blade-opcion-b`).
