---
tipo: documentacion-tecnica
proyecto: frunexis
capa: front
modulo: campo
estado: vigente
creado: 2026-12-28
tags: [spec, frontend, campo, auditoria]
---

# Spec front — Campo · ficha de cuartel + calidad de formularios

La maduración del módulo replica el patrón de RRHH: de lista CRUD a
**ficha con contexto**.

## Estructura

```
/campo/cuarteles          → lista (buscador + ojo "ver ficha" + acciones gated)
/campo/cuarteles/:id      → ficha: cabecera identidad + tabs Resumen / Labores
/campo/labores            → lista global (chips por tipo + filtro cuartel)
```

## Ficha de cuartel (`cuartel-detalle.page`)

- Cabecera `.cabecera-pagina`: back-link a Cuarteles + identidad
  (nombre, especie/variedad, hectáreas, ubicación, chip activo/inactivo)
- **Tabs `.tabs`** (mismo mecanismo que hoja de vida):
  - *Resumen*: `dl` de datos + stats (labores registradas, kg cosechados
    temporada, kg/ha, última labor)
  - *Labores*: lista del cuartel (`/api/campo/labores?cuartelId=`) +
    "Registrar labor" abre el formulario con el cuartel pre-seleccionado
- Labores cargan **lazy** (solo al abrir el tab, como marcas de asistencia)

## `labor-form` compartido

El formulario de labor se extrae a `labor-form-dialog` (componente dumb en
`features/campo/`): lo usan `labores.page` y `cuartel-detalle` — justifica
la extracción (2 consumidores reales, contrato único).

## Calidad de formularios (regla vigente)

- `.input` + **etiquetas visibles** (no placeholders como etiqueta)
- `activo` del cuartel → `.interruptor` (`role="switch"` + `aria-checked`)
- Verbo real en el submit ("Guardar cuartel" / "Registrar labor")

## Gates de permisos en UI

Como RRHH: botones de acción solo si `auth.tiene()`:

| Acción | Permiso |
|---|---|
| Nuevo cuartel / Registrar labor | `fields.create` / `field_tasks.create` |
| Editar | `fields.edit` / `field_tasks.edit` |
| Eliminar | `fields.delete` / `field_tasks.delete` |
