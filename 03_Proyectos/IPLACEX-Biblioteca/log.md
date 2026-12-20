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
