# Brief 08 (corrección): IP real del visitante aunque Traefik reescriba X-Forwarded-For

> Fecha: 2026-12-18 · Repo: `C:\laragon\www\santamaria-velasco`, rama `docs/briefs-01-03` (briefs 01 a 07 construidos, sin commit). Alrededor de 2 horas. Corrige un hallazgo HIGH de la auditoría del brief 07. El fallo es del diseño del brief 07, no de su construcción.

## Contexto

Este sitio es de **Santamaría Velasco & Asociados**, la firma de abogados, con marca propia (no Ualdo). Es Laravel 12 con Blade renderizado en el servidor. Se publica en `https://svaconsultores.com` con esta cadena: cliente, Cloudflare (proxy), Traefik (proxy de Coolify, servidor `91.98.238.211`), nginx + php-fpm y Laravel.

El brief 07 hizo que Laravel confíe en los rangos privados (Traefik) y en los de Cloudflare (`app/Support/CloudflareIps::RANGES`, revisados contra la lista oficial: 22 rangos, coinciden). La idea era que Laravel recorriera `X-Forwarded-For` (XFF) y encontrara la IP del visitante.

**El problema.** Eso solo funciona si Traefik **conserva** el XFF que manda Cloudflare. Por defecto, Traefik no confía en los encabezados `X-Forwarded-*` que llegan de IP que no están en su lista `forwardedHeaders.trustedIPs`: los descarta y escribe un XFF nuevo con la IP que ve, que es la del nodo de Cloudflare. Si la configuración de Traefik en Coolify no tiene los rangos de Cloudflare en `trustedIPs` (ni `forwardedHeaders.insecure=true`), en producción pasa esto:
- Laravel recibe `REMOTE_ADDR` = Traefik (de confianza) y `XFF` = IP de Cloudflare (también de confianza). Como todos los saltos son de confianza, `$request->ip()` devuelve la IP de Cloudflare.
- El limitador `contacto` (20 envíos por día por IP, en `app/Providers/AppServiceProvider.php`) junta a todos los visitantes que pasan por el mismo nodo de Cloudflare y puede bloquear el formulario a clientes reales.
- `leads.ip_address` guarda la IP de Cloudflare.

Los tests del brief 07 (`tests/Feature/TrustedProxiesTest.php`) pasan porque simulan un XFF que ya trae la IP del visitante, y eso es justo lo que Traefik no entrega con su configuración por defecto. No hay forma de comprobar la configuración real de Traefik desde el repo.

**La solución, que no depende de Traefik.** Cloudflare manda siempre el encabezado `CF-Connecting-IP` con la IP del visitante, y Traefik no lo toca. Si la IP que resolvió Laravel pertenece a Cloudflare, la petición pasó por Cloudflare y ese encabezado es fiable. Si alguien entra directo al servidor y falsifica `CF-Connecting-IP`, la IP resuelta será la suya (no una de Cloudflare) y el encabezado se ignora.

Lee primero: `bootstrap/app.php`, `app/Support/CloudflareIps.php`, `app/Providers/AppServiceProvider.php`, `app/Http/Controllers/ContactController.php`, `tests/Feature/TrustedProxiesTest.php`, `tests/Feature/ContactTest.php`, `docs/DESPLIEGUE.md`.

## Objetivo

`$request->ip()` devuelve la IP del visitante con cualquier configuración de Traefik, tanto si conserva el XFF de Cloudflare como si lo reescribe. Un `CF-Connecting-IP` falsificado en una petición que no viene de Cloudflare no tiene ningún efecto. El limitador y `leads.ip_address` usan la IP real.

## Requerimientos

### 1. Middleware `app/Http/Middleware/UseCloudflareClientIp.php` (nuevo)
- `handle(Request $request, Closure $next)`:
  1. `$resolved = $request->ip();`
  2. Si `$resolved` es una IP **y** `IpUtils::checkIp($resolved, CloudflareIps::RANGES)` **y** el encabezado `CF-Connecting-IP` existe y pasa `filter_var($valor, FILTER_VALIDATE_IP)`:
     - `$request->server->set('REMOTE_ADDR', $valor);`
     - `$request->headers->remove('X-Forwarded-For');`
  3. En cualquier otro caso no cambia nada.
  4. `return $next($request);`
- Como `REMOTE_ADDR` pasa a ser la IP del visitante (que no es un proxy de confianza), Symfony ya no lee el XFF y `$request->ip()` devuelve esa IP.
- No registres el valor del encabezado en los logs.
- Menos de 30 líneas, con un comentario que explique por qué es seguro: el encabezado solo se acepta si la petición ya resolvió a una IP de Cloudflare.

### 2. Registro
- En `bootstrap/app.php`, dentro de `withMiddleware`, agrega `$middleware->append(\App\Http\Middleware\UseCloudflareClientIp::class);` después de `trustProxies(...)`.
- Debe correr como middleware **global**, después de `TrustProxies` y antes del middleware de ruta `throttle:contacto`, para que el limitador ya vea la IP real.
- Mantén `trustProxies` como lo dejó el brief 07.

