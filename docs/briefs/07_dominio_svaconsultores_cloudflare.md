# Brief 07: Publicar el sitio en svaconsultores.com con Cloudflare delante

> Fecha: 2026-12-18 · Repo: `C:\laragon\www\santamaria-velasco`, rama `docs/briefs-01-03` (briefs 01 a 06 construidos y auditados, sin commit). Alrededor de medio día de código, más los pasos manuales de Cloudflare y Coolify.

## Contexto

Este sitio es de **Santamaría Velasco & Asociados**, la firma de abogados, con marca propia (no Ualdo). Es Laravel 12 con Blade renderizado en el servidor, sin JavaScript. Corre en Coolify, en un servidor propio (IP `91.98.238.211`), con el `Dockerfile` del repo (nginx + php-fpm + Postgres) detrás de Traefik.

**Decisiones del 2026-12-18:**
1. El dominio del sitio pasa a ser **`https://svaconsultores.com/`**, sin `www`. La zona ya existe en Cloudflare (servidores de nombres `meadow.ns.cloudflare.com` y `micah.ns.cloudflare.com`), pero todavía no tiene registros DNS.
2. **Cloudflare queda delante del servidor actual**, con proxy (DNS, HTTPS, caché de estáticos y protección). Laravel sigue en Coolify: Cloudflare no ejecuta PHP.
3. **`legal.ualdocorp.com` se apaga.** Hoy apunta directo al servidor (sin Cloudflare). Deja de responder cuando el nuevo dominio esté funcionando, sin redirección. La decisión es del responsable del sitio, que asume que se pierde lo que ese dominio tenga indexado.

Cómo usa hoy el código el dominio:
- El HTML, el JSON-LD, la canónica, el sitemap, `og:url` e IndexNow salen de `config('app.url')`, es decir, de la variable `APP_URL`. Cambiar el dominio ahí no requiere tocar código.
- Escriben `legal.ualdocorp.com` a mano: `public/llms.txt` (9 veces), `public/robots.txt:20` (línea `Sitemap:`), los tests (`tests/Feature/AreaPagesTest.php`, `HomePageTest.php`, `IndexNowPingTest.php`, `tests/Unit/FirmContentTest.php`, `IndexNowTest.php`), el fixture `tests/fixtures/schema-home.json` y `docs/DESPLIEGUE.md`.
- `bootstrap/app.php:17` confía solo en proxies de rangos privados (Traefik). **Con Cloudflare delante, eso rompe la IP del cliente.** La cadena pasa a ser cliente, Cloudflare, Traefik y Laravel. Laravel confía en Traefik, pero no en Cloudflare, así que `$request->ip()` devuelve la IP del nodo de Cloudflare y no la del visitante. Consecuencias:
  - el limitador `contacto` (20 envíos por día por IP) junta a todos los visitantes que pasan por el mismo nodo y puede bloquear a clientes reales;
  - el `ip_address` que se guarda en `leads` deja de ser la del visitante.

Lee primero: `bootstrap/app.php`, `app/Providers/AppServiceProvider.php` (limitador `contacto`), `app/Http/Controllers/ContactController.php`, `public/llms.txt`, `public/robots.txt`, `docs/DESPLIEGUE.md` y los tests citados.

## Objetivo

Con `APP_URL=https://svaconsultores.com`, todo el sitio (HTML, JSON-LD, sitemap, `robots.txt`, `llms.txt` e IndexNow) usa el nuevo dominio. No queda ninguna mención a `legal.ualdocorp.com` en código, tests ni archivos públicos. Detrás de Cloudflare, `$request->ip()` devuelve la IP real del visitante. `docs/DESPLIEGUE.md` explica paso a paso cómo publicar con Cloudflare y cómo apagar el dominio anterior.

## Requerimientos

### 1. IP real del visitante detrás de Cloudflare
- Crea `app/Support/CloudflareIps.php` con `public const RANGES = [...]`, que guarda los rangos publicados por Cloudflare. **Antes de escribirlos, compáralos con https://www.cloudflare.com/ips-v4 y https://www.cloudflare.com/ips-v6.** Si difieren, usa los oficiales. Al 2026-12-18 eran:
  - IPv4: `173.245.48.0/20`, `103.21.244.0/22`, `103.22.200.0/22`, `103.31.4.0/22`, `141.101.64.0/18`, `108.162.192.0/18`, `190.93.240.0/20`, `188.114.96.0/20`, `197.234.240.0/22`, `198.41.128.0/17`, `162.158.0.0/15`, `104.16.0.0/13`, `104.24.0.0/14`, `172.64.0.0/13`, `131.0.72.0/22`
  - IPv6: `2400:cb00::/32`, `2606:4700::/32`, `2803:f800::/32`, `2405:b500::/32`, `2405:8100::/32`, `2a06:98c0::/29`, `2c0f:f248::/32`
  - Agrega un comentario con las dos URL oficiales y la fecha de revisión.
