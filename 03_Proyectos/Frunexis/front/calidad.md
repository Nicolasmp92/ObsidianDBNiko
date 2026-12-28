---
tipo: documentacion-tecnica
proyecto: frunexis
capa: front
modulo: calidad
estado: vigente
creado: 2026-12-28
tags: [spec, frontend, calidad, trazabilidad, auditoria]
---

# Spec front — Calidad · ficha de lote + inspeccion-form

La maduración del módulo calidad trae consigo la **ficha del lote** —
el agregado natural de la cadena (una inspección siempre es *sobre* un
lote). Patrón idéntico a cuartel (campo) y recepción (packing).

## Estructura

```
/calidad/inspecciones        → lista (chips resultado + buscador + gates)
/trazabilidad/lotes          → lista (acordeón cadena rápido + ojo → ficha)
/trazabilidad/lotes/:id      → ficha: identidad + stats + tabs
                                Resumen / Cadena / Inspecciones
```

## Ficha de lote (`lote-detalle.page`)

- Cabecera: back-link a Lotes + identidad (código, especie/variedad,
  cuartel, temporada, chip de etapa)
- **Stats**: kg cosechados, etapa actual, inspecciones registradas,
  último dictamen (color por resultado)
- **Tabs `.tabs`**:
  - *Resumen*: `dl` de datos del lote
  - *Cadena*: línea de tiempo con los eslabones del endpoint
    `/lotes/{id}/cadena` (cosecha, recepciones, procesos, inspecciones,
    embarques) — la versión completa del acordeón de la lista
  - *Inspecciones*: `/api/calidad/inspecciones?loteId=` + "Registrar
    inspección" con el lote fijo (se muestra como dato, no select)

## `inspeccion-form` compartido

Lo usan `/calidad/inspecciones` y la ficha del lote
(`loteIdFijo` → lote como dato en subtítulo). Labels reales + `.input`,
resultado con sus 3 opciones, rangos min/max en los numéricos, error
dentro del diálogo, verbo real en submit.

## Calidad aplicada

- Inputs ad-hoc + placeholders → `.input` + etiquetas
- Gates: `inspections.*` en calidad; el botón "Registrar inspección" en
  la ficha usa `inspections.create`
- Ojo `lucideEye` en filas de lotes → ficha; `loteCodigo` en la lista de
  inspecciones enlaza a la ficha del lote
- Ruta `/trazabilidad/lotes/:id` con `permisoGuard('lots.view')`
