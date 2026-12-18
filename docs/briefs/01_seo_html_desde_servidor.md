# Brief 01: Que Google y los buscadores de IA lean el sitio de la firma

> Fecha: 2026-10-26 · Repo: `C:\laragon\www\santamaria-velasco` (GitHub `Buche10/SVA`), producción https://legal.ualdocorp.com (Coolify, `Dockerfile` nginx + php-fpm + Postgres). Alrededor de 1,5 días.
> Ampliado el 2026-12-18 con la sección 8 (visibilidad en buscadores de IA: fecha de actualización e IndexNow). Va **antes** del brief 03 (rediseño), que se construye sobre el Blade de este brief.

## Contexto

Este sitio es de **Santamaría Velasco & Asociados**, la firma de abogados. Tiene marca propia (azul marino `sv-navy-*`, dorado `sv-gold-*`, crema `sv-cream`, Cormorant Garamond para titulares e Inter para el cuerpo, definidos en `tailwind.config.js`). **No usa la marca Ualdo**; no la mezcles.

Stack: Laravel + Inertia + Vue 3 + Tailwind, con Breeze instalado de origen. El sitio público es una sola página:
- `routes/web.php`: `GET /` renderiza `Inertia::render('Home')` y `POST /contacto` (`ContactController@store`, con throttle 5/min y honeypot `website`).
- `resources/js/Pages/Home.vue` (380 líneas): todo el sitio (header, hero, diferenciadores, áreas, recursos, consultoría, socios, Ualdo Corp, FAQ, contacto y pie).
- `resources/js/data/site.js` (200 líneas): el contenido (`practiceAreas`, `advisory`, `team`, `matterTypes`, `contactInfo`, `faqs`).
- `resources/views/app.blade.php`: meta tags, JSON-LD `LegalService` y `FAQPage`. Las FAQ están **copiadas a mano** del `site.js` (comentario "Mantener SINCRONIZADO").
- `public/robots.txt` (ya permite GPTBot, OAI-SearchBot, ClaudeBot, PerplexityBot y Google-Extended), `public/sitemap.xml` (estático, 1 URL) y `public/llms.txt`.

Problemas medidos en producción el 2026-10-26:
1. **El HTML que entrega el servidor no tiene contenido.** No hay `<h1>`, ni áreas, ni textos: solo el `<head>` y un `<div id="app" data-page="...">`. Google lo pinta más tarde con JavaScript, pero **los rastreadores de los buscadores de IA (ChatGPT, Perplexity, Claude) normalmente no ejecutan JavaScript**, así que no ven nada de la firma salvo el JSON-LD y `llms.txt`. Esto bloquea el objetivo de aparecer en búsquedas de IA.
2. El `<title>` es solo "Santamaría Velasco & Asociados". Nadie busca el nombre; buscan "abogados Ambato", "protección de datos Ecuador", etc.
3. `https://legal.ualdocorp.com/branding/og-image.jpg` da **404** (hay un TODO en `app.blade.php`). Al compartir el enlace en WhatsApp o LinkedIn no sale imagen.
4. `public/branding/` solo tiene la carpeta `team/`: **`sv-logo.svg` no existe**. El header lo oculta con `onerror`, así que el sitio se ve sin logo.
5. El JSON-LD se imprime sin `JSON_HEX_TAG`.
6. La suite de tests está rota: los tests de Breeze (`tests/Feature/Auth/*`, `tests/Feature/ProfileTest.php`) fallan porque las rutas de auth ya no existen (`/login`, `/register` y `/dashboard` dan 404 en producción, como corresponde a un sitio institucional).
7. **Ninguna parte del sitio dice cuándo se actualizó su información**, y nadie avisa a Bing de los cambios. La búsqueda de ChatGPT se apoya en el índice de Bing; el protocolo IndexNow avisa a Bing y Yandex en el momento de publicar, en vez de esperar a que vuelvan a rastrear.

Decisión: el sitio público pasa a **Blade renderizado en el servidor** (como se hizo con ualdocorp.com). Es contenido institucional, sin estado; Inertia SSR exigiría un proceso Node extra en el contenedor. El contenido pasa de `site.js` a un archivo de config PHP, que será la única fuente para el HTML y para el JSON-LD.

