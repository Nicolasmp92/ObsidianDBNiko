# Log — IPLACEX-Biblioteca (plataforma digital)

Bitácora append-only. Tipos: HECHO / DECISIÓN / HIPÓTESIS / RIESGO / PENDIENTE.

Proyecto nacido 2026-12-20 desde el análisis de las cotizaciones 2026-004/005
(borradores nunca enviados). Cliente compartido con la línea DSpace-CRIS:
IPLACEX — Paula Vega (pvega@iplacex.cl). Relación comercial madre:
`03_Proyectos/DSpace-CRIS/clientes/IPLACEX/`.

## 2026-12-20 — Levantamiento del ecosistema real de Biblioteca

- **HECHO** — Auditoría en vivo de los 4 sistemas públicos de Biblioteca
  IPLACEX: `catalogokoha.iplacex.cl` (Koha ILS, vivo, 214 resultados),
  `itmsp.museknowledge.com` (Muse, discovery federado suscrito + proxy),
  `bibliografias.iplacex.cl` (PHP legado, XHTML 1.0, plantilla W3Layouts) y
  `portalbibliotecadigital.iplacex.cl` (WordPress tras Cloudflare).
- **HECHO** — Extracción completa del corpus de bibliografías curriculares:
  **10.057 filas**, 105 carreras, 966 asignaturas únicas, 10 escuelas,
  bimestres 1–20; 99,9% con enlace a Koha (biblionumber) y 95,5% con libro
  digital vía proxy Muse. Datos planos y denormalizados: duplicados, typos
  en citas, entidades HTML doble-codificadas (`&amp;nbsp;`). Insumos:
  `insumos/bibliografias-index-raw.html` (11,4 MB), corpus estructurado en
  `insumos/datos-corpus-bibliografias.json`.
- **HECHO** — Decay verificado en el portal WordPress: contadores
  "Biblioteca en cifras" todos en +0 y los 8 enlaces de "Bibliografías por
  Escuela" muertos (`href="#"`).

## 2026-12-20 — Análisis de cotizaciones pendientes (exploracion-analisis, CONDENSADO)

- **DECISIÓN** — Las cotizaciones 2026-004 (bibliografías) y 2026-005
  (portal, opciones A/B) nunca se enviaron y quedan reemplazadas por una
  sola propuesta combinada **2026-006 "Programa de modernización digital
  de Biblioteca"**: módulo 2 = sistema de bibliografías curriculares
  ($3,1M), módulo 3 = portal plataforma a medida ($2,8M). Se descarta el
  nombre "buscador" (invita comparación con Muse, que ya pagan) y la
  opción A WordPress como oferta activa (el decay del WP la invalida;
  queda mencionada como alternativa a solicitud). Sin total sumado visible
  (evita sticker shock mientras 2026-003 $7,8M sigue en evaluación).
  Frontera explícita: Koha/Muse/aula virtual son terceros — integración
  por enlaces, no soporte.
- **HECHO** — Mockups data-informed en `entregas/mockups/`: hub
  `index.html`, `portal/` (home modernizado con buscador federado, mosaico
  de 10 escuelas con enlaces vivos a bibliografías, 6 bases de datos
  reales, noticias reales, cifras corregidas) y `bibliografias/` (app con
  corpus real completo: drill escuela→carrera→asignatura, búsqueda libre
  insensible a tildes, paginación, píldoras Koha ↗/Leer ↗, deep-link por
  escuela). Chrome compartido con baseline UX (sticky + progreso,
  hamburguesa, FAB accesibilidad, scroll-top, utility strip).
- **VERIFICADO** — Playwright 1366/390: 3 vistas sin overflow horizontal,
  cero imágenes rotas, cero errores de consola; drill INF→10 carreras→26
  asignaturas→75 referencias; búsqueda "python"→6; deep-links #SAL/#GAS OK.
  Capturas en `entregas/mockups/renders/`.
