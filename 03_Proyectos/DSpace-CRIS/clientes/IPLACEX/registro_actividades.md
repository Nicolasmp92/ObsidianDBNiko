# Registro de actividades — IPLACEX (instancia DSpace-CRIS)

Tabla append-only. Detalle narrativo en `log.md`. Las actividades anteriores al
2026-12-04 se heredan como resumen desde la bitácora padre DSpace-CRIS.

| Fecha | Actividad | Evidencia |
|---|---|---|
| 2026-11-26 | Primer contacto con Paula Vega; reunión agendada | Bitácora padre DSpace-CRIS |
| 2026-12-03 | Reunión con Paula: cotización por fases y prioridad MVP CIIED | `CLIENTE-IPLACEX.md`; bitácora padre |
| 2026-12-03 | Cotización 3 tiers generada como borrador | `entregas/cotizacion/cotizacion-iplacex.html`; snapshot en `02_Outputs/` |
| 2026-12-03 | Repo `dspace-cris-iplacex` publicado con compose, tema y mock | GitHub `Nicolasmp92/dspace-cris-iplacex` |
| 2026-12-04 | Expediente IPLACEX creado dentro de DSpace-CRIS/clientes y cotización reubicada | `MOC - IPLACEX.md`, `log.md` |
| 2026-12-04 | Incidente Docker en NIKO-NOTE contenido; rollback limpio ejecutado y verificación post-reinicio pendiente | `log.md`; `C:\Users\ferlu\docker-rollback-iplacex.log` |
| 2026-12-04 | Compose/env/SSR/mock corregidos y validación de contrato mock ejecutada; commit local `762da13` pendiente de push | Repo `dspace-cris-iplacex`; `log.md` |
| 2026-12-09 | Vault y repo IPLACEX actualizados desde GitHub; conflictos integrados; `.env` local creado; Docker no ejecutado por restricción NIKO-NOTE | `log.md`; repo `dspace-cris-iplacex` commit local `d2181ba` |
| 2026-12-09 | Cotización R1 regenerada con soporte anual incluido ($4,2M) y total primer año $11,2M; PDF verificado | `entregas/cotizacion/cotizacion-iplacex.html`; `02_Outputs/DSpace-CRIS/IPLACEX/2026-12-09-cotizacion-soporte-anual/` |
| 2026-12-09 | Script mock fusionado validado con API simulada; falla HAL `subcommunities` reproducida y corregida; commit `566638d` | Repo `dspace-cris-iplacex`; `log.md` |
| 2026-12-09 | Cotización R2 rediseñada con identidad NAMP (hero carbón, orbital N, dorado/esmeralda, iconos lineales); PDF 3 páginas verificado | `entregas/cotizacion/cotizacion-iplacex.html`; `02_Outputs/DSpace-CRIS/IPLACEX/2026-12-09-cotizacion-institucional/` |
| 2026-12-09 | Roadmap completo de deploy VPS automatizado creado: GitHub Actions + SSH + git bundle + compose, con fases hasta operación/rollback/cliente | `ROADMAP-DEPLOY-VPS.md` |
| 2026-12-09 | Cotización R3: soporte rebajado a $200k/mes ($2,4M/año); total primer año $9,4M; PDF verificado | `entregas/cotizacion/cotizacion-iplacex.html`; `02_Outputs/DSpace-CRIS/IPLACEX/2026-12-09-cotizacion-institucional-r3/` |
| 2026-12-09 | Cotización R4: precio redistribuido bajo $7M (MVP $3,8M intacto, soporte 6 meses incluidos + $100k/mes desde mes 7); "Tier" reemplazado por "Etapa"; PDF verificado | `entregas/cotizacion/cotizacion-iplacex.html`; `02_Outputs/DSpace-CRIS/IPLACEX/2026-12-09-cotizacion-institucional-r4/` |
| 2026-12-09 | Cotización final $7,8M: implementación $6,6M (MVP $3,8M) + soporte $1,2M (6 meses incluidos + $200k/mes); snapshots R1–R4 eliminados, queda versión única 2026-003 | `entregas/cotizacion/cotizacion-iplacex.html`; `02_Outputs/DSpace-CRIS/IPLACEX/2026-12-09-cotizacion/` |
| 2026-12-10 | Cotización ajustada a figura honorarios: cláusula boleta+retención agregada, "se factura" corregido; namp.cl auditado (inconsistencia +IVA en /precios reportada) | `02_Outputs/DSpace-CRIS/IPLACEX/2026-12-09-cotizacion/` |
| 2026-12-11 | Cotización 2026-003 enviada a Paula por WhatsApp el 10-12 con encuadre MVP/etapas independientes; Paula "quedo atenta"; respuesta esperada en enero 2027 | conversación WhatsApp registrada en `log.md` |
| 2026-12-11 | Deploy VPS automatizado implementado y pusheado (`665308e`); llave SSH dedicada validada; DNS demo/api verificados; checklist de secrets para usuario creado | Repo `dspace-cris-iplacex`; `ROADMAP-DEPLOY-VPS.md`; `ACCIONES-USUARIO-DEPLOY-VPS.md` |
| 2026-12-11 | Demo VPS operativa: CRIS inicializado (13/22), mock real idempotente, Angular production en CI, workflow #5 exitoso, API/UI HTTPS 200 y branding/comunidades verificados | `log.md`; repo commit `f7e58ea`; `https://demo-iplacex.namp.cl` |
| 2026-12-11 | Llave privada local de deploy eliminada tras validación; queda solo en GitHub Secrets | `log.md`; `ACCIONES-USUARIO-DEPLOY-VPS.md` |
| 2026-12-11 | Backup diario IPLACEX implementado y restore validado (13/22/4); monitores Kuma UI/API verdes con alerta Gmail | `log.md`; repo commits `f4c0524`/`6c0bcd0`; `scripts/backup-iplacex-vps.sh` |
| 2026-12-16 | Estructura CRIS real por unidades, 16 entidades/19 relaciones y diseño social+i18n publicados; workflow corregido tras falso verde #16 | `log.md`; repo commits `8dc4f15`/`ebd20f6`/`444f2c2`/`16113dd`; run #18; `https://demo-iplacex.namp.cl` |
| 2026-12-18 | Mockups CRIS data-informed generados desde webs públicas IPLACEX: 6 páginas HTML, corpus JSON, 5 PDFs fuente y capturas desktop/mobile verificadas sin overflow ni imágenes rotas | `entregas/mocks-cris-data-informed/`; `renders/verificacion.md`; `log.md` |
| 2026-12-18 | Imágenes rotas del preview diagnosticadas y corregidas: assets autocontenidos, imagen real del concurso agregada y 12/12 vistas HTTP verificadas; análisis estructural de implementación CRIS nativo documentado | `entregas/mocks-cris-data-informed/renders/verificacion.md`; `log.md` |
| 2026-12-18 | Roadmap incremental CRIS creado; reglas anti-núcleo y baseline frontend generadas; estándar SCK ampliado; mockup corregido con hamburguesa, progreso, accesibilidad y scroll-top verificados en 12/12 vistas | `ROADMAP-DISENO-CRIS.md`; `dspace-cris-iplacex/.devin/`; `sck/.devin/rules/frontend-standards.md`; `renders/verificacion.md`; `log.md` |
| 2026-12-18 | Hero del mockup corregido para que tarjetas flotantes no tapen caption; scroll-top cambiado a sistema blanco/naranjo consistente con accesibilidad | `mockups/styles.css`; `renders/control-hero-overlap.json`; `renders/control-scroll-top-naranjo.png`; `log.md` |
| 2026-12-18 | Navbar sticky permanente canonizado como estándar transversal para que progreso scroll, accesibilidad y scroll-top convivan como baseline de proyectos | `sck/.devin/rules/frontend-standards.md`; `dspace-cris-iplacex/.devin/rules/cris-frontend-baseline.md`; commits `d9c5341`/`2c566fe`; `log.md` |
| 2026-12-18 | Corregida causa estructural del navbar sticky del mockup y añadida verificación de permanencia tras scroll profundo al estándar | `mockups/layout.js`; `mockups/styles.css`; `renders/verificacion.md`; commits `sck 0b8415f` / CRIS `e74d17d`; `log.md` |
| 2026-12-18 | Utility strip institucional compacta incorporada al chrome sticky superior y añadida al menú hamburguesa mobile | `mockups/layout.js`; `mockups/styles.css`; `renders/verificacion.md`; capturas `control-utility-*`; `log.md` |
| 2026-12-18 | Push final de reglas CRIS y estándares frontend; ambos repos quedaron sincronizados y limpios | `dspace-cris-iplacex@e74d17d`; `sck@0b8415f`; `log.md` |
