---
tipo: propuesta
proyecto: repositorios-digitales-uoh / editora
estado: enviada a jefaturas 2026-11-03 — pendiente reunión de kickoff y aprobación institucional
creado: 2026-10-27
actualizado: 2026-11-03 — versión enviada; §7 dominio en tabla; §17 con 9 decisiones (5 jefatura / 4 sistemas)
tags: [editora, propuesta, pmv, kickoff, koha, biblioteca, editorial, modelo-negocio]
---

# Propuesta — Plataforma de Publicaciones y Biblioteca Digital UOH (PMV)

Documento para la reunión de inicio. Su propósito es que, tras leerlo,
se pueda decidir **sí, no o con ajustes** sobre construir la primera
versión útil de la plataforma (en adelante **PMV**, producto mínimo
viable), con costos, riesgos y dependencias a la vista. Lo que aún no
está verificado se indica expresamente.

**Cómo leerlo.** Las secciones marcadas `[sección técnica]` detallan el
cómo y están pensadas para el equipo de sistemas; quien toma la decisión
institucional puede saltarlas sin perder el hilo.

## 1. Resumen ejecutivo

Construir una plataforma propia que reúna tres trabajos que hoy están
separados: **publicar libros de la Editorial UOH**, **digitalizar y
difundir libros de la Biblioteca**, y **dejar registro de ambos procesos
en los sistemas institucionales** (el catálogo Koha y el servidor de
libros). Un solo sistema que guarda el proceso, se conecta con lo que ya
existe y lo muestra en un sitio público moderno. Ya hay un prototipo
funcionando que demuestra la parte pública.

## 2. Origen y decisión estratégica

- **14-oct:** nace la línea para libros digitales. Dos caminos: instalar
  **OMP** (Open Monograph Press, software libre para editoriales
  universitarias) o desarrollar algo propio y simple.
- **27-oct — reunión de jefaturas:** Bernardo amplía el alcance a
  **digitalización de Biblioteca**;
  Cristóbal propone tomar los datos de **Koha** y los archivos del
  **servidor de libros**, con un **panel a medida** que guarde el
  proceso en ambos.
- Cuando el alcance era solo editorial, la recomendación era OMP con un
  sitio público propio encima. **El alcance nuevo incluye procesos que
  OMP no contempla** (digitalizar libros de Biblioteca, escribir en
  Koha, depositar en el servidor de libros): forzar OMP sale más caro y
  construir sale más barato.

**Recomendación revisada:** desarrollo propio como línea principal; OMP
queda como referencia y plan B hasta el concurso de abril de 2027.

## 3. Problema

### 3.1 Cómo funciona hoy

La Biblioteca tiene tres sistemas que guardan información sobre sus
libros, y ninguno conversa con los otros:

| Sistema | Qué guarda | Qué no sabe |
|---|---|---|
| **Koha** (catálogo de la Biblioteca) | La ficha de cada libro: título, autor, año, ISBN, ejemplares | Si el libro fue digitalizado ni dónde está el archivo |
| **Servidor de libros** (`libros-uoh.uoh.cl`) | Los 104 libros ya digitalizados, cada uno en una carpeta con su visor de páginas | A qué ficha de Koha corresponde cada carpeta; quién lo digitalizó ni cuándo |
| **OMP** (instalado en ensayo para la Editorial) | Los libros que publicaría la Editorial, con su propio flujo | Nada de Koha ni del servidor de libros |

El vínculo entre Koha y el servidor de libros existe solo en la cabeza de
quien hizo el trabajo: la carpeta de cada libro lleva como nombre el
código de barras de un ejemplar, y hay que ir a Koha, buscar ese código y
cruzar a mano. **Nada en Koha apunta al libro digital** — un usuario que
encuentra la ficha en el catálogo no se entera de que puede leerlo en
línea.

### 3.2 Qué consecuencias tiene

Al revisar las 104 carpetas del servidor de libros (28-oct), el cruce
con Koha permitió vincular con certeza **72**. Para las otras **32** no
se encontró el ejemplar que les corresponde: puede que estén
catalogadas con otro código o que nunca se haya cerrado el vínculo.
Son libros ya digitalizados —horas de escaneo— cuya relación con el
catálogo hoy depende de que alguien la reconstruya a mano. Y aun en los
72 vinculados, **la ficha en Koha no muestra que el libro se puede leer
en línea**: para quien busca en el catálogo, es como si la versión
digital no existiera.

