# Despliegue en producción (`https://svaconsultores.com`)

El sitio de **Santamaría Velasco & Asociados** se despliega en Coolify (`nginx` + `php-fpm` + PostgreSQL, servidor `91.98.238.211` detrás de Traefik) con Cloudflare delante como proxy y DNS para `https://svaconsultores.com` (sin `www`).

## Coolify

1. En la aplicación del sitio, agrega el dominio `https://svaconsultores.com` (mantén `legal.ualdocorp.com` temporalmente hasta verificar Cloudflare).
2. Configura las variables de entorno:
   - `APP_URL=https://svaconsultores.com`
   - `UALDO_LEADS_URL` y `UALDO_LEADS_SECRET` (ver sección de CRM)
   - `GOOGLE_SITE_VERIFICATION` (opcional, si se usa la meta etiqueta de verificación)
3. Despliega la aplicación.

## Cloudflare (`svaconsultores.com`)

1. **DNS:**
   - Registro `A` `@` -> `91.98.238.211`, inicialmente **solo DNS (nube gris)** mientras Coolify/Traefik emite el certificado de Let's Encrypt para `svaconsultores.com`.
   - Registro `CNAME` `www` -> `svaconsultores.com`, con proxy (nube naranja).
   - Una vez que `https://svaconsultores.com/` responda 200 con certificado válido, cambia el registro `@` a **con proxy (nube naranja)**.
2. **SSL/TLS:** modo **Full (strict)** y **Always Use HTTPS** activado.
3. **Rules (redirección de `www`):** regla de redirección `www.svaconsultores.com/*` -> `https://svaconsultores.com/${1}` con código `301`, conservando ruta y consulta.
4. **Caché:** **nunca** crees reglas *Cache Everything* ni *Cache HTML*. El HTML incluye el token `@csrf` y la cookie de sesión; cachearlo en Cloudflare mezclaría sesiones entre visitantes.
5. **Bots e IA:** en *AI Crawl Control* / *Block AI bots*, deja permitidos `OAI-SearchBot`, `GPTBot`, `ChatGPT-User`, `ClaudeBot`, `PerplexityBot` y `Bingbot`. Desactiva *Bot Fight Mode* si llega a bloquear envíos reales del formulario.

## Apagar `legal.ualdocorp.com`

Cuando `https://svaconsultores.com/` responda con encabezado `cf-ray`, `www` redirija con `301` y un envío de prueba del formulario funcione:

1. Quita `legal.ualdocorp.com` de la configuración de dominios en Coolify.
2. Borra el registro DNS de `legal` en la zona `ualdocorp.com` (sin tocar `ualdocorp.com` ni sus otros subdominios).

Desde ese momento `legal.ualdocorp.com` deja de responder sin redirección, asumiendo la pérdida de lo indexado bajo ese subdominio.

## IP real del visitante

En producción la cadena de red es: **cliente -> Cloudflare -> Traefik -> Laravel**.

- Si Traefik tiene los rangos de Cloudflare en `forwardedHeaders.trustedIPs`, conserva `X-Forwarded-For` con la IP del visitante.
- Con la configuración por defecto de Traefik, descarta `X-Forwarded-For` y lo reescribe con la IP del nodo de Cloudflare.

Para que funcione en ambos casos, `bootstrap/app.php` confía en los rangos privados (Traefik) y en `App\Support\CloudflareIps::RANGES`, y el middleware `UseCloudflareClientIp` lee `CF-Connecting-IP` únicamente cuando la IP resuelta pertenece a Cloudflare. Así `$request->ip()` devuelve siempre la IP real del visitante (necesaria para el limitador `contacto` y `leads.ip_address`), e ignora el encabezado si alguien entra directo al servidor falsificándolo.

`CloudflareIps::RANGES` se usa en ambos puntos (`trustProxies` y `UseCloudflareClientIp`). Si Cloudflare publica cambios en `https://www.cloudflare.com/ips-v4` o `https://www.cloudflare.com/ips-v6`, actualiza `app/Support/CloudflareIps.php`.

**Comprobación posterior al despliegue:** envía el formulario desde un teléfono con datos móviles (sin wifi) y confirma en la base de datos que `leads.ip_address` corresponde a la IP pública del teléfono y **no** a un rango de Cloudflare.

## IndexNow (aviso a buscadores tras desplegar)

El comando `php artisan indexnow:ping` lee las URLs desde `Sitemap::xml()`, arma el payload con la clave pública servida en `https://svaconsultores.com/b034162988c2d3d564f4ea5f1d526329.txt` y las envía a `https://api.indexnow.org/indexnow`.

### Configuración en Coolify

1. Asegúrate de tener `APP_URL=https://svaconsultores.com` en las variables de entorno.
2. En **Post-deployment command** agrega:

   ```bash
   php artisan indexnow:ping
   ```

No lo agregues a `docker/entrypoint.sh`: el entrypoint se ejecuta en cada reinicio del contenedor y enviaría avisos a IndexNow aunque no haya habido cambios.

### Comportamiento ante errores o entornos locales

- Si `APP_URL` no empieza por `https://` o apunta a `localhost` / `127.0.0.1`, el comando termina con código `1` sin enviar ninguna petición.
- Si IndexNow responde con un error HTTP o falla la conexión, el comando informa el error con código `1`, pero el despliegue ya quedó publicado.

## Reenvío al CRM

Las variables `UALDO_LEADS_URL` y `UALDO_LEADS_SECRET` deben estar configuradas en Coolify para reenviar las consultas al CRM de Ualdo. Si falta alguna de las dos, las consultas se guardan igualmente en la base de datos local, pero no llegan al CRM.
