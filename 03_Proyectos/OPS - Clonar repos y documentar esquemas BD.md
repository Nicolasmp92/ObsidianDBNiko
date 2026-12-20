# OPS — Clonar repos restantes y documentar esquemas BD de las apps

**Tipo:** infraestructura/documentación · **Origen:** sesión KPP 2026-10-09

## Alcance

Todos los repos están clonados en `~/Escritorio/Desarrollo` (2026-10-13)
y cada uno tiene su regla de esquema siguiendo el modelo de
`.devin/rules/backend-bd-esquema.md` (KPP):

- [x] **BeanFlow** — clonado; `main` ahora es Angular+Spring (merge
      `ea07d99`, 2026-10-13 — Laravel eliminado). Regla de esquema creada
      (Flyway V1). Foto histórica del esquema Laravel en
      [[Proyectos/BeanFlow/esquema-laravel-historico]].
      PostgreSQL `beanflow`/`beanflow_user` aprovisionado el 2026-10-13
      (`:8085`/`:4205`).
- [x] **Frunexis** — clonado y regla creada (usa `ddl-auto: update`,
      sin Flyway — la regla lo registra).
- [x] **Sconect** — clonado monorepo (`backend/` + `app/` Flutter) y
      regla creada.
- [x] **StarterCustomeKit** — clonado y regla creada.

## Criterio de cierre

Cada repo con regla `.devin/rules/backend-bd-esquema.md` propia que
incluya: tablas/columnas/constraints, invariantes de dominio, historial
de migraciones y el mandato de actualizarla en el mismo commit que toque
el modelo. **Cumplido** salvo el pendiente de PostgreSQL de BeanFlow.
Ver guía de arranque: [[Proyectos - Setup y arranque]].

## Cierre 2026-12-19

Verificación final: **BeanFlow no está clonado localmente** (solo existe en GitHub, `main` + `fix/ssr-render-por-peticion`), contradiciendo el checklist de arriba — probablemente se borró la copia local en alguna limpieza anterior. Decisión del usuario: **no re-clonar ni documentar más**; BeanFlow es una idea inmadura que se reconstruirá desde cero con el modelo de negocio cuando madure. Los otros 3 repos (Frunexis, Sconect, StarterCustomeKit) sí quedaron clonados con regla de esquema. Tarjeta cerrada en el tablero con esta salvedad.
