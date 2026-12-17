# Log — DSpace-CRIS (instalación para cliente externo)

Bitácora append-only. Tipos: HECHO / DECISIÓN / HIPÓTESIS / RIESGO / PENDIENTE.

Repo/código: `C:\Users\Niko\dspace-cris-lab` (clon `4Science/DSpace` @ `dspace-cris-2025.02.00`).
Stack: DSpace-CRIS 2025.02.00 + Docker Compose (backend, Angular, Postgres 15, Solr, Matomo opc.).
Fuente de conocimiento: `repositorios-digitales-uoh/DSPACE-CRIS/` (bitácora UOH).

## 2026-11-20 — Nace el proyecto

- **DECISIÓN** — Se crea el proyecto por encargo de un **contacto externo**:
  instalación y puesta en marcha de DSpace-CRIS. Es trabajo independiente de
  la línea UOH (donde el usuario es contraparte técnica del CRIS institucional,
  implementación a cargo de Francisco/UChile).
- **HECHO** — Pull del repo UOH: 226 commits nuevos (`b0f32f1`). La bitácora
  CRIS cubre 3 meses de lab: stack Docker verificado, cargas CSV, entidades,
  metadatos ANID, licencias Unpaywall, docs de servidor y tutoriales.
- **HECHO** — Lab local ya existe en este PC: `C:\Users\Niko\dspace-cris-lab`,
  clon oficial `4Science/DSpace` @ `dspace-cris-2025.02.00` (misma versión que
  el servidor UOH y que se documenta como estable), `.env` listo
  (`COMPOSE_PROJECT_NAME=dcris25`), Docker Desktop 28.5.1 + Compose v2.40.2
  operativos.
- **HECHO** — Receta de instalación destilada en `INSTALACION.md` desde la
  bitácora UOH (pasos + trampas reales encontradas allá).
- **RIESGO (frontera)** — El conocimiento técnico del lab UOH es reutilizable;
  los **datos y la configuración UOH no** (metadatos `uoh.*`, cargas
  institucionales, tema, credenciales). Para el cliente: seed propio o vacío.
- **RIESGO (operativo)** — Aprendido en la U: Docker Desktop en Windows cae
  (exit 255 → `wsl -t docker-desktop`) y los contenedores del compose oficial
  no traen restart policy. Para producción del cliente conviene servidor Linux
  + `restart: unless-stopped` o systemd (ver `propuesta-systemd-cris.md` en el
  repo UOH).
- **PENDIENTE** — Definir con el cliente: alcance real (¿solo instalar o
  también cargar datos/tema/capacitar?), servidor destino, dominio+HTTPS,
  plazos y precio. Sin eso el proyecto queda en `pipeline`.
- **PENDIENTE** — Ensayar levantamiento limpio end-to-end para cronometrar y
  documentar la instalación de cero (sirve como evidencia para el presupuesto).

## 2026-11-20 — Conocimiento reusable identificado (mapa)

Del repo UOH, lo que aplica directo a una instalación nueva:

- **Versionado**: `dspace-cris-2025.02.00` = esquema `9.0.2025.02.13`. Las 4
  imágenes son `4science/dspace-cris{,-cli,-solr,-angular}` en Docker Hub.
- **Receta base** (`INSTALACION.md`): compose up → migración automática →
  `create-administrator` → `initialize-entities` (2 XML).
- **Trampa crítica documentada**: sin `correction-relationship-types.xml`
  las cargas con workflow fallan (la primera carga UOH del 9-sep murió por
  eso) — el servicio de correcciones exige las 12 relaciones
  `isCorrectionOfItem`.
- **Operación**: `metadata-import -v -w` para CSV; volúmenes persisten
  (`pgdata`, `assetstore`, solr); admin por `docker-compose-cli.yml`.
- **Producción**: `docs/servidor/` del repo UOH tiene runbook de arranque,
  propuesta systemd, modelo de entornos git y monitoreo/watchdog — portables
  al servidor del cliente.
- **Metadatos**: `metadata-security.cfg` controla qué campos se ven en la
  vista completa de metadatos (mecanismo D8, lección aprendida el 19-nov).

## 2026-11-20 (2) — El encargo se convierte en producto

