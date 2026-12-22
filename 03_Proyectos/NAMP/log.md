---
tipo: log
proyecto: namp
---
# 📓 Log — NAMP

Bitácora narrativa **append-only**: las entradas nuevas van al final, nunca se reescribe el historial. Cada entrada se tipifica: **HECHO** (verificado con evidencia), **DECISIÓN** (qué se eligió y por qué), **HIPÓTESIS** (no confirmado aún), **RIESGO** (algo que puede romperse).

---

## 2026-10-18 — Portafolio poblado con proyectos reales

- **HECHO** — `src/app/portfolio/portfolio.data.ts` creado como fuente de verdad del dominio: interface `Project` (name, category, description, tags, image, link, status) + `PROJECTS` con 10 entradas — los 9 proyectos del portafolio personal (CABID, BeanFlow, KaiPetPoint, StarterCustomeKit, Frunexis, MP Ingeniería, RECOS, colegioangeles.cl, Tecnohoot) **más el propio portafolio** (nicolasmp92.github.io) como proyecto meta. Datos placeholder (E-commerce, App de Logística…) eliminados.
- **HECHO** — Tarjetas rediseñadas: captura real (o inicial con gradiente si falta imagen), categoría + estado, chips de stack y "Ver proyecto ↗" cuando hay link público.
- **DECISIÓN** — Filtros redefinidos por tipo de entrega: `Todos / Plataforma web / Sitio web` (antes Web/Mobile/Cloud, placeholders genéricos).
- **HECHO** — 10 capturas migradas del portafolio personal a `public/img/projects/` y convertidas a WebP con sharp-cli (7.9MB → ~630KB); screenshot de nicolasmp92.github.io generado con puppeteer desde `.shots/capture-portafolio.js`.
- **HECHO** — `ng build` OK (4 rutas prerenderizadas) + verificación visual con `ng serve`. Commit `d342e1d` pusheado a `main`.
- **HECHO** — Repo remoto renombrado en GitHub: `Nicolasmp92/nye-ingenieria` → `Nicolasmp92/namp-ingenieria`. `origin` local actualizado con `git remote set-url`; la carpeta local sigue llamándose `nye-ingenieria`.
- **RIESGO** — `cabid.cl` sigue resolviendo al sitio antiguo: la tarjeta de CABID no tiene link hasta apuntar el DNS al server nuevo (mismo RIESGO registrado en Portafolio).

## 2026-10-19 — Rebrand NYE → NAMP

- **HECHO** — Renombrado completo NYE → NAMP en el repo: marca visible (header brand, `<title>`, email de contacto `hola@nampingenieria.com`, README, comentario de `styles.scss`), proyecto Angular `NYEinformatica` → `nampingenieria` (dist + script `serve:ssr`), `storageKey` de tema `nye-theme` → `namp-theme`, spec del header actualizado, reglas `.devin/rules/nye-rules.md` → `namp-rules.md`. Commit `4fc03c9` pusheado a `main`.
- **HECHO** — `index.html` corregido a `lang="es"` (estaba en `en` pese a que todo el contenido es en español).
- **RIESGO** — La carpeta local sigue llamándose `nye-ingenieria`: el rename falló por bloqueo de archivos abiertos en el IDE. Renombrar manualmente con el IDE cerrado. El cambio de `storageKey` hace que usuarios previos pierdan la preferencia de tema guardada (vuelven a dark, que es el default — impacto nulo).
- **HIPÓTESIS** — El dominio de contacto `nampingenieria.com` es placeholder renombrado mecánicamente; confirmar el dominio real antes de publicar (igual que el teléfono `+58 000 000 0000` y "Caracas, Venezuela", que son placeholders del template — Chile usa `+56`).

## 2026-10-19 (2) — Logo hero a NAMP + destacados reales

- **HECHO** — Logo SVG del hero actualizado de NYE (3 letras) a NAMP (4): N dorada, A-M blancas, P esmeralda; posiciones x=64/88/112/136 (centrado en 100) y font-size 2.25rem → 2rem para acomodar la cuarta letra. Anillos orbitales intactos. Verificado con captura del render.
- **HECHO** — "Trabajos destacados" del home dejaba placeholders (E-commerce, Analítica, Logística): ahora toma `PROJECTS.slice(0,3)` de `portfolio.data.ts` (CABID, BeanFlow, KaiPetPoint) mostrando captura real en el thumb.
- **HECHO** — Commit `0917f8f` pusheado a `main`.

## 2026-10-20 — Proyectos inactivos ocultos

- **DECISIÓN** — `colegioangeles.cl` y `Tecnohoot` comentados en `PROJECTS` (no eliminados): están inactivos y si vuelven se remasterizan primero. Sus imágenes webp quedan en `public/img/projects/` para ese caso. El portafolio muestra 8 proyectos.
- **HECHO** — Verificado en el HTML prerenderizado de `/portfolio`: ambos nombres ausentes. Commit pusheado a `main`.

## 2026-10-20 (2) — Reorden del portafolio

- **HECHO** — `PROJECTS` reordenado: top 3 = KaiPetPoint, CABID, MP Ingeniería; luego Portafolio Personal y RECOS; cierre con BeanFlow, StarterCustomeKit, Frunexis. El home hereda el top 3 automáticamente (`PROJECTS.slice(0,3)` en destacados). Verificado en el HTML servido.

## 2026-10-24 — Carpeta local renombrada

- **HECHO** — `C:\Users\Niko\Desktop\Desarrollo\nye-ingenieria` → `namp-ingenieria`. El intento del 19-10 fallaba por procesos node huérfanos del `ng serve` y archivos abiertos en el IDE; hoy sin procesos activos el rename pasó limpio. Git, remote (`namp-ingenieria`) y reglas `.devin/rules/namp-rules.md` intactos. Local y remoto ahora usan el mismo nombre.

## 2026-10-24 — Deploy stack estático (Docker + nginx)

- **HECHO** — `namp.cl` ya resuelve al VPS (`200.141.25.56`) y responde 404 vía Traefik — DNS Cloudflare propagado; ítem 1 del plan de infra superado. Google ya indexa el dominio.
- **HECHO** — Artefactos deploy (`29963e9` en `main`): `Dockerfile` (node build → `nginx:alpine` sirviendo `dist/nampingenieria/browser`), `nginx.conf` (cache 1y assets, fallback SPA, redirect www→namp.cl), `docker-compose.yml` (servicio `web` puerto 80, dominios vía Dokploy). NAMP es 100% prerenderizado → estático, sin Node en prod.
- **VERIFICADO** — Imagen `namp-web` construida local: `/`, `/portfolio`, `/servicios`, `/contacto` y rutas inexistentes → 200 (fallback SPA).
- **DECISIÓN** — Deploy por Dokploy (Traefik ya gestiona HTTPS), no por compose manual.
- **PENDIENTE** — Crear servicio compose `namp-web` en Dokploy (repo `namp-ingenieria`, branch `main`), dominios `namp.cl` + `www.namp.cl` → `web:80`, deploy. Este PC no tiene llave SSH del VPS (vive en el note TUF): se generó `id_ed25519` local pendiente de autorizar en `authorized_keys`.

## 2026-10-24 (pm) — namp.cl en producción

