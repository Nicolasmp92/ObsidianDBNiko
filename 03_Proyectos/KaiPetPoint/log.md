---
tipo: log
proyecto: kaipetpoint
---
# 📓 Log — KaiPetPoint

Bitácora narrativa **append-only**: entradas nuevas al final. Tipos: **HECHO** / **DECISIÓN** / **HIPÓTESIS** / **RIESGO**. La bitácora técnica autoritativa vive en el repo.

---

## 2026-10-03 — Génesis desde SCK

- **DECISIÓN** — POS de tienda genérico generado desde StarterCustomeKit (patrón Frunexis: `git archive` + renombrado). Nombre inicial: Mostrador.
- **HECHO** — Dominio `items` reemplazado por tienda: catálogo (marcas/categorías/productos), `movimientos_stock`, `ventas`+`venta_items` transaccional. Seed Patitas (6 marcas, 4 categorías, 10 productos).
- **HECHO** — Smoke end-to-end: venta descuenta stock, movimientos con `venta_id`, anulación repone, 409 sin stock, 401 sin sesión. `mvn test` · lint · 22/22 · build verdes.
- **HECHO** — Repo publicado `Nicolasmp92/Mostrador` (privado) vía API GitHub.

## 2026-10-04 — Login estándar + comprobante + fix SSR + rename

- **HECHO** — Login estándar portado de SCK (`4353251`): recordar correo `kaipetpoint.recordar-correo`, toggle clave, mailto soporte, marca.
- **HECHO** — Comprobante post-cobro (`2d3c5d9`): al cobrar, boleta con #/fecha/vendedor/items/total del servidor + "Nueva venta" / "Ver ventas". Toast de éxito eliminado (redundante).
- **HECHO** — **Fix crítico SSR** (`b5cdfbe`): F5 cerraba sesión porque el guard corría en Node sin cookie. `ssrCookieInterceptor` reenvía la cookie a `/api/*` en SSR; `httpErrorInterceptor` solo actúa en navegador. Verificado: con cookie → 200, sin cookie → 302 /login.
- **DECISIÓN** — Rename **Mostrador → KaiPetPoint** (`d81f353`): marca del nicho mascotas. Renombrado integral: paquete Java, BD, cookie, claves `kaipetpoint.*`, env vars, repo GitHub. **RIESGO** — el nombre amarra al nicho; para reusar el POS en otra tienda habría que rebrandear (solo superficial).
- **RIESGO** — SCK y Frunexis comparten el bug de sesión en SSR (heredado del kit); pendiente portar el fix.

## 2026-10-04 — Estadísticas, calendario, tooltips y reportes

