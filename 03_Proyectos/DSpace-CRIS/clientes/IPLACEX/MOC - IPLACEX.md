---
tipo: proyecto
proyecto: dspace-cris-iplacex
estado: activo
actualizado: 2026-12-11
tags: [dspace-cris, iplacex, cliente, repositorio-institucional]
---

# MOC — IPLACEX (instancia DSpace-CRIS)

IPLACEX es la primera instancia/cliente de la línea de producto DSpace-CRIS.
El conocimiento general reusable vive en el MOC padre; aquí queda solo lo
específico del cliente: relación comercial, alcance, insumos, entregas y lab.

## Navegación por necesidad

- **Quiero el brief del cliente** → `CLIENTE-IPLACEX.md`
- **Quiero ver qué pasó con IPLACEX** → `log.md` de esta carpeta
- **Quiero la tabla fecha/actividad/evidencia** → `registro_actividades.md`
- **Quiero el plan de deploy VPS automatizado** → `ROADMAP-DEPLOY-VPS.md`
- **Quiero saber qué debe hacer manualmente el usuario para el deploy** → `ACCIONES-USUARIO-DEPLOY-VPS.md`
- **Quiero editar la cotización** → `entregas/cotizacion/cotizacion-iplacex.html`
- **Quiero el snapshot entregable** → `02_Outputs/DSpace-CRIS/IPLACEX/2026-12-09-cotizacion/`
- **Quiero el código del lab** → repo `Nicolasmp92/dspace-cris-iplacex` / local `C:\Users\ferlu\Desktop\Desarrollo\dspace-cris-iplacex`
- **Quiero la metodología general DSpace-CRIS** → `../../MOC - DSpace-CRIS.md`
- **Quiero saber qué reutilizar del CRIS UOH** → `../../FUENTE-UOH.md`
- **Quiero entregar/recibir archivos del cliente** → `insumos/` para material recibido; `entregas/` para producción viva

## Ficha

- **Cliente:** IPLACEX — Paula Vega (`pvega@iplacex.cl`), SubDirectora de Biblioteca, referida por Bernardo.
- **Estado comercial:** cotización 2026-003 ($7,8M primer año) ENVIADA a Paula Vega por WhatsApp el 2026-12-10; respuesta esperada en enero 2027 (altura de fin de año). Próximo paso: seguimiento en enero.
- **Alcance inicial:** MVP para publicar producción CIIED, investigaciones y memorias/tesis; front institucional sobre lab DSpace-CRIS.
- **Repo instancia:** `Nicolasmp92/dspace-cris-iplacex` (privado); copia local sincronizada con `origin/main` en `6c0bcd0` (deploy automático, backup y operación inicial validados).
- **Stack:** DSpace-CRIS 2025.02.01.02 sobre Docker Compose; backend :8080, Angular :4000, PostgreSQL 15, Solr.
- **Restricción de infraestructura:** no instalar/ejecutar Docker en NIKO-NOTE; el lab corre en VPS u otro equipo validado.

## Pendientes destacados

- Verificar NIKO-NOTE después del reinicio controlado: Hyper-V/WSL/VirtualMachinePlatform deben quedar deshabilitados.
- Demo VPS operativa: `https://demo-iplacex.namp.cl` + API `https://api-demo-iplacex.namp.cl/server/api`; entidades CRIS y estructura mock validadas.
- Ejecutar fases restantes de `ROADMAP-DEPLOY-VPS.md`: rollback probado, copia externa de backups, política SMTP y endurecimiento final.
- Backups locales VPS y monitores Uptime Kuma ya operan; falta decidir copia externa de respaldo.
- Seguimiento comercial con Paula en enero 2027; cotización ya enviada por WhatsApp.
- Resolver correo empresa/SMTP transaccional.
- Definir con cliente: volumen inicial de datos, responsable de curación y dominio final.
