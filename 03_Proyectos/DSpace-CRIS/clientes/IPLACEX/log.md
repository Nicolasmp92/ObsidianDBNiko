# Log — IPLACEX (instancia DSpace-CRIS)

Bitácora append-only. Tipos: HECHO / DECISIÓN / HIPÓTESIS / RIESGO / PENDIENTE.

La historia anterior al 2026-12-04 queda en `../../log.md` de DSpace-CRIS:
primer contacto, reunión con Paula, cotización inicial y publicación del repo.
No se reescribe esa bitácora; este expediente parte como continuación.

## 2026-12-04 — Expediente IPLACEX creado

- **DECISIÓN** — IPLACEX queda organizado como instancia/cliente dentro de la
  línea de producto DSpace-CRIS. La raíz `03_Proyectos/DSpace-CRIS/` conserva
  el conocimiento general; esta carpeta conserva relación comercial, alcance,
  insumos, entregas y operación específica.
- **HECHO** — `CLIENTE-IPLACEX.md` movido desde la raíz del proyecto a esta
  carpeta. Cotización reubicada: fuente editable en
  `entregas/cotizacion/cotizacion-iplacex.html`; snapshot entregable en
  `02_Outputs/DSpace-CRIS/IPLACEX/2026-12-03-cotizacion/`.
- **DECISIÓN** — El CRIS UOH queda declarado como fuente técnica reusable para
  implementación y para alimentar `dspace-cris-kit`, bajo frontera estricta:
  patrones/runbooks/métodos sí; datos, configuración institucional, credenciales
  ni tema UOH no.
- **PENDIENTE** — Levantar el lab IPLACEX: `docker compose up -d` en PC casa o
  VPS, admin, `initialize-entities` ×2 y `scripts/mock-estructura.sh`.
- **PENDIENTE** — Confirmar valores de cotización antes de enviar a Paula
  (borrador: MVP $3,8M / datos $2,0M / producción $1,2M = $7,0M).
- **HECHO** — Reglas del vault actualizadas para sostener esta estructura: `insumos/` y `entregas/` dentro de proyectos solo con contenido real; `02_Outputs/` queda como snapshot congelado/final. Convenciones, `estructura.md` y `GEMINI.md` sincronizados.

## 2026-12-04 — Auditoría estática, contrato mock e incidente Docker

- **RIESGO** — NIKO-NOTE no debe ejecutar Docker ni habilitar virtualización: el equipo ya se ha inestabilizado varias veces por WSL2/Hyper-V. En este equipo queda permitida solo edición/auditoría; el lab debe levantarse en VPS u otro equipo validado.
- **HECHO** — Un intento de instalación local de Docker Desktop habilitó `Microsoft-Hyper-V`, `Microsoft-Windows-Subsystem-Linux` y `VirtualMachinePlatform`. Se contuvo la instalación y se ejecutó rollback limpio: Docker Desktop desinstalado y las tres características deshabilitadas con DISM (`exit=3010`, requiere reinicio). Evidencia local: `C:\Users\ferlu\docker-rollback-iplacex.log`.
- **PENDIENTE** — Después del próximo reinicio controlado de NIKO-NOTE, verificar que Hyper-V/WSL/VirtualMachinePlatform quedaron efectivamente deshabilitados y que Windows arranca estable.
- **HECHO** — Auditoría estática del repo `dspace-cris-iplacex` convertida en commit local `762da13` (`main` queda `ahead 1`, sin push): puertos locales limitados a `127.0.0.1`, override VPS con `!reset` y Compose v2.24+, SSR interno por `rest.ssrBaseUrl=http://dspace:8080/server`, `ui.host` tratado como bind interno, variables admin alineadas y rutas absolutas para `initialize-entities`.
- **HECHO** — `scripts/mock-estructura.sh` quedó validado contra una API REST DSpace simulada en Python: login CSRF correcto, creación UTF-8 correcta y dos ejecuciones consecutivas `rc=0`; resultado estable: 4 comunidades y 6 colecciones, sin duplicados en la segunda pasada. Esta prueba verifica contrato/idempotencia, no reemplaza la prueba real contra DSpace.
- **PENDIENTE** — Siguiente paso técnico real: levantar en VPS/equipo validado, crear admin, ejecutar `initialize-entities` ×2, verificar `entity_type=13` y `relationship_type=22`, correr `scripts/mock-estructura.sh`, revisar UI/tema y recién después promover aprendizaje genérico al `dspace-cris-kit`.

