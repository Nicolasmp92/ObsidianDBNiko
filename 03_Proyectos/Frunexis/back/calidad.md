---
tipo: documentacion-tecnica
proyecto: frunexis
capa: back
modulo: calidad
estado: vigente
creado: 2026-12-28
tags: [spec, backend, calidad, auditoria]
---

# Spec back — Calidad · inspecciones sobre lotes

Auditoría de madurez del módulo + correcciones. Mismo ciclo que
`back/campo.md` y `back/packing.md`.

## Estado auditado (verificado en código 2026-12-28)

| Pieza | Estado |
|---|---|
| `Inspeccion` (`inspections`) | fecha, lote FK, inspector (texto), resultado `aprobada/condicionada/rechazada`, pctDefectos, calibre, brix, firmeza, observaciones |
| Endpoints | `GET /api/calidad/inspecciones[?loteId=]` · CRUD admin `/api/admin/calidad/inspecciones/*` |
| Permisos | `inspections.view/create/edit/delete` |
| Efecto lateral | crear inspección → lote avanza `campo/recibido/procesado` → `inspeccionado` |

## Hallazgos y correcciones aplicadas

1. **Lote huérfano en `inspeccionado`** (corregido): al **eliminar** una
   inspección o al **editarla** cambiando el lote, el lote anterior
   quedaba inspeccionado para siempre aunque ya no tuviera ninguna.
   Ahora si el lote quedó sin inspecciones y su estado era
   `inspeccionado`, retrocede a su estado natural por cadena:
   `procesado` si tiene procesos, `recibido` si tiene recepciones,
   `campo` si no tiene ninguno. Estados elegidos manualmente o más
   avanzados (`embarcado`) nunca se tocan.
2. **Editar no marcaba el lote nuevo** (corregido): `aplicar()` solo
   avanzaba el lote en `crear`. Ahora `actualizar` también marca
   `inspeccionado` al lote recién vinculado.
3. **Sin rangos físicos** (corregido): `pctDefectos` aceptaba cualquier
   double — ahora `@DecimalMin("0") @DecimalMax("100")`; `brix` y
   `firmeza` mínimo 0. El front ya tenía `min/max` en los inputs; el
   back alinea la regla.
4. **`inspector` texto libre** (declarado, no corregido): el vínculo a
   usuarios/trabajadores espera la fase de calidad paramétrica (C),
   donde el inspector será el usuario autenticado con rol
   `inspector-calidad`.

## Decisiones de diseño (OODA condensado, rama A — Conservar)

- **`?loteId=` en el listado** (espejo de `labores?cuartelId=` y
  `procesos?recepcionId=`): la ficha del lote carga sus inspecciones
  sin traer toda la tabla. Sin endpoint de detalle — el front arma la
  ficha con `lotes` + `lotes/{id}/cadena` + `inspecciones?loteId=`.
- **El lote es el agregado**: la ficha vive en trazabilidad
  (`/trazabilidad/lotes/:id`), no en calidad — la inspección siempre
  es *sobre* un lote; la cadena es su narrativa.

## Contrato (post-corrección)

```
GET    /api/calidad/inspecciones[?loteId=]     → InspeccionResponse[]  (inspections.view)
POST   /api/admin/calidad/inspecciones         → 201 | 400 FK/rangos   (inspections.create)
                                                  + lote → inspeccionado
PUT    /api/admin/calidad/inspecciones/{id}    → 200 | 404 | 400       (inspections.edit)
                                                  + marca nuevo lote, recalcula el viejo
DELETE /api/admin/calidad/inspecciones/{id}    → 204 | 404             (inspections.delete)
                                                  + recalcula estado del lote
```
