---
tipo: alcance-roadmap
proyecto: frunexis
estado: encaje resuelto por marca (2026-12-27) — fases pendientes de priorización
creado: 2026-12-27
tags: [alcance, roadmap, frunexis, agricola, packing, trazabilidad]
---

# FRU — Alcance y fases

Volver a [[MOC - Frunexis]] · Tareas en [[Desarrollo]] (kanban maestro)

## Qué es Frunexis

Sistema de gestión para una operación frutícola: cubre el circuito
**campo → personal → packing → calidad → trazabilidad → embarque**, con la
temporada como eje global de contexto. Construido sobre
[[MOC - StarterCustomeKit|StarterCustomeKit v2]] (Angular 22 + Spring Boot
+ PostgreSQL, metodología `.devin`).

> **Encaje RESUELTO por la marca oficial (2026-12-27):** el logo declara
> «PLATAFORMA INTEGRAL DE GESTIÓN FRUTÍCOLA» con 6 horizontes —
> **RRHH · CAMPO · PACKING · CALIDAD · EXPORTACIÓN · TRAZABILIDAD** —
> que calzan 1:1 con los dominios implementados. Frunexis es la plataforma
> integral del productor-empacador (el continuo completo, patrón Agromanager),
> **no** un especialista en labor (PickApp) ni un ERP de packing de terceros
> (Daia). Assets de marca en `marca/` (PNGs oficiales + SVGs vectorizados en
> el repo). Ver decisión #1 abajo.

## Inventario real de dominios (verificado en código 2026-12-27)

El MOC del vault quedó atrás: la app ya implementa un pipeline exportador
completo. Estado por paquete de backend / feature de front:

| Dominio | Entidades | Estado | Brecha conocida |
|---|---|---|---|
| Catálogo | `familias`, `especies`, `temporadas`, `especie_temporada` | ✅ maduro: activación por temporada, clonación de sets, solo-lectura en temporadas cerradas | — |
| Campo | `cuarteles`, `labores` | ✅ maduro: ficha de cuartel con stats, formularios con skin, 409 en FK | responsable → trabajador es fase D |
| Personal | `trabajadores`, `contratos`, `asistencias` | ✅ asistencia persistida: credencial QR revocable + marcación por escáner, dotación por contrato+temporada | **5 tabs sin persistencia**: disciplina, documentos, evaluaciones, notas, remuneraciones |
| Packing | `recepciones`, `procesos` | ✅ implementado | **proceso no aparece como eslabón en `/lotes/{id}/cadena`**; sin pesa integrada; sin etiquetado |
| Trazabilidad | `lotes` | ✅ implementado | granularidad por auditar (¿lote? ¿bin? ¿pallet?) |
| Calidad | `inspecciones` | ✅ implementado | ¿muestreo paramétrico por especie? ¿% exportable? |
| Exportación | `embarques` | ✅ implementado | embarque simple; sin expediente documental |
| Acceso | `roles`, `permisos`, RBAC 38 permisos | ✅ completo | — |
| Plataforma | usuarios, JWT dual, preferencias, shell, toasts, diálogos CDK, sello NAMP | ✅ heredado SCK/KPP | `alert()` nativos restantes en deletes |

## Fases propuestas

Orden sugerido por valor/riesgo; cada fase se abre con su propia nota.

| Fase | Contenido | Por qué ahora | Estado |
|---|---|---|---|
| **A — Hoja de vida completa** | Persistir los 5 tabs: documentos, notas, disciplina, evaluaciones, remuneraciones | Cierra la promesa de la vista ya vendida en UI; 4 son CRUD simples, remuneraciones es la que pesa | ✅ 4/5 en producción (`7569469`, 2026-12-27): notas, disciplina, evaluaciones y documentos con CRUD + permisos `records.*` + seed demo. Remuneraciones queda en fase D |
| **B — Trazabilidad operativa** | Ticket/etiqueta QR en recepción (patrón bin-ticket), pesaje bruto/tara/neto, continuidad lote→proceso→inspección→embarque | Es el diferenciador central del dominio; hoy las piezas existen pero la cadena no está encadenada | Propuesta |
| **C — Calidad paramétrica** | Muestreo con parámetros por especie, defectos calidad/condición, % exportable calculado, fotos, reporte PDF | Convierte inspecciones en el instrumento que paga el productor | Propuesta |
| **D — Remuneraciones/trato** | Rendimiento por trabajador/labor/cuartel; base para pago por pieza | El QR de asistencia ya existe — la mitad de PickApp está construida | Propuesta |
| **E — Envases e inventario** | Bins en patio, envases del productor atados a recepción | Dominio contable real en packings; barato si trazabilidad ya registra bins | Propuesta |
| **F — Operación en vivo** | Tablero operativo (recepciones hoy, bins pendientes, cajas procesadas) | Patrón PackMetrics; posible solo si B está sólida | Propuesta |