- **DECISIÓN (usuario)** — El objetivo no es solo cumplir este encargo: es
  un **producto de arranque rápido** alineado a estándares chilenos, para
  que encargos similares futuros tengan metodología de trabajo veloz.
- **HECHO** — `METODOLOGIA.md` escrita: 6 fases con checklist + entregable +
  gate (F0 levantamiento → F1 infra → F2 instalación → F3 config estándar
  CL → F4 datos → F5 verificación/entrega) + tabla de reuso acumulado
  (artefactos transferibles del lab UOH: transform CSV, Unpaywall, systemd,
  watchdog).
- **HECHO** — `ESTANDARES-CL.md` escrito desde la auditoría ANID verificada:
  el estándar chileno = OpenAIRE v4 + DC + OAI-PMH + COAR con 32 metadatos
  (6M/8MA/15R/3O); los 3 endpoints OAI que deben responder; matriz
  ANID→campo DSpace verificada; taxonomías chilenas OCDE/CNED/SIES;
  checklist de verificación por entrega.
- **HECHO** — MOC renombrado conceptualmente a «producto de arranque rápido».
- **HIPÓTESIS** — Si el próximo encargo trae fuente de datos similar
  (xlsx WoS/Scopus), el transform de la UOH se adapta en horas; el cuello
  real será siempre F0 (ver la fuente antes de prometer cumplimiento).

## 2026-11-20 (3) — Especificación de datos para el cliente

- **HECHO** — `DATOS-CLIENTE.md` escrito: documento enviable que define qué
  debe entregar la institución — universos (Publicaciones obligatorio;
  Personas/Unidades recomendado; Proyectos opcional pero desbloquea
  fundingReferences), formato contenedor (CSV UTF-8, multivalor `||`,
  fechas AAAA, DOI sin URL), spec por entidad con campo DSpace destino,
  6 reglas de calidad de aceptación, tabla mínimo-viable→ideal y protocolo
  canario de 20-50 filas.
- **HECHO** — Cada requisito justificado con la lección real del lab UOH:
  RUT como identificador (254/254 resueltas), `dc.title` en Persons (sin
  él el CERIF sale sin nombre), funding solo cosecha con entidad real,
  OCDE/CNED/SIES derivables (~80-94%), Unpaywall para licencias.
- **DECISIÓN** — Se marca explícito qué NO debe preparar el cliente
  (Journals, taxonomías, licencias CC, mapeo COAR) — ahorra trabajo del
  cliente y posiciona el valor agregado del servicio.
- **HECHO** — Regla de calidad del proyecto adoptada desde la UOH: "cero
  ambigüedad declarada = cero tolerancia a relleno" — los casos ambiguos
  se devuelven listados, nunca se adivinan.

## 2026-11-20 (4) — Kit publicado como repo propio

- **HECHO** — Repo satélite creado: `C:\Users\Niko\Desktop\Desarrollo\dspace-cris-kit`
  → `Nicolasmp92/dspace-cris-kit` (privado, creado vía API con credencial
  del credential manager). Contiene `docs/` con las 4 piezas del producto
  (METODOLOGIA, ESTANDARES-CL, INSTALACION, DATOS-CLIENTE) + README índice.
- **DECISIÓN** — Los docs del kit viven en **dos lugares**: la fuente de
  verdad editorial es el vault (`03_Proyectos/DSpace-CRIS/`); el repo es la
  copia distribuible. Al editar un doc del kit, sincronizar ambos.

## 2026-11-21 — Lab local levantado end-to-end

- **HECHO** — `dspace-cris-lab` corriendo completo: backend :8080 (200),
  OAI-PMH `request?verb=Identify` → 200, Solr :8983, **front Angular :4000**
  agregado al compose (imagen oficial `4science/dspace-cris-angular:2025.02.00`
  + `dspace.ui.url` descomentada). El compose oficial NO trae el front.
- **NOTA** — La imagen angular es dev-mode: compila el bundle al arrancar
  (~4 min primer boot). Existe variante `-dist` si se quiere arranque rápido.
- **ESTADO** — Instancia fresca vacía: falta `initialize-entities` + admin
  para ver datos CRIS.

## 2026-11-21 — Lab actualizado a 2025.02.01.02

