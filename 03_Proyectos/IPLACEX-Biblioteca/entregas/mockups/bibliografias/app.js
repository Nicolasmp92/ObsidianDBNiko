/* Sistema de bibliografías curriculares — mock data-informed */
const K = CORPUS;
const KOHA = n => `https://catalogokoha.iplacex.cl/cgi-bin/koha/opac-detail.pl?biblionumber=${n}`;
const PAGE = 25;

const nameToCode = {};
Object.entries(K.carrera_nombre).forEach(([code, name]) => { if (!nameToCode[name]) nameToCode[name] = code; });
const escOfCarrera = nombre => K.carrera_escuela[nameToCode[nombre]] || null;

let f = { esc: null, carrera: null, asig: null, q: '', page: 1 };

const $ = s => document.querySelector(s);
const norm = s => s.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();

function carrerasDe(esc) {
  return Object.keys(K.carrera_escuela)
    .filter(c => K.carrera_escuela[c] === esc)
    .map(c => K.carrera_nombre[c]).sort();
}
function asigsDe(carreraNombre) {
  const set = new Set();
  K.filas.forEach(r => { if (r[0] === carreraNombre) set.add(r[1]); });
  return [...set].sort();
}
function filtradas() {
  const q = norm(f.q);
  return K.filas.filter(r =>
    (!f.esc || escOfCarrera(r[0]) === f.esc) &&
    (!f.carrera || r[0] === f.carrera) &&
    (!f.asig || r[1] === f.asig) &&
    (!q || norm(r[3]).includes(q) || norm(r[1]).includes(q) || norm(r[0]).includes(q)));
}
function fill(sel, items, label) {
  sel.innerHTML = `<option value="">${label}</option>` + items.map(i => `<option>${i}</option>`).join('');
  sel.disabled = !items.length;
}
function render() {
  const rows = filtradas();
  const total = rows.length;
  const pages = Math.max(1, Math.ceil(total / PAGE));
  f.page = Math.min(f.page, pages);
  const slice = rows.slice((f.page - 1) * PAGE, f.page * PAGE);
  $('#resCount').textContent = `${total.toLocaleString('es-CL')} referencia${total === 1 ? '' : 's'}`;
  const scope = [f.esc && K.escuelas[f.esc], f.carrera, f.asig, f.q && `“${f.q}”`].filter(Boolean);
  $('#resScope').textContent = scope.length ? scope.join(' · ') : 'Todas las escuelas';
  $('#tbody').innerHTML = slice.map(r => `<tr>
<td class="td-asig">${r[1]}</td>
<td class="td-bim">${r[2]}</td>
<td class="td-ref">${r[3]}</td>
<td>${r[4] ? `<a class="link-pill koha" href="${KOHA(r[4])}" target="_blank" rel="noopener">Koha ↗</a>` : `<span class="link-pill off">—</span>`}</td>
<td>${r[5] ? `<a class="link-pill digital" href="${r[5]}" target="_blank" rel="noopener">Leer ↗</a>` : `<span class="link-pill off">—</span>`}</td>
</tr>`).join('');
  $('#emptyState').hidden = total > 0;
  const p = $('#pager');
  if (pages <= 1) { p.innerHTML = ''; return; }
  let btns = `<button ${f.page === 1 ? 'disabled' : ''} data-p="${f.page - 1}">‹</button>`;
  const win = [...new Set([1, 2, f.page - 1, f.page, f.page + 1, pages - 1, pages])].filter(n => n >= 1 && n <= pages).sort((a, b) => a - b);
  let last = 0;
  for (const n of win) { if (n - last > 1) btns += `<button disabled>…</button>`; btns += `<button class="${n === f.page ? 'on' : ''}" data-p="${n}">${n}</button>`; last = n; }
  btns += `<button ${f.page === pages ? 'disabled' : ''} data-p="${f.page + 1}">›</button>`;
  p.innerHTML = btns;
  p.querySelectorAll('button[data-p]').forEach(b => b.addEventListener('click', () => { f.page = +b.dataset.p; render(); }));
}
function stats() {
  const s = K.stats;
  $('#statsMini').innerHTML = `
<div><b>${s.filas.toLocaleString('es-CL')}</b><span>referencias</span></div>
<div><b>${s.asignaturas_unicas}</b><span>asignaturas</span></div>
<div><b>${s.carreras_unicas}</b><span>carreras</span></div>
<div><b>${Object.keys(K.escuelas).length}</b><span>escuelas</span></div>`;
}
fill($('#selEscuela'), Object.values(K.escuelas).sort(), 'Todas las escuelas');
$('#facetEscuelas').innerHTML = Object.entries(K.escuelas).map(([c, n]) =>
  `<button class="chip blue" data-esc="${c}" style="cursor:pointer">${n}</button>`).join('');

$('#selEscuela').addEventListener('change', e => {
  const name = e.target.value;
  f.esc = Object.entries(K.escuelas).find(([, n]) => n === name)?.[0] || null;
  f.carrera = null; f.asig = null; f.page = 1;
  fill($('#selCarrera'), f.esc ? carrerasDe(f.esc) : [], 'Todas las carreras');
  fill($('#selAsig'), [], 'Todas las asignaturas');
  render();
});
$('#selCarrera').addEventListener('change', e => {
  f.carrera = e.target.value || null; f.asig = null; f.page = 1;
  fill($('#selAsig'), f.carrera ? asigsDe(f.carrera) : [], 'Todas las asignaturas');
  render();
});
$('#selAsig').addEventListener('change', e => { f.asig = e.target.value || null; f.page = 1; render(); });
$('#btnReset').addEventListener('click', () => {
  f = { esc: null, carrera: null, asig: null, q: '', page: 1 };
  $('#q').value = '';
  fill($('#selCarrera'), [], 'Todas las carreras'); fill($('#selAsig'), [], 'Todas las asignaturas');
  $('#selEscuela').value = ''; render();
});
let t;
$('#q').addEventListener('input', e => { clearTimeout(t); t = setTimeout(() => { f.q = e.target.value.trim(); f.page = 1; render(); }, 180); });
$('#qbtn').addEventListener('click', () => { f.q = $('#q').value.trim(); f.page = 1; render(); });
document.querySelectorAll('#facetEscuelas .chip').forEach(ch => ch.addEventListener('click', () => {
  $('#selEscuela').value = K.escuelas[ch.dataset.esc];
  $('#selEscuela').dispatchEvent(new Event('change'));
}));
// deep-link desde el portal: #INF preselecciona la escuela
function applyHash() {
  const hash = location.hash.replace('#', '').toUpperCase();
  if (K.escuelas[hash]) {
    $('#selEscuela').value = K.escuelas[hash];
    $('#selEscuela').dispatchEvent(new Event('change'));
  }
}
window.addEventListener('hashchange', applyHash);
applyHash();
stats(); render();
