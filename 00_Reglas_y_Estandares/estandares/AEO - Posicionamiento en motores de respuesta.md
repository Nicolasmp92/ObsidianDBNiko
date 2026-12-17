---
description: "AEO/GEO evidence-based: qué mueve citas en ChatGPT/Perplexity/AI Overviews y qué es humo — reglas para posicionar productos NAMP"
trigger: on_demand
---

# 🤖 AEO — Posicionamiento en motores de respuesta (Answer/Generative Engine Optimization)

Estándar para que los productos (KaiPetPoint, BeanFlow, Sconect, ISO Manager,
namp.cl, Frunexis) sean citados por ChatGPT, Perplexity, Gemini, AI Overviews
y Claude cuando un usuario pregunte por el problema que resuelven.
Investigación base: 2026-12-17 (fuentes al final). **Regla de origen: nada de
improvisar — cada táctica listada aquí tiene evidencia citada o se marca como hipótesis.**

## 0. Marco correcto (Google, dic-2025/2026)

- Para Google, optimizar para IA generativa **sigue siendo SEO**: sus AI Overviews/AI Mode
  usan RAG sobre el índice clásico de Search. No existe un canal paralelo que se
  desbloquee con trucos de página.
- Desconfiar de servicios/consultores "AEO/GEO" que vendan atajos — la propia
  documentación de Google lo advierte.

## 1. Lo que SÍ mueve la aguja (jerarquizado por fuerza de evidencia)

### 1.1 Autoridad externa — la señal dominante (estudio SE Ranking: 129k dominios, 100k prompts)
- Dominios con >32k referring domains: **3,5× más citados** que los de ≤200.
  Domain Trust >90: casi **4× más citaciones** que DT <43.
- **Consecuencia fría**: las citas en motores de respuesta se ganan fuera del
  sitio — menciones, enlaces, directorios, comparativas de terceros, presencia
  en comunidades del nicho. Ningún ajuste on-page compensa autoridad ausente.

### 1.2 Visibilidad orgánica clásica
- URLs posicionadas 1–45 en Google: ~60% más citaciones que las de posición 64–75.
- El SEO tradicional es prerequisito, no competidor del AEO.

### 1.3 Estructura answer-first (BLUF) — la palanca on-page real
- **44,2% de las citas de ChatGPT salen del primer 30% de la página**
  (análisis Kevin Indig, 1,2M respuestas); el contenido enterrado tiene ~2,5×
  menos probabilidad de ser extraído.
- Regla de escritura: cada sección abre con 1–2 oraciones que **responden
  directamente su encabezado**, y el desarrollo va después.
- La respuesta principal del producto ("qué es X y para quién es") va en el
  primer párrafo de la home, no tras el hero.

### 1.4 Lenguaje citable: declarativo y específico
- Claims afirmativos en presente, citables verbatim: "X reduce el tiempo de
  agendamiento a la mitad" sí; "X puede ayudar a optimizar..." no.
- **Densidad de entidades**: números, nombres, montos, plazos. "Garantía de 10
  años" es citable; "compromiso con la calidad" no.
- Repetir el takeaway central en distintas formulaciones a lo largo de la página.

### 1.5 Frescura y profundidad
- Páginas actualizadas en los últimos 3 meses: 6 citas promedio vs 3,6 de las antiguas.
- Páginas >2.900 palabras: 5,1 citas vs 3,2 de las de <800 (correlación — profundidad
  real, no relleno).
- 120–180 palabras entre encabezados rinde mejor que bloques gigantes o fragmentados.

### 1.6 Contenido no-commodity (énfasis de Google)
- Experiencia de primera mano, datos originales, punto de vista propio. El contenido
  genérico ("7 tips para X") es indistinguible de lo que el propio modelo genera —
  no hay razón para citarlo.

## 2. Lo que NO mueve la aguja (mitos medidos — no comprar)

- **Schema/JSON-LD para citas IA**: el único experimento controlado existente
  (1.885 páginas tratadas vs 4.000 control, diff-in-differences, may-2026) midió
  efecto ~cero en ChatGPT (+2,2%, no significativo) y AI Mode; las páginas citadas
  llevan más schema por correlación (los sitios grandes lo tienen), no por causalidad.
  Schema se mantiene **solo por rich results clásicos de Google**, que sí son su función documentada.
- **llms.txt**: no hay evidencia documentada de que ningún motor principal lo lea
  por defecto. Adopción uneven; a lo sumo hipótesis barata (cuesta 10 minutos),
  nunca una prioridad.
- "Hackeos" de prompts, comentarios ocultos, texto invisible para LLMs: sin evidencia
  y con riesgo de penalización clásica.

## 3. Checklist aplicable a productos NAMP (en orden de retorno)

1. **Entidad consistente**: nombre del producto escrito igual en todas partes
   (sitio, redes, directorios, repositorios) — los modelos citan entidades, no URLs.
2. **Home answer-first**: primer párrafo = qué es, para quién, qué problema resuelve,
   en lenguaje declarativo con al menos un número concreto.
3. **Página de comparación/vs** por producto cuando existan incumbentes
   ("X vs Y", "alternativas a Z") — las consultas comparativas son exactamente
   las que los usuarios hacen a los motores de respuesta.
4. **FAQ con preguntas reales de clientes** (las que llegan por WhatsApp/correo),
   respondidas BLUF — no FAQs inventadas de relleno.
5. **Casos con números**: antes/después medibles de clientes reales (con permiso).
   Es simultáneamente contenido no-commodity y lenguaje citable.
6. **Frescura visible**: changelog, blog o notas de versión actualizadas — la
   fecha de actualización reciente es señal medida.
7. **Menciones externas** (la palanca mayor, trabajo lento): directorios del rubro,
   comunidades, colaboraciones, clientes que enlazan. Una mención en un sitio de
   autoridad vale más que cualquier ajuste on-page.
8. **SEO clásico impecable** como base: indexable, rápido, títulos/metas correctos —
   sin esto lo demás no aplica (ver hallazgo del portal IPLACEX: título duplicado
   en Google = fallo básico que primero hay que corregir).

## 4. Advertencia estratégica para productos nuevos

La autoridad de dominio no se improvisa: un producto recién lanzado no será citado
por ChatGPT por muy bien escrita que esté su landing. La vía realista en año 1:
nicho específico + consultas long-tail comparativas (donde la autoridad pesa menos)
+ contenido original que nadie más tiene + acumulación constante de menciones.
Medir con prompts de prueba mensuales por producto en ChatGPT/Perplexity/Gemini
y registrar en el log del proyecto qué citan y a quién citan.

## Fuentes (verificadas 2026-12-17)

- Google Search Central — *Guide to Optimizing for Generative AI Features* (developers.google.com/search/docs/fundamentals/ai-optimization-guide)
- SE Ranking — *Answer Engine Optimization: A Data-Backed Guide* (129k dominios, 100k prompts)
- Ahrefs — *How to Optimize Content for Answer Engines* (incluye análisis Kevin Indig, 1,2M respuestas ChatGPT)
- Semrush — *How to Optimize Content for AI Search Engines (2026)*
- Bavior — *Length, Schema and llms.txt: What Tests Show* (único experimento controlado schema/citas IA, may-2026)
- KnownByLLM — *llms.txt vs schema.org structured data*