## 2026-12-09 — Actualización GitHub, integración y arranque seguro en NIKO-NOTE

- **HECHO** — Vault actualizado desde `origin/main` (6 commits entrantes) mediante rebase con autostash. Conflictos de bitácoras resueltos conservando ambas líneas en orden cronológico: `DSpace-CRIS/log.md` (expediente 2026-12-04 antes de hitos 2026-12-06) y `Frunexis/log.md` (rescate monfrut 2026-12-04 antes de mantenedor 2026-12-06). El vault queda `main ahead 2` por commits locales ya existentes; sin push.
- **HECHO** — Repo `dspace-cris-iplacex` actualizado con 5 commits remotos (`086cbc1`→`f1c3586`) y rebase del endurecimiento local como `d2181ba` (`main ahead 1`, sin push). En `scripts/mock-estructura.sh` se conservaron las correcciones validadas en lab real (login form-params, metadatos `dc.title`, idempotencia por listado) y se integró el endurecimiento local (Python portable, parseo XSRF sin `grep -P`, errores POST explícitos y UUID por variable `MK_UUID`).
- **HECHO** — Inicialización local segura limitada a edición/configuración: `.env` creado desde `.env.example`, ignorado por git; `bash -n scripts/mock-estructura.sh` OK. Docker no está disponible en NIKO-NOTE y sigue prohibido instalarlo/ejecutarlo aquí, por lo que no se corrió `docker compose up` ni `initialize-entities`.
- **RIESGO/CONCURRENCIA** — `entregas/cotizacion/cotizacion-iplacex.html` apareció modificado sin commit durante la sincronización (versión R1 con soporte anual); se dejó intacto por ser trabajo local no verificado.
- **PENDIENTE** — Validar el script fusionado contra el lab real en PC casa/VPS, decidir push de `d2181ba`, y solo después promover aprendizaje genérico al `dspace-cris-kit`.

## 2026-12-09 — Cotización R1 con soporte anual

- **HECHO** — A solicitud de Paula/Paulina (encargada IPLACEX), la cotización fue regenerada incorporando soporte por 1 año: 12 meses × $350.000 = **$4.200.000**. El presupuesto queda descompuesto como implementación tiers 1–3 **$7.000.000** + soporte primer año **$4.200.000** = **total primer año $11.200.000**.
- **HECHO** — Fuente editable actualizada en `entregas/cotizacion/cotizacion-iplacex.html`; snapshot nuevo generado en `02_Outputs/DSpace-CRIS/IPLACEX/2026-12-09-cotizacion-soporte-anual/` con HTML + PDF. No se sobrescribió el snapshot 2026-12-03.
- **HECHO** — PDF verificado textual y visualmente: 3 páginas con cortes intencionales (alcance/tiers; honorarios/soporte; requisitos/condiciones). Cotización numerada `2026-003-R1`, fecha 9 de diciembre de 2026.
- **DECISIÓN** — El soporte anual se describe como continuidad operativa: atención de incidencias, monitoreo básico, verificación de respaldos, actualizaciones menores de seguridad y ajustes menores. Nuevos módulos, rediseños o cargas masivas adicionales quedan fuera y se cotizan aparte.
- **PENDIENTE** — Confirmar con el usuario si el nombre debe aparecer como Paula o Paulina, revisar valores finales y decidir si esta versión se envía formalmente a IPLACEX.

### 2026-12-09 — Validación del merge y corrección de idempotencia

