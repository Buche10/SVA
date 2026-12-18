# Brief 12: rediseño editorial para que el sitio deje de verse plano

> Fecha: 2026-12-18 · Repo: `C:\laragon\www\santamaria-velasco`, rama `feat/rediseno-editorial`. Va **después** del brief 11. Alrededor de 2 días: si se hace largo, entrega primero las secciones 1 a 5 (sistema, header, hero, áreas, contacto) y después el resto.

## Contexto

Este sitio es de **Santamaría Velasco & Asociados**, la firma de abogados, con marca propia (no Ualdo). Es Laravel 12 con Blade y Tailwind 3.4, y está publicado en `https://svaconsultores.com`. Hasta ahora no tiene JavaScript.

El responsable lo describe como **"muy básico" y "plano"**. Hoy todas las secciones son bloques de color liso, con el mismo ancho y el mismo ritmo: antetítulo, título en Source Sans 800, párrafo y tarjetas blancas con borde. No hay jerarquía visual, textura ni movimiento.

Referencias revisadas el 2026-12-18:
- **Harvey (harvey.ai)**:
  - titulares grandes en serif editorial, con mucho aire, sobre un fondo marfil;
  - paneles oscuros con textura de pintura o grano que enmarcan tarjetas de contenido;
  - muro de logos de clientes en gris;
  - tarjetas grandes partidas en dos ("Para firmas" y "Para empresas") sobre fondo con textura;
  - texto que se aclara poco a poco al hacer scroll.
- **Legora (legora.com)**: navegación sobria y llamados a la acción en pastilla con flecha dentro de un círculo.
- **Doble Filo (doblefiloparrilla.com, hecho por nosotros)**:
  - titular enorme que mezcla relleno y contorno ("DOBLE" relleno, "FILO" en contorno);
  - lista de platos en tipografía de contorno gigante;
  - una línea vertical fija que se llena en dorado según se hace scroll ("el filo");
  - barra de acciones fija en móvil.
- **Ualdo (ualdocorp.com, hecho por nosotros)**:
  - titular gigante en dos colores;
  - capítulos numerados ("CAPÍTULO 1 · NUESTRA HISTORIA");
  - navegación flotante en pastilla;
  - pastillas de texto que listan problemas.

La idea **no es copiar** ninguno de esos sitios. Se trata de traducir sus recursos a la marca de la firma: navy y bronce, sobria, de despacho jurídico.

Tokens actuales de `tailwind.config.js`, que se mantienen:

| Token | Color |
|---|---|
| `sv-navy-800` | `#1e2b45` |
| `sv-navy-900` | `#141d33` |
| `sv-fondo` | `#f7f5f1` |
| `sv-bronce` | `#b49372` (solo fondos y detalles, nunca texto sobre claro) |
| `sv-bronce-texto` | `#7d5f41` |
| `sv-tinta-suave` | `#5b6474` |
| `sv-filete` | `#dcd6cc` |

Radios: `rounded-boton` y `rounded-tarjeta`. Fuentes: Cormorant Garamond y Source Sans 3, servidas desde fonts.bunny.net.

Contrastes medidos:

| Combinación | Contraste |
|---|---|
| bronce sobre navy-900 | 5,87 |
| blanco sobre navy-900 | 16,8 |
| bronce-texto sobre fondo | 5,38 |
| blanco sobre bronce | 2,85 (prohibido) |

Lee primero: `docs/briefs/03_rediseno_opcion_b.md` (sistema actual), `tailwind.config.js`, `resources/css/app.css`, `resources/views/layouts/firm.blade.php`, todos los parciales de `resources/views/firm/partials/`, `resources/views/firm/area.blade.php` y `tests/Unit/BrandTokensTest.php`.

## Objetivo

El sitio tiene un lenguaje editorial propio:
- titulares serif grandes;
- capítulos numerados;
- paneles navy con textura;
- áreas presentadas como índice tipográfico;
- un hilo bronce de progreso de lectura;
- revelado suave al hacer scroll.

Todo sigue legible sin JavaScript, con buen rendimiento (LCP < 2,5 s, CLS < 0,05) y accesible.

## Requerimientos

### 0. Logo oficial (sustituye al provisional `sv-logo.svg`)
La firma entregó su logo oficial el 2026-12-18. Ya está en el repo, en PNG:

