---
tipo: propuesta
proyecto: repositorios-digitales-uoh / editora
estado: vigente — objetivo del modelo de operación
creado: 2026-11-13
tags: [modelo-negocio, cuentas, identidad, acceso, uoh, idp]
---

# Modelo de operación de la plataforma — objetivo

A dónde va el modelo de negocio de Editora, fijado después de implementar
la separación de cuentas UOH (`09ba1a2`, 13-nov). Documento de destino,
no de estado actual: cada sección marca qué está hecho y qué depende de
decisión §17.

## 1. El negocio en una línea

Una plataforma institucional donde **publicar** (Editorial) y **leer**
(Biblioteca) son dos negocios distintos que comparten catálogo, sesión
y trazabilidad — con la identidad de la Universidad como proveedor
oficial de cuentas de lectura.

## 2. Los dos entornos de negocio

| Entorno | Dueño operativo | Producto | Usuario final |
|---|---|---|---|
| **Editorial** | Editor / equipo editorial | Proceso: postulación → publicación | Autores, comité, lectores del catálogo |
| **Biblioteca** | Biblioteca UOH | Acceso a texto completo digitalizado | Comunidad UOH autenticada |

Los entornos no se mezclan: colecciones, dashboard, listas y procesos
están separados por `procedencia`/`ambito`. Un libro editorial transita
la cinta OMP; uno de biblioteca nace publicado desde Koha.

## 3. Tipos de cuenta — dos niveles separados

### Nivel origen (implementado 13-nov)

- **Plataforma**: cuentas locales, cualquier dominio, credencial propia.
  Hoy el 100 % de las cuentas.
- **UOH**: cuentas con correo en dominio institucional — los 6 del
  selector «Organización» del IdP: `uoh.cl`, `pregrado.uoh.cl`,
  `postgrado.uoh.cl`, `ac.uoh.cl`, `docencia.uoh.cl`, `postdoc.uoh.cl`
  (más futuros `*.uoh.cl`). Se gestionan en un nivel aparte porque su
  ciclo de vida NO es de la plataforma: lo administra la Universidad
  (alta/baja de la cuenta, clave, 2FA).

### Nivel proveedor (destino — §17.9 pendiente)

Cómo se autentica la cuenta, no solo su dominio:

| Proveedor | Autenticación | Ciclo de vida |
|---|---|---|
| `local` | Clave propia en la BD | Admin de la plataforma |
| `uoh` (SAML/IdP COFRe) | Federado contra el IdP UOH | La Universidad |

**Regla destino**: una cuenta UOH con proveedor `uoh` no tiene clave
local — entra por el IdP. Las locales con correo `@*.uoh.cl` creadas
antes de la federación quedan como legado y se migran/vinculan al IdP
cuando exista (matching por correo).

## 4. Roles por función (modelo OMP, ampliado)

Los roles que el negocio necesita — hoy tenemos `admin`, `autor`,
`lector`, `user`; en gris los pendientes de §17:

| Rol | Puede | Estado |
|---|---|---|
| `lector` | leer texto institucional | ✅ |
| `autor` | postular, responder correcciones, versionar | ✅ |
| `admin` | todo el panel | ✅ |
| `editor` (de colección) | decide solo en sus colecciones | ⏳ §17.5 |
| `evaluador` (revisor/comité) | evalúa, no decide | ⏳ §17.5 |
| `catalogador` | solo entorno Biblioteca | ⏳ |

## 5. Niveles de acceso al contenido

- **Metadatos**: siempre públicos (ficha, cita, ISBN, Koha). Un catálogo
  con fichas escondidas no es catálogo.
- **Texto completo**: `publico` (cualquiera) o `institucional` (comunidad
  UOH autenticada — e-books licenciados y obras cubiertas por la
  excepción 71K de la Ley 17.336 solo dentro de la red institucional).
- **Trazabilidad**: cada apertura de texto institucional deja un evento
  append-only con minimización (correo + obra + instante; sin IP ni
  posición de lectura). Respuesta técnica a la restricción legal: no
  ocultamos el catálogo, controlamos la lectura y la registramos.

## 6. Qué NO es el modelo

- No es venta/distribución comercial: la línea UOH es acceso abierto
  (ONIX, derechos de venta y mercados de OMP quedan fuera — §9 del
  flujo de referencia).
- No es auto-registro: sin verificación de correo real (SMTP) una
  cuenta auto-creada no prueba pertenencia — las cuentas lector las
  da de alta Biblioteca hasta que el IdP pruebe la identidad.

## 7. Decisiones pendientes que destraban el resto

| # | Decisión | Desbloquea |
|---|---|---|
| §17.5 | Comité/evaluadores por obra | roles editor/evaluador, rondas formales |
| §17.9 | Identidad de lectores | proveedor `uoh`, SAML/COFRe con Sistemas |
| §17.7 | Escritura Koha / depósito .6 | write-back 856$u, visor en el repo |

## Referencia

- Dominios UOH verificados: captura del selector «Organización» del
  acceso institucional (13-nov).
- Clasificación implementada: `organizacionDe`/`origenDe` en
  `features/admin/usuarios/usuarios.ts` (front) — deriva el origen del
  dominio del correo, mismo criterio que el selector del IdP.
- Proceso editorial: [../referencias/flujo-editorial-omp.md](../referencias/flujo-editorial-omp.md)
- Propuesta madre: [propuesta-plataforma-pmv.md](propuesta-plataforma-pmv.md)
