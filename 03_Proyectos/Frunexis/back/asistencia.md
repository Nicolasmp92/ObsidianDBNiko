# Back — Asistencia: captura vs supervisión

> Decisión 2026-12-27: la asistencia se **captura fuera de RRHH** y RRHH
> **supervisa/corrige**. Dato único, dos superficies.

## Modelo

`Asistencia` — una marca por contrato+fecha (upsert), hereda trabajador /
faena / temporada del contrato.

| Campo | Nota |
|---|---|
| estado | `presente` · `ausente` · `licencia` · `permiso` |
| fraccion | 1.0 / 0.5 (base de pago por trato, fase D) |
| observacion | correcciones y justificaciones |
| origen | canal que produjo la marca: `manual` · `escaner` · `masiva` · `kiosco` · `geo` — **inmutable** tras crear |
| registradoPor | correo del último usuario que escribió la marca |

## Canales de captura (origen)

1. `escaner` — QR/código de credencial (`POST .../marcar-presente`).
2. `masiva` — "todos presentes" por labor del día (`POST .../marcar-presentes`).
3. `manual` — registro individual o corrección desde supervisión.
4. `kiosco` — **futuro**: tablet en entrada de planta/oficina.
5. `geo` — **futuro**: auto-marcado del trabajador (app Flutter o web con
   `geolocation`) validado por geocerca del cuartel + corroboración opcional
   del supervisor según configuración.

## Endpoints

| Endpoint | Permiso | Origen |
|---|---|---|
| `GET /api/personal/asistencia?fecha=\|trabajadorId=` | `attendance.view` | — |
| `GET /api/personal/asistencia/dotacion?fecha=` | `attendance.view` | — |
| `POST /api/admin/personal/asistencia` | `attendance.create` | `manual` (o la declarada) |
| `POST /api/admin/personal/asistencia/marcar-presente` `{credencial}` | `attendance.create` | `escaner` |
| `POST /api/admin/personal/asistencia/marcar-presentes` `{fecha, contratoIds?}` | `attendance.create` | `masiva` |
| `PUT /api/admin/personal/asistencia/{id}` | `attendance.edit` | conserva origen, actualiza registradoPor |
| `DELETE /api/admin/personal/asistencia/{id}` | `attendance.delete` | — |

`registradoPor` = `@AuthenticationPrincipal` correo. Solo la temporada
vigente es editable (guard 409 existente).

## Asignación por perfil (seed `acceso.json`)

- `supervisor` (caporal): `attendance.view/create/edit` → ve **Marcación**.
- `encargado-personal` / `administrador`: CRUD completo → supervisión.