| Archivo | Contenido |
|---|---|
| `public/branding/sv-logo-oficial.png` | 999 x 813. Logo completo: monograma SV (S bronce, V blanca con rayas), "Santamaría Velasco" en sans blanca y "& ASOCIADOS" en serif bronce, sobre fondo navy `#2f3a4c` |
| `public/branding/sv-monograma.png` | 512 x 512. Recorte cuadrado del monograma, con el mismo fondo navy |
| `public/branding/favicon-64.png` | 64 x 64. El monograma reducido |

Son imágenes rasterizadas con fondo, no vectores. Úsalas así:
- **Header:**
  - el monograma (`sv-monograma.png`) como baldosa `w-11 h-11 rounded-tarjeta`, con `width="44" height="44"` y `alt=""` (decorativo, porque el nombre va al lado en texto);
  - a su derecha, el nombre en HTML, imitando el logo: "Santamaría Velasco" en Source Sans 3, 700, `text-sv-navy-800`, y debajo "& ASOCIADOS" en Cormorant 600, versalitas, `tracking-[0.2em]`, `text-sv-bronce-texto`.
  - El lema "Soluciones legales y tecnológicas" del brief 11 pasa a la línea del antetítulo del hero si no cabe en la pastilla.
- **Footer:** el logo completo (`sv-logo-oficial.png`, `width="236" height="192"`, alt "Santamaría Velasco & Asociados"). Para que su fondo no se vea como un rectángulo, el footer usa exactamente ese navy: añade el token `sv-navy-logo: '#2f3a4c'` en `tailwind.config.js` y pon el footer en `bg-sv-navy-logo`. Contrastes medidos sobre `#2f3a4c`: blanco 11,47 y bronce 4,02 (el bronce, solo en texto de 18 px o más, o en negrita de 14 px o más).
- **404:** el logo completo centrado, sobre una caja `bg-sv-navy-logo rounded-tarjeta p-6`.
- **Favicon:** en el layout, `<link rel="icon" type="image/png" href="/branding/favicon-64.png">` y `<link rel="apple-touch-icon" href="/branding/sv-monograma.png">`.
- **`sv-logo.svg` provisional:**
  - deja de usarse en las vistas;
  - bórralo si ningún test ni vista lo referencia, y actualiza `tests/Unit/LogoTest.php` para que compruebe los tres PNG oficiales (que existen y tienen las dimensiones indicadas, usando `getimagesize`);
  - el JSON-LD (`logo` de LegalService) pasa a `/branding/sv-logo-oficial.png` y se regenera el fixture `tests/fixtures/schema-home.json`, verificando que la única diferencia es esa URL.
- No intentes redibujar el logo en SVG ni cambiar sus colores. Cuando la firma entregue el vector (SVG, AI o PDF), se sustituirá en otro brief.

### 1. Sistema visual (base)
- **Tipografía display.** Cormorant Garamond pasa a ser la fuente de los titulares (`h1` y `h2`), además del nombre de la firma y las citas.
  - Pesos 500 y 600; carga solo esos dos desde bunny, con `display=swap` y `preconnect`, como hoy.
  - Escala con `clamp()` en `app.css`, mediante clases `.display-xl` (h1), `.display-lg` (h2 de sección) y `.display-md`:
    - h1: `clamp(2.75rem, 7vw, 6rem)`, `line-height: 0.98`, `letter-spacing: -0.02em`;
    - h2: `clamp(2.25rem, 4.5vw, 4rem)`.
  - El cuerpo sigue en Source Sans 3. Los antetítulos van en Source Sans 600, mayúsculas y `tracking-[0.2em]`.
- **Palabra destacada en dos tratamientos** (inspirado en Doble Filo y Ualdo). Una sola palabra por titular puede ir:
  - en cursiva serif en color bronce (`text-sv-bronce-texto` sobre claro, `text-sv-bronce` sobre navy); o
  - en contorno (`.texto-contorno`: `color: transparent; -webkit-text-stroke: 1.5px currentColor`), solo en tamaños de 48 px o más y siempre con relleno de respaldo cuando `@supports not (-webkit-text-stroke: 1px)`.
  - Sustituye a la "pastilla bronce" actual del hero.
