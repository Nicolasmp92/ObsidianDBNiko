---
tipo: documentacion-tecnica
proyecto: frunexis
capa: front
modulo: packing
estado: vigente
creado: 2026-12-28
tags: [spec, frontend, packing, auditoria]
---

# Spec front — Packing · ficha de recepción + calidad de formularios

Maduración del módulo replicando el patrón de campo/RRHH: de lista CRUD a
**ficha con contexto**. El eje de negocio: recepción = "qué entró",
proceso = "en qué salió" (exportación/segunda/desecho).

## Estructura

```
/packing/recepciones        → lista (chips estado + buscador + ojo "ver ficha")
/packing/recepciones/:id    → ficha: identidad + tabs Resumen / Procesos
/packing/procesos           → lista global (chips en_curso/terminado + buscador)
```

## Ficha de recepción (`recepcion-detalle.page`)

- Cabecera: back-link a Recepciones + identidad (origen — cuartel o
  externo, especie/variedad, fecha, chip de estado, lote enlazado)
- **Tabs `.tabs`** (mismo mecanismo que cuartel):
  - *Resumen*: `dl` de datos + stats (procesos registrados, kg neto
    recibido, kg clasificados, % exportación del total procesado)
  - *Procesos*: lista de `/api/packing/procesos?recepcionId=` +
    "Registrar proceso" con la recepción fija (se muestra como dato,
    no select — patrón `labor-form` con `cuartelIdFijo`)
- Procesos cargan **lazy** al abrir el tab

## Diálogos compartidos

- `recepcion-form.dialog` — lo usan la lista y futuras vistas; labels
  reales + `.input`; origen: select de cuartel **o** texto libre si es
  tercero (el campo libre solo aparece sin cuartel); estado con sus 3
  opciones; el error del servidor queda dentro del diálogo
- `proceso-form.dialog` — recepción fija como dato cuando viene de la
  ficha, select con `recepciones recibida|procesada` cuando es global
  (las rechazadas no son procesables); hint de balance kg vivo:
  `exportación + segunda + desecho` vs entrada (se pone en rojo si
  supera — previene antes que advertir, aunque el back también valida)

## Calidad aplicada (mismo estándar que campo)

- Inputs Tailwind ad-hoc + placeholders → `.input` + etiquetas reales
- Acciones gated por permiso: `receptions.*` / `processes.*` vía
  `auth.tiene` — un rol sin `create` no ve "Nueva recepción", sin `edit`
  no ve el lápiz
- Ojo `lucideEye` en filas de recepciones → ficha; el origen en procesos
  enlaza a la ficha de su recepción
- Buscador en procesos (línea, especie, responsable) — paridad con
  recepciones
- Fila de recepción: el chip de lote enlaza a `/trazabilidad/lotes`
- Verbo real en submit: "Registrar recepción" / "Actualizar",
  "Registrar proceso" / "Actualizar"

## Rutas y guards

`/packing/recepciones/:id` → `permisoGuard('receptions.view')`, lazy
`loadComponent`. Item de nav existente (sección PACKING) sin cambios.
