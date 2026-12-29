---
tipo: log
proyecto: frunexis
---
# 📓 Log — Frunexis

Bitácora narrativa **append-only**: las entradas nuevas van al final, nunca se reescribe el historial. Cada entrada se tipifica: **HECHO** (verificado con evidencia), **DECISIÓN** (qué se eligió y por qué), **HIPÓTESIS** (no confirmado aún), **RIESGO** (algo que puede romperse).

La bitácora técnica autoritativa vive en el repo (`log.md` + `registro_actividades.md`); esta nota resume hitos y decisiones para consulta desde el vault.

---

## 2026-10-02 — Migración al stack SCK v2

- **DECISIÓN** — Alcance del reemplazo: catálogo (familias, especies, temporadas) + personal (trabajadores, contratos). **Agenda excluida** (arrastre de la transición; va a `sconect`). Partida limpia, sin migración de datos productivos.
- **HECHO** — Contenido del repo reemplazado por el kit en `feat/stack-v2-sck`, renombrado `sck`→`frunexis`, dominio `items` eliminado. Mergeado a `main` vía PR #10 (`b969b80`); v1 Laravel en tag `v1-laravel`.
- **HECHO** — Entidades y controllers portados con reglas de negocio verificadas: 409 por rut duplicado, 409 por familia con especies y por trabajador con contratos (la v1 hacía cascade; bloquear preserva el historial laboral), `nullOnDelete` de temporada/especie en contratos.
- **HECHO** — BD `frunexis`/`frunexis_user` creada; `include-message=always` para que los mensajes de reglas lleguen al front.
- **DECISIÓN** — Enums unificados en español (la v1 mezclaba `activa`/`active`/`male`).

## 2026-10-02 — Puertos propios + réplica de la estructura madura

- **HECHO** — Bloque de puertos commiteado: API `8082`, dev `4202`, SSR `4002`. DSpace-CRIS reservado en 8080/4200/4000. PR #11.
- **HECHO** — **RBAC granular** (réplica del spatie v1, normalizado): `roles`, `permisos`, `rol_permisos`, `usuario_permisos`; `usuarios.rol` → FK. 38 permisos `dominio.accion` en `seed/acceso.json`; presets `super-admin`/`admin`/`user`. `@PreAuthorize` en 7 controllers.
- **DECISIÓN** — Authorities resueltas **por request desde BD** (no en el JWT): una query extra a cambio de revocación instantánea sin re-login (la v1 cacheaba con spatie). Smoke verificado: grant directo de `users.view` aplicó al instante.
- **DECISIÓN** — Permisos directos de usuario = override **aditivo** (otorgan, nunca revocan). Si aparece necesidad de revocación puntual, es decisión nueva a registrar.
- **HECHO** — Estructura madura v1 replicada: hoja de vida del trabajador con **8 tabs** (datos y contratos reales; asistencia/disciplina/documentos/evaluaciones/notas/remuneraciones como placeholders — la v1 tampoco tenía tablas), contratos en **drill-down** temporadas→especies→lista, **temporada vigente exclusiva**, modal de permisos con pills por categoría (patrón `PermissionTags` de la v1).
- **HECHO** — Bug de la v1 corregido: las rutas pedían `workers.view`/`contracts.view` pero el seeder nunca los creó; la matriz v2 los incluye.
- **HECHO** — BD regenerada (drop/create) al migrar `usuarios.rol` string → `rol_id` FK; `ddl-auto: update` no convierte la columna. Válido solo sin datos productivos.
- **HECHO** — Iteración promovida a `main`: PR #12 (RBAC+estructura, merge `ebbcd27`) y PR #13 (docs/bitácoras, merge `1103032`).

## Pendientes conocidos

- Revocar el token de GitHub expuesto en chat (manual, Developer Settings).
- `sconect` absorberá el dominio Agenda cuando se aborde (Flutter, tiene app y Laravel previos en `~/Escritorio/Desarrollo/`).

## 2026-10-03/04 — Credenciales unificadas + paletas + login + fix SSR pendiente