### 3. Documentación (`docs/DESPLIEGUE.md`, sección "IP real del visitante")
- Explica los dos casos: Traefik conserva el XFF (si tiene los rangos de Cloudflare en `forwardedHeaders.trustedIPs`) o lo reescribe (configuración por defecto). Con el middleware, los dos dan la IP real.
- Indica que `CloudflareIps::RANGES` se usa en dos sitios (proxies de confianza y middleware) y que hay que revisarlo cuando Cloudflare cambie sus rangos.
- Agrega la comprobación posterior al despliegue: enviar el formulario desde un teléfono con datos móviles y confirmar que `leads.ip_address` **no** está dentro de los rangos de Cloudflare.

## Restricciones técnicas
- CERO EMOJIS, sin excepción: ni en interfaz, textos, código, comentarios, logs, consola, commits, docs, tests, datos semilla o nombres de archivo. Iconos solo en SVG.
- Seguridad:
  - `CF-Connecting-IP` solo se acepta cuando la IP resuelta pertenece a Cloudflare;
  - nunca se confía en `'*'`;
  - el valor se valida como IP antes de usarlo;
  - no se escribe en los logs.
- Diseño: funciones de menos de 50 líneas, archivos de menos de 800 líneas.
- Sin dependencias nuevas. No toques vistas, textos, JSON-LD, IndexNow, `Dockerfile` ni `docker/`.

## Tests (PHPUnit)

`tests/Feature/TrustedProxiesTest.php` (amplía; usa la misma ruta de prueba que devuelve `$request->ip()`):
- **Traefik reescribe el XFF (caso por defecto):** `REMOTE_ADDR=10.0.0.5`, `X-Forwarded-For: 172.64.10.1`, `CF-Connecting-IP: 203.0.113.7`. La IP es `203.0.113.7`.
- **Traefik conserva el XFF:** `REMOTE_ADDR=10.0.0.5`, `X-Forwarded-For: 203.0.113.7, 172.64.10.1`, `CF-Connecting-IP: 203.0.113.7`. La IP es `203.0.113.7`.
- **Entrada directa con encabezado falso:** `REMOTE_ADDR=10.0.0.5`, `X-Forwarded-For: 198.51.100.20` (lo puso Traefik con la IP del atacante), `CF-Connecting-IP: 1.2.3.4`. La IP es `198.51.100.20`.
- **Encabezado inválido desde Cloudflare:** `REMOTE_ADDR=10.0.0.5`, `X-Forwarded-For: 172.64.10.1`, `CF-Connecting-IP: no-es-ip`. La IP sigue siendo `172.64.10.1`; no hay error.
- **IPv6:** `REMOTE_ADDR=10.0.0.5`, `X-Forwarded-For: 2606:4700::1`, `CF-Connecting-IP: 2001:db8::7`. La IP es `2001:db8::7`.
- Los tres tests que ya existen siguen pasando.

`tests/Feature/ContactTest.php` (amplía, con `Http::fake()`):
- **Dos visitantes por el mismo nodo de Cloudflare cuentan por separado:** con `REMOTE_ADDR=10.0.0.5` y `X-Forwarded-For: 172.64.10.1` en todos los envíos, el visitante A (`CF-Connecting-IP: 203.0.113.7`) hace 5 envíos válidos en un minuto y el sexto recibe 429; el visitante B (`CF-Connecting-IP: 203.0.113.8`) envía justo después y recibe 302.
- **Se guarda la IP real:** un envío con esos encabezados guarda `leads.ip_address = 203.0.113.7`.

Cobertura del 100 % del middleware (es corto y es de seguridad).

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
git grep -n "legal.ualdocorp.com" -- app config resources routes public tests ':!tests/Unit/DomainReferencesTest.php'
```
(no debe devolver nada; se excluye el test que busca justamente ese texto)
```bash
git grep --untracked -I -nP "[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]" -- app config resources routes public tests docs
```
(no debe devolver nada)

## Criterios de aceptación
- [ ] `$request->ip()` es la IP del visitante tanto si Traefik conserva el XFF como si lo reescribe.
- [ ] Un `CF-Connecting-IP` falsificado en una petición directa no cambia la IP.
- [ ] Un `CF-Connecting-IP` inválido se ignora sin error.
- [ ] El limitador `contacto` cuenta por separado a dos visitantes que pasan por el mismo nodo de Cloudflare.
- [ ] `leads.ip_address` guarda la IP real.
- [ ] `docs/DESPLIEGUE.md` explica los dos casos y la comprobación posterior al despliegue.
- [ ] Todos los tests pasan; Pint y el build sin errores; cero emojis; sin dependencias nuevas.

## Paso manual (responsable del sitio, después de desplegar con Cloudflare)
Enviar el formulario desde un teléfono con datos móviles (sin wifi) y confirmar en la base que `leads.ip_address` es la IP pública del teléfono, no una de los rangos de Cloudflare. Si sale una IP de Cloudflare, revisar que el middleware esté registrado y que Cloudflare tenga el proxy activo (nube naranja).
