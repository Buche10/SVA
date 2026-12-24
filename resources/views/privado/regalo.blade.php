<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow,noarchive">
<meta name="referrer" content="no-referrer">
<title>Santamaría Velasco &amp; Asociados</title>
<style>
html,body{height:100%;margin:0;background:#1d2a44;color:#fff}
body{display:grid;place-items:center;font:500 18px/1.5 Poppins,"Segoe UI",sans-serif;text-align:center}
p{padding:24px;max-width:32ch}
</style>
</head>
<body>
<p id="estado" role="status">Abriendo…</p>
<noscript><p>Active JavaScript para abrir esta página.</p></noscript>
<script>
// El contenido está cifrado (AES-256-GCM). La clave va después de # en el enlace y nunca llega al servidor.
(async () => {
  const estado = document.getElementById('estado');
  const base64 = t => Uint8Array.from(atob(t), c => c.charCodeAt(0));
  let datos;
  try {
    const clave = location.hash.slice(1).replace(/-/g, '+').replace(/_/g, '/');
    if (!clave) throw 0;
    const llave = await crypto.subtle.importKey('raw', base64(clave), 'AES-GCM', false, ['decrypt']);
    const r = await fetch(@json($archivo));
    if (!r.ok) { estado.textContent = 'No se pudo cargar. Intente de nuevo en un momento.'; return; }
    const b = new Uint8Array(await r.arrayBuffer());
    const claro = await crypto.subtle.decrypt({ name: 'AES-GCM', iv: b.slice(0, 12) }, llave, b.slice(12));
    datos = JSON.parse(await new Response(new Blob([claro]).stream().pipeThrough(new DecompressionStream('gzip'))).text());
  } catch (e) {
    estado.textContent = 'Este enlace está incompleto. Pida que se lo envíen de nuevo.';
    return;
  }
  window.IMG = {};
  for (const [ruta, [tipo, b64]] of Object.entries(datos.img)) window.IMG[ruta] = URL.createObjectURL(new Blob([base64(b64)], { type: tipo }));
  document.open(); document.write(datos.html); document.close();
})();
</script>
</body>
</html>