- **HECHO** — Lab migrado de `2025.02.00` → `2025.02.01.02` (último patch
  estable, oct-2026). Backend construido desde source en el tag nuevo;
  solr `.01.02` desde Hub; angular en `.01.01` (Hub no publicó `.01.02`
  para angular). Verificado: backend/OAI/front todos 200. Flyway sin
  migraciones nuevas — hotfix puro.
- **DECISIÓN** — Kit fijado a `2025.02.01.02` como baseline; línea
  `2024.02.05.01` queda como opción conservadora para clientes que
  prioricen madurez.

## 2026-11-26 — Primer contacto con cliente (IPLACEX)

- **HECHO** — Paula Vega (IPLACEX) escribió por WhatsApp vía contacto de
  Bernardo; quiere conversar una implementación de DSpace-CRIS. Correo:
  `pvega@iplacex.cl`.
- **HECHO** — Reunión agendada: **martes 2026-12-01, 15:00** (ella ofreció
  martes después de 15:00 o jueves cualquier horario; quedó martes 15:00).
- **PENDIENTE** — Enviar el enlace de la reunión a `pvega@iplacex.cl`.
  Preferencia declarada: hacerlo desde correo de empresa, no el personal.
- **PENDIENTE** — Preparar para la reunión: alcance (instalación vs.
  instalación + datos + tema), dominio, servidor destino (propio/VPS/nube),
  volumen de datos inicial — `DATOS-CLIENTE.md` está listo para enviar.

## 2026-12-03 — Reunión con Paula Vega (IPLACEX)

- **HECHO** — Primera reunión con Paula Vega (SubDirectora de Biblioteca,
  encargada del Proyecto Repositorio IPLACEX). Acordado: nosotros generamos
  cotización formal en PDF — honorarios detallados + qué necesitamos + de
  qué se trata el trabajo.
- **HECHO** — Presupuesto cliente: pagan "millones" (CLP) pero Bernardo le
  indicó a Paula que eso es poco → el alcance debe estructurarse por fases:
  **mínimo viable para publicar YA** primero, expansión conversable después.
- **HECHO** — Alcance inicial pedido: publicar la producción del **CIIED** —
  partir por investigaciones y memorias/tesis. Front con imagen
  institucional IPLACEX sobre nuestro lab DSpace-CRIS; estructura mock
  basada en el análisis de producción (`CLIENTE-IPLACEX.md`) — removible/
  adaptable.
- **DECISIÓN** — Desarrollo parcial primero: levantar el lab IPLACEX y
  mostrar el front antes de profundizar en backend/datos reales.
- **PENDIENTE** — Entrega de cotización: para enero (2027), con calma.
  Borrador PDF + lab levantado son los entregables de esta fase.
- **HECHO** — Borrador de cotización generado: `02_Outputs/DSpace-CRIS/cotizacion-iplacex.pdf`
  (+ fuente HTML editable). Fase 1 mínimo viable $4.8M, Fase 2 datos/gobierno $2.4M,
  Fase 3 producción $1.6M, soporte opcional $350k/mes — valores de referencia a ajustar
  antes del envío.

## 2026-12-03 (tarde)

- **HECHO** — Cotización reestructurada a 3 tiers según directriz: Tier 1 **MVP $3,8M**
  (calza presupuesto base del cliente), Tier 2 datos/gobierno $2,0M, Tier 3 producción
  $1,2M → **total $7,0M** + soporte $350k/mes. "Mínimo viable" renombrado a **MVP**.
  Contenidos ajustados con contexto real del repo UOH (pipelines SAF/REST,
  desambiguación ORCID/RUT, OAI-PMH, tema propio). PDF regenerado.
- **HECHO** — Pull `repositorios-digitales-uoh`: último estado CRIS —
  frontend UOH ya en producción + BD lab clonada a prod + auditoría neural;
  docs nuevos de métodos de poblamiento y desambiguación por entidad.
- **HECHO** — Repo `dspace-cris-iplacex` creado y pusheado
  (`Nicolasmp92/dspace-cris-iplacex`, privado): compose todo-en-uno con
  imágenes 4science publicadas, `docker-compose-cli.yml`, override
  `docker-compose.vps.yml` (Traefik/Dokploy, `demo-iplacex` + `api-demo-iplacex`),
  tema `iplacex` montado por volumen (logo oficial, paleta navy/naranjo,
  header propio), `default-app-config.ts` con tema registrado,
  `scripts/mock-estructura.sh` (REST: CIIED / memorias-tesis / producción científica).