- **HECHO** — `https://namp.cl` responde 200 con certificado Let's Encrypt (Traefik/Dokploy); `www.namp.cl` → 301 → apex. Deploy vía Dokploy: proyecto `namp`, servicio compose `web` (repo `namp-ingenieria`, branch `main`, `./docker-compose.yml`), Trigger **On Push** (cada push a main redespliega solo), dominios `namp.cl`+`www.namp.cl` → `web:80` con HTTPS.
- **HECHO** — GitHub App `Dokploy-2026-10-23-i5n9be` ampliada a `namp-ingenieria` para acceso al repo.
- **NOTA** — En Dokploy, los cambios de Domains requieren redeploy manual para que Traefik cree rutas/certs (el banner azul lo advierte); el primer deploy tardó ~2 min (npm ci + ng build) y los certs salieron a los ~60s del deploy.

## 2026-10-24 (noche) — SEO, footer y contacto real

- **HECHO** — SEO base (merge `efc5f72` en `main`, desplegado): `robots.txt`, `sitemap.xml` (4 rutas), meta description + Open Graph + Twitter card en `index.html`, `og-cover.png` de marca (1200×630, desde `og-cover.svg` con sharp-cli), `theme-color`, canonical por ruta. Servicio `src/app/shared/services/seo.ts` setea title/description/og:url/canonical por página — queda horneado en el prerender (verificado en dist).
- **HECHO** — Footer global (`d26a8e8`): `shared/layout/footer/` standalone — marca, nav, email, Santiago-Chile, copyright con año dinámico. Mobile-first con vars de tema.
- **HECHO** — Contacto real (merge `1f6e78d`): `contacto@namp.cl`, WhatsApp `+56 9 6397 8090` (`wa.me/56963978090`), Santiago, Chile. El formulario abre WhatsApp con mensaje pre-armado (nombre/email/mensaje → `wa.me?text=`); botón "Enviar por WhatsApp". WhatsApp también agregado al footer.
- **HECHO** — Tarjetas "Proyectos destacados" del home clickeables: nombre → link externo del proyecto (o `/portfolio` si no tiene), stretched-link en CSS. KPP: `link` GitHub → `https://kpp.namp.cl/` (ya en producción).
- **DECISIÓN** — Flujo de trabajo: ramas `feat/*` → merge a `main` (Dokploy autodespliega on push). Trabajo desde Devin Desktop con preview local en `ng serve`.
- **PENDIENTE** — CABID: agregar `link` en `portfolio.data.ts` cuando `cabid.cl` apunte al server nuevo (semanas próximas). Actualizar `sitemap.xml` al agregar rutas nuevas.

## 2026-10-24 — Cierre del día (estado final)

- **ESTADO** — `namp.cl` en producción (Dokploy, nginx estático, LE, autodeploy on push). `kpp.namp.cl` en producción (stack completo). Pendientes NAMP: datos de contacto reales en `/contacto` (tel +58 y Caracas son placeholders), agregar link de kpp.namp.cl a la tarjeta KPP del portfolio, y evaluar link/demo para CABID cuando apunte el DNS.

## 2026-10-25 — CTA visible en destacados del home

- **HECHO** — Tarjetas "Proyectos destacados": eran clickeables (stretched-link) pero sin señal consistente — CABID no mostraba cue alguna. Ahora todas llevan "Ver proyecto ↗" (externo) / "Ver detalle →" (sin link → `/portfolio`) en dorado bajo el nombre, estilo espejo de `portfolio__link`. Commit `b261a25` en `main`, verificado en prod (2↗ + 1→). Capturas de verificación: `Desarrollo/.shots/out/namp-home-*.png` (script `capture-namp-home.js`, sirve para capturar namp.cl o localhost).

## 2026-10-25 (2) — Formulario de contacto a correo (FormSubmit)

- **HECHO** — Descubierto: `namp.cl` no tiene MX ni SPF → `contacto@namp.cl` no puede recibir correos (rebota). VPS Hostinger KVM **no incluye email** (el "Free Business Email" es solo de planes web/cloud hosting; para VPS es add-on pago ~$1.59/mes).
- **DECISIÓN** — Combo elegido: **Cloudflare Email Routing** (gratis, forward `contacto@namp.cl` → correo real de Niko; CF agrega MX/SPF solo) + **FormSubmit** (gratis, sin cuenta, endpoint AJAX + honeypot). Rechazadas: Zoho (más setup), Hostinger Email (pago), mailer propio en VPS (puerto 25/PTR/spam — alto mantenimiento).
- **HECHO** — Formulario reimplementado (`3e3f6f3` + fix `911b826` en `main`): POST fetch a `formsubmit.co/ajax/contacto@namp.cl` con `_subject` (nombre), `_replyto` (email visitante), `_template: table`, `_captcha: false`, honeypot `_honey`; estados sending/sent/error con fallback a WhatsApp. Se valida `json.success === 'true'` (el endpoint devuelve 200 aun con `success:false`).
- **VERIFICADO** — Endpoint responde correcto: sin `Referer` lo rechaza (el browser lo manda), con `Referer` pide activación ("Activate Form" link por email). La activación re-dispara sola en el próximo submit.
- **PENDIENTE (Niko)** — 1) Activar Email Routing en Cloudflare → `contacto@namp.cl` → forward a su correo (verifica destino por email; CF agrega MX/SPF). 2) Enviar un mensaje de prueba en `namp.cl/contacto` → llega email de activación al correo real → click "Activate Form". 3) Listo: los submits siguientes llegan al inbox.

## 2026-10-25 (3) — Contacto: selector de canal correo/WhatsApp

- **HECHO** — Formulario con selector de canal (pills estilo filtros de portafolio): "Por correo" → FormSubmit (nombre/email/mensaje), "Por WhatsApp" → `wa.me` con mensaje pre-armado (nombre/mensaje). Signal `channel` en el componente; tabs con `role="tablist"`. Fix colateral: `.contact__info-link` → `display:block` (el label quedaba pegado al valor al reemplazar `<p>` por `<a>`). Commit `034caac` en `main`. Verificado con capturas puppeteer (`capture-namp-contacto.js`, acepta URL base por argv).

## 2026-10-25 (4) — Formulario de correo funcionando end-to-end

- **HECHO** — Cloudflare Email Routing activo en `namp.cl`: MX `route*.mx.cloudflare.net` + DKIM/SPF agregados por CF; regla `contacto@namp.cl` → Gmail de Niko (destino verificado). `contacto@namp.cl` recibe correo real.
- **HECHO** — FormSubmit activado (`success:true` verificado por POST al endpoint AJAX). **Gotcha**: cada submit a un form sin activar genera un NUEVO token que invalida los anteriores — con el delay del forwarding hay que abrir SOLO el email más reciente (los viejos dan "token not found").
- **HECHO** — Selector de canal en `/contacto` (pills estilo portfolio): "Por correo" → FormSubmit (nombre/email/mensaje, honeypot, reply-to del visitante, template table); "Por WhatsApp" → wa.me con mensaje pre-armado. Deploy `034caac` + `911b826`.
- **PENDIENTE leve** — `_captcha:false` + honeypot; si llega spam, activar captcha de FormSubmit o migrar a Web3Forms (key por email).

## 2026-10-27 — Responsivo móvil: header hamburguesa

