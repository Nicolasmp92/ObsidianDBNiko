---
tipo: roadmap
proyecto: dspace-cris-iplacex
actualizado: 2026-12-16
tags: [iplacex, dspace-cris, vps, deploy, github-actions, dokploy]
---

# Roadmap — Deploy VPS automatizado IPLACEX

Objetivo: dejar el demo IPLACEX corriendo en el VPS NAMP con HTTPS, inicialización
CRIS verificada y deploy automatizado desde GitHub, sin depender de Docker en NIKO-NOTE.

## Decisión base

- **Destino:** VPS Hostinger NAMP (`200.141.25.56`, Ubuntu 24.04, Docker 29.9.x,
  Compose v5.6.1, red externa `dokploy-network`).
- **Estrategia recomendada:** GitHub Actions + SSH + `git bundle` + Docker Compose.
  Se parece al flujo de MP por usar GitHub Actions, pero en vez de subir estáticos
  por FTP actualiza el repo en el VPS y ejecuta compose.
- **No usar como mecanismo principal:** auto-deploy ciego de Dokploy. Puede servir
  como panel/respaldo, pero el token GitHub de instalaciones Dokploy ya ha expirado
  antes en otros proyectos y el workflow SSH queda bajo control del repo.
- **Actualización 2026-12-16:** Docker ya está operativo en NIKO-NOTE/ASUS TUF
  (server 29.9.2), por lo que la restricción anterior quedó superada. Se mantiene
  la regla de no compilar Angular en el VPS; Docker local puede usarse para
  inspección y pruebas controladas sin comprometer el sistema.
- **Lección VPS 2026-12-11:** Angular no debe compilarse en el VPS. El workflow
  construye `dist` production en GitHub Actions y el contenedor solo ejecuta
  Node; para reemplazar mounts en override se usa `!override`, no `!reset`.

## Estado inicial verificado

- Repo local: `C:\Users\ferlu\Desktop\Desarrollo\dspace-cris-iplacex`.
- Repo GitHub: `Nicolasmp92/dspace-cris-iplacex` privado.
- `main` local/remoto sincronizados en `665308e`: incluye endurecimiento VPS/mock
  (`d2181ba`), idempotencia HAL (`566638d`) y workflow automatizado (`665308e`).
- Script mock validado contra API simulada: 4 comunidades + 6 colecciones, segunda
  pasada idempotente. Falta validación contra DSpace real.
- VPS accesible desde este equipo con `niko@200.141.25.56` y llave local.
- VPS tiene red `dokploy-network`; DNS `demo-iplacex.namp.cl` y
  `api-demo-iplacex.namp.cl` ya resuelven a `200.141.25.56` en modo DNS only.
- Este equipo no tiene alias `ssh vps`; usar el host/IP explícito o crear alias.
- Este equipo no tiene `gh` CLI instalado; los secrets iniciales pueden cargarse
  por interfaz web de GitHub o instalando/configurando `gh` después.

## Reglas operativas

1. Nunca versionar `.env`, claves SSH, tokens ni contraseñas.
2. No imprimir secretos en chat ni logs; usar GitHub Secrets o archivos locales
   protegidos con permisos restringidos.
3. El deploy automatizado no debe sobrescribir `.env` del VPS salvo que exista
   una plantilla de secrets explícita y versionada como mecanismo deliberado.
4. En Cloudflare los registros quedan en modo **DNS only** para no interferir con
   Traefik/Let's Encrypt.
5. Antes del primer cambio en VPS, registrar estado previo y ruta de rollback.
6. Todo deploy debe terminar con healthcheck; un deploy sin healthcheck no se
   considera completado.
7. La estructura mock es removible; no es data del cliente ni producción final.

## Fase 0 — Preparar el repo para automatización

**Meta:** `main` remoto contiene la base mergeada y el workflow de deploy existe.

- [x] Push de los commits pendientes `d2181ba` y `566638d`.
- [x] Crear `.github/workflows/deploy-vps.yml` con disparadores:
  - `push` a `main`;
  - `workflow_dispatch` para redeploy manual/rollback controlado.
- [x] Crear script de apoyo server-side: `scripts/deploy-vps-remote.sh`.
- [x] Definir comportamiento del workflow:
  1. checkout completo;
  2. crear `git bundle` del commit exacto;
  3. copiar bundle por SSH/SCP al VPS;
  4. actualizar el repo espejo en `/home/niko/iplacex-demo`;
  5. ejecutar `docker compose pull`;
  6. ejecutar `docker compose -f docker-compose.yml -f docker-compose.vps.yml up -d`;
  7. healthcheck interno y público.
- [x] Validar YAML y bash localmente sin ejecutar deploy.
- [x] Commit y push de la automatización: `665308e`.

**Gate:** workflow sintácticamente válido, secrets identificados y ningún secreto
en el repo.

