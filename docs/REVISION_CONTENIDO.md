# Revisión y publicación del contenido nuevo

Todo el contenido nuevo está en **borrador**. Se ve en local y en pruebas, con una marca "Borrador", y **no aparece en producción** hasta que se publique.

## Cómo ver los borradores

- En local (`APP_ENV=local`) y en pruebas se ven siempre.
- En cualquier otro entorno: `MOSTRAR_BORRADORES=true` en el `.env`.
- En producción no lo actives: publica pieza por pieza.

## Cómo publicar una pieza

1. Revisa el texto (archivos `.md` en `resources/content/` o el texto en `config/contenido.php`).
2. Confirma el autor (`autor`, slug del socio) y la fecha (`fecha`).
3. Cambia `'estado' => 'borrador'` por `'estado' => 'publicado'`.
4. Si cambió el contenido del sitio, actualiza `updated_at` en `config/firm.php` y la línea "Última actualización" de `public/llms.txt`.
5. Corre `php artisan test`.

## Qué revisar

| Pieza | Dónde | Qué confirmar |
| --- | --- | --- |
| Página completa LOPDP | `resources/content/areas/proteccion-de-datos-lopdp.md` + `config/contenido.php` (areas) | Plazos (5 días para notificar), rangos de multas, supuestos del DPO, autor |
| Página completa SEPS | `resources/content/areas/cooperativas-seps.md` | Umbral del segmento 1 (80 millones), nombres de normas y entidades, autor |
| Página completa Laboral | `resources/content/areas/derecho-laboral.md` | Fechas de pago de décimos, fondos de reserva, artículos 172, 173, 185 y 188, prescripción, autor |
| 3 guías del Observatorio | `resources/content/observatorio/*.md` + `config/contenido.php` (observatorio) | Texto, autor y fecha de cada guía |
| Glosario (20 términos) | `config/contenido.php` (glosario) | Cada definición |
| Planes de iguala | `config/contenido.php` (planes) | Nombres, qué incluye cada plan, precio (opcional, `null` lo oculta) |
| Clientes SAC, Chim, Ognifer | `config/firm.php` (clients) | Nombre exacto y logo en `public/branding/clients/`; luego `estado => publicado` |
| Calculadora laboral | `config/laboral.php` | SBU 2026 ($482) y agregar 2027 cuando se publique |
| Política de privacidad y cookies | `resources/views/firm/legal/` | Revisión jurídica (ya están publicadas) |

## Datos que faltan (se muestran solos al llenarlos)

- `config/firm.php` → `contact`: `email`, `street_address`, `opening_hours`, `opening_hours_text`, `map_url`, `geo`.
- `config/firm.php` → `team.*.linkedin`.
- `config/contenido.php` → `cifras` (con `valor => null` no se muestran), `casos`, `resenas`.
