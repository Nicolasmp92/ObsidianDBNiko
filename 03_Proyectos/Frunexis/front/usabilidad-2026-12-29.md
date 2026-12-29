# Registro de usabilidad — 2026-12-29

Barrido Playwright de las 20 rutas autenticadas a 360px y 1280px + sondas de
interacción (diálogos, tabs, menús, buscadores, topbar). 0 errores de consola
en toda la app.

## Cobertura del barrido

| Zona | Resultado |
|---|---|
| 20 rutas × 2 viewports | 0 errores consola; 1 desborde horizontal (especies → corregido) |
| Diálogos de creación | 11/11 abren y cierran (`<app-dialogo>` + Escape/Cancelar) |
| Tabs de fichas (lote, recepción, cuartel, trabajador) | OK |
| Buscadores / selects / chips-faceta | OK — filtran en vivo, botón × limpia |
| Topbar: sidebar drawer, temporada, notificaciones, menú usuario | OK en móvil |
| Marcación (Escanear/Cuadrilla/Digitar) | OK — contador, empty state guiado |
| Perfil / contratos drill-down | OK |

## Hallazgos

### Corregidos en esta sesión

- **[BUG] `especies` desbordaba a 360px** (scrollWidth 412): los grupos de
  facetas (label nowrap + chips ~370px) empujaban la página. → `overflow-x-auto`
  por grupo, swipe interno. Además los dos botones "+" del header eran
  icon-only sin `aria-label` → agregado label + tooltip.
- **[GAP] Tema inalcanzable en móvil**: el toggle del topbar es `sm:flex` y el
  menú de usuario solo tenía cuenta/salir → item "Tema: <estado>" en el menú
  (`sm:hidden`), verificado que cicla.
- **[COPY] "1 contratos"** en tarjetas de especie del drill → plural correcto.

### Abiertos (registrados)

- **[SISTÉMICO] Filas de lista con acciones inline** — a 360px los botones de
  fila devoran el contenido: lotes muestra el código aplastado ("L 4"),
  recepciones "Predi…", procesos "Proceso #1 :…", inspecciones "L-2025-001 :…",
  embarques "EXP-2025-…", trabajadores "María …". Patrón de referencia ya
  probado: menú `⋮` CDK + punto de presencia de `admin/usuarios`.
  Recomendación: extenderlo a todas las listas.
- **[MENOR] Header de familia en especies saturado a 360px** — chevron + nombre
  + `+ especie` + ✎ + 🗑 (+ "Activar todas" si hay pendientes) en una línea.
- **[MENOR] FAB de notas visible sobre el backdrop** del drawer móvil (z-index).

## Casos hipotéticos

**A. Inspector de calidad en terreno (móvil, una mano, sol)** — Va a
trazabilidad → toca su lote → tab Inspecciones → registra con lote fijo.
Funciona: ficha clara, diálogo con rango de campos. Fricción: encontrar el lote
en la lista cuesta — el código queda aplastado (ver hallazgo sistémico).

**B. Jefe de packing recibiendo bins (tablet/móvil, apuro)** — Recepciones →
Nueva recepción. Diálogo rápido, cierra limpio. Fricción: la fila trunca el
predio ("Predi…") — identificar la recepción recién creada es difícil.

**C. Administrador en oficina (desktop)** — Usuarios: seed, switches, modal de
permisos, hamburguesa móvil rediseñado. Sin fricción detectada.

**D. Supervisor nocturno (móvil)** — Quería modo oscuro: antes de hoy era
imposible (botón hidden). Ahora: menú usuario → "Tema". Resuelto.

**E. Encargado de catálogo al abrir temporada** — Especie por familia,
activar todas, copiar selección. Funciona post-fix del scroll; los chips de
faceta ahora se deslizan. Fricción menor: header de familia saturado.

**F. Rol consulta (solo lectura)** — Los gates ya ocultan acciones; los listados
siguen legibles excepto por el truncamiento sistémico.

## Principio resultante

Lista en móvil = **identidad completa + una acción compacta (⋮)**; las acciones
secundarias viven en el menú. Botones inline en filas son anti-patrón a 360px.