- **DECISIÓN** — Repo thin (sin vendor del source DSpace): tema por bind-mount
  sobre imagen dev (live-reload) → mismo repo sirve para PC casa (Docker) y VPS.
  `.gitattributes` LF forzado para scripts bash.
- **PENDIENTE** — Levantar el lab: en PC casa (`docker compose up -d`, primer
  boot ~4 min) o directo en VPS con el override Traefik (requiere DNS +
  `TRAEFIK_NETWORK`). Este equipo no corre Docker (virtualización).
- **PENDIENTE** — Posterior al levantamiento: admin + `initialize-entities` (×2,
  obligatorio antes de carga con workflow) + `mock-estructura.sh`.
- **PENDIENTE** — Envío de cotización a Paula: para enero 2027, valores aún
  por confirmar (son referencia, ajustables).

## 2026-12-04 — Línea de producto + expediente IPLACEX

- **DECISIÓN** — DSpace-CRIS queda formalizado como **línea de producto**: la raíz conserva conocimiento general reusable (`METODOLOGIA`, `ESTANDARES-CL`, `INSTALACION`, `DATOS-CLIENTE`, kit) y las instancias/clientes activos viven bajo `clientes/<Cliente>/`. IPLACEX es el primer piloto.
- **HECHO** — Expediente `clientes/IPLACEX/` creado con `MOC - IPLACEX.md`, `log.md`, `registro_actividades.md`, `CLIENTE-IPLACEX.md`, `insumos/README.md` y `entregas/cotizacion/`. La historia previa no se reescribe; queda referenciada desde el nuevo expediente.
- **HECHO** — Cotización reubicada según flujo híbrido: fuente editable en `clientes/IPLACEX/entregas/cotizacion/cotizacion-iplacex.html`; snapshot entregable en `02_Outputs/DSpace-CRIS/IPLACEX/2026-12-03-cotizacion/`.
- **DECISIÓN** — `repositorios-digitales-uoh/DSPACE-CRIS` queda declarado como fuente técnica estratégica para IPLACEX y `dspace-cris-kit`. Se documenta en `FUENTE-UOH.md` con frontera dura: métodos/runbooks/patrones sí; datos UOH, configuración institucional, credenciales ni tema UOH no.
- **HECHO** — Rutas corregidas al equipo actual (`C:\Users\ferlu\...`) en el MOC; pendiente retroalimentar `dspace-cris-kit` con lo genérico una vez que IPLACEX verifique compose/scripts/tema/runbooks.

## 2026-12-06 — Lab IPLACEX mock operativo en PC casa

- **HECHO** — Repo `dspace-cris-iplacex` clonado y stack completo arriba
  (`.01.02`, 4 contenedores). DB_PORT movido a 5433 (Postgres nativo local
  ocupa 5432). Admin `admin@namp.cl` / `Iplacex.2026` creado,
  `initialize-entities` ×2, estructura mock creada vía REST: ROOT + CIIED /
  Memorias y Tesis / Producción Científica + 6 colecciones, indexado Solr.
  Front :4000 con tema iplacex sirviendo.
- **FIX** — `mock-estructura.sh` tenía 5 bugs que lo dejaban caer en esta
  versión/SO (`086cbc1` pusheado):
  Basic auth → form params (2025.02 da 401 con -u); Bearer mal extraído
  (awk $2 agarraba la palabra "Bearer"); grep -P → sed (locale Git Bash);
  UTF-8 crudo en -d da 422 → json.dumps escapa a \uXXXX; 'name' solo no
  puebla dc.title → metadata explícita; search/byName no existe →
  idempotencia por listado.
- **DECISIÓN** — `user.agreement.enabled=false` en el compose: el EULA de
  primer login bloquea TODAS las escrituras REST (403) — para un demo se
  desactiva; en producción se acepta una vez vía UI.
- **TRAMPA** — `POST /core/communities` con `{"name":"X"}` crea comunidad
  SIN TÍTULO (name vacío) — hay que mandar `metadata.dc.title`.

## 2026-12-06 (tarde) — Re-descubrimiento: la bitácora UOH ya tenía las soluciones