## Objetivo

`curl https://legal.ualdocorp.com/` devuelve el sitio completo en HTML (un `h1`, las áreas, los socios, las FAQ y el formulario) sin ejecutar JavaScript, con título, descripción, imagen para compartir y datos estructurados salidos de la misma fuente. El formulario de contacto sigue funcionando igual y la suite de tests queda en verde. La página, el JSON-LD, el sitemap y `llms.txt` muestran la misma fecha de actualización real (no la del build), y un comando avisa a IndexNow después de cada despliegue.

## Requerimientos

### 1. Contenido a config (`config/firm.php`, nuevo)
- Pasa **todo** el contenido de `resources/js/data/site.js` a `config/firm.php` con las mismas claves (`practice_areas`, `advisory`, `team`, `matter_types`, `contact`, `faqs`) y los mismos textos. No cambies ni un texto jurídico en este brief.
- Agrega la clave `seo`:
  ```php
  'seo' => [
      'site_name' => 'Santamaría Velasco & Asociados',
      'title' => 'Abogados en Ambato, Ecuador | Santamaría Velasco & Asociados',
      'description' => 'Firma de abogados en Ambato con cobertura nacional: protección de datos (LOPDP), DPO externo, derecho digital, gobernanza de IA, empresas y cooperativas.',
      'google_site_verification' => env('GOOGLE_SITE_VERIFICATION'),
      'same_as' => [],
  ],
  ```
  `same_as` queda vacío hasta tener las URLs reales (LinkedIn de la firma, Perfil de Empresa en Google). No inventes perfiles.
- Agrega `GOOGLE_SITE_VERIFICATION=` a `.env.example`.
- Agrega la clave `updated_at` (texto `AAAA-MM-DD`): la fecha en que la firma confirmó el contenido. Es la **única** fuente de la fecha de actualización (ver sección 8). La fecha la debe confirmar la firma; mientras no la confirme, usa la fecha en que hagas este cambio y anótalo en el resumen final.

### 2. Servicio `app/Support/FirmContent.php` (nuevo)
- `all(): array` valida y devuelve el contenido. Lanza `InvalidArgumentException` si falta una clave, si un texto está vacío, si el título pasa de 65 caracteres, si la descripción pasa de 160 o si `updated_at` no es una fecha `AAAA-MM-DD` válida y no futura (valida con `DateTimeImmutable::createFromFormat('!Y-m-d', ...)` y compara que el texto formateado sea idéntico, para rechazar `2026-02-30`).
- `schema(): array` devuelve un `@graph` con:
  - `LegalService` (el mismo de hoy en `app.blade.php`), con `@id` = `url('/').'#firma'`, `url` con barra final, `image` = la og-image, `logo` = el logo, `telephone` desde `contact`, `sameAs` solo si no está vacío. Las áreas de `hasOfferCatalog` salen de `practice_areas` (sus `title`), no de una lista aparte.
  - `WebSite` con `publisher` apuntando al `@id` de la firma, `inLanguage` = `es-EC` y `dateModified` = `updated_at`.
  - `FAQPage` generado desde `faqs`, para que sea **el mismo texto** que se ve en la página, con `dateModified` = `updated_at`.
  - `LegalService` **no** lleva `dateModified` (schema.org no lo define para organizaciones).
- Funciones de menos de 50 líneas.

### 3. Vistas Blade
- `resources/views/layouts/firm.blade.php` (nuevo): el `<head>` actual de `app.blade.php` (meta, Open Graph, Twitter, fuentes de bunny.net), con estos cambios:
  - `<title>` y `description` desde `seo`.
  - `canonical` y `og:url` = `https://legal.ualdocorp.com/`, con barra final (`rtrim(config('app.url'), '/').'/'`).
  - Meta de verificación de Google solo si la variable tiene valor.
  - El JSON-LD de `FirmContent::schema()` en **un solo** `<script type="application/ld+json">`, con `json_encode(..., JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR)`. Es el único `{!! !!}` permitido.
  - Elimina la meta `keywords` (Google la ignora desde hace años).
  - `@vite(['resources/css/app.css'])`. La página no necesita JavaScript (ver punto 5).
