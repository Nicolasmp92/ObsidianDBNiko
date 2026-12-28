---
tipo: registro
proyecto: frunexis
---
# Registro de actividades — Frunexis

Tabla estructurada **append-only**. Una fila por actividad verificable; las filas nuevas van al final. El registro completo por-commit vive en `Frunexis/registro_actividades.md` (repo).

| Fecha | Actividad | Evidencia |
|---|---|---|
| 2026-10-02 | Triage: reemplazar Laravel por stack SCK, alcance catálogo + personal (agenda → sconect) | migraciones v1 leídas; decisión del usuario |
| 2026-10-02 | Reemplazo por kit en `feat/stack-v2-sck` + renombrado sck→frunexis + items eliminado | `git archive` + renombrado global |
| 2026-10-02 | Backend: 5 entidades + 5 repos + 5 controllers + seed catálogo | `mvn test` verde |
| 2026-10-02 | Frontend: 5 páginas CRUD + rutas + iconos sidebar | build/lint/test verdes |
| 2026-10-02 | BD `frunexis`/`frunexis_user` + `include-message=always` | smoke: 200/201/409/401 |
| 2026-10-02 | Promovido a main (PR #10, `b969b80`); tag `v1-laravel` | git log remoto |
| 2026-10-02 | Puertos propios 8082/4202/4002 commiteados | PR #11; grep sin restos |
| 2026-10-02 | RBAC granular: roles/permisos/joins + @PreAuthorize + seeder matriz v1 | smoke: 403/200 por permiso, grant sin re-login |
| 2026-10-02 | Estructura v1: hoja de vida 8 tabs, contratos drill-down, temporada vigente única, modal permisos | build/lint/test verdes |
| 2026-10-02 | README documenta RBAC + bitácoras cerradas | PRs #12 (`ebbcd27`) y #13 (`1103032`) |
| 2026-10-03 | Credenciales seed unificadas `nikolasmp92@gmail.com`/`niko9214` (en vivo + defaults) | login 200 vs API |
| 2026-10-04 | Paletas+preferencias+login portados de SCK; fix prerender | `cb65de1`,`96c734c` 9/9 tests |
| 2026-10-04 | Fix sesión SSR portado de KaiPetPoint (cookie SSR + auth) | `9d76aa1` 11/11 tests |
| 2026-10-04 | Fix tooltip DomPortal (parentNode) portado de KaiPetPoint | `4b3105f` + spec |
| 2026-10-04 | Sistema de dialogos modales portado de KaiPetPoint (6 paginas a modal, 6 confirms reemplazados; alerts de error pendientes) | `4a3cd6d` en `feat/paletas-tema` 12/12 |
| 2026-12-06 | Especies: facetas temporada+catálogo con conteos, progreso N/M, orden pendientes, masiva por familia/filtro, toasts | lint + smoke Playwright (`12de6f7`, `02640c2`) |
| 2026-12-06 | Clonar selección de temporada: endpoint transaccional + diálogo «Copiar selección…» | smoke 22→39/39 (`f557fe9`) |
| 2026-12-27 | RRHH: hoja de vida con persistencia en 4 tabs (notas, disciplina, evaluaciones, documentos) + permisos records.* + seed; remuneraciones → fase D | `7569469` en main; smoke API 200/201/204; deploy prod verificado |
| 2026-12-27 | Foto del trabajador: tabla worker_photos + endpoints GET/PUT/DELETE foto + UI en tab Datos + credencial imprimible | `15cde72` en main; smoke 200/400/204/404; deploy prod verificado |
| 2026-12-27 | Seed: fichas personales completas ficticias de los 8 trabajadores + backfill de campos nulos | `a19acff` en main; verificado dev + prod |
| 2026-12-27 | Asistencia: split captura/supervision — Marcacion (escaner+cuadrilla+digitar, /personal/marcacion, attendance.create) y Asistencia como supervision RRHH con correccion; marca lleva origen+registradoPor | `60f33d2` en main; smoke masiva 5 creadas; deploy prod verificado |
| 2026-12-27 | Marcacion: cuadrillas plegables — cabecera con chevron, auto-pliegue al completarse, override manual por sesion | `0172783` en main; deploy frontend prod |
| 2026-12-27 | Estandar SCK: chevron de colapso dentro de circulo con borde (marcacion, sidebar, especies, lotes) + regla en frontend-standards | `00b99ad` en main; deploy frontend prod |
| 2026-12-27 | Estandar SCK v2: chevron de colapso como piel .btn-colapso en @layer components (responde a paleta + group-hover); aplicado en Frunexis y portado a StarterCustomeKit | Frunexis `37d40db`, SCK `f34fa7d`; deploy frontend prod |
| 2026-12-27 | Sidebar: chevron de seccion como precursor a la izquierda (disclosure: derecha cerrado / abajo abierto) | `0cb8574` en main; deploy frontend prod |
| 2026-12-27 | Sidebar: seccion expandida lleva acento activo (linea + circulo en border/text-primary); linea nace del centro del circulo (ms-5.5) | `572f6f2`+`451f98f` en main; deploy frontend prod |
| 2026-12-27 | Sidebar: acordeon de una sola seccion abierta — linkedSignal sobre la URL resetea al navegar (otra vista cierra la anterior); sin persistencia localStorage | Frunexis `fa0e639`, SCK `f754784`, KPP `9e4c731`; deploy frontend prod |

## Punto de retomada (sesion 2026-12-27)

- **Pendiente inmediato:** layout de 2 cards en tab Datos personales de `trabajador-detalle.page.ts` — datos personales a la izquierda + card credencial (foto+QR) a la derecha en desktop (`lg:grid-cols-2`, apiladas en movil). Pedido por Niko con captura: sobra espacio a la derecha. Se interrumpio por el trabajo del sidebar.
- Sidebar finalizado: acordeon de una sola seccion abierta (linkedSignal sobre URL, sin localStorage), precursor chevron + guia del centro del circulo + acento al expandir. Mismo codigo en Frunexis/SCK/KPP.
- Backlog: remuneraciones (fase D RRHH), eslabon Proceso en cadena de trazabilidad, canales kiosco/geo para marcacion.
| 2026-12-28 | Login: firma NAMP como footer fijo (hairline + marca orbital h-10, centrada) en Frunexis/SCK/KPP; cabid recibe el credito en el pie global del sitio; regla en frontend-standards | Frunexis `25ebe9b`, SCK `b4162f2`, KPP `e03a10f`, cabid `90bbc4e`; deploy frontend prod |
| 2026-12-28 | Login: firma NAMP sin hairline (flota sobre el fondo); SCK unificado a main (feat/login-recordar estaba desactualizada — mergeada y borrada, dev :4201 ahora sirve main) | Frunexis `2e84242`, SCK `a963681`, KPP `8efc7c2`; deploy frontend prod |
| 2026-12-28 | Login Frunexis: horizontes como tiles 3x2 (divide-x apretaba rotulos largos); SCK: marca orbital igualada a la version canonica con cometas | Frunexis `a6548ac`, SCK `123500a`; deploy frontend prod |
| 2026-12-28 | Login Frunexis: card a max-w-md (448px) alineada con la grilla de tiles | `13c7006` en main; deploy frontend prod |

### 2026-02-25 — Port de mejoras del kit SCK + deploy

- `.btn-accion` (acciones de fila por intención) + `.tabs-carpeta` + aire en guías
  verticales. 15 botones migrados en 8 páginas. `b12fba8` → frontend en producción.

### 2026-02-25 (2) — Acciones de fila con iconos

- Migración texto→`.btn-accion` icono: ver=ojo, editar=lápiz, eliminar=peligro en
  trabajadores + especies + temporadas + contratos + 4 tabs hoja de vida.
  `e03eed8` → producción. Regla en SCK: `lucideEye` para "ver", lupa para "buscar".

### 2026-02-25 (3) — Piel .interruptor

- Switch de estado como componente del sistema; migrados usuarios y especies.
  `59d8031` → producción.

## 2026-12-28 — Campo madurado: auditoría + ficha de cuartel (0.3.0)

- **Auditoría** (`auditoria-evidencia` + `desarrollo-aplicaciones`): veredicto
  APTO_CON_OBSERVACIONES. Backend sólido (permisos, validación, DTOs);
  hallazgos: DELETE cuartel con labores → FK 500, kgCosechados en
  cualquier tipo, formularios con inputs ad-hoc sin labels, sin ficha.
- **Backend** (`e52bc33`): DELETE cuartel con labores → 409 honesto
  ("tiene N labores: desactívalo o elimina sus labores primero");
  kgCosechados solo se persiste en cosecha. Smoke verificado en local.
- **Frontend**: ficha `/campo/cuarteles/:id` — identidad + tabs
  Resumen/Labores + stats (labores, kg, kg/ha, última labor); formularios
  compartidos `cuartel-form`/`labor-form` (labels + .input + .interruptor);
  gates `fields.*`/`field_tasks.*`; ojo "ver ficha" en filas.
- **Specs**: `back/campo.md` + `front/campo.md` en el vault.
- **Release 0.3.0** → producción (frunexis.namp.cl).
- Pendiente documentado: `responsable`/`cuadrilla` texto libre → vínculo
  real a trabajadores es fase D (rendimiento por trabajador/labor/cuartel).

## 2026-12-28 — Packing madurado: auditoría + ficha de recepción (0.4.0)

- **Auditoría** (`desarrollo-aplicaciones`, OODA condensado rama A):
  backend sólido (permisos `receptions.*`/`processes.*`, DTOs,
  validación) con 5 hallazgos; frontend con déficit de madurez
  (formularios ad-hoc, sin ficha, sin gates).
- **Backend** (`9f93b25`): DELETE recepción con procesos → 409;
  proceso como eslabón "Proceso packing" en `/lotes/{id}/cadena`
  (gap documentado del MOC — cerrado); eliminar/recambiar proceso
  recalcula recepción (procesada → recibida si queda sin procesos);
  lote avanza recibido → procesado al primer proceso; validación
  400 si clasificados > entrada; `procesos?recepcionId=`.
- **Frontend**: ficha `/packing/recepciones/:id` (identidad + tabs
  Resumen/Procesos + stats: procesos, kg neto, kg procesados,
  % exportación); diálogos compartidos `recepcion-form`/`proceso-form`
  con labels + `.input` + balance kg en vivo; gates de permisos;
  ojo en filas; buscador en procesos; recepción enlaza a ficha.
- **Smoke API local**: 400 suma kg, 409 con procesos, recepción
  recibida tras borrar proceso, lote campo→recibido→procesado,
  eslabón proceso en cadena, filtro `?recepcionId=` — todo verde.
- **Specs**: `back/packing.md` + `front/packing.md` en el vault.
- **Release 0.4.0** → producción (backend + frontend).
- Bonus en el mismo deploy: modal de usuarios renovada (puerto de
  SCK con roles dinámicos del backend, 0.3.1).
- Pendiente documentado: pesa integrada y etiquetado siguen fuera
  (fase B completa); `responsable` texto libre → fase D.

### 2026-12-28 — Frunexis: ciclo calidad → producción 0.5.0

- Ficha de lote /trazabilidad/lotes/:id con la cadena completa de 5
  eslabones (cosecha → recepción → proceso → inspección → embarque)
- Back: 409 lote con movimientos, retroceso honesto de etapa al borrar
  inspección, rangos físicos, ?loteId=
- Specs: back/calidad.md + front/calidad.md
- Deploy: merge efd0a16, login 200 en frunexis.namp.cl
