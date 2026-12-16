---
tipo: pipeline-ideas
estado: activo
actualizado: 2026-12-15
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

## 💡 Radar de licitaciones — Mercado Público (idea, 2026-12-15)

**Estado: ✅ proyecto inicializado 2026-12-16 — nombre: Atalaya.** Ver [[../Atalaya/MOC - Atalaya]]. Tiene algo que ninguna idea anterior tuvo al nacer: **cliente potencial real con dolor declarado** (empresa amiga que revende cotizando en Mercado Público). Cumple de entrada la regla del pipeline.

**Dolor observado:** la empresa amiga cotiza en [Mercado Público](https://www.mercadopublico.cl) para revender según las compras públicas que encuentra. Hoy una persona pierde **horas de scroll manual** revisando licitaciones para filtrar las pocas que calzan con lo que la empresa puede ofrecer. Dolor recurrente, diario, medible en horas/hombre.

**Qué llevaría (PMV tentativo):**

- Perfil de intereses por empresa: palabras clave, rubros/categorías de producto, regiones, rangos de monto, tipos de compra (licitación, convenio marco, gran/minor compra).
- Monitor que consulta periódicamente las licitaciones publicadas y matchea contra el perfil — Mercado Público expone **API pública de licitaciones** (`api.mercadopublico.cl`, requiere ticket de acceso que se solicita gratis) → no hace falta scraping frágil; verificar cobertura y límites antes de diseñar.
- Notificaciones a usuarios cuando aparece una oferta que calza (correo — la infra ya existe: `namp-mailer` montado 2026-12-15; campana in-app de SCK) con link directo a la licitación.
- Bandeja de oportunidades con estados simples: nueva / en seguimiento / descartada / cotizada — la empresa deja de "buscar" y pasa a "decidir".
- Multi-empresa desde el diseño (cada tenant con sus intereses y usuarios) aunque el primer cliente sea uno solo.

**Fit con el stack:** altísimo — base [[MOC - StarterCustomeKit|SCK]] directa (auth, roles, multi-tenant, notificaciones, cron jobs). Es el mismo patrón de ISO Manager: SCK + dominio específico. Reusa infra del VPS (~1 GB/instancia) y el mailer recién probado.

**Diferenciador vs incumbentes:** existen servicios de alerta de licitaciones en Chile, pero el dolor persiste en la empresa amiga → o no los conocen, o son caros/genéricos. **Investigar antes de construir:** qué ofrecen (ej. alertas por email de mercadopublico.cl mismo, servicios tipo Licitaciones.cl), precios y por qué no resuelven el scroll. Si el diferenciador real es el matching fino por perfil de reventa + bandeja de gestión, ahí vive el producto.

**Modelo tentativo:** SaaS mensual por empresa. El primer cliente valida el dolor gratis/barato a cambio de feedback; precio de lista después.

**Cuándo atacar:** mañana 2026-12-16 según decisión del usuario — adelantado respecto de cualquier fase por tener cliente real esperando. Riesgo de descarrilar el foco KPP: acotar a PMV mínimo (perfil + monitor + notificación + bandeja) antes de cualquier feature extra.
