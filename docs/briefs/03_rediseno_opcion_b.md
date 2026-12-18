# Brief 03: Rediseño de la página principal (Opción B), sistema visual y estructura

> Fecha: 2026-12-18 · Repo: `C:\laragon\www\santamaria-velasco` (GitHub `Buche10/SVA`), producción https://legal.ualdocorp.com. **Requiere el brief 01 terminado** (sitio en Blade, `config/firm.php`, `FirmContent`, parciales en `resources/views/firm/partials/`). Alrededor de 1 día. El contenido nuevo (dos áreas, software a medida, franja de clientes) va en el brief 04. Orden de construcción: 01, 03, 04 y 02.

## Contexto

Este sitio es de **Santamaría Velasco & Asociados**, la firma de abogados. Tiene marca propia. **No usa la marca Ualdo**; no la mezcles (la sección "Ualdo Corp" se mantiene solo como enlace, igual que hoy).

Después del brief 01, el sitio público es una página Blade sin JavaScript:
- `resources/views/layouts/firm.blade.php`: `<head>`, fuentes, JSON-LD.
- `resources/views/firm/home.blade.php` y parciales en `resources/views/firm/partials/` (`header`, `hero`, `differentiators`, `areas`, `tools`, `advisory`, `team`, `ualdo`, `faq`, `contact`, `footer`).
- `config/firm.php`: todo el contenido (`practice_areas`, `advisory`, `team`, `matter_types`, `contact`, `faqs`, `seo`, `updated_at`), validado por `app/Support/FirmContent.php`.
- `tailwind.config.js` (Tailwind 3): colores `sv-navy-*`, `sv-gold-*`, `sv-cream`; fuentes Cormorant Garamond (titulares) e Inter (texto).
- `app/Http/Requests/StoreContactRequest.php` y `app/Http/Controllers/ContactController.php` (`forwardToCrm`, con un mapa `$areas` propio).

La firma aprobó un rediseño ("Opción B"): titulares mucho más grandes, el bronce como único acento fuerte y un trato más sobrio. Este brief trae todos los valores de la maqueta; no necesitas abrirla. Para la comparación visual final, el responsable deja dos capturas en `docs/maquetas/opcion-b-1440.png` y `docs/maquetas/opcion-b-390.png`.

Problemas del sitio actual que este brief corrige:
1. La franja de cifras dice "+15 Años de experiencia" y "3 Áreas de práctica jurídica". Los 15 años son la experiencia de un socio (biografía de Juan Pablo Santamaría), no la trayectoria de la firma, y las áreas son 7. **Se elimina la franja.**
2. El sitio tutea ("Agenda tu consulta", "Cuéntanos tu caso", "Puedes agendar"); el trato de la firma es de **usted**.
3. No hay menú en el teléfono (el `nav` es `hidden md:flex`).
4. El formulario no ofrece Protección de Datos, Economía Digital, IA ni SEPS, que son las áreas fuertes. La regla `in:` de `StoreContactRequest` y el mapa `$areas` del controlador son listas sueltas que se desincronizan.

## Objetivo

La home se ve como la Opción B a 1440 y 390 px, con los colores y tipografías de abajo, en usted, con menú en el teléfono y sin JavaScript. Los botones llevan al formulario con el área ya elegida, y el formulario acepta todas las áreas desde una sola lista.

## Requerimientos

### 1. Sistema visual (`tailwind.config.js`, `layouts/firm.blade.php`)

Colores (agrégalos en `theme.extend.colors`):

| Token | Valor | Uso |
|---|---|---|
| `sv-navy-800` | #1e2b45 | sin cambio: texto principal, fondos oscuros |
| `sv-navy-900` | #141d33 | sin cambio |
| `sv-fondo` | #f7f5f1 | fondo de página (reemplaza `sv-cream`) |
| `sv-bronce` | #b49372 | **solo fondos**: botones, bloques, franjas |
| `sv-bronce-texto` | #7d5f41 | texto bronce sobre fondos claros (rótulos, enlaces) |
| `sv-tinta-suave` | #5b6474 | texto secundario |
| `sv-filete` | #dcd6cc | bordes y filetes |

Contrastes medidos (WCAG, mínimo 4.5:1 para texto normal):

