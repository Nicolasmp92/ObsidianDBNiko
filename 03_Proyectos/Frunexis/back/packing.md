---
tipo: documentacion-tecnica
proyecto: frunexis
capa: back
modulo: packing
estado: vigente
creado: 2026-12-28
tags: [spec, backend, packing, auditoria]
---

# Spec back — Packing · recepciones y procesos

Auditoría de madurez del módulo (pendiente en `FRU - Alcance y fases.md`)
+ las correcciones que la cerraron. Mismo ciclo que `back/campo.md`.

## Estado auditado (verificado en código 2026-12-28)

| Pieza | Estado |
|---|---|
| `Recepcion` (`receptions`) | fecha, cuartel FK opcional u origen libre, especie FK, variedad, bins, kgNeto, lote FK, estado `recibida/procesada/rechazada`, observaciones |
| `Proceso` (`processes`) | fecha, recepción FK, especie FK, línea, turno `dia/noche`, kg entrada/exportación/segunda/desecho, estado `en_curso/terminado`, responsable libre |
| Endpoints | `GET /api/packing/recepciones` · `GET /api/packing/procesos[?recepcionId=]` · CRUD admin `/api/admin/packing/*` |
| Permisos | `receptions.view/create/edit/delete`, `processes.view/create/edit/delete` — sembrados en `acceso.json` |
| Efectos laterales | recepción con lote `campo` → lote pasa a `recibido`; crear proceso → recepción pasa a `procesada` |

## Hallazgos y correcciones aplicadas

1. **Bug — eliminar recepción con procesos** (corregido): `deleteById` sin
   pre-check → violación FK `processes.reception_id` → 500 crudo. Ahora
   **409 Conflict** ("tiene N procesos asociados: elimina los procesos o
   deja la recepción como rechazada"). Mismo patrón que cuarteles.
2. **Estado huérfano de recepción** (corregido): `crear` marcaba la
   recepción `procesada`, pero al **eliminar** el proceso o al **editarlo**
   cambiando de recepción, la anterior quedaba procesada para siempre.
   Ahora al eliminar/recambiar, si la recepción quedó sin procesos y su
   estado era `procesada`, vuelve a `recibida`.
3. **Proceso ausente de la cadena del lote** (corregido): `/lotes/{id}/cadena`
   mostraba Cosecha → Recepción → Inspección → Embarque y se saltaba el
   proceso. Como `Proceso` enlaza vía recepción (no FK directa al lote),
   la cadena ahora agrega eslabones "Proceso packing" de las recepciones
   del lote (línea/turno, kg entrada → % exportación).
4. **Lote nunca llegaba a `procesado`** (corregido): el lote avanzaba
   `campo` → `recibido` pero ningún paso lo movía a `procesado`. Al crear
   un proceso sobre una recepción con lote `recibido`, el lote pasa a
   `procesado`.
5. **Sin invariante de kg** (corregido): exportación + segunda + desecho
   podían sumar más que la entrada sin reclamo. `aplicar()` rechaza con
   **400** si la suma supera la entrada ("Los kg clasificados (X) superan
   los kg de entrada (Y)").
6. **`responsable` texto libre** (declarado, no corregido): el vínculo a
   `trabajadores` espera la fase D, igual que en labores de campo.

## Decisiones de diseño (OODA condensado, rama A — Conservar)

- **Sin endpoint de detalle**: la ficha de recepción se arma en front con
  `recepciones` + `procesos?recepcionId=` — mismo patrón que cuartel y
  trabajador. Se agregó el query param `recepcionId` al listado de
  procesos (espejo de `labores?cuartelId=`).
- **Sin entidad Línea/Turno**: línea es texto corto (L1, L2) y turno es
  un enum de 2 valores — tablas paramétricas serían sobre-ingeniería a
  esta escala; si crece, migran junto al calendario de turnos (fase B).
- **Estado como máquina honesta**: los cambios automáticos de estado
  (recepción↔proceso, lote) solo avanzan (`recibida→procesada`,
  `recibido→procesado`) o revierten el efecto propio; nunca sobrescriben
  un estado elegido manualmente (`rechazada` se respeta).

## Contrato (post-corrección)

```
GET    /api/packing/recepciones                → RecepcionResponse[]   (receptions.view)
POST   /api/admin/packing/recepciones          → 201 | 400 FK inválida (receptions.create)
PUT    /api/admin/packing/recepciones/{id}     → 200 | 404 | 400       (receptions.edit)
DELETE /api/admin/packing/recepciones/{id}     → 204 | 404 | 409 con procesos (receptions.delete)

GET    /api/packing/procesos[?recepcionId=]    → ProcesoResponse[]     (processes.view)
POST   /api/admin/packing/procesos             → 201 | 400 FK/suma kg  (processes.create)
PUT    /api/admin/packing/procesos/{id}        → 200 | 404 | 400       (processes.edit)
DELETE /api/admin/packing/procesos/{id}        → 204 | 404             (processes.delete)
                                                + recalcula estado recepción
```
