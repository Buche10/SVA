# Brief 02: Una página por área de práctica

> Fecha: 2026-10-26 · Repo: `C:\laragon\www\santamaria-velasco`. **Requiere el brief 01 terminado** (Blade, `config/firm.php`, `FirmContent`, sitemap dinámico). Alrededor de 1 día de código, más la revisión jurídica de los textos.

> **Actualización 2026-12-18.** Este brief se construye **después de los briefs 03 y 04** (orden: 01, 03, 04, 02). Cambios respecto a lo escrito abajo:
> - **Estilo:** el de la Opción B (brief 03): tokens `sv-fondo`, `sv-bronce`, `sv-bronce-texto`, `sv-tinta-suave`, `sv-filete`, `sv-navy-*`; Source Sans 3 (Cormorant solo para el nombre de la firma y citas); esquinas de 2 y 4 px; trato de usted. Donde abajo dice "Cormorant Garamond + Inter" o tutea, aplica lo del brief 03. Los `intro` y las FAQ de área de este brief pasan a usted.
> - **Formulario:** el brief 03 ya agregó `datos`, `digital`, `ia` y `seps` a `matter_types`, la regla `Rule::in(...)` y el mapa del CRM desde config. Omite esos tres puntos de la sección 5; solo queda el `matter_type` preseleccionado en cada página.
> - **Áreas:** después del brief 04 hay 9 áreas. Las páginas de este brief son para las 7 de la tabla. `constitucional` y `administrativo` no tienen página hasta que la firma entregue sus textos: los campos nuevos (`url_slug`, `seo_title`, `h1`, `intro`, `faqs`) son obligatorios solo para áreas fuera de `AREAS_EN_REVISION`, y sus tarjetas no muestran "Ver el área".

## Contexto

Después del brief 01, el sitio de la firma es una sola página Blade con todo el contenido en `config/firm.php`. Una sola URL solo puede posicionarse bien para una o dos búsquedas. Quien busca "abogado de protección de datos en Ecuador", "DPO externo Ecuador", "registro de marcas Ambato" o "asesoría legal cooperativas SEPS" encuentra páginas dedicadas a ese tema, no una home general. Los buscadores de IA funcionan igual: citan la página que responde la pregunta concreta.

Las 7 áreas ya existen en `config/firm.php` → `practice_areas` (`civil`, `laboral`, `empresarial`, `datos`, `digital`, `ia`, `seps`), cada una con `title`, `summary` e `items`.

Hallazgo de paso: el formulario de contacto (`matter_types` en config y la regla `in:` de `app/Http/Requests/StoreContactRequest.php:26`) **no tiene** Protección de Datos, Economía Digital, IA ni SEPS, que son justo las áreas fuertes de la firma. El mapa `$areas` de `ContactController::forwardToCrm` tampoco. Este brief lo corrige.

Estilo: la marca de la firma (Tailwind `sv-*`, Cormorant Garamond + Inter). No uses la marca Ualdo.

## Objetivo

Siete URLs nuevas (`/areas/{slug}`), cada una con su título, descripción, `h1`, texto propio, servicios, preguntas frecuentes del área, JSON-LD y un formulario que ya llega con el área marcada. Todas están en el sitemap y enlazadas desde la home.

## Requerimientos

### 1. Contenido nuevo por área (`config/firm.php` → `practice_areas`)
Agrega a cada área: `url_slug`, `seo_title` (máx. 65), `seo_description` (máx. 160), `h1`, `intro` (un párrafo) y `faqs` (2 preguntas). Conserva `slug`, `title`, `summary` e `items` como están.

**Los textos de abajo son un borrador.** Antes de publicarlos debe aprobarlos la Dirección Jurídica (Ab. Alex Mauricio Parra). Deja en el resumen final la lista de textos para revisión y **no despliegues hasta tener el visto bueno**.

| slug | url_slug | seo_title | h1 |
|---|---|---|---|
| datos | `proteccion-de-datos-lopdp` | Abogados de protección de datos LOPDP \| Santamaría Velasco | Abogados de protección de datos personales (LOPDP) en Ecuador |
| empresarial | `derecho-empresarial-y-marcas` | Abogados de empresas y marcas en Ambato \| Santamaría Velasco | Derecho empresarial, societario y registro de marcas |
| ia | `gobernanza-inteligencia-artificial` | Abogados de IA en Ecuador \| Santamaría Velasco | Gobernanza y derecho de la inteligencia artificial |
| seps | `cooperativas-seps` | Asesoría legal para cooperativas SEPS \| Santamaría Velasco | Asesoría legal para cooperativas de ahorro y crédito |
| digital | `derecho-digital` | Abogados de derecho digital en Ecuador \| Santamaría Velasco | Derecho de la economía digital |
| laboral | `derecho-laboral` | Abogados laborales en Ambato, Ecuador \| Santamaría Velasco | Derecho laboral para empleadores |
| civil | `derecho-civil` | Abogados civiles en Ambato, Ecuador \| Santamaría Velasco | Derecho civil: contratos, bienes y sucesiones |