## Referencias de mercado (qué enseñan → qué decidir)

Investigación 2026-12-27. El mercado chileno de packing tiene incumbentes
maduros — la oportunidad está en el encaje, no en competir de frente.

| Referencia | Qué es | Qué enseña | **Decisión pendiente** |
|---|---|---|---|
| **Agromanager** (agromanager.cl) | Campo+planta del mismo productor — el encaje más cercano | Bin entra con cuartel+variedad+cosechero; trazabilidad continua a despacho; pesaje bruto/tara/neto en balanza | ✅ Encaje confirmado por marca: plataforma integral = este patrón |
| **Daia ERP** (daia.cl) | ERP de packing chileno, +10 plantas, 150M kg/año | Flujo recepción→calidad→proceso→etiquetado→pallet→despacho; pesa conectada; orden a calibradora (Tomra/Aweta/Unitec); etiquetas GS1/QR/DataMatrix; QC paramétrico + PDF al productor | ¿Granularidad bin/caja/pallet? ¿Etiquetado propio? ¿Calibradora? (sugiere: no, fuera) |
| **SofLogics PackSoft** | 20+ años, +80 packings | **Balance de masa GlobalG.A.P.** auditable; captura IA de guías | ¿Balance de masa como invariante del modelo de datos? (sugiere: sí, es barato si trazabilidad encadena) |
| **SofLogics FrioGest** | Frigorífico | Existencias, ubicación en cámara, tratamientos SAG | ¿Frunexis cubre frío o se corta en despacho? (sugiere: fuera v1) |
| **SofLogics ShipSoft** | Expediente exportación | DUS, BL, documentación COMEX por nave | ¿Embarques crece a expediente? (sugiere: fuera hasta cliente real) |
| **PackMetrics** (packmetrics.cl) | SaaS packing chileno | Tablero único en vivo; envases del productor ingresan con la recepción | ¿Fase F (operación en vivo) y envases como dominio? |
| **Hectre** (hectre.com) | Harvest ops + QC internacional | Bin tickets escaneables; productividad picker en bins/hora; **offline + bilingüe** | ¿QR extendido a bins? ¿Offline para campo sin señal? |
| **PickApp** (pickapp.farm) | Especialista labor piece-rate | Scan-and-go por pieza, 15–20% ahorro laboral, defect-grading por picker | ¿Trato/pieza? En Chile es el corazón del pago de cosecha — fase D |
| **Croptracker** | ERP modular canadiense | Field packing, spray records, 80+ reportes, mock recall | ¿Spray/fitosanitario? (sugiere: fuera) ¿Reporte recall? |

**Lectura transversal:** todos separan el mismo circuito — origen
(cuartel/cosechero) → recepción → proceso → calidad → pallet → despacho —
y todos cobran por trazabilidad defendible en auditoría. Frunexis ya tiene
los vagones; la fase B es engancharlos.

## Decisiones abiertas (usuario)

1. ~~**Encaje**~~ ✅ **RESUELTO 2026-12-27 por la marca oficial**: plataforma
   integral de 6 horizontes para el productor-empacador — el continuo
   completo. Descarta especialista labor y ERP de terceros como encaje.
2. **Granularidad de trazabilidad**: lote actual vs bin vs pallet vs caja.
   El bin-ticket QR es el patrón dominante en el rubro.
3. **Remuneraciones**: ¿tab simple o pago por trato/pieza? Define la fase D.
4. **Frigorífico y expediente COMEX**: ¿dentro del producto o fuera?
5. **Envases**: ¿dominio contable propio o dato de la recepción?
6. **Offline móvil** para marcación en campo sin señal.
7. **Deploy**: migrar a Dokploy (auto-deploy) o seguir `deploy.sh frunexis`.
8. **Higiene**: `alert()` nativos restantes en deletes → toast.

## Fuera de alcance (propuesta)

- Multi-tenant / SaaS multi-empresa (regla heredada del kit: una instancia, una operación).
- Fitosanitario/spray records (territorio Croptracker; otro dominio regulatorio).
- Integración hardware de calibradoras (Tomra/Aweta/Unitec) — solo si hay cliente con planta.
- Liquidaciones comerciales y pagos a productores externos.
- Digital twin / mapeo árbol por árbol.

## Fuentes consultadas (2026-12-27)

- daia.cl/productos/daia-erp — flujo planta, calibradoras, etiquetado, QC+PDF
- soflogics.com — PackSoft/FrioGest/ShipSoft/CertSoft/QualitySoft, balance de masa
- packmetrics.cl — tablero único, envases en recepción
- agromanager.cl/packing-y-despacho.html — encaje campo+planta
- hectre.com — bin tickets, productividad, offline/bilingüe
- pickapp.farm — piece-rate QR, comparativa vs Croptracker
- croptracker.com — field packing, recall, spray
- canopytwin.com — taxonomía del sector (harvest ops / compliance / digital twin)