- **HECHO** — Auditoría CDP a 360/320px: la nav inline (brand + 4 links + toggle ≈610px) forzaba el layout viewport a ~610px en TODAS las rutas → página entera "achicada" con links cortados. Fix `df31b3a` en `main` (autodeploy): menú hamburguesa ≤768px — dropdown full-width, botón 44px con aria-expanded/controls, cierre al navegar/Escape/resize; header semitransparente permanente; `overflow:clip` en hero (anillos SVG desbordaban); spec de App reparado (faltaba `provideRouter`, estaba roto en main) + tests del menú.
- **VERIFICADO** — Prod: `/`, `/portfolio`, `/servicios`, `/contacto` → `scrollWidth=360` sin elementos >361px; menú abre/cierra/navega OK (CDP); desktop ≥769px nav inline intacta.
- **DECISIÓN** — Repo `namp-ingenieria` clonado a `~/Escritorio/Desarrollo/namp-ingenieria` en este equipo (antes solo existía en el otro PC como `nye-ingenieria`).
- **PENDIENTE** — Notificaciones por correo de KPP diferidas hasta generar ingresos (ver [[../Empresa/log]] 2026-10-27).

## 2026-10-27 — Capa visual "detalle premium"

- **HECHO** — Rediseño con libertad total (`00076d3`, en prod): dos directivas nuevas en `shared/directives/` — `appReveal` (IntersectionObserver, fade-up al entrar al viewport, delay escalonado; la clase solo se agrega en browser → HTML prerenderizado nunca queda invisible/SEO seguro) y `appSpotlight` (halo dorado que sigue al cursor vía --mx/--my, solo puntero). Hero: entrada escalonada, resplandor aurora tras los anillos, cue de scroll → `#servicios`. Cinta marquee del stack tech. Header: barra de progreso de scroll (gradiente dorado→esmeralda). Thumbs de proyectos con zoom, CTA con borde en gradiente, selección dorada, scrollbar a tono, guion dorado en eyebrows. Todo respeta `prefers-reduced-motion`.
- **VERIFICADO** — 4/4 tests, build OK, prerender de 4 rutas; auditoría CDP en producción: las 4 rutas × 320/360/768/1280px con `scrollWidth` exacto, cero desbordes. Script reusable: `/tmp/namp-audit/audit.mjs` (CDP: screenshot + overflow por ruta/ancho).
- **DECISIÓN** — Budget `anyComponentStyle` sube de 4→8kB en `angular.json` (home.css quedó en 6.14kB; sigue siendo CSS artesanal mínimo).
- **PENDIENTE** — Ideas de siguiente nivel si se quiere: hero con texto en gradiente animado, sección de métricas/proceso, modo light con la misma capa de motion (ya funciona por tokens, sin QA visual dedicado).
- **HECHO** — Footer redistribuido estilo ingenieriamp.cl a pedido del usuario (`799c95c`, en prod): fila brand+tagline | copyright centrado | contacto con íconos (mail/WhatsApp); fila de ubicación (copyright migra aquí en móvil <720px); nav centrado; franja firma "Diseñado y construido a mano, sin plantillas." Todo con tokens NAMP, sin Tailwind. Tests 4/4, build OK.
- **HECHO** — Glow aurora pasa de `.hero::before` (confinado al hero, bordes visibles) a `body::before` fija tras todo el sitio (`811dcf4`, en prod): 3 halos esmeralda/dorado en esquinas opuestas; tarjetas/superficies lo cubren, respira en espacios entre secciones. Idea del usuario: "cómo se vería de fondo de toda la web" — funcionó en ambos temas. Ojo: el CSS minificado usa `:before` (1 dos puntos) para greps futuros.
- HECHO: fix de navegacion tras critica externa — faltaba withInMemoryScrolling en provideRouter, la SPA conservaba el scroll entre rutas (la pagina nueva aparecia a mitad). Ahora scroll restoration top + anchors (269cffa).
- HECHO: contenido acotado con Ver mas — Portafolio muestra 6 de 10 proyectos + boton expandible; cada card de Servicios gana <details> nativo con entregables (269cffa).
- HECHO: CTA comercial al pie del portafolio — "Probar el demo de KPP" (demo.namp.cl) + "Conversemos" (/contacto), borde gradiente marca (40f3bd5).

## 2026-11-05 — Post Instagram + descubierto clon local obsoleto

- **HECHO** — Post de lanzamiento Instagram 1080×1080 para NAMP (diseño urban-minimalist: carbón + dorado + esmeralda, anillos del hero). Fuente editable `instagram/post-01-lanzamiento.html` → PNG renderizado con Chrome headless. Commit `30bc575` en rama `dev` de `namp-ingenieria`.
- **RIESGO** — El repo trabajado fue `Desarrollo/NYEinformatica` (clon antiguo en `dev`, código previo al rediseño `00076d3`, sin `portfolio.data.ts`, sin footer/directives/Seo). **El post usa datos placeholder del código viejo**: `nampingenieria.com` y `hola@nampingenieria.com` — lo real es `namp.cl` y `contacto@namp.cl`. Hay que regenerar el PNG desde el repo actualizado en `main`.
- **PENDIENTE** — Clonar `namp-ingenieria` fresco en este PC (no existe en `Desarrollo/`); decidir qué hacer con `NYEinformatica` (probablemente eliminar tras confirmar que no tiene trabajo único). Ojo: autodeploy on push a `main` — trabajar en rama feature.
- **PENDIENTE** — Usuario de Instagram de NAMP sin definir (el post no lleva handle).
- **HECHO** — Vault: creado `estructura.md` en raíz; eliminados archivos basura `Sin título` (1 .md vacío, 5 .base con vista por defecto) y carpeta `Sin nombre`. Causa: plugin core **Bases** crea `Sin título N.base` al explorar + `newFileLocation:root` los tiraba a la raíz. Fix: `app.json` → nuevas notas caen en `01_Inputs/` (regla 1 del embudo).

## 2026-11-06 — Media kit Instagram + clon fresco

- **HECHO** — `namp-ingenieria` clonado fresco en `Desarrollo/` (main `0f25414`, limpio). Media kit de marca creado en `instagram/` (rama `feat/media-kit-instagram`, pusheada — no tocar `main` por autodeploy): isotipo NAMP extraído del hero real (anillos orbitales + sigla multicolor N dorado/AM texto/P esmeralda) como SVG master en `brand/` (mark, horizontal dark, horizontal light), avatar de perfil 1080×1080, post de lanzamiento **regenerado con datos reales** (`namp.cl`, `contacto@namp.cl`, tagline real), plantillas para feed/historia/destacadas + previews PNG, `render.ps1` (Chrome headless) y `README.md` del kit (paleta, tipografía, reglas de uso).
- **HECHO** — Fix del mark: la sigla debe quedar *dentro* del anillo interior (font-size 38 en viewBox 200); la primera iteración a 52 la desbordaba, detectado en el render del avatar.
- **RESUELTO** — Riesgo del post con datos placeholder (`nampingenieria.com`): el post nuevo usa el mark real del sitio en `main`, no el clon obsoleto.
- **PENDIENTE** — Merge de `feat/media-kit-instagram` a `main` (PR: github.com/Nicolasmp92/namp-ingenieria/pull/new/feat/media-kit-instagram). Decidir qué hacer con `Desarrollo/NYEinformatica` (clon obsoleto, probablemente eliminar tras confirmar que no tiene trabajo único). Handle de Instagram sigue sin definir.
- **HECHO** — Roadmap de Instagram creado en [[Roadmap - Instagram]]: fases 0 (handle/correo/tipo cuenta) → 1 (perfil, avatar del kit, bio, contacto) → 2 (3 posts semilla + destacadas) → 3 (Meta Business Suite, cadencia). Enlazado desde el MOC; MOC actualizado con la ruta del repo en este PC.
- **HECHO** — Roadmap Instagram actualizado: la cuenta ya existe con contenido antiguo → nueva Fase 1 de limpieza (archivar posts masivo desde "Tu actividad", historias activas/destacadas/archivadas, etiquetados, seguidos/bio). Fases renumeradas 0→4.