Todos los `seo_title` de la tabla tienen 65 caracteres o menos; úsalos tal cual.

`intro` (borradores):
- **datos:** "Toda organización que trata datos personales en Ecuador debe cumplir la Ley Orgánica de Protección de Datos Personales (LOPDP). Te acompañamos de punta a punta: diagnóstico de brechas, sistema de protección de datos, políticas y avisos de privacidad, registro de tratamientos y Delegado de Protección de Datos (DPO) externo, alineados también con el RGPD europeo."
- **empresarial:** "Acompañamos a tu empresa desde su constitución ante la Superintendencia de Compañías hasta su crecimiento: estructura societaria, acuerdos de accionistas, contratos comerciales y protección de tus marcas y tu propiedad intelectual ante el SENADI."
- **ia:** "Adoptar inteligencia artificial sin un marco legal expone a la organización a riesgos de datos, responsabilidad y reputación. Diseñamos políticas de uso responsable, evaluamos riesgos y redactamos los contratos y cláusulas para que la IA de tu organización cumpla con la LOPDP y la normativa aplicable."
- **seps:** "Asesoramos a cooperativas de ahorro y crédito en su cumplimiento ante la Superintendencia de Economía Popular y Solidaria (SEPS): gobierno cooperativo, reglamentos internos, prevención de lavado de activos (LAFT) y protección de datos del socio."
- **digital:** "Los negocios digitales necesitan contratos y políticas pensados para el mundo digital. Asesoramos en comercio electrónico, firma electrónica, contratos de software y SaaS, términos de uso y regulación de plataformas."
- **laboral:** "Prevenimos contingencias laborales antes de que se conviertan en juicios: contratación, políticas de compensación, auditorías de nómina, desvinculaciones seguras y defensa ante inspectores y juzgados de trabajo."
- **civil:** "Protegemos tu patrimonio y resolvemos controversias civiles con rigor: contratos y obligaciones, bienes y propiedad, sucesiones y planificación patrimonial familiar, y litigio civil."

`seo_description`: una frase de 140-160 caracteres por área, construida con el `intro`, que mencione "Ecuador" (y "Ambato" en `empresarial`, `laboral` y `civil`). Escríbelas tú y valida la longitud.

`faqs` por área: 2 preguntas. Para `datos`, mueve aquí las dos FAQ de la home sobre LOPDP y DPO **y déjalas también en la home** (mismo texto). Para `seps`, la de cooperativas. Para `empresarial`, la de marcas. Para las demás, redacta 2 preguntas cortas que respondan dudas reales del área, sin cifras, plazos ni montos (por ejemplo, para `laboral`: "¿Pueden revisar si mi empresa tiene contingencias laborales?"). Todas van a la lista de revisión jurídica.

### 2. Validación (`app/Support/FirmContent.php`)
- `area(string $urlSlug): ?array` devuelve el área o `null`.
- La validación del brief 01 se amplía: los campos nuevos son obligatorios y no vacíos, `seo_title` <= 65, `seo_description` <= 160, `url_slug` único y con formato `^[a-z0-9-]+$`, y `faqs` con exactamente 2 elementos.
- `areaSchema(array $area): array`: `@graph` con un `Service` (`name` = `h1`, `serviceType` = `title`, `provider` = `{"@id": ".../#firma"}`, `areaServed` = Ecuador, `url`), un `BreadcrumbList` (Inicio → Áreas → título) y un `FAQPage` con las 2 FAQ del área.

### 3. Rutas
- `GET /areas/{urlSlug}` con `->where('urlSlug', '[a-z0-9-]+')`: si `area()` devuelve `null`, `abort(404)`. Nombre de ruta: `areas.show`.
- El sitemap (`app/Support/Sitemap.php`) agrega las 7 URLs, con `lastmod` = `updated_at` de `config/firm.php` (nunca la fecha del archivo). Así `php artisan indexnow:ping` también las avisa.

### 4. Vista `resources/views/firm/area.blade.php`
- Mismo layout (`layouts.firm`), header y footer que la home. El layout pasa a aceptar `title`, `description`, `canonical` y el schema por sección o variable, con los valores de la home por defecto.
- Estructura:
  1. Migas visibles: "Inicio / Áreas / {title}".
  2. `<h1>` con `h1`, `intro` debajo.
  3. "Qué hacemos": la lista de `items` en tarjetas, con el estilo de las tarjetas de áreas de la home.
  4. "Preguntas frecuentes": las 2 del área con `<details>`.
  5. "Otras áreas": enlaces a las otras 6 páginas (texto = `title`).
  6. Formulario de contacto: reutiliza el parcial del brief 01 con `matter_type` preseleccionado en el área.
