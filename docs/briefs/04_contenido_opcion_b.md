# Brief 04: Contenido nuevo de la Opción B (dos áreas, software a medida y clientes)

> Fecha: 2026-12-18 · Repo: `C:\laragon\www\santamaria-velasco`, producción https://legal.ualdocorp.com. **Requiere los briefs 01 y 03 terminados.** Alrededor de medio día de código. **No se despliega** hasta que la firma apruebe los textos y confirme las autorizaciones de la sección "Pendiente de la firma".

## Contexto

Este sitio es de **Santamaría Velasco & Asociados**, la firma de abogados, con marca propia (no Ualdo). Después de los briefs 01 y 03:
- La home es Blade sin JavaScript, con parciales en `resources/views/firm/partials/` y el sistema visual de la Opción B (tokens `sv-fondo`, `sv-bronce`, `sv-bronce-texto`, `sv-tinta-suave`, `sv-filete`, `sv-navy-*`; Source Sans 3; esquinas `rounded-boton` 2 px y `rounded-tarjeta` 4 px).
- Todo el contenido vive en `config/firm.php` y lo valida `app/Support/FirmContent.php`. El JSON-LD (`FirmContent::schema()`), el sitemap (`app/Support/Sitemap.php`) y el formulario salen de ahí.
- `matter_types` es la única lista de áreas del formulario, la validación y el reenvío al CRM.
- `public/llms.txt` es estático y lleva `- Última actualización: AAAA-MM-DD`, igual a `updated_at` (un test lo vigila).

La Opción B agrega tres cosas que dependen de datos que debe confirmar la firma: dos áreas nuevas, el servicio de software a medida y una franja con logos de clientes.

Lee primero: `config/firm.php`, `app/Support/FirmContent.php`, `resources/views/firm/partials/areas.blade.php`, `resources/views/firm/partials/header.blade.php`, `public/llms.txt`, `docs/briefs/03_rediseno_opcion_b.md`.

## Objetivo

La home muestra 9 áreas, un bloque de software a medida y, si hay clientes autorizados, una franja de logos. El formulario, el JSON-LD y `llms.txt` incluyen lo nuevo desde `config/firm.php`, sin listas duplicadas y sin datos inventados.

## Requerimientos

### 1. Dos áreas nuevas (`config/firm.php` → `practice_areas`)

Agrega al final, con el mismo formato (`slug`, `title`, `summary`, `items`, `icon`):

| slug | title | summary (borrador) |
|---|---|---|
| `constitucional` | Derecho Constitucional | Acciones de protección, garantías jurisdiccionales y defensa de derechos. |
| `administrativo` | Derecho Administrativo | Contratación pública, procedimientos y recursos ante la administración. |

- `items` de las dos áreas: **los define la firma**. Mientras no los entregue, deja `items` como lista vacía y haz que la tarjeta no muestre el `<details>` "Ver servicios" cuando `items` esté vacío. No inventes servicios.
- `FirmContent` acepta `items` vacío solo en estas dos áreas (lista explícita `AREAS_EN_REVISION`), para que nadie deje vacía por error un área existente.
- Agrégalas a `matter_types` con su `title` como `label`, antes de `asesoria_empresas`.

### 2. Software a medida (`config/firm.php` → `software`, parcial `software`)

- Nueva clave:
  ```php
  'software' => [
      'title' => 'Software a medida, con cumplimiento legal desde el diseño',
      'highlight' => 'cumplimiento legal',
      'text' => 'Desarrollamos el sistema que su empresa necesita y lo entregamos alineado con la LOPDP, la firma electrónica y la normativa de su sector.',
      'items' => [],
      'cta' => 'Cotizar un proyecto',
  ],
  ```
  `items` lo define la firma; con la lista vacía no se muestra.
- Parcial `resources/views/firm/partials/software.blade.php`, justo después de las áreas: bloque `sv-navy-800` a todo el ancho, texto blanco, `highlight` en `sv-bronce` dentro del título (resalta la primera aparición de ese texto con `{{ }}` antes y después, no con `{!! !!}`). Botón `sv-bronce` con texto marino a `/?area=software#contacto`.
- `matter_types`: agrega `software` ("Software a medida") antes de `otro`.
- JSON-LD: `hasOfferCatalog` del `LegalService` suma "Desarrollo de software a medida con cumplimiento legal" además de las áreas. Agrégalo como `Offer` con `itemOffered` de tipo `Service`, sin precio.

### 3. Franja de clientes (`config/firm.php` → `clients`, parcial `clients`)

- Nueva clave `clients`: lista de `['name' => ..., 'logo' => '/branding/clients/<archivo>']`. **Empieza vacía.** Solo el responsable del sitio agrega un cliente, y solo cuando la firma confirma por escrito su autorización.
- Parcial `resources/views/firm/partials/clients.blade.php`, entre la portada y los diferenciadores: fondo `sv-navy-800`, rótulo "Confían en nosotros" en `sv-bronce`, mayúsculas espaciadas. Logos cuadrados de 112 px, cada uno con su fondo original, `alt` = `name` exacto, `loading="lazy"`, `width` y `height` declarados.
- **Si `clients` está vacío, la franja no se imprime** y el menú no muestra el enlace "Clientes". Si tiene elementos, el menú de la cabecera agrega "Clientes" (`#clientes`) entre Áreas y Equipo.
- `FirmContent` valida que cada `logo` empiece por `/branding/clients/` y que el archivo exista en `public/`.
- Los cuatro logos de la maqueta (`chimg.png`, `sac.png`, `menntun.png`, `doble-filo.png`) **no** se agregan en este brief. Ver "Pendiente de la firma".