- En `bootstrap/app.php`, `trustProxies(at: [...])` pasa a incluir los rangos privados actuales **más** `CloudflareIps::RANGES`. Actualiza el comentario: la cadena es cliente, Cloudflare, Traefik y Laravel.
- **No** confíes en el encabezado `CF-Connecting-IP` por sí solo ni en `'*'`. Con la lista de rangos, Laravel recorre `X-Forwarded-For` de derecha a izquierda y se queda con la primera IP en la que no confía. Si alguien entra directo al servidor y falsifica el encabezado, su IP real sigue siendo la que cuenta.

### 2. Dominio en archivos públicos
- `public/robots.txt`: la línea `Sitemap:` pasa a `Sitemap: https://svaconsultores.com/sitemap.xml`. Nada más cambia.
- `public/llms.txt`: cambia `https://legal.ualdocorp.com/` por `https://svaconsultores.com/` en la línea `Sitio:` y en las 8 URL de áreas. No cambies ningún otro texto ni la línea `Última actualización`.
- La línea de `llms.txt` sobre Ualdo Corp y el enlace a `https://ualdocorp.com` de `resources/views/firm/partials/ualdo.blade.php` **se mantienen**: hablan de Ualdo Corp, no del dominio del sitio.

### 3. Tests y fixture
- En todos los tests, cambia `legal.ualdocorp.com` por `svaconsultores.com`. Los valores esperados deben seguir saliendo de `config(['app.url' => 'https://svaconsultores.com'])`, igual que hoy.
- `tests/fixtures/schema-home.json`: regenéralo **solo** cambiando el dominio en sus URL. El test de salida idéntica debe seguir pasando. Si aparece cualquier otra diferencia, detente y repórtala: indicaría un cambio no previsto en el JSON-LD.
- `tests/Feature/TrustedProxiesTest.php` (nuevo), con una ruta de prueba registrada en el test que devuelva `$request->ip()`:
  - `REMOTE_ADDR=10.0.0.5` (Traefik) y `X-Forwarded-For: 203.0.113.7, 172.64.10.1` (visitante, Cloudflare): la IP es `203.0.113.7`.
  - `REMOTE_ADDR=10.0.0.5` y `X-Forwarded-For: 198.51.100.9, 203.0.113.7` (el primer valor es falso y el segundo es un visitante directo, que no es Cloudflare): la IP es `203.0.113.7`.
  - `REMOTE_ADDR=8.8.8.8` (sin proxy) con `X-Forwarded-For: 203.0.113.7`: la IP es `8.8.8.8`.
  - `CloudflareIps::RANGES` no está vacío y cada elemento es un CIDR válido (`IpUtils::checkIp` con una IP del propio rango, o una expresión regular para IPv4/IPv6 con `/n`).
- `tests/Unit/DomainReferencesTest.php` (nuevo): ningún archivo de `app/`, `config/`, `resources/`, `routes/`, `public/` (solo `.txt`, `.php`, `.blade.php`, `.xml`, `.svg`) ni `tests/` contiene `legal.ualdocorp.com`. Excluye este mismo test de la búsqueda.
- `tests/Feature/LlmsTxtTest.php` (amplía): contiene `Sitio: https://svaconsultores.com/`. `robots.txt` contiene `Sitemap: https://svaconsultores.com/sitemap.xml`.

### 4. `docs/DESPLIEGUE.md`
Reescribe el inicio para que el dominio sea `https://svaconsultores.com` y agrega estas secciones, con los pasos de la sección "Pasos manuales" de este brief:
- "Cloudflare (svaconsultores.com)": DNS, certificado, modo SSL, redirección de `www` y reglas de caché.
- "Coolify": dominio de la app y variables (`APP_URL=https://svaconsultores.com`).
- "Apagar legal.ualdocorp.com": en qué orden y qué se pierde.
- "IP real del visitante": por qué `CloudflareIps::RANGES` debe revisarse cuando Cloudflare publique cambios.
- Ajusta la sección de IndexNow: `APP_URL` debe ser el nuevo dominio y la clave se sirve en `https://svaconsultores.com/<clave>.txt`.

### 5. Lo que este brief NO cambia
No toques las vistas, el diseño, los textos de la firma, el JSON-LD (salvo que el dominio sale de `APP_URL`), el formulario, IndexNow, el `Dockerfile` ni `docker/nginx.conf`. Los briefs antiguos (`docs/briefs/01` a `06`) mencionan `legal.ualdocorp.com` como registro histórico: no los edites.

