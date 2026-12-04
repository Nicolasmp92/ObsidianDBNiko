---
tipo: documentacion-tecnica
proyecto: dspace-cris
actualizado: 2026-12-04
tags: [dspace-cris, uoh, reuso, fuente-conocimiento, kit]
---

# Fuente UOH — qué reutilizar del CRIS universitario

Repositorio fuente verificado en este equipo:

`C:\Users\ferlu\Desktop\repositorios-digitales-uoh\DSPACE-CRIS`

Este repo es el mayor activo técnico para implementar IPLACEX y convertir
`dspace-cris-kit` en un arrancador real. Debe usarse como **fuente de patrones
verificados**, no como material copiable automáticamente.

## Frontera dura

| Sí reusable | No transferible |
|---|---|
| Métodos, trampas, runbooks, decisiones técnicas, scripts genéricos, lecciones de carga | Datos UOH, planillas institucionales, credenciales, configuración `uoh.*`, tema UOH, rutas internas, evidencia sensible |
| Documentación de operación y estándares | Cualquier archivo que identifique personas, investigaciones o configuración institucional sin autorización |
| Patrones de desambiguación, OAI, ANID, entidades y relaciones | Supuestos específicos de la organización UOH |

## Mapa de valor para IPLACEX y el kit

| Activo UOH | Ruta dentro de `DSPACE-CRIS` | Valor para IPLACEX | Valor para `dspace-cris-kit` |
|---|---|---|---|
| Bitácora completa | `log.md`, `registro_actividades.md` | Evitar repetir errores; conocer trampas reales de Docker, cargas y entidades | Fuente de lecciones para documentación y gates |
| Instalación y operación | `docs/servidor/` | Runbooks para arranque, systemd, watchdog, modelo dev→prod y monitoreo | Base de capítulo operación/producción |
| Métodos de poblamiento | `docs/carga/metodos-poblamiento-lab.md`, `decision-metodologia-carga.md`, `plan-carga-unica.md` | Diseñar carga CIIED/memorias con control de calidad | Convertir en metodología estándar de F4 datos |
| Desambiguación | `docs/carga/desambiguacion-reglas-2026-11-27.md`, `analisis-desambiguacion-funding-org.md` | Reglas para autores, unidades y funding sin adivinar | Patrones reusable de identidad/entidades |
| Cosecha multi-fuente | `cosecha/README.md`, `cosecha/curar.py`, `cosecha/fuentes/` | Futura alimentación por OpenAlex/WoS/Scopus si IPLACEX escala | Candidato a módulo del kit tras abstracción |
| Cumplimiento ANID/OpenAIRE | `docs/referencias/cumplimiento-anid-2024.md`, `docs/referencias/indices-y-taxonomias.md` | Verificación de metadatos, OAI-PMH y taxonomías chilenas | Núcleo de `ESTANDARES-CL.md` |
| Backend/metadatos | `docs/referencias/glosario-backend-metadatos.md`, `docs/carga/esquema-metadatos-lab.md` | Entender campos, entidades y relaciones antes de configurar | Referencia técnica estable |
| Frontend | `docs/frontend/`, `docs/referencias/frontend-personalizacion-uoh.md` | Lecciones de tema, SSR, login, accesibilidad y personalización | Guía para crear tema base neutral |
| Importación CSV | `docs/investigaciones/metadata-import-dspace-cris.md`, `guia-carga-crimes-paso-a-paso.md` | Protocolo para cargas IPLACEX | Runbook de importación del kit |
| Configuración de referencia | `config-cris/` | Consultar mecanismos puntuales como crosswalks/metadata-security | Solo inspiración; nunca copia directa |

## Regla de uso

1. Leer el documento UOH pertinente antes de improvisar.
2. Extraer el patrón y reescribirlo en lenguaje neutral de cliente.
3. Registrar en IPLACEX qué se aplicó y qué se adaptó.
4. Si el aprendizaje es reusable, destilarlo al kit.
5. Si depende de datos o estructura UOH, queda fuera.

## Condición de aprovechamiento

El objetivo no es copiar el CRIS UOH: es convertir tres meses de evidencia en
un arranque rápido, seguro y neutral para clientes. IPLACEX es el primer caso
de validación; el kit mejora solo cuando una lección quedó verificada.