- `resources/views/firm/home.blade.php` y parciales en `resources/views/firm/partials/` (uno por sección: `header`, `hero`, `differentiators`, `areas`, `tools`, `advisory`, `team`, `ualdo`, `faq`, `contact`, `footer`). Traduce el marcado de `Home.vue` 1:1, con las mismas clases Tailwind, para que el sitio **se vea idéntico**. Los `v-for` pasan a `@foreach`.
- Un solo `<h1>`. Mantén el texto actual del hero, pero agrega antes del `h1` la línea pequeña dorada que ya existe, cambiada a: "Firma de abogados en Ambato, Ecuador · Cobertura nacional". Así la frase clave queda visible sin tocar el titular.
- FAQ con `<details>`/`<summary>`; la primera abierta (`open`), como hoy.
- Todo texto con `{{ }}`.

### 4. Formulario de contacto sin Inertia
- `<form method="POST" action="{{ route('contacto.store') }}#contacto">` con `@csrf`, los mismos campos, `old()` para repoblar, `@error` bajo cada campo y el honeypot `website` oculto igual que hoy.
- `ContactController@store`: los dos `return back()` pasan a `return redirect()->to(url('/').'#contacto')->with('contact_status', 'sent')`. El honeypot también devuelve `sent`, para no darle pistas al bot. Si la validación falla, Laravel vuelve atrás con los errores (agrega `#contacto` sobrescribiendo `getRedirectUrl()` en `StoreContactRequest`).
- Si `session('contact_status') === 'sent'`, el bloque de contacto muestra el mismo mensaje de éxito que muestra hoy el Vue.
- El reenvío al CRM (`forwardToCrm`) no cambia.

### 5. Sin JavaScript
`Home.vue` usa Vue solo para la FAQ (que pasa a `<details>`) y el formulario (que pasa a un POST normal). No hay menú móvil (el `nav` es `hidden md:flex`), así que la página Blade no carga JavaScript. Ojo: eso significa que en el teléfono hoy no hay navegación. No lo arregles en este brief; queda anotado para otro.

### 6. Rutas y limpieza
- `routes/web.php`: `Route::get('/', fn (FirmContent $c) => view('firm.home', ['firm' => $c->all()]))->name('home');`.
- `GET /sitemap.xml` dinámico: una entrada con `loc` = `https://legal.ualdocorp.com/` y `lastmod` = `updated_at` de `config/firm.php`. **No** uses la fecha de modificación del archivo (`filemtime`): dentro del contenedor Docker cambia en cada build o clonado aunque el contenido no cambie. El XML lo arma `app/Support/Sitemap.php` (`xml(): string`), que usan la ruta y el comando de IndexNow (sección 8). Borra `public/sitemap.xml`; si no, nginx lo sirve primero.
- Borra `resources/js/Pages/Home.vue`, `resources/js/data/site.js` y `resources/views/app.blade.php` **solo si** ya nada los usa. Las páginas y tests de Breeze (`resources/js/Pages/Auth`, `Profile`, `Dashboard.vue`, `Welcome.vue`, `tests/Feature/Auth/*`, `tests/Feature/ProfileTest.php`) no tienen rutas: bórralos y explica en el resumen qué quitaste. Si al quitar Inertia por completo sobra el middleware `HandleInertiaRequests`, déjalo registrado solo si otra ruta lo necesita; si no, quítalo.
- `public/llms.txt`: agrega al inicio la línea `Sitio: https://legal.ualdocorp.com/`, en "Contacto" el WhatsApp público que ya figura en `contact`, y al final una sección `## Datos` con la línea `- Última actualización: AAAA-MM-DD` (el mismo valor de `updated_at`; un test vigila que coincidan).

