const page=document.body.dataset.page||'';
const utility=`
<div class="utility-strip"><div class="container"><a href="#">Cursos Gratuitos</a><a href="#">Blog</a><a href="#">Pagos Online</a><a href="#">Estudiantes</a><a href="#">Titulados</a></div></div>`;
const header=`
<a class="skip" href="#contenido">Saltar al contenido</a>
<header class="site-header"><div class="container">
<a class="brand" href="index.html" aria-label="CRIS IPLACEX"><img src="assets/logo-iplacex-blanco.svg" alt="IPLACEX"><span class="cris-mark">CRIS</span></a>
<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="main-navigation" aria-label="Abrir menú de navegación">
<span class="nav-toggle-box" aria-hidden="true"><span></span><span></span><span></span></span><span class="nav-toggle-text">Menú</span>
</button>
<nav id="main-navigation" class="main-nav" aria-label="Navegación principal">
<a data-nav="home" href="index.html">Inicio</a>
<a data-nav="explorar" href="explorar.html">Explorar</a>
<a data-nav="pub" href="publicacion-estado-arte.html">Producción</a>
<a data-nav="proy" href="proyecto-visual-computing-lab.html">Proyectos</a>
<a data-nav="per" href="persona-monica-stambuk.html">Personas</a>
<a data-nav="org" href="unidad-ciied.html">Unidades</a>
<a class="cta" href="explorar.html">Buscar evidencia</a>
<div class="nav-utility" aria-label="Accesos institucionales IPLACEX">
<span>Accesos IPLACEX</span>
<a href="#">Cursos Gratuitos</a><a href="#">Blog</a><a href="#">Pagos Online</a><a href="#">Estudiantes</a><a href="#">Titulados</a>
</div>
</nav></div><div class="scroll-progress" aria-hidden="true"><span></span></div></header>`;
const footer=`
<footer class="site-footer"><div class="container footer-grid">
<div><img src="assets/logo-iplacex-blanco.svg" alt="IPLACEX"><p>Mockup data-informed para un CRIS institucional. Reúne producción, proyectos, personas y unidades a partir de fuentes públicas de IPLACEX.</p><p><strong style="color:#fff">Estado:</strong> propuesta visual estática, no conectada a la demo DSpace-CRIS.</p></div>
<div><h3>Entidades</h3><ul><li><a href="explorar.html">Producción científica</a></li><li><a href="explorar.html">Proyectos y financiamiento</a></li><li><a href="persona-monica-stambuk.html">Personas</a></li><li><a href="unidad-ciied.html">Unidades de investigación</a></li></ul></div>
<div><h3>Fuentes públicas</h3><ul><li><a href="https://www.iplacex.cl/">iplacex.cl</a></li><li><a href="https://www.iplacex.cl/centro-de-investigacion-e-innovacion-en-educacion-a-distancia/">CIIED</a></li><li><a href="https://portalbibliotecadigital.iplacex.cl/">Biblioteca digital</a></li><li><a href="https://www.iplacex.cl/noticias/iplacex-lanza-la-segunda-version-del-concurso-de-innovacion-e-investigacion-educativa/">Concurso 2026–2027</a></li></ul></div>
</div><div class="container footer-bottom"><span>IPLACEX · propuesta de diseño CRIS</span><span>Datos reales relevados · diciembre 2026</span></div></footer>`;
const floating=`
<div class="a11y-layer">
<button class="a11y-fab" type="button" aria-expanded="false" aria-controls="a11y-panel" aria-label="Abrir opciones de accesibilidad" title="Accesibilidad">
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a2.2 2.2 0 1 1 0 4.4A2.2 2.2 0 0 1 12 2Zm-7 5.2c.34 0 .66.08.94.23 1.28.7 3.24 1.18 6.06 1.18s4.78-.48 6.06-1.18c.28-.15.6-.23.94-.23.83 0 1.5.67 1.5 1.5 0 .63-.39 1.16-.94 1.38-.94.38-2.31.69-4.06.83v8.59a1.5 1.5 0 0 1-3 0v-4.75h-1v4.75a1.5 1.5 0 0 1-3 0V10.9c-1.75-.14-3.12-.45-4.06-.83A1.5 1.5 0 0 1 5 7.2Z"/></svg>
</button>
<section id="a11y-panel" class="a11y-panel" role="dialog" aria-modal="false" aria-label="Opciones de accesibilidad" hidden>
<div class="a11y-panel-head"><h2>Accesibilidad</h2><button type="button" class="a11y-close" aria-label="Cerrar opciones de accesibilidad">×</button></div>
<p class="a11y-label">Tamaño del texto</p>
<div class="a11y-text-options" role="group" aria-label="Tamaño del texto">
<button type="button" data-a11y-text="normal">A<span>Normal</span></button>
<button type="button" data-a11y-text="grande">A<span>Grande</span></button>
<button type="button" data-a11y-text="extra">A<span>Extra</span></button>
</div>
<div class="a11y-options">
<button type="button" data-a11y-toggle="contrast" aria-pressed="false"><span><b>Alto contraste</b><small>Aumenta separación visual y texto</small></span><i></i></button>
<button type="button" data-a11y-toggle="links" aria-pressed="false"><span><b>Resaltar enlaces</b><small>Subraya enlaces y acciones</small></span><i></i></button>
<button type="button" data-a11y-toggle="motion" aria-pressed="false"><span><b>Reducir movimiento</b><small>Desactiva animaciones no esenciales</small></span><i></i></button>
</div>
<button type="button" class="a11y-reset">Restablecer accesibilidad</button>
</section>
</div>
<button class="scroll-top" type="button" aria-label="Volver arriba" title="Volver arriba"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5.5 5.7 11.8a1 1 0 0 0 1.4 1.4l3.9-3.9V19a1 1 0 1 0 2 0V9.3l3.9 3.9a1 1 0 0 0 1.4-1.4L12 5.5Z"/></svg></button>`;
const siteChrome=document.getElementById('site-chrome');
siteChrome.innerHTML=utility+header;
document.getElementById('site-footer').innerHTML=footer;
document.body.insertAdjacentHTML('beforeend',floating);
document.body.insertAdjacentHTML('beforeend','<a class="mock-tag" href="../index.html">← Mockup</a>');
document.querySelectorAll(`[data-nav="${page}"]`).forEach(a=>a.classList.add('active'));