## Fase 1 — Identidad SSH dedicada de deploy

**Meta:** GitHub Actions puede entrar al VPS sin usar la llave personal del usuario.

- [x] Generar par de llaves dedicado `iplacex-github-deploy-ed25519`.
- [x] Agregar solo la llave pública a `/home/niko/.ssh/authorized_keys` del VPS.
- [x] Guardar la privada en GitHub Secrets como `VPS_SSH_KEY`.
- [x] Configurar secrets:
  - `VPS_HOST=200.141.25.56` o hostname equivalente;
  - `VPS_USER=niko`;
  - `VPS_SSH_KEY` contenido privado;
  - `VPS_KNOWN_HOSTS` fingerprint/host key;
  - `VPS_DEPLOY_PATH` no requerido por ahora; workflow fija `/home/niko/iplacex-demo`.
- [x] Probar conexión desde runner; el deploy remoto comprobó SSH/SCP y Docker Compose.
- [x] Registrar en bitácora huella pública, fecha y dueño. No registrar la privada.

**Gate:** login de la llave dedicada funciona y la llave personal no se copió a
GitHub.

**Riesgo aceptado:** el usuario `niko` pertenece al grupo docker; controlar Docker
equivale operativamente a alto privilegio. Mitigación: llave dedicada, revocable
de forma independiente y solo en GitHub Secrets del repo privado.

## Fase 2 — DNS y entrada HTTPS

**Meta:** Traefik puede emitir certificados y enrutar el demo.

- [x] Crear en Cloudflare registro A `demo-iplacex` → `200.141.25.56`, DNS only.
- [x] Crear registro A `api-demo-iplacex` → `200.141.25.56`, DNS only.
- [x] Verificar resolución externa:
  - `demo-iplacex.namp.cl`
  - `api-demo-iplacex.namp.cl`
- [x] Confirmar que las etiquetas Traefik del override usan:
  - `UI_HOST=demo-iplacex.namp.cl`
  - `API_HOST=api-demo-iplacex.namp.cl`
  - `TRAEFIK_NETWORK=dokploy-network`
- [x] Confirmar que backend/frontend no publican puertos host en VPS (`!reset []`).

**Gate:** ambos DNS resuelven al VPS y no hay proxy naranja activo.

## Fase 3 — Bootstrap controlado del VPS

**Meta:** existe una copia de trabajo server-side lista para recibir deploys.

- [x] Crear `/home/niko/iplacex-demo` en VPS.
- [x] Clonar o inicializar el repo desde el primer `git bundle` del workflow.
- [x] Crear `.env` de producción/demo en el VPS, fuera de git, con:
  - `COMPOSE_PROJECT_NAME=iplacexlab`
  - `DSPACE_SERVER_URL=https://api-demo-iplacex.namp.cl/server`
  - `DSPACE_UI_URL=https://demo-iplacex.namp.cl`
  - `DSPACE_REST_SSL=true`
  - `DSPACE_REST_HOST=api-demo-iplacex.namp.cl`
  - `DSPACE_REST_PORT=443`
  - `DSPACE_UI_SSL=false` porque Traefik termina TLS
  - `DSPACE_REST_SSRBASEURL=http://dspace:8080/server`
  - `TRAEFIK_NETWORK=dokploy-network`
  - `UI_HOST`/`API_HOST`
  - `DB_PASSWORD` aleatorio no reutilizado
  - `TRUSTED_IPS` incluyendo subred interna compose y subred real de Traefik
- [x] Verificar subred real de `dokploy-network` antes de fijar `TRUSTED_IPS` (`10.0.1.0/24`).
- [x] Ejecutar primer `docker compose pull` y primer `up -d`.
- [x] Observar logs de backend, frontend, PostgreSQL y Solr.

**Gate:** contenedores arriba, sin puertos internos expuestos y certificados
Let's Encrypt emitidos.

## Fase 4 — Inicialización DSpace-CRIS real

**Meta:** instancia demo inicializada y validada end-to-end.

- [x] Crear administrador inicial con clave generada; no pegarla en chat.
- [x] Ejecutar dos inicializaciones con rutas absolutas:
  - `/dspace/config/entities/relationship-types.xml`
  - `/dspace/config/entities/correction-relationship-types.xml`
- [x] Verificar conteos esperados: `entity_type=13`, `relationship_type=22`.
  - `entity_type = 13`
  - `relationship_type = 22`
- [x] Ejecutar `scripts/mock-estructura.sh` contra la API real.
- [x] Ejecutar una segunda pasada y confirmar idempotencia real.
- [x] Reindexar discovery si corresponde.
- [x] Revisar visualmente:
  - home carga por HTTPS;
  - branding IPLACEX;
  - navbar;
  - footer;
  - comunidades y colecciones mock.
- [x] Registrar evidencia textual en bitácora.

