---
tipo: proyecto
proyecto: iplacex-biblioteca
estado: activo
creado: 2026-12-20
tags: [iplacex, biblioteca, portal, bibliografias, cotizacion]
---

# IPLACEX-Biblioteca — plataforma digital de Biblioteca

Segunda línea de trabajo con IPLACEX (la primera es el repositorio
DSpace-CRIS). Cubre dos piezas del programa de modernización:
**sistema de bibliografías curriculares** y **portal de biblioteca**.

NOTA DE NOMENCLATURA (decisión usuario 2026-12-21): NO usar "módulos"
ni números — las piezas tienen nombre y se citan así: **CRIS**,
**PortalBiblioteca**, **Bibliografías**. La numeración histórica
módulo 1/2/3 queda descontinuada también en documentación interna.

## Navegación por necesidad

- **Quiero la bitácora** → `log.md`
- **Quiero la cotización combinada 2026-006** → fuente en
  `entregas/cotizacion/`; snapshot en
  `02_Outputs/IPLACEX-Biblioteca/2026-12-20-cotizacion-programa/`
- **Quiero ver los mockups** → `entregas/mockups/` — servir la carpeta
  por HTTP (`python -m http.server`) y abrir `index.html`
- **Quiero los datos reales extraídos** → `insumos/` (HTML crudo +
  corpus JSON estructurado, 10.057 referencias)
- **Quiero el expediente comercial del cliente** →
  `../DSpace-CRIS/clientes/IPLACEX/` (MOC, registro, roadmaps)
- **Quiero las cotizaciones históricas reemplazadas** →
  `02_Outputs/Bibliografias-IPLACEX/2026-12-16-cotizacion/` (2026-004 y
  2026-005, nunca enviadas, conservadas como referencia)

## Estado

- Cotización 2026-006 generada y verificada (PDF 5 páginas, módulos con
  precio independiente). **Borrador — no enviar antes de enero 2027**;
  se presenta con la respuesta de la 2026-003 o en la reunión de
  seguimiento, idealmente con demo del mock.
- Mockups verificados (Playwright 1366/390, sin overflow ni errores).
- Abierto: encuadre final según si Paula pidió estas piezas o es
  propuesta proactiva.
