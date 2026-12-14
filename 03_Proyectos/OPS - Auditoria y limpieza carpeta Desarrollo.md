---
tipo: plan
actualizado: 2026-12-09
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