- **HECHO** — Se reprodujo una falla lógica del script fusionado contra una API REST DSpace simulada con claves HAL según contrato: ambas ejecuciones terminaron `rc=0`, pero la segunda duplicó 3 subcomunidades y las 6 colecciones. Causa confirmada: `/core/communities/<uuid>/subcommunities` devuelve `_embedded.subcommunities`, mientras el script buscaba `_embedded.communities`.
- **HECHO** — Corrección acotada en `scripts/mock-estructura.sh`: al consultar subcomunidades se usa la clave HAL `subcommunities`; comunidades raíz siguen usando `communities`. Commit `566638d`.
- **HECHO** — Control posterior contra el mismo mock: dos ejecuciones consecutivas `rc=0`, estado estable 4 comunidades + 6 colecciones, y segunda pasada completamente idempotente (`ya existe` en todas las entradas). Esto valida contrato/idempotencia, no reemplaza la prueba real contra DSpace.

## 2026-12-09 — Cotización R2 con identidad institucional NAMP

- **HECHO** — `namp.cl` fue analizado como referencia de marca: base carbón `#0a0a0b`, dorado `#d4af37`, esmeralda `#10b981`, tipografía Inter, isotipo orbital N, halos ambientales, iconos lineales en tiles, índices ghost y cards con bordes finos.
- **DECISIÓN** — La cotización se rediseñó en formato impreso claro, usando una portada/hero oscura NAMP pero cuerpo blanco económico para impresión. Se preservaron montos y alcance: implementación $7.000.000 + soporte anual $4.200.000 = total primer año $11.200.000.
- **HECHO** — Fuente editable reescrita como versión `2026-003-R2` con logotipo orbital inline SVG, iconografía lineal propia, tiers con índices ghost, tabla de honorarios institucional, cobertura de soporte en tiles y footer de contacto NAMP. Snapshot nuevo: `02_Outputs/DSpace-CRIS/IPLACEX/2026-12-09-cotizacion-institucional/`.
- **HECHO** — PDF verificado: 3 páginas letter, cortes intencionales, texto extraíble, total visible y espacio tipográfico corregido en el titular `Repositorio institucional DSpace-CRIS`.
- **HECHO** — Nombre de contacto verificado públicamente: el portal de Biblioteca IPLACEX registra **Paula Vega Vega**, SubDirectora de Biblioteca; “Paulina” parece una confusión con otra autoridad del catálogo institucional.
- **PENDIENTE** — Revisión humana final de valores, nombre/contacto y aprobación para enviar la versión R2 a IPLACEX.

## 2026-12-09 — Roadmap de deploy VPS automatizado

- **DECISIÓN** — El deploy IPLACEX se orientará a VPS como destino final, usando GitHub Actions + SSH + `git bundle` + Docker Compose como mecanismo recomendado. Se descarta como vía principal el auto-deploy ciego de Dokploy; Dokploy/Traefik sigue aportando red, HTTPS y enrutamiento.
- **HECHO** — `ROADMAP-DEPLOY-VPS.md` creado con 9 fases: preparación repo, llave SSH dedicada, DNS/HTTPS, bootstrap VPS, inicialización CRIS real, automatización continua, operación/backup/monitoreo, rollback/seguridad y preparación comercial del demo.
- **HECHO** — Estado inicial verificado e incorporado al roadmap: VPS accesible con Docker/Compose y `dokploy-network`; DNS `demo-iplacex`/`api-demo-iplacex` aún inexistentes; repo local `main ahead 2` (`d2181ba`, `566638d`) pendiente de push; NIKO-NOTE solo edición/auditoría.
- **PENDIENTE** — Próximas acciones: push inicial, crear workflow `.github/workflows/deploy-vps.yml`, generar llave SSH dedicada y secrets GitHub, crear DNS en Cloudflare y bootstrap `/home/niko/iplacex-demo` con `.env` seguro.

## 2026-12-09 — Cotización R3: soporte rebajado a $200.000/mes

- **DECISIÓN** — El usuario evaluó que el soporte a $350.000/mes ($4,2M/año) era muy caro para el primer cliente; se rebajó a **$200.000/mes = $2.400.000/año**. Total primer año queda en **$9.400.000** (implementación $7.000.000 + soporte $2.400.000).
- **HECHO** — Fuente editable actualizada a versión `2026-003-R3` sin cambiar alcance ni cobertura del soporte. Snapshot nuevo: `02_Outputs/DSpace-CRIS/IPLACEX/2026-12-09-cotizacion-institucional-r3/`. Snapshots R1 (soporte anual) y R2 (institucional) conservados.
- **HECHO** — PDF R3 verificado: 3 páginas letter, extracción de texto confirma $9.400.000 (×3), $2.400.000, $200.000 mensuales; cero ocurrencias de valores antiguos.
- **PENDIENTE** — Revisión humana final y aprobación para enviar la versión R3 a IPLACEX.

