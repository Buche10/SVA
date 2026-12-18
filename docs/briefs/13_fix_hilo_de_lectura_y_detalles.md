# Brief 13 (corrección): hilo de lectura encima del contenido y dos detalles

> Fecha: 2026-12-18 · Repo: `C:\laragon\www\santamaria-velasco`, rama `feat/rediseno-editorial` (briefs 11 y 12 construidos, sin commit). Alrededor de 1 hora. Corrige un hallazgo HIGH y dos LOW de la auditoría de los briefs 11 y 12.

## Contexto

Este sitio es de **Santamaría Velasco & Asociados**, la firma de abogados, con marca propia (no Ualdo). Es Laravel 12 con Blade, Tailwind 3.4 y JavaScript mínimo como mejora progresiva (`resources/js/`). El brief 12 añadió un "hilo de lectura": una línea vertical fija que se llena en bronce según el scroll, y que debía verse **solo en escritorio y en el margen**, sin tocar el contenido.

### HIGH: el hilo aparece en móvil y cruza el texto
Medido el 2026-12-18 con `php artisan serve`:
- `resources/views/firm/partials/reading-thread.blade.php:1` tiene `class="hidden lg:block fixed ... left-6 ..."`.
- `resources/js/reading-thread.js:8` hace `el.classList.remove('hidden')`. Al quitar `hidden` queda solo `lg:block`, que no oculta nada por debajo de `lg`, así que **el hilo se muestra en todos los anchos**. A 375 px tiene `display: block`.
- Además, `left-6` lo coloca a 24 px, exactamente donde empieza el contenido (`max-w-6xl px-6`; el `h2` de áreas también empieza en `left: 24`). La línea cruza los antetítulos, los números de las áreas, el texto del hero y la sección de contacto en móvil, y también en escritorio por debajo de unos 1200 px.
- Sin JavaScript, `lg:block` lo muestra igualmente en escritorio, aunque el brief 12 pedía ocultarlo sin JavaScript.

### LOW
1. `resources/views/firm/partials/hero.blade.php:10`: el antetítulo repite "Soluciones legales y tecnológicas", que ya se ve en el header. En móvil ocupa dos líneas.
2. `resources/views/firm/partials/cta.blade.php:4`: el título "¿Su empresa ya cumple la LOPDP?" sigue en Source Sans 800, el estilo anterior. Es el único `h2` que no usa el sistema display.

Lee primero: `resources/views/firm/partials/reading-thread.blade.php`, `resources/js/reading-thread.js`, `resources/css/app.css`, `resources/views/firm/partials/hero.blade.php`, `resources/views/firm/partials/cta.blade.php`, `tests/Feature/HomePageTest.php`.

## Objetivo

El hilo solo aparece con JavaScript y a partir de 1280 px de ancho, siempre en el margen izquierdo y fuera del contenido. El antetítulo del hero no repite el lema, y el título de la franja LOPDP usa la tipografía display.

## Requerimientos

### 1. Hilo de lectura
- En el parcial, cambia las clases por `class="reading-thread"` (más `aria-hidden="true"`, como ya está). La visibilidad y la posición se definen en `app.css`, no con utilidades sueltas.
- En `resources/css/app.css`:
  ```css
  .reading-thread { display: none; }
  @media (min-width: 1280px) {
      html.js .reading-thread {
          display: block;
          position: fixed;
          top: 0;
          bottom: 0;
          left: max(16px, calc((100vw - 72rem) / 2 - 32px));
          width: 1px;
          background: theme('colors.sv-filete');
          pointer-events: none;
          z-index: 30;
      }
  }
  ```
  `72rem` es el ancho de `max-w-6xl`. A 1280 px el hilo queda en x = 32 y el contenido empieza en x = 88; a 1440 px, en 112 y 168. Siempre hay al menos 56 px de separación.
- En `reading-thread.js`, quita `el.classList.remove('hidden')`: el script ya no muestra ni oculta nada. Sigue escribiendo `--progreso`, y la clase `js` de `<html>` (que ya pone `app.js`) es la que activa el CSS.
- Comprueba que el relleno y el punto (`#reading-thread-fill` y `#reading-thread-dot`) siguen funcionando: altura y posición según `--progreso`.

### 2. Antetítulo del hero
`hero.blade.php:10` queda como "Abogados en Ecuador · Sede en Ambato". El lema sigue solo en el header.

### 3. Título de la franja LOPDP
En `cta.blade.php`, el `h2` usa `display-md` (Cormorant) en `text-sv-navy-800`, y la palabra "LOPDP" va en cursiva serif. Sobre el fondo bronce **no** uses bronce como color de texto. El botón de WhatsApp no cambia.

## Restricciones técnicas
- CERO EMOJIS, sin excepción: ni en interfaz, textos, código, comentarios, logs, consola, commits, docs, tests, datos semilla o nombres de archivo. Iconos solo en SVG.
- Marca de la firma; no uses la marca Ualdo. No toques nada fuera de los archivos citados.
- Sin dependencias nuevas. Funciones de menos de 40 líneas.

## Tests
`tests/Feature/HomePageTest.php` (amplía):
- el hilo tiene `class="reading-thread"` y `aria-hidden="true"`, y no contiene `lg:block`;
- `resources/css/app.css` contiene `.reading-thread { display: none; }` y una regla `html.js .reading-thread` dentro de `@media (min-width: 1280px)`;
- `resources/js/reading-thread.js` no contiene `classList.remove('hidden')`;
- el antetítulo del hero es "Abogados en Ecuador · Sede en Ambato" y el texto "Soluciones legales y tecnológicas" aparece una sola vez en el HTML de la home (el del header);
- el `h2` de la franja LOPDP contiene `display-md`.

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

Revisión manual con `php artisan serve`. En la consola, comprueba `getComputedStyle(document.querySelector('.reading-thread')).display`:
- a 375 px y a 1024 px debe ser `none`;
- a 1440 px debe ser `block`, y su `getBoundingClientRect().left` debe quedar al menos 40 px a la izquierda del `left` del `h2` de `#areas`.

## Criterios de aceptación
- [ ] El hilo no se ve por debajo de 1280 px ni sin JavaScript.
- [ ] En escritorio grande queda en el margen, sin cruzar ningún texto.
- [ ] El relleno bronce sigue el scroll.
- [ ] El antetítulo del hero no repite el lema.
- [ ] El título de la franja LOPDP usa `display-md`.
- [ ] Todos los tests pasan; Pint y el build sin errores; cero emojis; sin dependencias nuevas.
