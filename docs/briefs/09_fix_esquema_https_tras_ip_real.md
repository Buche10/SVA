# Brief 09 (corrección): el cambio de IP real no debe romper HTTPS ni el host

> Fecha: 2026-12-18 · Repo: `C:\laragon\www\santamaria-velasco`, rama `docs/briefs-01-03` (briefs 01 a 08 construidos, sin commit). Alrededor de 1 hora. Corrige un hallazgo CRITICAL de la auditoría del brief 08. El fallo es del diseño del brief 08, no de su construcción.

## Contexto

Este sitio es de **Santamaría Velasco & Asociados**, la firma de abogados. Es Laravel 12 con Blade renderizado en el servidor, publicado en `https://svaconsultores.com`. La cadena es: cliente, Cloudflare (proxy), Traefik (Coolify) y nginx + php-fpm, que reciben HTTP sin cifrar dentro del contenedor.

- `bootstrap/app.php` confía en los rangos privados (Traefik) y en `App\Support\CloudflareIps::RANGES`. Gracias a eso Laravel respeta `X-Forwarded-Proto`, `X-Forwarded-Host` y `X-Forwarded-Port`, y genera las URL con `https://svaconsultores.com`. Si no lo hiciera, `@vite` emitiría `http://` en una página `https://` y el navegador bloquearía la hoja de estilos (contenido mixto).
- El brief 08 agregó el middleware global `app/Http/Middleware/UseCloudflareClientIp.php`. Cuando la IP resuelta es de Cloudflare, hace `$request->server->set('REMOTE_ADDR', $cfIp)` y borra `X-Forwarded-For`.

**El problema, medido el 2026-12-18 con `php artisan serve` y estos encabezados:** `X-Forwarded-Proto: https`, `X-Forwarded-Host: svaconsultores.com`, `X-Forwarded-Port: 443`, `X-Forwarded-For: 172.64.10.1` y `CF-Connecting-IP: 203.0.113.7`.

| Caso | Hoja de estilos generada |
|---|---|
| Sin `CF-Connecting-IP` (el middleware no actúa) | `https://svaconsultores.com/build/assets/app-....css` |
| Con `CF-Connecting-IP` (el middleware actúa) | `http://127.0.0.1:8765/build/assets/app-....css` |

Al cambiar `REMOTE_ADDR` por la IP del visitante, la petición deja de venir de un proxy de confianza. Symfony ignora entonces **todos** los `X-Forwarded-*`: el esquema pasa a `http` y el host pasa a ser el interno. En producción, con Cloudflare delante, todas las peticiones de visitantes llevan `CF-Connecting-IP`. Resultado:
- el CSS se pediría por `http://` y el navegador lo bloquearía, así que el sitio se vería sin estilos;
- todos los enlaces de `route()` y `url()` saldrían con `http://`;
- la redirección tras enviar el formulario iría a `http://`.

Los tests del brief 08 no lo detectaron porque nunca enviaron `X-Forwarded-Proto` junto con `CF-Connecting-IP`.

## Objetivo

La IP real del visitante se conserva (todo lo del brief 08 sigue valiendo) **sin** perder el esquema, el host ni el puerto que llegan de los proxies de confianza. Con Cloudflare delante, las URL generadas son `https://svaconsultores.com/...`.

## Requerimientos

### 1. Cambiar la técnica del middleware (`UseCloudflareClientIp.php`)
- **No** modifiques `REMOTE_ADDR` ni borres encabezados.
- Si se cumplen las mismas condiciones que hoy (la IP resuelta es de Cloudflare y `CF-Connecting-IP` es una IP válida), reescribe solo el `X-Forwarded-For` así:
  ```php
  $request->headers->set('X-Forwarded-For', $cfIp.', '.$resolved);
  ```
- `REMOTE_ADDR` sigue siendo Traefik, que es de confianza, así que Symfony sigue leyendo `X-Forwarded-Proto`, `-Host` y `-Port`. Al recorrer el XFF de derecha a izquierda, `$resolved` es de Cloudflare (de confianza) y el siguiente valor, `$cfIp`, es el visitante.
- Actualiza el comentario de la clase: explica por qué no se toca `REMOTE_ADDR`.
- Sigue sin registrar valores en los logs.

