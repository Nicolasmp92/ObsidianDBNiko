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

## 2026-12-04 — Auditoría estática, contrato mock e incidente Docker

- **RIESGO** — NIKO-NOTE no debe ejecutar Docker ni habilitar virtualización: el equipo ya se ha inestabilizado varias veces por WSL2/Hyper-V. En este equipo queda permitida solo edición/auditoría; el lab debe levantarse en VPS u otro equipo validado.
- **HECHO** — Un intento de instalación local de Docker Desktop habilitó `Microsoft-Hyper-V`, `Microsoft-Windows-Subsystem-Linux` y `VirtualMachinePlatform`. Se contuvo la instalación y se ejecutó rollback limpio: Docker Desktop desinstalado y las tres características deshabilitadas con DISM (`exit=3010`, requiere reinicio). Evidencia local: `C:\Users\ferlu\docker-rollback-iplacex.log`.
- **PENDIENTE** — Después del próximo reinicio controlado de NIKO-NOTE, verificar que Hyper-V/WSL/VirtualMachinePlatform quedaron efectivamente deshabilitados y que Windows arranca estable.
- **HECHO** — Auditoría estática del repo `dspace-cris-iplacex` convertida en commit local `762da13` (`main` queda `ahead 1`, sin push): puertos locales limitados a `127.0.0.1`, override VPS con `!reset` y Compose v2.24+, SSR interno por `rest.ssrBaseUrl=http://dspace:8080/server`, `ui.host` tratado como bind interno, variables admin alineadas y rutas absolutas para `initialize-entities`.
- **HECHO** — `scripts/mock-estructura.sh` quedó validado contra una API REST DSpace simulada en Python: login CSRF correcto, creación UTF-8 correcta y dos ejecuciones consecutivas `rc=0`; resultado estable: 4 comunidades y 6 colecciones, sin duplicados en la segunda pasada. Esta prueba verifica contrato/idempotencia, no reemplaza la prueba real contra DSpace.
- **PENDIENTE** — Siguiente paso técnico real: levantar en VPS/equipo validado, crear admin, ejecutar `initialize-entities` ×2, verificar `entity_type=13` y `relationship_type=22`, correr `scripts/mock-estructura.sh`, revisar UI/tema y recién después promover aprendizaje genérico al `dspace-cris-kit`.
