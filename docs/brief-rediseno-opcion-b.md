# Brief de construcción: rediseño de la página principal (Opción B)

**Sitio:** Santamaría Velasco & Asociados (página única)
**Diseño aprobado:** Opción B · Colores de marca, en el lienzo [Maquetas rediseño SV & Asociados](https://claude.ai/artifact/RrmhRw1n3Z7pSUZTKVz3HR#artboard-OpcionB)
**Archivos principales:** `resources/js/Pages/Home.vue`, `resources/js/data/site.js`, `tailwind.config.js`, `resources/views/app.blade.php`, `public/llms.txt`, `public/sitemap.xml`

## 1. Objetivo

Que la página se vea más actual y segura de sí misma sin dejar el manual de marca:

- titulares mucho más grandes;
- el bronce como único acento fuerte;
- una sección de clientes con logos;
- el software a medida con cumplimiento legal presentado como un servicio propio.

## 2. Sistema visual

Se alinea el sitio con el manual de marca, que hoy no se sigue del todo.

| Elemento | Hoy | Nuevo |
| --- | --- | --- |
| Fondo de página | `sv-cream` #f7f4ee | `fondo` #f7f5f1 |
| Marino | #1e2b45 | sin cambio |
| Acento | `sv-gold-500` #b9986a | `bronce` #b49372 (fondos, bloques, botones) |
| Texto en bronce sobre claro | `sv-gold-600` #a8875a | `bronce-texto` #7d5f41 (el bronce del logo no llega al contraste mínimo) |
| Texto secundario | marino al 80 % | `tinta-suave` #5b6474 |
| Filetes y bordes | marino al 10 % | `filete` #dcd6cc |
| Tipografía de texto | Inter | Source Sans 3 (400, 600, 700, 800) |
| Titulares | Cormorant Garamond | Source Sans 3 en 800 con espaciado negativo; Cormorant queda para el logotipo, citas y testimonios |
| Esquinas | `rounded-2xl` y `rounded-full` | 2 px en botones, 4 px en tarjetas (máximo del manual) |

- Agregar estos colores como variables en `tailwind.config.js`. Se pueden mantener los nombres `sv-*` para no romper el resto del sitio.
- Cargar Source Sans 3 en `app.blade.php`, en lugar de Inter, desde el mismo proveedor de fuentes.
- **Trato de usted** en todo el texto, como pide el manual. Hoy el sitio tutea ("Agenda tu consulta", "Cuéntanos tu caso").
- Los íconos son de línea fina de 1.5 px, en marino o bronce. Sin balanzas ni martillos.

## 3. Secciones, en orden

1. **Cabecera.** Fondo crema y nombre de la firma en Cormorant con "& Asociados" en bronce-texto. Menú: Áreas · Clientes · Equipo, y botón marino "Agendar consulta". En celular, el menú se pliega.
2. **Portada.**
   - Rótulo: "AMBATO · COBERTURA NACIONAL".
   - Titular gigante (entre 64 y 148 px según la pantalla): "Derecho / para la era / de los **datos.**", con "datos." sobre un bloque bronce.
   - Texto debajo: "Protección de datos, gobernanza de IA, derecho empresarial y software a medida con el rigor de una firma con más de 15 años de trayectoria."
   - Botones: "Agendar consulta" (bronce) y "Diagnóstico LOPDP" (con borde).
   - A la derecha, una foto con un velo bronce encima (fusión multiplicar).
3. **Franja de clientes.** Fondo marino, rótulo "CONFÍAN EN NOSOTROS" en bronce y logos cuadrados de 112 px, cada uno con su fondo original. Se alimenta de `clients` en `site.js`; si la lista está vacía, la franja no aparece.
4. **Áreas de práctica.**
   - Título: "Derecho y tecnología. **Una** estrategia."
   - Cuadrícula de 3 columnas con 6 tarjetas blancas: Protección de datos · Gobernanza de IA · Empresa y cooperativas · Derecho constitucional · Derecho administrativo · Civil y laboral.
   - Cada tarjeta lleva ícono, título y una línea. Al hacer clic se despliega la lista completa de `practiceAreas`, para no perder el detalle que hay hoy.
5. **Software a medida.** Bloque marino a todo el ancho, debajo de las áreas. Título: "Software a medida, con **cumplimiento legal** desde el diseño". Texto: "Desarrollamos el sistema que su empresa necesita y lo entregamos alineado con la LOPDP, la firma electrónica y la normativa de su sector." Botón: "Cotizar un proyecto".
6. **Equipo.** Título "El equipo". Fotos cuadradas sobre una franja bronce que ocupa la mitad inferior de las fotos. Debajo de cada foto, nombre y cargo. Reutiliza `team` y sus fotos de `public/branding/team/`.
7. **Testimonios.** Carrusel con flechas anterior y siguiente, y texto de la cita en Cormorant. **No se muestra hasta tener testimonios reales y autorizados**; la lista `testimonials` empieza vacía.
8. **Llamado final.** Fondo bronce. Texto: "¿Su empresa ya cumple la LOPDP?" y botón marino "Agendar diagnóstico", que lleva al formulario.

**Secciones del sitio actual que se mantienen**, con el estilo nuevo, después del llamado final:

- herramientas (calculadora laboral);
- consultoría para empresas y sector público (`advisory`);
- manifiesto;
- Ualdo Corp;
- preguntas frecuentes;
- contacto (formulario, WhatsApp, campo trampa contra bots y consentimiento LOPDP);
- pie de página.

## 4. Cambios de datos (`resources/js/data/site.js`)

- **`practiceAreas`:** agregar estas dos áreas.
  - `constitucional`: "Acciones de protección, garantías jurisdiccionales y defensa de derechos."
  - `administrativo`: "Contratación pública, procedimientos y recursos ante la administración."

  Los textos son de la maqueta; **la firma debe validarlos** y completar la lista de servicios de cada área.
- **`software`:** una entrada nueva con el título, el texto y la lista de servicios. La lista la debe definir la firma.
- **`clients`:** una lista con `{ name, logo }`. Los logos van en `public/branding/clients/` con estos nombres:
  - `chimg.png` (Mega Ferretero CHIMG Importadores);
  - `sac.png` (SAC);
  - `menntun.png` (Menntun Instituto Superior Tecnológico);
  - `doble-filo.png` (Doble Filo).

  Los archivos están en el lienzo de maquetas. Si es posible, conviene pedir a cada cliente una versión en SVG o en PNG de alta resolución.
- **`testimonials`:** lista vacía.
- **`matterTypes`:** agregar Derecho constitucional, Derecho administrativo y Software a medida. Actualizar también la validación de `app/Http/Requests/StoreContactRequest.php`, si limita los valores permitidos.

## 5. Buscadores y fuentes para IA

Mantener sincronizados con `site.js`:

- en `app.blade.php`: `knowsAbout`, `OfferCatalog` (sumar Derecho constitucional, Derecho administrativo y Desarrollo de software a medida con cumplimiento legal), la descripción meta y las palabras clave;
- el bloque FAQPage, si se agregan preguntas;
- `public/llms.txt`: las nuevas áreas y el servicio de software.

## 6. Comportamiento

- **Contadores:** si se agrega una franja de cifras, que los números suban desde cero al entrar en pantalla. Mostrar solo cifras reales y comprobadas.
- **Movimiento reducido:** respetar `prefers-reduced-motion` en contadores y carrusel.
- **Celular:** el titular baja de tamaño sin cortarse, la portada se apila (texto y luego foto), y las tarjetas y el equipo pasan a una columna.
- **Accesibilidad:**
  - contraste de al menos 4.5:1 en el texto;
  - `alt` con el nombre exacto de cada cliente;
  - botones del carrusel con `aria-label`;
  - todo se puede usar con teclado.

## 7. Pendiente antes de publicar

- [ ] Confirmar por escrito que cada cliente autoriza mostrar su logo y su nombre en la web.
- [ ] Confirmar el nombre exacto de la ferretería: el logo dice "Mega Ferretero CHIMG Importadores".
- [ ] Validar los textos de Derecho constitucional, Derecho administrativo y Software a medida.
- [ ] Foto para la portada (equipo u oficina en Ambato; nada de fotos de banco de imágenes).
- [ ] Testimonios reales y autorizados (si no hay, la sección queda oculta).
- [ ] Correo de contacto (`contactInfo.email` sigue vacío).

## 8. Criterios de aceptación

- La página se ve como la Opción B en escritorio (1440 px) y en celular (390 px).
- No aparece ningún texto entre corchetes ni ningún dato inventado.
- El formulario de contacto sigue enviando y reenviando las consultas como hoy.
- `npm run build` termina sin errores.
- Los datos estructurados pasan la prueba de resultados enriquecidos de Google.