Además:

- **No hay registro del proceso.** Nadie puede responder «¿quién
  digitalizó este libro, cuándo, y quién aprobó publicarlo?» sin
  preguntar a la persona que lo hizo.
- **Cada libro nuevo repite el trabajo manual.** Digitalizar, subir al
  servidor, nombrar la carpeta, y —si alguien se acuerda— editar la
  ficha en Koha. Cada paso en un sistema distinto, con su propia clave.
- **Cuando algo se cae, nadie se entera.** El servidor de libros estuvo
  fuera de servicio desde el 23 de octubre por un incidente de
  infraestructura; se detectó al intentar usarlo, no por una alerta.
- **La Editorial arranca sin lugar propio.** El concurso de abril de
  2027 necesita recibir manuscritos, evaluarlos y publicar los
  ganadores. OMP podría hacerlo, pero su diseño es difícil de adaptar a
  la identidad UOH y su proceso editorial aún no se ha probado con
  usuarios reales.

### 3.3 El problema de fondo — y la oportunidad

Nada de esto es un error de quienes hicieron el trabajo: la
digitalización se hizo bien con las herramientas que había. El punto es
que **un libro de la UOH no tiene un solo lugar donde viva su historia
completa.** Nace en la Biblioteca (se digitaliza) o en la Editorial (se
publica), pasa por varias manos y termina repartido entre tres sistemas
que no se conocen. Lo que falta no es otro repositorio de archivos: es
**un lugar que lleve el proceso** —de qué libro se trata, en qué paso
está, quién hizo qué— y que actualice los otros sistemas por sí solo.

La oportunidad, en concreto: si la carga de libros se centraliza en la
plataforma, el bibliotecario trabaja en **un solo lugar** —sube el
libro, revisa sus datos, aprueba— y la plataforma se encarga de
guardar el archivo en el servidor de libros, de agregar el enlace en la
ficha de Koha y de dejar constancia de cada paso. Lo que hoy son tres
sistemas con tres claves y una libreta mental pasa a ser un flujo que
no depende de la memoria de nadie.

| | Hoy | Con la plataforma |
|---|---|---|
| Sistemas que toca el bibliotecario por libro | 3 (escáner → servidor → Koha) | 1 |
| Vínculo Koha ↔ archivo digital | manual, si alguien se acuerda | automático al publicar |
| ¿Quién digitalizó y cuándo? | hay que preguntar | queda registrado |
| La ficha Koha avisa que hay versión digital | no | sí |

**Condición:** la parte automática hacia Koha y el servidor de libros
requiere que la plataforma tenga **permiso de escritura** en ambos.
Hoy opera solo en lectura, por decisión expresa, hasta contar con esa
autorización (decisión 7 del §17). Mientras tanto, la plataforma puede
preparar el registro y dejarlo listo para que el catalogador lo cargue.

## 4. Objetivos del PMV

1. Una persona sin conocimientos técnicos completa el recorrido
   *digitalizar → publicar* de un libro de Biblioteca, con los datos
   bibliográficos traídos desde Koha.
2. Un editor completa el recorrido *ingreso → publicación* de un libro de
   la Editorial en el mismo sistema.
3. El sitio público muestra ambos orígenes con identidad UOH, descarga y
   cita bibliográfica.
4. Toda publicación queda enlazada desde su ficha en el catálogo de la
   Biblioteca (Koha) y depositada en el servidor de libros — **si los
   permisos lo permiten**; si no, exportación manual asistida documentada.
5. Trazabilidad completa: quién hizo qué en cada registro.

## 5. Lo que el PMV no hace

- No reemplaza el buscador público de la Biblioteca ni el préstamo.
- No gestiona préstamos, socios de biblioteca ni multas.
- No incluye la evaluación de manuscritos del concurso (eso es fase 2).
- No migra el catálogo completo de Koha (solo los registros que tienen
  un libro digital).

## 6. Actores

| Rol | Quién | Qué hace |
|---|---|---|
| Lector público | cualquiera | navega el catálogo, ve fichas y cita; descarga solo lo público |
| Lector institucional | cuenta `@uoh.cl` | además lee en línea el material restringido («uso académico») |
| Bibliotecario / catalogador | equipo Biblioteca | trae registros desde Koha, revisa los datos, aprueba la publicación |
| Editor | equipo Editorial | recibe e ingresa los libros nuevos de la Editorial, los revisa y aprueba su publicación |
| Administrador técnico | persona designada con conocimientos técnicos de sistemas (hoy el desarrollador) | colecciones, usuarios, conexiones con otros sistemas, respaldos |