## 2026-12-09 — Cotización R4: redistribución bajo $7M y terminología por etapas

- **DECISIÓN** — El usuario pidió no pasar de $7M totales el primer año, manteniendo el MVP con piso de $3,8M. Redistribución aplicada: Etapa 1 MVP $3.800.000 (sin cambio), Etapa 2 $1.600.000 (antes $2,0M), Etapa 3 $900.000 (antes $1,2M) → implementación $6.300.000. Soporte reestructurado: primeros 6 meses incluidos sin costo + meses 7–12 a $100.000/mes = $600.000. **Total primer año: $6.900.000**.
- **DECISIÓN** — Terminología comercial: "Tier" reemplazado por "Etapa" en todo el texto visible, por ser más comprensible para el cliente. Las clases CSS internas conservan el nombre (invisible para el lector).
- **HECHO** — Snapshot nuevo `02_Outputs/DSpace-CRIS/IPLACEX/2026-12-09-cotizacion-institucional-r4/` como versión `2026-003-R4`. PDF verificado: 3 páginas letter, extracción confirma todos los montos nuevos y cero residuos de versiones anteriores. Snapshots R1–R3 conservados.
- **HECHO** — El modelo deja valor de referencia de soporte en $100k/mes sin regalarlo: los 6 meses incluidos se presentan como beneficio de lanzamiento, no como precio.
- **PENDIENTE** — Revisión humana final y aprobación para enviar la versión R4 a IPLACEX.

## 2026-12-09 — Cotización final $7,8M y limpieza de versiones

- **DECISIÓN** — Precio final acordado por el usuario: total primer año **$7.800.000**, redistribuido como Etapa 1 MVP $3.800.000 (piso intacto), Etapa 2 $1.800.000, Etapa 3 $1.000.000 → implementación $6.600.000; soporte $1.200.000 (6 meses incluidos sin costo + meses 7–12 a $200.000/mes). El ancla de renovación queda en $200k/mes.
- **DECISIÓN** — Como ninguna versión fue enviada al cliente, el número queda limpio como **COTIZACIÓN N° 2026-003** sin sufijos de revisión.
- **HECHO** — Por instrucción explícita del usuario se eliminaron los 5 snapshots de versiones anteriores (`2026-12-03-cotizacion`, `2026-12-09-cotizacion-soporte-anual`, `2026-12-09-cotizacion-institucional`, `-r3`, `-r4`) para no acumular basura. Queda un único snapshot: `02_Outputs/DSpace-CRIS/IPLACEX/2026-12-09-cotizacion/` (HTML + PDF).
- **HECHO** — PDF verificado: 3 páginas letter, extracción confirma $7.800.000 (×3), $6.600.000, $3.800.000, $1.800.000, $1.000.000, $1.200.000, $200.000 mensuales; cero residuos de versiones anteriores.
- **PENDIENTE** — Revisión humana final y envío a IPLACEX (Paula Vega, pvega@iplacex.cl).

## 2026-12-10 — Cotización ajustada a figura de honorarios

- **DECISIÓN** — El usuario operará como profesional independiente (boleta de honorarios, 2ª categoría), sin empresa por ahora, según análisis de la sesión: costo fijo cero con producción nula; empresa se evalúa cuando haya segundo cliente o ingresos que la justifiquen.
- **HECHO** — Auditoría de consistencia de la cotización: no contenía menciones de empresa/personería; se corrigió el verbo "se factura" (inconsistente con boleta) por "se cobra" y se agregó cláusula: valores son honorarios brutos de profesional independiente, se emite boleta de honorarios y el cliente aplica la retención legal. PDF regenerado y verificado (3 páginas, cero menciones de "empresa"/"se factura").
- **HECHO** — Auditoría de namp.cl: ninguna página menciona SpA/Ltda/personería. Inconsistencia detectada en `/precios`: KaiPetPoint publicado a "$19.990 + IVA/mes" — cobrar IVA requiere primera categoría, no compatible con operar solo por honorarios. Reportado al usuario; pendiente decisión (venta de producto SaaS probablemente requerirá actividad de primera categoría de todas formas, con o sin empresa).