## 2026-11-06 (2) — Isotipo rediseñado: monograma N + arcos

- **DECISIÓN** — El mark anterior (anillos + sigla "NAMP" en texto) era flojo: wordmark en miniatura sin símbolo propio, dependiente de fuente, ilegible a 16px. Nuevo isotipo: **N geométrica en trazo puro** (path `M68 136V64l64 72V64`, stroke 20) dentro de los arcos orbitales de marca — conserva el ADN del hero, identifica sin texto y no depende de fuentes.
- **HECHO** — Web actualizada en la misma rama `feat/media-kit-instagram` (`ddc26d1`): isotipo en el header junto al wordmark, hero muestra la N monograma dentro de los anillos animados (reemplaza las 4 letras `hero__logo-letter`), `favicon.svg` nuevo (mark sobre carbón, en `index.html` antes del .ico fallback), `og-cover.svg`/`.png` rediseñado como banner (mark derecha + wordmark/tagline izquierda). Build OK, tests 4/4, home verificada a 1400px.
- **HECHO** — Kit `instagram/` regenerado con el mark nuevo en todas las piezas (avatar, post-01, plantillas) y sincronizado a `02_Outputs/NAMP/2026-11-06-media-kit-instagram/`. README del kit actualizado (reglas: N en color texto, arcos dorado-afuera/esmeralda-adentro).
- **RIESGO resuelto** — El mark ya no depende de fuente instalada (era deuda del README v1); solo los wordmarks horizontales siguen con texto.

## 2026-11-06 (3) — Merge a main + autodeploy roto (webhook)

- **HECHO** — `feat/media-kit-instagram` mergeada a `main` (`b8c8ad1`, merge --no-ff) y **deployada a producción**: namp.cl sirve isotipo en header (`header__mark`), hero con N monograma (`hero__logo-n`), `favicon.svg` 200 y `og-cover.png` nuevo. Verificado con captura a 1400px.
- **RIESGO → HALLAZGO** — El autodeploy On Push de Dokploy **no se gatilló** con el merge. Causa probable: la URL del webhook de la GitHub App `Dokploy-2026-10-23-i5n9be` quedó mal al actualizarla a `dokploy.namp.cl` el 04-nov — el último deploy fue 30-oct, antes del cambio. Logs de Dokploy sin actividad de webhook en 24h. **Acción del usuario**: revisar en github.com/settings/apps → la app → Advanced → *Recent Deliveries* y corregir la URL del webhook (debe ser el endpoint completo de Dokploy).
- **HECHO (workaround)** — Deploy manual replicando Dokploy: `git bundle` local → scp al VPS → `git fetch` desde el bundle en `/etc/dokploy/compose/namp-web-tfw8yk/code` (su remote tiene credenciales vencidas) → ff-only a `b8c8ad1` → `sudo docker compose -p namp-web-tfw8yk up -d --build web`. Sirve como ruta alternativa si el webhook sigue roto.
- **PENDIENTE** — El remote del clon Dokploy en el VPS tiene auth inválido (`Invalid username or token`): al arreglar el webhook conviene regenerar también la integración/repo connection en Dokploy para que el fetch vuelva a funcionar.

## 2026-11-18 — Contenido semilla IG completo + toolchain Linux

- **HECHO** — Re-análisis de la línea Instagram con las reglas nuevas (skill `frontend-design` del repo, inyector del vault): el kit seguía sano de marca pero **desfasado del sitio** — `/servicios` hoy muestra 3 servicios (Consultoría, Desarrollo a medida, Soporte) y el post-01 listaba 6 (Cloud, UX/UI, Ciberseguridad deslistadas). Post-01 corregido y re-renderizado con los 3 reales.
- **HECHO** — Piezas faltantes creadas y renderizadas en `instagram/` (rama `feat/instagram-contenido-semilla`): `post-02-servicios` (espejo de las cards del sitio con índice de etapa 01–03), `post-03-kpp` (prueba social: captura real del POS `demo.namp.cl/ventas/nueva` en mockup de navegador — tomada con Playwright Chrome-channel, tour `app-tour` removido del DOM para capturar), 4 portadas de destacadas en `destacadas/` (servicios `</>`, proyectos grilla, demo-kpp monitor+play, contacto sobre). Revisión visual aprobada a tamaño real.
- **HECHO** — Toolchain multiplataforma: `render.sh` (Linux/macOS, mismo listado que `render.ps1` — este PC no podía renderizar antes) + **Inter 4.1 empaquetada** en `fonts/` (InterVariable.woff2, OFL) enlazada vía `brand/fonts.css` en todas las plantillas — los renders ya no dependen de fuente instalada y calzan con el sitio, que carga Inter real. `--virtual-time-budget=8000` en ambos scripts para esperar fuentes/assets.
- **HECHO** — Skill propia `contenido-instagram` creada (store `00_/skills/` + instalada en `.devin/skills/` del repo y del vault): pipeline marca-real → plantilla → headless → PNG, formatos IG, tipografía empaquetada, captions. Registrada en inyector + `00_/log.md`, MANIFEST del store regenerado (38 archivos).
- **HECHO** — Kit sincronizado a `02_Outputs/NAMP/2026-11-06-media-kit-instagram/` (v3). Roadmap actualizado: contenido semilla completo (3 posts + 4 portadas destacadas); captions sugeridos incluidos por pieza.
- **PENDIENTE (usuario)** — Fase 0 intacta: definir handle, pasar correo a `contacto@namp.cl`, convertir a cuenta profesional; luego limpieza (Fase 1) y publicación de las 3 piezas. Historias que alimentan las destacadas aún no existen (plantilla lista).

## 2026-11-18 (2) — Fase 0 resuelta con datos del sitio

- **DECISIÓN** — Fase 0 del roadmap IG cerrada leyendo namp.cl como fuente (no hacía falta decidir nada nuevo): correo `contacto@namp.cl` (routing CF→Gmail verificado), nombre `NAMP Ingeniería` (og:site_name), bio derivada del og:description ("Consultora de servicios informáticos — Santiago, Chile / Desarrollo a medida · consultoría · soporte / Pruébalo: demo.namp.cl"), tipo Profesional/Empresa categoría software, enlace namp.cl, contacto WhatsApp +56 9 6397 8090. **Handle `@namp.cl`** (punto válido en IG, calza el dominio; fallbacks `@nampingenieria`→`@namp_ingenieria`). No verificable remoto: disponibilidad del handle ni el handle actual de la cuenta (IG sirve muro de login a bots — se confirma al configurarla).
- **HECHO** — `@namp.cl` integrado en el footer de plantillas y los 3 posts ("@namp.cl · namp.cl") + historia; re-render hecho. Las piezas quedan publicables tal cual.

## 2026-11-18 (3) — Realineación visual del kit IG al sitio actual