### 4. Buscadores y fuentes para IA
- `public/llms.txt`, sección de áreas: agrega Derecho Constitucional, Derecho Administrativo y "Desarrollo de software a medida con cumplimiento legal (LOPDP, firma electrónica)". No agregues clientes.
- `config/firm.php`: actualiza `updated_at` a la fecha del cambio, y la línea `Última actualización` de `llms.txt` al mismo valor.
- No cambies `seo.title` ni `seo.description`.

## Restricciones técnicas
- CERO EMOJIS, sin excepción: ni en interfaz, textos, código, comentarios, logs, consola, commits, docs, tests, datos semilla o nombres de archivo. Iconos solo en SVG.
- Marca de la firma con los tokens del brief 03. No uses la marca Ualdo. Ningún texto blanco sobre `sv-bronce` ni `sv-bronce` sobre fondo claro.
- Ningún dato inventado: ni servicios, ni clientes, ni testimonios, ni cifras. Las listas que dependen de la firma quedan vacías y su bloque no se muestra.
- Trato de usted en todo texto nuevo.
- Seguridad: todo texto con `{{ }}`; las rutas de logos se validan contra `/branding/clients/`; el formulario mantiene `@csrf`, throttle y honeypot.
- Diseño: funciones de menos de 50 líneas, archivos de menos de 800 líneas, sin anidación de más de 4 niveles, inmutabilidad.
- Sin JavaScript y sin dependencias nuevas.
- No toques el sistema visual del brief 03, `public/robots.txt` ni la lógica de IndexNow.

## Tests (PHPUnit)

`tests/Unit/FirmContentTest.php` (amplía):
- `constitucional` y `administrativo` aceptan `items` vacío; un área existente con `items` vacío lanza `InvalidArgumentException`.
- Un cliente con `logo` fuera de `/branding/clients/` o con archivo inexistente lanza `InvalidArgumentException`.
- `schema()` incluye el servicio de software en `hasOfferCatalog` y no tiene `price`, `priceRange` ni `offers.price`.

`tests/Feature/HomePageTest.php` (amplía):
- Aparecen las 9 áreas y el bloque de software con "Cotizar un proyecto" enlazado a `/?area=software#contacto`.
- Las áreas con `items` vacío no tienen "Ver servicios".
- Con `clients` vacío no aparece "Confían en nosotros" ni el enlace "Clientes".
- Con `config(['firm.clients' => [...]])` y un archivo de prueba en `public/branding/clients/` (créalo y bórralo en el test), aparece la franja, el `alt` exacto y el enlace "Clientes".
- `GET /?area=software` y `GET /?area=constitucional` preseleccionan su opción.

`tests/Feature/ContactTest.php` (amplía): acepta `constitucional`, `administrativo` y `software`, y el reenvío al CRM lleva su `label`.

`tests/Feature/LlmsTxtTest.php`: `public/llms.txt` menciona las dos áreas nuevas y el software, y su `Última actualización` coincide con `updated_at`.

Cobertura >= 80 % del código nuevo.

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

Revisión visual a 390 y 1440 px: 9 tarjetas en 3 filas de 3 en escritorio, bloque de software a todo el ancho, sin franja de clientes mientras la lista esté vacía.

## Criterios de aceptación
- [ ] 9 áreas en la home; las nuevas sin servicios inventados.
- [ ] Bloque de software con su botón al formulario con `software` preelegido.
- [ ] Franja de clientes oculta con la lista vacía y correcta con datos de prueba.
- [ ] `matter_types`, validación, CRM, JSON-LD y `llms.txt` incluyen lo nuevo desde `config/firm.php`, sin listas duplicadas.
- [ ] `updated_at` y `llms.txt` con la misma fecha.
- [ ] Todos los tests pasan; build sin errores; cero emojis; sin dependencias nuevas.

## Pendiente de la firma (bloquea la publicación)
- [ ] Aprobar los `summary` de Derecho Constitucional y Derecho Administrativo, y entregar sus `items`.
- [ ] Aprobar el texto del software a medida y entregar sus `items`. Definir si lo presta la firma o Ualdo Corp: hoy el sitio presenta a Ualdo Corp como "el brazo de innovación y desarrollo tecnológico", y los dos bloques no pueden contradecirse.
- [ ] Autorización por escrito de cada cliente para mostrar su nombre y su logo. Después, el responsable copia los logos (mejor en SVG o PNG de alta resolución) a `public/branding/clients/` y los agrega a `clients`.
- [ ] Nombre exacto de la ferretería (el logo dice "Mega Ferretero CHIMG Importadores").