**Gate:** API + UI públicos responden y la estructura mock existe sin duplicados.

## Fase 5 — Automatización continua

**Meta:** cada push a `main` actualiza el demo de forma controlada.

- [x] Ejecutar primer deploy automático completo; run #5 exitoso en 28s con commit `f7e58ea`.
- [x] Confirmar que el VPS queda en el SHA exacto del commit de GitHub (`f7e58ea`).
- [x] Confirmar healthchecks internos:
  - contenedores activos;
  - backend REST responde;
  - frontend responde.
- [x] Confirmar healthchecks públicos:
  - `https://api-demo-iplacex.namp.cl/server/api`
  - `https://demo-iplacex.namp.cl`
- [x] Documentar comportamiento ante fallo: workflow rojo + no promover commit; lección #16: un verde rápido sin rebuild no prueba artefacto nuevo.
- [ ] Definir si el deploy será automático siempre o requerirá `workflow_dispatch`
  para cambios sensibles.

**Gate:** un push real produce deploy verde verificable.

## Fase 6 — Operación, respaldo y monitoreo

**Meta:** el demo queda operable sin depender de memoria manual.

- [x] Agregar backup diario PostgreSQL (`pg_dump -Fc`) con retención de 14 días.
- [x] Incluir assetstore en la estrategia de respaldo; Solr queda reconstruible por reindexación.
- [ ] Decidir copia externa: PC casa, otro VPS o storage cloud.
- [x] Crear monitores Uptime Kuma:
  - UI HTTPS;
  - API REST;
  - opcionalmente OAI-PMH.
- [x] Confirmar restart automático tras reboot VPS (`unless-stopped` + Docker habilitado).
- [x] Documentar comandos de operación/backup en README.
- [x] Revisar consumo RAM/disco del VPS: RAM disponible ~1,9 GB y disco 25% usado al 2026-12-11;
  vigilar porque convive con otros demos.

**Gate:** backup programado, monitor verde y recuperación documentada.

## Fase 7 — Rollback y seguridad

**Meta:** poder volver atrás sin improvisación.

- [ ] Documentar rollback a commit anterior:
  1. obtener SHA bueno;
  2. redeploy manual/dispatch con ese SHA;
  3. compose up;
  4. healthcheck.
- [ ] Probar rollback una vez con commit trivial.
- [ ] Revisar que DB, Solr y backend no exponen puertos al host.
- [ ] Rotar clave de admin inicial después de validar.
- [ ] Definir política para SMTP/correo transaccional.
- [ ] Decidir si demo requiere bloqueo básico o aviso visible de “demo/mock”.

**Gate:** rollback ejecutado o al menos ensayado en procedimiento controlado.

## Fase 8 — Preparación para cliente

**Meta:** convertir el demo técnico en pieza presentable a IPLACEX.

- [ ] Revisar demo completa con criterio comercial, no solo técnico.
- [ ] Preparar recorrido de venta: home → comunidades → colecciones → búsqueda →
  perfil/entidades si aplica.
- [ ] Alinear mensaje con cotización R2: MVP primero, datos/gobierno después,
  producción/soporte como continuidad.
- [ ] Definir qué partes mock se muestran y cuáles se ocultan.
- [ ] Recoger feedback y transformarlo en backlog de Tier 1.

**Gate:** demo presentable sin explicaciones internas de infraestructura.

## Rollback general

Si un deploy rompe el demo:

1. No hacer cambios adicionales a ciegas.
2. Revisar logs del contenedor afectado.
3. Si es fallo de código/config reciente, volver al SHA anterior conocido.
4. Ejecutar compose con el override VPS.
5. Verificar healthchecks antes de declarar recuperado.
6. Registrar causa raíz y aprendizaje en `log.md`.

Si la falla es de certificado/DNS, no redeployar código: revisar Cloudflare,
Traefik y labels primero.

## Próximas 5 acciones concretas

1. Push de `d2181ba` y `566638d` a `Nicolasmp92/dspace-cris-iplacex`.
2. Crear workflow `.github/workflows/deploy-vps.yml`.
3. Crear llave SSH dedicada y secrets GitHub.
4. Crear DNS `demo-iplacex` y `api-demo-iplacex` en Cloudflare.
5. Hacer bootstrap del directorio `/home/niko/iplacex-demo` y `.env` en VPS.

## Dueños y autorizaciones necesarias

- **Usuario:** confirmar push inicial, crear/aprobar registros DNS Cloudflare y
  autorizar generación/instalación de llave dedicada de deploy.
- **Devin/agente:** preparar workflow, scripts, validaciones, bitácora y ejecutar
  deploy cuando el usuario autorice credenciales/DNS.
- **IPLACEX/Paula:** no interviene en esta fase; entra cuando el demo esté listo
  para revisión comercial.