- **HALLAZGO** — `DSPACE-CRIS/scripts/` del repo UOH resolvía de antemano
  los bugs que costaron el mock IPLACEX: `crear_estructura_lab.sh` ya usa
  login form-params + `metadata.dc.title` + `awk $3` para el Bearer;
  `crear_relaciones_person_orgunit.py` trae la clase `Api` canónica
  (cookies+XSRF+Bearer+uri-list, dry-run/--apply/--prod). Lo que UOH no
  vivió: UTF-8 crudo 422 es un problema de **Windows Git Bash** (ellos
  corrieron en Linux) y el EULA block (su lab corría .00).
- **METODOLOGÍA** — `docs/carga/metodos-poblamiento-lab.md`: Método A =
  SAF+SQL masivo con desambiguación offline; Método B = REST por objeto.
  `plan-carga-unica.md` = pipeline de 10 pasos. Directamente aplicable a
  IPLACEX Fase 2 (datos).
- **LECCIÓN** — antes de escribir tooling CRIS nuevo, revisar
  `repositorios-digitales-uoh/DSPACE-CRIS/scripts/` + `docs/carga/` —
  el know-how ya está curado ahí.

## 2026-12-06 — Branding real IPLACEX aplicado al mock

- **SCRAPE** — media kit extraído de iplacex.cl: paleta oficial completa
  (navy `#060631`, índigo `#2B2964`/`#3B3974`, link `#3693E8`, naranjo CTA
  `#FF6900`, +8 colores por escuela), Montserrat variable, logo blanco/color,
  favicon, banner hero real → documentado en `BRANDING-IPLACEX.md`.
- **TEMA** — assets reales en el tema `iplacex`; hero nuevo (`HomeNewsComponent`
  themed) con banner + CTA; fix logo path `assets/iplacex/…` y separación
  `.ds-menu-item` (defecto upstream). Verificado Playwright: header_bg
  `rgb(6,6,49)` = navy exacto.
- **SKILLS** — instaladas en `.devin/skills/`: `webapp-testing` +
  `skill-creator` (desde store `00_Reglas_y_Estandares/skills/`) y
  `frontend-design`, `brand-guidelines`, `theme-factory`, `canvas-design`
  (desde `anthropics/skills`, Tier 2 del doc Top-Skills).
- Repo `dspace-cris-iplacex` → `012f36c`.

## 2026-12-06 (2) — Navbar estilo UOH con enlaces nativos CRIS

- **PATRÓN** — copiada del theme UOH (`DSPACE7/theme-uoh/`): wrapper fijo,
  transparente sobre hero en home → vidrio blanco al scroll
  (`body.is-home-page`/`.scrolled` vía HostListener+Router), logo dual
  color/blanco con swap por opacity, menú centrado con píldora+subrayado.
- **ADAPTADO** — enlaces = rutas nativas CRIS (community-list,
  explore/researchoutputs, fundings_and_projects, researcherprofiles,
  statistics); `ds-navbar` oculto ≥lg (sus links viven en el menú), en
  mobile sigue siendo el menú del hamburger; paleta IPLACEX.
- **LOGO COLOR** — no existe versión color oficial en wp-content (el
  `logo.svg` publicado es variante lavada); derivado del blanco oficial
  `fill="white"`→`#060631`.
- Verificado Playwright: 5 links, `ipla-active` por ruta, glass+swap logo.
- Repo `dspace-cris-iplacex` → `52e7dc2`.

## 2026-12-06 (3) — Footer institucional replicado de iplacex.cl

- **SCRAPE** — footer real: banda marca (logo+4 redes oficiales) +
  acreditaciones CNA-2030/DEAC (SVG blancos sobre navy — NO van con
  píldora blanca, son para fondo oscuro) + 4 columnas con URLs reales
  (portal docentes dara.iplacex.cl, validación certificados, pagos toku,
  egresados, sedes, tel 600 006 1200).
- **TEMA** — `FooterComponent` themed eager: banda + columnas (Repositorio
  con rutas nativas + enlaces institucionales + servicios + contacto) +
  barra legal nativa conservada (cookie/privacy/EULA son funcionales).
- Repo `dspace-cris-iplacex` → `f1c3586`.

## 2026-12-11 — Lab IPLACEX re-inicializado en PC casa

