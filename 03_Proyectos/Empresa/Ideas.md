---
tipo: pipeline-ideas
estado: activo
actualizado: 2026-12-16
tags: [empresa, ideas, backlog-productos]
---
# Ideas — Pipeline de productos

Ideas de productos futuros. Regla: anotar y soltar — nada entra al kanban de [[Desarrollo]] hasta que tenga cliente potencial o fase propia en el roadmap de [[MOC - Empresa]].

## 💡 ISO Manager (idea, 2026-10-22 → ✅ proyecto, 2026-10-25)

**Estado: en desarrollo** — v0.1.0 con matriz de cumplimiento operativa, ver [[MOC - ISO Manager]] y `github.com/Nicolasmp92/isomanager` (privado).

Sistema de gestión de cumplimiento normativo para empresas certificadas o en proceso de certificación ISO (9001 calidad, 14001 medioambiente, 45001 SST, 27001 seguridad de la información).

**Problema:** las empresas grandes mantienen sus sistemas de gestión en Excel + carpetas: documentos controlados sin versionado real, auditorías que se olvidan, no conformidades sin seguimiento, obligaciones legales dispersas. Cada re-certificación es un parto.

**Qué llevaría (PMV tentativo):**

- Matriz de cumplimientos: requisitos de la norma → estado, responsable, fecha límite, evidencia.
- Documentos controlados: versionado, aprobación, distribución, obsoletos.
- Auditorías internas: plan anual, hallazgos, no conformidades con acciones correctivas y fecha de cierre.
- Indicadores del sistema de gestión + alertas por vencimiento.
- Registro de capacitaciones y obligaciones legales aplicables.

**Fit con el stack:** altísimo — es literalmente el dominio de [[MOC - StarterCustomeKit|SCK]] (roles, auditoría/logs, documentos, notificaciones por vencimiento). Reusa la misma infra del VPS como SaaS multi-tenant (~1 GB/instancia).

**Mercado:** empresas certificadas ISO en Chile/LatAm que hoy pagan consultores o usan IsoTools (caro). Venta por el mismo canal que KPP una vez que haya casos de éxito.

**Cuándo atacar:** después de F3 del roadmap — necesita que KPP ya esté facturando. Mientras tanto esta idea vive aquí.

## ❌ Radar de licitaciones — "Atalaya" (idea 2026-12-15 → DESCARTADA 2026-12-16)

**Estado: descartada tras validación competitiva. Código, repo y registros eliminados.** Duró 1 día y costó ~1 día de desarrollo — el pipeline funcionó como debía: fallar rápido y barato.

**El dolor era real** (empresa amiga que revende cotizando en Mercado Público, horas de scroll manual entre ~1.200 licitaciones/día) y el PMV llegó a funcionar end-to-end en una sola sesión: monitor contra la API real, matching por preferencias, bandeja de triaje y notificación por correo verificada.

**Por qué se descartó — el mercado ya está copado.** La investigación de incumbentes (que el pipeline manda hacer ANTES de construir y esta vez se hizo después) encontró **6 productos chilenos activos** que ya resuelven el dolor, varios muy por delante de lo que un solo desarrollador puede ofrecer:

| Competidor | Ventaja irreplicable rápida |
|---|---|
| LicitAlertas.cl | Matching semántico con IA (no keywords), inteligencia de precios con histórico de adjudicaciones, pipeline, inteligencia de organismos. Beta gratis |
| AdjudicaPro.cl | Setup en lenguaje natural, verificación de compliance, borradores de oferta. Plan gratuito |
| LicitaAlerta.cl | Alertas <5 min por email/Telegram/WhatsApp, IA sugiere keywords |
| SmartMP | Análisis de precios con histórico de órdenes de compra |
| LicitaLAB | Tracking de órdenes de compra de la competencia |
| Sentinel (Zoltraak) | Monitoreo + ciclo de vida completo |

Nuestro PMV (keywords + email + bandeja) era un **subconjunto estricto del tier gratuito de LicitAlertas**. El "diferenciador" imaginado (matching fino + bandeja) ya existía en al menos 3. Los incumbentes acumulan datos históricos de adjudicaciones — imposible de replicar rápido. Adicionalmente el nombre "Atalaya" colisiona con atalayatender.com (producto español del mismo rubro).

**Decisión:** transformar el hallazgo en asesoría — orientar a la empresa amiga hacia la herramienta existente que calce con su caso (probablemente LicitaAlertas o LicitaAlerta para perfil reventa), con configuración/capacitación como servicio si se quiere cobrar algo.

**Lecciones que sí quedan:**

1. **Investigar incumbentes ANTES de construir, no después** — la regla del pipeline estaba escrita y se saltó por tener "cliente real esperando". Un cliente con dolor no valida el mercado; valida solo el dolor.
2. La derivación desde SCK quedó medida: PMV funcional en ~1 día. Eso hace barato descartar — y esa es exactamente la gracia del starter kit.
3. La API de Mercado Público (chilecompra.gob.cl/api): el ticket de ejemplo de la documentación funciona pero está saturado por uso público compartido (429 constantes); el ticket propio se pide con ClaveÚnica. Rechaza peticiones simultáneas — cliente serializado con backoff exponencial.
4. La infra de notificaciones (mailer Gmail SMTP) quedó re-validada en un segundo producto.

**Reapertura:** solo si aparece evidencia de un dolor en este espacio que los incumbentes NO cubran (algo específico de un vertical, verificado con usuarios reales de ese vertical) — no por entusiasmo.

---

*La entrada original de la idea y el detalle técnico de la implementación quedaron en el historial git de este vault (commit anterior a 2026-12-16) y en el log maestro.*