Sobre el **editor**: en el PMV es él quien ingresa cada libro a mano.
Hay una pregunta de diseño pendiente para fase 2: si los autores del
concurso se crearán una cuenta y cargarán su propio manuscrito (el editor
solo revisaría y visaría), o si las postulaciones seguirán llegando por
correo y el editor las ingresará. Está en §17, decisión 5.

Sobre el **administrador técnico**: el rol no exige ser el desarrollador
—lo que exige son los conocimientos, que la plataforma debe dejar
documentados y transferibles (ver R5 en §15). La UOH no puede depender
de una persona concreta.

El **comité editorial** y los **autores externos** existen como actores
del proceso institucional, pero no son roles de la plataforma en el
PMV — se incorporan en fase 2, cuando se diseñe el flujo de postulación.

## 7. Modelo de dominio `[sección técnica]`

En palabras simples: cada libro es una **obra digital** que sabe de
dónde viene (Editorial o Biblioteca), quién puede verla, qué datos
bibliográficos y archivos tiene, a qué colección pertenece, en qué paso
del proceso está y quién hizo cada cambio.

| Elemento | Qué guarda | Valores posibles |
|---|---|---|
| Procedencia | de dónde viene el libro | `EDITORIAL` · `BIBLIOTECA_DIGITALIZADA` · `EXTERNO` |
| Acceso | quién puede verla | `PUBLICO` · `UOH_AUTENTICADO` · `EMBARGO` (hasta una fecha) |
| Datos bibliográficos | título, autores, año, ISBN… | traídos desde Koha o ingresados a mano |
| Identificadores | cómo se reconoce la obra | registro Koha (`biblionumber`), ISBN, DOI, nombre corto para la URL |
| Archivos | qué contiene | PDF, portada; EPUB o audio a futuro |
| Colección | en qué línea está | una de las 3 líneas de la Propuesta Editorial + sus líneas internas |
| Estado del proceso | en qué paso está | `BORRADOR` → `EN_REVISION_BIBLIOGRAFICA` → `EN_VALIDACION_EDITORIAL` → `APROBADO` → `PUBLICADO`; después puede quedar `SINCRONIZADO_KOHA`, `SINCRONIZADO_REPO` o `RETIRADO` |
| Auditoría | quién hizo qué | actor, acción, fecha, cambios realizados |

Sobre el acceso: la iniciativa habla de «libro público», pero el
material digitalizado bajo «uso académico» exige restringir la lectura
y la descarga a la comunidad universitaria — por eso existe el nivel
`UOH_AUTENTICADO` (ver §12.1).

Un registro puede no tener número de registro Koha todavía (una novedad
aún sin catalogar); al sincronizar queda enlazado. La ficha pública
solo existe en estado `PUBLICADO`.

## 8. Panel administrativo y procesos

El panel separa los pasos que hace una persona de los que hace la
plataforma sola. Los pasos automáticos hacia Koha y el servidor de
libros solo corren con la autorización de la decisión 7 (§17); mientras
tanto, la plataforma los deja preparados.

### 8.1 Flujo digitalización (Biblioteca)

| Paso | Quién | Qué pasa |
|---|---|---|
| 1 | catalogador | Botón «Nuevo desde Koha»: busca el libro por ISBN o número de registro; la plataforma trae su ficha |
| 2 | catalogador | Revisa que los datos bibliográficos estén correctos |
| 3 | catalogador | Sube el PDF digitalizado y la portada (el sistema comprueba que el archivo sea realmente un PDF) |
| 4 | catalogador | Valida y publica → la ficha aparece en el sitio público |
| 5 | plataforma | Copia el archivo al servidor de libros *(si hay autorización)* |
| 6 | plataforma | Agrega el enlace «ver en línea» en la ficha de Koha *(si hay permiso)* |
| 7 | plataforma | Deja cada paso en el registro de auditoría |

### 8.2 Flujo editorial (Editorial)

