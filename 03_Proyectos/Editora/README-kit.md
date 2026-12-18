# Editora-Kit

Paquete replicable de la plataforma editorial para adaptar a otra
institución. Contiene **diseño de marca y modelo de negocio** —
deliberadamente **sin backend ni integraciones** (Koha, OAI-PMH, IdP,
repositorio de libros quedan fuera; cada institución decide las suyas).

## Contenido

| Ruta | Qué es |
|---|---|
| `marca/Logo Editorial/` | Logo en CMYK (imprenta: azul/blanco/negro, .ai + .pdf) y RGB web (svg + png) |
| `marca/favicon/` | Set completo de favicons (ico, 16–512 px, apple-touch) |
| `docs/propuestas/propuesta-plataforma-pmv.md` | Propuesta PMV: modelo de negocio (open source + donación + servicios), roles, roadmap, riesgos, §17 decisiones pendientes |
| `docs/propuestas/modelo-operacion-plataforma.md` | Modelo de operación de la plataforma |
| `docs/2026-10-27-reunion-jefaturas-alcance-ampliado.md` | Alcance: editorial + digitalización de biblioteca |
| `docs/flujo-editorial-omp.md` | Flujo editorial de referencia (OMP) |

## Pendiente para completar la réplica

- **Frontend Angular** (el diseño real de la app): repo privado
  `NicolasMP-UOH/editora-uoh`, copia de trabajo en el ASUS
  (`~/Escritorio/Desarrollo/editora-uoh`). Traer el `frontend/` —
  o montarlo sobre `StarterCustomeKit`, que ya comparte el sistema
  visual (Tailwind 4, tokens UOH, componentes canónicos).
- **Media kit extra**: `04-MEDIA KIT/EDITORA/marca-web/` en el repo
  UOH tiene sellos institucionales UOH (CNA, CUE, CRUCH) — **no se
  copiaron**: son marca UOH, reemplazar por los de la institución
  destino.

## Adaptar a otra institución

1. Cambiar logos/paleta en `marca/` por la identidad destino.
2. Re-leer §17 de la propuesta: las 9 decisiones se renegocian con la
   nueva jefatura.
3. Las integraciones se rediseñan desde cero según sus sistemas
   (no hay nada que desacoplar: no se copió código).
