# Log — Atalaya

Bitácora append-only. Tipos: HECHO / DECISIÓN / HIPÓTESIS / RIESGO.

## 2026-12-16 — Inicialización

- **DECISIÓN** — Nombre: **Atalaya** (torre de vigilancia en español — el producto vigila licitaciones por la empresa). Distintivo, pronunciable, sin colisión con productos NAMP existentes. Repo `atalaya`, envs `ATALAYA_*`, puertos 8086/4206/4006.
- **HECHO** — Derivación desde StarterCustomeKit v2 + renombrado mecánico completo (49 archivos: paquete Java `io.github.nicolasmp92.atalaya`, artifact, iconos, marca, títulos). Credenciales seed con convención unificada. Commit inicial en rama `main`.
- **HECHO** — API de Mercado Público verificada (detalle en [[MOC - Atalaya]]): existe, es gratuita, JSON por GET, requiere ticket por ClaveÚnica. Restricción: rechaza peticiones simultáneas.
- **DECISIÓN** — Alcance explícito del usuario: la app **gestiona preferencias de licitaciones** como parte del núcleo (no solo notifica) — CRUD de perfiles de interés por tenant.
- **HECHO** — Repo `Nicolasmp92/atalaya` (privado) creado vía API de GitHub con las credenciales del equipo y `main` pusheado. Nota operativa: el token vive en Git Credential Manager (Windows), accesible con `git credential-manager get` — no hace falta que el usuario cree repos a mano.
- **PENDIENTE (Niko)** — Solicitar ticket de API en desarrolladores.mercadopublico.cl con ClaveÚnica.

## 2026-12-16 — Línea vertical del PMV implementada

- **HECHO** — El dominio de licitaciones está completo de punta a punta: entidades `Licitacion`, `Oportunidad`, `Preferencia`, `MonitorEjecucion` + migración Flyway V2; `MpApiClient` serializado con backoff (la API rechaza simultáneas); `MatchingService` con normalización de tildes, regiones y montos; `MonitorService` programado + disparo manual en `POST /api/monitor/ejecutar`; `NotificacionService` por correo. Commit `4e6e720` en `main`.
- **HECHO** — Frontend: CRUD de preferencias en `/preferencias` (diálogo CDK, CSV de palabras clave/regiones, montos, activa/notifica) y bandeja de oportunidades en `/oportunidades` con triaje nueva → seguimiento → cotizada/descartada, chips de filtro y botón "Revisar ahora". Tipos de dominio en `features/<x>/models.ts` según el estándar.
- **HECHO** — Verificación verde completa: build + lint + 40/40 tests frontend (8 nuevos), `mvn test` 4/4 backend.
- **RIESGO** — Los heredocs de bash en Windows comen backslashes y truncan archivos largos (corrompieron `MatchingService` y `OportunidadesController` al escribirlos). Lección operativa: archivos de código grandes se escriben con la herramienta write, no con heredoc.
- **PENDIENTE** — Prueba real del monitor contra la API de Mercado Público con datos verdaderos (ticket de ejemplo de la documentación funciona). Requiere levantar backend local con Docker y observar una ejecución completa: detalle de licitaciones, matching, creación de oportunidades y correo.
- **PENDIENTE (Niko)** — Ticket propio de API en chilecompra.gob.cl/api con ClaveÚnica (el portal correcto; desarrolladores.mercadopublico.cl está muerto).

## 2026-12-16 — Primera ejecución real end-to-end del monitor ✅

- **HECHO** — Ciclo completo verificado contra la API real de Mercado Público: lista del día → prefiltrado por nombre → detalle → matching fino → oportunidad en BD → **correo enviado** (`notificada=true`). Datos reales en la bandeja: "Adquisición Insumos Centro Adulto Mayor" (Municipalidad de Castro), "INSUMOS CLINICOS CESFAM" (Municipalidad de Victoria). Ejecución limpia: 82 licitaciones revisadas, 8 oportunidades, error null.
- **HECHO** — Bug de correos encontrado en la primera corrida real: `MimeMessageHelper` con `multipart=false` hacía fallar `setText(texto, html)` — 22 oportunidades sin notificar. Corregido a `true` y verificado con envío real a nikolasmp92@gmail.com. Commit `a89caee`.
- **HECHO** — El ticket de ejemplo compartido satura la API con 429 constantes ("peticiones simultáneas" de otros usuarios públicos): backoff mejorado a exponencial con 5 reintentos. Aun así, ejecuciones de 3 días mueren a mitad de camino por contención — con el ticket propio esto debería desaparecer, y la tolerancia a ejecuciones parciales ya existe (las licitaciones cacheadas no se reprocesan).
- **RIESGO** — PostgreSQL nativo de Windows escucha en 5432 (pgAdmin instalado): el Docker de desarrollo debe mapear otro puerto (se usó 5440). Además los contenedores Docker Desktop en Windows dejan puertos zombie al removerlos — si un bind falla, cambiar de puerto es más rápido que pelear con el proxy.
- **GAP DE PRODUCTO detectado** — las licitaciones cacheadas no se re-evalúan cuando el usuario crea una preferencia NUEVA: el pipeline solo procesa licitaciones nuevas. Una preferencia creada hoy no descubre licitaciones de ayer ya cacheadas. Decidir: re-matching retroactivo al crear/editar preferencia (probablemente correcto para el PMV).
- **OBSERVACIÓN** — `fechaCierre` llega null en las oportunidades de prueba: verificar el formato real de `FechaCierre` en el detalle de la API (puede ser null genuino o parseo incompleto).
- **PENDIENTE (Niko)** — revisar la bandeja en http://localhost:4206 (login nikolasmp92@gmail.com) y los 2 correos de notificación que llegaron a Gmail.