| Paso | Quién | Qué pasa |
|---|---|---|
| 1 | editor | Botón «Nuevo registro»: ingresa los datos a mano o desde una plantilla de colección |
| 2 | editor | Revisa el contenido y los archivos del libro |
| 3 | editor | Aprueba |
| 4 | plataforma | Publica → la ficha aparece en el sitio público |
| 5 | plataforma | Crea o actualiza la ficha en Koha con el enlace al libro *(si hay permiso)* |
| 6 | plataforma | Copia el archivo al servidor de libros *(si hay autorización)* |
| 7 | plataforma | Deja cada paso en el registro de auditoría |

*(Sobre cómo llega el manuscrito a manos del editor —postulación en
línea por el autor o ingreso manual— ver decisión 5 del §17.)*

### 8.3 Controles del panel

- Tablero por estado del libro (columnas tipo «por revisar / aprobado /
  publicado»), no por módulos técnicos.
- Cada rol ve y hace solo lo suyo: catalogador, editor y administrador
  tienen permisos distintos.
- Cada cambio de estado queda registrado con quién lo hizo y cuándo.
- Mensajes en lenguaje de trabajo («falta la portada»), no de sistema.

## 9. APIs `[sección técnica]`

Puntos de conexión que usará el sitio público y el panel; también
permiten que otros sistemas consulten el catálogo en el futuro.

### 9.1 Pública (portal)

```
GET /api/catalogo/obras            ?coleccion=&q=&procedencia=
GET /api/catalogo/obras/{slug}     → ficha + enlaces de descarga
GET /api/catalogo/colecciones
GET /api/catalogo/obras/{slug}/pdf  → descarga (o redirect al repo)
GET /oai?verb=…                    → OAI-PMH oai_dc (fase 2)
```

### 9.2 Admin (panel, roles)

```
POST /api/admin/obras/importar-koha   {biblionumber|isbn}
GET  /api/admin/obras?estado=
POST /api/admin/obras/{id}/archivos   pdf|portada (validación bytes)
POST /api/admin/obras/{id}/transicion {a: ESTADO}
POST /api/admin/obras/{id}/sync-koha
POST /api/admin/obras/{id}/sync-repo
GET  /api/admin/obras/{id}/eventos
```

Versionado: `/api/v1` desde el inicio; rotura → `/api/v2`, nunca
cambio silencioso.

## 10. Diseño e identidad UOH

- Base: logo UOH, cabecera clara con azul marino institucional, pie de
  página institucional — ya probado en el tema OMP y en el prototipo.
- Color por colección (según la Propuesta Editorial): Identidad Regional
  terracota, Divulgación cian, Docencia azul marino — como acento en
  tarjetas, portadas y ficha.
- Tipografía con serifa para títulos (aire editorial); sin serifa para
  la interfaz.
- Accesibilidad según la norma internacional WCAG 2.2 nivel AA: buen
  contraste, navegable con teclado, mensajes de error comprensibles.
- Diseñado primero para celular y luego para pantallas grandes;
  verificado en pantallas de 360 px.
- Si un libro no tiene imagen de portada, el sistema genera una con el
  título — nunca un recuadro vacío.

## 11. Infraestructura

### Desarrollo (hoy) `[sección técnica]`

| Capa | Valor |
|---|---|
| Estado del código | en desarrollo local; existe también una versión pública sin datos de servidores |
| Motor (backend) | Java 17 / Spring Boot 3.5 |
| Sitio (frontend) | Angular 22 — liviano (~100 kB), carga rápido en celular |
| Base de datos | PostgreSQL — persistente, 26 títulos cargados |
| Pruebas automáticas | 21 del motor + 37 del sitio, todas en verde |

### Piloto / producción (propuesta)

- **Un servidor Linux institucional** (máquina virtual, a solicitar a
  DTI). La Propuesta Editorial contempla «infraestructura tecnológica»
  dentro de los 20 millones del aporte institucional; este sería su
  destino. *Detalle técnico:* Ubuntu LTS + nginx + systemd + PostgreSQL;
  Docker opcional.
- Dirección web propuesta: `publicaciones.uoh.cl` u otro subdominio —
  *decisión institucional*. El servidor web actual (SEXTOPLANO) podría
  servir la parte visible, pero el motor de la plataforma necesita Linux.
- Respaldos diarios de base de datos y archivos, con copia fuera del
  servidor. La restauración se ensaya, no se da por hecha.
- Monitoreo: registro de actividad, chequeo automático de las
  conexiones con Koha y el servidor de libros, y alerta si una
  sincronización queda pendiente demasiado tiempo.
