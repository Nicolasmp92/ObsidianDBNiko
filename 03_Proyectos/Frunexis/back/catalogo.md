---
tipo: documentacion-tecnica
proyecto: frunexis
capa: back
modulo: catalogo
estado: vigente
creado: 2026-12-29
tags: [spec, backend, catalogo, auditoria]
---

# Spec back — Catálogo · especies, familias, temporadas

Auditoría de madurez del módulo + correcciones. Mismo ciclo que
`back/campo.md`, `back/packing.md` y `back/calidad.md`.

## Estado auditado (verificado en código 2026-12-28)

| Pieza | Estado |
|---|---|
| `Especie` (`species`) | nombre, código, nombre científico, familia FK, activa |
| `FamiliaEspecie` (`species_families`) | nombre, código |
| `Temporada` (`seasons`) | nombre, código, fechaInicio/fin, vigente (una a la vez), estado |
| `EspecieTemporada` (pivot `species_seasons`) | especie activa en una temporada — es el "qué se trabaja esta temporada" |
| Endpoints | `GET /api/catalogo/especies|temporadas` · CRUD admin `/api/admin/catalogo/{especies,familias,temporadas}` |
| Permisos | `species.*`, `species_families.*`, `seasons.*` |

## Hallazgos y correcciones aplicadas

1. **Borrado parcial → 500 por FK** (corregido): `DELETE especie` y
   `DELETE temporada` solo desligaban contratos (semántica
   `nullOnDelete` de v1), pero también los referencian cuarteles,
   lotes, recepciones, procesos y el pivot `especie_temporada` →
   violación FK → 500 crudo. Ahora ambos deletes son `@Transactional`
   y: (a) anulan la referencia en **todas** las entidades que la usan
   (contratos, cuarteles, lotes, recepciones, procesos), (b) eliminan
   las activaciones `especie_temporada` correspondientes. Semántica
   conservadora: borrar del catálogo nunca borra movimientos — solo
   desliga.
2. **Familias** (verificado, sin cambio): su delete ya manejaba la FK —
   rechaza con mensaje si tiene especies.
3. **`especie_temporada` huérfano** (corregido): al borrar especie o
   temporada, sus activaciones se eliminan — antes quedaban filas
   apuntando a IDs muertos.

## Decisiones de diseño (OODA condensado, rama A — Conservar)

- **nullOnDelete, no 409**: a diferencia de cuartel/recepción/lote
  (agregados con movimientos), especie y temporada son datos de
  referencia — una temporada cerrada que se borra no debe obligar a
  tocar décadas de lotes. Los movimientos conservan su historia sin
  el dato maestro. La advertencia al usuario vive en el diálogo de
  confirmación del front.
- **Sin ficha en front**: catálogo es dato de referencia, no un
  agregado con narrativa — el acordeón por familia ya es su vista
  de lectura. No aplica el patrón ficha de los otros módulos.

## Contrato (post-corrección)

```
GET    /api/catalogo/especies|temporadas             → []           (view)
POST   /api/admin/catalogo/especies|familias|temporadas → 201 | 400 (create)
PUT    /api/admin/catalogo/.../{id}                  → 200 | 404    (edit)
DELETE /api/admin/catalogo/especies/{id}             → 204 — desliga
       cuarteles/lotes/recepciones/procesos/contratos + borra activaciones
DELETE /api/admin/catalogo/temporadas/{id}           → 204 — desliga
       lotes/contratos + borra activaciones
DELETE /api/admin/catalogo/familias/{id}             → 204 | 400 si tiene especies
```