| Combinación | Contraste | Regla |
|---|---|---|
| `sv-navy-800` sobre `sv-bronce` | 4.95 | texto de botones y bloques bronce: **siempre marino** |
| blanco sobre `sv-bronce` | 2.85 | **prohibido** |
| `sv-bronce` sobre `sv-fondo` | 2.62 | **prohibido** como texto; usa `sv-bronce-texto` |
| `sv-bronce` sobre `sv-navy-800` | 4.95 | permitido (rótulos sobre fondo marino) |
| `sv-bronce-texto` sobre `sv-fondo` | 5.38 | permitido |
| `sv-tinta-suave` sobre `sv-fondo` | 5.48 | permitido |

- Cuando ninguna vista use `sv-gold-*` ni `sv-cream`, bórralos de `tailwind.config.js`.
- Esquinas: agrega `borderRadius` `boton: '2px'` y `tarjeta: '4px'`. Ningún elemento pasa de 4 px: quita `rounded-full`, `rounded-xl` y `rounded-2xl` de las vistas públicas.
- Tipografía: Source Sans 3 (400, 600, 700, 800) para texto y titulares; Cormorant Garamond (500, 600) **solo** para el nombre de la firma, el manifiesto y futuras citas. En `layouts/firm.blade.php`, cambia la hoja de bunny.net por `https://fonts.bunny.net/css?family=cormorant-garamond:500,600|source-sans-3:400,600,700,800&display=swap`. En Tailwind: `sans: ['"Source Sans 3"', ...defaultTheme.fontFamily.sans]`, y `serif` se mantiene.
- Titulares: Source Sans 3 en 800 con `tracking-tight` (o `-0.02em`) y `leading-[0.95]`.
- Íconos: SVG en línea, trazo de 1.5 px (`stroke-width="1.5"`), en marino o `sv-bronce-texto`. Sin balanzas ni martillos.
- `theme-color` del layout sigue siendo `#1e2b45`.

### 2. Secciones, en este orden

1. **Cabecera** (`header`): fondo `sv-fondo`, borde inferior `sv-filete`. Nombre de la firma en Cormorant: "Santamaría Velasco" en marino y "& Asociados" en `sv-bronce-texto`. Menú: Áreas (`#areas`) · Equipo (`#equipo`) · Preguntas (`#faq`), y botón marino "Agendar consulta" (`#contacto`). En pantallas menores a `md`, el menú se pliega en un `<details>` con `<summary>` "Menú" (ícono SVG de tres líneas y texto accesible), sin JavaScript.
2. **Portada** (`hero`), fondo `sv-fondo`:
   - Rótulo en `sv-bronce-texto`, mayúsculas espaciadas: "Firma de abogados en Ambato · Cobertura nacional" (sustituye la línea que puso el brief 01; mantiene la frase clave para buscadores).
   - El único `<h1>`, en tres líneas: "Derecho / para la era / de los **datos.**". "datos." va sobre un bloque `sv-bronce` con el texto en marino. Tamaño: `font-size: clamp(2.75rem, 10vw, 9.25rem)` (44 px a 390, 144 px a 1440). No debe haber desborde horizontal a 390 px.
   - Texto debajo, en `sv-tinta-suave`: "Protección de datos, gobernanza de IA, derecho empresarial y tecnología, con el rigor de un equipo de abogados en Ambato." (**sin** "más de 15 años de trayectoria"; ver Contexto).
   - Botones: "Agendar consulta" (fondo `sv-bronce`, texto marino) a `/?area=otro#contacto` y "Diagnóstico LOPDP" (borde marino, texto marino) a `/?area=datos#contacto`.
   - Foto a la derecha con un velo `sv-bronce` encima (`mix-blend-mode: multiply`, opacidad 0.35). La foto sale de `config('firm.hero.photo')` (nueva clave, `null` por ahora). **Mientras sea `null`, la portada ocupa todo el ancho sin foto**: no pongas fotos de banco de imágenes ni un marcador gris.
3. **Áreas** (`areas`, `id="areas"`), fondo blanco:
   - Rótulo "Áreas de práctica" y título "Derecho y tecnología. **Una** estrategia." ("Una" en `sv-bronce-texto`).
   - Cuadrícula de 3 columnas (1 en móvil, 2 en `sm`) con **una tarjeta por área de `practice_areas`** (hoy 7; con el brief 04 serán 9). No fusiones áreas: cada una conserva su página en el brief 02.
   - Tarjeta: fondo blanco, borde `sv-filete`, `rounded-tarjeta`, ícono SVG, `title`, `summary` y un `<details>` "Ver servicios" que despliega los `items`. Agrega el campo `icon` a cada área en `config/firm.php` (nombre de un parcial SVG en `resources/views/firm/icons/`).