- **DECISIÓN** — Convención unificada de credenciales en los tres repos: seed siembra `nikolasmp92@gmail.com` / `niko9214`. En Frunexis el admin existente se actualizó en vivo en PostgreSQL. Rama `chore/credenciales-seed-unificadas`.
- **HECHO** — Sistema de paletas portado desde SCK (`cb65de1`, rama `feat/paletas-tema`): `PreferencesService`, `data-paleta` en `<html>`, 4 acentos, tokens de estado, anti-flash, página `/preferencias` (sin forms de cuenta — el backend no tiene `/api/perfil`), icono `ajustes`, `LayoutService.fijar()`. Migrados 14 colores sueltos → tokens. Fix bonus: prerender roto en `main` corregido (rutas con params → `RenderMode.Server`).
- **HECHO** — Login estándar portado (`96c734c`): recordar correo `frunexis.recordar-correo`, toggle clave, mailto soporte, marca Frunexis.
- **HECHO** — Fix sesión SSR portado desde KaiPetPoint (`9d76aa1` en `feat/paletas-tema`): `ssrCookieInterceptor` + `AuthService` sin guard de plataforma. Diferencia vs kit: este front **no** tiene http-error interceptor, el de cookie quedó como único interceptor. F5 ya no cierra sesión.
- **HECHO** — Fix tooltip portado desde KaiPetPoint (`4b3105f`): `DomPortal` de CDK 22 exige `parentNode` — el nodo se ancla a `body` antes de adjuntar. Aplicaba a sidebar compacto y cualquier `appTooltip`. Spec de regresión incluido.
- **RAMAS PENDIENTES de merge/push**: `feat/paletas-tema` (incluye login + fixes SSR/tooltip), `chore/credenciales-seed-unificadas`.
- **HECHO** — Sistema de diálogos modales portado desde KaiPetPoint (`4a3cd6d`, rama `feat/paletas-tema`): piel única `.dialogo`, `ConfirmarDialogoComponent` + `confirmar()` con iconos de alerta, `app-dialogo-x`. 6 páginas convertidas de formulario inline (que empujaba el layout) a modal: familias, especies, temporadas, trabajadores, contratos y usuarios. Los 6 `window.confirm` de eliminación reemplazados por el diálogo compartido (botón rojo destructivo). **PENDIENTE** — los `alert()` de error en deletes siguen nativos; evaluar toast o diálogo de error en una fase posterior. lint · 12/12 · build verdes.
- **HECHO** — Shell completo portado desde KaiPetPoint (rama `feat/shell-kpp`, pusheada): misma suite que SCK — topbar, `Mi cuenta` /perfil (sin permisoGuard: la autogestión es de todo usuario), `PreferencesService` (claves `frunexis.*`), toasts, interceptores, diálogos CDK, notas de versión, anti-flash, dark mode + paletas, fix tooltip. Backend: `PerfilController` adaptado al modelo con roles/permisos — `SesionResponse.de` pasó a public, la respuesta preserva `permisos` efectivos. **Fix preexistente**: `app.routes.server.ts` prerenderizaba `**` y rompía el build con rutas `:id` — ahora solo `login` prerender + resto Server (solución de KPP). lint · 15/15 · build SSR · mvn · smoke HTTP 8/8 verdes.
- **RIESGO/CHOQUE** — `feat/shell-kpp` solapa con `feat/paletas-tema` (sin mergear): esa rama ya traía paletas + login estándar + fix SSR + diálogos. La nueva es más completa; la antigua aporta lo único suyo (login recordar, credenciales seed unificadas, forms en modal ya convertidos). Pendiente decidir orden de merge.
- **HECHO** — Consolidación en `main`: `feat/shell-kpp` (`96327f9`) + merge de `feat/paletas-tema` (`a9736a5`) + `chore/seed-usuario-dev` (`02ece13`, credenciales seed unificadas). Resolución: su versión para 6 páginas convertidas a modales CDK (usuarios, familias, especies, temporadas, contratos-lista, trabajadores), login estándar (recordar correo `frunexis.recordar-correo`, mostrar clave, mailto soporte, marca), fix SSR de sesión, specs (preferencias, confirmar); mi versión para topbar/notas-versión/locale es/`fijarEstado` (su `fijar` era equivalente). **Descartada** su página `/preferencias` dedicada: duplicaba la sección de preferencias de `/perfil` (mismo PreferencesService, una sola fuente). Post-merge: 16/16 tests, lint, build SSR verdes.
- **HECHO** — Ramas restantes sin trabajo único: `feat/stack-v2-sck`, `refactor/corregir-imagen-perfil` (vacías vs main).

## 2026-12-04 — Rescate de contexto legacy monfrut

- **HECHO** — Proyecto legacy `monfrut` movido desde `Desktop/respaldo pendrive` a `03_Proyectos/Frunexis/monfrut/` para análisis futuro. Incluye aplicación Laravel 7 (`monfrut_v2/monfrut_v2`), respaldo `monfrut_v2.zip` y dump `qcmanager_monfrutv2 (1).sql`; tamaños verificados tras la copia. Los proyectos de práctica `CURSOS/CMS` y `Laravel_11/CRUD` fueron eliminados. `respaldo pendrive` quedó reducido a carpetas vacías bloqueadas por el workspace activo de Devin; eliminarlas al cerrar esta sesión.

## 2026-12-06 — Mantenedor de especies: facetas, flujo de activación y clonación

- **DECISIÓN** — Modelo de negocio confirmado por el usuario: el toggle por temporada es la mecánica central — prende/apaga la especie en el set de trabajo de la **temporada seleccionada en el topbar** (contexto global de toda la app); nunca elimina, la especie vive en el directorio para futuras temporadas. Las facetas son la lupa de comprobación, no el corazón de la vista.
- **HECHO** — El toggle de filtro «Activas en temporada» se reemplazó por dos grupos de facetas de selección única con conteos (patrón ya usado en lotes/recepciones/procesos/embarques/inspecciones): `<temporada seleccionada>: Todas · Activas · Sin activar` (rotula con el nombre real, solo con temporada en contexto) y `Catálogo: Todas · Activas · Inactivas` (estado de ciclo de vida, dimensión antes sin filtro).
- **HECHO** — Flujo completo de activación: progreso `N/M activas` con barra, chip de orden «Pendientes primero», «Activar todas (N)» por familia y «Activar N pendientes» sobre lo filtrado (`forkJoin` sobre el PUT individual, candado `activando`), toasts en el toggle («desactivada — sigue en el directorio» reemplazó el `alert()`) y estado vacío de éxito («✓ Nada pendiente…»).
- **HECHO** — `POST /api/admin/catalogo/especies/temporadas/{id}/clonar` + botón «Copiar selección…»: replica el set de activación de otra temporada sobre la vigente (upsert transaccional por especie, misma guarda 409 del toggle, origen≠destino 400). Es la operación real de cambio de temporada. Smoke Playwright: clonó 22 activas desde 2024-2025 y restauró 39/39 desde 2025-2026; datos devueltos al estado inicial.
- **DECISIÓN** — Descartados: badge «última temporada activa» (la clonación subsume la necesidad; interesa el set actual, no la historia) y endpoint bulk para toggles individuales (`forkJoin` escala bien a ~50 especies; la clonación sí ameritaba transacción).
- **HECHO** — Tres commits en `main`: facetas (`12de6f7`), flujo (`02640c2`), clonación (`f557fe9`); ramas `feat/filtros-especies` y `feat/especies-flujo-activacion` mergeadas. lint · build · smoke verdes.

