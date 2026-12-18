# Brief 11: contacto visual por WhatsApp, ajustes de texto y logos de clientes

> Fecha: 2026-12-18 · Repo: `C:\laragon\www\santamaria-velasco`, rama `feat/rediseno-editorial` (creada desde `main` después de fusionar el PR #1). Alrededor de 1 día. Va **antes** del brief 12, que rediseña la parte visual.

## Contexto

Este sitio es de **Santamaría Velasco & Asociados**, la firma de abogados, con marca propia (no Ualdo). Es Laravel 12 con Blade renderizado en el servidor y Tailwind 3.4, y ya está publicado en `https://svaconsultores.com` detrás de Cloudflare.

El contenido está en `config/firm.php` y lo valida `app/Support/FirmContent.php`. La home (`resources/views/firm/home.blade.php`) incluye estos parciales, en este orden: `header`, `hero`, `clients`, `differentiators`, `areas`, `software`, `team`, `cta`, `tools`, `advisory`, `manifesto`, `ualdo`, `faq`, `contact` y `footer`.

Pedidos del responsable del sitio (2026-12-18):
1. El lema bajo el nombre pasa de "Soluciones legales e informáticas" a **"Soluciones legales y tecnológicas"**.
2. El sitio debe presentarse como **"Abogados en Ecuador"**, no solo en Ambato.
3. **Eliminar el formulario de contacto** y poner en su lugar algo más visual. El contacto pasa a ser por WhatsApp (`+593 98 466 8399`, `https://wa.me/593984668399`, ya en `config('firm.contact')`).
4. **Quitar los botones de "diagnóstico"**.
5. **Agregar los logos de clientes.** El primero, ya autorizado, es **El Sagrario**. Su logo ya está en el repo: `public/branding/clients/el-sagrario.png` (PNG con fondo transparente, 1621 x 559, morado). Llegarán más con el tiempo.

Cómo funciona hoy el contacto:
- `POST /contacto` (`routes/web.php:35-40`, con el limitador `contacto`) llama a `App\Http\Controllers\ContactController`. Este valida con `App\Http\Requests\StoreContactRequest`, guarda en `leads` (modelo `App\Models\Lead`) y reenvía al CRM de Ualdo (`config('services.ualdo_leads')`, variables `UALDO_LEADS_URL` y `UALDO_LEADS_SECRET`).
- El formulario se renderiza en `resources/views/firm/partials/contact.blade.php`, tanto en la home como en `resources/views/firm/area.blade.php`.
- Varios botones apuntan a `/?area=<valor>#contacto` para preseleccionar el tipo de asunto: `hero.blade.php:21` y `:25`, `cta.blade.php:7`, `software.blade.php:36`, `tools.blade.php:18`, y `#contacto` en `header.blade.php:21` y `:40` y en `area.blade.php:38`.
- La lista `matter_types` de `config/firm.php` solo la usan el formulario y su validación.

Lee primero: `config/firm.php`, `app/Support/FirmContent.php`, `routes/web.php`, `app/Providers/AppServiceProvider.php` (limitador `contacto`), los parciales citados, `public/llms.txt` y `tests/`.

## Objetivo

El sitio ya no tiene formulario ni endpoint de escritura. Todos los llamados a la acción abren WhatsApp con un mensaje inicial que menciona el área. La sección `#contacto` es un bloque visual de contacto. Hay una barra fija de WhatsApp en móvil. Los textos de presentación dicen "Abogados en Ecuador" y "Soluciones legales y tecnológicas". La franja "Confían en nosotros" muestra el logo de El Sagrario.

## Requerimientos

### 1. Enlace de WhatsApp con mensaje por área
- Crea `app/Support/WhatsApp.php`, clase final con este método estático:
  `link(?string $topic = null): string`
  - Sin tema, devuelve `config('firm.contact.whatsapp_url')` más `?text=` con `rawurlencode('Hola, quisiera agendar una consulta con Santamaría Velasco & Asociados.')`.
  - Con tema, el texto es `Hola, quisiera una consulta sobre {tema}.`.
  - Falla con `InvalidArgumentException` si `whatsapp_url` no empieza por `https://wa.me/`.
- Reemplaza **todos** los enlaces a `#contacto` y a `/?area=...#contacto` por `WhatsApp::link(...)`, con `target="_blank" rel="noopener"`:
  - el botón principal del hero y los del header: sin tema;
  - `cta.blade.php`: tema `protección de datos (LOPDP)`;
  - `software.blade.php`: tema `software a medida`;
  - `tools.blade.php`: tema `derecho laboral`;
  - `area.blade.php`: tema igual al nombre del área (`$area['title']`).
- Texto de los botones: "Escríbanos por WhatsApp" o "Consultar por WhatsApp". Nada de "Agendar diagnóstico".
- Cada botón de WhatsApp lleva el icono SVG de WhatsApp que ya usa `contact.blade.php`, con `aria-hidden="true"`.

### 2. Quitar "diagnóstico"
- `hero.blade.php:25-28`: elimina el botón "Diagnóstico LOPDP". El hero queda con un solo llamado a la acción, el de WhatsApp.
- `cta.blade.php`: el título "¿Su empresa ya cumple la LOPDP?" se mantiene y el botón pasa a "Consultar por WhatsApp" (tema LOPDP).
- **No** toques los servicios de `config/firm.php` que contienen la palabra "Diagnóstico" (líneas 125 y 257): son servicios de la firma, no botones.

### 3. Textos de presentación
- `header.blade.php:10` y `errors/404.blade.php:25`: el lema pasa a "Soluciones legales y tecnológicas". Ya no se oculta en móvil: quita `hidden sm:block` y deja `block`.
- `hero.blade.php:10`: el antetítulo pasa a "Abogados en Ecuador · Sede en Ambato".
- `hero.blade.php:18`: "...con el rigor de un equipo de abogados en Ambato." pasa a "...con el rigor de un equipo de abogados en Ecuador."
- `config/firm.php`:
  - `seo.title` pasa a `Abogados en Ecuador | Santamaría Velasco & Asociados`;
  - `seo.description` empieza por "Firma de abogados en Ecuador, con sede en Ambato y cobertura nacional: ..." (el resto igual);
  - los títulos SEO de cada área **no cambian**: mantienen "Ambato" por el posicionamiento local.
- `layouts/firm.blade.php:34`: el `og:image:alt` pasa a "Santamaría Velasco & Asociados, abogados en Ecuador".
- FAQ "dónde están" (`config/firm.php:358`): "Estamos en Ambato, Ecuador, y brindamos cobertura nacional. Puede escribirnos por WhatsApp al +593 98 466 8399."
- `public/llms.txt:26`: "Ambato, Ecuador · cobertura nacional. Escríbanos por WhatsApp: +593 98 466 8399." Actualiza la línea `## Datos` solo si cambias `updated_at`; no lo cambies.

### 4. Sección `#contacto` visual (sustituye al formulario)
Reescribe `resources/views/firm/partials/contact.blade.php`. Conserva `id="contacto"` y `scroll-mt-20` para que los enlaces antiguos sigan llegando. Fondo `bg-sv-navy-900`. Contenido:
- Antetítulo "CONTACTO" y título grande "Hablemos de su caso." El estilo tipográfico final lo define el brief 12; aquí usa los estilos actuales de h2.
- **Tarjeta principal de WhatsApp** (`rounded-tarjeta`, borde `border-white/10`, fondo `bg-white/5`):
  - icono grande de WhatsApp;
  - el número `+593 98 466 8399` en tamaño destacado;
  - el texto "Respuesta directa de un abogado del equipo.";
  - el botón "Abrir WhatsApp" (`WhatsApp::link()`), en verde WhatsApp `#25D366` con texto `text-sv-navy-900` (contraste 8,4:1). No uses texto blanco sobre ese verde, porque no llega al contraste mínimo.
- **"¿Sobre qué es su consulta?"**: una fila de pastillas (chips) que se ajusta en varias líneas, una por área de `config('firm.areas')`, más "Software a medida" y "Otro tema". Cada una es un enlace a `WhatsApp::link(<nombre del área>)`. Estilo: `rounded-full border border-white/20 px-4 min-h-[44px] inline-flex items-center text-sm`, con hover `border-sv-bronce`.
- **Tres datos con icono SVG**: "Ambato, Ecuador" (sede), "Cobertura nacional" y "Atención presencial y en línea". No inventes horarios ni tiempos de respuesta.
- Nada de `<form>`, `@csrf` ni `<input>`.

### 5. Barra fija de WhatsApp en móvil
- Crea `resources/views/firm/partials/mobile-bar.blade.php`, inclúyelo en la home, en `area.blade.php` y en la 404.
  - Barra fija abajo, solo por debajo de `sm`, con un botón de ancho completo "Escríbanos por WhatsApp" (`WhatsApp::link()`, verde `#25D366`, texto `text-sv-navy-900`, `min-h-[48px]`).
  - Padding inferior `pb-[env(safe-area-inset-bottom)]`, `z-40`, `aria-label="Acciones rápidas"` en un `<nav>`.
- Para que la barra no tape el pie: `pb-20 sm:pb-0` en el contenedor principal de cada página.

### 6. Logos de clientes
- `config/firm.php`:
  ```php
  'clients' => [
      ['name' => 'Cooperativa El Sagrario', 'logo' => '/branding/clients/el-sagrario.png'],
  ],
  ```
  Si conoces el nombre legal exacto de la cooperativa, úsalo; si no, deja "Cooperativa El Sagrario".
- Mueve `@include('firm.partials.clients')` justo **después** de `hero` (ya está ahí; confírmalo).
- Rediseña `clients.blade.php` como franja clara, al estilo de un muro de logos:
  - fondo `bg-sv-fondo`, borde superior e inferior `border-sv-filete`;
  - antetítulo centrado "CONFÍAN EN NOSOTROS";
  - logos centrados en una fila que se ajusta en varias líneas (`flex flex-wrap justify-center items-center gap-x-14 gap-y-8`);
  - cada logo `h-10 md:h-12 w-auto object-contain`, con `width` y `height` reales en la etiqueta para evitar saltos de layout. El tamaño lo marca la altura, no una caja cuadrada.
  - Estado normal `grayscale opacity-70`; al pasar el ratón o con foco, `grayscale-0 opacity-100`, `transition`.
  - Con un solo logo debe verse equilibrado: centrado, sin huecos raros.
- `FirmContent::validateClients` ya exige que el logo empiece por `/branding/clients/` y que el archivo exista en `public_path()` (`app/Support/FirmContent.php:254-259`). No hace falta cambiarlo; solo añade el test.
- Optimiza el logo sin cambiar su aspecto: genera `public/branding/clients/el-sagrario.webp` (calidad 90, transparencia conservada, ancho 600 px) y usa `<picture>` con el WebP y el PNG como respaldo. Si no puedes generar WebP sin añadir dependencias, deja solo el PNG y dilo en el resumen.

### 7. Quitar el backend del formulario
- Borra:
  - `routes/web.php`: la ruta `POST /contacto` y su comentario;
  - `app/Http/Controllers/ContactController.php`;
  - `app/Http/Requests/StoreContactRequest.php`;
  - el limitador `contacto` de `AppServiceProvider`;
  - la entrada `ualdo_leads` de `config/services.php`;
  - `UALDO_LEADS_URL` y `UALDO_LEADS_SECRET` de `.env.example`;
  - `matter_types` de `config/firm.php` y su validación en `FirmContent`.
- **Conserva** el modelo `App\Models\Lead` y la migración de `leads`: la tabla tiene consultas históricas. No crees una migración que la borre.
- **Conserva** el middleware `UseCloudflareClientIp` y `CloudflareIps`: siguen dando la IP real en los logs y sirven para limitadores futuros.
- `docs/DESPLIEGUE.md`:
  - quita la sección "Reenvío al CRM" y la prueba del formulario desde datos móviles;
  - añade una nota: "El sitio no tiene formulario; el contacto es por WhatsApp. La tabla `leads` se conserva con el historial."
- Busca y elimina cualquier resto: `git grep -n "contacto.store\|StoreContactRequest\|ContactController\|matter_type\|throttle:contacto\|ualdo_leads\|contact_status"` no debe devolver nada fuera de `docs/briefs/`.

## Restricciones técnicas
- CERO EMOJIS, sin excepción: ni en interfaz, textos, código, comentarios, logs, consola, commits, docs, tests, datos semilla o nombres de archivo. Iconos solo en SVG.
- Marca de la firma: paleta `sv-*`, `rounded-boton` y `rounded-tarjeta`, Source Sans 3. El verde `#25D366` se usa **solo** en los botones de WhatsApp. No uses la marca Ualdo.
- Registro formal: "usted" en todos los textos.
- Contrastes mínimos: 4,5:1 en texto normal y 3:1 en texto grande.
- Seguridad: los enlaces externos llevan `rel="noopener"`, y el texto de WhatsApp va siempre con `rawurlencode`. No queda ningún endpoint POST público.
- Sin JavaScript en este brief. Sin dependencias nuevas.
- No toques el JSON-LD salvo lo que derive de `seo.*`. El test de salida idéntica del JSON-LD debe actualizarse solo si cambia la descripción SEO; en ese caso regenera `tests/fixtures/schema-home.json` y comprueba que la única diferencia es ese texto.

## Tests
- `tests/Unit/WhatsAppTest.php` (nuevo):
  - sin tema devuelve `https://wa.me/593984668399?text=` con el saludo codificado;
  - con tema "Derecho Laboral" el texto decodificado es "Hola, quisiera una consulta sobre Derecho Laboral.";
  - los caracteres especiales (`&`, tildes) se codifican;
  - una URL que no es de `wa.me` lanza una excepción.
- `tests/Feature/HomePageTest.php` (amplía):
  - no hay `<form`, `_token` ni `name="email"`;
  - no aparece "Diagnóstico LOPDP" ni "Agendar diagnóstico";
  - aparecen "Soluciones legales y tecnológicas" y "Abogados en Ecuador";
  - todos los `href` que contienen `wa.me` llevan `?text=`;
  - existe `id="contacto"`;
  - aparece el logo `/branding/clients/el-sagrario` con `alt="Cooperativa El Sagrario"`;
  - existe la barra móvil (`aria-label="Acciones rápidas"`).
- `tests/Feature/AreaPagesTest.php` (amplía): el botón de cada área enlaza a WhatsApp con el nombre del área en el texto (decodificado), y no hay `<form`.
- `tests/Feature/ContactTest.php`: **bórralo**. Antes, mueve a `TrustedProxiesTest` cualquier comprobación de IP que no dependa del formulario.
- Agrega en un test que `POST /contacto` responde **405** (no permitido) o 404, y que no crea filas en `leads`.
- `tests/Unit/FirmContentTest.php`: un cliente con logo inexistente lanza una excepción; se quitan los casos de `matter_types`.
- `LlmsTxtTest`: contiene "WhatsApp" y no contiene "formulario".

## Verificación final
En este orden, todo en verde:
```bash
./vendor/bin/pint --dirty --test
```
```bash
php artisan test
```
```bash
npm run build
```
```bash
git grep -n "contacto.store\|StoreContactRequest\|ContactController\|matter_type\|throttle:contacto\|ualdo_leads\|contact_status" -- app config resources routes tests public .env.example
```
(no debe devolver nada)
```bash
git grep --untracked -I -nP "[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]" -- app config resources routes public tests docs
```
(no debe devolver nada)

Revisión manual con `php artisan serve` a 375 px y a 1440 px:
- la sección de contacto se ve completa;
- las pastillas se ajustan en varias líneas sin desbordar;
- la barra de WhatsApp aparece solo en móvil y no tapa el pie;
- el logo de El Sagrario se ve en gris y pasa a color al pasar el ratón.

## Criterios de aceptación
- [ ] No hay formulario ni ruta `POST /contacto`; la tabla `leads` y su modelo siguen existiendo.
- [ ] Todos los llamados a la acción abren WhatsApp con un mensaje que menciona el tema.
- [ ] No quedan botones de "diagnóstico".
- [ ] Lema "Soluciones legales y tecnológicas" y presentación "Abogados en Ecuador" en el header, el hero, el SEO de la home y `llms.txt`.
- [ ] Sección `#contacto` visual con tarjeta de WhatsApp, pastillas por área y datos de la sede.
- [ ] Barra de WhatsApp fija solo en móvil.
- [ ] Franja de clientes con el logo de El Sagrario en gris que pasa a color.
- [ ] Todos los tests pasan; Pint y el build sin errores; cero emojis; sin dependencias nuevas.