- **HECHO** — Cotización 2026-006 generada: fuente
  `entregas/cotizacion/cotizacion-programa-iplacex.html` (+ body/CSS),
  snapshot PDF+HTML en `02_Outputs/IPLACEX-Biblioteca/2026-12-20-cotizacion-programa/`.
  PDF verificado: 5 páginas, montos $3.100.000 y $2.800.000, corpus 10.057,
  frontera Koha/Muse explícita, sin total combinado.
- **PENDIENTE** — No enviar antes de enero 2027: presentar junto a la
  respuesta de 2026-003 o en la reunión de seguimiento, idealmente con
  demo en vivo del mock de bibliografías. Abierto con el usuario: si
  Paula pidió explícitamente estas piezas o son propuesta proactiva
  (define el encuadre del documento al presentar).
- **PENDIENTE** — Los documentos históricos 2026-004/005 se conservan en
  `02_Outputs/Bibliografias-IPLACEX/2026-12-16-cotizacion/` como referencia.

## 2026-12-20 — Cotizaciones separadas regeneradas (segundo intento)

- **DECISIÓN** — Por instrucción del usuario se descarta el formato de
  programa combinado (2026-006) y se vuelve a cotizaciones separadas, tal
  como Paula las pidió en la conversación. Se eliminaron los históricos
  de `02_Outputs/Bibliografias-IPLACEX/` (borradores 004/005 del 16-dic,
  nunca enviados) y el snapshot del programa 2026-006.
- **HECHO** — Dos cotizaciones nuevas, mismas numeraciones pero contenido
  regenerado con el análisis del ecosistema real:
  - **2026-004** "Sistema de bibliografías curriculares" — $3.100.000
    primer año (etapas $2,5M + soporte $600k). Alcance actualizado:
    dimensión bimestre, enlaces Koha/e-books, migración de los 10.057
    registros verificados, nota del prototipo funcional existente.
  - **2026-005** "Portal de Biblioteca Digital" — $2.800.000 primer año
    (plataforma a medida $2,2M + soporte $600k). Diagnóstico con decay
    verificado (contadores sin datos, 8 enlaces de escuelas vacíos).
    Opción renovación WordPress mencionada solo como alternativa a
    solicitud.
- **HECHO** — Fuentes en `entregas/cotizacion/`; snapshots HTML+PDF en
  `02_Outputs/IPLACEX-Biblioteca/2026-12-20-cotizaciones/`. PDFs
  verificados con pypdf: 3 páginas cada uno, todos los montos presentes,
  cero residuos del formato combinado.
- **PENDIENTE** — Ambas siguen en borrador: presentar en enero 2027 con
  la respuesta de 2026-003 o en la reunión de seguimiento, idealmente
  con demo del mock.

## 2026-12-21 — URLs de los sistemas vigentes incluidas en cotizaciones

- **HECHO** — A pedido del usuario, las cotizaciones 2026-004 y 2026-005 ahora nombran explícitamente las URLs de los sistemas actuales del cliente: `bibliografias.iplacex.cl` (lead de 004), `portalbibliotecadigital.iplacex.cl` (lead de 005), `catalogokoha.iplacex.cl` e `itmsp.museknowledge.com` (fronteras de terceros en ambas). Las cuatro URLs verificadas en vivo antes de escribir: bibliografias y portal responden 200; catalogokoha 200 — ojo, `koha.iplacex.cl` (sin "catalogo") NO resuelve, el correcto es `catalogokoha`. Nuevo estilo `.url-ref` en `_style.css` (píldora esmeralda, coherente con el sistema). PDFs regenerados con Chrome headless, 3 páginas cada uno, URLs verificadas en el texto extraído. Snapshots en `02_Outputs/IPLACEX-Biblioteca/2026-12-20-cotizaciones/` actualizados. Siguen en borrador hasta enero.

## 2026-12-21 — Lenguaje llano aplicado + PDFs finales en 3 páginas limpias