- Conexión cifrada (HTTPS) con el certificado institucional existente.

## 12. Seguridad

En términos generales: sesiones protegidas, permisos verificados en el
servidor (no solo en pantalla), archivos validados antes de aceptarlos,
acciones destructivas confirmadas, y un registro de eventos que no se
puede borrar ni editar. Las credenciales de conexión a otros sistemas
nunca van en el código.

*Detalle técnico:* sesiones httpOnly; CSRF por cookie; validación de
archivos por firma de bytes (ya implementada); roles en servidor;
credenciales por entorno; auditoría append-only; controles negativos
probados (borrador → 404 público, PDF falso → 400, sin sesión → 401).

### 12.1 Identidad y acceso a la lectura

La iniciativa habla de «libro público», pero el material digitalizado
se publica bajo **«uso académico (Ley 17.336)»** — la lectura en línea
y la descarga **deben restringirse a la comunidad universitaria**, del
mismo modo que el visor FlippingBook actual deshabilita descargas.

Modelo de acceso propuesto por obra (`Acceso`):

| Nivel | Quién ve | Caso de uso |
|---|---|---|
| `PUBLICO` | cualquiera | novedades de la Editorial, material propio UOH, obras libres |
| `UOH_AUTENTICADO` | cuenta institucional | libros digitalizados con derechos de terceros («uso académico») |
| `EMBARGO` | nadie hasta fecha X | tesis/obra con embargo; luego pasa a otro nivel |

¿Cómo se identifica un lector institucional? — **decisión pendiente,
con 3 caminos**:

1. **Con su cuenta Google UOH** (`@uoh.cl`): la UOH ya administra esas
   cuentas — no hay claves nuevas que gestionar y el acceso se cierra
   solo cuando la persona egresa. Es la opción natural si DTI lo aprueba.
2. **Con su cuenta de la Biblioteca (Koha)**: reutiliza a quienes ya
   están registrados como socios.
3. **Con cuentas propias de la plataforma**, creadas y aprobadas por la
   institución — más control, pero más trabajo manual de altas y bajas.

La elección afecta **dos cosas distintas**: quién puede *leer* (lector
institucional) y quién puede *operar* el panel (personal de Biblioteca y
Editorial, que hoy usa cuentas propias). Pueden coexistir: cuenta Google
para lectores, cuentas propias para el personal.

En todos los casos la restricción se aplica en el servidor, no solo en
pantalla; y quien intenta leer una obra restringida sin identificarse
ve la ficha y una invitación a iniciar sesión, no un error.

## 13. Modelo de negocio y gobernanza del código

### Dos productos, una plataforma

`[DECISIÓN DE DISEÑO — 2026-10-27]` La plataforma aloja **dos productos
distintos** que comparten la misma base técnica, pero no son un solo
catálogo con etiquetas:

| Producto | Qué es | Equivalente conocido | Cómo se ofrecería a terceros |
|---|---|---|---|
| **Editorial** | Sello con identidad propia: colecciones, proceso editorial (postulación → evaluación → publicación), cita bibliográfica, DOI (identificador permanente de cada obra) | OMP | plataforma para editoriales universitarias |
| **Biblioteca digital** | Portal de libros digitalizados: datos desde el catálogo de la Biblioteca (Koha), lectura en línea **restringida a la comunidad UOH** cuando los derechos lo exigen, enlace al buscador de la Biblioteca | Omeka u otro portal | portal de colección digitalizada conectado al catálogo de la biblioteca, con acceso por cuenta institucional |

- Sitio público: secciones separadas `/editorial` y `/biblioteca`, con
  un buscador global que abarca ambas.
- La organización de los libros sigue la estructura institucional, al
  igual que la propuesta de reorganización del servidor de libros: la
  carpeta de primer nivel es la **unidad de origen** (Editorial,
  Institutos, Escuelas…) y dentro de cada unidad puede haber
  subdivisiones. Para la Editorial esas subdivisiones son las
  **colecciones** de la Propuesta —la carpeta «Editorial» tendría una
  subcarpeta por colección—; la Biblioteca se ordena además por su
  ficha en Koha (ver decisión 8 del §17).
- La *procedencia* del libro (Editorial o Biblioteca) es la frontera:
  cada producto puede evolucionar sus propios estados, campos y permisos
  sin tocar al otro.