- **HECHO** — Pull `dspace-cris-iplacex` (10 commits: deploy/backup VPS) y
  stack completo arriba tras `docker compose pull` + `up -d`. Volúmenes
  persistían (admin, estructura mock, 6 colecciones) pero faltaban las
  entidades CRIS: `entity_type=1`, `relationship_type=0`.
- **FIX** — `initialize-entities` x2 ejecutados (sale silencioso, exit 0,
  sin log en `/dspace/log`); verificación receta UOH OK:
  `entity_type=13`, `relationship_type=22`. Mock ya existía — script no
  re-ejecutado (idempotente de todas formas).
- **VERIFICADO** — API :8080 responde DSpace 9.2 / cris-2025.02.01.02;
  Solr 8 cores; front :4000 "Compiled successfully" con
  `iplacex-theme.css` sirviendo. DB publicada en :5433 (5433 no 5432 por
  Postgres nativo local).

## 2026-12-11 (2) — Navbar+hero al patrón iplacex.cl (híbrido confirmado)

- **DECISIÓN** — Criterio confirmado con usuario: chrome iplacex.cl + búsqueda
  flotante en hero (queda), menú = 5 rutas CRIS actuales sin dropdowns.
- **HECHO** — Rediseño aplicado en `dspace-cris-iplacex` (`64e5872`):
  topbar navy (4 redes oficiales + Cursos Gratuitos/Blog/Pagos Online/
  Estudiantes/Titulados con URLs reales scrapeadas) + navbar navy sólido
  permanente (se elimina vidrio/transparente UOH y swap de logo — siempre
  blanco), menú con activo en píldora índigo `#3B3974` (patrón "Admisión"),
  hero sobrio (titular 2.85rem/700, CTA índigo `#2B2964`), búsqueda
  flotante intacta.
- **FIX** — Barra legal del footer desbordaba a 390px (ul sin wrap →
  519px); `flex-wrap` aplicado → scrollW 390=390. Desborde preexistente.
- **SKILL** — Instalada `impeccable` (pbakaus) en `.devin/skills/`:
  evaluada vs frontend-design/ui-ux-pro-max/XIAS — ganadora por
  critique/polish + detector mecánico de 59 reglas. PRODUCT.md creado en
  el repo. Detector: solo falso positivo Montserrat (fuente oficial).
- Verificado Playwright: home 1440/390, interior con activo, scroll navy.

## 2026-12-12 — Modelo CRIS: comunidades por unidad organizacional (Rama B)

- **ANÁLISIS** — exploracion-analisis CONDENSADO, 3 ramas ToT. Evidencia:
  patron UOH probado (`estructura-organizacional-uoh.md`), 9 escuelas +
  Programa de Formacion General (BRANDING), CIIED = Centro de
  Investigacion e Innovacion en Educacion a Distancia.
- **DECISIÓN** — Rama B: mutar a comunidades por unidad organizacional +
  comunidad transversal "Estructura Institucional" con colecciones de
  entidades CRIS tipadas. NO adoptado: colecciones por carrera (~70,
  exceso — escala dentro de cada escuela), eje documental puro (solo
  colecciones por tipo + facetas), colecciones extra por escuela sin
  volumen real.
- **HECHO** — `mock-estructura.sh` reescrito y ejecutado (`6aaac0e`):
  CIIED renombrado al nombre oficial; 10 subcomunidades bajo Escuelas;
  20 colecciones, todas con `dspace.entity.type` (Publication, Person,
  OrgUnit, Project, Funding, Journal). Comunidades obsoletas por tipo de
  documento eliminadas con sus colecciones huerfanas.
- **APRENDIZAJE** — PATCH de renombre de comunidad falla en silencio en
  DSpace 9.2 REST → usar patron crear+borrar. Errores "Malformed URL" en
  curl tras DELETE del padre son inofensivos (borrado en cascada).
  Loops con `for ... in $(curl)` necesitan `tr -d '\r'` en Windows.
- **VERIFICADO** — Jerarquia via REST: ROOT → CIIED, Escuelas,
  Estructura Institucional, Postgrado (4 subcomunidades). Solr
  reindexado (`index-discovery -b`). /community-list expande y muestra
  las 4 comunidades nivel-2 en UI.

## 2026-12-12 — Entidades CRIS de muestra + acabado IPLACEX en entidad

