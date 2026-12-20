---
tipo: plan
actualizado: 2026-12-19
tags: [desarrollo, auditoria, limpieza, pendiente]
---

# OPS — Auditoría y limpieza carpeta Desarrollo

## Propósito

Revisar `C:\Users\ferlu\Desktop\Desarrollo` para separar:

1. proyectos vigentes que no se tocan;
2. copias históricas respaldadas en GitHub;
3. código propio antiguo potencialmente rescatable;
4. plantillas, tutoriales, librerías y basura descargada antes de la era IA.

La regla de desambiguación acordada con el usuario es: **los repos que existen actualmente en su cuenta de GitHub se consideran vigentes sí o sí y no se tocan**.

## Estado verificado al 2026-12-09

La revisión fue solo read-only. No se movió, renombró ni borró nada.

Fuentes usadas:

- estructura y tamaños de `C:\Users\ferlu\Desktop\Desarrollo`;
- remotes en `.git/config` y comprobación con `git ls-remote`;
- `C:\Users\ferlu\Desktop\Desarrollo\PROYECTOS.md` como inventario operativo;
- API pública de GitHub solo como apoyo, sabiendo que no muestra repos privados.

Limitación importante: las fechas de modificación del filesystem no prueban antigüedad real, porque copiar o restaurar archivos puede cambiarlas.

## Clasificación preliminar

### 1. Vigentes / intocables

Tienen remote GitHub accesible y coinciden con el stack activo documentado:

- `Desarrollo\sck` → `Nicolasmp92/StarterCustomeKit`
- `Desarrollo\Frunexis` → `Nicolasmp92/Frunexis`
- `Desarrollo\sconect` → `Nicolasmp92/sconect`
- `Desarrollo\kaipetpoint` → `Nicolasmp92/kaipetpoint`
- `Desarrollo\namp-ingenieria` → `Nicolasmp92/namp-ingenieria`
- `Desarrollo\MP` → `Nicolasmp92/MP`
- `Desarrollo\Nicolasmp92.github.io` → `Nicolasmp92/Nicolasmp92.github.io`
- `Desarrollo\recos` → `Nicolasmp92/recos`
- `Desarrollo\dspace-cris-iplacex` → `Nicolasmp92/dspace-cris-iplacex`
- `Desarrollo\dspace-cris-kit` → `Nicolasmp92/dspace-cris-kit`

Caso especial: `gym-backend` existe en `CjlopezCorrea/gym-backend`, pero parece colaboración/proyecto de tercero; no clasificar automáticamente como propio.

### 2. Respaldados en GitHub, pero probablemente duplicados históricos

No tocar todavía, pero tampoco tratar como tesoro único sin comparar antes:

- `Portafolio\cafe`
- `Portafolio\Ccomercio`
- `Portafolio\Colegio-Angeles`
- `Portafolio\Nicolasmp92.github.io`
- `Portafolio\SConect`
- `Portafolio\tierrafertil`
- `Portafolio\auth-utils`
- varios dentro de `B&A\proyectos`: `Recos`, `DatosColtauco`, `TecnoCofe`, `configuraciones`, microservicios.

Se observaron duplicados anidados como:

- `B&A\proyectos\Colegio-Angeles\Colegio-Angeles`
- `B&A\proyectos\DatosColtauco\DatosColtauco`

Estos son candidatos a deduplicación solo después de comprobar que no tengan cambios locales sin subir.

### 3. Basura o templates con alta confianza

Candidatos fuertes a limpieza, pendientes de aprobación humana:

| Ruta | Tamaño aprox. | Motivo |
|---|---:|---|
| `varios\codigos\PLANTILLAS` | 216 MB | plantillas, zips, PrestaShop/Mobirise, material 2005–2019 |
| `varios\codigos\PLANTILLAS BOOTSTAP` | 105 MB | templates Bootstrap antiguos |
| `varios\codigos\videos tutoriales` | 174 MB | videos de tutoriales; incluye material no relacionado |
| `varios\joomla` | 44 MB | paquete Joomla 3.8 de 2017 |
| `varios\codigos\jquery plugin` | 9 MB | plugins jQuery antiguos |
| `Portafolio\Proyectos Personales\buscador con aajax` | 628 MB | casi todo son MP4 de tutorial AJAX |
| plugins sueltos (`particles.js`, efectos de nieve, calendarios) | menor | librerías re-descargables/obsoletas |