### 7. Logo e imagen para compartir
- `public/branding/sv-logo.svg`: el logo de la firma. Si existe un archivo oficial, pídeselo al usuario. Si no hay, crea un monograma SVG sencillo "SV" en Cormorant Garamond dorado `sv-gold-400` sobre transparente (el mismo "SV" que ya decora el hero) y anótalo como provisional en el resumen. Quita el `onerror` del `img`.
- `public/branding/og-image.jpg` de 1200x630, menos de 300 KB: fondo `sv-navy-800`, monograma SV en dorado, "Santamaría Velasco & Asociados" en blanco con Cormorant y debajo "Abogados en Ambato, Ecuador" en Inter. Puede generarse desde un SVG con cualquier herramienta, pero **sin agregar dependencias al proyecto**.
- `og:image:alt` = "Santamaría Velasco & Asociados, abogados en Ambato, Ecuador".

### 8. Visibilidad en buscadores de IA

#### 8.1 Fecha de actualización visible
- `app/Support/SpanishDate.php` (nuevo): `long(string $iso): string` devuelve "18 de diciembre de 2026" a partir de `2026-12-18`. Parte el texto y usa un arreglo fijo con los 12 meses en minúscula; no dependas de la configuración regional ni de la zona horaria del servidor. El día va sin cero a la izquierda ("1 de marzo de 2026"). Lanza `InvalidArgumentException` si el formato no es `AAAA-MM-DD`.
- Al final de la sección de preguntas frecuentes (`firm/partials/faq.blade.php`), una línea en texto secundario, con las clases que ya usa esa sección: `Información actualizada al <time datetime="{{ $firm['updated_at'] }}">{{ SpanishDate::long($firm['updated_at']) }}</time>`.
- La fecha sale **solo** de `updated_at`. Prohibido usar `now()`, `date()`, `filemtime()` o la fecha del build para esto: la fecha cambia únicamente cuando alguien cambia el contenido y actualiza `updated_at`.

#### 8.2 Rastreadores
`public/robots.txt`: agrega bloques explícitos `User-agent: ChatGPT-User` y `User-agent: Bingbot`, ambos con `Allow: /`, en el mismo formato que los que ya existen. No cambies nada más del archivo.

#### 8.3 IndexNow
- Genera **una sola vez** una clave de 32 caracteres hexadecimales en minúscula (`php -r "echo bin2hex(random_bytes(16));"`). Es pública por diseño de IndexNow; no es un secreto.
- `public/<clave>.txt`: su único contenido es la clave, sin salto de línea al final.
- `app/Support/IndexNow.php` (nuevo), con funciones puras:
  - `const KEY = '<clave>';`
  - `urlsFromSitemap(string $xml): array`: devuelve las URL de los `<loc>`, sin duplicados, en orden. Usa `SimpleXMLElement` con `LIBXML_NONET` y sin entidades externas. Devuelve `[]` si el XML no tiene `<loc>`; lanza `InvalidArgumentException` si el XML no es válido.
  - `payload(array $urls, string $site): array`: devuelve `['host' => ..., 'key' => KEY, 'keyLocation' => "$site/<clave>.txt", 'urlList' => $urls]`, con `host` sin protocolo. Lanza `InvalidArgumentException` si `$urls` está vacío o si alguna URL no empieza por `$site/`.
- Comando `php artisan indexnow:ping` (`app/Console/Commands/IndexNowPing.php`, nuevo; el repo aún no tiene `app/Console`, créalo):
  - Toma el sitio de `config('app.url')` sin barra final. Si no empieza por `https://` o contiene `localhost` o `127.0.0.1`, termina con código 1 y el mensaje "APP_URL no es el dominio público; no se avisa a IndexNow". Así nunca se envían URL locales.
  - Arma el XML con `Sitemap::xml()` (no hace una petición HTTP a sí mismo), extrae las URL y arma el cuerpo.
  - `Http::timeout(15)->asJson()->post('https://api.indexnow.org/indexnow', $payload)`.
  - Con 200 o 202 informa "IndexNow: N URL enviadas" y termina con 0.
  - Con cualquier otra respuesta o error de red informa el código y "El despliegue ya se hizo; solo falló el aviso a IndexNow", y termina con 1. Atrapa `ConnectionException`; no dejes que salga una traza.
