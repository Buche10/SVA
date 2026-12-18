# Brief 10 (corrección): redirección del formulario con error y zonas táctiles en móvil

> Fecha: 2026-12-18 · Repo: `C:\laragon\www\santamaria-velasco`, rama `docs/briefs-01-03` (briefs 01 a 09 construidos, sin commit). Alrededor de 2 horas. Corrige una observación MEDIUM de la auditoría del brief 09 y las observaciones de la revisión en móvil.

## Contexto

Este sitio es de **Santamaría Velasco & Asociados**, la firma de abogados, con marca propia (no Ualdo). Es Laravel 12 con Blade renderizado en el servidor, Tailwind 3.4 y sin JavaScript. Se publica en `https://svaconsultores.com`. El formulario de contacto (`resources/views/firm/partials/contact.blade.php`) aparece en la home y en cada página de área.

### A. Redirección tras un error de validación (MEDIUM)
Al construir el brief 09 se cambió también `app/Http/Requests/StoreContactRequest.php:36-39`, aunque el brief no lo pedía:
```php
return rtrim(parent::getRedirectUrl(), '/').'/#contacto';
```
`parent::getRedirectUrl()` es la URL anterior **completa**, con su ruta y su consulta. Insertar una `/` antes de `#contacto` la deforma. Esto es lo que se midió el 2026-12-18, enviando el formulario incompleto:

| Página desde la que se envía | Redirección actual | Debe ser |
|---|---|---|
| `/` | `/#contacto` | `/#contacto` |
| `/?area=datos` | `/?area=datos/#contacto` | `/?area=datos#contacto` |
| `/areas/derecho-civil` | `/areas/derecho-civil/#contacto` | `/areas/derecho-civil#contacto` |

En el segundo caso el parámetro pasa a valer `datos/`, que no es un área válida. En el tercero, el visitante termina en una URL con barra final distinta de la canónica.

Los cambios de `ContactController.php` (`rtrim(url('/'), '/').'/#contacto'`) son correctos y se mantienen: ahí siempre se parte de la raíz.

### B. Zonas táctiles pequeñas en móvil (LOW)
Revisión del 2026-12-18 a 320, 375 y 768 px en la home, una página de área y la 404:
- no hay desbordamiento horizontal;
- la etiqueta viewport es correcta;
- los campos del formulario tienen 16 px o más, así que iOS no hace zoom al tocarlos;
- el menú, la franja del equipo, el formulario y el pie se ven bien.

Hay varios enlaces y controles con poca altura para tocarlos con el dedo. Por debajo de 24 px no cumplen el mínimo de WCAG 2.2 (criterio 2.5.8). Por debajo de 44 px no llegan al tamaño que recomiendan Apple y WCAG 2.5.5:

| Elemento | Archivo | Medida actual |
|---|---|---|
| `summary` "Ver servicios" (7 tarjetas) | `resources/views/firm/partials/areas.blade.php:30` | 20 px de alto |
| Enlace "Ver el área" (7 tarjetas) | `resources/views/firm/partials/areas.blade.php:47` | 20 px de alto |
| Migas "Inicio" y "Áreas" | `resources/views/firm/area.blade.php:22` y `:24` | 18 px de alto |
| Botón "Menú" | `resources/views/firm/partials/header.blade.php:27` | 37 px de alto |
| Enlaces del menú móvil (Áreas, Equipo, Preguntas, Clientes) | `resources/views/firm/partials/header.blade.php:34` y siguientes | 36 px de alto |

Lee primero: `app/Http/Requests/StoreContactRequest.php`, `tests/Feature/ContactTest.php`, `resources/views/firm/partials/areas.blade.php`, `resources/views/firm/partials/header.blade.php`, `resources/views/firm/area.blade.php`.

## Objetivo

Un envío con error vuelve a la misma página, con su ruta y su consulta intactas, y añade `#contacto`. Todos los controles táctiles de la lista miden al menos 44 px de alto en móvil, sin que el diseño cambie a simple vista.

## Requerimientos

