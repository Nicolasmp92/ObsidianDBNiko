---
tipo: roadmap
proyecto: frunexis
estado: borrador — pendiente revisión del usuario
creado: 2026-12-27
tags: [modelo-negocio, frunexis, monetizacion, pricing]
---

# FRU — Modelo de negocio

Volver a [[MOC - Frunexis]] · Alcance técnico en [[FRU - Alcance y fases]] · Marca en `marca/README.md`

## Propuesta de valor (lo que declara la marca)

«Plataforma integral de gestión frutícola»: **un solo sistema** que sigue la
fruta y la gente a través de los 6 horizontes — RRHH · CAMPO · PACKING ·
CALIDAD · EXPORTACIÓN · TRAZABILIDAD. El isomark lo resume: la fruta es una
red de datos conectados.

El diferencial contra el mercado no es tener cada módulo (Daia, SofLogics y
Agromanager los tienen) sino el **continuo sin fricción**: el mismo trabajador
que marcó asistencia con QR cosechó el bin que entró a recepción, pasó
proceso, fue inspeccionado y salió en un embarque — todo atado al mismo lote.
Nadie del segmento pequeño-mediano ofrece eso hoy sin comprar un ERP pesado.

## Cliente objetivo

**Productor-empacador chileno pequeño-mediano** (el patrón monfrut que originó
la app): tiene campo propio, empaca su fruta (propia o de pocos vecinos),
exporta vía exportadora o comercializa directo. Su alternativa real hoy es
Excel + papel + WhatsApp; los ERP del rubro (Daia, SofLogics) apuntan a
plantas más grandes.

- **Tamaño**: ~10–200 trabajadores de temporada, 1–5 especies, 1 packing.
- **Dolor**: trazabilidad exigida por exportadoras/GlobalG.A.P., dotación y
  pago de temporada, saber qué pasó con cada lote sin preguntarle a 3 personas.
- **Compra**: el dueño/gerente decide solo; ciclo de venta corto; valora verlo
  funcionando con sus datos (la demo con seed realista es la herramienta de venta).

## Evaluación funcional real (2026-12-27, verificado contra API)

Smoke test contra backend local: los 12 endpoints de dominio responden 200
con datos. La cadena de trazabilidad funciona end-to-end
(`GET /trazabilidad/lotes/{id}/cadena` → Cosecha → Recepción → Inspección →
Embarque).

| Horizonte | Cobertura hoy | Nivel | Brecha para vender |
|---|---|---|---|
| RRHH | Trabajadores, contratos, asistencia QR + escáner, dotación | Funcional real | 5 tabs de hoja de vida sin persistencia; pago por trato |
| Campo | Cuarteles, labores | CRUD operativo | Sin planificación fenológica ni rendimiento por cuartel |
| Packing | Recepciones (bins, kgNeto), procesos (kg entrada/exportación/2ª/desecho) | Funcional real | Proceso **no aparece en la cadena** de trazabilidad; sin pesaje/etiquetas |
| Calidad | Inspecciones (defectos %, calibre, brix, firmeza) | Funcional real | Sin muestreo paramétrico ni reporte PDF al productor |
| Exportación | Embarques (folio, cliente, país, contenedor, cajas) | Funcional real | Sin expediente documental (fuera de scope v1) |
| Trazabilidad | Lotes + endpoint de cadena | Funcional real | Falta eslabón Proceso; granularidad lote (no bin/pallet/caja) |

**Lectura**: los 6 horizontes ya operan — no es demo vacía. Lo que falta para
la promesa «integral» es cerrar la cadena (proceso en trazabilidad, rendimiento
por trabajador) y el panel operativo. Es el gap de fases A/B/F del roadmap.

## Modelo de ingresos — opciones

| Opción | Cómo cobra | Pros | Contras |
|---|---|---|---|
| **A. SaaS por temporada** | Suscripción anual por operación (el año frutícola = ciclo de venta natural) | Calza con la temporalidad del negocio; predecible; un solo precio simple | Ticket bajo si el cliente es chico |
| **B. Por horizonte (modular)** | Core: Campo+Packing+Trazabilidad; add-ons: RRHH, Calidad, Exportación | Entrada barata, upsell natural; los horizontes ya son módulos en el código (permisos por dominio) | Más complejo de vender y de comunicar |
| **C. Por trabajador/dotación** | Precio por trabajador de temporada activo (patrón PickApp) | Escala con el valor entregado en RRHH | Penaliza al cliente grande; ignora los otros 5 horizontes |
| **D. Licencia + setup** | Venta única + implementación + mantenimiento | Flujo de caja inmediato | Mata recurrencia; soporte eterno |

**Sugerencia**: **A con estructura de B** — suscripción por temporada con dos
escalones: *Operación* (los 6 horizontes, una operación) y *Operación+*
(+trato/pieza, panel en vivo, soporte). El RBAC por permisos ya permite
encender/apagar horizontes por instalación sin tocar código.

## Lo que dice el mercado (investigación 2026-12-27)

- **Daia / SofLogics / PackMetrics**: licenciamiento por planta, venta B2B con
  implementación — fuera del alcance del productor chico por precio y complejidad.
- **Agromanager**: suscripción orientada al productor — encaje más cercano;
  Frunexis compite con UX moderna + QR laboral + trazabilidad continua.
- **PickApp**: cobra por trabajador en cosecha — valida que el labor-QR es
  vendible como módulo.
- **Hectre**: bin tickets + QC — valida la dirección de la fase B.

**Ventana**: ninguno combina los 6 horizontes a precio de productor chico.
La barrera real no es técnica — es venta/confianza en un rubro conservador.

## Decisiones abiertas

1. **Precio ancla**: ¿cuánto paga un productor chico por temporada? Referencia
   necesaria: conversar con 2–3 productores conocidos (monfrut es canal).
2. **Primer cliente**: ¿la propia operación (monfrut) como cliente cero y
   caso de estudio? Es el camino más barato a credibilidad.
3. **Multi-tenancy**: hoy «una instancia = una operación» (regla del kit).
   ¿SaaS multi-tenant cuando haya 2+ clientes o instancia por cliente? Costo
   operativo vs ingreso por cliente.
4. **Nombre comercial del producto**: Frunexis ya es marca — ¿la instancia
   lleva el nombre del cliente (white-label parcial) o siempre Frunexis?
5. **Soporte/implementación**: ¿quién configura temporada/especies/permisos
   para el cliente? Define si es producto self-service o servicio productizado.

## Fuentes

- Investigación de mercado en [[FRU - Alcance y fases]] (Daia, SofLogics,
  PackMetrics, Agromanager, Hectre, PickApp, Croptracker)
- Evaluación funcional: smoke API 12/12 endpoints + cadena de trazabilidad,
  2026-12-27