- **HECHO** — Auditoría del media kit contra namp.cl en producción (petición del usuario por discrepancias de diseño): el kit arrastraba la iteración visual del 06-11 (arcos planos, 2 glows difuminados, tracking -2px, íconos alternados, índices sólidos, ghost CTA esmeralda). Se actualizaron las 14 fuentes HTML/SVG al sistema actual del sitio: isotipo cometa del hero (tramo caliente+difuso, chispas, núcleo blanco, cometa esmeralda de 5 partículas en el plano orbital), eyebrow con guion dorado `—`, ambient de 3 halos radiales, tiles 44px dorados, índices fantasma, radios 12px, CTA ghost con borde neutro.
- **HECHO** — Re-render completo (`render.sh`) y revisión visual de las 11 piezas: post-01/02/03, avatar, 4 destacadas, 3 previews de plantilla — sin cortes ni solapes; post-03 mantiene el fix de la columna de texto.
- **PENDIENTE (usuario)** — Sin cambios: acciones físicas en la app IG (verificar disponibilidad de `@namp.cl`, limpieza de cuenta vieja, setear perfil con los datos resueltos, publicar las 3 piezas).
- **HECHO** — Efecto de luminosidad del sitio portado al kit: `.home__service::after` (banda de luz 120° skewX -20°) replicado como sheen congelado en las cards de post-02 (posición escalonada por card) + card "Desarrollo a medida" en estado encendido (borde dorado, tile lit, índice lit, sheen reforzado) como punto focal = hover estático. Regla documentada en README del kit.
- **HECHO** — Automatización de publicación IG preparada (Graph API oficial): `instagram/publish.py` (scp del PNG a URL pública del VPS → contenedor `/media` → `/media_publish`, feed e historias, dry-run, cleanup), `captions/` con las 3 captions semilla versionadas, `.env.example` + `.env` en gitignore, y `PUBLICACION.md` con el setup único (cuenta profesional, página FB, app Meta con instagram_basic+content_publish, token largo 60d, IG_USER_ID, dir público VPS). Decisión: API oficial, no librerías no oficiales (riesgo ToS/ban). Queda pendiente el setup manual de Meta por el usuario.
- **HECHO** — Paso 4 de PUBLICACION.md resuelto por el agente: contenedor `ig-media` (nginx:alpine) en el VPS sirviendo `~/ig-media/media-ig` vía Traefik `Host(namp.cl) && PathPrefix(/media-ig)` + cert LE — verificado `curl https://namp.cl/media-ig/test.txt`. `.env` local pre-llenado (vps/dir/url); queda fuera del repo y del espejo (rsync --exclude). Sin wildcard DNS en namp.cl — se usó PathPrefix sobre el dominio existente. Falta solo: app Meta + token largo + IG_USER_ID (manual del usuario).

## 2026-11-19 — Set completo de favicon con el isotipo

- **HECHO** — `favicon.ico` de namp.cl era todavía el placeholder default de Angular (15 KB, ago-2026): el rediseño del 07-11 solo generó `favicon.svg`. Regenerado multi-res (16/32/48) renderizando el SVG con Chrome headless + Pillow, más `apple-touch-icon.png` (180, fondo opaco), `icon-192/512.png` y `site.webmanifest`. Links `apple-touch-icon` + `manifest` agregados a `index.html`. Commit `e811447` en `namp-ingenieria/main`.
- **HECHO** — Deploy manual (webhook Dokploy sigue roto): bundle → fetch ff-only en `/etc/dokploy/compose/namp-web-tfw8yk/code` (arrastró también `528e059` docs, nunca deployado) → `docker compose -p namp-web-tfw8yk up -d --build web` desde `code/`. Verificado: los 6 archivos 200 en prod y `<link>` nuevos servidos.
- **PENDIENTE (usuario)** — Arreglar el webhook de la GitHub App `Dokploy-2026-10-23-i5n9be` (Recent Deliveries) y regenerar credenciales del clon Dokploy; el autodeploy sigue sin gatillarse.

## 2026-11-19 (2) — Footer centrado en responsivo

- **HECHO** — En <720px la marca y el bloque de contacto quedaban a la izquierda mientras dirección/nav/firma ya estaban centrados; además el copyright móvil no centraba su segunda línea (faltaba `text-align`). Fix CSS en `footer.css`: `.footer__top`/`footer__contact`/`footer__address` con `align-items:center` + `text-align:center` en móvil, reset `text-align:left` en desktop. Verificado a 390px reales (vía iframe — headless Chrome tiene mínimo 500px de viewport) y a 1280px sin regresión. Commit `dbfb22d`, deploy manual (webhook sigue roto).

## 2026-11-20 — Dirección actualizada a Rancagua

- **HECHO** — "Santiago, Chile" → "Rancagua, Chile" en footer, página de contacto y meta descriptions (index.html + `contact.ts` + `home.ts`: SEO/OG/Twitter). Commit `856dc46`, deploy manual, verificado 200 en home y /contacto sin restos de Santiago. OJO: la bio IG resuelta el 18-11 decía "Santiago, Chile" (derivada del og:description) — la plantilla del kit lo refleja; revisar piezas si se republican.

## 2026-11-20 (2) — Logo hace scroll-to-top en la home

- **HECHO** — El click del logo no hacía nada estando en `/` scrolleado (routerLink a la misma ruta se ignora con `onSameUrlNavigation` default). Ahora `irInicio()` en el header: en la home sube suave (`smooth`, respeta `prefers-reduced-motion`), en otras rutas el routerLink navega y el scroll restoration ya sube. Commit `6ba2114`, build+tests 4/4, deploy manual verificado.

## 2026-11-20 (3) — Cometas del hero con difuminación

- **HECHO** — Blur CSS sobre las estelas del hero: `hero__trail--mid` (0.8px, el tramo que se aleja de la cabeza), `hero__spark` (0.4px, chispas que se disipan) y `hero__orbit-node:not(:last-child)` (0.5px, las 4 partículas de estela del cometa orbital). Las cabezas conservan núcleo blanco nítido + drop-shadow → contraste centro caliente/borde difuso. Verificado en build local y en el chunk servido. Commit `20ca696`, deploy manual.

## 2026-11-24 — FAB Instagram + panel de accesibilidad flotante

- **HECHO** — `instagram-fab` (inferior derecha, gradiente IG, `target=_blank`) → `instagram.com/namp.cl` (handle registrado en el media kit; cuenta aún pendiente de crear — el link dará 404 en IG hasta que exista).
- **HECHO** — `a11y-menu` (inferior izquierda): FAB persona + panel con tamaño de texto (4 niveles), alto contraste, enlaces resaltados, espaciado de lectura, reducir movimiento, escala de grises, cursor grande, guía de lectura (sigue el puntero), foco destacado y reset. Servicio `accesibilidad.ts` signal-based con persistencia localStorage (`namp-a11y`) + script anti-flash en `index.html` (patrón de KPP). Reglas CSS por atributo `[data-a11y-*]` en `styles.scss`. Archivos en `src/app/shared/floating/` + `shared/services/`; integrados en `app.html`/`app.ts`.
- **HECHO** — Commit `4f58e21` en `main` (rebase sobre `20ca696` del usuario). Build OK — 303.79 kB inicial; warning de budget en `home.css` es preexistente.
- **HECHO** — Deploy manual (webhook Dokploy sigue roto): bundle → fetch ff-only en `/etc/dokploy/compose/namp-web-tfw8yk/code` → `docker compose -p namp-web-tfw8yk up -d --build web`. Verificado por contenido: namp.cl 200, `a11y-menu`/`instagram-fab`/`instagram.com/namp.cl` servidos en el HTML.
- **NOTA (verificación)** — Los screenshots "360px" con headless Edge muestran layout desktop: el renderer ignora `--window-size` para el layout viewport (mínimo ~500px, igual que el headless Chrome documentado el 19-nov). Para móvil real usar iframe/CDP, no `--screenshot`.
- **PENDIENTE (usuario)** — Crear la cuenta IG `@namp.cl` para que el FAB deje de apuntar a un 404; arreglar el webhook Dokploy (arrastrado de sesiones previas).

