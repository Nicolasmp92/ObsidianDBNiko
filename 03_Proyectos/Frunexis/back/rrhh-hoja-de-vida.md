---
tipo: documentacion-tecnica
proyecto: frunexis
capa: back
modulo: rrhh-hoja-de-vida
estado: vigente
creado: 2026-12-27
tags: [spec, backend, rrhh, hoja-de-vida]
---

# Spec back — RRHH · hoja de vida extendida

Cierra los tabs sin persistencia de la ficha del trabajador: **notas,
disciplina, evaluaciones y documentos**. `remuneraciones` queda fuera —
es la fase D del roadmap (motor de pago, no un tab más).

## Decisión de arquitectura (OODA condensado)

- **Rama elegida: A — Conservar.** Mismo patrón uniforme del codebase:
  una entidad `EntidadBase` + repository + controller por registro, con
  `trabajadorId`/`trabajadorNombre` desnormalizados como `Asistencia`.
- Descartada B (entidad genérica tipo+JSON): pierde tipado y validación
  por tipo; rompe el patrón de entidades honestas.
- Descartada C (upload real + payroll): decisiones de storage y motor de
  pago que el roadmap dejó para fases B/D. Documentos viaja como
  metadatos + `rutaArchivo` texto (mismo patrón que `Contrato.rutaPdf`).

## Entidades nuevas (paquete `personal`)

| Entidad | Campos propios | Notas |
|---|---|---|
| `NotaTrabajador` | `texto` (oblig.), `autor` | Bitácora libre; fecha = `creadoEn` |
| `EventoDisciplina` | `tipo` (enum texto), `fecha`, `descripcion`, `gravedad` | tipos: `amonestacion_verbal`, `amonestacion_escrita`, `suspension`, `otro`; gravedad: `leve`, `moderada`, `grave` |
| `Evaluacion` | `fecha`, `puntaje` (1–7), `aspecto`, `comentario`, `evaluador`, `temporadaId` nullable | Escala laboral chilena 1–7 |
| `DocumentoTrabajador` | `tipo` (enum texto), `nombre`, `fechaEmision`, `fechaVencimiento` nullable, `rutaArchivo`, `observaciones` | tipos: `contrato`, `anexo`, `finiquito`, `cedula`, `licencia_medica`, `otro` |

Todas: `trabajador` `@ManyToOne` obligatorio + `trabajadorNombre`
desnormalizado en la respuesta (proyección DTO como el resto).

## Contrato API (patrón del codebase)

```
GET    /api/personal/trabajadores/{id}/registros?tipo=nota|disciplina|evaluacion|documento
GET    /api/personal/registros                     (opcional, vista global por tipo)
POST   /api/admin/personal/registros/notas
POST   /api/admin/personal/registros/disciplina
POST   /api/admin/personal/registros/evaluaciones
POST   /api/admin/personal/registros/documentos
PUT    /api/admin/personal/registros/{tipo}/{id}
DELETE /api/admin/personal/registros/{tipo}/{id}
```

**Alternativa más simple y consistente** (la elegida): cada registro con su
propio recurso plano, idéntico a `Asistencia`:

```
GET    /api/personal/notas?trabajadorId=
POST   /api/admin/personal/notas
PUT    /api/admin/personal/notas/{id}
DELETE /api/admin/personal/notas/{id}
```
…y análogo para `disciplina`, `evaluaciones`, `documentos`. Replica 1:1 el
contrato ya conocido; cero sorpresas en el front.

## Permisos (seed `acceso.json`, upsert idempotente)

Recurso nuevo `records` en categoría `personal`:

- `records.view`, `records.create`, `records.edit`, `records.delete`
- `administrador`: las 4 · `encargado-personal`: las 4 · `consulta`: `records.view`
- `supervisor`: **sin records** — disciplina/evaluaciones son datos
  sensibles de la ficha, no de la operación diaria.
- `remuneraciones` recibirá recurso propio (`payroll.*` o similar) en fase D.

## Invariantes

- `trabajadorId` debe existir (FK; 404 si no).
- Validación bean: `texto`/`descripcion`/`nombre` `@NotBlank @Size`,
  `puntaje` `@Min(1) @Max(7)`, `fecha` `@NotNull` donde aplique.
- Enums como `String` con set cerrado validado en controller (patrón
  `estado` existente: strings libres con valores sugeridos).
- Borrado físico (`DELETE` hard) como el resto de recursos admin.
- Timestamps de `EntidadBase` = auditoría mínima (sin `creadoPor` por ahora;
  `autor`/`evaluador` viajan como texto libre declarado).

## Seguridad

- `@PreAuthorize("hasAuthority('records.<op>')")` por operación.
- Sin exposición de rutas de archivo absolutas: `rutaArchivo` es texto
  referencial (decisión upload real pendiente → fase posterior).