- **Dónde corre:** como comando posterior al despliegue en Coolify ("Post-deployment command": `php artisan indexnow:ping`). **No** lo pongas en `docker/entrypoint.sh`: el entrypoint corre en cada reinicio del contenedor y avisaría sin que nada haya cambiado.
- `docs/DESPLIEGUE.md` (nuevo; el `README.md` es el de Laravel por defecto): qué hace `indexnow:ping`, que se configura como comando posterior al despliegue en Coolify y que, si falla, el sitio ya quedó publicado.

## Restricciones técnicas
- CERO EMOJIS, sin excepción: ni en interfaz, textos, código, comentarios, logs, consola, commits, docs, tests, datos semilla o nombres de archivo. Iconos solo en SVG.
- Marca: la de la firma (Tailwind `sv-*`, Cormorant Garamond + Inter). **No uses la marca Ualdo** en este repo.
- El sitio debe verse igual que hoy: compara capturas antes y después a 375 y 1280 px.
- No cambies textos jurídicos, nombres, títulos profesionales ni afirmaciones. Solo cambian el título SEO, la descripción y la línea sobre el `h1`.
- No afirmes que la firma está constituida como sociedad: no agregues `legalName`, RUC ni nada societario.
- Seguridad: `@csrf` en el formulario, throttle y honeypot intactos, todo texto con `{{ }}`, JSON-LD con `JSON_HEX_TAG`, sin secretos en el código.
- Diseño: funciones de menos de 50 líneas, archivos de menos de 800 líneas, sin anidación de más de 4 niveles, inmutabilidad.
- Sin dependencias nuevas: IndexNow usa el cliente `Http` de Laravel.
- La fecha de actualización sale solo de `updated_at`, nunca del build, del reloj ni del archivo.
- No ejecutes `php artisan indexnow:ping` contra producción: lo configura y ejecuta el responsable del sitio.

## Tests (Pest o PHPUnit, lo que use el repo)

`tests/Unit/FirmContentTest.php`:
- El contenido de config pasa la validación.
- Falla con título de más de 65 caracteres, descripción de más de 160 o un texto vacío.
- `schema()` contiene `LegalService`, `WebSite` y `FAQPage`; las preguntas del `FAQPage` coinciden con `faqs`; no hay `sameAs` si está vacío.
- `updated_at` rechaza formato inválido, una fecha inexistente (`2026-02-30`) y una fecha futura.
- `WebSite` y `FAQPage` llevan `dateModified` igual a `updated_at`; `LegalService` no lo lleva.

`tests/Unit/SpanishDateTest.php`: varios meses, día 1, día 31 y formato inválido.

`tests/Unit/IndexNowTest.php`:
- Extracción de URL con duplicados, XML sin `<loc>` y XML inválido.
- Cuerpo correcto (`host` sin protocolo, `keyLocation`, `urlList`).
- Error con lista vacía y con una URL de otro dominio.
- `IndexNow::KEY` cumple `/^[0-9a-f]{32}$/` y `public/<clave>.txt` contiene exactamente la clave.

`tests/Feature/IndexNowPingTest.php` (con `Http::fake()`):
- Con `app.url` = `https://legal.ualdocorp.com` y respuesta 202: termina con 0 y la petición lleva la URL de la home.
- Con respuesta 500 o `ConnectionException`: termina con 1 y muestra el mensaje del despliegue.
- Con `app.url` local: termina con 1 y no envía ninguna petición (`Http::assertNothingSent()`).

`tests/Feature/HomePageTest.php`:
- `GET /` responde 200 con el título nuevo, **exactamente un `<h1>`**, la línea "Firma de abogados en Ambato, Ecuador", los 7 títulos de áreas, los 3 socios y todas las respuestas de la FAQ **en el HTML del servidor**.
- Hay un solo `application/ld+json` y pasa `json_decode`.
- Con `GOOGLE_SITE_VERIFICATION` configurado aparece la meta; sin él, no.
- `canonical` = `https://legal.ualdocorp.com/` (usa `config(['app.url' => ...])`).
- `GET /sitemap.xml` responde XML con `<lastmod>` igual a `updated_at`.
- `GET /` muestra "Información actualizada al" con un `<time datetime>` igual a `updated_at`.
- `public/llms.txt` contiene `Última actualización: <updated_at>`.
- `public/robots.txt` contiene `User-agent: ChatGPT-User` y `User-agent: Bingbot`.