## Restricciones técnicas
- CERO EMOJIS, sin excepción: ni en interfaz, textos, código, comentarios, logs, consola, commits, docs, tests, datos semilla o nombres de archivo. Iconos solo en SVG.
- Marca de la firma; no uses la marca Ualdo.
- Seguridad:
  - confía solo en los rangos privados y en los de Cloudflare, nunca en `'*'`;
  - sin secretos en el código;
  - el formulario mantiene `@csrf`, el señuelo `website` y el limitador `contacto`;
  - **nunca se cachea el HTML en Cloudflare**: lleva el token CSRF y la cookie de sesión, y cachearlo mezclaría sesiones entre visitantes.
- Diseño: funciones de menos de 50 líneas, archivos de menos de 800 líneas, inmutabilidad.
- Sin dependencias nuevas.
- No ejecutes `php artisan indexnow:ping` ni hagas cambios en Cloudflare, Coolify o DNS: son pasos manuales del responsable del sitio.

## Tests
Los de la sección 3, más toda la suite existente en verde. Cobertura >= 80 % del código nuevo.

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
git grep -n "legal.ualdocorp.com" -- app config resources routes public tests
```
(no debe devolver nada)
```bash
git grep --untracked -I -nP "[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]" -- app config resources routes public tests docs
```
(no debe devolver nada)

## Criterios de aceptación
- [ ] Con `APP_URL=https://svaconsultores.com`, la canónica, `og:url`, el JSON-LD, el sitemap e IndexNow usan el nuevo dominio.
- [ ] `robots.txt` y `llms.txt` apuntan a `svaconsultores.com`; el enlace a Ualdo Corp se mantiene.
- [ ] Ninguna mención a `legal.ualdocorp.com` en `app`, `config`, `resources`, `routes`, `public` ni `tests`.
- [ ] Detrás de Cloudflare y Traefik, `$request->ip()` es la IP del visitante; un `X-Forwarded-For` falsificado no la cambia.
- [ ] El JSON-LD sigue idéntico salvo el dominio.
- [ ] `docs/DESPLIEGUE.md` describe la publicación con Cloudflare, Coolify y el apagado del dominio anterior.
- [ ] Todos los tests pasan; Pint y el build sin errores; cero emojis; sin dependencias nuevas.

## Pasos manuales (los hace el responsable del sitio, después de construir y desplegar este cambio)

En este orden:

1. **Coolify:** en la app del sitio, agrega el dominio `https://svaconsultores.com` (mantén `legal.ualdocorp.com` hasta el paso 7) y cambia `APP_URL=https://svaconsultores.com`. Despliega.
2. **Cloudflare, zona `svaconsultores.com`, DNS:**
   - registro `A` `@` a `91.98.238.211`, **solo DNS (nube gris)** por ahora;
   - registro `CNAME` `www` a `svaconsultores.com`, con proxy (nube naranja).
3. Espera a que Coolify (Traefik) obtenga el certificado de Let's Encrypt para `svaconsultores.com` y comprueba que `https://svaconsultores.com/` responde 200 con el certificado válido.
4. **Cloudflare:** cambia el registro `@` a **con proxy (nube naranja)**. En SSL/TLS, modo **Full (strict)**. Activa "Always Use HTTPS".
5. **Cloudflare, Rules:** una regla de redirección `www.svaconsultores.com/*` a `https://svaconsultores.com/${1}` con 301, conservando la ruta y la consulta.
6. **Cloudflare, caché y bots:**
   - no crees reglas "Cache Everything" ni "Cache HTML": el HTML no debe cachearse;
   - en "AI Crawl Control" / "Block AI bots", deja permitidos OAI-SearchBot, GPTBot, ChatGPT-User, ClaudeBot, PerplexityBot y Bingbot;
   - deja desactivado Bot Fight Mode si bloquea el formulario (prueba un envío real).
7. **Apagar `legal.ualdocorp.com`:** cuando los pasos 1 a 6 funcionen, quita ese dominio de la app en Coolify y borra su registro DNS donde esté la zona `ualdocorp.com`. Desde ese momento ese dominio deja de responder. **No** toques `ualdocorp.com` ni sus otros subdominios.
8. **Buscadores:**
   - en Google Search Console, agrega la propiedad `svaconsultores.com` (verificación por DNS en Cloudflare), envía `https://svaconsultores.com/sitemap.xml` y configura `GOOGLE_SITE_VERIFICATION` si usas la meta;
   - en Bing Webmaster Tools, agrega `svaconsultores.com` y envía el mismo sitemap;
   - en Coolify, configura `php artisan indexnow:ping` como comando posterior al despliegue y lanza un despliegue para avisar del nuevo dominio.
9. **Comprobación final:**
   - `https://svaconsultores.com/` responde con encabezado `cf-ray` (pasa por Cloudflare);
   - `https://www.svaconsultores.com/` redirige con 301;
   - `/sitemap.xml` lista el nuevo dominio;
   - un envío del formulario llega al CRM con la IP real en `leads.ip_address`.
