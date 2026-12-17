---
tipo: investigacion
estado: vigente
creado: 2026-12-17
---

# 🔬 Brechas y oportunidades IA — investigación 2026-12

Encargo: "buscar qué más falta para potenciar los productos IA y el trabajo en general".
Método: investigación web con fuentes medibles, contrastada contra lo que ya existe
en el ecosistema (skills + inyector, bitácoras tipificadas, sync vault↔.devin,
Ollama local, MCP Google/Figma, agentes Devin/Claude Code, interrogatorio-adopcion).
Cada brecha va con su evidencia y una acción concreta priorizada. Fuentes al final.

## Brecha 1 — Sin evals internas: todo upgrade es un cambio a ciegas ⭐ mayor brecha

**Evidencia**: un test verifica código (determinista); una eval verifica el *sistema
agente* (modelo + harness + skills + reglas) — estadística, N corridas, tasa de éxito.
Sin evals, cada cambio de modelo, de skill o de `AGENTS.md`/rules es "feels better"
sin número. "Almost nobody has them yet" — y es la única señal que importa porque
los benchmarks públicos no dicen nada de *tu* codebase (Appliscale 2026).

**Lo que tenemos**: skill-creator menciona evals pero no hay tareas doradas congeladas
en ningún repo.

**Acción**: congelar 5–8 tareas doradas por repo activo (KPP, Sconect, SCK) con
criterio verificable ("agregar paginación a endpoint X: tests pasan, diff toca los
archivos correctos"). Re-correr cuando cambie modelo, harness o una skill núcleo.
Empezar con UNA tarea — "one is infinitely more than zero".

## Brecha 2 — Reglas solo como instrucción, nada como muro

**Evidencia**: "an instruction in a prompt is a request, and a hook is a wall"
(Dev.to Unfade 2026). Los límites reales los ponen las herramientas, no el texto:
hooks deny para `.env`, `git push --force`, instalación de dependencias; permisos
restringidos en las cuentas de los MCP. Casos documentados de skills que intentaron
escribir `.env.local` o correr migraciones pese a tener la instrucción explícita de no hacerlo.

**Lo que tenemos**: todo es instrucción (rules, skills). Devin CLI soporta hooks
y no hay ninguno configurado. Incidente real propio: heredocs de bash en Windows
corrompieron archivos Java dos veces antes de volverse regla.

**Acción**: configurar hooks de denegación en `~/.config/devin/` (global) y/o
`.devin/config.json` por repo: prohibir escritura de `.env*`, `rm -rf`, force-push,
y exigir confirmación para `git push`. Documentado en el estándar de hooks al implementarlo.

## Brecha 3 — RAG productizable: la oportunidad grande para los productos ⭐ mayor oportunidad

**Evidencia** (varios casos medidos 2026): RAG local es viable hoy con modelos
chicos — qwen 4B vía Ollama logró **93/100** en preguntas de aceptación de una firma
real (9B: 96/100), con rechazo correcto de preguntas no respondibles. Lecciones clave:

- **El retrieval es más confiable que la generación**: los errores residuales son
  del modelo leyendo contexto correcto, no del buscador (caso indonesio: 23/24 retrieval
  vs menos respuestas correctas).
- **Búsqueda híbrida** keyword+vector (0,7/0,3): los códigos exactos (E42, montos,
  normas) necesitan keyword; el significado necesita vector.
- **Groundedness por prompt**: responder solo desde documentos, citar pasajes,
  decir "no está en los documentos" cuando falta. Temperatura ~0,1.
- **Preparar el contenido primero**: una fuente de verdad por hecho, frescura con dueño,
  encabezados redactados como preguntas de cliente.
- No hace falta vector DB aparte a esta escala (pgvector o lo que traiga la plataforma).

**Fit con productos propios**:
- **ISO Manager** ⭐ fit natural: Q&A grounded sobre normas/documentos del sistema
  de gestión del cliente — exactamente el caso medido. Diferenciador real vs software ISO genérico.
- **Sconect**: protocolos/procedimientos del centro de salud consultables por el equipo.
- **DSpace-CRIS (IPLACEX)**: búsqueda semántica sobre el repositorio es literalmente
  el roadmap natural de un CRIS — y ya tenemos al cliente.
- Infra existente: Ollama ya corre en el PC; bge-m3 + qwen corren en hardware modesto.

**Acción**: prototipo acotado en ISO Manager o demo CRIS: índice automático,
respuestas con citas, set de preguntas de aceptación propio (meta 90%, no 99% —
los fallos quedan visibles y se revisan). Pasa por `interrogatorio-adopcion`
antes de comprometerlo en un producto.

## Brecha 4 — MCP servers de alto retorno no adoptados

**Evidencia** (iones lab, 8 devs, 8 semanas): el MCP **Postgres read-only fue el más
usado** — entender el schema sin abrir un cliente SQL ahorra tiempo a todos.
Resultados con catálogo de skills+MCP: −32% tiempo en tareas estándar, −41% comentarios
de review de estilo. Ojo: +9% en tareas complejas las primeras 4 semanas — se corrigió
documentando **cuándo NO usar el agente**.

**Acción**: evaluar MCP Postgres read-only para desarrollo local (apuntando a las
BD Docker de desarrollo, nunca producción) y Playwright MCP para e2e. Ambos pasan
por interrogatorio-adopcion.

## Brecha 5 — Postmortems de agente informalizados

**Evidencia** (wikantik): los fallos recurrentes del agente deben convertirse en
actualizaciones de reglas revisadas — una línea en el template de PR/commit:
"¿el agente chocó con un quirk no documentado del repo?".

**Lo que tenemos**: lo hacemos informalmente (la lección de heredocs quedó en el log
de Atalaya; la de encoding en curl también) — pero depende de memoria del operador.

**Acción**: agregar al cierre de tarea con fallo de agente: si el mismo fallo ocurre
2 veces, se promueve a regla en `.devin/rules/` del repo o al estándar canónico del
vault (conecta con la regla de sincronización vault↔.devin del 2026-12-17).

## Brecha 6 — Enrutamiento de modelos por costo

**Evidencia** (wikantik): no mandar ediciones boilerplate a modelos frontier de
razonamiento; publicar gasto de tokens por sprint como se publican minutos de CI.

**Acción menor**: conciencia al operar — tareas mecánicas (renombrados, formato)
con modelos medianos/rápidos; frontier solo para arquitectura y debugging duro.

## Lo que NO aparece como brecha (ya cubierto)

- Reglas en git compartidas y versionadas: hecho (`.devin/` + sync vault).
- Skills catálogo con activación selectiva: hecho (inyector).
- Dos capas always-loaded vs on-demand: hecho (rules vs skills).
- Interrogatorio antes de adoptar dependencias/herramientas: hecho (skill).

## Fuentes (verificadas 2026-12-17)

- Appliscale — *Agentic coding in practice: an operating model* (evals internas)
- blog.wikantik.com — *Small-Team Agentic Rollout: Rules, Evals & Budgets* (rollout 4 semanas, postmortems)
- iones.io — *Skills and MCP: eight developers equipped* (estudio medido 8 devs/8 semanas)
- dev.to/xshippingwithai — *Shipping Unfade with AI agents* (hooks vs instrucciones)
- tonytonggg.com — *Fully private AI for a 50-person firm* (RAGFlow+Ollama medido: 96/100)
- dev.to/hasanromadon — *Local RAG for Indonesian documents on a 4B model* (retrieval > generación)
- roughworks.ca — *RAG for small business* (cuándo construir, contenido primero)
- onyx.app — *Self-Hosted RAG guide 2026* (no vector DB aparte a esta escala)