`tests/Feature/ContactTest.php`:
- Un envío válido guarda un `Lead` con `source = sitio-firma` y redirige a `/#contacto` con `contact_status = sent`.
- Un envío con honeypot no guarda nada y también devuelve `sent`.
- Un envío inválido vuelve con errores y no guarda.
- La sexta petición en un minuto recibe 429.
- Sin token CSRF responde 419.
- Usa `Http::fake()` para que no salga nada al CRM.

Cobertura >= 80 % de `FirmContent`, `SpanishDate`, `IndexNow`, `IndexNowPing` y `ContactController`.

## Verificación final
```bash
php artisan test
```
```bash
git grep --untracked -I -nP "[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]" -- app config resources routes public tests docs
```
(no debe devolver nada: cero emojis, incluidos los archivos nuevos)
```bash
npm run build
```
```bash
curl -s http://localhost:8000/ | grep -c "<h1"
```
(debe dar 1 con el servidor local corriendo; mide igual una respuesta de la FAQ). Revisión visual a 375 y 1280 px contra capturas de antes. Después de desplegar: `https://legal.ualdocorp.com/` en https://search.google.com/test/rich-results debe detectar "Servicio legal" (o "Negocio local") y "Preguntas frecuentes" sin errores, y la vista previa de WhatsApp debe mostrar la imagen.

## Criterios de aceptación
- [ ] `GET /` entrega todo el contenido en HTML sin JavaScript (un `h1`, áreas, socios, FAQ y formulario).
- [ ] Título y descripción nuevos; `canonical` con barra final; meta de verificación de Google por variable de entorno.
- [ ] Un solo JSON-LD (`LegalService` + `WebSite` + `FAQPage`) generado desde `config/firm.php`, con `JSON_HEX_TAG`. Ya no hay FAQ duplicadas a mano.
- [ ] Logo y og-image publicados; `og:image` responde 200.
- [ ] Formulario: CSRF, throttle, honeypot y reenvío al CRM funcionando; mensaje de éxito visible.
- [ ] Sitemap dinámico con `lastmod` = `updated_at`; `public/sitemap.xml` borrado.
- [ ] La página, `WebSite`, `FAQPage`, el sitemap y `llms.txt` muestran la misma fecha, que sale solo de `updated_at`.
- [ ] `robots.txt` nombra `ChatGPT-User` y `Bingbot`.
- [ ] `public/<clave>.txt` existe; `php artisan indexnow:ping` arma el envío desde el sitemap, no envía nada con un `APP_URL` local y está documentado en `docs/DESPLIEGUE.md`.
- [ ] El sitio se ve igual que antes a 375 y 1280 px.
- [ ] Sin páginas ni tests de Breeze huérfanos; `php artisan test` en verde.
- [ ] Sin emojis, sin dependencias nuevas, sin marca Ualdo.

## Pasos manuales (fuera del código, los hace el responsable del sitio)
- Pedir a la firma que confirme la fecha de `updated_at`.
- Coolify: configurar `php artisan indexnow:ping` como comando posterior al despliegue.
- Bing Webmaster Tools (https://www.bing.com/webmasters): agregar `legal.ualdocorp.com` (importándolo desde Google Search Console o verificando con un registro DNS en Cloudflare) y enviar `https://legal.ualdocorp.com/sitemap.xml`.
- Cloudflare, zona `ualdocorp.com`: revisar que "Block AI bots" esté desactivado y que AI Crawl Control no bloquee OAI-SearchBot, GPTBot ni Bingbot. Es una opción de la zona, así que afecta a todos los subdominios.
- Después del primer despliegue con este cambio, confirmar en Bing Webmaster Tools, sección IndexNow, que llegó la URL.
