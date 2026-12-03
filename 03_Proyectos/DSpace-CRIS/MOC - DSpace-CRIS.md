---
tipo: proyecto
proyecto: dspace-cris
estado: pipeline
actualizado: 2026-12-03
tags: [dspace-cris, cris, repositorio-institucional, trabajo-externo, docker]
---

# MOC — DSpace-CRIS (producto de arranque rápido)

Trabajo independiente de la línea UOH. Nació por un encargo externo de
instalación y puesta en marcha, pero **el producto real es el kit
reutilizable**: metodología + receta + baseline de cumplimiento chileno
(ANID/OpenAIRE/COAR) para que el próximo encargo similar sea rápido.
Reutiliza el conocimiento de la bitácora del lab UOH con frontera estricta:
**cero datos ni configuración UOH**.

## Navegación por necesidad

- **Quiero ver qué pasó** → `log.md` de esta carpeta
- **Quiero la tabla fecha/actividad/evidencia** → `registro_actividades.md`
- **Quiero la metodología de trabajo por fases** → `METODOLOGIA.md`
- **Quiero el estándar chileno exigible (ANID)** → `ESTANDARES-CL.md`
- **Quiero decirle al cliente qué datos entregar** → `DATOS-CLIENTE.md` (enviable tal cual)
- **Quiero el brief del cliente (quién es, qué produce, qué preguntar)** → `CLIENTE-IPLACEX.md`
- **Quiero la receta de instalación probada** → `INSTALACION.md`
- **Quiero el lab IPLACEX (compose + tema)** → repo `Nicolasmp92/dspace-cris-iplacex` / local `C:\Users\ferlu\Desktop\Desarrollo\dspace-cris-iplacex`
- **Quiero la fuente de conocimiento UOH** → `C:\Users\Niko\Desktop\repositorios-digitales-uoh\DSPACE-CRIS\` (log.md, docs/servidor, docs/tutoriales, docs/referencias)

## Ficha

- **Cliente:** IPLACEX — Paula Vega (`pvega@iplacex.cl`), referida por Bernardo. Reunión realizada **2026-12-03**: encargo = cotización por tiers (entrega enero 2027) + desarrollo parcial = front IPLACEX sobre lab
- **Repo del kit:** `C:\Users\Niko\Desktop\Desarrollo\dspace-cris-kit` → GitHub `Nicolasmp92/dspace-cris-kit` (privado) — los 4 docs del producto versionados y públicos para el usuario
- **Repo/código lab:** `Nicolasmp92/dspace-cris-iplacex` (privado) — repo thin con compose + tema `iplacex` + override VPS; corre igual en PC casa y en Dokploy. Reemplaza al lab local `C:\Users\Niko\dspace-cris-lab` como base del trabajo IPLACEX (ese lab era UOH y este equipo no corre Docker)
- **Stack:** DSpace-CRIS **2025.02.01.02** (= DSpace 9.2) vía Docker Compose — backend REST :8080, Angular dev :4000, PostgreSQL 15 :5432, Solr :8983, CLI por `docker-compose-cli.yml`
- **Base de conocimiento:** `repositorios-digitales-uoh/DSPACE-CRIS/` (bitácora: cargas, entidades, metadatos, ANID, servidor, frontend UOH en prod)

## Pendientes destacados (detalle en log.md)

- **Levantar el lab IPLACEX** — `git clone` del repo en PC casa o VPS → `cp .env.example .env` → `docker compose up -d` → admin + `initialize-entities` ×2 + `mock-estructura.sh` (pasos en README del repo)
- **Cotización 3 tiers** (borrador listo → entrega enero 2027): MVP $3,8M / datos $2,0M / producción $1,2M = $7,0M — valores de referencia por confirmar antes del envío a Paula
- **Deploy VPS** — decidir DNS (`demo-iplacex.namp.cl` + `api-demo-iplacex.namp.cl`), `TRAEFIK_NETWORK`, y aplicar `docker-compose.vps.yml`
- **Correo empresa** — buzón `@namp.cl` (Zoho free) + SMTP transaccional (Brevo/Resend): bloque `mail__*` ya comentado en el compose del lab
- Definir con el cliente: volumen inicial de datos, responsable de curación, dominio final del repositorio