## 2026-12-11 — Cotización enviada; respuesta esperada en enero

- **HECHO** — La cotización 2026-003 fue enviada a Paula Vega por WhatsApp el 2026-12-10 (no por correo). El usuario la presentó verbalizando el encuadre clave: "está por etapa y respondiendo a lo que me mencionó de un producto mínimo viable (MVP)" y "ninguna etapa compromete a la otra". Paula respondió "quedo atenta".
- **HECHO** — Contexto temporal según la conversación: Paula misma señaló la "altura del año" como limitante (1 dic); respuesta esperada recién en enero 2027.
- **HECHO** — Canal de contacto actual: WhatsApp directo + correo personal del usuario (nikolasmp92@gmail.com, entregado el 1 dic para agendar). Paula no tiene registrado contacto@namp.cl como canal — discrepancia menor de marca a considerar.
- **HECHO** — Hubo reunión/agendamiento previo al envío (Paula agendó para jueves, semana del 1 dic).
- **PENDIENTE** — Seguimiento comercial en enero 2027: si no hay respuesta hacia el 12-15 de enero, contactar a Paula por WhatsApp preguntando si necesita alguna adaptación de la propuesta. No presionar antes por la altura del año.

## 2026-12-11 — Automatización deploy VPS y acciones manuales de secrets

- **HECHO** — Repo `dspace-cris-iplacex` sincronizado con GitHub: quedaron en `origin/main` el merge/endurecimiento `d2181ba`, el fix de idempotencia `566638d` y la automatización de deploy `665308e`.
- **HECHO** — Se creó `.github/workflows/deploy-vps.yml` y `scripts/deploy-vps-remote.sh`: push a `main` o dispatch manual empaqueta el SHA exacto como `git bundle`, lo copia por SSH/SCP al VPS, actualiza `/home/niko/iplacex-demo`, ejecuta compose con override VPS y exige healthcheck HTTPS público.
- **HECHO** — Se generó llave SSH dedicada ed25519 para deploy, se autorizó solo la pública en el VPS y se verificó login. Huella pública registrada: `SHA256:kD77gLPodNMtGRsUIp1JwDkVNb8pcvaXSS4IuYr3wD4`. La privada no se copió a chat ni al repo.
- **HECHO** — DNS verificados desde este equipo: `demo-iplacex.namp.cl` y `api-demo-iplacex.namp.cl` resuelven a `200.141.25.56`.
- **HECHO** — `ACCIONES-USUARIO-DEPLOY-VPS.md` creado con los 4 secrets GitHub requeridos (`VPS_HOST`, `VPS_USER`, `VPS_KNOWN_HOSTS`, `VPS_SSH_KEY`), instrucción segura para copiar la privada sin mostrarla e implicaciones de seguridad.
- **RIESGO ACEPTADO** — La llave entra como usuario `niko`, miembro del grupo `docker`; en la práctica eso otorga alto privilegio sobre el VPS. Mitigación: llave dedicada revocable, repo privado, `known_hosts` fijo y recomendación de eliminar la privada local después de validar el primer deploy.
- **PENDIENTE** — El usuario debe crear los 4 secrets en GitHub. Luego seguir bootstrap `.env` en VPS, primer deploy, inicialización CRIS real y validación visual/mock.

## 2026-12-11 — Corrección: inicio de actividades ya existe

- **HECHO** — El usuario YA tiene inicio de actividades ante el SII como persona natural (boleta de honorarios). No es trámite pendiente; la única decisión abierta fue si constituir empresa, que quedó descartada por ahora según análisis del 2026-12-10. Esto elimina cualquier bloqueo para facturar el primer pago cuando IPLACEX acepte.

## 2026-12-11 — Demo VPS operativa con deploy automático validado