### 2. Tests (`tests/Feature/TrustedProxiesTest.php`)
Cambia la ruta de prueba para que devuelva JSON con `ip` (`$request->ip()`), `secure` (`$request->isSecure()`), `host` (`$request->getHost()`) y `root` (`url('/')`). En todos los casos existentes agrega los encabezados que pone Traefik en producción: `X-Forwarded-Proto: https`, `X-Forwarded-Host: svaconsultores.com` y `X-Forwarded-Port: 443`. Comprueba:
- **Traefik reescribe el XFF:** `REMOTE_ADDR=10.0.0.5`, `X-Forwarded-For: 172.64.10.1`, `CF-Connecting-IP: 203.0.113.7`. Debe dar `ip = 203.0.113.7`, `secure = true`, `host = svaconsultores.com` y `root = https://svaconsultores.com`.
- **Traefik conserva el XFF:** `X-Forwarded-For: 203.0.113.7, 172.64.10.1`. Mismo resultado.
- **IPv6:** `X-Forwarded-For: 2606:4700::1`, `CF-Connecting-IP: 2001:db8::7`. Debe dar `ip = 2001:db8::7` y `secure = true`.
- **Entrada directa con encabezado falso:** `X-Forwarded-For: 198.51.100.20`, `CF-Connecting-IP: 1.2.3.4`. Debe dar `ip = 198.51.100.20`.
- **Encabezado inválido:** `CF-Connecting-IP: no-es-ip`. Debe dar `ip = 172.64.10.1`, sin error.
- **Sin proxy:** `REMOTE_ADDR=8.8.8.8` con `X-Forwarded-For: 203.0.113.7` y `X-Forwarded-Proto: https`. Debe dar `ip = 8.8.8.8` y `secure = false`: no se confía en encabezados de un cliente directo.

`tests/Feature/HomePageTest.php` (amplía):
- `GET /` con `REMOTE_ADDR=10.0.0.5`, `X-Forwarded-For: 172.64.10.1`, `CF-Connecting-IP: 203.0.113.7`, `X-Forwarded-Proto: https`, `X-Forwarded-Host: svaconsultores.com` y `X-Forwarded-Port: 443`.
- La hoja de estilos de Vite empieza por `https://svaconsultores.com/build/` y ningún `href` ni `src` del HTML empieza por `http://` (se permiten los externos `https://`).

`tests/Feature/ContactTest.php`:
- Los dos tests del brief 08 (limitador por visitante e IP guardada en `leads`) siguen pasando.
- Agrega: con los mismos encabezados de producción, la redirección tras un envío válido apunta a `https://svaconsultores.com/#contacto`.

Cobertura del 100 % del middleware.

## Restricciones técnicas
- CERO EMOJIS, sin excepción: ni en interfaz, textos, código, comentarios, logs, consola, commits, docs, tests, datos semilla o nombres de archivo. Iconos solo en SVG.
- Seguridad: las condiciones para aceptar `CF-Connecting-IP` no cambian (IP resuelta de Cloudflare y valor que sea una IP válida). Nunca se confía en `'*'`. No se registran valores en los logs.
- No uses `URL::forceScheme('https')` ni `URL::forceRootUrl()` para esconder el problema: el esquema y el host tienen que salir de los proxies de confianza, igual que antes del brief 08.
- Sin dependencias nuevas. No toques vistas, textos, JSON-LD, IndexNow, `Dockerfile` ni `docker/`.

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

Prueba manual con el servidor local (`php artisan serve --port=8765`):
```bash
curl -s -H "X-Forwarded-Proto: https" -H "X-Forwarded-Host: svaconsultores.com" -H "X-Forwarded-Port: 443" -H "X-Forwarded-For: 172.64.10.1" -H "CF-Connecting-IP: 203.0.113.7" http://127.0.0.1:8765/ | grep -o 'href="[^"]*app-[^"]*\.css'
```
(debe devolver `href="https://svaconsultores.com/build/assets/app-....css`)

## Criterios de aceptación
- [ ] Con `CF-Connecting-IP`, `$request->ip()` es el visitante y `isSecure()`, el host y `url('/')` siguen saliendo de los proxies de confianza.
- [ ] La hoja de estilos y los enlaces internos se generan con `https://svaconsultores.com` cuando hay Cloudflare delante.
- [ ] Un cliente directo no puede forzar el esquema ni la IP con encabezados.
- [ ] El limitador por visitante y `leads.ip_address` siguen funcionando.
- [ ] Todos los tests pasan; Pint y el build sin errores; cero emojis; sin dependencias nuevas.

## Paso manual (después de desplegar con Cloudflare)
Además del envío desde un teléfono con datos móviles del brief 08: abrir `https://svaconsultores.com/` en una ventana privada y comprobar que el sitio se ve con estilos y que la consola del navegador no muestra errores de contenido mixto.