## 2026-12-27 — Roadmap de producto + inventario real de dominios

- **HECHO** — Inventario verificado contra código: la app ya implementa 7 dominios de negocio — catálogo (maduro), campo (cuarteles/labores), personal (trabajadores/contratos/**asistencia con QR revocable + escáner** — el MOC la listaba como placeholder), packing (recepciones/procesos), trazabilidad (lotes), calidad (inspecciones), exportación (embarques) + acceso RBAC y plataforma heredada del kit. Pipeline exportador completo presente en `main`.
- **HECHO** — `FRU - Alcance y fases.md` creado: propuesta de encaje (productor-empacador, patrón Agromanager), fases A–F, referencias de mercado investigadas (Daia ERP, SofLogics PackSoft/FrioGest/ShipSoft, PackMetrics, Agromanager, Hectre, PickApp, Croptracker) y 8 decisiones abiertas para el usuario.
- **HECHO** — MOC actualizado con los dominios reales y enlace al roadmap; tarjeta `[FRU]` agregada al kanban maestro entre TF y KPP.
- **PENDIENTE (usuario)** — Ratificar encaje y decidir las 8 preguntas del roadmap; la decisión #1 (encaje) ordena todo lo demás.

## 2026-12-27 — Marca oficial aplicada: logo vectorizado + login con horizontes

- **DECISIÓN** — Encaje RESUELTO por la marca oficial (PNGs dejados por el usuario en `01_Inputs`): el logo declara «PLATAFORMA INTEGRAL DE GESTIÓN FRUTÍCOLA» con 6 horizontes (RRHH · CAMPO · PACKING · CALIDAD · EXPORTACIÓN · TRAZABILIDAD) que calzan 1:1 con los dominios implementados. Frunexis = plataforma integral del productor-empacador; quedan descartados los encajes especialista-labor y ERP-de-terceros. Roadmap actualizado.
- **HECHO** — Assets de marca ordenados: `frunexis-logo.png`, `frunexis-logo-1024.png`, `frunexis-isomark.png` movidos a `marca/` + `marca/README.md` con la identidad documentada (colores navy/verde, X-chevron, isomark = fruta con constelación de nodos).
- **HECHO** — Isomark vectorizado fiel al PNG oficial en `public/icons/frunexis-mark.svg` (arcos verde/navy, hojas con gradiente, constelación); creados `frunexis-logo.svg` (wordmark con X-chevron) y `frunexis-icon.svg` actualizado (favicon/app).
- **HECHO** — Login: mark aproximado inline → `<img>` del asset canónico; tira nueva con los 6 horizontes + iconos lucide; sello NAMP orbital ya estaba. Sidebar: mismo `<img>` canónico. `lucideGlobe` + `lucideScanBarcode` agregados al `provideIcons` raíz.
- **HECHO** — Merge `feat/login-marca-oficial` → `main` (`78bbd3b`) y **deploy manual a producción**: tar por SSH a `/opt/frunexis` (los archivos del deploy anterior quedaron con uid ajeno — extracción vía contenedor alpine, niko está en grupo docker) + `docker compose up -d --build`. Verificado en vivo: frunexis.namp.cl/login sirve los 6 horizontes, mark y sello; los 3 SVG responden 200. lint · 30/30 tests · build verdes.
- **NOTA** — `Desarrollo/deploy.sh` no existe en este equipo (fue creado en la otra máquina); el deploy se hizo replicando su mecánica. Pendiente portarlo o replicarlo acá.

## 2026-12-27 (2) — Evaluación funcional, menú por horizontes y modelo de negocio

- **HECHO** — Evaluación funcional contra API: los 12 endpoints de dominio responden 200 con datos reales (39 especies, 4 temporadas, 8 trabajadores, 2 cuarteles, 3 labores, 2 recepciones, 1 proceso, 1 inspección, 2 lotes, 1 embarque). Cadena de trazabilidad operativa (`/lotes/{id}/cadena`: Cosecha → Recepción → Inspección → Embarque). **Gap detectado**: el eslabón Proceso no participa de la cadena (cuelga de recepción, no se incluye en el endpoint) — anotado en el roadmap.
- **HECHO** — Menú reordenado según el orden oficial de marca (RRHH · CAMPO · PACKING · CALIDAD · EXPORTACIÓN · TRAZABILIDAD): trazabilidad pasa a cierre transversal después de exportación; Catálogo y Administración (datos maestros, no horizontes) bajan al final; item «Trazabilidad» renombrado a «Lotes» (redundante con su sección). Merge `feat/menu-horizontes` → `main` (`2cf2aae`), deploy manual verificado en frunexis.namp.cl.
- **HECHO** — `FRU - Modelo de negocio.md` creado: propuesta de valor (continuo sin fricción entre horizontes), cliente objetivo (productor-empacador pequeño-mediano, patrón monfrut), tabla funcional por horizonte, 4 opciones de ingreso (sugerencia: suscripción por temporada con escalones), lectura de mercado y 5 decisiones abiertas (precio ancla, cliente cero, multi-tenancy, white-label, soporte). Enlazado desde el MOC.
- **DECISIÓN (usuario)** — Nueva regla del vault: una línea de desarrollo por sesión salvo pedido expreso (`00_Reglas_y_Estandares/reglas/Una línea de desarrollo por sesión.md`).

## 2026-12-27 (3) — Fase A: hoja de vida con persistencia (4/5 tabs)

- **HECHO** — Spec docs-first: `back/rrhh-hoja-de-vida.md` + `front/rrhh-hoja-de-vida.md` (contrato API, entidades, permisos `records.*`, UX por tab).
- **HECHO** — Backend: entidades `NotaTrabajador`, `EventoDisciplina`, `Evaluacion`, `DocumentoTrabajador` + 4 repositorios + 4 controllers (`GET /api/personal/{notas|disciplina|evaluaciones|documentos}?trabajadorId=` + escrituras `/api/admin/personal/...`), permisos `records.view/create/edit/delete` en `acceso.json`, `sembrarHojaVida()` con datos demo en `DataSeeder`.
- **HECHO** — Frontend: 4 tab components (CDK dialogs, ToastService, gating por permiso) conectados en `trabajador-detalle.page.ts` (tabs como signal computado). Remuneraciones sigue como placeholder → fase D.
- **HECHO** — Verificación: `mvn compile` + lint + 30/30 tests + build verdes; smoke real contra API: GETs devuelven seed, POST/DELETE 201/204 con permisos `records.*` activos.
- **HECHO** — Merge `feat/rrhh-hoja-de-vida` → `main` (`7569469`), push y deploy manual (tar por SSH + extracción vía contenedor + `docker compose up -d --build`, backend+frontend reconstruidos). Verificado en frunexis.namp.cl: `/api/personal/notas?trabajadorId=1` devuelve el seed en producción.

## 2026-12-27 (4) — Foto del trabajador para ficha y credencial

- **HECHO** — Tabla `worker_photos` (blob aparte para no arrastrar bytes en `findAll` de trabajadores) + endpoints: `GET /api/personal/trabajadores/{id}/foto` (workers.view, cache 5 min), `PUT /api/admin/personal/trabajadores/{id}/foto` multipart (workers.edit; valida JPEG/PNG/WebP y ≤2 MB), `DELETE` (workers.edit, `@Transactional` por deleteBy derivado). `TrabajadorResponse` gana `tieneFoto` via `idsConFoto()` en una sola consulta; multipart limitado a 2 MB en `application.yml`.
- **HECHO** — Frontend: tarjeta «Foto» en tab Datos personales con preview + Subir/Cambiar/Quitar (gated `workers.edit`, confirmación `confirmar()` para quitar); downscale cliente a máx. 640 px JPEG q0.85 antes de subir; `fotoVersion` rompe caché del `<img>`. La foto reemplaza la inicial en cabecera de ficha y en `credencial-imprimir` (círculo 80 px sobre el QR).
- **HECHO** — Verificación: `mvn compile` + lint + 30/30 tests + build verdes; smoke real: PUT 200 con `tieneFoto:true`, GET `image/jpeg`, rechazo 400 a `text/plain`, DELETE 204, GET 404 tras borrar.
- **HECHO** — Merge `feat/foto-trabajador` → `main` (`15cde72`), push y deploy manual a producción; verificado en frunexis.namp.cl (flag en listado, endpoint resolviendo).

## 2026-12-27 (5) — Credencial unificada: foto integrada al preview de la tarjeta

- **DECISIÓN (usuario)** — La foto existía para la credencial: separarla en su propia card diluía el propósito. Se fusionó en una sola tarjeta «Credencial».
- **HECHO** — El bloque izquierdo ahora replica en miniatura la tarjeta impresa (rótulo FRUNEXIS, avatar, nombre, RUT, QR, código) y la acción de foto vive como badge de cámara sobre el avatar (`workers.edit`); «Quitar foto» queda en la fila de acciones solo cuando existe foto. El copy invita a subir foto cuando falta («Sube una foto para que salga impresa»).
- **HECHO** — lint + build verdes, detector Impeccable sin hallazgos, verificado visualmente en dark mode. Merge `fix/credencial-foto-unificada` → `main` (`33a6277`) y deploy del frontend a producción.

## 2026-12-27 (6) — Seed: fichas personales completas de los 8 trabajadores demo

- **HECHO** — `PLANTILLA_TRABAJADORES` ahora lleva ficha completa ficticia: género, estado civil, fecha de nacimiento, dirección, correo, teléfono y cuenta bancaria por trabajador (localidades del Valle Central, mails `*.ejemplo.cl`, CtaRut BancoEstado).
- **HECHO** — `completarDatosPersonales()`: backfill que rellena campos nulos en trabajadores ya sembrados (busca por RUT; nunca pisa datos ingresados por el usuario) — necesario porque el seeder es idempotente y las BDs dev/prod ya tenían los 8 trabajadores con solo nombre+RUT. `findByRut` agregado al repo.
- **HECHO** — Verificado en dev (ficha de María Pérez renderiza todos los campos) y en producción tras deploy del backend (`a19acff` en main): el backfill aplicó al arrancar.

## 2026-12-28 — Ciclo catálogo 0.6.0: gates, diálogos estándar e integridad de borrado

- **AUDITORÍA** — `DELETE especie`/`DELETE temporada` solo desligaba contratos (semántica nullOnDelete de v1), pero cuarteles, lotes, recepciones, procesos y el pivot `especie_temporada` también los referencian → 500 por FK. Frontend: `editable()` solo chequeaba temporada vigente (sin gates de permiso), inputs ad-hoc en los 4 diálogos, `vigente` como checkbox, `alert()` nativos.
- **HECHO (back)** — `EspeciesController.eliminar` y `TemporadasController.eliminar` ahora `@Transactional`: anulan la FK en TODAS las entidades que la usan (contratos, cuarteles, lotes, recepciones, procesos) y borran las activaciones `especie_temporada`. Semántica nullOnDelete conservada (a diferencia del 409 de lotes — el catálogo es dato de referencia, no agregado). Finders nuevos: `findAllByEspecieId`/`findAllByTemporadaId` en `CuartelRepository`, `LoteRepository`, `RecepcionRepository`, `ProcesoRepository`, `EspecieTemporadaRepository`.
- **HECHO (front)** — Gates compuestos `editable() && permiso` (`species.*`, `species_families.*`, `seasons.*`): rol sin edición ve catálogo solo-lectura. Los 4 diálogos (familia, especie, clonar, temporada) migran a `.input` + labels reales + `.btn`; `vigente` de checkbox a `.interruptor` con hint; `alert()` ×3 → toasts. Catálogo NO recibe ficha (dato de referencia — el acordeón es su vista de lectura).
- **HECHO** — Verificación: backend compila, lint limpio, 30/30 tests, verificado en pantalla (diálogo temporada con interruptor + gates aplicados). Specs `back/catalogo.md` + `front/catalogo.md` en vault.
- **HECHO** — Merge `feat/maduracion-catalogo` → `main` (`7d39eaf`), deploy backend+frontend a producción. Incidencia: `docker compose up` lanzado desde `~/frunexis-src` (sin `.env`) dejó postgres unhealthy — corregido desplegando desde `/opt/frunexis` (dir real con `.env`); stack verificado healthy, front 302 + api 401.

## 2026-12-28 (2) — Validaciones del diálogo de temporada + fix interruptor

- **FIX** — El `.interruptor` de vigente iba en el `<button>` con translate manual; la piel espera `<span>` interno que se desliza con `.interruptor-activo`. Alineado al markup de usuarios (`5f73439`).
- **HECHO (back)** — `TemporadasController.validar`: `vigente` exige temporada no-terminada (`fechaFin >= hoy`) y estado `activa` → 400 si no. Antes podía quedar vigente una temporada cerrada del pasado (estado inconsistente detectado en la BD de dev, saneado por API: T2324→cerrada, T2627→vigente).
- **HECHO (front)** — "Temporada vigente" ahora es bloque propio con borde y explicación de impacto; mensajes por campo obligatorio, fin<inicio, error bloqueante si vigente terminó/no activa, aviso ámbar si aún no comienza; encender vigente alinea estado a activa. Estados del select explican cada opción.
- **HECHO** — Merge `fix/validaciones-temporada` → `main` (`a6fec14`), deploy backend+frontend a producción.

## 2026-12-28 (3) — Usuarios demo + icono en pill de rol

- **HECHO (back)** — `DataSeeder.sembrarAcceso`: una cuenta demo por rol de negocio (administrador, encargado-personal, supervisor, jefe-packing, inspector-calidad, encargado-exportacion, consulta) + una inactiva, clave `demo1234`, idempotente por correo. Nuevo flag `frunexis.seed.demo` (`FRUNEXIS_SEED_DEMO`): true en dev, false explícito en docker-compose — producción nunca siembra cuentas con clave conocida.
- **HECHO (front)** — La pill de rol de cada fila lleva el icono del rol (mismo de las tarjetas del diálogo); el mapa `iconoRol` cubre los 8 roles del seed.
- **HECHO** — Merge `feat/usuarios-demo-e-iconos` → `main` (`9f161db`), deploy backend+frontend; verificado `FRUNEXIS_SEED_DEMO=false` en el contenedor de prod.

## 2026-12-28 (4) — Modal de permisos rediseñada: solo extras reales

- **REDISEÑO** — Antes: ~74 chips indiferenciados incluyendo los que el rol ya cubre (marcarlos no cambiaba el acceso efectivo). Ahora: zona editable solo con permisos NO cubiertos por el rol, agrupados por categoría + buscador; los cubiertos van en un plegable read-only con check. Contexto (rol + conteo), título "Permisos extra de X", contador en Guardar, estado vacío para roles completos.
- **HECHO** — Merge `feat/permisos-extra-modal` → `main` (`97eb341`), deploy frontend a producción. Verificado en vivo con supervisor (19 cubiertos → solo ~30 extras asignables).

## 2026-12-29 — Fila de usuarios responsiva

- **FIX** — Al envolver, los controles de la fila de usuarios caían a la segunda línea pegados a la izquierda. Ahora `ms-auto` + `justify-end` los mantiene alineados al borde derecho; pill de permisos se oculta bajo `md` y etiqueta activo/inactivo bajo `sm` (el switch comunica el estado por color).
- **HECHO** — Merge `fix/usuarios-responsivo` → `main` (`7dd3a7a`), deploy frontend a producción.

## 2026-12-29 (2) — Fila de usuarios: pill de rol en identidad + hamburguesa móvil

- **FIX** — La píldora de rol (icono + nombre) pasa del grupo de controles al bloque de identidad: nombre + rol en una línea (`truncate` en nombre, pill `shrink-0`), correo debajo.
- **FEAT** — En `<sm` las acciones de fila se encapsulan en un menú CDK (`cdkMenuTrigger` + `lucideEllipsisVertical` en `.btn-accion`): Editar / Permisos extra / Activar-Desactivar / hairline / Eliminar (danger). El estado queda como pill junto al botón; la fila propia solo muestra la pill (sin menú — autogestión por `/perfil`). En `sm+` se conservan los controles inline. Icono registrado en `provideIcons` raíz.
- **HECHO** — Verificado a 360px con Playwright: sin scroll horizontal, menú abre y renderiza las 4 acciones. Lint + 30/30 tests. Commit `12f2f97` directo a `main`, deploy frontend a producción (front 302). Nota: `~/frunexis-src` en el VPS es copia plana (sin `.git`) — sync por scp + `docker cp` a `/opt/frunexis`.

## 2026-12-29 (3) — Fila de usuarios: estado dentro de la identidad en móvil

- **FIX** — La pill activo/inactivo pasaba a una segunda línea flotante junto al ⋮. Ahora vive en la línea nombre+rol del bloque de identidad (`flex-wrap`, `sm:hidden`): rol largo envuelve entero a su línea (`max-w-full` + truncate interno), rol corto queda inline con el nombre. El ⋮ queda anclado a la derecha en primera línea; fila propia solo muestra identidad.
- **HECHO** — Verificado a 360px con Playwright (sin scroll horizontal, menú abre). Commit `22d6c87` a `main`, deploy frontend a producción.

## 2026-12-29 (4) — Fila de usuarios: esqueleto uniforme en móvil

- **FIX (layout)** — Squint test: las filas no compartían esqueleto — `activo` saltaba de línea según el largo del rol y los badges envolvían casualmente (Andrés llegaba a 4 líneas). Ahora un `basis-full sm:hidden` fuerza salto determinista: `nombre + estado` / `rol` (línea propia completa) / `correo` — toda fila idéntica, `⋮` centrado a la derecha, sin líneas huérfanas.
- **HECHO** — Verificado a 360px con Playwright + `impeccable detect` sin hallazgos, lint + 30/30 tests. Commit `a323e68` a `main`, deploy frontend a producción.

## 2026-12-29 (5) — Fila de usuarios: correo y rol intercambiados en móvil

- **FIX** — Esqueleto móvil ahora `nombre + estado` / `correo` / `rol` (badge-footer): el bloque de identidad textual queda junto arriba y los atributos cierran la fila. Implementado con `order` + `basis-full` en el mismo flex-wrap, sin duplicar markup; desktop (`sm+`) intacto.
- **HECHO** — Verificado a 360px y 1280px con Playwright, lint + 30/30 tests. Commit `a57feaa` a `main`, deploy frontend a producción.

## 2026-12-29 (6) — Rediseño de la fila de usuarios en móvil (skills impeccable + frontend-design)

- **REDISEÑO** — Diagnóstico: la fila era líneas apiladas + un ⋮ flotante; la pill `activo` competía con el nombre, el rol gastaba una pill a ancho completo y el avatar no comunicaba nada. Nueva disposición: **punto de presencia en el avatar** (verde/gris, `ring-surface`, + sr-only) reemplaza la pill de estado; **el rol pierde el chrome de pill** y pasa a icono del rol + texto `font-medium` (el icono conserva tinte `primary` en roles con poder); **`⋮` anclado arriba** (`self-start`) junto al nombre; avatar a `h-10`. Desktop intacto salvo el punto de presencia (lenguaje consistente).
- **HECHO** — Verificado 360px/1280px con Playwright, `impeccable detect` limpio, lint + 30/30 tests. Commit `d08b991` a `main`, deploy frontend a producción.

## 2026-12-29 (7) — Auditoría UX completa: 20 rutas × 2 viewports + sondas de interacción

- **BARRIDO** — Playwright: 20 rutas autenticadas a 360px y 1280px, 0 errores de consola; 11/11 diálogos abren/cierran, tabs de fichas OK, buscadores filtran en vivo, topbar completo (drawer, temporada, notif, usuario). Registro en `front/usabilidad-2026-12-29.md` con 6 casos hipotéticos (inspector en terreno, jefe packing, admin, supervisor nocturno, catálogo, consulta).
- **FIX** — `especies` desbordaba a 412px en móvil: grupos de facetas → `overflow-x-auto` (swipe interno). Botones `+` del header sin `aria-label` → label+tooltip.
- **FIX** — Tema inalcanzable en móvil (toggle `sm:flex`, sin alternativa) → item "Tema" en menú de usuario (`sm:hidden`), verificado ciclando.
- **FIX** — "1 contratos" → plural correcto en tarjetas de especie.
- **REGISTRADO (abierto)** — Sistémico: filas de lista con botones inline truncan contenido a 360px en lotes ("L 4"), recepciones, procesos, inspecciones, embarques, trabajadores — recomendación: extender el patrón `⋮`+presencia de usuarios. Menor: header de familia saturado; FAB sobre backdrop del drawer.
- **HECHO** — Commits `81a7402`+`9ed8cd2` (retira tmp_ux accidentalmente commiteado), deploy frontend a producción.

## 2026-12-29 (8) — Cierre de abiertos de la auditoría: ⋮ sistémico + interruptores en especies

- **SISTÉMICO RESUELTO** — Las 9 listas con acciones inline (trabajadores, recepciones, procesos, inspecciones, embarques, lotes, labores, cuarteles, temporadas) encapsulan sus botones en menú hamburguesa CDK bajo `sm`; desktop conserva los iconos. A 360px el contenido deja de aplastarse (lotes pasó de "L 4" a código completo).
- **ESPECIES** — Header de familia: sus 4 acciones (activar todas, + especie, editar, eliminar) colapsan en `⋮` móvil. Diálogos de familia y especie: el `<select>` de estado se reemplazó por el `.interruptor` del kit (role=switch, tamaño .input) — coherentes con las filas de la propia página.
- **FAB** — z-40 → z-30: ya no queda sobre el backdrop del drawer móvil.
- **HECHO** — Playwright 10 rutas a 360px: scrollWidth 360 en todas, menú lote verificado (Ver ficha/Editar/Eliminar). Lint + 30/30 tests. Commits `4456b0c` + `96d1596` (.gitignore para tmp_ux/capturas QA), deploy frontend a producción.

## 2026-12-29 (9) — Panel poblado: endpoint agregado /api/reportes/resumen

- **FEATURE** — `GET /api/reportes/resumen?temporadaId=` (nuevo paquete `reportes`) consolida en una llamada: lotes (total, kg, conteo por etapa), recepciones (total, kgNeto, rechazadas), procesos (kg entrada/exportación/segunda/desecho, en curso), inspecciones (por resultado, prom. defectos y Brix), embarques (kg, cajas, arribados) y personal (activos, contratos, marcaciones hoy, labores del período). Cada sección devuelve `null` sin el permiso `.view` del módulo — el front omite la tarjeta en vez de mostrar ceros falsos.
- **FRONT** — `dashboard.page.ts` reconstruido: 4 KPIs del flujo kg (cosecha→recepción→exportación→embarque, con % de conversión) enlazando a cada módulo, chips de lotes por etapa y 5 fichas por módulo con link "Ver …". `httpResource` reactivo a la temporada seleccionada en el topbar — cambiar temporada recarga el resumen.
- **VERIFICADO** — Endpoint probado con JWT real (temporada vigente: 7000 kg cosechados → 4780 recepcionados → 4100 exportación → 820 cajas), Playwright 360/1280 (scrollWidth exacto, grilla 2-col móvil), lint + 30/30 tests. Versión 0.7.0.
- **HECHO** — Commit `65b63d6` a `main`, deploy front+backend a producción (endpoint nuevo — 401 protegido verificado en frunexis.namp.cl).

## 2026-12-29 (10) — Panel: descarga de informes Excel + impresión PDF

- **FEATURE** — `GET /api/reportes/resumen.xlsx?temporadaId=` genera el informe de temporada con writer XLSX propio (`reportes/Xlsx.java`: zip OOXML, strings inline, negrita en encabezados — cero dependencias nuevas). Hoja Resumen con KPIs + hoja de detalle por módulo permitido (Lotes, Recepciones, Procesos, Inspecciones, Embarques, Trabajadores, Contratos, Labores) — mismas reglas `.view` que el JSON; finders por temporada añadidos a 5 repositorios.
- **FRONT** — Botón "Descargar" en la cabecera del Panel (menú CDK): `Informe Excel (.xlsx)` (anchor directo — la cookie de sesión basta, `download` con nombre `frunexis-<temporada>.xlsx`) e `Imprimir / PDF` vía `window.print()` + bloque `@media print` en styles.css que oculta sidebar/topbar/FAB/overlays y evita cortes dentro de cada `section`.
- **VERIFICADO** — Playwright: menú abre, descarga real produce `frunexis-temporada-2026-2027.xlsx` (9 hojas, XML OOXML válido en las 14 entradas del zip). Lint + 30/30 tests.
- **HECHO** — Commit `478ca17` a `main`, deploy front+backend a producción (`xlsx` responde 401 protegido en frunexis.namp.cl).

## 2026-12-29 (11) — Panel/informe: desglose por especie

- **FEATURE** — Nueva sección `especies` en `/api/reportes/resumen`: por cada especie, lotes y kg en los tres tramos del flujo (cosechado → recepcionado → exportación). Queries `group by especie` en Lote/Recepcion/Proceso con `left join` para no perder filas cuya especie fue eliminada del catálogo ("Sin especie"). Gateada por `species.view`.
- **FRONT** — Tabla "Por especie" en el Panel entre las etapas y las fichas de módulo (scroll horizontal interno en móvil).
- **XLSX** — Hoja "Especies" segunda tras el Resumen: Especie / Lotes / Kg cosechados / Kg recepcionados / Kg exportación.
- **VERIFICADO** — Temporada vigente: Cereza 4.800→4.780→4.100 kg, Mandarina 2.200 kg en campo. Playwright 360/1280 OK, lint + 30/30 tests.
- **HECHO** — Commit `825a0a3` a `main`, deploy front+backend a producción.

## 2026-12-29 (12) — Panel: ficha didáctica por especie + informe individual

- **FEATURE** — `GET /api/reportes/especie/{id}?temporadaId=` (JSON) y `/api/reportes/especie.xlsx`: una especie concreta muestra sus KPIs (lotes, kg cosechado/recepcionado/exportado) y todas sus tablas de movimientos filtradas — y descarga `frunexis-<especie>-<temporada>.xlsx`.
- **REFACTOR** — Las hojas de detalle pasan a `SeccionTabla` (titulo + columnas + filas) compartida entre el JSON por especie y el writer XLSX; `seccionesDetalle(auth, temporada, especieId)` aplica el mismo gating `.view` por sección. Finders `AndEspecie_Id` en 6 repositorios (inspecciones/embarques filtran vía `lote.especie`).
- **FRONT** — Nueva ruta `/panel/especies/:especieId`: cabecera con volver al Panel + botón "Descargar informe", 4 KPIs, y cada sección como tabla genérica (scroll interno en móvil). Las filas de "Por especie" en el Panel enlazan a su ficha ("Sin especie" queda sin link).
- **VERIFICADO** — Cereza: 4.800→4.780→4.100 kg con sus 6 tablas (1 movimiento cada una), xlsx de 7 hojas, Playwright 360/1280 OK. Lint + 30/30 tests.
- **HECHO** — Commit `1b4a7d4` a `main`, deploy front+backend a producción.

## 2026-12-29 (13) — Panel: iconos por módulo en KPIs y tarjetas

- **STYLE** — KPIs del flujo kg con icono lucide a la derecha del rótulo (sprout/packageOpen/boxes/ship) y títulos de sección con icono + rótulo replicando el lenguaje del sidebar (waypoints, grape, boxes, packageOpen, microscope, ship, hardHat). En la ficha de especie, las tablas genéricas toman su icono de un mapa título→lucide.
- **HECHO** — Lint + 30/30 tests, capturas 360/1280. Commit `e65c1e6` a `main`, deploy frontend a producción.

## 2026-12-30 (1) — Personal: nacionalidad/género como catálogos cerrados + ficha compacta

- **FEATURE** — `src/app/features/personal/catalogos-personales.ts`: `NACIONALIDADES` (186 gentilicios, Chilena primero) alimenta un `<select>` — el input libre ensuciaba la reportería. `GENEROS` con opciones inclusivas (Femenino/Masculino/No binario/Otro-no declarado) + `etiquetaGenero()` para mostrar etiqueta en la ficha en vez del valor crudo.
- **FIX** — Ficha de trabajador: los 9 campos de "Datos personales" pasan de dt/dd apilado (2 líneas por campo) a filas etiqueta–valor en una línea, grilla de 2 columnas en desktop.
- **VERIFICADO** — Playwright: select con 185 opciones, género con las 5 opciones (Sin especificar + 4), ficha 360px scrollWidth 360. Lint + 30/30 tests.
- **HECHO** — Commit `e4ae019` a `main`, versión 0.7.1.

## 2026-12-30 (2) — Perfil: contraste del selector de paletas (3 repos)

- **FIX** — El botón de paleta seleccionada pintaba `bg-primary-soft` (tinte claro del acento por `[attr.data-paleta]` propio) pero el texto heredaba el color del tema → blanco sobre rosa claro en modo oscuro. `[class.text-primary]` en la opción activa (mismo archivo, `perfil.page.ts`) en SCK, Frunexis y KaiPetPoint. cabid no tiene selector de acento.
- **HECHO** — Commit `0df95c1` en Frunexis a `main`.

## 2026-12-30 (3) — Contratos: agrupación por carpetas + banner de temporada no vigente

- **REDISEÑO** — El nivel 2 del drill-down ya no agrupa por especie: agrupa por `carpeta`, campo libre que ya existía en `Contrato` — el usuario crea carpetas (por área, faena, cliente) con un campo "Nueva carpeta" en la grilla; "Sin carpeta" recoge los contratos sin agrupar (sentinela `CONTRATOS_SIN_CARPETA` en models.ts). Ruta `.../temporada/:temporadaId/carpeta/:carpeta`.
- **LISTA** — `contratos-lista.page.ts`: la especie pasa a ser select opcional del formulario (ya no la fija la ruta); el campo carpeta se prefija desde la ruta y sugiere las carpetas existentes de la temporada vía `<datalist>`; cada fila muestra chip de especie.
- **FIX** — Bug de temporada congelada: `temporadaId`/`especieId` se leían del `snapshot.paramMap` una sola vez — el router reutilizaba el componente y la vista mostraba la temporada anterior aunque el selector dijera otra. Ahora `toSignal(paramMap)` → ids computados reactivos en ambas páginas.
- **BANNER GLOBAL** — `shell.component.ts`: cinta ámbar bajo el topbar cuando la temporada seleccionada no es la vigente — "Estás gestionando X — la vigente es Y · Volver a la vigente" (llama `temporada.seleccionar(vigente.id)`). Aparece en TODA la app, no solo contratos.
- **TRAMPA** — `(ngSubmit)` sin `FormGroup`/`FormsModule` nunca dispara (ngSubmit es output de directivas de form, no evento DOM): el submit nativo recargaba la página. Reemplazado por `(click)` + `(keydown.enter)` directos — un solo campo no justifica FormsModule.
- **DEPLOY** — Corregido el destino: el stack de producción vive en `/opt/frunexis` (con `.env`), no en `~/frunexis-src` (espejo de fuentes). Correr `docker compose` en frunexis-src redeclara el proyecto `frunexis` sin env → postgres queda unhealthy y los contenedores en Created. Deploy correcto: tar de `src/`+`package.json` → `/opt/frunexis` + `frunexis-src`, luego `docker compose up -d --build frontend` en `/opt/frunexis`.
- **VERIFICADO** — Playwright: selector 2024-2025 → vista salta y muestra banner ámbar + chip "Temporada cerrada — solo lectura"; "Cosecha" creada navega a su carpeta con formulario prefijado; móvil 360 exacto. Lint + 30/30 tests.
- **HECHO** — Commit `60c64a9` a `main`, versión 0.7.2, deploy frontend a producción (front 302 / api 401 OK).

## 2026-12-30 (4) — Seguridad: edición excepcional en temporada cerrada

- **MODELO** — Nuevo paquete `seguridad`: `DesbloqueoTemporada` (temporada + usuario + motivo + `expiraEn` = +4h) y `AuditoriaEvento` (append-only: usuario, acción en clave punto, detalle). La fila del desbloqueo es en sí el registro del habilitamiento; cada mutación bajo él escribe su propio evento.
- **PERMISO** — `seasons.override` nuevo en `acceso.json`, otorgado al rol `administrador` (super-admin lo toma por "*"; el seeder sincroniza roles existentes).
- **API** — `POST /api/seguridad/desbloqueos` {temporadaId, clave, motivo}: valida la clave CONTRA LA CUENTA DEL USUARIO (no cualquiera), rechaza temporada vigente (409) y clave errada (422). `GET ...?temporadaId=` devuelve {activa, expiraEn} del usuario actual.
- **GUARD** — `ContratosController.verificarEditable` ahora acepta el desbloqueo vigente; `auditarSiCerrada` registra `contrato.crear/editar/eliminar` con detalle en temporadas cerradas.
- **FRONT** — Chip "Temporada cerrada — solo lectura" + botón "Habilitar edición" (visible solo con `seasons.override`) → diálogo con candado: explica la auditoría, pide contraseña + motivo opcional, muestra el error de clave inline. Al habilitar, el chip pasa a "Edición habilitada — hasta HH:mm" y la vista se vuelve editable. En ambos niveles del drill (carpetas y lista).
- **VERIFICADO** — curl: clave errada 422 "La clave ingresada no coincide", correcta 201 con expiraEn; contrato creado en temporada cerrada (antes 409); psql confirma `temporada.desbloqueo` (con motivo) + `contrato.crear` en `auditoria_eventos`. Playwright: botón, diálogo, error inline, chip con hora de caducidad.
- **HECHO** — Commit `34e6856` a `main`, versión 0.7.3, deploy front+backend a producción (`/api/seguridad/desbloqueos` 401 protegido en frunexis.namp.cl).
- **RECORDATORIO DEPLOY** — el stack de producción es `/opt/frunexis` (con `.env`); `~/frunexis-src` es espejo de fuentes. El tar de deploy debe excluir `backend/target` (binarios bloqueados por mvn local) y `node_modules`/`dist`/`.angular`/`tmp_ux`.