- **HECHO** — 16 entidades importadas via metadata-import CSV
  (`input/muestra_cris.csv` generado por `scripts/datos/gen_csv_muestra.py`):
  Persons, OrgUnits, Projects, Publications (incl. tesis), Funding, Journal,
  JournalVolume, JournalIssue. 19 relaciones creadas via REST
  (`scripts/datos/paso2_relaciones.py` + `api_iplacex.py`).
  Colecciones JournalVolume `123456789/53` y JournalIssue `123456789/54`
  creadas (POST `name` no persiste → PATCH `dc.title`). Commit `48f4f71`.
- **APRENDIZAJE** — Colision beans `metadata-import` (documentada UOH):
  bean REST sin `-e` gana → `UnrecognizedOptionException`. Fix: scripts.xml
  extraido de la imagen, beans repuntados a clases CLI
  (`MetadataImportCliScriptConfiguration`/`MetadataExportCliScriptConfiguration`
  — `MetadataExportCLI` NO existe), montado en docker-compose-cli.yml.
  `byId` de relationshipType no existe → usar `byLabel?label=`.
  Tipos: 1=isAuthorOfPublication, 4=isProjectOfPerson, 5=isOrgUnitOfPerson,
  6=isOrgUnitOfProject, 7=isVolumeOfJournal, 8=isIssueOfJournalVolume,
  10=isPublicationOfJournalIssue. No existe isFundingOfProject (era custom UOH).
- **ISSUE CONOCIDO** — Panel "busqueda relacionada" en paginas de entidad
  (ds-tabbed-related-entities-search) devuelve 0: la UI consulta
  `configuration=default-relationships&f.isAuthorOfPublication=<uuid>` pero
  Solr nunca indexa el campo `isAuthorOfPublication` (los `relation.*` los
  escribe SolrServiceIndexRelationshipsPlugin con prefijo `relation.`; el
  matching metadata→searchFilter no corre sobre metadata virtual en esta
  version cris-2025.02). `default-relationships` tampoco existe en
  discovery.xml (cae a defaultConfiguration). Workaround aplicado: panel
  oculto via CSS tema; las relaciones se muestran completas en las tarjetas
  ds-related-items. Restaurar cuando se resuelva la indexacion upstream.
- **HECHO** — Acabado IPLACEX en paginas de entidad (`_global-styles.scss`):
  badges de tipo indigo #2B2964 (celeste bg-info sin contraste), encabezados
  de seccion navy + marcador naranjo (patron iplacex.cl), titulo navy.
  Fix navbar: ds-navbar nativo expande en 768-991px con secciones pegadas →
  gap/padding sin wrap (header fijo). Verificado con capturas en 819px.

## 2026-12-12 — Hero redistribuido + imagen generada + media kit ANID

- **HECHO** — Hero agrandado 560→680px con kicker "CIENCIA ABIERTA -
  INVESTIGACION APLICADA" (naranjo, uppercase). Titulo despegado del
  logo (padding-top 8.5→11.5rem) — fix armonia visual reportada.
  Mobile: 520→580px. Commit `98090a8`.
- **HECHO** — Nueva `hero-banner.webp` generada por
  `scripts/gen_hero_image.py` (PIL, seed fija, reproducible):
  constelacion de nodos+aristas = metafora modelo CRIS/ciencia abierta,
  paleta oficial, cluster anclado a la derecha (`right center / cover`).
  Reemplaza la ilustracion isometrica de iplacex.cl.
- **HECHO** — Media kit ANID Ciencia Abierta descargado a
  `98_Assets/mediakit-anid-ciencia-abierta/` (11 assets): logo ANID
  Acceso Abierto SVG/PNG gris/blanco + nodos infraestructura nacional
  (Repositorio, SciELO, BEIC, DataCiencia, PDI, Espacio Ciencia).
  Fuente: acceso-abierto.anid.cl/mediakit (requiere UA de navegador,
  403 por defecto).
- **VERIFICADO** — 1440/390 sin overflow; distribucion del hero
  armónica; busqueda flotante intacta.

## 2026-12-13 — Ajustes mobile-first (hero + login)

- **HECHO** — Hero <768px: contenido centrado + CTA en bloque
  full-width (tap-target 3.2rem). Commit `19a3c6a`.