### 1. `StoreContactRequest::getRedirectUrl()`
- Toma `parent::getRedirectUrl()` y quita el fragmento que pudiera traer (lo que haya desde `#`).
- Si la URL no tiene ruta (por ejemplo `https://svaconsultores.com` o `https://svaconsultores.com?area=datos`), inserta `/` antes de la consulta para que quede `https://svaconsultores.com/` o `https://svaconsultores.com/?area=datos`.
- Añade `#contacto` al final, **sin** tocar la ruta ni la consulta.
- Usa `parse_url` o una expresión simple; menos de 15 líneas. Si necesitas una función auxiliar, que sea privada en la misma clase.

### 2. Zonas táctiles (solo clases de Tailwind; no cambies textos, colores ni estructura)
- `summary` "Ver servicios": añade `min-h-[44px]`. Mantiene `flex items-center`.
- Enlace "Ver el área": añade `min-h-[44px]`. Ya es `inline-flex items-center`.
- Migas de pan "Inicio" y "Áreas": `inline-flex items-center min-h-[44px]`. La línea de migas puede crecer en alto, pero no debe partirse de forma distinta a como lo hace hoy.
- Botón "Menú": `min-h-[44px]`.
- Enlaces del menú móvil: `min-h-[44px] flex items-center` (o `py-3` en lugar de `py-2`, lo que dé 44 px).
- Al aumentar la altura, compensa el espacio vertical (por ejemplo, reduce `pt-5` a `pt-3` encima de "Ver el área") para que la tarjeta no crezca más de 16 px.
- No cambies nada a partir de `sm:` (escritorio y tableta).

## Restricciones técnicas
- CERO EMOJIS, sin excepción: ni en interfaz, textos, código, comentarios, logs, consola, commits, docs, tests, datos semilla o nombres de archivo. Iconos solo en SVG.
- Marca de la firma (paleta `sv-*`, radios `rounded-boton` y `rounded-tarjeta`, Source Sans 3). No uses la marca Ualdo.
- No toques el middleware `UseCloudflareClientIp`, `bootstrap/app.php`, `ContactController.php`, el JSON-LD, los textos, IndexNow, `Dockerfile` ni `docker/`.
- Funciones de menos de 50 líneas. Sin dependencias nuevas.

## Tests

`tests/Feature/ContactTest.php` (amplía). Para cada caso, envía un formulario incompleto (sin `email`) con la cabecera `Referer` indicada y comprueba la redirección:
- `https://svaconsultores.com/` redirige a `https://svaconsultores.com/#contacto`.
- `https://svaconsultores.com/?area=datos` redirige a `https://svaconsultores.com/?area=datos#contacto`.
- `https://svaconsultores.com/areas/derecho-civil` redirige a `https://svaconsultores.com/areas/derecho-civil#contacto`.
- `https://svaconsultores.com/#contacto` redirige a `https://svaconsultores.com/#contacto` (no se duplica el fragmento).

Los tests de redirección tras un envío válido (brief 09) siguen pasando.

`tests/Feature/HomePageTest.php` y `AreaPagesTest.php` (amplía): el HTML contiene `min-h-[44px]` en "Ver servicios", "Ver el área", el botón "Menú" y las migas de pan. Busca el texto del elemento y la clase en la misma etiqueta.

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

**Prueba manual en móvil.** Con `php artisan serve` y el navegador en modo dispositivo a 375 px, abre `/` y `/areas/derecho-civil`. Ejecuta en la consola:
```js
[...document.querySelectorAll('a,button,summary')].filter(e=>e.offsetParent).map(e=>[e.textContent.trim().slice(0,20),Math.round(e.getBoundingClientRect().height)]).filter(x=>x[1]<44)
```
No debe listar ninguno de los elementos de la tabla de la sección B. Los enlaces en línea dentro de párrafos pueden aparecer. Confirma también que `document.documentElement.scrollWidth` es igual a `clientWidth`, es decir, que no hay desbordamiento horizontal.

## Criterios de aceptación
- [ ] Un envío con error vuelve a la misma URL (ruta y consulta intactas) seguida de `#contacto`, sin barra añadida.
- [ ] El fragmento `#contacto` no se duplica.
- [ ] Los controles de la sección B miden al menos 44 px de alto a 375 px.
- [ ] Sin desbordamiento horizontal a 320 y 375 px; el aspecto en escritorio no cambia.
- [ ] Todos los tests pasan; Pint y el build sin errores; cero emojis; sin dependencias nuevas.
