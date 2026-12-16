# Log — Atalaya

Bitácora append-only. Tipos: HECHO / DECISIÓN / HIPÓTESIS / RIESGO.

## 2026-12-16 — Inicialización

- **DECISIÓN** — Nombre: **Atalaya** (torre de vigilancia en español — el producto vigila licitaciones por la empresa). Distintivo, pronunciable, sin colisión con productos NAMP existentes. Repo `atalaya`, envs `ATALAYA_*`, puertos 8086/4206/4006.
- **HECHO** — Derivación desde StarterCustomeKit v2 + renombrado mecánico completo (49 archivos: paquete Java `io.github.nicolasmp92.atalaya`, artifact, iconos, marca, títulos). Credenciales seed con convención unificada. Commit inicial en rama `main`.
- **HECHO** — API de Mercado Público verificada (detalle en [[MOC - Atalaya]]): existe, es gratuita, JSON por GET, requiere ticket por ClaveÚnica. Restricción: rechaza peticiones simultáneas.
- **DECISIÓN** — Alcance explícito del usuario: la app **gestiona preferencias de licitaciones** como parte del núcleo (no solo notifica) — CRUD de perfiles de interés por tenant.
- **PENDIENTE (Niko)** — Solicitar ticket de API en desarrolladores.mercadopublico.cl con ClaveÚnica; crear repo `Nicolasmp92/atalaya` en GitHub (vacío) para push.