- **HECHO** — `GET /api/ventas/estadisticas` + dashboard rediseñado (`d7805d7`): ventas hoy, promedio, stock bajo, barras 7 días en CSS puro, top 5 productos 30 días. Solo ventas confirmadas.
- **HECHO** — Calendario mensual en `/ventas` (`373b4ff`, `c6d9e08`): `GET /api/ventas/calendario?desde&hasta` + `?fecha=` en el listado; punto de acento marca días con ventas; `LOCALE_ID='es'`.
- **HECHO** — "Ticket promedio" → "Promedio por venta" + iconos ⓘ con tooltips CSS accesibles (`bd96fb7`).
- **HECHO** — **Fix crítico inventario** (`4b97072`): los ajustes manuales grababan el movimiento pero NO movían el stock — el controller cargaba el producto detached y `setStock` nunca flusheaba. `em.merge()` re-adjunta dentro de la transacción. Ventas no lo padecían (entidad ya manejada).
- **DECISIÓN** — Reportes a Excel como **CSV con BOM UTF-8 + separador `;`** en vez de `.xlsx`: Excel es-CL lo abre directo, cero dependencias, una fila por ítem vendido = pivotable. Endpoint `GET /api/ventas/reporte?desde&hasta` + tarjeta de descarga con rango en el dashboard (`3b29079`).
- **HECHO** — Stock bajo simulado vía movimientos `ajuste` trazables ("Merma simulacion dev"): Cat Chow 4/5, Master Dog 3/6, Royal Canin Kitten 2/3 → tarjeta "Stock bajo" = 3.
- **HECHO** — Comprobante imprimible (`f21ea0b`): ruta `/ventas/:id/imprimir` **fuera del shell** (sin sidebar/topbar en el papel), formato ticket monocromo apto térmica/A4, marca "ANULADA" si aplica. Auto-abre el diálogo de impresión al cargar; entradas desde el detalle del historial y el comprobante post-cobro.
- **HECHO** — Escaneo de códigos de barras (`f14538e`, V2 `codigo_barras` único parcial): ① pistola USB (teclea+Enter en input del POS), ② cámara del equipo con **BarcodeDetector nativo** (sin deps; fallback manual si el navegador no soporta), ③ teléfono como escáner remoto vía buzón `/api/scan` en memoria por usuario (TTL 5 min, tope 50) — la caja drena con polling 2,5 s. Formulario de producto captura el código por cámara/pistola/"recibir del teléfono". **RIESGO** — cámara en LAN http exige contexto seguro: en teléfono requiere https o localhost; manual/HID siempre funcionan.
- **HECHO** — Buscador de venta por folio (`5f21719`): el N° impreso en el comprobante se busca directo en `/api/ventas/{id}` (independiente del top-100 del listado); resultado con detalle + Imprimir; 404 → toast "no existe".
- **HECHO** — Desglose IVA 19% (`84c61a7`): precios del catálogo **incluyen** IVA; `VentaResponse` lleva `neto`/`iva` calculados en servidor (`neto = total/1.19`, redondeo comercial). Desglosado en ticket impreso, comprobante post-cobro y columnas "Neto/IVA venta" del CSV.
- **HECHO** — Reportes múltiples (`6b03013`): la tarjeta del dashboard es ahora selector — Ventas por ítem (rango), Catálogo+stock con valor (instantáneo, autenticado) y Movimientos de inventario (rango, solo admin `/api/admin/reportes/movimientos`, mismo nivel que el endpoint de inventario). Helper `ReporteCsv` centraliza BOM+escape; el option admin se oculta a no-admins.
- **HECHO** — Filtro+orden en Inventario (`a8f1df9`): texto libre (producto/motivo/usuario/#venta), filtro por tipo de movimiento y orden por fecha/cantidad/producto — client-side sobre el top-100 del libro.
- **DECISIÓN** — Multi-sucursal se implementa con **BD única + `sucursal_id`** (no una BD por sucursal): catálogo compartido, stock por sucursal (`stock_sucursal`), rol `root` con panel de administración de sucursales. La BD-por-sucursal se descartó: migraciones N veces, agregación externa para consolidar, y ningún requisito de aislamiento lo justifica a esta escala.
- **DIFERIDO** — Boleta SII (guía de trámites en `Guia - Boleta electronica SII.md`; integración recomendada = API de terceros) y modo offline (propuesta: PWA + cola con reconciliación; postergado hasta que multi-sucursal esté estable — offline multi-sucursal es complejidad al cuadrado).
- **HECHO** — Semáforo de stock en el POS + campana real (`d70d1a2`): cada producto en Nueva venta muestra disponibilidad real (estante − carrito) con rojo/ámbar/verde (sin stock / bajo mínimo / normal) — el "+" opaco ahora tiene motivo visible. La campana del topbar dejó el placeholder: lista agotados primero luego bajo mínimo, badge con conteo, enlace a catálogo, se recarga al abrir.
- **HECHO** — Card "Menos vendidos — 30 días" en el Panel (`2712029`): `menosVendidos` en `/api/ventas/estadisticas` parte del catálogo activo (productos con 0 ventas = la alerta útil, una agregación sobre items nunca los vería). "sin ventas" en danger cuando unidades = 0. Grilla del panel → 3 columnas en desktop.
- **HECHO** — **Fix tooltip sidebar** (`c6ac8a3`): la directiva ya estaba cableada en compacto pero `DomPortal` de CDK 22 exige `parentNode` — lanzaba error silencioso por hover y *ningún* tooltip de la app se veía. Se ancla el nodo a `body` antes de adjuntar y se retira al ocultar. Spec de regresión (`tooltip.directive.spec.ts`) simula hover y verifica el overlay. **RIESGO** — SCK y Frunexis comparten la directiva rota; portar el fix junto al de SSR.

## 2026-10-04 — Multi-sucursal implementado (rama `feat/multisucursal`, `5b7e9f7`)

- **HECHO** — Migración V3 `sucursales`/`usuario_sucursal`/`stock_sucursal` + `sucursal_id` en ventas y movimientos. Todo lo existente se adscribe a "Casa matriz" (min(id) de sucursales); el primer admin queda `root`. `productos.stock`/`stock_minimo` se copian a `stock_sucursal` y se eliminan de `productos`.
- **HECHO** — `SucursalResolver`: cookie `kaipetpoint_sucursal` (web/SSR — el interceptor la reenvía gratis) > header `X-Sucursal-Id` (móvil) > primera permitida. El backend **siempre** valida membresía: cookie manipulada = 403. Root opera todas las activas y `JwtAuthFilter` le suma `ROLE_ADMIN` (hereda /api/admin/**).
- **HECHO** — Scoping total: ventas, historial, estadísticas, calendario, reportes CSV, movimientos, stock del catálogo y anulación van acotados a la sucursal activa. El chequeo de stock vive solo en `InventarioService.registrar` (el pre-check de VentasService se eliminó — duplicaba y raceaba).
- **HECHO** — Panel root `/api/root/sucursales` + `/root/sucursales` en el front: crear/editar sucursal, activar/desactivar y asignar equipo (membresía usuario↔sucursal). Al crear sucursal se siembra fila de stock por producto (saldo 0); usuario nuevo nace miembro de la sucursal activa del admin.
- **HECHO** — Selector de sucursal en el topbar (solo si hay >1; una sola se muestra como etiqueta). Cambiar sucursal = escribir cookie + **recarga completa** — los `httpResource` cachean por página y navegar no los invalida.
- **VERIFICADO en vivo** — Smoke multi-sucursal: crear suc2, venta sin stock en suc2 → 409, entrada +10 y venta → stock suc2=9 mientras suc1 intacta (16), historiales aislados, cajero nuevo solo ve Casa matriz, cajero con `X-Sucursal-Id: 2` → 403, cajero → `/api/root` → 403, root → `/api/admin/usuarios` → 200.
- **NOTA** — `mvn compile` · lint · 27/27 · build verdes. El cambio va en rama propia `feat/multisucursal` (regla: una rama por cambio); queda pendiente merge a main junto a `feat/estadisticas-dashboard`.
- **HECHO** — Delegación de rol `root` (`a643cac`): el selector de rol ofrece "Root" solo a usuarios root; el backend exige `ROLE_ROOT` para crear/editar/apagar/borrar cuentas root (cubría toma de control: un admin podía cambiarle la clave a un root) y bloquea quitar al último root activo. Smoke: admin→root = 403 en los 3 vectores; root→crear root = 201.
- **HECHO** — Ingreso rápido de stock desde el POS (`8819d61`): el `+` ya no bloquea — al topar stock insuficiente (lista, carrito o escáner) abre un panel que pide el **saldo real en estante**; `POST /api/inventario/ingreso-rapido` (cualquier autenticado) asienta la **diferencia** como `entrada` trazable al usuario. Solo suma: si declara menos de lo registrado → 400 apuntando al ajuste admin. Smoke: delta servidor (stockReal 7 sobre 5 → +2), user-role OK, 404 producto, FK impide borrar usuario con movimientos.
- **INCIDENTE** — `smoke-cookies.txt` (JWT de sesión de prueba) quedó en el commit `8819d61`; removido en `c68ed20` + `.gitignore`. El token sigue en el historial — JWT dev que expira solo; si se endurece, reescribir historia antes del merge a main.
- **HECHO** — Sistema de diálogos modales (`fb39a53`): CDK Dialog headless en toda la app. Piel única `.dialogo` en styles.css (un cambio = todos los modales). Formularios de usuarios/productos/categorías/marcas/sucursales y el ingreso rápido del POS pasan de secciones inline que empujaban el layout a `ng-template` + `dialog.open`; `window.confirm` reemplazado por `ConfirmarDialogoComponent` compartido + helper `confirmar()` (eliminar usuario, desactivar producto/categoría/marca, anular venta). Spec nuevo del diálogo; 28/28.
- **HECHO** — Boton X estandar en todos los dialogos (`e41c5f2`): componente `app-dialogo-x` compartido, × absoluta arriba a la derecha del marco `.dialogo`. Emite evento (DialogRef no es inyectable en dialogos por TemplateRef). Equivale a cancelar en confirmaciones. 28/28.
- **HECHO** — Iconos de alerta en diálogos (`ae3b0cc`): `ConfirmarDialogo` deriva el icono del flag `peligroso` — triángulo rojo para acciones destructivas, icono info azul para confirmaciones neutras; el ingreso rápido del POS usa triángulo ámbar propio. 28/28.
- **HECHO** — Port del sistema de diálogos a **StarterCustomeKit** (`50891f6`, rama `feat/login-recordar`) y **Frunexis** (`4a3cd6d`, rama `feat/paletas-tema`): copiados `confirmar.dialog`, `dialogo-x`, piel `.dialogo` e iconos. SCK: usuarios + items-admin a modal. Frunexis: 6 páginas (familias, especies, temporadas, trabajadores, contratos, usuarios) — los 6 `confirm()` nativos eliminados; los `alert()` de error quedan pendientes para una fase posterior. lint/tests/build verdes en ambos.

## 2026-10-08 — Dirección SaaS y backlog nuevo

- **DECISIÓN** — KaiPetPoint será **SaaS multi-tienda**: el producto se arrienda a varias tiendas. El `root` actual evoluciona a super-admin de plataforma con panel para crear tiendas (nombre, logo, paleta, datos empresa). Misma regla estructural que multi-sucursal: BD única + `tienda_id` un nivel sobre `sucursal_id`. Tarea: [[KPP - SaaS multi-tienda y panel de tiendas]].
- **BACKLOG** — [[KPP - Venta de alimentos a granel]] (precio por kg + total estimado en vivo; revisar decimales en `movimientos_stock`) y [[KPP - Hosting y despliegue para pruebas]] (hay clientela esperando probar).
- **BACKLOG** — Lluvia de ideas general convertida en plan: [[KPP - Roadmap y priorización (PMV)]] prioriza todo el backlog por criticidad/viabilidad/esfuerzo en fases PMV → nicho/retención → SaaS; 19 tareas nuevas en el kanban.
- **HECHO** — Stack instalado en el equipo: repo clonado en `~/Escritorio/Desarrollo/kaipetpoint`, PostgreSQL 17 con BD `kaipetpoint`, backend :8084 + front :4204 corriendo, toda la suite verde.
- **HECHO** — Merge `feat/multisucursal` → `main` (incluía `feat/estadisticas-dashboard` completa; `comprobante-venta` y `login-recordar` ya estaban): Flyway V2+V3 aplicados, "Casa matriz" creada, admin → root. `main` pusheado — ya no hay trabajo feat pendiente de integrar.
- **HECHO** — Repaso responsivo móvil mergeado a `main` (fef3b6d + 79c6ccc): targets táctiles ≥44px, fix ">" suelto en login, kg en dashboard, marca oculta bajo sm. Acceso por WiFi verificado desde el celu.
- **HECHO** — Fallback ZXing para lector de cámara (d6614ee): Firefox/Safari/Samsung ahora leen códigos; BarcodeDetector sigue siendo el motor en Chromium. Ojo: la cámara exige HTTPS — sobre `http://10.56.64.124` el navegador la bloquea igual (workaround dev: flag de Chrome).
- **DECISIÓN** — Modelo comercial doble: SaaS arriendo (default) + licencia perpetua on-premise para quien pida comprar (pago único alto, sin fuente, updates cobradas). El on-premise es la válvula para clientes con necesidades divergentes. Política multi-tienda registrada en el roadmap: general→roadmap, nicho→cobrado+flag por tenant, divergente→no u on-premise.
- **HECHO** — Cotizaciones base de ambas modalidades: [[KPP - Cotización SaaS (arriendo mensual)]] ($19.990/mes base, $29.990 multi-sucursal, setup $99.990) y [[KPP - Cotización licencia perpetua on-premise]] ($1.490.000 licencia + $249.000 instalación + plan soporte $299.000/año). Borradores estimativos con términos y condiciones incluidos — ajustar antes de emitir a cliente real.
- **HECHO** — Caja, medios de pago y arqueo mergeado a `main` (fbc1103, V5): POS cobra efectivo (recibido/vuelto), tarjeta, transferencia o mixto con desglose `venta_pagos`; página `/caja` abre turno con fondo, registra retiros/ingresos y cierra con arqueo (esperado vs declarado). Arqueo por queries de suma, no colecciones lazy. Smoke E2E verde (doble apertura 409, insuficiente 400, diferencia −480).
- **HECHO** — Fix impresión de comprobante (24431d7): `window.print()` corría antes del render y capturaba "Cargando…"; ahora `afterRenderEffect` lo dispara con el ticket ya pintado.
- **HECHO** — Regla `.devin/rules/backend-bd-esquema.md`: esquema completo de la BD (13 tablas, V1–V5) con mandato — todo cambio al modelo exige migración Flyway + actualización de la regla en el mismo commit.

## 2026-10-09 — Sesión de pulido (post-caja)

- **HECHO** — Fix crítico de lecturas de ventas (`81e1e73` → merge `c3e6f34`): `VentaResponse.de` leía `pagos` LAZY fuera de sesión → todos los GET /api/ventas daban 500 (historial, detalle, comprobante). El "Cargando…" del ticket era esto, no el timing del print. `listar`/`porId` ahora en `@Transactional(readOnly)`; `anular` inicializa `pagos` dentro de su tx.
- **HECHO** — La venta exige turno de caja abierto (`1e81a09` → `4bd92b6`): `crear` valida sesión antes de persistir → 409 "La caja está cerrada: abre el turno". POS muestra banner con "Ir a Caja" y Cobrar deshabilitado. Smoke: sin turno 409, con turno venta 55 OK con vuelto.
- **HECHO** — Flujo del comprobante: "Volver" → "Nueva venta" (`ea2f016` → `90c7d40`); el usuario sigue vendiendo sin rodeos por el historial.
- **HECHO** — Historial honesto (`13bf29e` → `4d953eb`): `@empty` ya no confunde error de red con día sin ventas — mensaje de error en rojo, "Cargando…" y vacío son estados distintos.
- **HECHO** — Escáner integrado al POS (`104412e` → `3e4b723`): sale del menú; `/escaner` queda como escáner remoto (PC + teléfono) alcanzable desde el modo escáner de Nueva venta. En un solo equipo la cámara del POS agrega directo al carrito.
- **HECHO** — Catálogo unificado (`a48e756` → `0c89e00`): un ítem "Catálogo" con pestañas Productos/Marcas/Categorías; URLs hijas intactas; h1s redundantes fuera; íconos `marca`/`categoria`/`scan` limpiados.
- **HECHO** — Alta rápida de marca/categoría (`1b7c9db` → `f4c49ca`): opción "+ Nueva…" al final de cada select del producto abre mini-diálogo, crea y auto-selecciona.
- **HECHO** — Paleta en cierres (`a0bdff4` → `6473fc1`): × de modales, resultado de búsqueda y toasts pasan a `text-primary`/`bg-primary-soft`.
- **HECHO** — Tooltip no bloquea clicks (`6bfafde` → `d81bc87`): pane con `pointer-events-none` (se empujaba sobre el FAB y tragaba el primer tap → "demora" al abrir novedades) + posición de respaldo a la izquierda del host.
- **ESTADO** — Todo en `main` pusheado; suite verde (20/20 backend, 33/33 front, lint, build). Turno demo de caja abierto (fondo $20.000) en Casa matriz. Próximo PMV según kanban: clientes/fiado; pendiente hosting (HTTPS resuelve cámara) y la tarea OPS de clonar repos + esquemas BD.

## 2026-10-16 — Flujo DTE interno (boleta SII, fase 1)

- **DECISIÓN** — La integración SII se construye en dos fases: primero todo el flujo interno detrás de la interfaz `EmisorDte` con un proveedor **`simulado`** funcional (folio correlativo, timbre de juguete, estados); el conector real (SimpleAPI/Openfactura/LibreDTE) entra después como un bean nuevo sin tocar ventas. Motivo: los trámites SII (certificado, CAF tipo 39, habilitación) y la cuenta de proveedor aún no existen — no se puede certificar sin ellos, pero sí dejar lista toda la maquinaria.
- **DECISIÓN** — La venta **nunca se bloquea** por la emisión: el documento queda `pendiente` dentro de la misma transacción de la venta y se timbra en segundo plano (executor post-commit — intentar tx nueva dentro del callback de commit falla por contexto de sincronización muerto). Scheduler reintenta cada 60 s hasta 5 intentos → `error`; el admin puede reintentar manual desde el historial.
- **HECHO** — Rama `feat/boleta-sii` (`420f11b`): V8 (`sucursal_emisor` 1:1 + `documentos_dte` con tipos 39/61, folio, timbre, UQ parcial una boleta por venta), paquete `dte/` completo, `dte` en `VentaResponse`, endpoints `/api/admin/dte` (bandeja+reintento) y `/api/root/sucursales/{id}/emisor`. Anular una venta emite NC 61 referenciando la boleta. El ticket declara "SIMULADA — SIN VALIDEZ TRIBUTARIA" mientras el proveedor sea `simulado`.
- **HECHO** — Panel root: diálogo "Emisor DTE" por sucursal (proveedor, RUT, razón social, giro, resolución SII, nombre de env var con la API key — el secreto nunca se persiste). Badge de boleta en historial + estado en el comprobante post-cobro.
- **VERIFICADO** — Smoke E2E: venta 201 con DTE pendiente → emitido con folio y timbre; venta con emisor deshabilitado pasa igual y queda en cola; reintento manual emite; anulación genera NC 61. Tests 34/34 backend, 33/33 front, lint y build verdes. Casa matriz configurada con emisor simulado habilitado.
- **PENDIENTE** — Trámites SII (gratis): iniciación/confirmación de actividades, certificado digital, CAF tipo 39, certificación. Elegir proveedor real (~$15–30k/mes por emisor, lo paga el cliente-tienda en el modelo SaaS) o evaluar LibreDTE self-hosted. Merge de `feat/boleta-sii` a `main` pendiente de revisión.
- **HECHO** — Bandeja de boletas (`f8020bc`): `/admin/boletas` lista los documentos tributarios de la sucursal — filtro "Sin emitir" (pendiente+error), emitidas y todas, con venta/monto/vendedor y reintento individual o en lote. Los documentos no se pisan: cada venta tiene su boleta única.
- **HECHO** — Borrador persistente del POS (`f79a709`): la venta en curso se guarda en `localStorage` (ids + cantidades + cliente + pago) y se rehidrata contra el catálogo fresco tras una recarga. Causa probable del reporte: el live-reload de `ng serve` refrescó la página sobre un carrito sin persistencia.

## 2026-10-16 — RUT del cliente + cobro combinado de fiado

- **HECHO** — `feat/boleta-sii` mergeada a `main` (`420f11b`→`63dabf8`): flujo DTE + bandeja + borrador persistente + fixes.
- **HECHO** — RUT del cliente (`63dabf8`, V9): `clientes.rut` único por sucursal, validación módulo 11 server-side (`Rut.java` — DV malo → 400, duplicado → 409), normalización a `12.345.678-9`, buscable con o sin formato. Campo en listado, detalle y alta rápida del POS (buscar por RUT pre-llena el campo RUT, no el nombre).
- **HECHO** — Máscara de RUT (`52215e4`): directiva `appRut` filtra caracteres no-RUT, tope "999.999.999-K" (fin del tipeo infinito), auto-formato progresivo y borde rojo + `aria-invalid` cuando el DV no verifica. Rangos por tipo son heurística, no regla — no se rechazan. 17 tests nuevos (`shared/utils/rut.spec.ts`), espejo de `Rut.java`.
- **HECHO** — Seed de clientes (`a9f7f70`): 14 fichas Casa matriz + 2 Centro, RUTs reales con DV válido (empresa 76.x, DV-K), 3 escenarios de fiado (deuda completa, abono parcial, saldada). `asegurarRuts()` corre en cada arranque y asigna RUT sintético válido a cualquier ficha sin RUT — fichas legacy reparadas (0 sin RUT verificado).
- **HECHO** — Aviso de deudor en POS (`9cb2ced`): al elegir cliente con saldo salta toast "debe $X — cobrar" + chip enlaza a la ficha para abonar.
- **HECHO** — Cobro combinado (`2499fe2`, V10): el abono a la deuda va **junto a la venta** en una sola transacción — `venta_id` + `saldo_posterior` en `cliente_abonos`. El abono NO entra a la boleta (esa deuda ya tributó); el ticket declara "Abono cuenta corriente — nombre — RUT", medio, y deuda pendiente congelada en `saldo_posterior`. Recibido/vuelto cubren venta + abono. Probado por el usuario en vivo (venta 73: $24.470 + abono $1.780, deuda saldada).
- **HECHO** — Locale es-CL (`ab195f5`): el signo `$` va a la **izquierda** ("$9.990"); el locale `es` genérico lo dejaba a la derecha en toda la app.
- **DECISIÓN tributaria** — Cobrar fiado dentro de una boleta nueva tributaría IVA dos veces: el abono es registro `cliente_abonos` aparte de la venta, trazado a ella pero fuera del DTE. El comprobante transparenta el pago de deuda como respaldo del cliente.
- **PENDIENTE** — Boleta real: falta dirección+comuna del emisor en encabezado y línea de vuelto (detectado en boleta impresa). Trámites SII externos siguen pendientes (certificado, CAF, proveedor real).
- **ESTADO** — Todo en `main` pusheado; backend 42/42, front 50/50, lint y build verdes. Turno demo de caja abierto.
## 2026-10-24 — Stack Docker verificado end-to-end

- **HECHO** — Deploy stack completo en `main` (`14a6de8`): `backend/Dockerfile` (maven→jre-17), `Dockerfile` raíz (node:22-alpine, ng build→server.mjs), `docker-compose.yml` (postgres:16 + backend + frontend SSR + caddy:2 con healthchecks y redes internal/web), `Caddyfile` (`{$DOMAIN}`→frontend:4004; sin dominio sirve :80 por IP, con dominio HTTPS automático), `.env.example` con todas las vars.
- **HECHO** — Smoke real: `docker compose build`+`up` → Postgres fresco ejecuta migraciones V1–V15 + DataSeeder; `POST /api/auth/login` devuelve 200 con JWT y sucursales seed. Home redirige a /login (guard OK).
- **HECHO** — `http-proxy-middleware` movido a `dependencies`: `server.ts` lo usa en runtime y `npm ci --omit=dev` de la imagen prod lo excluía — habría roto el SSR recién en producción.
- **HECHO** — Rama `refactor/deuda-tecnica-pos` (v0.7.0: ofertas, despachos, cajón, retiro SII) estaba 3 commits sin pushear → respaldada a origin.
- **DECISIÓN** — Hosting objetivo: VPS ~US$5 (Hetzner/Contabo) con este compose + Caddy; alternativa $0: Oracle Always Free. Descartados free-tier por capas (cold starts matan la demo) y managed por capas (~US$20+, overkill).
- **RIESGO** — El `.env` de producción necesita secrets reales (JWT, DB, seed). Para demo pública falta: dominio, banner/etiqueta de demo, datos de ejemplo y reset periódico de la BD.

## 2026-10-24 (pm) — kpp.namp.cl en producción (Dokploy)

- **HECHO** — `https://kpp.namp.cl` 302 → `/login` con Let's Encrypt. Dokploy compose desde `main`: postgres + backend + frontend SSR (caddy quedó bajo `profiles: [standalone]` — Traefik ya ocupa 80/443 y enruta directo a `frontend:4004`). Env vars reales en Dokploy (DB, JWT, seed); login test → 401 correcto (seed clave propia, no la dev).
- **HECHO** — `allowedHosts` anti-SSRF del SSR de Angular exigía fix doble (`4e66bb9` + `3e27718`): agregar `namp.cl` y wildcard `*.namp.cl` — la sintaxis con punto (`.namp.cl`) **no** funciona; el matcher usa `startsWith("*.")` + `endsWith`. Verificado con `Host: kpp.namp.cl` local → 302.
- **NOTA** — El deploy vía webhook On Push gatilla pero no siempre recompila la imagen (24s); si un push no toma efecto usar **Rebuild** en Dokploy.
- **ESTADO** — namp.cl (sitio empresa, estático nginx) y kpp.namp.cl (POS, full stack) ambos en producción en el VPS Hostinger Brasil.

## 2026-10-26 — Bug: sesión perdida en recargas (producción)

- **HECHO** — Reproducido y corregido (`0e03791`): toda recarga completa mandaba a /login con cookie válida. Causa: SSR llamaba `/api/*` a la URL pública `http://` (Angular ignora `x-forwarded-proto`); el 301→https hacía que el fetch de Node descartara la cookie en el cambio de origen → guard anónimo. Afectaba cambio escritorio/mobile, F5, `cambiarSucursal` (location.assign) y retorno de suspensión del teléfono.
- **FIX** — `ssrCookieInterceptor` ahora apunta a `KAIPETPOINT_API_URL` (`http://backend:8084`, red interna) en SSR vía token `API_INTERNA` en `app.config.server.ts`. Test de regresión falla contra código viejo, pasa con el fix. Verificado en prod: SSR con cookie → 200; sin cookie → 302/login (guard sigue protegiendo).
- **NOTA** — Si otras páginas también usan recarga completa (location.assign) ya quedan cubiertas: la sesión sobrevive a cualquier render SSR.

## 2026-10-26 — Auditoría mobile 360px (headless CDP)

- **HECHO** — Método: Chrome headless + CDP (`/tmp/shot.mjs`) mide `scrollWidth` y lista elementos desbordados contra viewport 360, con cookie JWT firmada en VPS. `body { overflow-x: clip }` hacía que el desborde se viera como corte sin scroll.
- **CAUSA** — Grids con breakpoint-only (`grid lg:grid-cols-N`) dejan columna implícita `auto` → se dimensiona al max-content del ítem más ancho (dashboard: 7 barras × max-w-12 = 424px → página 423px; /ventas/nueva: 407px).
- **FIX** — `0e03791` (sesión), `b306d06` (dashboard: minmax(0,1fr) + min-w-0 en tarjetas + botón Nueva venta full-width en móvil), `bade949` (misma guarda en nueva-venta, sucursales, usuarios, perfil, productos, cliente-detalle, movimientos).
- **VERIFICADO en prod** — 360px: dashboard, /ventas/nueva, /ventas, /catalogo/productos, /login, /caja → `scrollWidth=360`, cero elementos desbordados.
- **PENDIENTE** — Auditar rutas restantes (despachos, clientes, inventario, ofertas, sucursales, perfil) y revisar UX táctil/tiempos, no solo overflow.

## 2026-10-26 — Topbar <=340px + carrito auditado

- **HECHO** — `/ventas/nueva` con carrito lleno (4 items, incl. a granel vía diálogo kg) a 360px: `scrollWidth=360`, sin desbordes — el desborde de "venta actual" era el mismo grid ya corregido en `bade949`.
- **FIX** — `0040eba`: a 320px el topbar desbordaba 15px (selector sucursal + 3 botones 44px). Toggle de tema oculto bajo `sm` (sigue en Perfil) + nombre de sucursal `max-w-24` en móvil. Verificado: 320 y 360 limpios en prod.
- **PENDIENTE** — Si la usuaria reporta de nuevo desborde en venta actual, pedir: modelo/ancho del teléfono y qué estado (¿con items? ¿con oferta? ¿diálogo abierto?).

## 2026-10-26 — Topbar sticky

- **HECHO** — `bcc278e` + `41e4e08`: topbar sticky para que el menú quede accesible al scrollear. Detalle fino: el sticky debía ir en el **host** `app-topbar` (`host.class`), no en el `<header>` interno — un sticky solo se mueve dentro de su padre, y el host medía lo mismo que la barra. z-30 < backdrop drawer z-40. Verificado en prod: scrollY 1264 → barra en top 0.

## 2026-10-26 — Eliminar sucursal como root
- HECHO: el panel root no tenia forma de eliminar sucursales (faltaba endpoint DELETE y boton; no era bug de permisos). Se agrego DELETE /api/root/sucursales/{id} + boton Eliminar con dialogo de confirmacion peligrosa (f4fbaf6).
- DECISIÓN: borrado fisico solo si la sucursal NO tiene historial (ventas, movimientos, despachos, caja, aperturas, clientes, abonos) → con historial responde 409 y se sugiere desactivarla. Stock/ofertas/zonas se borran explicito; membresias caen por cascade.
- HECHO: verificado en prod con JWT firmado en VPS — sucursal vacia se elimina (204), Casa matriz → 409 con detalle de bloqueos, 404 inexistente, 401 sin token. Dos errores encontrados en verificacion: queries a tablas DTE ya eliminadas por V15 (ffa9226) y stock_sucursal sin cascade (bc00d67).
- PENDIENTE: si la usuaria quiere eliminar una sucursal con ventas (ej. Patitas), no se podra — solo desactivarla. Evaluar si hace falta archivar/ocultar sucursales inactivas en selectores.
- HECHO: refinado el criterio — el listado expone `eliminable` por sucursal (misma logica de bloqueos del DELETE). Con historial el boton Eliminar queda deshabilitado (title explica) y solo se ofrece desactivar (09fb927). Verificado en prod: Casa matriz y Centro → false; Patitas (sin datos) → true.

## 2026-10-27 — Sesiones seguras + demo público + tour de primer uso
- HECHO: sesion JWT renovada a estandar de mercado — sliding 2h (renovacion transparente por actividad) + cap absoluto 12h desde el login real (claim `orig` preservado) + revocacion por version de sesion al cambiar clave (V16) + usuarios desactivados rechazados en cada request (98ea11f, fix constructor @Autowired 8e4e06f). Verificado en prod: V16 aplicada, backend sano.
- DECISIÓN: el link de KPP en el portafolio de namp.cl apunta a demo.namp.cl (no al admin real) — un prospecto jamas debe heredar una sesion abierta (544b090 en namp-ingenieria).
- HECHO: sandbox demo completo en el VPS — stack docker-compose.demo.yml propio (backend+postgres+frontend, volumen separado, /opt/kpp-demo), labels Traefik sobre dokploy-network. Publico: https://demo.namp.cl. Endpoint publico /api/demo/config expone credenciales demo@kaipetpoint.cl (14473fd + labels 694593e).
- HECHO: UI demo — tarjeta de credenciales + boton "Entrar con la cuenta demo" en login; banner MODO DEMO con aviso de reinicio nocturno en el shell. DemoGuard bloquea mutaciones de cuenta/usuarios en modo demo. DemoResetService resetea la BD a las 04:00.
- HECHO: tour de bienvenida de primer uso (fase 3) — V17 usuarios.tutorial_completado, PUT /api/perfil/tutorial, TourService+TourComponent propios (overlay+spotlight por data-tour, fallback centrado, Escape=omitir, 5 pasos). Se muestra una sola vez por usuario (de08ba0). Lint+62 tests front+47 backend verdes.
- PENDIENTE: verificar en prod que el tour aparece tras login con flag false; comprobar que el reset nocturno del demo corre a las 04:00; revisar cobertura completa de DemoGuard.
- PENDIENTE: notificaciones por correo (creacion de usuario, cambio de clave) diferidas hasta generar ingresos — Resend gratis + DNS en Cloudflare cuando toque; el dueno centraliza las cuentas de correo.
- RIESGO: al resincronizar el codigo al VPS con rsync se copio el .env local de desarrollo (con credenciales personales reales) sobre el .env del demo → /api/demo/config expuso brevemente correo+clave personales al publico. Resuelto: .env del VPS reescrito solo con credenciales demo y volumen postgres recreado. Leccion: excluir .env del rsync y NUNCA usar claves reales en .env locales. Si esa clave se reutiliza en otro servicio, rotarla.
- HECHO: verificado en prod — V17 tutorial aplicada, backend reiniciado limpio, demo.namp.cl sano con credenciales correctas y tutorialCompletado:false (el prospecto vera el tour al entrar).
- HECHO: tour omite el paso de sucursal cuando el usuario tiene una sola — el selector del topbar no existe para ellos, el paso era ruido (9fd9353).
- DECISIÓN: el tour orienta por interfaz, no por negocio — pasos: barra superior (accesos), menú lateral (navegacion+☰), zona de contenido, perfil al pie del menú. Se eliminan anchors por entidad (sucursal, ventas, caja); lo estructural no se explica, se descubre usandolo (97aa6be).
- HECHO: acuse demo obligatorio — modal con icono de alerta que el prospecto debe confirmar ("Entendido") por sesion de navegador; el banner estatico no se leia. En demo el tour ahora sale en CADA ingreso sin persistir el flag (5ccc0c2).
- HECHO: fix contraste en tabs del catalogo — el texto activo quedaba ilegible porque routerLinkActive=text-surface perdia contra text-text-muted por orden del CSS; ahora binding condicional (5ccc0c2).
- DECISIÓN: el acuse demo tampoco persiste — el sandbox lo visitan personas distintas, persistirlo supone que quien confirma es quien entra despues. Vive solo en memoria y se rearma en cada login/carga (dc18d21).
- HECHO: acuse demo con borde cometa ambar animado (mas llamativo, fallback reduced-motion); nuevo paso del tour para el FAB de novedades y correccion del texto de topbar (8e4ca86).

## 2026-10-29 — Verificaciones de produccion y respaldo
- HECHO: reset nocturno del demo verificado end-to-end — log muestra "reinicio nocturno" 04:00:00 → "datos restablecidos" 04:00:02.
- HECHO: cobertura DemoGuard revisada — protege la cuenta demo en los 4 puntos de mutacion (Perfil + AdminUsuarios x3); el resto es destructible a proposito.
- HECHO: flujo demo verificado visualmente con puppeteer en prod — login → modal acuse → Entendido → tour (capturas 1280px).
- HECHO: backup offsite — cron en PC dev jala dumps del VPS via rsync diario 05:30 → /home/niko/backups/kpp-vps/ (retencion 30d). Solo corre si el PC esta encendido.
- RIESGO: ~/.git-credentials tenia una credencial github muerta en primera posicion que bloqueaba pushes a namp-ingenieria — reordenada (la valida primero).
- HECHO: status.namp.cl vivo — el panel de Uptime Kuma quedo accesible publico con HTTPS (labels Traefik websecure en el compose de Dokploy). La URL sslip.io vieja estaba muerta y Kuma tenia CERO monitores configurados. Falta: entrar al panel y crear los monitors (usuario).
- HECHO: Uptime Kuma operativo de verdad — setup completado por el usuario + 3 monitores HTTP(s) creados via API (namp.cl, kpp.namp.cl, demo.namp.cl), todos UP. Limitacion vigente: corre en el mismo VPS, no detecta muerte del host.
- HECHO: alertas de caida configuradas — notificacion SMTP Gmail (app password) probada con correo real y asignada a los 3 monitores de Kuma como default. Si un servicio cae ~2min llega email + aviso de recuperacion.
- PENDIENTE/DECISION: propuesta de precios KPP documentada (KPP - Propuesta de precios.md) — recomendacion plan unico $19.990+IVA precio fundador, sin tiers ni gating. RESUELTO 30-oct: aprobado e implementado en namp.cl/precios.
- DECISION: migracion deja de ser gratis — el cliente cargara su inventario con importador Excel/CSV (feature a construir, habilita onboarding self-service). Migracion asistida pasa a ser servicio opcional cobrado. Setup remoto 1h sigue gratis.
- HECHO: importador CSV de productos deployado (3f10771) — POST /api/admin/importacion/productos con upsert por SKU, marca/categoria auto-creadas por nombre, stock inicial solo en altas de la sucursal activa. Pagina Catalogo > Importar con plantilla descargable, parser propio y preview nuevo/actualiza/error. Demo reconstruido con la feature.
- FIX: rsync --delete habia borrado el .env del arbol /opt/kpp-demo/code y el recreate lo expuso (healthcheck postgres sin user). Se restauro copiando /opt/kpp-demo/.env canonico a code/.env. Leccion: el .env del demo vive FUERA del arbol sincronizado.
- FIX: credenciales git — dos cuentas GitHub en ~/.git-credentials (Nicolasmp92 y NicolasMP-UOH); git usaba siempre la primera. Se embebio el usuario en la URL remota de kaipetpoint y namp-ingenieria (ambas usan la PAT Nicolasmp92): deterministas, el orden del store ya no importa.
- HECHO: documentacion de BD puesta al dia — regla backend-bd-esquema.md actualizada a post-V17 en el repo (b8d52fc, faltaban ofertas/despachos/cajon y la doc aun describia DTE que V15 elimino) + doc nuevo "KPP - Modelo de datos y flujos" en la boveda con ER Mermaid completo y 4 flujos (venta POS, fiado, caja/arqueo, importacion CSV).
- 2026-10-30 · HECHO: pagina /precios publicada en namp.cl (commit 0f25414, desplegado y verificado 200). Plan unico KPP $19.990+IVA precio fundador (primeros 10, congelado de por vida, $24.990 lista despues). Card con features reales, caja honesta "lo que todavia no incluye" (DTE en roadmap, tienda online), condiciones (garantia 30d, setup remoto gratis, migracion=self-service Excel o cotizada). CTAs: demo.namp.cl + /contacto. Link agregado a header y footer.

## 2026-11-20 — SII integrado descartado + repo clonado a compu pega

- **DECISIÓN** — Boleta electrónica SII **descartada** (no diferida): no se
  implementará emisión DTE integrada. El flujo interno ya había salido del
  código en V15; ahora sale también del roadmap y del discurso comercial
  (precios dice "emites en el portal gratuito del SII", sin promesa).
  Docs marcadas: nota SII + guía trámites → `Descartada`; roadmap fila 10
  eliminada; MOC actualizado. namp.cl/precios no menciona DTE (verificado,
  no hacía falta tocarlo).
- **HECHO** — repo clonado a este equipo (`Desarrollo/kaipetpoint`,
  `b8d52fc`) — antes vivía solo en el otro PC. Stack local arrancando
  con H2 (mismo patrón que Sconect: `SPRING_FLYWAY_ENABLED=false` +
  `ddl-auto=update`, `KAIPETPOINT_DB_URL=jdbc:h2:mem:...`).
- **HECHO** — stack local verificado en compu pega: backend :8084 health up + login 200 con seed; front :4204 (ng serve, proxy /api→:8084) redirige a /login → 200. Comando H2 documentado en el MOC.
- **HECHO** — Auditoría demo VPS 2026-11-20: `demo.namp.cl` recibe uso real DIARIO — ventas post-reset (después de las 04:00, atribuibles a visitantes) en cada día auditado: 11-nov→1, 12→1, 13→1, 14→3, 15→3, 16→1, 17→4, 18→1, 19→4, 20→2 (11:40, $114.950+$3.490 confirmadas). Nadie crea clientes (flujo rápido). Reset nocturno corre sano (logs 18-20). Sin access logs de Traefik → no se puede atribuir a IPs. `kpp.namp.cl` (real): usuarios = root + vendedor@kpp.dev; 38 ventas entre 14-25 oct (~2/día), **sin actividad desde el 25-oct** — piloto Patitas pausado ~1 mes.
- **HECHO** — Access log de Traefik habilitado en el VPS (`/etc/dokploy/traefik/dynamic/access.log`, JSON, IP real + host + path + User-Agent/Referer/XFF). Verificado: visita externa capturada con IP y UA correctos. Cubre todos los sitios. Rotación logrotate diaria×30 comprimida. Query de atribución documentada en el MOC. Caveat: si Dokploy regenera traefik.yml se pierde — backup en `traefik.yml.bak-20261120`.
- **HECHO** — Logo oficial de KPP creado: **Kai, el gato negro** (homenaje al gato real). `kpp-icon.svg` (tile azul marca + gato negro ojos dorados → favicon/app/PWA), `kpp-mark.svg` (monocromo currentColor → sidebar/login). PNGs 48/192/512. Reemplazó los placeholders de marca en sidebar y login (`721c9da`). El ícono es literalmente la cara de Kai.
- **FIX** — `cf11580`: CTAs a ancho completo en móvil (stacked layout, patrón b306d06). "Ir a Caja" en nueva-venta + todos los "Nueva/Nuevo X" de cabecera (9 págs) `w-full sm:w-auto`; headers apilan flex-col→sm:flex-row; submits de perfil igual. Colaterales revertidos: calendario de ventas y "Guardar equipo" (filas de formulario).
- **HECHO** — `cbf4a4e`: semilla demo mínima (catálogo 40→8 con features cubiertos: unidad/granel/snack/higiene/accesorio/salud; clientes 16→6 con DV-K y empresa; marcas/categorías intactas; historial ventas se mantiene para no matar el dashboard). Objetivo: obligar al visitante a crear datos → aprende inventario por uso. Deployado a `/opt/kpp-demo/code` vía `git archive` + rebuild; efecto visible tras el TRUNCATE de las 04:00. Proceso de deploy demo documentado: rsync/git-archive → `/opt/kpp-demo/code` → `docker compose -f docker-compose.demo.yml build/up`.
- **HECHO** — `e8ce604`: logout consolidado solo en topbar (menú de usuario) — convención SCK anotada en `.devin/rules/frontend-standards.md` y [[Estándares Front-End - Angular]]. Modal Novedades: max-w-2xl + leyenda semver (MAYOR.MENOR.PARCHE + qué significa v0.x). Bump a v0.7.1 con items del día (logo Kai, CTAs móvil, semilla mínima). Redeployado a demo.
- **FIX** — `715331a`: preferencia de sidebar (expandida/compacta) oculta bajo 1024px — en móvil el sidebar es overlay y la opción no tiene efecto. Convención SCK anotada en `.devin/rules`. Redeployada a demo.
- **FIX** — `36b7442`: botón X visible para cerrar el menú en móvil (44px, cabecera del sidebar, solo renderiza en overlay). Convención SCK: overlays móviles llevan cierre visible — backdrop y Escape no bastan. Anotada en `.devin/rules` y [[Estándares Front-End - Angular]]. Redeployada a demo.
- **FIX** — `e2c5aba`: texto legible en swatch de acento seleccionado. Causa real: el chip lleva `data-paleta` propio → isla de tokens claros dentro del tema oscuro (soft claro + texto claro = invisible). Fix: `text-primary` en el seleccionado. Convención "islas de tema llevan texto explícito" en `.devin/rules`. Redeployada a demo.
- **HECHO** — `e07f051`: acentos Rosado y Cian agregados (6 paletas total). Cian usa cyan-700 por contraste AA con texto blanco. Patrón de agregar paleta: bloque `[data-paleta]` claro+dark en styles.css + tipo `Paleta` + `opcionesPaleta`. Redeployada a demo.
- **HECHO** — `829b607` + `2f36de0`: con caja cerrada el POS completo queda `inert` + `opacity-50` (antes el aviso solo bloqueaba el cobro y se podía armar carrito). Nueva convención en rules+estándar: zonas bloqueadas por estado usan `inert`, no solo aviso. Ojo deploy: en `/opt/kpp-demo` hay DOS compose — el demo es `-f docker-compose.demo.yml`; el plain levanta un stack duplicado `kaipetpoint-*` (ya desmontado).
- **HECHO** — `b570be5`: arqueo en lenguaje claro (Faltante/Sobrante/Cuadre exacto) + cada turno del historial se expande con fondo, ventas por medio de pago, retiros/ingresos, esperado vs declarado, observación y movimientos. Cerrar la caja ya no deja el día ilegible.
- **HECHO** — `33da958`: identidad visual granel — chip ámbar con balanza (`app-granel-chip` en shared/) junto al nombre + borde `border-warning/60` en la tarjeta. Aplica en buscador POS, carrito y catálogo.
- **HECHO** — `069c72d`: chevron ≥44px con rotate + aria-expanded en cada card de venta (el detalle existía pero nada indicaba que se podía expandir). Nueva regla: todo expandible lleva afordancia visible.
- **IMPORTANTE** — Deploy demo corregido: `docker-compose.demo.yml` construye desde `/opt/kpp-demo` (raíz), NO `code/`. Los extracts de hoy a `code/` no llegaron al build — la demo sirvió código del 26-oct hasta el rebuild con contexto correcto. Verificar frescura con el hash del bundle (`main-*.js`) o un string del commit, no solo con HTTP 200/302. Pendiente: `code/` es residuo; el catálogo slim se aplica en el reset de las 04:00.
- **HECHO** — `0e04fa1`: tour reforzado. Pasos nuevos de flujo (Nueva venta → Caja "abre el turno primero" → Catálogo) anclados a `data-tour-item` por ruta, paso exclusivo demo ("crea tus productos, kit mínimo a propósito"), contador N de M + botón Atrás. 9 tests verdes. Verificación de deploy: bundle `main-E2GSR7CH` + chunk con el código nuevo dentro del contenedor.

## 2026-11-21 — Pasarela SaaS decidida (pendiente de implementación)

- **DECISIÓN** — Cobro del arriendo: **Flow Suscripciones** (API nativa de
  suscripciones, redirect de tarjeta, 2,89%+IVA sin costo fijo) sobre un
  dominio propio `suscripciones/` — la pasarela es adaptador reemplazable.
  Cobro manual transferencia como puente. Oneclick/PatPass = migración
  futura. Análisis completo (3 ramas + consejo) en
  [[KPP - Pasarela suscripciones SaaS]]. Tarea pendiente registrada.
- **PENDIENTE** — Implementar módulo `suscripciones/`: Plan/Suscripcion +
  Flyway, FlowClient, webhook con firma, suspensión por impago, e2e sandbox.
  Requiere cuenta Flow sandbox del usuario. Paralelo: boleta electrónica.
- **RIESGO** — Los clientes pedirán boleta/factura, no tarjeta: la pasarela
  cobra pero la DTE es brecha aparte (ver [[KPP - Boleta electrónica SII]]).

## 2026-11-24 — Análisis de producción pre-features

- **HECHO** — Auditoría `kpp.namp.cl` (real): **sigue muerto**. Última venta 2026-10-25 01:25 (~1 mes sin actividad). `movimientos_stock`, `cliente_abonos`, `clientes` y `aperturas_cajon` igual de quietos. Usuarios intactos: solo root + vendedor@kpp.dev. En el access log (~15h observables): cero POST a `/api` (ningún login), tráfico = monitor Kuma (`172.18.0.1`, ~2 min) + escáneres WordPress de Internet (`/wp-login.php`, `/wp-json/*`). Piloto Patitas no retomó.
- **CORRECCIÓN** — La auditoría del 20-nov atribuyó las ventas post-reset del demo a visitantes: **eran del seed**. `DataSeeder.sembrarVentasDemo` siembra 1–4 ventas por día `dia=15..0` (incluye HOY) con horas aleatorias 9–18 — por eso aparecía una venta "futura" (hoy 18:06 a las 09:28 reales). En las ~15h de access log disponibles: **cero POSTs a `/api` en demo.namp.cl** → nadie logueó ni vendió; solo 2 IPs externas (crawlers Microsoft/Bing). Evidencia real de visitantes: no existe.
- **RIESGO** — Rotación del access log **no retiene histórico**: `logrotate.d/traefik-access` tiene `copytruncate` diario×30 pero no existe ningún `access.log.1.gz` — solo quedan ~15h (desde 2026-11-23 21:54 UTC). Ventana de atribución perdida para el 20–23 nov.
- **DECISIÓN usuario** — Reset de cuentas condicionado a actividad real: **no aplica** (nadie trabaja en ninguna instancia). Siguiente: nuevas características sobre `main`.

## 2026-11-24 (pm) — Reportes de ventas en Caja + layout

- **HECHO** — Descarga de ventas en Caja: botón «Ventas de hoy/del dd-MM en Excel» en la tarjeta del turno abierto y dentro del detalle de cada turno del historial. Reusa `GET /api/ventas/reporte` (granularidad día, no turno — si el turno cruza medianoche el CSV trae ambos días; etiqueta lo declara). Util extraída a `shared/utils/descarga.ts` (`isoLocal` + `descargarArchivo`) y dashboard refactorizado a usarla (2 call sites, era el momento de extraer). Spec: [[front/KPP - front-reportes-caja]].
- **HECHO** — Layout Caja: fila superior ahora `grid lg:grid-cols-2` — estado de caja (cerrada/turno) izq + cajón de dinero der, mitad y mitad en escritorio; apila en móvil. Pedido del usuario tras screenshot.
- **ESTADO** — Lint verde, 82/82 tests (3 nuevos en `descarga.spec.ts`). Sin cambios de backend. Falta verificación visual en navegador.

## 2026-11-24 (pm) — Tanda UI/roles: usuarios, granel, miles CLP, repartidor

- **HECHO** — Botones de Usuarios al estándar: `sm:h-9` eliminado del diálogo y del header (la regla escrita es `h-11` ≥44px sin excepción); Guardar/Cancelar ahora `flex-1` en móvil. Ojo: `sm:h-9` sigue existiendo en catálogo/topbar/importar — propagar o aceptar como densidad desktop queda pendiente de decisión.
- **HECHO** — Chip granel deja el ámbar (`bg-warning` colisionaba con "stock bajo" y "oferta"): ahora neutro sólido `bg-text text-surface` + bordes `border-text/40` en buscador POS y catálogo. Principio: granel es TIPO de producto, no estado — el ámbar queda reservado a alertas.
- **HECHO** — `appMiles` (`shared/miles.directive.ts`, espejo de `appRut`): formatea miles en vivo `5000`→`5.000`, filtra no-dígitos, funciona en `ngModel` y `formControlName`, reformatea también valores seteados programático (vía `valueChanges` + `afterNextRender` para el valor inicial). Utils en `shared/utils/miles.ts`: `formatearMiles` + `montoDe` (parser único — quita `.` miles, coma→punto decimal legacy). Aplicado a: POS (recibido, abono, 4 del mixto), Caja (fondo, movimiento, declarado), abono en ficha de cliente. `numeroDe` queda para descuentos/kg (donde `.` podría ser decimal).
- **HECHO** — **Rol `repartidor`** end-to-end verificado local: backend patrón `admin|user|root|repartidor` en AdminUsuariosController + SecurityConfig con allowlist (`/api/despachos`, `/api/auth/**`, `/api/perfil/**` → autenticado; el resto de `/api/**` ahora exige `USER|ADMIN|ROOT` — antes era `authenticated()` y cualquier rol nuevo heredaba todo). Front: opción en dropdown de usuarios, `esRepartidor` en auth.service, `staffGuard` en todas las rutas de tienda (repartidor rebota a `/despachos`), sidebar con un solo ítem, campana de stock oculta + `httpResource` gateado (sin fetch → sin 403). Prueba real con usuario `repartidor@kpp.dev`: me 200, despachos 200, ventas/caja/catalogo/admin 403.
- **LÍMITE declarado** — `/api/despachos` lista la cola completa de la sucursal (no hay `repartidor_id` en `Despacho`): es cola de equipo, no lista personal. Asignación individual = feature nueva con migración.
- **ESTADO** — Lint verde, 86/86 tests (4 nuevos en `miles.spec.ts`), backend compila. Specs: [[front/KPP - front-inputs-clp]], [[front/KPP - front-rol-repartidor]], [[back/KPP - back-seguridad-roles]]. Sin commit aún — falta verificación visual + la tanda anterior de reportes-caja.

## 2026-11-24 (pm 2) — Pieles .btn/.input/.acciones-form + fin de sm:h-9

- **CAUSA RAÍZ** — El usuario preguntó por qué `sm:h-9` se repetía: la regla h-11 vivía en la cabeza, no en el código — cada botón/input declaraba su piel a mano (~174 instancias). Diagnóstico correcto: faltaban primitivas reutilizables.
- **HECHO** — Clases semánticas en `styles.css` (misma filosofía que `.dialogo`): `.btn` + `.btn-primario/.btn-secundario/.btn-peligro` (h-11 + gap-2 + disabled incluidos; el sitio solo aporta layout), `.input` (h-11 + border + focus primario — sirve input/select/textarea), `.acciones-form` (footer de form: mitades en móvil, natural a la derecha en escritorio — hijos `flex-1 sm:flex-none` automático).
- **HECHO** — Migración mecánica: 174 strings reemplazados en 28 archivos; 15 footers `mt-3/mt-4 flex gap-2` → `.acciones-form` (incluye el diálogo de usuarios que motivó el reporte — en desktop los botones ya no flotan chicos a la izquierda); **14 `sm:h-9` eliminados del codebase completo** (botones, tabs, chips, nav — la regla ≥44px quedó sin excepción).
- **DECISIÓN** — Chips de filtro (`aria-pressed`) y nav del topbar NO se migraron a `.btn` (son otro componente: pill estrecha vs botón) — solo se les quitó `sm:h-9`. El `file:` input de importar quedó con su piel propia.
- **RIESGO conocido** — Quitar sm:h-9 sube la densidad desktop de 36→44px en chips/tabs/nav; `.input` suma `text-sm`/`bg-surface` donde faltaban (mejora de consistencia, cambio mínimo). Verificación visual pendiente del usuario.
- **ESTADO** — Lint verde, 86/86 tests, prettier en todo src/app. ~43 archivos quedaron stat-dirty sin diff real (prettier reescribió mtime) — el commit solo lleva los 39 con cambios.

## 2026-11-24 (pm 3) — Cierre, versionado 0.8.0 y deploy a demo (por sesión Devin CLI)

- **CONTEXTO** — La tanda del mediodía (repartidor + miles + reportes-caja + pieles) quedó sin commit por cambio de instancia. Esta sesión la encontró sin commitear, verificó y cerró.
- **HECHO** — Commit `8577eb0` (rama `feat/rol-repartidor-miles`, 44 archivos +576/−730) + merge `e6e8e6d` a main + push. Verificación propia: prettier (tocados), lint, 86/86.
- **HECHO** — Versión 0.8.0 (`version.ts` + `package.json`) con notas que cubren las 4 piezas: repartidor, miles CLP, Excel de ventas en Caja, chip granel neutro + pieles .btn/.input.
- **DEPLOY** — `/opt/kpp-demo` **no es repo git** (lección: fetch/bundle falla ahí). Método: `git archive main | ssh → sudo tar -x -C /opt/kpp-demo` + `docker compose -f docker-compose.demo.yml -p kaipetpoint-demo up -d --build`. Contenedores healthy, `esRepartidor` confirmado en el bundle servido.
- **PENDIENTE** — Verificación visual del usuario en demo.namp.cl (piel nueva + repartidor + miles). Prod `kpp.namp.cl` sigue en versión vieja — promoción queda a decisión (auditoría del mediodía: cero uso real en prod).
- **FIX** — Campana de stock no aterrizaba en el producto: los items de alerta linkeaban a `/catalogo/productos` a secas. Ahora cada alerta lleva `?q=<nombre>` (prende el buscador y filtra a ese producto) y el enlace "ver las N alertas" lleva `?bajo=1` (panel de filtros abierto con "stock bajo" activo). Reusa los deep links que productos ya soportaba vía queryParamMap — funciona también si ya estás en la página.
- **HECHO** — Logo orbital NAMP en el login: el SVG animado del footer del portafolio/namp.cl portado a `login.page.html` como firma bajo la tarjeta ("Desarrollado por NAMP Ingeniería" → namp.cl, h-14). ~280 líneas de CSS `namp-*` + keyframes portadas a `styles.css` con tokens adaptados (`--border`→`--color-border`, `--text`→`--color-text`) — paleta ámbar/esmeralda propia, no sigue el acento del usuario. Respeta prefers-reduced-motion. El paw + nombre KPP quedan como marca del producto arriba.
- **FIX cascada** — Las pieles `.btn`/`.input`/`.acciones-form` movidas a `@layer components`: unlayered ganaban a las utilities del sitio (habría roto `px-2`, `w-28`, `flex` en sitios migrados). Ahora components < utilities: la piel es base, el sitio siempre sobreescribe. `.input` ganó `w-full` por defecto (era el patrón mayoritario; los anchos fijos siguen ganando por utilities).
- **HECHO** — `login.page.html` migrado a `.btn`/`.input` (era el único .html externo — la migración anterior solo barrió .ts).

## 2026-11-24 — Cierre de sesión (pusheado a main)

**Commits finales en main (pusheados):**
- `4ad3e3b` fix(topbar): campana de stock aterriza en el producto correcto (?q= / ?bajo=1)
- `89f8db8` feat(login): firma orbital NAMP + fix cascada @layer en pieles UI
- `8577eb0` feat: rol repartidor + miles CLP (commiteado por sesión paralela, incl. pieles .btn/.input/.acciones-form y fin de sm:h-9)
- `1628c2a`+`651474e` docs: notas de versión 0.8.0 + bitácora

**Estado:** árbol limpio, 0/0 con origin/main, lint verde, 86/86 tests, backend compilando. Local sigue corriendo (:8084 back, :4204 front). Repartidor de prueba: `repartidor@kpp.dev` / `reparto123`.

**Pendiente para mañana (retomar acá):**
1. Verificación visual del usuario en :4204 → si OK, deploy al demo (`docker-compose.demo.yml` desde `/opt/kpp-demo`, NO `code/`).
2. Densidad desktop post-`sm:h-9`: chips de filtro y nav del topbar pasaron de 36→44px — confirmar que no se vean estirados.
3. Inputs `type=number` del POS (ofertas, productos) aún sin `appMiles` si tienen montos CLP — revisar.
4. Portfolio: footer sin linktree compilado pero sin commit ni `ng deploy` (decisión del usuario).
5. Auditar por qué dos sesiones commitearon en paralelo sobre el mismo hilo (riesgo de pisado — guarda-edicion-concurrente).

## 2026-12-11 — Auditoría uso demo + paridad prod + BD prod limpia (comercio `root`)

- **AUDITORÍA** — Las ventas de diciembre en demo.namp.cl son 100% del seeder: `DemoResetService` trunca y resiembra 14 días cada noche 04:00 (confirmado en logs 9–11 dic). En la ventana de access log solo hubo 2 logins demo + 1 prod, todos desde `146.83.225.2` + bots. BD prod tenía **0 ventas** en diciembre. Nadie real usa el demo.
- **DIVERGENCIA demo>prod** — Autodeploy Dokploy mudo desde el 08-11 (repo sin webhook activo; token `ghs_` del remote Dokploy expirado es cosmético — Dokploy mintea el suyo). Prod quedó en `af854d8` y el demo subió a `6c67e35`.
- **HECHO** — `de2f837`: `DataSeeder` gatea el semillero de exhibición detrás de `kaipetpoint.demo.enabled` (solo bootstrap usuario root en BD vacía). Nueva regla `.devin/rules/kpp-paridad-entornos.md`: mismo commit ambos entornos, demo nunca adelante, demo-only por flag.
- **HECHO** — Prod redeployado por webhook Dokploy (`POST /api/deploy/compose/<token>` + `{"ref":"main"}`) a `de2f837` con labels traefik restauradas. **Lección**: `git archive`+`compose up` manual en `code/` borra las labels inyectadas por Dokploy → 404 total; el deploy manual correcto es por el webhook, no por compose.
- **HECHO** — BD producción limpia (backup `~/backups/kpp/pre-limpieza-20261211-2354.sql.gz`): TRUNCATE 19 tablas → 1 sucursal `root`, 1 usuario `nikolasmp92@gmail.com` (root), 0 productos/ventas/clientes. El seeder gateado no recreó nada.
- **HECHO** — Demo redeployado a `de2f837`; paridad verificada (mismo bundle `main-FXWZG4R5.js`, `/api/demo/config` true/false correctos). Webhook push GitHub recreado (id 723939558) → autodeploy verificado end-to-end con el push `5c11600`.
- Detalle completo: bitácora técnica del repo (`log.md`, entrada 2026-12-11).

## 2026-12-12 — Clave prod realineada + rename demo.namp.cl → demo-kpp.namp.cl (convención)

- **FIX** — Login prod no respondía con la clave local: el reseed post-limpieza usó la `KAIPETPOINT_SEED_CLAVE` **antigua del env de Dokploy**. Fix: login con clave Dokploy + `PUT /api/perfil/clave` a la del `.env` local → relogin 200. **PENDIENTE MANUAL**: actualizar `KAIPETPOINT_SEED_CLAVE` en Dokploy UI (env se regenera cifrado por deploy; un reseed futuro volvería a la clave vieja).
- **HECHO** — Dev local inicializado en el PC: back :8084 + front :4204 + postgres **nativo** :5432 (existía una instancia Windows v18 que ganaba el puerto al contenedor que levanté — eliminado). Clave real del usuario PG era `kaipetpoint_dev` (default `application.yml`), no la del `.env` → `.env` corregido. `npm ci` por deps faltantes (`@ng-icons`, `uqr`).
- **HECHO — rename dominio demo** — Convención adoptada `demo-<proyecto>.namp.cl` (coherente con `demo-iplacex.namp.cl` ya existente). `docker-compose.demo.yml`: labels `Host('demo-kpp.namp.cl') || Host('demo.namp.cl')` — el alias preserva links publicados (post-03 IG). DNS: NO hay wildcard — cada subdominio es A record explícito en Cloudflare (DNS-only); usuario creó `demo-kpp` → 200.141.25.56. Traefik necesitó restart para reintentar ACME → cert LE emitido, 200.
- **HECHO** — Links actualizados en `namp-ingenieria` (portfolio.data.ts, portfolio.html, precios.html → `a4b91d7`). **El repo tampoco tenía webhook** → recreado (id 724315588 → `bXIE_FCsj33Wz5McYCKqW`); push `722e92e` verificó autodeploy `done` y namp.cl ya sirve la URL nueva.
- **HECHO** — Monitor Uptime Kuma id 3 repuntado a `demo-kpp.namp.cl` (sqlite update + restart).
- **VERIFICADO** — `demo-kpp.namp.cl` 302→login, `demo.namp.cl` 302 (alias vivo), `/api/demo/config` `{"demo":true}` en dominio nuevo. Ambos certs en acme.json.
- Convención documentada en `.devin/rules/kpp-paridad-entornos.md`. Commits: `9497c63`+`6582c51`+`d304315` (kpp), `a4b91d7`+`722e92e` (namp).

## 2026-12-30 — Actualización e inicialización local en equipo ferlu

- **HECHO** — Repo existente `C:\Users\ferlu\Desktop\Desarrollo\kaipetpoint` actualizado por fast-forward de `e31e541` a `577e247` (23 commits); `main` alineado con `origin/main`, versión declarada `0.10.0`. Incluye frontend, backend, recursos, migraciones y configuración de despliegue del monorepo. No se modificó código ni se desplegó al VPS.
- **HECHO** — Dependencias restauradas con `npm ci`; herramientas verificadas: Node 24.21.0, npm 11.19.0, Java 17.0.20.1 y Maven 3.9.9 (`C:\Users\ferlu\tools\apache-maven-3.9.9`).
- **DIVERGENCIA verificada** — En este equipo está activo `postgresql-x64-14`, PostgreSQL 14.24 en :5432; no PostgreSQL 18 ni H2. Se reutilizó la BD persistente existente `kaipetpoint` sin reinicializarla. Respaldo previo: `C:\Users\ferlu\Desktop\Desarrollo\kaipetpoint\backend\target\pre-arranque-20261230.dump` (formato custom; índice comprobado con pg_restore). Es un respaldo local dentro de target, no offsite; se pierde si se ejecuta Maven clean.
- **HECHO** — Flyway validó 18 migraciones y aplicó V18 (columna logo_url en sucursales). Las 43 ventas preexistentes permanecen tras el arranque.
- **VERIFICADO** — Backend `http://127.0.0.1:8084/api/health`: status up, db up. Frontend `http://127.0.0.1:4204/login`: 200. Login y consulta de sesión a través del proxy frontend: 200/200, sin registrar tokens. Maven test terminó con código 0; lint, 94/94 pruebas frontend y build de producción correctos.
- **RIESGO conocido** — npm ci advierte scripts de instalación de cuatro dependencias sin aprobación explícita; no se alteraron controles de seguridad. No impidieron compilar, probar ni arrancar. El build muestra advertencias de deprecación Node de dependencias existentes.
- **PUNTO DE RETOMADA** — Stack de desarrollo dejado corriendo en loopback (API :8084, front :4204), PostgreSQL como servicio existente. Para volver a arrancar desde Git Bash: en la raíz del repo, `npm start -- --host 127.0.0.1`; en backend, `~/tools/apache-maven-3.9.9/bin/mvn spring-boot:run -Dspring-boot.run.arguments=--server.address=127.0.0.1`. No se configuró inicio automático de frontend/backend al encender Windows. Siguiente paso del usuario: abrir :4204 y revisar su tienda; no se probó hardware ni se crearon ventas de prueba. Pendiente histórico externo a esta instalación: realinear clave seed de Dokploy (dueño: usuario).
- **VAULT** — Sincronizado por fast-forward de `271d680` a `537dfdd` antes de escribir; archivos locales no versionados conservados. Esta sesión actualiza MOC, bitácora y registro de actividades; no realiza commit ni push.

## 2026-12-30 — Vaciado local autorizado y sucursal root

- **DECISIÓN usuario** — Confirmó expresamente borrar todos los datos operativos locales, incluidas las 43 ventas, dejando solo sucursal `root` y su cuenta propietaria. Alcance: BD local `kaipetpoint` en PostgreSQL :5432; producción y demo remoto excluidos.
- **HECHO** — API detenida antes del respaldo y del borrado. Respaldo nuevo `C:\Users\ferlu\Desktop\Desarrollo\kaipetpoint\backend\target\pre-reset-root-20261230.dump`, formato custom, índice legible con pg_restore. Local y dentro de target: no ejecutar Maven clean si se necesita conservarlo; no es respaldo offsite.
- **HECHO** — En una sola transacción se vaciaron las 19 tablas de aplicación, reiniciando identidades y conservando flyway_schema_history/V18. Se creó sucursal id=1 `root`, activa; usuario id=1 `Nicolas Muñoz`, `nikolasmp92@gmail.com`, rol `root`, activo, asociado a esa sucursal. Se conservó el hash de la clave solicitada, validada mediante login antes y después; no se registran claves ni hashes. Se actualizó clave_actualizada_en.
- **VERIFICADO** — Tras reiniciar backend: health up/db up; login mediante frontend :4204 HTTP 200; `/api/auth/me` devuelve nombre y rol correctos y solo sucursal root. `/api/root/sucursales` y `/api/root/sucursales/1/miembros` HTTP 200. Conteos: una sucursal, un usuario, una membresía; cero ventas, productos, clientes, movimientos de stock y sesiones de caja. Seed demo desactivado: no repobló datos al arrancar.
- **ALCANCE funcional** — Administración transversal existente en el rol de usuario `root`; los roots operan todas las sucursales activas sin depender de membresías. La sucursal llamada root no es una entidad jerárquica nueva ni un tenant SaaS. Sin cambios de código ni permisos adicionales.
- **PUNTO DE RETOMADA** — API :8084 y frontend :4204 dejados corriendo en loopback. Usuario: cerrar sesión y volver a entrar para descartar el contexto anterior; si había carrito borrador local, descartarlo antes de operar. Siguiente paso: crear las sucursales reales desde el panel root (dueño: usuario). Sin commit, push ni cambios remotos.

## 2026-12-30 — Evaluación de conexión impresora y cajón (solo lectura)

- **HECHO** — Windows tiene instalada `Xprinter XP-80`, driver del mismo nombre, asignada a `COM3:`. Get-Printer informa Error y cuatro trabajos pendientes (IDs 2–5); el primero Error/Printing/Retained, ninguno con páginas impresas. Spooler activo. No se cancelaron trabajos ni se envió impresión.
- **HECHO** — Puertos serie presentes: COM3 y COM4, ambos Bluetooth y configurados a 9600 baudios. El PNP de COM4 está asociado a la dirección del dispositivo emparejado `Printer001`; COM3 contiene dirección remota cero. No apareció impresora USB física en la enumeración realizada.
- **HIPÓTESIS** — La cola apunta al puerto Bluetooth genérico/entrante COM3 en vez del enlace de Printer001 en COM4. La asociación PNP respalda revisar COM4, pero no demuestra comunicación efectiva: no se abrió ningún puerto ni se enviaron bytes. Tampoco se comprobaron alimentación, papel, cable del cajón o cerradura.
- **HECHO** — En la pestaña visible de KPP `/caja`: contexto seguro, Web Serial disponible, cero puertos autorizados y estado «Sin conectar». CajonService abre a 9600 y escribe ESC/POS `1B 70 00 19 FA`; no recibe confirmación física de apertura. La impresión del ticket usa window.print y la cola de Windows, una vía distinta.
- **RIESGO** — Abrir el mismo puerto desde Web Serial y el spooler puede causar disputa de acceso; no se reprodujo. Cambiar al puerto correcto con cuatro trabajos pendientes podría imprimirlos de inmediato.
- **PUNTO DE RETOMADA** — Evaluación terminada sin cambios en hardware, driver, cola ni código. Próximo paso propuesto: autorización del usuario para gestionar los cuatro trabajos pendientes y corregir/probar el puerto de la impresora; después una impresión y una apertura controladas con observación física del usuario. Confirmar que el cajón está conectado a la impresora y con la cerradura en posición operativa. No declarar hardware operativo hasta esa prueba.

## 2026-12-30 — Productos de prueba para ventas e impresión local

- **HECHO** — A petición del usuario se crearon seis productos locales en sucursal `root` (id=1) mediante `POST /api/admin/importacion/productos`, con el usuario propietario autenticado. Resultado: seis creados, cero actualizados, una marca, cuatro categorías y cero errores. Sin cambios de código ni activación del seed demo.
- **DATOS** — `TEST-001` Sobre alimento gato $990 / 40 unidades; `TEST-002` Lata alimento perro $1.490 / 30; `TEST-003` Snack mascota $500 / 50; `TEST-004` Pelota mascota $2.500 / 20; `TEST-005` Arena sanitaria 4 kg $5.990 / 15; `TEST-006` Alimento a granel $3.000/kg / 25 kg. Todos llevan prefijo visible «Prueba -», marca «Marca de prueba» y mínimo 2. Sin códigos de barras ficticios.
- **VERIFICADO** — GET catálogo devuelve los seis activos con precios y existencias esperados; seis movimientos de entrada trazables creados por la aplicación. Cero ventas al finalizar la carga; se observó una caja ya abierta (no abierta por el agente), posterior al vaciado inicial.
- **PUNTO DE RETOMADA** — Usuario puede refrescar Nueva venta y cobrar productos de prueba para obtener el ticket interno. No se realizaron ventas, impresiones, aperturas de cajón ni cambios al driver/cola. Configuración de impresora pendiente de la prueba física propuesta en la entrada anterior. Producción intacta.

## 2026-12-31 — Cierre: diagnóstico de cajón e impresión XP-K260L

- **HECHO** — Error real al seleccionar COM4 o Printer001 en Chrome: `NetworkError: Failed to execute 'open' on 'SerialPort': Failed to open serial port.` La aplicación ocultaba ese fallo tras «No se eligió ningún puerto».
- **CAMBIO** — Corregido diagnóstico en CajonService y Caja, sin alterar baudios, pulso ESC/POS ni flujo de venta. Cinco pruebas de regresión nuevas; cuatro fallaban con la lógica anterior. Verificación final: lint, 99/99 pruebas frontend y build correctos; prueba de navegador con fallo y cancelación simulados sin tocar hardware. Commit `915bb16`, PR `Nicolasmp92/kaipetpoint#1` fusionado mediante GitHub, `main` local/remoto en `b929bd9692be04c8b5c88aa86562a38cec2f8976`. No se saltó el hook que bloquea push directo a main.
- **HARDWARE confirmado por usuario/fotos** — Impresora física XP-K260L; conexión PC → Bluetooth → impresora → cable → cajón. COM3 entrante y COM4 saliente Printer001 SPP1. Usuario reinstaló driver oficial genérico Xprinter XP-80 en COM4 (PDF oficial indica tipo XP-80). Página Windows y ticket KPP imprimen, pero lentos: página tarda ~3 s en empezar y ~23 s en terminar, con pitido final. No se demostró causa de lentitud ni apertura desde KPP.
- **CORRECCIÓN de identificación** — El adaptador mostrado es USB 3.0 Gigabit LAN, no adaptador del cajón. Foto posterior confirma en la impresora alimentación, conector del cajón ocupado, USB-B libre y Ethernet libre. No conectar red al puerto del cajón. Para probar USB no hace falta desconectar el cajón.
- **ESTADO local al cierre (00:05 -03)** — PostgreSQL persistente: una sucursal, un usuario, seis productos, una venta y una caja abierta. Venta/apertura realizadas por el usuario. Datos y pruebas locales no se promueven a entornos remotos; no activar demo en producción.
- **PUNTO DE RETOMADA** — Usuario buscará cable USB-A a USB-B para conectar notebook e impresora, conservar el cable del cajón y comparar el mismo comprobante por una cola USB. No reinstalar otra vez sin nueva evidencia ni cambiar baudios a ciegas. Si usa cola Windows, no abrir simultáneamente el mismo COM4 con Web Serial. Pendientes: latencia Bluetooth y apertura física desde KPP; dueños usuario (cable y observación física) / próxima sesión (prueba controlada). Comandos de arranque en el MOC; frontend/backend no arrancan solos tras encender Windows. Usuario autoriza push, despliegue a prod/demo y apagado al terminar.
- **DEPLOY verificado** — Producción actualizado por autodeploy Dokploy tras PR #1 a `b929bd9`; demo recibió archive de ese SHA y despliegue sin borrar volúmenes ni copiar env/datos locales. Se detectó CSS distinto en builds separados (causa no investigada) y se resolvió la paridad ejecutando en demo las mismas imágenes ya verificadas de producción, con env y BD propias. Frontend en ambos `sha256:7ffd1a840b1b15efd2f55df85ca37025fa4e438afb1571481365cd9a9432e500`; backend en ambos `sha256:cc728720fe5a28bd11c29b454686042346121ffcd1492bb3f6a60e8c83cda030`.
- **EVIDENCIA pública final** — `kpp.namp.cl` y `demo-kpp.namp.cl`: login 200, health up/db up, flags demo false/true respectivamente. Mismos archivos y SHA-256: `main-P32NYYCG.js` = `015c1744d06dbe38b785bb6c4c5217fa69a606ceb2780474c4582a22acfdf389`; `styles-IKVJ2KL7.css` = `d9b581942744e716fd1023e2d7ec3641fb2d9a4b4de56ad4110c6a43afde7473`; `chunk-CI089j2i.js` = `81f70441bf04978b45b149c44844d218f0da0ff5b6709e57ebdf32e5f966852b`, contiene diagnóstico nuevo. Paridad y estado comprobados tras promoción de imágenes.
- **RIESGO/PENDIENTE técnico** — Build remoto avisa que @zxing/library 0.23.0 requiere Node >=24 y Dockerfile usa Node 22; npm audit informa 9 vulnerabilidades en dependencias runtime (3 moderadas, 6 altas), 27 con desarrollo (incluye 2 críticas). Avisos preexistentes no evaluados individualmente; no se aplicó audit fix ni se cambiaron controles de seguridad. Próxima sesión debe revisar informe y compatibilidad antes de decidir actualizaciones (dueño: mantenimiento).
- **CIERRE de equipo** — Documentación y punto de retomada se publican antes de solicitar apagado de Windows. El apagado se programará sin /f, por lo que una aplicación con documentos sin guardar podría bloquearlo; no descartar cambios ajenos.
