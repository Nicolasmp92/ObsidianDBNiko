---
tipo: referencia
proyecto: repositorios-digitales-uoh / editora
estado: vigente — insumo para el diseño de estados+auditoría
creado: 2026-11-10
tags: [omp, flujo-editorial, referencia, estados, roles, decisiones]
---

# Flujo editorial de OMP — análisis para la plataforma

Extraído del código de **OMP 3.5.0-5** (instancia local `~/omp/app`).
OMP no se usará como sistema, pero su modelo de proceso editorial es el
benchmark: 20 años de editoriales reales lo depuraron. Este documento
mapea qué copiar y qué no.

## 1. Las 5 etapas del workflow

`WorkflowStageDAO` — cada submission vive en una etapa a la vez:

| Etapa | Path | Qué pasa ahí |
|---|---|---|
| **Submission** | `submission` | recepción del manuscrito, chequeo inicial, asignación de editor |
| **Internal review** | `internalReview` | revisión por pares *interna* (propio de OMP — las editoriales revisan también dentro de casa) |
| **External review** | `externalReview` | revisión por pares externa, en **rondas** |
| **Editorial** | `editorial` | corrección de estilo/copete (copyediting) |
| **Production** | `production` | maquetación, pruebas, formatos de publicación |

Lección: el proceso es una **cinta por etapas**, no un solo estado. Un
libro puede entrar y salir de etapas más de una vez (rondas, regresiones).

## 2. Estado de la obra ≠ etapa

`PKPSubmission` separa dos ejes:

```text
STATUS_QUEUED    = 1   ← en proceso (sin importar la etapa)
STATUS_PUBLISHED = 3
STATUS_DECLINED  = 4   ← rechazada (no "eliminada")
STATUS_SCHEDULED = 5   ← aprobada, con fecha de publicación futura
```

**Lección para nosotros:** hoy tenemos `borrador | publicado | retirado`
en un solo campo. El modelo OMP sugiere separar: `estadoPublicacion`
(queued/published/declined/scheduled) de `etapaProceso`
(ingreso→revisión→edición→producción→publicado). `SCHEDULED` es gratis
de copiar y responde a una necesidad real (publicar con fecha).

## 3. Decisiones tipificadas — el corazón

30 constantes en `lib/pkp/classes/decision/Decision.php`. Cada
transición es un **objeto decisión** (actor, etapa, fecha, nota, archivos
adjuntos), no un update de campo:

| Familia | Constantes |
|---|---|
| Entrada | `INITIAL_DECLINE` (rechazo sin revisión) |
| Enviar a revisión | `INTERNAL_REVIEW`, `EXTERNAL_REVIEW`, `SKIP_INTERNAL_REVIEW`, `SKIP_EXTERNAL_REVIEW` |
| Resultado revisión | `ACCEPT`/`ACCEPT_INTERNAL`, `PENDING_REVISIONS`/`_INTERNAL`, `RESUBMIT`/`_INTERNAL`, `DECLINE`/`_INTERNAL`, `NEW_INTERNAL_ROUND`, `NEW_EXTERNAL_ROUND` |
| Avanzar | `SEND_TO_PRODUCTION` |
| Retroceder | `BACK_FROM_COPYEDITING`, `BACK_FROM_PRODUCTION` |
| Revertir | `REVERT_DECLINE`, `REVERT_INITIAL_DECLINE`, `REVERT_INTERNAL_DECLINE` |
| Recomendar | `RECOMMEND_*` (9 tipos: accept, revisions, resubmit, decline, external review… en ambas revisiones) |

Tres patrones que conviene absorber:

1. **Recomendar ≠ decidir.** Un sub-editor *recomienda*, el editor
   decide. Modela orgánigramas reales sin dar poder de decisión a todos.
2. **Regresiones explícitas.** `BACK_FROM_*` y `REVERT_*` hacen que
   devolver una obra sea una decisión registrada, no un hack. Nuestra
   auditoría necesita esto: "PUBLICADO → EN_REVISION" debe ser un
   evento, no una edición silenciosa.
3. **Decline no es delete.** La obra rechazada queda en el sistema con
   su historia. Ídem retirada (`tombstone` en formatos, ver §6).

## 4. Roles

`Role.php`:

| Rol | Uso real |
|---|---|
| Manager | dueño de la editorial (config, usuarios, decisiones finales) |
| Sub-editor | editor de una **serie** concreta (colección) — no ve todo |
| Author | somete y responde; no decide |
| Reviewer | evalúa, no decide ni edita |
| Assistant | copete, diseño, corrección de pruebas, indexación |
| Reader | lee lo publicado |