- **INCIDENTE** — El primer arranque usó la imagen Angular dev y compiló dentro del VPS. En un VPS de 2 vCPU/8 GB compartido con otros demos, `ng serve` llegó a load average ~98 y memoria disponible ~18 MiB. Se contuvo deteniendo solo `iplacexlab-angular`; no se perdieron datos y los otros contenedores IPLACEX siguieron arriba.
- **FALLA DIAGNOSTICADA** — PostgreSQL rechazaba al backend porque `DB_PASSWORD` alimentaba `POSTGRES_PASSWORD`, pero `docker-compose.yml` no pasaba `db__P__password` a DSpace; el backend intentaba con la clave por defecto. Corrección en `f4e8f19`. El CLI también fue corregido después en `f7e58ea`.
- **HECHO** — Administrador inicial creado con clave generada, sin imprimirla. Entidades CRIS inicializadas con rutas absolutas y conteos exactos verificados: `entity_type=13`, `relationship_type=22`.
- **HECHO** — `scripts/mock-estructura.sh` ejecutado contra la API real HTTPS. Primera pasada creó raíz + 3 subcomunidades + 6 colecciones; segunda pasada fue completamente idempotente. Discovery reindexado correctamente.
- **HECHO** — La clave PostgreSQL fue rotada sin imprimir el nuevo valor porque una inspección de entorno mostró accidentalmente la anterior en la salida de herramienta. Backend/DB recreados y API verificada nuevamente en 200. No registrar valores.
- **DECISIÓN TÉCNICA** — Angular production se construye ahora en GitHub Actions usando la imagen dev como builder y los overrides del tema IPLACEX. El VPS recibe un artefacto `dist` (~32 MB comprimido) y solo ejecuta `node /app/dist/server/main`; ya no compila en cada deploy.
- **FALLA DIAGNOSTICADA** — `volumes: !reset` borró todos los mounts sin aceptar reemplazos en la misma clave; el contenedor quedó sin `/app/dist` y reiniciaba con `MODULE_NOT_FOUND`. Lección Compose: `!reset` limpia, `!override` reemplaza. Corrección en `f7e58ea` usando `!override` y mount RW porque SSR escribe `browser/assets/config.json` al arrancar.
- **FALLA DIAGNOSTICADA** — El runtime production intentó resolver/bindear `dspace-angular`; para VPS quedó `DSPACE_UI_HOST=0.0.0.0` detrás de Traefik.
- **HECHO** — Workflow run #5 completado exitosamente en 28 segundos porque no hubo cambios bajo `frontend/` y reutilizó el artefacto `current/`. VPS confirmado en SHA exacto `f7e58ea`. API `https://api-demo-iplacex.namp.cl/server/api` responde 200 y UI `https://demo-iplacex.namp.cl` responde 200.
- **HECHO** — Validación visual/funcional: home con branding IPLACEX, hero, logo, buscador y footer institucional; `/community-list` carga y al expandir la raíz muestra CIIED — Centro de Investigación, Memorias y Tesis y Producción Científica con tildes correctas.
- **PENDIENTE** — Borrar la llave privada local de deploy en NIKO-NOTE ahora que el primer deploy fue validado. Fases siguientes: backups, monitoreo Uptime Kuma, rollback probado, revisión RAM/disco, SMTP y decisión de bloqueo/aviso demo.

## 2026-12-11 — Llave privada local de deploy eliminada

- **HECHO** — El usuario confirmó haber eliminado `C:\Users\ferlu\.ssh\iplacex-github-deploy-ed25519` después de validar el primer deploy. La llave privada queda solo en GitHub Secrets; la pública local no compromete seguridad.

## 2026-12-11 — Backup, restore y monitoreo IPLACEX operativos

