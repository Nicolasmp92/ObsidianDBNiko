---
tipo: proyecto
proyecto: dspace-cris-iplacex
estado: activo
actualizado: 2026-12-04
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
- **Quiero editar la cotización** → `entregas/cotizacion/cotizacion-iplacex.html`
- **Quiero el snapshot entregable** → `02_Outputs/DSpace-CRIS/IPLACEX/2026-12-03-cotizacion/`
- **Quiero el código del lab** → repo `Nicolasmp92/dspace-cris-iplacex` / local `C:\Users\ferlu\Desktop\Desarrollo\dspace-cris-iplacex`
- **Quiero la metodología general DSpace-CRIS** → `../../MOC - DSpace-CRIS.md`
- **Quiero saber qué reutilizar del CRIS UOH** → `../../FUENTE-UOH.md`
- **Quiero entregar/recibir archivos del cliente** → `insumos/` para material recibido; `entregas/` para producción viva

## Ficha

- **Cliente:** IPLACEX — Paula Vega (`pvega@iplacex.cl`), SubDirectora de Biblioteca, referida por Bernardo.
- **Estado comercial:** cotización por tiers en borrador; entrega comprometida para enero 2027.
- **Alcance inicial:** MVP para publicar producción CIIED, investigaciones y memorias/tesis; front institucional sobre lab DSpace-CRIS.
- **Repo instancia:** `Nicolasmp92/dspace-cris-iplacex` (privado); copia local con commit `762da13`, `main ahead 1` pendiente de push.
- **Stack:** DSpace-CRIS 2025.02.01.02 sobre Docker Compose; backend :8080, Angular :4000, PostgreSQL 15, Solr.
- **Restricción de infraestructura:** no instalar/ejecutar Docker en NIKO-NOTE; el lab corre en VPS u otro equipo validado.

## Pendientes destacados

- Verificar NIKO-NOTE después del reinicio controlado: Hyper-V/WSL/VirtualMachinePlatform deben quedar deshabilitados.
- Levantar el lab en VPS u otro equipo validado → admin → `initialize-entities` ×2 → verificar `entity_type=13` / `relationship_type=22` → `scripts/mock-estructura.sh` → revisar UI/tema.
- Confirmar valores de cotización antes de enviar a Paula.
- Decidir DNS/VPS: `demo-iplacex.namp.cl` + `api-demo-iplacex.namp.cl` y `TRAEFIK_NETWORK`.
- Resolver correo empresa/SMTP transaccional.
- Definir con cliente: volumen inicial de datos, responsable de curación y dominio final.