- **DECISIÓN/REGLA NUEVA** — El usuario detectó jerga técnica incomprensible para la clienta (mobile-first, VPS, HTTPS, biblionumber, renderizado en servidor, wp-admin, plugin, metadatos, buscador federado, hosting). Regla permanente creada: `00_Reglas_y_Estandares/reglas/Lenguaje llano en documentos comerciales.md` — aplica a todas las cotizaciones futuras, con tabla de reemplazos. Criterio: nombres de productos que el cliente ya usa (WordPress, Koha, Muse) y términos de SU dominio (malla curricular) sí se mantienen.
- **HECHO** — Ambas cotizaciones reescritas en lenguaje llano verificado por extracción (cero jerga restante). De paso se precisó la ambigüedad de alcance del "buscador federado" → ahora dice explícitamente que es el buscador de Muse que ya conocen.
- **FALLA+CORRECCIÓN** — El texto llano (más largo) rompió la paginación: apareció una página vacía y Etapa 3 quedaba cortada. Causas encontradas en cadena: (1) el CSS de las cotizaciones está INLINE en cada HTML — editar `_style.css` no hacía nada; (2) sheets de exactamente 11in producen página fantasma por redondeo en el borde; (3) el chrome headless CLI genera distinto que playwright — la generación final quedó con playwright `page.pdf()` que produce las 3 páginas exactas. Compactados hero/tiers, verificado visualmente: Etapa 3 completa, 3/3 páginas sin vacías, footer correcto.
- **HECHO** — Mock del programa levantado localmente en `:8377` para revisión final con el usuario (hub + portal + bibliografías). Plan declarado por el usuario: revisar mock → cargarlo en el VPS como demo → enviar cotizaciones enganchando con la demo en vivo.

## 2026-12-21 — Intro llana en 2026-005: qué ES el portal antes del diagnóstico

- **HECHO** — Feedback del usuario: el objetivo/alcance de la cotización del portal era técnicamente correcto pero ruido para la clienta — entraba de lleno al diagnóstico sin presentar primero qué es el portal. Se auditó el sitio real para describirlo con precisión: vitrina de noticias/eventos/tutoriales, presentación del equipo, libros nuevos, mesa "Biblioteca responde" y accesos al buscador/bibliografías/materiales/aula virtual. Nuevo lead en dos párrafos: primero QUÉ ES en palabras simples, después el desgaste. Comprimido iterativamente midiendo con playwright print-emulation hasta calzar en la hoja (line-height 1.48→1.4 en ambas, hero compactado, tier texts recortados, "segura por arquitectura" eliminada por jerga). Verificado: ambas 3/3 páginas sin vacías, Etapa 3 completa, visual correcto.
- **LECCIÓN** — Iteración de layout de impresión: medir `bottom` real del contenido en emulación print con playwright es la verificación correcta; scrollHeight queda topado por min-height y el PDF del CLI chrome difiere del de playwright. El flujo rápido: medir → ajustar → playwright page.pdf → contar páginas con pymupdf + render visual de p1.


## 2026-12-22 — Demo publicada en produccion

- **HECHO** — Hub de mockups desplegado en el VPS: https://namp.cl/mocks-iplacex/ (contenedor `mocks-iplacex` nginx:alpine + labels Traefik PathPrefix sobre namp.cl, mismo patron que ig-media; contenido en `/home/niko/mocks-iplacex/mocks-iplacex/` — la subcarpeta homonima es obligatoria porque Traefik PathPrefix no strippea).
- **VERIFICADO** — Hub + portal + bibliografias + cris + 3 PDFs + assets: todos 200 con contenido real; click "Ver mockup" navega correcto; cero recursos fallidos.
- **HECHO** — Sello NAMP "Mecanica Celeste" propagado a todos los proyectos: MP footer, namp-ingenieria hero+header (dialectos hero__/mark-), KPP y Frunexis login. Commits pusheados: MP abe5d50, namp-ingenieria ce46b98 (+915f3bd), kaipetpoint 32ac907, frunexis 50413e7. Lint verde en KPP y Frunexis.
- **PENDIENTE** — El sello nuevo llega a cada sitio con su deploy (namp.cl por Dokploy webhook roto: bundle manual como antes). Demo IPLACEX lista para enviar junto a las cotizaciones.
