---
tipo: regla
estado: vigente
creado: 2026-12-17
---

# 🔄 Sincronización vault ↔ `.devin/` de repos

Regla de orden para que el conocimiento de agentes (skills, reglas, estándares)
no diverja entre el vault y los repos satélite. Origen: brecha detectada el
2026-12-16 — los estándares Flutter existían en `sconect/.devin/` pero no en el
vault, y no había mecanismo para notarlo.

## Modelo: dos tipos de contenido, dos semánticas distintas

### 1. Skills — copias canónicas, espejo bidireccional

- Fuente de verdad: `00_Reglas_y_Estandares/skills/` del vault (con `MANIFEST.sha256`).
- Cada repo lleva copia en `.devin/skills/` — deben ser **idénticas** al store.
- Si un repo diverge, hay dos causas posibles:
  - **Repo atrasado** → se actualiza copiando desde el vault (push).
  - **Mejora hecha en el repo** → candidata a promoción: se copia de vuelta al
    vault (pull) **solo con decisión humana** — una mejora es candidata, no fuente
    (regla 7 del LAUNCHER).
- El script `sync-devin.py` reporta la divergencia; la dirección del copiado
  la decide el humano, no el script.

### 2. Rules — adaptaciones por proyecto, NO espejo

- El vault guarda **estándares canónicos por stack** en
  `00_Reglas_y_Estandares/estandares/` (Angular, Flutter, backend...).
- Cada repo adapta el canónico a su contexto en `.devin/rules/*.md` — es
  esperado y correcto que difieran (ej: SCK usa Angular, Sconect usa Flutter).
- **Obligación de cobertura**: todo stack que use un repo debe tener estándar
  canónico en el vault. Si un proyecto introduce un stack nuevo, el estándar
  nace en el repo y se promueve generalizado al vault al cerrar el trabajo —
  como ocurrió con Flutter el 2026-12-17.
- **Promoción de mejoras**: cuando una adaptación de repo descubre una regla
  valiosa y generalizable (ej. patrón de diálogos, regla de UX), se incorpora
  al canónico del vault en la misma sesión o se registra PENDIENTE en la bitácora.

## Herramienta: `sync-devin.py`

Ubicación: `00_Reglas_y_Estandares/sync-devin.py`.
Registro de repos: `00_Reglas_y_Estandares/sync-devin.repos.json`
(nombre → ruta absoluta por máquina; revisar rutas al cambiar de PC).

```text
python sync-devin.py            # auditoría read-only (modo por defecto)
python sync-devin.py --push-skills <repo>   # vault → repo (repo atrasado)
python sync-devin.py --pull-skills <repo>   # repo → vault (promoción aprobada)
```

La auditoría reporta por repo:
- skills faltantes en el repo, faltantes en el vault, o divergentes (hash distinto);
- cobertura de estándares: qué stack usa el repo y si el vault tiene canónico;
- rules del repo sin contraparte canónica.

**La auditoría es read-only siempre.** Los modos push/pull solo copian skills
y exigen confirmación; ningún modo toca reglas ni borra nada.

## Frecuencia

- Auditoría al abrir trabajo en un repo que no se toca hace semanas, al cerrar
  un proyecto nuevo, o al promover una skill.
- Si la auditoría reporta divergencia que no se resuelve en la sesión, queda
  PENDIENTE en `log.md` con la dirección correcta indicada.


## Actualización 2026-12-17 — tiers, vault como target e integridad automática

- **Store único canonico**: `00_Reglas_y_Estandares/skills/`. El `.devin/skills` del vault es una *instalación* más, no una fuente — se audita como cualquier target.
- **Tiers** (`sync-devin.tiers.json`): `nucleo` se propaga a todos los repos; `vault` vive solo en el vault (skills editoriales/creativas/de documentos). Skill nueva sin clasificar se trata como nucleo y la auditoría lo advierte — clasificarla es parte del pull de promoción.
- **Repos excluidos**: campo `excluido: true` + `motivo` en `sync-devin.repos.json` — la auditoría los reporta como excluidos sin contar hallazgos (caso NYEinformatica).
- **Integridad automática**: `MANIFEST.sha256` se regenera solo en cada `git commit` vía hook `.devin/hooks/precommit_manifest.py` (hashes con CRLF normalizado, mismo criterio que `hash_tree`). Verificación manual: `python regenerar-manifest.py --verify`.
- **Push al propio vault**: `python sync-devin.py --push-skills vault` sincroniza `.devin/skills` desde el store (todos los tiers).