- Un solo `h1` por página; `h2` para cada bloque.

### 5. Formulario: áreas que faltan
- Agrega a `matter_types`: `datos` (Protección de Datos y Privacidad), `digital` (Derecho de la Economía Digital), `ia` (Gobernanza y Derecho de la IA) y `seps` (Sector Financiero Popular y Solidario).
- `StoreContactRequest`: la regla pasa a `Rule::in(array_column(config('firm.matter_types'), 'value'))`, para que no vuelva a desincronizarse.
- `ContactController::forwardToCrm`: el mapa `$areas` sale de `config('firm.matter_types')` (valor → etiqueta), en lugar de estar escrito a mano.

### 6. Enlaces desde la home
En `firm/partials/areas.blade.php`, el título de cada tarjeta de área pasa a ser un enlace a su página (`route('areas.show', $area['url_slug'])`), y cada tarjeta suma un enlace "Ver el área" al final. Mantén el aspecto de la tarjeta.

### 7. `public/llms.txt`
En "Áreas de práctica y servicios", agrega al final de cada línea la URL absoluta de su página.

## Restricciones técnicas
- CERO EMOJIS, sin excepción: ni en interfaz, textos, código, comentarios, logs, consola, commits, docs, tests, datos semilla o nombres de archivo. Iconos solo en SVG.
- Marca de la firma (`sv-*`, Cormorant Garamond + Inter). No uses la marca Ualdo.
- Textos jurídicos: nada de cifras, plazos legales, montos de multas, porcentajes de éxito ni promesas de resultado. Todo texto nuevo queda pendiente de aprobación de la Dirección Jurídica antes de desplegar.
- Sin contenido duplicado entre áreas: cada `intro` y cada `seo_description` debe ser distinto.
- Seguridad: el slug se valida por patrón y contra config (404 si no existe); todo texto con `{{ }}`; JSON-LD con `JSON_HEX_TAG`; el formulario mantiene CSRF, throttle y honeypot.
- Diseño: funciones de menos de 50 líneas, archivos de menos de 800 líneas, inmutabilidad.
- Sin JavaScript y sin dependencias nuevas.

## Tests

`tests/Unit/FirmContentTest.php` (agregar):
- Las 7 áreas pasan la validación; los `url_slug` son únicos.
- Falla con `seo_title` de más de 65 caracteres, `seo_description` de más de 160, `url_slug` con mayúsculas o espacios, o `faqs` con 1 o 3 elementos.
- `areaSchema()` contiene `Service`, `BreadcrumbList` y `FAQPage`.

`tests/Feature/AreaPagesTest.php` (nuevo):
- Cada una de las 7 URLs responde 200 con su `seo_title`, exactamente un `<h1>` con su `h1`, su `intro`, todos sus `items` y sus 2 FAQ en el HTML.
- `canonical` propio de cada página.
- `/areas/no-existe` y `/areas/../etc` responden 404.
- El `<select>` llega con el área correcta marcada (`selected`).
- El sitemap contiene las 7 URLs.
- La home enlaza a las 7.

`tests/Feature/ContactTest.php` (agregar):
- `matter_type = datos` es válido y llega al CRM con la etiqueta "Protección de Datos y Privacidad" (`Http::fake()` + `Http::assertSent`).
- Un valor fuera de config es rechazado.

## Verificación final
```bash
php artisan test
```
```bash
npm run build
```
Revisión visual de 2 áreas a 375 y 1280 px. Después de desplegar, pasa `https://legal.ualdocorp.com/areas/proteccion-de-datos-lopdp` por https://search.google.com/test/rich-results (debe detectar migas de pan y preguntas frecuentes sin errores) y pide su indexación en Search Console.

## Criterios de aceptación
- [ ] 7 páginas `/areas/{slug}` con título, descripción, `h1`, `intro`, servicios, 2 FAQ y formulario, todo en el HTML del servidor.
- [ ] JSON-LD `Service` + `BreadcrumbList` + `FAQPage` válido en cada una.
- [ ] Las 7 en el sitemap, enlazadas desde la home y listadas en `llms.txt`.
- [ ] El formulario acepta las 4 áreas que faltaban; validación y CRM leen de config.
- [ ] Lista de textos nuevos entregada para revisión jurídica; sin desplegar hasta el visto bueno.
- [ ] Sin emojis, sin JavaScript, sin dependencias nuevas, sin marca Ualdo.
- [ ] `php artisan test` en verde; build sin errores.