- Modelo comercial: licenciable **por módulo o completo**. Una
  biblioteca sin editorial tomaría solo el portal Biblioteca + conexión
  Koha; una editorial sin catálogo Koha, solo el módulo Editorial.

### Propuesta

| Aspecto | Modelo |
|---|---|
| Código | **Software libre con licencia AGPLv3** (el mismo espíritu que Koha). Cualquiera puede usarlo y mejorarlo, pero quien lo ofrezca como servicio debe publicar sus mejoras — evita que un tercero lo cierre y lo venda |
| Titularidad | Del desarrollador durante el desarrollo; el arreglo final de titularidad, licencia y derechos de uso institucional se fija por acuerdo escrito |
| Ingresos del desarrollador | Contrato a honorarios con la UOH por el desarrollo; después, **servicios** (implementación, migración, soporte, alojamiento, capacitación) a otras bibliotecas que usen Koha — la conexión con Koha es lo que lo diferencia |
| Independencia institucional | La UOH **no puede quedar dependiente de una persona**: código, documentación, manual de operación y accesos deben quedar en manos de la institución desde el piloto |
| Coexistencia | Compatible con que la UOH lo use gratis y el desarrollador lo ofrezca a terceros — con licencia dual si hiciera falta |

### Por qué AGPL y no una licencia más permisiva

Si el producto se presta como servicio a otras bibliotecas, AGPL obliga
a publicar las mejoras — protege al proyecto y a la reputación UOH. Si la
UOH prefiere máxima apertura (que cualquiera lo tome sin condiciones),
la alternativa es la licencia MIT; hay que decidirlo antes de la primera
publicación del código.

## 14. Roadmap

| Fase | Contenido | Salida verificable |
|---|---|---|
| **0 — Hecha** | Primera versión completa de punta a punta: catálogo, colecciones, ficha de libro, panel de libros y colecciones, validación de archivos, pruebas automáticas | un lector navega y un editor publica, de principio a fin |
| **1 — PMV (avanzada al 29-oct)** | Distinción Editorial/Biblioteca ✓; importación desde Koha ✓; identidad UOH completa ✓; base de datos persistente ✓; lector de PDF propio ✓; **demo: 12 libros reales cruzados entre Koha y el servidor de libros, con portada y PDF** ✓. Falta: estados del proceso y registro de auditoría formal | digitalizar y publicar un libro real a partir de su ficha Koha — **ya demostrado en modo lectura** |
| **2 — Escritura** | enlace al libro digital en la ficha Koha (campo MARC `856$u`); depósito en el servidor de libros; convocatoria y evaluación del comité; cosecha por otros repositorios (OAI-PMH); DOI | un libro publicado aparece enlazado en el catálogo de la Biblioteca |
| **3 — Piloto** | servidor institucional, dirección web, respaldos ensayados, manual de operación, capacitación a Biblioteca y Editorial | lo opera personal que no es desarrollador |
| **4 — Producción y transición** | transferencia de documentación, manual de operación y accesos; acuerdo de licencia firmado; acompañamiento en la transición | la UOH opera sin depender del desarrollador |

### Hitos frente al cronograma de la Editorial

El concurso abre en **abril de 2027** → el flujo de postulación debe
estar en piloto **antes de marzo de 2027**, o el plan B con OMP debe
estar listo. Las dos vías avanzan en paralelo hasta que una se cierre.

## 15. Riesgos y supuestos

| # | Riesgo / supuesto | Tipo | Mitigación |
|---|---|---|---|
| R1 | ~~Organización del servidor de libros desconocida~~ — **resuelto 28-oct**: una carpeta por libro, nombrada con el código de barras del ejemplar; lectura verificada | resuelto | la escritura sigue pendiente de autorización |
| R2 | Sin permiso para escribir en Koha | riesgo | sincronización manual asistida (la plataforma prepara el registro y el catalogador lo carga); preguntar a DTI en la reunión de inicio |
| R3 | Solapamiento con NubeUOH | riesgo | decidir con Cristóbal si la sucede, convive o migra, antes de fase 2 |
| R4 | Propiedad intelectual y licencia sin acuerdo escrito | riesgo | **no iniciar fase 2** sin documento firmado |
| R5 | Un solo desarrollador conoce el sistema | riesgo | documentación + incorporar a una segunda persona en fase 3 |
| R6 | Llega abril de 2027 con el flujo editorial incompleto | riesgo | OMP se mantiene como plan B; el concurso puede partir en OMP |
| S1 | Koha permite a la plataforma identificarse con una cuenta de servicio | supuesto | verificar con DTI en la reunión de inicio |
| S2 | ~~El servidor de libros enlaza por número de registro Koha~~ — **corregido 28-oct**: enlaza por código de barras del ejemplar | verificado | cadena confirmada: 72 de las 104 carpetas cruzadas |
| S3 | La UOH acepta una plataforma propia mantenida internamente | supuesto | validar con Bernardo en la reunión de inicio |
| R7 | Rearmar el PDF a partir de las páginas del servidor de libros puede chocar con los derechos de autor («uso académico», Ley 17.336 — el visor actual no permite descargar) | riesgo | lectura solo con cuenta institucional (§12.1) + aviso de uso; equivale a lo que hace el visor actual |

