# Mockups data-informed CRIS IPLACEX

Entregable estático para visualizar cómo podría operar un CRIS institucional de IPLACEX usando datos reales disponibles públicamente. No modifica ni depende de la demo desplegada en `demo-iplacex.namp.cl`.

## Cómo revisar

Abrir `mockups/index.html` en un navegador. Las páginas disponibles son:

- `mockups/index.html` — home del CRIS con buscador, métricas, producción, proyectos, red de entidades y escuelas.
- `mockups/explorar.html` — vista tipo Discovery con 15 resultados del corpus.
- `mockups/publicacion-estado-arte.html` — ficha de publicación.
- `mockups/proyecto-visual-computing-lab.html` — ficha de proyecto.
- `mockups/persona-monica-stambuk.html` — ficha de persona.
- `mockups/unidad-ciied.html` — ficha de unidad de investigación.

`renders/` contiene capturas desktop/mobile de verificación. `datos-corpus.json` estructura los datos usados. `fuentes/` conserva los PDFs públicos descargados. `mockups/assets/` deja los activos visuales necesarios autocontenidos para que el prototipo funcione tanto como archivo local como servido por HTTP.

## Decisiones de diseño

1. **Identidad reconocible, no copia comercial.** Se toman Montserrat, navy `#060631`, azul `#000080`, la barra superior gris y el patrón de hero fotográfico oscuro desde iplacex.cl. El buscador dominante viene de la Biblioteca Digital; el mosaico cromático se reinterpreta como navegación por escuelas.
2. **El CRIS como grafo de evidencia.** La propuesta no se limita a listar PDFs: muestra relaciones entre producción, proyectos, personas, unidades, financiamiento y temas.
3. **Naranjo como acento CRIS.** El `#ff6900` usado en la demo actual funciona como color de acción y señal de relaciones, sin reemplazar el navy/azul institucional.
4. **Rigor data-informed.** Si la fuente no declara ORCID, resumen, objetivos o métricas, el mockup lo marca como no disponible o campo sugerido. No se inventan resultados ni descripciones.
5. **Trazabilidad visible.** Cada ficha incorpora referencias a su fuente pública y distingue datos verificados de campos propuestos para cargar en el CRIS.
6. **Baseline UX compartido.** El chrome incorpora navbar sticky permanente, navegación hamburguesa en responsive, barra de progreso de scroll integrada al navbar visible, botón de accesibilidad inferior izquierdo con panel funcional y botón volver arriba inferior derecho. Este comportamiento es referencia mínima para migrar después al tema Angular del CRIS.

## Corpus usado

- 5 PDFs públicos del CIIED/Observatorio:
  - 3 documentos de la serie *Perspectivas: voces en la formación online*.
  - *Estado del arte del aprendizaje en ámbitos e-learning 2024* — Adrián Villegas Dianta, 71 páginas.
  - *Implementación de metodologías e impacto de evaluación de recursos de aprendizaje complejos en Iplacex* — Mónica Stambuk Castellano, 48 páginas.
- 8 proyectos adjudicados del Concurso de Innovación Educativa e Investigación Aplicada 2026–2027, con 13 docentes.
- 6 proyectos estratégicos del CIIED con financiamiento CORFO/Mineduc publicados en la página institucional.
- 9 escuelas + Formación General como unidades académicas potenciales.

## Fuentes web analizadas

- <https://www.iplacex.cl/>
- <https://www.iplacex.cl/centro-de-investigacion-e-innovacion-en-educacion-a-distancia/>
- <https://portalbibliotecadigital.iplacex.cl/>
- <https://www.iplacex.cl/noticias/iplacex-lanza-la-segunda-version-del-concurso-de-innovacion-e-investigacion-educativa/>

## Alcance y límites

- Es un mockup HTML estático: filtros, buscador y enlaces de entidades no implementan lógica de backend.
- Las cifras corresponden al corpus relevado para la demostración, no al total histórico de investigación institucional.
- Las imágenes y portadas provienen de activos públicos de IPLACEX y se usan para prototipado interno.
