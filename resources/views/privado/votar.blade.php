<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow,noarchive">
<meta name="theme-color" content="#0b0912">
<title>Votación en vivo</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;700;800;900&display=swap">
<style>
*{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%}
body{--pc:#5a2ca0;background:radial-gradient(ellipse 100% 55% at 50% 22%,var(--pc),transparent 78%) #0b0912;color:#fff;font:500 17px/1.4 Poppins,"Segoe UI",sans-serif;-webkit-tap-highlight-color:transparent}
main{min-height:100dvh;max-width:520px;margin:auto;padding:22px 20px calc(22px + env(safe-area-inset-bottom));display:flex;flex-direction:column;justify-content:center;text-align:center;gap:14px}
h1{font-weight:900;font-size:clamp(25px,min(9.5vw,5.6dvh),44px);line-height:1.04;letter-spacing:-.04em;color:#ffe09a;overflow-wrap:anywhere}
.emo{font-size:84px;line-height:1.1}
.nota{opacity:.85}
.chico{font-weight:700;font-size:15px}
form{display:grid;gap:12px;text-align:left}
label{font-weight:700;font-size:15px;display:grid;gap:6px}
input{font:800 22px Poppins,sans-serif;width:100%;padding:14px 16px;border:3px solid #f3c65b;border-radius:14px;background:#fff;color:#1d1d1b}
#cod{text-transform:uppercase;letter-spacing:.16em}
button{font:800 19px/1.15 Poppins,sans-serif;color:#fff;border:0;border-radius:16px;min-height:58px;padding:12px 18px;cursor:pointer}
button:focus-visible,input:focus-visible{outline:4px solid #62c9c8;outline-offset:2px}
.oro{background:linear-gradient(160deg,#ffe9a8,#e9b03f);color:#2a1a02}
.error{color:#ffb3ad;font-weight:700;min-height:1.4em}
.ops{display:grid;gap:12px}
.ops button{display:grid;grid-template-columns:44px 1fr;align-items:center;text-align:left;min-height:min(92px,12dvh);font-size:21px;gap:10px;transition:opacity .2s,transform .2s}
.ops button b{font-size:30px;line-height:1;text-align:center}
.o0{background:#c9252d}.o1{background:#1b62c4}.o2{background:#a66300}.o3{background:#1f7a35}
.ops.ya button{opacity:.32}.ops.ya .si{opacity:1;box-shadow:0 0 0 4px #ffe9a8}
.barra{height:10px;border-radius:9px;background:#fff3;overflow:hidden}.barra i{display:block;height:100%;width:100%;background:#f3c65b;transform-origin:0 50%}
ul{list-style:none;display:grid;gap:8px;text-align:left}
li{display:grid;grid-template-columns:30px 1fr;gap:8px;align-items:center;background:#ffffff1f;border-left:4px solid #f3c65b;border-radius:10px;padding:8px 12px;font-size:14px;line-height:1.25}
li>span:first-child{font-size:22px}
li b{display:block;font-weight:800;font-size:17px;color:#ffe09a}
</style>
</head>
<body>
<main id="app" aria-live="polite"><noscript>Activa JavaScript para votar.</noscript></main>
<script>
(() => {
const app = document.getElementById('app'), FORMAS = ['▲', '◆', '●', '■'];
let codigo = @json($codigo), yo = null, st = null, clave = '', fin = 0, enviando = false, mal = 0;
const guarda = { get: k => { try { return JSON.parse(localStorage.getItem(k)); } catch (e) { return null; } }, set: (k, v) => { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) {} } };
// Todo texto entra con textContent: los apodos los escribe cualquiera.
const el = (tag, cls, txt, ...hijos) => { const e = document.createElement(tag); if (cls) e.className = cls; if (txt != null) e.textContent = txt; e.append(...hijos); return e; };
const pinta = (...x) => app.replaceChildren(...x);
const color = c => document.body.style.setProperty('--pc', c || '#5a2ca0');
async function api(ruta, datos) {
  const r = await fetch('/votar/' + codigo + ruta, { method: datos ? 'POST' : 'GET', cache: 'no-store', headers: { Accept: 'application/json', 'Content-Type': 'application/json', ...(yo ? { 'X-Votante': yo.token } : {}) }, body: datos ? JSON.stringify(datos) : undefined });
  const j = await r.json().catch(() => ({}));
  if (!r.ok) throw Object.assign(new Error(j.error || ''), { estado: r.status });
  return j;
}
function entrada(aviso = '') {
  color(); clave = '';
  const f = el('form'), c = el('input'), a = el('input'), e = el('p', 'error', aviso), b = el('button', 'oro', 'Entrar');
  e.setAttribute('role', 'alert'); c.id = 'cod'; c.maxLength = 6; c.autocomplete = 'off'; c.value = codigo; c.required = a.required = true; a.id = 'apodo'; a.maxLength = 18; a.autocomplete = 'nickname';
  f.append(el('label', '', 'Código de la sala', c), el('label', '', 'Tu apodo', a), e, b);
  f.onsubmit = async ev => {
    ev.preventDefault(); codigo = c.value.trim().toUpperCase(); e.textContent = '';
    if (!/^[A-Z0-9]{6}$/.test(codigo)) { e.textContent = 'El código tiene 6 letras o números.'; return; }
    b.disabled = true;
    try { yo = null; yo = await api('/entrar', { apodo: a.value }); guarda.set('votar-' + codigo, yo); history.replaceState(null, '', '/votar/' + codigo); mal = 0; await mira(); }
    catch (x) { yo = null; e.textContent = x.estado === 404 ? 'No existe una sala con ese código.' : x.message && x.estado ? (x.estado === 429 ? 'Hay mucha gente entrando. Espera un momento.' : x.message) : 'Sin conexión. Intenta otra vez.'; }
    b.disabled = false;
  };
  pinta(el('div', 'emo', '🏆'), el('h1', '', 'Votación en vivo'), f);
  (codigo ? a : c).focus();
}
function muestra(s) {
  st = s; if (s.fase === 'pregunta') fin = performance.now() + s.restan;
  const k = [s.fase, s.actual, s.mio].join(); if (k === clave) return; clave = k;
  const p = s.pregunta; color(p && p.color);
  if (s.fase === 'espera') return pinta(el('div', 'emo', '🎟️'), el('h1', '', '¡Ya estás dentro, ' + yo.apodo + '!'), el('p', 'nota', 'Mira la pantalla grande. Esto empieza en un momento.'));
  if (s.fase === 'pregunta') {
    const ya = s.mio != null, ops = el('div', 'ops' + (ya ? ' ya' : '')), barra = el('div', 'barra', null, el('i'));
    p.op.forEach((t, i) => { const b = el('button', 'o' + i + (s.mio === i ? ' si' : ''), null, el('b', '', FORMAS[i]), el('span', '', t)); b.disabled = ya; b.onclick = () => vota(i); ops.append(b); });
    return pinta(el('p', 'chico', (s.actual + 1) + ' de ' + s.total), el('h1', '', p.emoji + ' ' + p.t), barra, ops, el('p', 'nota', ya ? 'Voto enviado. Ahora a esperar al resto.' : 'Toca tu respuesta. No se puede cambiar.'));
  }
  if (s.fase === 'resultado') {
    const max = Math.max(...s.conteos), g = p.op.filter((_, i) => max && s.conteos[i] === max);
    // Misma pausa que la pantalla grande, para no arruinar el suspenso.
    pinta(el('div', 'emo', '✉️'), el('h1', '', p.t), el('p', 'nota', 'Y el premio es para…'));
    return void setTimeout(() => { if (clave !== k) return; pinta(el('div', 'emo', p.emoji), el('p', 'chico', p.t), el('h1', '', !max ? 'Nadie votó' : g.join(' y ')), el('p', 'nota', !max ? 'Premio desierto.' : (g.length > 1 ? 'Empate con ' : '') + max + (max === 1 ? ' voto' : ' votos') + (s.mio == null ? '. Esta vez no votaste.' : s.conteos[s.mio] === max ? '. Votaste con la mayoría.' : '. Tu voto quedó en minoría.'))); }, 2600);
  }
  const l = el('ul'); s.resumen.forEach(r => l.append(el('li', '', null, el('span', '', r.emoji), el('span', '', r.t, el('b', '', r.ganan.length ? r.ganan.join(' y ') : 'Desierto')))));
  pinta(el('div', 'emo', '🏆'), el('h1', '', 'Los ganadores'), l, el('p', 'nota', '¡Gracias por votar, ' + yo.apodo + '!'));
}
async function vota(i) {
  if (enviando) return; enviando = true; const n = st.actual;
  document.querySelectorAll('.ops button').forEach((b, j) => { b.disabled = true; b.classList.toggle('si', j === i); }); document.querySelector('.ops').classList.add('ya');
  if (navigator.vibrate) navigator.vibrate(30);
  try { muestra(await api('/voto', { pregunta: n, opcion: i })); } catch (e) {} 
  enviando = false; if (st.actual === n && st.fase === 'pregunta' && st.mio == null) { clave = ''; muestra(st); }
}
async function mira() {
  try { const s = await api('/estado'); mal = 0; if (!enviando) muestra(s); }
  catch (e) {
    if (e.estado === 403 || e.estado === 404) { yo = null; return entrada(e.estado === 404 ? 'Esta sala ya se cerró.' : ''); }
    if (++mal === 4) { clave = ''; pinta(el('div', 'emo', '📡'), el('h1', '', 'Sin conexión'), el('p', 'nota', 'Seguimos intentando.')); }
  }
}
setInterval(() => { const b = document.querySelector('.barra i'); if (b && st) b.style.transform = 'scaleX(' + Math.max(0, Math.min(1, (fin - performance.now()) / {{ (int) config('votacion.segundos') * 1000 }})) + ')'; }, 100);
(async function bucle() { if (yo && !document.hidden && !(st && st.fase === 'fin' && clave)) await mira(); setTimeout(bucle, 1200 + Math.random() * 400); })();
document.addEventListener('visibilitychange', () => { if (!document.hidden && yo) mira(); });
yo = codigo ? guarda.get('votar-' + codigo) : null;
yo ? mira() : entrada();
})();
</script>
</body>
</html>