4. **Equipo** (`team`, `id="equipo"`): título "El equipo". Fotos cuadradas (`aspect-square`, `object-cover object-center`) sobre una franja `sv-bronce` que ocupa la mitad inferior de las fotos. Debajo de cada foto, `name` y `role`. Las credenciales y la biografía se mantienen debajo, en `sv-tinta-suave`. Usa los mismos datos y fotos (`public/branding/team/`).
5. **Llamado final** (nuevo parcial `cta`): fondo `sv-bronce`, texto marino. "¿Su empresa ya cumple la LOPDP?" y botón marino con texto blanco "Agendar diagnóstico" a `/?area=datos#contacto`.
6. Después, con el estilo nuevo y **sin cambiar su contenido** (salvo el trato de usted): herramientas (`tools`), consultoría (`advisory`), manifiesto (en Cormorant), Ualdo Corp (`ualdo`), preguntas frecuentes (`faq`), contacto (`contact`) y pie (`footer`).
- **Se elimina** la franja de cifras ("+15", "3 Áreas", "Nacional", "LOPDP"); borra su parcial si el brief 01 la separó del resto.
- **Se mantienen** los cuatro diferenciadores (Rigor técnico, Enfoque preventivo, Visión integral, Decisiones basadas en datos), entre la portada y las áreas, con el estilo nuevo: filete izquierdo `sv-bronce`, ícono en `sv-bronce-texto`, sin fondos redondeados.
- Las secciones oscuras usan `sv-navy-800` o `sv-navy-900` con texto blanco y rótulos en `sv-bronce`.

### 3. Trato de usted

Cambia a usted **todos** los textos públicos, sin cambiar su contenido jurídico:
- `config/firm.php`: `summary` de las áreas ("tu empresa" pasa a "su empresa"), respuestas de `faqs` ("tu equipo", "Puedes agendar") y cualquier otro tuteo.
- Parciales Blade: botones y textos de contacto ("Escríbenos", "Cuéntanos", "Conoce más", mensaje de éxito).
- `StoreContactRequest::messages()`: "Necesitamos su consentimiento para poder contactarle.", "Déjenos un correo para poder responderle.", "Indíquenos el tipo de asunto de su consulta."

Como cambian las FAQ, actualiza `updated_at` en `config/firm.php` a la fecha del cambio. Lista en el resumen final cada texto que cambiaste, para que la firma lo revise.

### 4. Formulario: una sola lista de áreas y área preelegida

- `config/firm.php` → `matter_types` pasa a: `civil`, `laboral`, `empresarial`, `datos` (Protección de Datos y Privacidad), `digital` (Derecho de la Economía Digital), `ia` (Gobernanza y Derecho de la IA), `seps` (Sector Financiero Popular y Solidario), `asesoria_empresas`, `asesoria_politica`, `otro`. Los `label` de las áreas son los `title` de `practice_areas`.
- `StoreContactRequest`: `'matter_type' => ['required', 'string', Rule::in(array_column(config('firm.matter_types'), 'value'))]`. Ya no hay lista escrita a mano.
- `ContactController::forwardToCrm`: el mapa `$areas` se arma desde `config('firm.matter_types')` (`value => label`). Bórralo como lista suelta. El formato del mensaje al CRM (`[Área: ...]`) no cambia.
- El valor que llega por `?area=` preselecciona el `<select>` solo si existe en `matter_types`: `old('matter_type', in_array(request('area'), $valores, true) ? request('area') : null)`. Cualquier otro valor se ignora; nunca se imprime sin escapar.
- La URL canónica sigue siendo `https://legal.ualdocorp.com/` aunque haya `?area=`.

### 5. Lo que este brief NO hace
- No agrega áreas, el bloque de software a medida ni la franja de clientes (brief 04).
- No construye el carrusel de testimonios ni una franja de cifras: no hay testimonios autorizados ni cifras comprobadas. Cuando existan, se hará un brief propio.
- No cambia el JSON-LD, salvo lo que se derive de los textos en usted.

## Restricciones técnicas
- CERO EMOJIS, sin excepción: ni en interfaz, textos, código, comentarios, logs, consola, commits, docs, tests, datos semilla o nombres de archivo. Iconos solo en SVG.
- Marca: la de la firma, con los tokens de la tabla. **No uses la marca Ualdo** ni sus colores.
- Ningún texto en `sv-bronce` sobre fondo claro y ningún texto blanco sobre `sv-bronce`.
- Ningún dato inventado: nada de cifras, años de trayectoria, número de clientes, porcentajes ni promesas de resultado. Ningún texto entre corchetes ni de relleno.
- Sin JavaScript en la página pública (menú y servicios con `<details>`).
- Seguridad: todo texto con `{{ }}`; `?area=` validado contra la lista; el formulario mantiene `@csrf`, throttle y honeypot `website`; el reenvío al CRM sigue igual.
- Diseño: funciones de menos de 50 líneas, archivos de menos de 800 líneas, sin anidación de más de 4 niveles, inmutabilidad. Un parcial por sección.
- Sin dependencias nuevas.
- No toques `public/robots.txt`, `public/llms.txt`, la lógica de IndexNow ni las fotos del equipo.

