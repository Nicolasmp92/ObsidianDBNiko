---
tipo: roadmap
estado: vigente
creado: 2026-12-18
tags: [iplacex, dspace-cris, diseno, frontend, roadmap]
---

# Roadmap incremental de diseño CRIS IPLACEX

> Objetivo: llevar el mockup data-informed al CRIS real **por capas pequeñas, verificables y reversibles**, evitando un big-bang visual y protegiendo la mantenibilidad upstream.

## 0. Restricciones duras

1. **Núcleo CRIS intocable.** Toda personalización visual entra por `frontend/src/themes/iplacex/**` o extension points frontend. Backend Java, REST API, Solr, seguridad, workflow, base de datos y Angular upstream no se tocan.
2. **Mobile-first real.** Cada iteración se verifica primero en 390 px y luego en 768/1366 px. No se acepta overflow horizontal ni navegación sin menú hamburguesa.
3. **Baseline UX compartido.** Header con progreso de scroll, menú hamburguesa accesible, FAB de accesibilidad inferior izquierdo y scroll-top inferior derecho.
4. **Sin paridad pixel-perfect como dogma.** Se prioriza la experiencia y mantenibilidad sobre copiar literalmente el HTML estático.
5. **Cambios backend/config no se cuelan en iteraciones visuales.** Si una fase necesita layout CRIS, metadata, scripts o deploy, se autoriza y commitea por separado.

## Estrategia de ejecución

- Trabajar en **vertical slices**: cada corte debe producir una mejora visible en demo, no solo preparación interna.
- Una rama/commit pequeño por iteración cuando se toque el repo.
- Cada fase termina con un gate: **adoptar / ajustar / matar**.
- Las funciones más costosas se prototipan antes de implementarse.

---

## Fase 1 — Chrome global y baseline UX

**Entregable:** header/footer refinados, navegación responsive, progreso de scroll, accesibilidad flotante, scroll-top, tokens base IPLACEX.

**Alcance frontend:**

- `HeaderComponent` themed: navbar sticky permanente, hamburguesa, `aria-expanded`, Escape, cierre al navegar y barra de progreso integrada al header visible.
- Acciones flotantes: accesibilidad inferior izquierda + volver arriba inferior derecha.
- `_global-styles.scss`: tokens navy/azul/naranjo, foco visible, safe-area, reduced motion.
- Footer: limpieza visual y consistencia mobile.

**No incluye:** rediseño de home, explore ni fichas.

**Verificación mínima:**

- 390/768/1366 px sin overflow.
- Menú abre/cierra con teclado y puntero.
- Navbar permanece visible durante scroll y progreso avanza dentro de ese navbar sticky.
- FAB accesibilidad ejecuta una función real.
- Scroll-top aparece solo tras scroll y respeta reduced motion.

**Riesgo estructural:** bajo.  
**Valor visible:** alto e inmediato.

---

## Fase 2 — Home institucional de alto impacto

**Entregable:** home inspirada en el mockup, pero montada sobre secciones nativas DSpace-CRIS.

**Alcance frontend:**

- Hero editorial con búsqueda prominente.
- Contadores nativos restilizados.
- Cards de producción/proyectos/personas/unidades usando componentes `top`/secciones existentes.
- Bloque institucional CIIED/Observatorio con contenido editable o configuración disponible.
- Mosaico de escuelas como bloque visual, inicialmente estático/configurable.

**Decisiones pendientes:**

- Si el buscador hero usa el componente nativo o un wrapper themed.
- Si los bloques editoriales se alimentan desde CMS metadata (`cris.cms.*`) o quedan en el tema.

**No incluye:** grafo relacional interactivo.

**Gate:** si la home nativa queda demasiado rígida, evaluar override de secciones home antes que inventar una página paralela.

**Riesgo estructural:** bajo-medio.  
**Valor visible:** muy alto.

---

## Fase 3 — Explore/Discovery visual

**Entregable:** explorar deja de verse como lista genérica y adopta cards/filtros IPLACEX.

**Alcance frontend:**

- Cards de resultados por tipo de entidad.
- Facets y filtros con mejor jerarquía visual.
- Estados vacíos/loading coherentes.
- Mobile: filtros colapsados por defecto.

**Límite importante:** DSpace-CRIS organiza Explore por tipo de entidad. No implementar todavía el explorador federado mixto del mockup.

**Verificación:**

- `/explore/researchoutputs`
- `/explore/fundings_and_projects`
- `/explore/researcherprofiles`
- búsqueda global si aplica.

**Riesgo estructural:** medio, porque exige identificar los componentes themed correctos.  
**Valor visible:** alto.

---

## Fase 4 — Ficha de publicación piloto

**Entregable:** una publicación real se ve como ficha editorial institucional.

**Alcance:**

- Portada/thumbnail real derivada del PDF.
- Metadata principal ordenada.
- Descarga/adjunto visible.
- Relaciones con autor, proyecto y unidad cuando existan.
- Layout CRIS configurado con tabs/cajas nativas siempre que baste.

**Posible excepción backend:** importar configuración de CRIS Layout vía herramienta nativa. Se autoriza y commitea separadamente porque no es frontend.

