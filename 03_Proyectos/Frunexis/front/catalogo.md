---
tipo: documentacion-tecnica
proyecto: frunexis
capa: front
modulo: catalogo
estado: vigente
creado: 2026-12-29
tags: [spec, frontend, catalogo, auditoria]
---

# Spec front — Catálogo · especies + temporadas

Maduración del módulo — el más maduro del sistema de entrada (acordeón
por familia, activación por temporada, clonación de selección), le
faltaba el paso al estándar actual: gates de permisos, diálogos con
`.input`+labels y cero `alert()`. **Sin ficha**: catálogo es dato de
referencia, no un agregado — el acordeón ya es su vista de lectura.

## Estructura

```
/catalogo/especies     → acordeón por familia, interruptor de
                          activación por temporada, facetas chips
/catalogo/temporadas   → lista CRUD con chip vigente/estado
```

## Gates (nuevo — antes solo se chequeaba temporada vigente)

`editable()` sigue siendo "temporada seleccionada vigente", pero cada
acción ahora compone además el permiso del rol:

```
puedeCrearEspecie     = editable() && species.create
puedeEditarEspecie    = editable() && species.edit      → toggles, "Activar todas", "Copiar selección", lápiz
puedeEliminarEspecie  = editable() && species.delete    → basurero fila
puedeCrearFamilia     = editable() && species_families.create  → botón "Familia"
puedeEditarFamilia    = editable() && species_families.edit    → lápiz cabecera acordeón
puedeEliminarFamilia  = editable() && species_families.delete  → basurero cabecera
temporadas            = seasons.create / .edit / .delete (sin gate de vigencia — las temporadas se administran siempre)
```

Un rol sin `species.edit` ve el catálogo completo en solo-lectura
(interruptores deshabilitados, sin acciones) — igual que el patrón
`puedeEditar`/`puedeEliminar` de RRHH, campo, packing y calidad.

## Migración visual aplicada

- **Los 4 diálogos** (familia, especie, clonar selección, temporada):
  inputs Tailwind ad-hoc + placeholders → **labels reales + piel
  `.input`**, acciones `.btn` con verbo real ("Crear especie"),
  error dentro del diálogo.
- **`vigente`**: checkbox → `.interruptor` con hint ("Solo una vigente
  a la vez — marca la temporada de trabajo").
- **`alert()` nativos** (3 sitios: eliminar especie, eliminar familia,
  error de clonación) → `ToastService` (`exito`/`error`), alineado con
  el resto del sistema.
- Acciones de familia/especie ahora usan `.btn-accion` /
  `.btn-accion-peligro` + tooltip + `aria-label`.

## Patrón conservado

El interruptor grande de activación por temporada (el que prende/apaga
la especie en la temporada seleccionada) se mantiene — es el control
característico del módulo y ya era `.interruptor`-compatible.
