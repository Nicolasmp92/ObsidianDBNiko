---
tipo: referencia
estado: vigente
creado: 2026-12-06
tags: [iplacex, branding, media-kit, frontend]
---

# Branding IPLACEX — media kit extraído de iplacex.cl

Scraping del sitio institucional (2026-12-06) para el tema `iplacex` del lab
`dspace-cris-iplacex`. Fuente: variables CSS `--wp--preset--color--ipla-*` y
assets públicos de WordPress.

## Paleta oficial

| Token | Hex | Uso |
|---|---|---|
| `ipla-blue` | `#060631` | Navy institucional — header, navbar, footer, hero |
| `accent` | `#2B2964` | Índigo — capas secundarias, navbar expandible |
| `accent-light` | `#3B3974` | Índigo claro — menús desplegables |
| `ipla-link-blue` | `#3693E8` | Links |
| `accessible-blue` | `#1C3FAA` | Hover de links (contraste AA) |
| `ipla-orange` (CTA) | `#FF6900` | Naranjo — solo acento/CTA |
| `ipla-purple` | `#9966CB` | Escuela Informática |
| `ipla-soft-blue` | `#E6E6EF` | Fondos suaves |
| `ipla-gray` | `#F4F4F5` | Fondo secciones |
| `ipla-black` | `#231F20` | Texto principal |
| `ipla-text-darkgray` | `#575756` | Texto secundario |

Colores por escuela (si se thema por colección): Adm. y Negocios `#606CAC`,
Construcción `#680E4B`, Desarrollo Social `#DB4A4A`, Educación `#F7785A`,
Gastronomía `#1B9789`, Informática `#9966CB`, Salud `#00A7E1`, Tecnología `#007EA7`.

## Tipografía

**Montserrat** (variable, pesos 100-900). Self-hosted en el tema:
`assets/iplacex/fonts/montserrat-{latin,latin-ext}.woff2`.

## Assets descargados

En `frontend/src/themes/iplacex/assets/` del repo `Nicolasmp92/dspace-cris-iplacex`:

| Archivo | Origen |
|---|---|
| `images/iplacex-logo.svg` | Derivado del blanco: `fill="white"`→`#060631` (el "color" publicado es una variante lavada; no existe logo color oficial en wp-content) |
| `images/iplacex-logo-blanco.svg` | `uploads/2024/02/Iplacex-Logo-blanco.svg` |
| `images/favicon.png` | `uploads/2024/08/favicon-96x96-1.png` |
| `images/hero-banner.webp` | `uploads/2026/09/Mooc__1920x767.webp` |

Otros assets disponibles si hacen falta: banners Admisión 2027 (3 variantes
1920x767), logos acreditación CNA-2030 y DEAC, íconos SVG por escuela —
mismo patrón `uploads/YYYY/MM/…` en `www.iplacex.cl/blobwebiplacex02d7ad64d7/`.

## Regla de uso

Header/footer navy → logo **blanco**. Fondos claros → logo color. El naranjo
`#FF6900` se reserva para CTAs y hover; no usar como fondo de bloques.
