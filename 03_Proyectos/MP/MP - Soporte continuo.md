---
tipo: linea-trabajo
proyecto: mp
estado: activo
actualizado: 2026-12-19
tags: [soporte, cliente, mp]
---
# MP — Soporte continuo

Línea de soporte permanente al cliente tras la entrega del sitio. Trabajo reactivo + mejoras menores solicitadas por WhatsApp/correo.

## Historial representativo (detalle en `log.md`)

- Fix anti-spam del formulario: reCAPTCHA v3 + honeypot + fail-open con etiqueta `[REVISAR]` (2026-12-12)
- Catálogo arriendo: 3 equipos nuevos al inicio, conversión de fotos WhatsApp a webp (2026-12-12)
- Renombre "Camión plataforma" + animación pulso de energía en separadores (2026-12-12)

## Reglas del cliente (no volver a proponer)

- **Sin WhatsApp como canal del sitio** — canales válidos: formulario/mailer, teléfonos, Instagram
- Las fotos nuevas llegan por WhatsApp; convertir a webp q82 en `public/equipos/` (el origen canónico es el webp, no `dist/`)
- Correos `[REVISAR]` = el anti-spam no pudo validar; pueden ser leads reales, hay que revisarlos