## 2026-11-24 (2) — Iconos a11y → Material Symbols oficial

- **HECHO** — Los SVG dibujados a mano del FAB/panel se reemplazaron por **Material Symbols Outlined** (Google Fonts, `icon_names=accessibility_new,close,restart_alt` — subset ~2 KB). Es el set oficial que usa `@angular/material/icon`, pero como fuente/ligatura no agrega dependencias npm (respeta "cero deps extra" de namp-rules). Commit `3f68ba4`, deploy manual, verificado: link servido + fonts.googleapis 200 + ligatura en el HTML.
- **DECISIÓN** — El ícono de Instagram queda custom: ninguna librería oficial de iconos de Angular incluye marcas de terceros. El SVG replica el glyph oficial de Meta; la alternativa (brand assets de Meta) exige aprobación de uso.

## 2026-11-24 (3) — Destello al completar el trazo de la N

- **HECHO** — Cuando `hero-draw` termina (~1.6s): `hero-glint` (drop-shadow dorado que enciende y apaga sobre el trazo) + `.hero__flash` (estrella de 4 puntas blanca con glow dorado + 3 puntos que irradian desde la punta final 132,64; escala→rota→se disuelve, 1s, una sola vez). `prefers-reduced-motion` lo apaga. Commit `9425c3b`, deploy manual verificado (`hero__flash`/`hero-glint` servidos).
- **BUG ENCONTRADO Y CORREGIDO** — El atributo SVG `transform="translate(...)"` es **pisado** por `transform` CSS de la animación (la estrella se iba a (0,0), invisible). Fix: coordenadas absolutas en el path + `transform-box: fill-box` para escalar desde su propio centro. Lección: en SVG animado con CSS, nunca mezclar atributo `transform` con `transform` en keyframes — el CSS gana.
- **NOTA** — `--virtual-time-budget` no captura animaciones transitorias CSS (timing real vs virtual); para verificar, aislar el estado en un HTML de prueba con la animación congelada.

## 2026-11-24 (4) — Partículas doradas a lo largo de toda la N

- **CAMBIO** — Al usuario le gustaron las partículas pero no el destello puntual: se eliminaron estrella `hero__flash` + glint `hero-glint`, y se quedaron **8 chispas doradas distribuidas sobre todo el trazo** de la N (barra izquierda, diagonal, barra derecha).
- **HECHO** — Pop escalonado en el sentido del dibujo (1.5s→2.2s, con overshoot ×1.4) + titileo infinito `hero-sparkle` con fases distintas por punto; glow dorado sutil. Con `prefers-reduced-motion` quedan visibles y estáticas (opacity:1, sin animation). Commit `efc0ca0`, deploy manual verificado (`hero__n-spark`/`hero-spark-in` servidos).

## 2026-11-24 (5) — Campo estelar (iteración de diseño)

- **CAMBIO** — Los puntos dorados pegados al trazo se veían como manchas: se reemplazaron por una **constelación en el espacio alrededor de la N** (entre la letra y los anillos) — 12 elementos mayoría blancos + acentos dorado/esmeralda, tamaños variados, 2 estrellas flare ✦ con glow. Titileo por **opacidad** con periodo propio (`--tw` 2.4–4s), encendido escalonado tras el trazo. Skill frontend-design aplicado: el hero es un sistema orbital — le faltaba el cielo, no decoración en la letra.
- **LECCIÓN** — Partículas "on-stroke" sobre un trazo grueso (stroke-width 20) leen como defectos de la forma; un starfield necesita espacio, varianza de tamaño/tinte y flicker de brillo, no de escala.
- Commit `84b4ad7`, deploy manual verificado (`hero__star`/`hero-twinkle` servidos).

## 2026-11-24 (6) — Estrellas: redistribución aleatoria + paleta orbital

- **ITERACIÓN** — Distribución más aleatoria (14 elementos, ángulos y distancias irregulares alrededor de la N) y colores alternados con los de los cuerpos orbitales: blanco (núcleos), dorado (cometa exterior), esmeralda (cometa interior/nodos). Flares: esmeralda derecha, blanca izquierda. Commit `b530084`, deploy manual verificado.

## 2026-11-24 (7) — Constelación Capricornio

- **HECHO** — El campo estelar ahora dibuja el asterismo real de **Capricornio**: cúmulo α2/α1+β arriba-izquierda, bajada ζ→θ→ω, barrido inferior ψ→ι→ρ, subida γ→**δ Deneb Algedi** (flare blanca, la estrella más brillante) a la derecha; α2 Algiedi como flare dorada. Líneas de unión tenues (`--color-border`, op 0.35) aparecen tras el encendido de las estrellas. Colores alternados con los cuerpos orbitales. Commit `ade7f4f`, deploy manual verificado (`hero__constellation` servido).

## 2026-11-24 (8) — Toggle de tema se muda al panel a11y

- **HECHO** — Botón dark/light eliminado del header (SVGs + estilos huérfanos limpiados); ahora es un control segmentado "Tema" (Oscuro/Claro) al tope del panel de accesibilidad, con iconos oficiales `dark_mode`/`light_mode` (subset Material Symbols ampliado). `ThemeService` sin cambios — solo cambia el consumidor. Fuente única de verdad como el logout en KPP. Commit `46b1c2f`, deploy manual verificado (`dark_mode` servido, `header__theme-toggle` fuera).
- **COLATERAL KPP (mismo contexto)** — `1730ea9` en kaipetpoint: chevron de expandibles (turnos caja + cards ventas) a esquina superior derecha (lo tapaba el FAB de novedades). La rama barrió trabajo previo sin commitear (util `descarga.ts`+spec, refactor dashboard — coherente y completo). Demo redeployada verificada por contenido. Ojo: al desplegar KPP el compose debe ser `-f docker-compose.demo.yml` **sin** `-p` (el proyecto se llama `kaipetpoint-demo`; un `-p kpp-demo` levantó un stack duplicado que ya se desmontó).

## 2026-11-24 (9) — Refresh del hero + portfolio actualizado

- **HECHO** — Hero más fresco sin tocar la estructura: insignia `hero__status` ("● Disponibles para nuevos proyectos", punto esmeralda con ping de box-shadow) bajo el subtítulo + "a medida" pasa de color plano a **gradiente animado dorado↔esmeralda** (background-clip:text, 6s, respeta reduced-motion).
- **HECHO** — Portfolio con info nueva: KPP → status "Demo en vivo" + descripción con features reales (ventas a granel, arqueo de caja, despacho, fiado); nuevo proyecto **"NAMP Ingeniería"** (el propio sitio) con thumbnail real `namp-web.webp` (screenshot 1280→960 webp) en `public/img/projects/`.
- **HECHO** — Commit `c5b3bb5`, deploy manual verificado (`hero__status` + texto servidos). home.css supera el budget en 2.96 kB — ya iba creciendo; evaluar subir el límite o modularizar en otra iteración.

