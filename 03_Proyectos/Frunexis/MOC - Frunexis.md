---
tipo: proyecto
proyecto: frunexis
estado: activo
actualizado: 2026-12-27
tags: [agricola, contratos, temporadas, packing, trazabilidad, angular, spring-boot]
---
# 🍒 MOC — Frunexis

Sistema de gestión agrícola: catálogo de especies/temporadas, trabajadores y contratos por temporada. Repo: `~/Escritorio/Desarrollo/Frunexis` (GitHub `Nicolasmp92/Frunexis`). Reconstruido sobre [[MOC - StarterCustomeKit|StarterCustomeKit v2]].

## Navegación por necesidad

- **Quiero ver qué se hizo y cuándo** → `log.md` de esta carpeta (resumen) + `log.md` del repo (detalle)
- **Quiero la tabla de sesiones** → `registro_actividades.md`
- **Quiero ver el modelo RBAC** → sección "Acceso" del `README.md` del repo
- **Quiero levantar el stack** → `backend: mvn spring-boot:run` (:8082) + `npm start` (:4202); login `nikolasmp92@gmail.com` / `niko9214` (convención unificada)
- **Quiero el alcance y qué sigue** → [[FRU - Alcance y fases]] (roadmap + referencias de mercado; encaje resuelto por marca 2026-12-27)
- **Quiero el modelo de negocio y a quién se vende** → [[FRU - Modelo de negocio]] (propuesta de valor, pricing, evaluación funcional)
- **Quiero la marca oficial** → `marca/` (PNGs del logo + README de identidad; SVGs canónicos en el repo `public/icons/`)
- **Quiero ver las tareas** → [[Desarrollo]] (kanban maestro)

## Dominios (v2, en `main` — verificado en código 2026-12-27)

| Dominio | Entidades | Estado |
|---|---|---|
| Catálogo | `familias`, `especies`, `temporadas`, `especie_temporada` | Completo; temporada vigente exclusiva, activación por temporada + clonación de sets |
| Campo | `cuarteles`, `labores` | Implementado |
| Personal | `trabajadores`, `contratos`, `asistencias` | Hoja de vida 8 tabs; **asistencia con QR revocable + escáner**; pendientes disciplina/documentos/evaluaciones/notas/remuneraciones |
| Packing | `recepciones`, `procesos` | Implementado |
| Trazabilidad | `lotes` | Implementado |
| Calidad | `inspecciones` | Implementado |
| Exportación | `embarques` | Implementado (embarque simple) |
| Acceso | `roles`, `permisos`, `rol_permisos`, `usuario_permisos` | RBAC granular, 38 permisos, 3 presets |
| Plataforma | `usuarios`, JWT dual, preferencias (tema+paletas+accesibilidad) | Heredado del kit |

## Decisiones estructurales vigentes

- **Agenda NO es de Frunexis**: era arrastre de la transición; ese concepto vive en `sconect` (proyecto futuro, Flutter).
- Placeholders honestos: los tabs de disciplina/documentos/evaluaciones/notas/remuneraciones existen en la hoja de vida pero **sin persistencia** — son intención, no feature (asistencia ya se persistió con QR).
- Puertos: API `8082`, dev `4202`, SSR `4002` (DSpace-CRIS tiene reservado 8080/4200/4000).
- BD `frunexis`/`frunexis_user` en PostgreSQL; Hibernate `ddl-auto: update` en dev.
- Versión Laravel original preservada en tag `v1-laravel`.
