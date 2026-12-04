---
tipo: nota-tecnica
proyecto: dspace-cris
actualizado: 2026-12-03
tags: [cliente, iplacex, levantamiento]
---

# Cliente: IPLACEX — producción científica y necesidad de repositorio

Brief para la reunión con **Paula Vega Vega, SubDirectora de Biblioteca**
(`pvega@iplacex.cl`). Fuente: sitio institucional + portal biblioteca +
perfil de investigación (Scopus/LinkedIn), revisado 2026-12-03.

## Quién es Paula y por qué le importa

El Sistema de Bibliotecas IPLACEX (digital + sede Santiago, Talca, Copiapó)
administra hoy **bases de datos de terceros** (EBSCO, Digitalia, e-Libro).
Paula es SubDirectora — el repositorio institucional es territorio natural
de la biblioteca: ella probablemente gestionará el proyecto.

## Producción científica de IPLACEX (qué hay que guardar)

- **~56 obras registradas** en perfil institucional; ~6 investigadores
  afiliados activos; 88% en acceso abierto; 30% con colaboración
  internacional (CL, PE, CO). Áreas: Ciencias Sociales 34%, Medicina 12%,
  Humanidades 9%, Psicología 7%, Negocios 5%.
- **CIIED** — Centro de Investigación e Innovación en Educación a Distancia:
  motor de investigación aplicada. 2ª versión del Concurso de Innovación
  Educativa 2026-2027: 8 proyectos, 13 docentes → **generará productos
  nuevos cada año** (informes, instrumentos, publicaciones).
- **Observatorio de Educación a Distancia**: serie "Perspectivas"
  (documentos propios descargables en PDF — ya son contenido para el repo).
- Publicaciones de investigadores en revistas externas: Frontiers in
  Education, Ciencia y Enfermería, Praxis Educativa → el repo sirve para
  **autoarchivo (green OA)** de postprints/preprints.
- **Revista Bibliográfica Cultural** (boletín de la propia biblioteca).
- **Memorias/tesis de titulación de estudiantes** — el driver más probable:
  IPs chilenos las necesitan públicas para acreditación.

## El vacío que el CRIS llena

Hoy la producción está **dispersa**: PDFs sueltos en el portal, publicaciones
externas sin autoarchivo, proyectos del CIIED sin registro central.
No hay repositorio institucional visible. DSpace-CRIS aporta: entidades
(publicación ↔ autor ↔ proyecto ↔ unidad organizacional), métricas,
OAI-PMH para cosecha, y cumplimiento ANID/OpenAIRE (ver ESTANDARES-CL.md).

## Preguntas clave para la reunión

1. ¿Qué quieren publicar primero: memorias de titulación, producción
   científica, o ambos? (define el modelo de entidades)
2. ¿Volumen inicial estimado? ¿Hay una lista/inventario existente
   (Excel, registros de biblioteca)?
3. ¿Presión regulatoria? (acreditación CNA, Ley 20.435 repositorios
   públicos de investigación con fondos estatales)
4. ¿Dominio y servidor: propio (iplacex.cl), VPS, o nube? ¿TI interno
   o todo gestionado por nosotros?
5. ¿Quién opera después: la biblioteca (curación de contenido) + TI
   (técnico)?
6. ¿Fecha objetivo de puesta en marcha?

## Argumento de venta (lo que ellos ganan)

- Visibilidad: cada investigador con perfil público y su producción
  enlazada — medible para acreditación.
- Cumplimiento: OAI-PMH + metadatos OpenAIRE = cosechable por La
  Referencia / aggregators ANID.
- Orden: un solo inventario gobernado por la biblioteca en vez de PDFs
  dispersos en portales.