**Gate:** esta ficha decide el patrón para todas las entidades. No escalar antes de validarla.

**Riesgo estructural:** medio.  
**Valor visible:** alto.

---

## Fase 5 — Fichas de proyecto, persona y unidad

**Entregable:** las cuatro entidades principales tienen lectura editorial consistente.

**Orden recomendado:**

1. Proyecto: financiamiento, equipo, publicaciones vinculadas, estado.
2. Persona: afiliación, producción, proyectos, identificadores disponibles.
3. Unidad: misión, personas, proyectos, producción y relaciones institucionales.

**Regla de datos:** no inventar ORCID, resúmenes, resultados ni métricas. Mostrar “no disponible” o omitir el bloque según criterio editorial.

**Riesgo estructural:** medio.  
**Valor visible:** alto.

---

## Fase 6 — Funciones custom de alto costo, una por una

Estas piezas **no son nativas** y solo se implementan si siguen justificadas después de las fases 1–5.

### 6A. Explorador federado mixto

- Lista combinada de publicaciones, proyectos, personas y unidades.
- Requiere componente Angular propio sobre Discovery/REST.
- Debe coexistir con Explore nativo, no reemplazarlo de golpe.

### 6B. Grafo relacional CIIED

- Visualización de unidad ↔ proyectos ↔ personas ↔ publicaciones.
- Requiere componente Angular propio y consulta de relaciones.
- Primero prototipo estático/semidinámico; grafo completo solo si aporta valor real.

### 6C. Línea de vida de proyectos

- Adjudicación → planificación → implementación → resultados.
- Puede iniciar como render visual de metadatos; no requiere interacción compleja inicialmente.

**Regla:** cada una se evalúa como feature independiente con costo, rollback y mantenimiento. No se implementan como paquete único.

**Riesgo estructural:** alto en frontend, aunque siga sin tocar núcleo.  
**Valor visible:** variable; depende del público objetivo.

---

## Fase 7 — Endurecimiento editorial y de datos

**Entregable:** el diseño deja de depender de placeholders y se sostiene con datos gobernados.

- Completar metadatos mínimos por entidad.
- Definir portadas/thumbnails como bitstreams o derivados controlados.
- Normalizar nombres de personas/unidades/proyectos.
- Revisar qué campos vacíos se ocultan y cuáles se declaran.
- Preparar criterios de ingestión real futura.

**Nota:** esto puede requerir backend/configuración y debe ir en commits separados del trabajo visual.

---

## Matriz de prioridad

| Orden | Pieza | Impacto visual | Complejidad | Riesgo upstream | Decisión |
|---:|---|---|---|---|---|
| 1 | Chrome global + baseline UX | Alto | Baja | Nulo | Hacer primero |
| 2 | Home | Muy alto | Media | Bajo | Hacer segundo |
| 3 | Explore visual | Alto | Media | Bajo | Hacer tercero |
| 4 | Ficha publicación | Alto | Media | Bajo-medio | Piloto |
| 5 | Proyecto/persona/unidad | Alto | Media | Bajo-medio | Escalar patrón |
| 6 | Explorador federado | Medio-alto | Alta | Nulo de núcleo, alto de frontend | Evaluar después |
| 7 | Grafo relacional | Alto wow, medio uso | Alta | Nulo de núcleo, alto de frontend | Prototipar antes |
| 8 | Timeline proyectos | Medio | Media | Bajo | Versión simple primero |

## Gates de control

Cada fase se cierra solo si cumple:

- build/deploy verificado;
- 390/768/1366 px sin overflow;
- cero errores de consola relevantes;
- imágenes/bitstreams resolviendo por HTTP;
- navegación hamburguesa y acciones flotantes operativas;
- registro en `log.md` y `registro_actividades.md`;
- commit/reversibilidad clara.

## Interrogatorio de adopción de la regla anti-núcleo

- **Problema:** evita que una necesidad visual termine parcheando upstream y convierta cada upgrade de DSpace-CRIS en un conflicto.
- **Costo/fallo:** algunas piezas serán más lentas de implementar o menos pixel-perfect; ciertos overrides exigirán entender extension points en vez de copiar código.
- **Supuesto:** la mayoría del mockup puede cubrirse con tema/configuración. Se comprobará fase por fase, especialmente en Explore y CRIS Layout.
- **Versión mínima adoptada:** prohibir upstream/core y exigir autorización para backend/config; no prohibir desarrollo frontend custom cuando sea necesario.
- **Afectado si se implementa mal:** el usuario y el equipo de mantenimiento, por deuda de upgrade; IPLACEX, por una demo frágil; investigadores/personas usuarias, por inconsistencias visuales o pérdida de accesibilidad.
- **Veredicto:** adoptar la versión mínima.
- **Reversión:** basta eliminar o modificar `.devin/rules/cris-core-frontend-only.md` y `.devin/config.json`; no altera código de producto.

## Punto de partida ya resuelto

El mockup estático quedó corregido como referencia de producto: assets autocontenidos, navegación hamburguesa responsive, barra de progreso del navbar, FAB de accesibilidad con opciones reales y scroll-top. La migración al CRIS debe copiar el **comportamiento baseline**, no el HTML literal.