**Lección:** nuestro `rol = admin | user` necesita crecer a roles por
función y por ámbito: editor-de-colección (solo su colección),
catalogador (solo Biblioteca), lector institucional. La propuesta §6 ya
los nombra; OMP confirma que el rol debe colgar también de la *serie*.

## 5. Archivos por etapa

`SubmissionFile` tiene 14 etapas de archivo: `SUBMISSION` (original),
`REVIEW_FILE`, `FINAL`, `COPYEDIT`, `PROOF`, `PRODUCTION_READY`,
`ATTACHMENT`, `REVIEW_REVISION`, `QUERY`, `JATS`…

**Lección:** un archivo no es "el PDF": es *un archivo en una etapa del
proceso*. Nuestro `libro_archivos` propuesto (tipo pdf|portada|epub)
debe llevar además `etapa`: el PDF digitalizado ≠ el PDF de prueba ≠ el
PDF final publicado. Y génesis: cada versión queda, no se pisa.

## 6. Objetos propios de OMP útiles

- **Series** = nuestras colecciones. Tienen editores asignados, orden,
  ISSN, y una obra pertenece a una serie. Refuerza: colección es
  entidad con gobernanza, no solo etiqueta.
- **PublicationFormat** = formato de publicación por obra (impreso,
  PDF, ePub, web) — cada uno con ISBN propio (`IdentificationCode`),
  fecha, derechos de venta (`SalesRights`), mercado. Una obra ⇒ N
  formatos. Es la respuesta madura a nuestro "multi-archivo".
- **PublicationFormatTombstoneManager**: al retirar, el formato queda
  como *tumba* — la URL de la ficha responde "ya no disponible" en vez
  de 404. Preserva citas y DOI. Aplicar a nuestro `retirado`.
- **ONIX 3.0** (`plugins/importexport/onix30`): estándar de metadatos
  del mundo editorial comercial — el OAI-PMH equivalente para venta.
  Fase de distribución, no PMV.
- **Rondas de revisión**: cada ronda tiene sus archivos, revisores y
  resultado; `NEW_*_ROUND` abre otra sin perder la anterior.

## 7. Métodos de revisión

`ReviewAssignment`: `ANONYMOUS` (el autor no ve al revisor),
`DOUBLEANONYMOUS` (ni se ven), `OPEN`. Decisión por asignación, no
global — se puede mezclar.

## 8. Qué absorber ahora (estados+auditoría)

| Práctica OMP | Aplicación concreta en la plataforma |
|---|---|
| Etapas + decisiones tipificadas | `EstadoProceso` por producto + tabla `eventos` con `accion` tipificada (no solo "cambió estado") |
| Recomendar vs decidir | dos niveles de staff: catalogador/editor proponen, editor-jefe/admin aprueban |
| Regresiones como eventos | transiciones inversas permitidas pero registradas con motivo |
| Decline/tombstone ≠ delete | `retirado` deja ficha espectral con cita válida |
| Archivos con etapa | `libro_archivos.etapa` (digitalizado|prueba|final) + génesis de versiones |
| Scheduled | `publicado_en` futuro → publicación programada |
| Series con editor | `colecciones.editor_id` cuando el equipo crezca |
| Separar estado/etapa | `estado` (publicable o no) × `etapa` (dónde va en el proceso) |

## 9. Qué NO copiar

- El stack (PHP/Smarty/jQuery) — solo se toma el modelo.
- La evaluación por pares completa (fase 2, concurso abr-2027).
- ONIX, mercados y derechos de venta — la UOH es acceso abierto.
- El modelo de queries/discusiones por etapa completo: PMV basta con
  nota obligatoria en decisiones de regresión/rechazo.

## Referencia

- Código: `~/omp/app` (OMP 3.5.0-5)
- Constantes: `lib/pkp/classes/submission/PKPSubmission.php`,
  `lib/pkp/classes/decision/Decision.php`,
  `lib/pkp/classes/security/Role.php`,
  `lib/pkp/classes/submissionFile/SubmissionFile.php`,
  `lib/pkp/classes/workflow/WorkflowStageDAO.php`
- Relacionado: [../propuestas/propuesta-plataforma-pmv.md](../propuestas/propuesta-plataforma-pmv.md)
  §7 (modelo de dominio), §8 (procesos del panel), §15 R4 (fase 2
  requiere este flujo completo)