- **HECHO** — Login <768px: pildora → icono circular user-circle junto
  a la hamburguesa. NOTA: no era a proposito — es default upstream; el
  menu hamburguesa (ds-navbar) solo incluye ds-user-menu autenticado,
  sin login para anonimos, asi que ocultar la pildora habria dejado
  sin acceso. Icono = compromiso limpio; moverlo DENTRO del menu
  requeriria themed navbar component (queda como opcion futura).
- **REFERENCIA** — iplacex.cl mobile 390px: solo logo+hamburguesa,
  hero texto IZQUIERDA + CTA compacto (no block). Elegimos centrado+
  bloque por pedido del cliente.
- **VERIFICADO** — 390px: sin overflow, hamburguesa abre menu navy,
  icono login funcional.


## 2026-12-16 — Demo VPS: estructura/datos CRIS aplicados; deploy social/i18n en curso

- **HECHO** — `mock-estructura.sh` ejecutado por primera vez contra el VPS demo real con el modelo por unidad organizacional: 15 comunidades y 22 colecciones tipadas. La estructura anterior de 4 comunidades/6 colecciones vacías fue reemplazada.
- **HECHO** — 16 entidades importadas con `metadata-import` y 19 relaciones creadas vía REST. Verificación discovery: total 16 objetos; `researchoutputs=5`, `project_funding=3`, `person=2`, `orgunit=3`, `journal=1`. Conteos por label suman 19 relaciones.
- **HECHO** — Scripts de datos endurecidos en `8dc4f15`: handles/UUID resueltos dinámicamente, credenciales salen a variables de entorno y colecciones JournalVolume/JournalIssue corrigen `dc.title`.
- **INCIDENTE** — Run #14 falló porque los scripts de datos copiados manualmente ensuciaron la copia server-side antes del paso remoto; la guarda anti-sobrescritura funcionó. Se preservaron en `/tmp`, se limpió el repo VPS y se ejecutó deploy manual del artefacto, validando `e4c8172` en producción demo.
- **HECHO** — Diseño social/i18n commit `ebd20f6`: redes del topbar en círculos con borde naranjo y hover naranjo; catálogo español CRIS/cookies parcheado durante build. Run #15 seguía en curso al registrar esta entrada; no declarar publicado hasta cierre verde y verificación pública.
- **VERIFICADO** — Mobile 390 px sin overflow tras `e4c8172`; home con contador `publications=5`, aunque aún mostraba claves crudas antes del nuevo build. Preview desktop inyectado validó círculos sociales de 27,5 px con borde naranjo institucional.


## 2026-12-16 — Demo IPLACEX: redes sociales/i18n publicados y verificados

- **HECHO** — Run #18 completado verde en 13m24s para `16113dd`. VPS verificado en repo `16113dd` y dist `16113dd41674acb85cfe2ac19beeab2194772dca`; UI/API públicas responden 200 y `iplacexlab-angular` quedó recreado.
- **INCIDENTES** — Run #15 falló primero por timeout SSH transitorio; su reintento se canceló al detectar cobertura i18n incompleta. Run #16 fue un falso verde de 23s: actualizó repo VPS pero reutilizó dist viejo porque la detección solo miraba `frontend/`. Run #17 se canceló temprano para completar claves. Corrección `444f2c2`: `scripts/patch-i18n-es.cjs`, `scripts/build-angular-iplacex.sh` y el propio workflow ahora fuerzan rebuild.
- **VERIFICADO** — CDP mobile 390 px sobre producción: `inner/doc/body=390`, `overflowX=0`, cero offenders y `rawKeys=[]`. Texto visible ya en español: navegación CRIS, contadores y propósitos de cookies.
- **VERIFICADO** — Redes sociales del topbar con estilo aplicado: 27,52×27,52 px, `border-radius:999px`, borde `rgba(255,105,0,.82)` y fondo naranjo translúcido; captura desktop confirma círculos visibles. Discovery sigue con 16 objetos.
- **HECHO** — `ROADMAP-DEPLOY-VPS.md` actualizado: Docker ya está operativo en NIKO-NOTE/ASUS TUF (server 29.9.2); queda superada la restricción anterior, sin cambiar la regla de no compilar Angular en el VPS.
- **CONTINUIDAD** — Demo publicada en `16113dd`. Siguiente paso opcional de diseño: revisar ancho/ritmo del banner de cookies en desktop. Backlog operativo vigente: rollback probado, SMTP, rotación admin y copia externa de backups.
