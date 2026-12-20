---
tipo: tarea
proyecto: marca-personal
estado: pendiente
actualizado: 2026-12-19
tags: [github, perfil, marca-personal, modernizacion]
---
# Modernizar perfil GitHub (Nicolasmp92)

El repo especial `Nicolasmp92/Nicolasmp92` es el **home del perfil de GitHub** (confirmado 2026-12-19: existe en GitHub con `main`). Copia local movida a `Desarrollo/Nicolasmp92/` durante la limpieza.

## Estado verificado

- El README local es esencialmente **idéntico al live** (solo difieren fin de línea CRLF/LF) — no hay trabajo local que rescatar en el README.
- ⚠️ La copia local está mal configurada: remote apunta a `ihadanotheridea/Ccomercio.git` y la rama `master` no tiene commits. **Recomendado: re-clonar limpio desde `Nicolasmp92/Nicolasmp92`** en vez de reparar el remote.
- La carpeta contiene además `Niko/`: un proyecto Angular antiguo (con `node_modules`) de origen incierto — evaluar si se conserva o se va en la modernización.

## Por qué modernizarlo

El README actual es del generador automático (2024): "entusiasta front-end", lista genérica de 20+ iconos de tecnologías (incluye Ruby/Rails/Jenkins/MySQL que no representan el stack real). Hoy la realidad es otra: stack Angular/Spring/PostgreSQL, DSpace-CRIS en producción, clientes reales (IPLACEX, MP), evals de IA, n8n en producción.

## Alcance sugerido

- [ ] Re-clonar limpio y decidir el destino de `Niko/`
- [ ] Reescribir README: posicionamiento real (ingeniero de software + fundador NAMP), proyectos destacados con evidencia, stack real
- [ ] Decidir si el perfil es vitrina comercial NAMP o personal — afecta el tono
- [ ] Badges/stats solo si aportan; nada de iconos decorativos de tecnologías que no se usan