## 2026-11-24 (10) — Marca orbital completa en el navbar

- **HECHO** — El `header__mark` simplificado (arcos estáticos) se reemplazó por la **marca orbital animada completa en miniatura** (34px): N que se traza al cargar, cometas dorado/esmeralda con estelas y chispas, diales en deriva, plano orbital `offset-path` que cruza por delante de la N (clip-front) y constelación Capricornio con titileo. Clases/keyframes con prefijo `mark-` (los keyframes CSS son globales — no colisionan con `hero-*` del home). Respeta `prefers-reduced-motion`. Commit `97973b6` (rama `feat/marca-orbital-navbar` mergeada a main), deploy manual verificado (`mark-ring--outer`/`mark-logo-n` servidos en namp.cl).
- **NOTA DEPLOY** — En el VPS el `.git` de `/etc/dokploy/compose/namp-web-tfw8yk/code` es de root: `git` necesita `sudo` (con `safe.directory` configurado para root) y el `docker-compose.yml` está DENTRO de `code/` (`sudo docker compose -f code/docker-compose.yml -p namp-web-tfw8yk up -d --build web`).

## 2026-12-14 — Kit IG actualizado para publicación: post-03 KPP al día

- **CONTEXTO** — El usuario retoma el trabajo de redes sociales en NIKO-NOTE (la sesión del PC casa se cortó sin producir archivos). Secuencia editorial confirmada: 1) presentación web + KPP funcional con demo, 2) resto de productos. La cuenta IG quedó sin tocar — todo el roadmap de acciones físicas sigue pendiente.
- **DECISIÓN (usuario)** — URL canónica del demo en piezas/captions: `demo-kpp.namp.cl` (por producto, escala a futuros demos; `demo.namp.cl` sigue vivo pero queda como alias).
- **DECISIÓN (delegada al agente)** — Precio en marketing: `$19.990/mes` sin mencionar IVA. Fundamento: los competidores que publican "+IVA" facturan con primera categoría; el usuario opera por honorarios y no puede sostener ese desglose. Precio final simple convierte mejor en pyme chica y no hace promesas tributarias falsas. Pendiente de fondo (ya flaggeado): la venta recurrente de SaaS probablemente requerirá primera categoría igual.
- **HECHO** — Captura fresca del POS real tomada con Playwright (`playwright-core` + Chrome channel, script reutilizable en `%TEMP%/kpp-capture/capture.mjs`): login vía botón demo, modal "Estás en una demostración" cerrado, tour omitido. El demo hoy muestra nav agrupado (TIENDA/REPARTO/BODEGA/ADMINISTRACIÓN) y catálogo con stock/precios. Reemplaza `assets/kpp-pos.png` del 18-nov.
- **HECHO** — `post-03-kpp.html` actualizado: URL del mockup `demo-kpp.namp.cl`, chip `Precio fundador $19.990/mes`; re-render 1080×1080 verificado visualmente. Caption actualizado en `captions/post-03-kpp.txt`. Roadmap Instagram actualizado (bio y post-03). Auditoría del kit: ninguna otra pieza referenciaba el dominio antiguo.
- **NOTA TÉCNICA** — El tour de bienvenida KPP se reinicia en cada recarga completa (no persiste omisión entre `page.goto`); para capturas hay que cerrar el modal demo + omitir tour DESPUÉS de la última navegación. Abrir caja para mostrar carrito con items quedó fuera por costo/beneficio — la composición con catálogo visible es la misma de noviembre y honesta.
- **PENDIENTE (usuario, teléfono)** — Fase 1 limpieza (archivar posts viejos), Fase 2 perfil (avatar/bio/handle), publicar las 3 piezas semilla. Checklist entregado en sesión.

## 2026-12-14 (2) — Guía de acciones manuales + staging de piezas en URL pública

- **HECHO** — `ACCIONES-USUARIO-INSTAGRAM.md` creado: 5 bloques independientes con checkboxes (limpieza cuenta, perfil, publicación de 3 semillas, setup Meta para API, API key Gemini). Diseñado para multitarea — cada bloque estimado y retomable.
- **HECHO** — Piezas y captions subidos al staging público del VPS: `namp.cl/media-ig/post-01-lanzamiento.png`, `post-02-servicios.png`, `post-03-kpp.png`, `avatar-instagram.png` y `caption-*.txt` — el usuario las descarga directo al teléfono sin transferencias por cable/chat. Verificado 200 en los 3 formatos.
- **DECISIÓN DOCUMENTADA** — Arquitectura híbrida para contenido con IA: nanobanana (gemini-2.5-flash-image, $0.039/imagen vía API AI Studio) genera solo lo fotográfico/ambiental; el marco de marca, tipografía y CTAs siguen en las plantillas HTML actuales. La API de Gemini NO está incluida en el plan de consumo — requiere billing propio (costo trivial, centavos). Publicación por API con publish.py queda como prioridad media: a 1 post/semana el ROI es bajo al inicio.

## 2026-12-14 (3) — Instagram NAMP lanzado: cuenta limpia, perfil configurado, 3 semillas publicadas

- **HECHO (usuario)** — Bloques 1-3 de `ACCIONES-USUARIO-INSTAGRAM.md` completados en el teléfono: contenido antiguo archivado, perfil configurado (`NAMP Ingeniería`, avatar institucional, bio con demo-kpp.namp.cl, cuenta profesional) y las 3 piezas semilla publicadas en orden (lanzamiento, servicios, KPP con demo). El perfil deja de estar vacío y ya es presentable para difusión.
- **HECHO** — Roadmap Instagram actualizado: Fases 1 y 2 marcadas completas. No verificable remoto (Instagram bloquea bots con reset TLS incluso con UA de navegador) — se confirma por reporte del usuario.
- **PENDIENTE (usuario, sin urgencia)** — Bloque 4 (setup Meta para publicación por API) y Bloque 5 (API key Gemini para nanobanana). Mientras tanto el agente avanza: prompts PoC nanobanana, historias para destacadas y calendario editorial del resto de productos.
- **NOTA** — El FAB de Instagram en namp.cl (`instagram.com/namp.cl`) debía apuntar a un 404 hasta hoy; con la cuenta ya configurada el link queda vivo. Verificar visualmente en la próxima revisión del sitio.

## 2026-12-14 (4) — Las 3 semillas publicadas desde Instagram web

- **HECHO (usuario)** — Los 3 posts semilla quedaron publicados desde el navegador del PC (no hizo falta el teléfono): lanzamiento, servicios con caption de doble canal DM/web, y KPP con chips igualados. Handle confirmado `@namp.cl` disponible y configurado.
- **HECHO** — Mejora pre-publicación aplicada a tiempo: chips de post-03 con igual ancho (flex column + stretch) y caption post-02 con doble canal de conversión. Re-render + re-staging antes de que el usuario publicara.
- **PENDIENTE** — Calendario editorial, historias para destacadas, PoC nanobanana; bloques 4-5 del usuario (Meta API + Gemini key) sin urgencia.

## 2026-12-15 — Capacidades creativas ampliadas para la linea de redes y publicidad

