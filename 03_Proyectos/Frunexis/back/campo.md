---
tipo: documentacion-tecnica
proyecto: frunexis
capa: back
modulo: campo
estado: vigente
creado: 2026-12-28
tags: [spec, backend, campo, auditoria]
---

# Spec back — Campo · cuarteles y labores

Auditoría de madurez del módulo (pendiente en `FRU - Alcance y fases.md`:
"madurez por auditar") + las correcciones que la cerraron.

## Estado auditado (verificado en código 2026-12-28)

| Pieza | Estado |
|---|---|
| `Cuartel` (`fields`) | nombre, especie FK, variedad, hectáreas, año plantación, ubicación, activo |
| `Labor` (`field_tasks`) | cuartel FK obligatorio, fecha, tipo (7 claves), responsable, cuadrilla, N° trabajadores, kgCosechados, observaciones |
| Endpoints | `GET /api/campo/cuarteles` · `GET /api/campo/labores?cuartelId=` · CRUD admin `/api/admin/campo/*` |
| Permisos | `fields.view/create/edit/delete`, `field_tasks.view/create/edit/delete` — sembrados en `acceso.json` |

## Hallazgos y correcciones aplicadas

1. **Bug — eliminar cuartel con labores** (corregido): `deleteById` sin
   pre-check → violación FK `field_tasks.field_id` → 500 crudo. Ahora
   responde **409 Conflict** con mensaje honesto ("tiene N labores
   registradas — desactívalo o elimina sus labores primero").
2. **Sanitización kgCosechados** (corregido): el request aceptaba kg en
   cualquier tipo; ahora `aplicar()` lo persiste solo si `tipo='cosecha'`
   (el front ya lo ocultaba en los demás tipos — el back alinea la regla).
3. **`responsable`/`cuadrilla` texto libre** (declarado, no corregido):
   el vínculo real a `trabajadores` es la fase D (rendimiento por
   trabajador/labor/cuartel). Migrarlo ahora sería adelantar el modelo
   de pago sin el contrato definido.

## Decisiones de diseño (OODA condensado, rama A — Conservar)

- **Sin endpoint de detalle**: la ficha de cuartel se arma en el front con
  los dos recursos existentes (`cuarteles` + `labores?cuartelId=`) — mismo
  patrón que `trabajador-detalle` (carga la lista y filtra por id).
- **Aggregados client-side**: kg totales, kg/ha y conteos se computan en la
  página — a esta escala no justifican un endpoint de stats.