## 16. Criterios de éxito y promoción PMV → piloto

**Éxito del PMV** (todas):

1. Una bibliotecaria trae un registro desde Koha y publica un libro
   digitalizado **sin ayuda técnica**.
2. Un editor publica una novedad y su ficha pública muestra portada,
   descarga, cita y colección correctas.
3. El historial completo de cada libro (quién hizo qué y cuándo) se
   puede consultar desde el panel.
4. Pruebas automáticas en verde; un respaldo restaurado en un ensayo
   real.

**Señales para reevaluar** (si alguna se cumple, se replantea):

- Koha o el servidor de libros resultan inaccesibles por decisión
  institucional → el PMV se reduce a un portal editorial simple y se
  retoma OMP.
- Mantener las conexiones con otros sistemas cuesta más que hacerlo a
  mano → se documenta y se reevalúa.
- Sin acuerdo de propiedad intelectual → el desarrollo se detiene, con
  el trabajo documentado hasta ese punto.

## 17. Decisiones pendientes (para la reunión de inicio)

**Definiciones institucionales (jefatura):**

1. ¿Nombre oficial de la plataforma? (el nombre de trabajo «Editora» ya
   no cubre el alcance de Biblioteca)
2. ¿El servidor del piloto se financia con los 20 millones de
   «infraestructura tecnológica» de la Propuesta Editorial?
3. ¿Cuál será la dirección web definitiva?
4. ¿OMP se mantiene formalmente como plan B hasta abril de 2027?
5. **¿Cómo llegan los manuscritos del concurso?** Dos modelos posibles:
   el autor crea una cuenta y carga su obra en la plataforma (el editor
   solo revisa y visa), o las postulaciones llegan por correo y el
   editor las ingresa. La primera opción exige cuentas para autores
   externos en fase 2; la segunda exige más trabajo del editor. → la
   Editorial, con apoyo del equipo técnico.

**Definiciones de sistemas (Cristóbal / DTI):**

6. ¿Qué pasa con NubeUOH: la plataforma la sucede, conviven, o migra su
   contenido? ¿Absorbe los 104 libros FlippingBook del servidor de libros?
7. ¿Se autoriza a la plataforma a **escribir** en Koha y en el servidor
   de libros? Hoy todo es **solo lectura** por decisión expresa.
   Requiere una cuenta de servicio en Koha con permiso de edición.
8. ¿Las carpetas del servidor de libros se reorganizan por unidad
   (Editorial, Institutos, Escuelas)? — inquietud de Cristóbal. La
   plataforma seguiría el mismo modelo: carpeta raíz por unidad y, en
   el caso de la Editorial, una subcarpeta por colección (§13).
9. **¿Cómo se identifican los lectores institucionales?** — cuenta
   Google `@uoh.cl`, cuenta de la Biblioteca (Koha) o cuentas propias
   (§12.1). Define cómo se aplica la restricción de lectura que exigen
   los derechos de «uso académico».

*Observación aparte para Cristóbal:* la búsqueda del buscador público de
la Biblioteca devolvía resultados vacíos el 28-oct (las fichas sí
cargan); conviene revisar el índice.

## 18. Relación con OMP

OMP **no se descarta**: queda como referencia (su flujo editorial es el
modelo de proceso a imitar), como banco de pruebas del diseño UOH y como
**plan B para el concurso de abril de 2027**. Si el desarrollo propio
cierra, OMP puede retirarse o quedar para flujos que la plataforma aún
no cubra. La documentación de su línea sigue en `OMP/` padre — esta
subcarpeta es solo la línea del desarrollo propio.
