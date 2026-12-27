---
tipo: documentacion-tecnica
proyecto: frunexis
capa: front
modulo: rrhh-hoja-de-vida
estado: vigente
creado: 2026-12-27
tags: [spec, frontend, rrhh, hoja-de-vida]
---

# Spec front — RRHH · hoja de vida extendida

Los 4 tabs con persistencia dentro de `trabajador-detalle.page.ts`
(`/personal/trabajadores/:id`). Patrón = el tab `asistencia` ya
implementado: carga lazy al abrir el tab, lista con estado vacío,
diálogo CDK para crear/editar, toast de resultado.

## Componentes y reuso

- **No se crean páginas nuevas**: el contenido vive dentro del
  `@switch (tabActivo())` existente.
- Reuso obligatorio: `<app-dialogo>` + bloque `[acciones]`,
  `confirmar()` para eliminar, `input`/`chip`/`.tabs` existentes,
  `toast` del kit, `NgOptimizedImage` n/a aquí.
- Cada tab consume su `httpResource` lazy (igual que `asistencia`:
  solo se dispara cuando el tab está activo).
- Crear/editar: mismo diálogo con `form` + submit enlazado por
  `form="id"`. Eliminar: `confirmar()` destructivo.

## Estados por tab

- **Vacío**: mensaje honesto («Sin notas registradas», etc.) — mismo
  tono que «Sin marcas de asistencia registradas».
- **Cargando**: skeleton/spinner del patrón asistencia.
- **Error**: mensaje recuperable + retry implícito al reabrir tab.
- **Permiso**: si el usuario no tiene `records.view`, el tab no se
  muestra en `tabs` (filtro al construir la lista — igual que el
  menú filtra por permiso).

## Contenido de cada tab

| Tab | Lista muestra | Form |
|---|---|---|
| Notas | fecha · autor · texto (clamp) | `texto` (textarea), `autor` |
| Disciplina | fecha · badge tipo · badge gravedad · descripción | `tipo` (select), `gravedad` (select), `fecha`, `descripcion` |
| Evaluaciones | fecha · puntaje n/7 · aspecto · evaluador | `fecha`, `puntaje` (1–7), `aspecto`, `evaluador`, `comentario`, `temporada` (opcional) |
| Documentos | tipo · nombre · vencimiento (badge «vencido» si fechaVencimiento < hoy) · enlace `rutaArchivo` | `tipo` (select), `nombre`, `fechaEmision`, `fechaVencimiento`, `rutaArchivo`, `observaciones` |

## Modelos (`personal/models.ts`)

Interfaces `Nota`, `EventoDisciplina`, `Evaluacion`, `DocumentoTrabajador`
con `trabajadorId` + `trabajadorNombre` desnormalizados (patrón
`Asistencia`).

## Accesibilidad y mobile-first

- Tabs en fila scrollable (`overflow-x-auto`) — ya existe.
- Formularios: labels visibles, validación junto al campo, botones
  ≥44px, foco visible (heredado del kit).
- `tab.implementado` del array `TABS` pasa a `true` en los 4 nuevos;
  `remuneraciones` sigue `false` con el placeholder honesto («pendiente
  — fase de remuneraciones») + nota al pie del tab.
