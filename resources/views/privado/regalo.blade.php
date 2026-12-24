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
body{align-content:center}
p{padding:24px;max-width:32ch}
form{display:grid;gap:10px;width:min(88vw,360px);text-align:left;font-size:16px}
form[hidden]{display:none}
input{font:16px sans-serif;padding:13px;border:0;border-radius:10px;width:100%;box-sizing:border-box}
button{font:700 17px Poppins,sans-serif;min-height:48px;border:0;border-radius:10px;background:#c9a57d;color:#1d2a44;cursor:pointer}
</style>
</head>
<body>
<p id="estado" role="status">Abriendo…</p>
<form id="pegar" hidden>
<label for="enlace">Enlace completo</label>
<input id="enlace" autocomplete="off" autocapitalize="off" spellcheck="false">
<button>Abrir</button>
</form>
<noscript><p>Active JavaScript para abrir esta página.</p></noscript>
<script>
// El contenido está cifrado (AES-256-GCM). La clave va después de # en el enlace y nunca llega al servidor.
(() => {
  const estado = document.getElementById('estado'), form = document.getElementById('pegar'), campo = document.getElementById('enlace');
  // Acepta la clave aunque al copiar se le peguen espacios, comillas o texto, o pierda un guion inicial.
  const claves = texto => {
    try { texto = decodeURIComponent(texto); } catch (e) {}
    const trozo = texto.slice(texto.indexOf('#') + 1).replace(/[\u2010-\u2015\u2212]/g, '-').match(/[\w-]{42,}/);
    return trozo ? [trozo[0].slice(0, 43), '-' + trozo[0].slice(0, 42)].filter(c => c.length === 43) : [];
  };
  const bytes = c => Uint8Array.from(atob(c.replace(/-/g, '+').replace(/_/g, '/')), x => x.charCodeAt(0));
  const pide = texto => { estado.textContent = texto; form.hidden = false; };
  let archivo = null, ocupado = false;

  async function abre(texto) {
    if (ocupado) return;
    const posibles = claves(texto);
    if (!posibles.length) return pide('Al enlace le falta una parte. Pegue aquí el enlace completo, tal como se lo enviaron.');
    ocupado = true; form.hidden = true; estado.textContent = 'Abriendo…';
    try {
      if (!archivo) { const r = await fetch(@json($archivo)); if (!r.ok) throw 0; archivo = new Uint8Array(await r.arrayBuffer()); }
    } catch (e) { ocupado = false; return pide('No se pudo descargar. Revise su conexión e intente de nuevo.'); }
    let claro = null;
    for (const c of posibles) {
      try {
        const llave = await crypto.subtle.importKey('raw', bytes(c), 'AES-GCM', false, ['decrypt']);
        claro = await crypto.subtle.decrypt({ name: 'AES-GCM', iv: archivo.slice(0, 12) }, llave, archivo.slice(12));
        break;
      } catch (e) {}
    }
    ocupado = false;
    if (!claro) return pide('Ese enlace no coincide. Pegue aquí el enlace completo, tal como se lo enviaron.');
    const largo = new DataView(claro).getUint32(0), datos = JSON.parse(new TextDecoder().decode(new Uint8Array(claro, 4, largo)));
    window.IMG = {};
    for (const [ruta, [tipo, desde, tam]] of Object.entries(datos.img)) window.IMG[ruta] = URL.createObjectURL(new Blob([new Uint8Array(claro, 4 + largo + desde, tam)], { type: tipo }));
    removeEventListener('hashchange', alCambiar);
    document.open(); document.write(datos.html); document.close();
  }
  // Pegar el enlace en una pestaña ya abierta solo cambia el #: no recarga la página.
  const alCambiar = () => abre(location.hash);
  addEventListener('hashchange', alCambiar);
  form.onsubmit = e => { e.preventDefault(); abre(campo.value); };
  abre(location.hash);
})();
</script>
</body>
</html>