- **Textura.** Crea en `app.css` la clase `.panel-textura`: un fondo navy con dos degradados radiales suaves (bronce al 12 % y navy-800) más un grano de ruido SVG en `background-image`. Usa un `data:` con `feTurbulence`, opacidad 0,08, sin peticiones extra. Se usa en el hero, en el manifiesto, en el contacto y en la tarjeta destacada de software. Sobre esta clase solo va texto blanco o bronce.
- **Capítulos numerados.** Cada sección principal empieza con un antetítulo numerado: "01 · Áreas de práctica", "02 · Software", "03 · El equipo", "04 · Asesoría", "05 · Preguntas", "06 · Contacto". El número va en Cormorant, en bronce, y está separado por un filete corto (`w-10 h-px bg-sv-bronce`).
- **Ritmo.** Alterna anchos y fondos para romper la monotonía: secciones en `sv-fondo`, secciones con `.panel-textura`, y una sección en blanco puro con borde `sv-filete`. El espaciado vertical de sección es `py-24 md:py-32`.
- **Botones.**
  - Principal: pastilla `rounded-full` con texto y, a la derecha, un círculo de 28 px con una flecha SVG; al pasar el ratón la flecha se desplaza 2 px.
  - Secundario: enlace subrayado con un filete bronce que crece al pasar el ratón.
  - Los botones de WhatsApp del brief 11 mantienen su verde.
- Actualiza `tests/Unit/BrandTokensTest.php` para que compruebe las clases nuevas (`display-xl`, `panel-textura`, `texto-contorno`) en `app.css`.

### 2. Header flotante
- En escritorio: una pastilla flotante (`fixed top-4 inset-x-4`, `max-w-6xl mx-auto`, `rounded-full`, `bg-white/80 backdrop-blur border border-sv-filete`).
  - A la izquierda, el logo y el nombre (Cormorant) con el lema "Soluciones legales y tecnológicas".
  - A la derecha, los enlaces y el botón de WhatsApp.
- Al bajar más de 80 px se vuelve un poco más compacta (`py-2`). Esto requiere el JavaScript de la sección 8; sin JavaScript se queda fija con el tamaño normal.
- En móvil se mantiene el menú `<details>` actual, dentro de la pastilla.

### 3. Hero
- Fondo `.panel-textura` a pantalla casi completa (`min-h-[88svh]`), con texto blanco.
- Antetítulo "Abogados en Ecuador · Sede en Ambato".
- H1 en `.display-xl`: "Derecho para la era de los *datos*." La palabra "datos" va en cursiva bronce.
- Párrafo y un único botón principal (WhatsApp).
- A la derecha, en escritorio, una **composición de tarjetas** al estilo de los paneles de producto de Harvey, pero hecha solo con HTML y CSS:
  - tres tarjetas superpuestas, ligeramente giradas (`rotate-[-3deg]`, `rotate-[2deg]`), con `bg-white/95 text-sv-navy-800 rounded-tarjeta shadow-2xl`;
  - cada una con el nombre de un área (Protección de datos, Gobernanza de IA, Derecho empresarial), una línea de su resumen y una pastilla "LOPDP", "IA" o "SENADI";
  - salen de `config('firm.areas')` buscando por `slug` (`datos`, `ia`, `empresarial`), no de texto fijo; si falta alguna, se omite.
  - En móvil la composición se oculta.
- Si `config('firm.hero.photo')` no es nulo, la foto sustituye a las tarjetas dentro de un marco con la franja bronce, como en el equipo.
- Debajo del hero, la franja de clientes del brief 11.

### 4. Áreas como índice tipográfico
Inspirado en la lista de cortes de Doble Filo, pero sobrio. Reemplaza la cuadrícula de tarjetas de `areas.blade.php` por una lista a todo el ancho:
- Cada área es una fila con:
  - número (`01`, `02`...) en Cormorant bronce;
  - nombre del área en `.display-md`;
  - resumen corto en `text-sv-tinta-suave` (se oculta en móvil);
  - una flecha a la derecha.
- Filas separadas por `border-t border-sv-filete`. Toda la fila es un enlace a la página del área.
- Al pasar el ratón o con foco: el nombre pasa de relleno a contorno (o al revés), la flecha se desplaza y aparece un fondo `bg-white` que se extiende de izquierda a derecha (`transition` de `background-size`).
- Las áreas sin página (las que están en `FirmContent::AREAS_EN_REVISION`) se muestran sin enlace ni flecha, con la etiqueta "Próximamente" en pastilla.
- "Ver servicios" desaparece de la home: los servicios están en la página de cada área.
- Altura mínima de cada fila: 72 px en móvil (zona táctil amplia).

### 5. Contacto
Aplica a la sección del brief 11:
- `.panel-textura`;
- el título "Hablemos de su *caso*." en `.display-lg`, con "caso" en cursiva bronce;
- la tarjeta de WhatsApp y las pastillas en dos columnas en escritorio.