- **HECHO** — Se versionó `scripts/backup-iplacex-vps.sh` en el repo y se instaló en el VPS como `/home/niko/backups/backup-iplacex.sh`. Commits: `f4c0524` y corrección de permisos `6c0bcd0`; ambos pasaron por deploy automático y el VPS quedó en `6c0bcd0`.
- **HECHO** — Backup manual validado: PostgreSQL `iplacex-db-20261211-1546.dump` (~239 KB), assetstore `iplacex-assetstore-20261211-1546.tar.gz` y manifiesto sin secretos. Cron diario: `20 4 * * *`, retención 14 días.
- **HECHO** — Restore de prueba no destructivo en contenedor PostgreSQL temporal restauró conteos exactos: `entity_type=13`, `relationship_type=22`, `communities=4`. El contenedor temporal fue eliminado.
- **HECHO** — Docker y containerd están habilitados; los 4 contenedores IPLACEX tienen `restart=unless-stopped`. Recursos al verificar: RAM disponible ~1,9 GB y disco 25% usado.
- **HECHO** — Monitores Uptime Kuma creados por script sin pedir credenciales: `IPLACEX Demo UI` (ID 5) e `IPLACEX Demo API` (ID 6), intervalo 60s, asociados a la alerta Gmail existente. Heartbeats iniciales verdes: UI `200 - OK` ping 965 ms; API `200 - OK` ping 61 ms.
- **NOTA OPERATIVA** — La creación de monitores se hizo por inserción administrativa directa en SQLite porque el usuario no quería hacer login manual. Antes se detuvo Kuma, se respaldó `kuma.db` en `/home/niko/backups/kuma/kuma-20261211-1814.db` y luego se reinició sano. Esta vía funciona, pero no es API oficial; usar preferentemente UI/API cuando haya credenciales disponibles.
- **PENDIENTE** — Decidir copia externa de backups (PC casa, otro VPS o storage cloud), probar rollback, rotar admin inicial y definir SMTP/aviso demo.


## 2026-12-16 — Datos CRIS de muestra y diseño social/i18n publicados

- **HECHO** — `mock-estructura.sh` aplicado por primera vez contra el VPS demo real con modelo por unidad organizacional: 15 comunidades y 22 colecciones tipadas. La estructura anterior de comunidades por tipo documental fue reemplazada en esta demo descartable.
- **HECHO** — 16 entidades importadas por `metadata-import` y 19 relaciones creadas por REST. Verification posterior: `researchoutputs=5`, `project_funding=3`, `person=2`, `orgunit=3`, `journal=1`; discovery total 16.
- **HECHO** — Scripts de datos endurecidos en `8dc4f15`: colecciones resueltas dinámicamente, credenciales por variables de entorno y `dc.title` corregido para JournalVolume/JournalIssue.
- **INCIDENTE** — Run #14 falló porque los scripts copiados manualmente ensuciaron la copia server-side; la guarda anti-sobrescritura funcionó. Los scripts se preservaron en `/tmp`, el repo VPS se limpió y el deploy manual de `e4c8172` quedó verificado.
- **HECHO** — Iteración visual/i18n versionada: `ebd20f6` redes sociales circulares naranjas + base i18n; `dbe945e` secciones públicas del menú; `444f2c2` corrección de detección de rebuild; `16113dd` navegación CRIS completa.
- **INCIDENTES** — Run #15 falló primero por timeout SSH transitorio y luego se canceló para corregir cobertura. Run #16 fue un falso verde de 23s porque el cambio estaba en `scripts/` y el detector solo miraba `frontend/`; actualizó repo VPS sin construir artefacto nuevo. Run #17 se canceló temprano para incluir todas las claves visibles. Run #18 finalmente completó verde en 13m24s.
- **VERIFICADO** — Producción demo: repo `16113dd`, dist `16113dd41674acb85cfe2ac19beeab2194772dca`, UI/API 200 y contenedor Angular recreado.
- **VERIFICADO** — CDP mobile 390 px: `inner/doc/body=390`, `overflowX=0`, cero offenders y `rawKeys=[]`. Home muestra “Comunidades y colecciones”, “Producción científica”, “Proyectos y financiamiento”, “Personas”, contadores traducidos y propósitos de cookies traducidos.
- **VERIFICADO** — Redes sociales del topbar: 27,52×27,52 px, radio 999 px, borde naranjo `rgba(255,105,0,.82)` y fondo naranjo translúcido. Captura desktop confirma los cuatro círculos visibles junto al logo superior.
- **CONTINUIDAD** — Punto verificable: demo publicada en `16113dd` con datos CRIS de muestra e i18n visible corregido. Siguiente paso opcional de diseño: revisar ancho/ritmo del banner de cookies en desktop. Backlog operativo pendiente: rollback probado, SMTP, rotación admin inicial y copia externa de backups.
