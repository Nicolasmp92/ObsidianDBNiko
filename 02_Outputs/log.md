# Log — 02_Outputs (entregables)

Registro append-only de todo lo producido para entregar: posts, informes,
propuestas, presentaciones. Convención: subcarpeta por proyecto
(`02_Outputs/<proyecto>/`), nombre con fecha `YYYY-MM-DD-<slug>`.

Entradas tipificadas: ENTREGADO / BORRADOR / DECISIÓN.

## 2026-11-11

- **DECISIÓN** — Se crea `02_Outputs/` como zona de entregables del vault:
  separa "lo producido" de "lo en curso" (03_Proyectos) y de la captura
  (01_Inputs). Ref: `estructura.md` + Convenciones del Vault.
- **PENDIENTE** — Posts de Instagram de MP y NAMP viven en sus repos satélite
  (`<repo>/instagram/`); registrar aquí referencias cuando se publiquen, no
  duplicar los archivos.

## 2026-11-06

- **BORRADOR** — Media kit Instagram NAMP en repo satélite `namp-ingenieria`, rama `feat/media-kit-instagram`: `instagram/` (brand/*.svg, avatar PNG, post-01-lanzamiento PNG con datos reales, plantillas feed/historia/destacada + previews, render.ps1, README del kit). Publicación pendiente: falta merge a `main` y handle de IG.
- **DECISIÓN** — Corrección del usuario: los entregables sí se copian físicamente a `02_Outputs/<proyecto>/` (la regla anterior de "no duplicar" queda solo como referencia cruzada; el vault es la fuente de entrega). Fuente editable espejo sigue en el repo satélite.
- **ENTREGADO** — `NAMP/2026-11-06-media-kit-instagram/`: media kit completo — isotipo SVG (mark + horizontal dark/light), avatar PNG, post lanzamiento PNG con datos reales, plantillas feed/historia/destacada + previews, render.ps1, README. Espejo en `namp-ingenieria` rama `feat/media-kit-instagram` (pendiente merge). Falta handle IG.
- **ENTREGADO (v2)** — `NAMP/2026-11-06-media-kit-instagram/` resincronizado: isotipo rediseñado (monograma N + arcos, sin fuentes) propagado a logos SVG, avatar, post-01 y plantillas. El mismo mark quedó integrado en la web (header/hero/favicon/og-cover) en `feat/media-kit-instagram` → `ddc26d1`.

## 2026-11-18

- **ENTREGADO (v3)** — `NAMP/2026-11-06-media-kit-instagram/` resincronizado desde `namp-ingenieria/instagram/`: **contenido semilla completo** — post-02-servicios (los 3 servicios reales del sitio, espejo de las cards con índice de etapa), post-03-kpp (prueba social: POS real de demo.namp.cl en mockup de navegador, capturas renovadas en `assets/` con Playwright), 4 portadas de destacadas (`destacadas/` — servicios/proyectos/demo-kpp/contacto). Post-01 corregido: chips ahora son los 3 servicios del sitio (antes 6 incl. Cloud/UX/Ciberseguridad deslistadas). **Toolchain**: `render.sh` para Linux/macOS (antes solo render.ps1 Windows) + Inter 4.1 empaquetada en `fonts/` vía `brand/fonts.css` — renders idénticos en cualquier PC sin depender de fuente instalada.
- **ENTREGADO (v4)** — `NAMP/2026-11-06-media-kit-instagram/` resincronizado: realineación visual al namp.cl actual (cometas del hero, eyebrow con guion dorado, ambient 3 halos, tiles dorados 44px, índices fantasma, radios 12px). 14 fuentes HTML/SVG + 11 PNG re-renderizados y revisados.

## 2026-12-04

- **DECISIÓN** — `02_Outputs/` queda definido como estante de entregables congelados/finales: no se edita como fuente viva; la producción editable vive en `03_Proyectos/<proyecto>/entregas/` y al entregar se copia aquí como snapshot versionado/fechado.
- **BORRADOR** — `DSpace-CRIS/IPLACEX/2026-12-03-cotizacion/`: snapshot físico de `cotizacion-iplacex.pdf` + `cotizacion-iplacex.html`. La fuente editable quedó en `03_Proyectos/DSpace-CRIS/clientes/IPLACEX/entregas/cotizacion/`. Valores aún por confirmar antes de enviar a Paula.