Subtotal aproximado de candidatos fuertes: **1,1–1,2 GB**.

### 4. Material viejo potencialmente rescatable

No clasificar como basura sin revisión fina:

- `chilean`
- `vinamalva`
- `cesfan`
- `consuinfdesign`
- `Manos de Ohiggins`
- `sistematurnos`
- versiones antiguas de `tierrafertil`

Posible valor: textos, logos, imágenes, diseño, ideas de negocio o código propio histórico.

## Decisiones humanas pendientes

1. Confirmar si las cuentas/owners `Nicolasmp92`, `Ferluzi` e `ihadanotheridea` son todas del usuario y por tanto cuentan como “mi GitHub”.
2. Definir si “no se tocan” significa:
   - **opción recomendada:** no tocar repos remotos ni copias principales, pero sí permitir limpieza de duplicados históricos después de comprobar cambios locales;
   - opción estricta: no tocar ninguna carpeta local cuyo remote exista.
3. Decidir objetivo final: rescatar conocimiento, conservar histórico o liberar espacio.

## Siguiente paso concreto

Cuando se retome:

1. confirmar las tres decisiones humanas anteriores;
2. generar inventario read-only por carpeta con columnas: ruta, tamaño, remote, estado Git, remote existe, último commit, cambios locales sin subir, duplicados y recomendación;
3. revisar primero `varios`, `Portafolio\Proyectos Personales` y `B&A`;
4. producir una lista de limpieza separada en `candidatos_basura`, `candidatos_deduplicar`, `rescatar` e `intocables`;
5. no borrar nada hasta que el usuario apruebe esa lista explícitamente.

## Riesgos

- Un remote vivo no garantiza que la copia local no tenga trabajo sin subir.
- `NYEinformatica` apunta al mismo remote que `namp-ingenieria`; puede estar mal configurado o ser una copia derivada.
- `Nicolasmp92/SConect` y `Nicolasmp92/sconect` pueden resolverse como el mismo repo por insensibilidad de mayúsculas/minúsculas en GitHub.
- El tamaño observado excluyó dependencias como `.git`, `node_modules`, `.angular`, `dist`, `build`, `vendor` y `bower_components`; el uso real en disco puede ser mayor.

## Ejecución 2026-12-19 — primera tanda aplicada

Decisiones del usuario aplicadas:

- **tierrafertil RESCATADO** — consolidado en `Desarrollo/tierrafertil/` con 3 versiones (web estática git, app PHP legacy, backup sitio live). Reclasificado como cliente potencial vía modernización → ver [[MOC - Tierrafertil]].
- **ELIMINADO definitivo**: resto de `varios/` (~1,1 GB de plantillas/templates/videos tutorial 2005-2019), `Portafolio/chilean` (cliente nació y murió), `Portafolio/sistematurnos`, `Portafolio/Proyectos Personales` (respaldo duplicado del portafolio, incl. ~628 MB de MP4s AJAX), `Portafolio/pruebas` (vault pre-IA mutado), `Portafolio/SConect` (versión vieja; sus 4 commits sin push respaldados en bundle en `Desktop/_respaldos-limpieza-desarrollo/SConect-portafolio-2024-2025.bundle` antes de borrar).
- **CONSERVADO en Portafolio/**: `Colegio-Angeles` (vigente, empresa amigo B&A), `consuinfdesign` (primera namp.cl, valor histórico), `Manos de Ohiggins` (proyecto de título), `Nicolasmp92` (config perfil GitHub), `Nicolasmp92.github.io` (portafolio vigente).
- **Manos de Ohiggins** también existía dentro de varios — copias idénticas salvo metadata macOS; sobrevive la de Portafolio.
- Incidencia técnica: `Portafolio/tierrafertil/.git` resistía el move (permisos Windows); resuelto con robocopy + borrado, repo verificado intacto con su cambio sin commit preservado.

Pendiente de decisión (no preguntado aún): `Portafolio/cafe` (antecesor de BeanFlow, remote Ferluzi/cafe, 3 archivos sin commit), `Portafolio/Ccomercio` (antecesor de Sconect, 1 archivo sin commit), `Portafolio/auth-utils`. El usuario los mencionó como equivalencias pero no ordenó eliminarlos.

## Ejecución 2026-12-19 (2ª tanda) — resto de Portafolio resuelto

- **ELIMINADO**: `consuinfdesign` (era solo nostalgia — usuario), `Ccomercio`, `Manos de Ohiggins` (el usuario decidió que también se va, pese a ser su proyecto de título), `cafe`, `auth-utils`. Resguardos en bundle antes de borrar: `cafe` (tenía commits sin push + `libreria/` y `ms-seguridad-util/` sin trackear) y `Ccomercio` (README modificado) en `Desktop/_respaldos-limpieza-desarrollo/`.
- **Nicolasmp92 MOVIDO a raíz de Desarrollo** — confirmado como el home del perfil GitHub (`Nicolasmp92/Nicolasmp92` existe en GitHub). README local ≈ idéntico al live (solo CRLF). Copia local mal configurada (remote apunta a Ccomercio, master sin commits) — recomendado re-clonar. Tarea de modernización creada: [[GH - Modernizar perfil GitHub]].
- **Portafolio/ queda casi vacío**: solo `Colegio-Angeles` (vigente B&A), `Nicolasmp92.github.io` (portafolio vigente) — evaluar en próxima tanda si la carpeta contenedora desaparece.

## Ejecución 2026-12-19 (3ª tanda) — Portafolio/ desaparece

- `Colegio-Angeles` (vigente B&A) subido a raíz de Desarrollo.
- El duplicado viejo de `Nicolasmp92.github.io` dentro de Portafolio tenía 25 archivos modificados sin commit de enero 2025 (rediseño de componentes Angular) — respaldados como commit WIP en `portafolio-web-duplicado-wip.bundle` antes de borrar; la copia vigente (raíz, nov-2026) sigue intacta. `Portafolio/` eliminado. **La carpeta deja de existir.**
- Estado final de Desarrollo: solo proyectos vigentes/clasificados — B&A, Colegio-Angeles, Frunexis, MP, NYEinformatica (pendiente evaluación), Nicolasmp92, Nicolasmp92.github.io, dspace-cris-iplacex, dspace-cris-kit, editora, gym, kaipetpoint, namp-ingenieria, recos, sck, sconect, tierrafertil.
- Pendiente siguiente tanda: B&A (duplicados anidados detectados en la auditoría inicial) y NYEinformatica (apunta al mismo remote que namp-ingenieria).

## Ejecución 2026-12-19 (4ª tanda) — Colegio-Angeles consolidado en B&A

- El usuario aclaró que Colegio-Angeles es de la empresa de su amigo (**B&A**), no proyecto propio. Existían dos copias: la de raíz/post-Portafolio (commit jul-2024, limpia) y `B&A/proyectos/Colegio-Angeles` (commit mar-2024, 330 "cambios" que eran puro caché `.angular/` + duplicado anidado vacío). Rescatado `WEB - HOME .pdf` (único archivo exclusivo de la copia vieja, material de diseño) y eliminada la copia vieja. La copia nueva quedó movida a `B&A/proyectos/Colegio-Angeles` — git verificado intacto en `60232ab`. Mismo workaround robocopy por permisos de `.git` en Windows.
- Además: pull a `Nicolasmp92.github.io` raíz — `main` ya estaba al día (último commit 26-nov); solo se actualizó la referencia remota de `gh-pages`.
