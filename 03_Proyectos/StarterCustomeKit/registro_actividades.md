---
tipo: registro
proyecto: startercustomekit
---
# Registro de actividades — StarterCustomeKit

Tabla estructurada **append-only**. Una fila por actividad verificable; las filas nuevas van al final. El registro completo por-commit vive en `StarterCustomeKit/registro_actividades.md` (repo).

| Fecha | Actividad | Evidencia |
|---|---|---|
| 2026-10-02 | Inventario v1 (Laravel) + Frunexis; alcance v2 documentado | nota `SCK - Alcance v2` |
| 2026-10-02 | Reemplazo del contenido por stack Angular+Spring (rama `feat/stack-v2-angular-spring`) | ~300 archivos D/M/??; v1 en git |
| 2026-10-02 | Backend Spring Boot: JWT dual, usuarios, items, health, seed | `mvn test`+`package` OK; smoke curls OK |
| 2026-10-02 | Frontend Angular 22 SSR + Tailwind + proxy `/api` | build/test/lint OK; login→me→logout E2E |
| 2026-10-02 | Fix proxy Express `/api` + `allowedHosts` localhost | curl /api/health → 200 vía proxy |
| 2026-10-02 | Paquete `.devin` copiado + inyector + bitácoras + README | repo |
| 2026-10-02 | Sidebar v1 recreada: 3 estados, overlay móvil <1024px, tooltips CDK, antiflash, sticky | commits `30f6964`/`9c76988`/`5dc5209` |
| 2026-10-02 | Puertos propios 8081/4201/4001 commiteados como defaults | PR #23 mergeado |
| 2026-10-02 | BD PostgreSQL `sck`/`sck_user`; backend migrado de H2 a PG | `psql` conecta, seed persistido |
| 2026-10-02 | Stack v2 promovido a `main` | PR #22 mergeado; tag `v1-laravel` creado |
| 2026-10-03 | Paletas de acento + tokens de estado + selector en perfil | `1754a65` 22/22 tests |
| 2026-10-04 | Login estándar + credenciales unificadas | `cf364da` + rama chore |
| 2026-10-04 | Fix sesión SSR portado de KaiPetPoint (cookie SSR + auth + error int.) | `3abf342` 24/24 tests |
| 2026-10-04 | Fix tooltip DomPortal (parentNode) portado de KaiPetPoint | `e949d54` + spec |
| 2026-10-04 | Sistema de dialogos modales portado de KaiPetPoint (usuarios + items-admin a modal, confirms reemplazados) | `50891f6` en `feat/login-recordar` 25/25 |

### 2026-02-25 — Catálogo vivo del kit (`/kit`)

- Nueva ruta `/kit` con item "Kit UI" en el sidebar: referencia viva de todos los
  componentes y pieles del kit (botones, chips, tabs, acordeón `.btn-colapso`,
  formulario, `<app-dialogo>` + `confirmar()`, toasts, tarjetas, tooltip,
  animaciones) — mapeados desde Frunexis/KPP/cabid.
- Verificado lint + 32/32 tests + captura. Commit `6ad142a` (main).
- Pendiente de sesión previa: 2 cards en Datos personales (Frunexis), remuneraciones
  fase D, eslabón Proceso, canales kiosco/geo.

### 2026-02-25 (2) — Kit UI como sección del sidebar + nuevas pieles

- Catálogo dividido en 5 páginas por categoría bajo la sección Kit UI del sidebar
  (Controles, Navegación, Formularios, Feedback, Superficies); Items públicos y
  admin absorbidos; Usuarios quedó a nivel principal.
- Pieles nuevas: `.btn-accion` (acciones de fila por intención), `.tabs-carpeta`
  (activa envuelve al panel), `.interruptor` (switch de estado), `lucideEye` para
  acciones "ver". Todo portado a Frunexis (deployado) y KaiPetPoint.
