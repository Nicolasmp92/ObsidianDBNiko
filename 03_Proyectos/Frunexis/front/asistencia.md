# Front — Asistencia: Marcación (captura) + Asistencia (supervisión)

> Decisión 2026-12-27 con referentes PickApp (escáner = día) y Agromanager
> (cuadrilla/caporal, "Presentes 32 de 34").

## `personal/marcacion` — superficie de captura (permiso `attendance.create`)

Pantalla del caporal/encargado en terreno. Mobile-first, fecha = hoy,
conteo vivo **Presentes N de M** como idea organizadora.

Tres modos en un segmented control:

1. **Escanear** — `LectorCamaraComponent`; cada QR → `marcar-presente`,
   feed de últimas marcas (éxito/error) estilo terminal de captura.
2. **Cuadrilla** — dotación agrupada por labor/ubicación; acción
   "Todos presentes" por grupo (endpoint masivo) y excepciones por persona
   (ausente · licencia · permiso · ½ día) que ya se tocan una a una.
3. **Digitar** — código de credencial escrito a mano → `marcar-presente`.

Reemplaza a `personal/asistencia/escaner` (redirect).

## `personal/asistencia` — supervisión RRHH (`attendance.view`)

Deja de ser planilla de captura:

- Date picker (revisión de días pasados; fuera de temporada = solo lectura).
- Dotación del día **agrupada por labor/ubicación** con conteo por grupo.
- Por persona: chip de estado + badge de origen + fracción; fila abre
  diálogo de **corrección** (estado, fracción, observación) → POST upsert
  o PUT; sin marca existe → mismo diálogo "Registrar".
- Chips de conteo global + "sin marcar".

## Futuro documentado

- Canal `kiosco` (tablet en entrada) y `geo` (auto-marcado con geocerca +
  corroboración del supervisor) — ver `back/asistencia.md`.
- Offline para terreno — pendiente decisión de roadmap.