## Tests (PHPUnit)

`tests/Feature/HomePageTest.php` (amplía el del brief 01):
- Exactamente un `<h1>`, que contiene "para la era" y "datos.".
- Contiene el rótulo "Firma de abogados en Ambato", las tarjetas de todas las áreas de `practice_areas` y el `<details>` del menú. Actualiza la aserción del brief 01 que buscaba "Firma de abogados en Ambato, Ecuador": el rótulo nuevo es "Firma de abogados en Ambato · Cobertura nacional".
- No contiene "Años de experiencia", "15 años", "Agenda tu", "Cuéntanos", "Escríbenos" ni "Puedes".
- Sin `config('firm.hero.photo')`, no hay `<img>` en la portada.
- `GET /?area=datos` deja seleccionada la opción `datos`; `GET /?area=xyz` y `GET /?area=<script>` no seleccionan nada y no reflejan el valor en el HTML.
- La canónica de `/?area=datos` es `https://legal.ualdocorp.com/`.

`tests/Feature/ContactTest.php` (amplía el del brief 01):
- Acepta cada `value` de `matter_types` (data provider) y rechaza uno que no está.
- Los mensajes de validación están en usted.
- El reenvío al CRM (`Http::fake()`) lleva `[Área: Protección de Datos y Privacidad]` para `datos`.

`tests/Unit/BrandTokensTest.php`: ninguna vista de `resources/views/firm/` ni `layouts/firm.blade.php` contiene `sv-gold`, `sv-cream`, `rounded-full`, `rounded-xl`, `rounded-2xl`, ningún atributo `class` que tenga a la vez `bg-sv-bronce` y `text-white`, ni la clase `text-sv-bronce` sola (busca con la expresión `/text-sv-bronce(?!-texto)/`). Recuerda que `text-sv-bronce` sí se permite sobre fondos marinos: si la usas ahí, limita esta prueba a los parciales de fondo claro (`hero`, `areas`, `team`, `faq`, `header`).

Cobertura >= 80 % del código nuevo de `StoreContactRequest` y `ContactController`.

## Verificación final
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
```bash
git grep -n "sv-gold\|sv-cream\|font-sans.*Inter" -- resources tailwind.config.js
```
(no debe devolver nada)

Revisión visual a 390 y 1440 px contra `docs/maquetas/`: sin desborde horizontal, menú plegado en el teléfono, portada apilada (texto y luego foto, cuando haya foto), tarjetas y equipo en una columna en el teléfono. Navegación completa con teclado (Tab, Enter en los `<summary>`), con foco visible.

## Criterios de aceptación
- [ ] Colores, esquinas y tipografías según la tabla; `sv-gold-*`, `sv-cream` e Inter eliminados.
- [ ] Ningún texto blanco sobre bronce ni bronce sobre claro; todo texto con contraste >= 4.5:1.
- [ ] Portada con el `h1` de tres líneas, sin cifras ni años inventados; sin foto mientras `hero.photo` sea `null`.
- [ ] Una tarjeta por área con sus servicios desplegables; ninguna área fusionada ni perdida.
- [ ] Menú plegable en el teléfono sin JavaScript.
- [ ] Todo el texto público en usted, incluidos los mensajes de validación; `updated_at` actualizado.
- [ ] `matter_types` es la única lista de áreas del formulario, de la validación y del CRM; incluye datos, digital, ia y seps.
- [ ] `?area=` preselecciona solo valores válidos y no se refleja en el HTML.
- [ ] Formulario: CSRF, throttle, honeypot y reenvío al CRM funcionando.
- [ ] Todos los tests pasan; `npm run build` sin errores; cero emojis; sin dependencias nuevas.

## Pendiente de la firma (no bloquea el código, sí la publicación)
- [ ] Aprobar los textos en usted y el nuevo texto de la portada.
- [ ] Foto de la portada (equipo u oficina en Ambato; nada de bancos de imágenes).
- [ ] Capturas de la Opción B en `docs/maquetas/`.