### 6. Resto de secciones
- **Diferenciadores:** tres columnas, cada una con un número grande en Cormorant bronce y un filete superior; sin tarjetas.
- **Software:** tarjeta grande partida en dos con `.panel-textura`, al estilo de las tarjetas "Para firmas" y "Para empresas" de Harvey.
  - A la izquierda, el texto y el botón.
  - A la derecha, una "ventana" HTML que simula un documento: barra superior con tres puntos y líneas grises de distintos anchos. Es decorativa y lleva `aria-hidden`.
- **Equipo:** se mantiene la foto con la franja bronce. El nombre pasa a Cormorant 600 grande y el cargo a antetítulo en bronce.
- **Asesoría (`advisory`):** dos tarjetas grandes lado a lado (empresas y sector público), la primera en blanco y la segunda en `.panel-textura`.
- **Manifiesto:** texto en `.display-md` serif, que se aclara palabra por palabra al hacer scroll (sección 8). Sin JavaScript se ve entero en blanco.
- **Herramientas, Ualdo, FAQ y footer:** adapta los titulares al nuevo sistema. Las FAQ siguen en `<details>`, con el número de la pregunta en bronce. El footer va sobre `bg-sv-navy-900`, con el nombre de la firma en Cormorant grande.
- **Página de área (`area.blade.php`):**
  - hero con `.panel-textura` y el título en `.display-xl`;
  - la lista de servicios con numeración bronce;
  - la FAQ igual que en la home;
  - el botón de WhatsApp con el tema del área (brief 11).
- **404:** el título en `.display-lg` y el número "404" en contorno gigante.

### 7. Hilo de lectura (inspirado en "el filo" de Doble Filo)
- En escritorio (`lg:`), una línea vertical fija de 1 px (`fixed top-0 bottom-0 left-6`, `bg-sv-filete`) con un relleno bronce que crece de arriba abajo según el progreso del scroll, y un punto bronce de 7 px en la punta.
- Va en `resources/views/firm/partials/reading-thread.blade.php`, incluido en la home y en las páginas de área, con `aria-hidden="true"` y `pointer-events-none`.
- Sin JavaScript no se muestra (clase `hidden` que el script quita).

### 8. JavaScript mínimo, como mejora progresiva
- Crea `resources/js/app.js` y regístralo en `vite.config.js` y en `@vite([...])` del layout, con `defer` (es el comportamiento por defecto de los módulos). Sin dependencias.
- Funciones, cada una de menos de 40 líneas, en archivos separados dentro de `resources/js/`:
  - `reading-thread.js`: calcula el progreso como `scrollY / (scrollHeight - innerHeight)`, limitado a [0, 1]. Escribe `--progreso` en el elemento del hilo dentro de `requestAnimationFrame`, con un listener `scroll` pasivo.
  - `reveal.js`:
    - los elementos con `data-reveal` empiezan con `opacity:0; translate: 0 16px` **solo si** el script añadió la clase `js` a `<html>`;
    - un `IntersectionObserver` (umbral 0,15) les añade `is-visible` y deja de observarlos;
    - márcalos con moderación: titulares de sección, filas de áreas y tarjetas.
  - `manifesto.js`: divide el texto del manifiesto en `<span>` por palabra al cargar. Calcula cuántas palabras van "encendidas" según la posición de la sección en pantalla y pone las demás al 25 % de opacidad.
  - `header.js`: añade la clase `is-compact` al header cuando `scrollY > 80`.
- Con `prefers-reduced-motion: reduce`:
  - no hay revelado ni transiciones de desplazamiento (todo visible);
  - el hilo se actualiza sin animación;
  - el manifiesto se muestra entero.
- **Sin JavaScript todo el contenido es visible y legible.** Los estilos ocultos solo se aplican bajo `html.js`.
- Peso del JavaScript compilado: menos de 4 KB comprimido con gzip.

## Restricciones técnicas
- CERO EMOJIS, sin excepción: ni en interfaz, textos, código, comentarios, logs, consola, commits, docs, tests, datos semilla o nombres de archivo. Iconos solo en SVG.
- **Marca de la firma.**
  - Usa solo la paleta `sv-*`, más el verde de WhatsApp en sus botones.
  - Nunca pongas texto blanco sobre bronce.
  - El bronce como texto sobre claro siempre es `sv-bronce-texto`.
  - Registro formal ("usted").
  - No uses la marca Ualdo (su sección conserva su logo y su texto actuales).