- **HECHO** — Se conserva el media kit y contenido-instagram; se amplia `.devin/skills/` del vault con direccion-creativa, identidad-visual, comunicacion-editorial, video-publicitario, pptx, social, copywriting y content-strategy. Diseno estatico y UX/UI existentes no se reemplazan. Inyector del vault actualizado; el agente elige segun la solicitud, no el usuario.
- **DECISION** — Marca y datos reales prevalecen; preguntas solo para datos imprescindibles ausentes. Separar produccion de archivos de publicacion/conexion de cuentas; no cambia Meta API, Gemini ni las decisiones del roadmap. Video tiene flujo propio sin instalar Remotion o FFmpeg automaticamente.
- **HECHO** — Instalador generico para una colega en Desktop/instalar-diseno.cjs, sin piezas ni datos de NAMP/UOH; Node >=18, recursos/licencias incluidos y rollback sin borrar cambios ajenos. Metodo y fuentes en 00_Reglas_y_Estandares/log.md.
- **PENDIENTE** — Aplicar a un encargo real (calendario, historias o video) y medir seleccion/calidad; la instalacion no produce nuevas piezas por si sola. No se publico contenido ni se conectaron cuentas en esta sesion.

## 2026-12-20 — Portafolio con estados semáforo, KPP protagonista y Sconect

- **HECHO** — Portafolio rediseñado en `namp-ingenieria`: estados como pills de color, filtros combinables por tipo/estado con estado vacío recuperable, KPP destacada a dos columnas con pill dorada brillante, y Sconect incorporada como app móvil con captura real `sconect-mobile.webp`. Commit `915f3bd`.
- **CORRECCIÓN DE DISEÑO** — `Demo en vivo` quedó dorado (`#e6c15c` dark / `#745a0a` light) y `En desarrollo` pasó a celeste (`#38bdf8` dark / `#0369a1` light) para no confundirse con el dorado; contraste verificado 9.24:1 y 5.93:1. La cascada CSS se corrigió con modificadores de clase después de la pill base.
- **VERIFICACIÓN** — `npm test` 7/7 y `npm run build` OK; `portfolio.css` volvió bajo el budget de 8 kB. Persiste solo el warning preexistente de `home.css` (11.01 kB). Producción `https://namp.cl/portfolio` 200, sin overflow horizontal, colores computados correctos e imágenes KPP/Sconect cargadas.
- **DEPLOY** — Manual por git bundle porque el webhook Dokploy sigue roto: fetch ff-only en `/etc/dokploy/compose/namp-web-tfw8yk/code` y rebuild `docker compose -p namp-web-tfw8yk up -d --build web`. Contenedor recreado y servicio verificado en producción.
- **PENDIENTE** — Push del commit `915f3bd` a GitHub no realizado en esta sesión; conviene sincronizar el remoto para que el despliegue no dependa solo del bundle y del clone del VPS.


## Sello NAMP — Mecanica Celeste (definicion 2026)

- Pieza canonica: `marca/sello.html` (autocontenida, abre con doble clic).
- Decisiones aprobadas: N variante C1 (trazo 15px, butt+inglete) en **blanco puro #ffffff**
  (corregido en `a3b992b` — heredaba gris-lavanda del contexto y se traslucia);
  cometa dorado exterior detras de la N, cometa esmeralda interior por ENCIMA de la N;
  orbita inclinada violeta #c4b5fd; estelas = cuñas tricapa centradas EXACTAMENTE sobre
  los anillos punteados (r=88 ext / r=58 int — la linea central debe coincidir con la guia);
  constelacion = triangulo Capricornio sutil (aristas punteadas finas, opacidad 22%,
  todas las estrellas sentadas sobre las aristas).
- Referencias descartadas: `marca/variantes-n.html` eliminada tras elegir la variante A (blanco).
- Filosofia en `marca/filosofia-mecanica-celeste.md`.
- PENDIENTE: propagar el sello evolucionado al footer de MP (Desarrollo/MP footer.ts
  tiene la version antigua) y a cualquier otro uso de la marca.

## 2026-12-22 - Sello propagado a produccion

- namp.cl: rebuild namp-web-tfw8yk, SSR sirve hero__comet + mark-comet + violeta #c4b5fd
- kpp.namp.cl: rebuild kpp-cytxcx frontend, login SSR con namp-comet + namp-ring
- frunexis.namp.cl: rsync a /opt/frunexis + rebuild, chunk login con namp-comet, styles con #c4b5fd
- Pendiente: MP (sello en rama refactor/services-UIUX-refactor, falta merge a main + deploy propio)
- Nuevo: Desarrollo/deploy.sh unifica deploys manuales (./deploy.sh {namp|kpp|frunexis|mocks}) mientras webhook Dokploy siga roto

- Webhooks Dokploy reparados: namp-web y kpp hacen auto-deploy con push (verificado con deployments done). Frunexis sigue manual via deploy.sh.

## 2026-12-22 - Cierre de sesion: produccion, convencion y automatizacion

### Sello en produccion (verificado en HTML/CSS servido)
- namp.cl (`hero__comet`+`mark-comet`+`#c4b5fd`), kpp.namp.cl login, frunexis.namp.cl login, hub mocks-iplacex.

### MP
- `refactor/services-UIUX-refactor` mergeada a `main` (`10cacee`) — sello + refactor completo, ya repasado por el usuario.
- MP no tiene produccion propia (sin Dockerfile/compose); su marca se propaga a los sitios consumidores.
- Creado `MP/.devin/rules/workflow.md` (el repo no tenia reglas).

### Convencion de ramas (transversal)
- Ya existia en KPP/Frunexis/Editora/Sconect; agregada a `namp-ingenieria/.devin/rules/namp-rules.md` (seccion `# Ramas`) y a MP.
- Canon: rama `feat|fix|refactor/<kebab>` -> PR/merge a `main` -> el merge dispara el deploy.
- **Proteccion de main**: GitHub no enforza rulesets en repos privados sin plan Team. Opciones evaluadas: repo publico / Team ~US$4/mes / hook local `pre-push`. DECISION PENDIENTE del usuario; si se aprueba, instalar hook en namp-ingenieria, kaipetpoint, Frunexis, MP, editora.

### Automatizacion de deploys
- Webhooks Dokploy reparados y verificados (`done` en tabla deployment):
  - namp-web: `https://dokploy.namp.cl/api/deploy/compose/bXIE_FCsj33Wz5McYCKqW`
  - kpp: `https://dokploy.namp.cl/api/deploy/compose/8Fw6z4q7SzUssTE6Pjz8e`
  - Los webhooks viejos existian pero apuntaban a URLs invalidadas; se actualizo el Payload URL en GitHub (Settings > Webhooks).
  - Ojo: main queda "caliente" — push directo a main = deploy directo a produccion (refuerza la necesidad del flujo por ramas).
- Frunexis sigue manual (`/opt/frunexis`, sin git): `./deploy.sh frunexis`. Pendiente opcional: migrarlo a Dokploy para auto-deploy.
- `Desarrollo/deploy.sh` queda como respaldo: `{namp|kpp|frunexis|mocks}`.

### Notas infra
- uptime-kuma vive dentro del proyecto kaipetpoint en Dokploy (solo agrupacion; se puede mover a un proyecto "infra").
- Editora local corriendo: front :4206, backend :8086 con H2 en memoria (datos volatiles, re-seed al reiniciar). Pendiente credenciales reales de postgres o paquete `editora-db.sql`.