const navToggle=document.querySelector('.nav-toggle');
const mainNav=document.querySelector('.main-nav');
const progressBar=document.querySelector('.scroll-progress span');
const scrollTopButton=document.querySelector('.scroll-top');
const a11yFab=document.querySelector('.a11y-fab');
const a11yPanel=document.querySelector('.a11y-panel');
const a11yClose=document.querySelector('.a11y-close');
const reduceMotion=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const storageKey='cris-iplacex-a11y';

function setMenu(open){
 navToggle.setAttribute('aria-expanded',String(open));
 navToggle.setAttribute('aria-label',open?'Cerrar menú de navegación':'Abrir menú de navegación');
 mainNav.classList.toggle('open',open);
 navToggle.classList.toggle('open',open);
}
navToggle.addEventListener('click',()=>setMenu(navToggle.getAttribute('aria-expanded')!=='true'));
mainNav.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>setMenu(false)));
window.addEventListener('resize',()=>{if(window.innerWidth>980)setMenu(false)});
window.addEventListener('keydown',event=>{if(event.key==='Escape'){setMenu(false);closeA11y()}});

function onScroll(){
 const max=document.documentElement.scrollHeight-window.innerHeight;
 const progress=max>0?Math.min(1,window.scrollY/max):0;
 progressBar.style.transform=`scaleX(${progress})`;
 scrollTopButton.classList.toggle('visible',window.scrollY>320);
}
window.addEventListener('scroll',onScroll,{passive:true});
onScroll();
scrollTopButton.addEventListener('click',()=>window.scrollTo({top:0,behavior:reduceMotion?'auto':'smooth'}));

function readA11y(){
 try{return Object.assign({texto:'normal',contrast:false,links:false,motion:false},JSON.parse(localStorage.getItem(storageKey)||'{}'))}
 catch{return{texto:'normal',contrast:false,links:false,motion:false}}
}
function applyA11y(){
 const state=readA11y();
 document.documentElement.dataset.a11yText=state.texto;
 document.documentElement.dataset.a11yContrast=String(state.contrast);
 document.documentElement.dataset.a11yLinks=String(state.links);
 document.documentElement.dataset.a11yMotion=String(state.motion);
 document.querySelectorAll('[data-a11y-text]').forEach(btn=>{
  const active=btn.dataset.a11yText===state.texto;
  btn.classList.toggle('active',active);btn.setAttribute('aria-pressed',String(active));
 });
 document.querySelectorAll('[data-a11y-toggle]').forEach(btn=>{
  const active=Boolean(state[btn.dataset.a11yToggle]);
  btn.classList.toggle('active',active);btn.setAttribute('aria-pressed',String(active));
 });
 a11yFab.classList.toggle('active',state.texto!=='normal'||state.contrast||state.links||state.motion);
}
function writeA11y(patch){localStorage.setItem(storageKey,JSON.stringify(Object.assign(readA11y(),patch)));applyA11y()}
function openA11y(){a11yPanel.hidden=false;a11yFab.setAttribute('aria-expanded','true')}
function closeA11y(){a11yPanel.hidden=true;a11yFab.setAttribute('aria-expanded','false')}
a11yFab.addEventListener('click',()=>a11yPanel.hidden?openA11y():closeA11y());
a11yClose.addEventListener('click',closeA11y);
document.querySelectorAll('[data-a11y-text]').forEach(btn=>btn.addEventListener('click',()=>writeA11y({texto:btn.dataset.a11yText})));
document.querySelectorAll('[data-a11y-toggle]').forEach(btn=>btn.addEventListener('click',()=>writeA11y({[btn.dataset.a11yToggle]:!readA11y()[btn.dataset.a11yToggle]})));
document.querySelector('.a11y-reset').addEventListener('click',()=>writeA11y({texto:'normal',contrast:false,links:false,motion:false}));
applyA11y();