- **No cambies textos ni contenido** salvo los que indica este brief. Los textos vienen de `config/firm.php` y del brief 11.
- **SEO intacto:**
  - un solo `h1` por página;
  - el JSON-LD sin cambios, salvo la URL del logo de la sección 0 (el test de salida idéntica debe pasar con el fixture regenerado);
  - los títulos y descripciones sin cambios;
  - el HTML sigue renderizándose en el servidor.
- **Accesibilidad:**
  - contraste de al menos 4,5:1 en texto normal y 3:1 en texto de 24 px o más;
  - foco visible (`focus-visible:ring-2 ring-sv-bronce ring-offset-2`) en todos los controles;
  - los elementos decorativos llevan `aria-hidden`;
  - zonas táctiles de al menos 44 px;
  - el texto en contorno nunca es la única forma de leer algo: su texto también está en el DOM con relleno o en `aria-label`.
- **Rendimiento:**
  - sin imágenes nuevas pesadas (la textura es SVG en línea);
  - la fuente display limitada a 2 pesos;
  - `font-display: swap`;
  - nada que cause saltos de layout (las imágenes llevan `width` y `height`).
- **Diseño del código:**
  - parciales de menos de 150 líneas: divide los que crezcan, por ejemplo `hero-cards.blade.php`;
  - funciones JavaScript de menos de 40 líneas;
  - inmutabilidad, sin variables globales (cada módulo exporta una función `init`).
- Sin dependencias nuevas (ni de npm ni de Composer).

## Tests
- **PHPUnit (amplía los existentes):**
  - la home contiene `display-xl` en su único `h1`;
  - aparecen los antetítulos numerados "01 · Áreas de práctica" a "06 · Contacto";
  - cada área con página es un enlace de fila completa a `/areas/<slug>`;
  - las áreas en revisión muestran "Próximamente" sin enlace;
  - el hilo existe con `aria-hidden="true"`;
  - el layout carga `resources/js/app.js` (el `script type="module"` de Vite);
  - el JSON-LD sigue igual (fixture).
- **JavaScript.** Si el repo no tiene un ejecutor de tests de JavaScript, no añadas Vitest: extrae el cálculo del progreso a una función pura `progress(scrollY, scrollHeight, innerHeight)` en `resources/js/progress.js` y pruébala desde PHPUnit, comprobando que el archivo existe y exporta `progress`. Si Vitest ya está instalado, pruébala con Vitest: 0 al inicio, 1 al final, límites con alturas iguales y valores negativos.
- `npm run build` debe listar el JS compilado. Comprueba su tamaño comprimido:
  ```bash
  gzip -c public/build/assets/app-*.js | wc -c
  ```
  (menos de 4096)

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
git grep --untracked -I -nP "[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]" -- app config resources routes public tests docs
```
(no debe devolver nada)

Revisión manual con `php artisan serve`:
1. A 1440 px y a 375 px, recorre la home y una página de área: no hay desbordamiento horizontal (`document.documentElement.scrollWidth === clientWidth`).
2. Con JavaScript desactivado en las herramientas de desarrollo, todo el contenido se ve.
3. Con "reducir movimiento" activado (emulación en las herramientas de desarrollo), no hay animaciones de revelado.
4. Lighthouse móvil en la home: Rendimiento 90 o más, Accesibilidad 95 o más, SEO 100.

## Criterios de aceptación
- [ ] Titulares en Cormorant con escala `clamp`, una palabra destacada por titular (cursiva bronce o contorno).
- [ ] Capítulos numerados 01 a 06.
- [ ] Hero con `.panel-textura` y composición de tarjetas de áreas en escritorio.
- [ ] Áreas como índice tipográfico de filas completas, con hover de contorno.
- [ ] Paneles con textura en el hero, el software, la asesoría, el manifiesto y el contacto.
- [ ] Header en pastilla flotante.
- [ ] Hilo bronce de progreso de lectura en escritorio.
- [ ] Revelado al scroll y manifiesto que se ilumina, respetando "reducir movimiento" y legibles sin JavaScript.
- [ ] Logo oficial en el header (monograma), el footer y la 404; favicon con el monograma; `sv-logo.svg` retirado.
- [ ] Un solo `h1`; JSON-LD idéntico salvo la URL del logo; contrastes y zonas táctiles correctos.
- [ ] JavaScript de menos de 4 KB con gzip; Lighthouse dentro de los umbrales.
- [ ] Todos los tests pasan; Pint y el build sin errores; cero emojis; sin dependencias nuevas.
