# Log — IPLACEX (instancia DSpace-CRIS)

Bitácora append-only. Tipos: HECHO / DECISIÓN / HIPÓTESIS / RIESGO / PENDIENTE.

La historia anterior al 2026-12-04 queda en `../../log.md` de DSpace-CRIS:
primer contacto, reunión con Paula, cotización inicial y publicación del repo.
No se reescribe esa bitácora; este expediente parte como continuación.

## 2026-12-04 — Expediente IPLACEX creado

- **DECISIÓN** — IPLACEX queda organizado como instancia/cliente dentro de la
  línea de producto DSpace-CRIS. La raíz `03_Proyectos/DSpace-CRIS/` conserva
  el conocimiento general; esta carpeta conserva relación comercial, alcance,
  insumos, entregas y operación específica.
- **HECHO** — `CLIENTE-IPLACEX.md` movido desde la raíz del proyecto a esta
  carpeta. Cotización reubicada: fuente editable en
  `entregas/cotizacion/cotizacion-iplacex.html`; snapshot entregable en
  `02_Outputs/DSpace-CRIS/IPLACEX/2026-12-03-cotizacion/`.
- **DECISIÓN** — El CRIS UOH queda declarado como fuente técnica reusable para
  implementación y para alimentar `dspace-cris-kit`, bajo frontera estricta:
  patrones/runbooks/métodos sí; datos, configuración institucional, credenciales
  ni tema UOH no.
- **PENDIENTE** — Levantar el lab IPLACEX: `docker compose up -d` en PC casa o
  VPS, admin, `initialize-entities` ×2 y `scripts/mock-estructura.sh`.
- **PENDIENTE** — Confirmar valores de cotización antes de enviar a Paula
  (borrador: MVP $3,8M / datos $2,0M / producción $1,2M = $7,0M).
- **HECHO** — Reglas del vault actualizadas para sostener esta estructura: `insumos/` y `entregas/` dentro de proyectos solo con contenido real; `02_Outputs/` queda como snapshot congelado/final. Convenciones, `estructura.md` y `GEMINI.md` sincronizados.
