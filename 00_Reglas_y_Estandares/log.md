---
tipo: log
carpeta: 00_Reglas_y_Estandares
---

# Log — 00_Reglas_y_Estandares

Registro append-only de esta carpeta. Entradas tipificadas: HECHO / DECISIÓN / PENDIENTE. Las nuevas van al final.

## Contenido

- `reglas/` — reglas de orden del vault ([[Convenciones del Vault]])
- `estandares/` — estándares de código, stacks y setups
- `skills/` — store de skills de agente reutilizables (formato `SKILL.md` estándar Agent Skills; para instalar: copiar la carpeta a `.devin/skills/` del repo destino o a `%APPDATA%\devin\skills\` para uso global)

## Entradas

- **DECISIÓN** — Reorden del vault: `02_Reglas_y_Estandares` → `00_` (pasa a ser la primera carpeta, refleja que las reglas mandan sobre el contenido) y `00_Assets` → `98_` (multimedia tiene poco peso, queda antes del archivo histórico) (2026-11-05).
- **HECHO** — Subcarpetas creadas siguiendo la convención: `reglas/`, `estandares/`, `skills/`; los 5 documentos de estándares movidos a `estandares/` y Convenciones a `reglas/` (2026-11-05).
- **HECHO** — Store de skills poblado con las 8 skills del paquete `.devin` de `repositorios-digitales-uoh` (incluye references/ y agents/ de cada una) (2026-11-05).
- **PENDIENTE** — Usuario decide qué skills instalar y dónde (por repo vs global). Candidatas evaluadas en [[Top - Skills para desarrollo]].
- **HECHO** — Instaladas globalmente en `%APPDATA%\devin\skills\` (disponibles en toda sesión de este PC): `continuidad-sesion`, `guarda-edicion-concurrente`, `diagnostico-fallas` (2026-11-05).
- **HECHO** — Agregadas al store desde `anthropics/skills` (Apache 2.0): `webapp-testing` (Playwright E2E) y `skill-creator` (2026-11-05).
- **HECHO** — Verificado paquete `.devin` de repositorios-digitales-uoh: 27/27 blobs coinciden con `MANIFEST.sha256` (verificación contra objetos git; el `sha256sum -c` directo falla por checkout CRLF en Windows, no por corrupción). `inyector-skill.md` ya existía en la raíz del repo UOH, vigente desde 2026-09-22 (2026-11-05).
- **PENDIENTE** — Instalación por repo (`desarrollo-aplicaciones`, `triage-entrada`, `webapp-testing`) queda en espera: `namp-ingenieria`, `kpp` y `editora` no están clonados en este PC. Agregar `webapp-testing` al paquete `.devin` de UOH requiere regenerar su `MANIFEST.sha256` — decisión pendiente del usuario.
- **HECHO** — `webapp-testing` y `skill-creator` incorporadas al paquete `.devin` de repositorios-digitales-uoh: copiadas a `.devin/skills/`, `MANIFEST.sha256` regenerado (52 archivos, hashes LF verificados — los 27 anteriores intactos), `inyector-skill.md` actualizado (tabla de activación con 2 filas nuevas, adaptaciones, verificación, nuevo `paquete_sha256`). Commit `96ba434` en `main` (2026-11-05).
- **HECHO** — Tabla de carpetas en Convenciones actualizada al nuevo modelo: `01_Inputs`, `02_Outputs`, `03_Proyectos`, `04_Wiki`, `98_Assets`, `99_Archivados` (2026-11-05).
- **HECHO** — Vocabulario de frontmatter formalizado en Convenciones (tabla de valores cerrados para `tipo`/`estado`/`proyecto`/`actualizado`); `templates/` creado con plantillas canónicas y plugin core configurado; `skills/MANIFEST.sha256` generado (37 archivos, hashes sobre contenido LF — verificar igual que en UOH) (2026-11-05).
- **HECHO** — Skill propia `contenido-instagram` creada en el store (draft con formato skill-creator; sin evals — requiere eval-viewer/subagentes, limitación declarada): pipeline marca-real → plantilla HTML → Chrome headless → PNG, formatos IG, tipografía empaquetada, capturas de producto con Playwright, caption incluido. Instalada en `namp-ingenieria/.devin/skills/` y `.devin/skills/` del vault. `MANIFEST.sha256` regenerado (38 archivos). Inyector actualizado (2026-11-18).
- **DECISIÓN** — Convenciones del Vault actualizadas al flujo híbrido inputs/proyecto/outputs: `01_Inputs` sigue como inbox temporal; `02_Outputs` queda definido como estante de entregables congelados/finales; dentro de proyectos se permiten `insumos/` y `entregas/` solo con contenido real. Se agrega patrón para líneas de producto con `clientes/<Cliente>/` — piloto DSpace-CRIS/IPLACEX (2026-12-04).
- **HECHO** — Paquete creativo ampliado autorizado por usuario: 11 skills disponibles en `.devin/skills/`; se conservan canvas-design/frontend-design/contenido-instagram e impeccable existentes y se incorporan direccion-creativa, identidad-visual, comunicacion-editorial, video-publicitario, pptx, social, copywriting y content-strategy. Canon de nuevas configuraciones en `.devin/`, sin reemplazar el store historico. Inyector actualizado para elegir segun solicitud y no repetir preguntas ya respondidas (2026-12-15).
- **DECISION** — Fuentes fijadas: anthropics/skills c82f95b (Apache-2.0) y marketingskills 609576e (MIT); se conservan recursos/licencias y se agregan notas de portabilidad. brand-guidelines de Anthropic no se usara como identidad generica. Remotion investigado pero no redistribuido en el paquete; skill propia audiovisual selecciona motor disponible y exige verificar sus condiciones. No se instalan dependencias ni conexiones de cuentas automaticamente (2026-12-15).
- **HECHO** — Instalador autocontenido `Desktop/instalar-diseno.cjs`, Node >=18, 11 skills/176 archivos/~5 MB; sin red, conserva existentes y ofrece --dry-run, --replace explicito y --restore con proteccion de cambios posteriores. Constructor, seleccion razonada, hashes y casos en `repositorios-digitales-uoh/.devin/paquetes/diseno/`. Pruebas aisladas de estructura/instalacion/reversion aprobadas; no son una evaluacion de calidad visual ni de seleccion autonoma de Claude Code (2026-12-15).
- **PENDIENTE** — Colega: ejecutar `node instalar-diseno.cjs`, reiniciar Claude Code y comprobar un encargo real. No se conoce su disponibilidad de herramientas de render. No se ejecutaron subagentes ni evaluaciones LLM automaticas; casos de seleccion preparados para medicion posterior (2026-12-15).
- **HECHO** — Usuario autoriza documentar/versionar/publicar en ambos repositorios. Copia autocontenida tambien en `.devin/paquetes/diseno/instalar-diseno.cjs` del vault y UOH: SHA-256 bc2908bdb884548aa6fd8029f436b41d5081686ecbe82d37aca308ae1e2b3710, identica al Escritorio; 14 comprobaciones del instalador aprobadas. Tras clonar/pull se puede distribuir ese unico archivo y ejecutar `node instalar-diseno.cjs`; requiere Node >=18. El constructor y sus casos permanecen en UOH; no se publican clones de investigacion ni respaldos locales (2026-12-15).

- **DECISION** — Nueva regla `reglas/Enlaces clicables al entregar archivos.md`: todo archivo generado/entregado se reporta al usuario con referencia clicable `<ref_file .../>` para abrirlo con un clic. Origen: usuario abrio el log por error al buscar la guia de replicacion (2026-12-18).
