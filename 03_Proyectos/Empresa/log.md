# Log — Empresa

Bitácora append-only. Tipos: HECHO / DECISIÓN / HIPÓTESIS / RIESGO.

- **DECISIÓN** — Hosting único: Hostinger KVM 2, DC São Paulo, 24 meses (~$8.79/mes, renueva $14.99) (2026-10-22). Análisis CONDENSADO con tres ramas (KVM 1 / KVM 2 / distribuido Oracle Free): gana KVM 2 por headroom para ~5 instancias SaaS, menor latencia a Chile, dominio gratis año 1 y backups semanales. Runner-up: Hetzner CX33 (~$10.6, sin prepago, US East). Descartados: PaaS por servicio ($15–60/stack), Oracle Free en producción (reclamación), KVM 1 (sin aire para staging). Falsación: uptime <99.5% en 60 días con cliente real → migrar (compose portable).
- **HIPÓTESIS** — Con 1 cliente KPP, la puesta en marcha ($99.990) cubre ~11 meses de hosting; con 3 clientes SaaS el hosting es <10% del MRR (2026-10-22).
- **HECHO** — Comparado VPS con DC en Chile (2026-10-22): inan.cl/hostnet.cl/GCP southamerica-west1 ofrecen ~10 ms de latencia pero la mitad de RAM por 2.5–4× el precio (~$16–40 USD/4 GB vs $8.79/8 GB). Latencias medidas: Stgo→SP ≈ 50 ms, Stgo→local ≈ 10 ms. Se mantiene SP; contingencia Chile si peering resulta malo o hay exigencia de residencia de datos.
- **HECHO** — Proyección de capacidad 24m (2026-10-22): KVM 2 (8 GB) ≈ base 2 GB + ~1 GB/stack → KPP prod+staging+empresa+BeanFlow+Frunexis+SCK ≈ 6.5 GB, margen ~2 instancias cliente. Ritmo real observado: ~1–2 repos/mes como ideas, ~1 producto a producción cada 2–3 meses → KVM 2 cubre ~12 meses; el upgrade a KVM 4 (+$3.500 CLP/mes) se financia con un solo cliente nuevo, por eso no se compra sobrecapacidad hoy.
- **HECHO** — Análisis de mercado KPP (2026-10-22): ~3.400–3.600 tiendas mascota en Chile (+35–43%/4 años), gasto ~$200 mil millones/mes. KPP a $19.990–29.990 queda 3–4× bajo Bsale ($70.000–135.000 c/IVA) y Fudo ($25.500–52.500) con POS+inventario incluidos. **Brecha: boleta electrónica SII** — todos los incumbentes la incluyen; sin ella KPP no es sistema de venta legal. Mitigación piloto: portal SII gratuito en paralelo; DTE por API antes del 2º cliente. Veredicto: break-even con 1 cliente (setup ~mitad del VPS + 5 meses plan Base).
- **HECHO** — VPS contratado (2026-10-22): Hostinger KVM 2, 24 meses, orden `H_53344543`, total pagado US$231.72 ($194.72 plan + $37.00 impuestos). Config: Brasil (SP) + Ubuntu 24.04 LTS, sin addon de backup diario (se cubre con `pg_dump` cron). El wizard de provisioning falló toda la tarde ("error al configurar el servidor") pero el VPS terminó de levantar en background durante la noche.
- **DECISIÓN** — Nombre de empresa provisional: **NAMP** (2026-10-23). Productos cuelgan abajo: KaiPetPoint, BeanFlow, Sconect, ISO Manager, etc. Dominio elegido `namp.cl` (libre, 4 letras, señal local) — subdominios por producto/servicio (`kpp.`, `demo.`, `status.`, `www.`). Nombre definitivo aún por definir; si cambia, el dominio se renueva con el nuevo nombre (~$15/año, costo menor).
- **HECHO** — F0 base en producción (2026-10-23): VPS vivo — `srv2087549.hstgr.cloud`, IP `200.141.25.56` (~95-100 ms desde casa; peering a verificar con app real). Acceso: `ssh vps` (alias en `~/.ssh/config`, usuario `niko` sudo+docker, llave `id_ed25519`, PasswordAuthentication OFF, PermitRootLogin prohibit-password). UFW: 22/80/443/3000. Sistema actualizado + Docker 29.9 + **Dokploy v0.30.10** en swarm con Traefik → HTTPS automático. Admin Dokploy: http://200.141.25.56:3000. Pendiente: DNS/dominio, pg_dump diario, Uptime Kuma, deploy KPP.
- **HECHO** — Idea registrada en [[Ideas]] (2026-10-22): **ISO Manager** — SaaS de cumplimiento normativo ISO (9001/14001/45001/27001) para empresas certificadas: matriz de cumplimientos con fechas y responsables, documentos controlados, auditorías, no conformidades. Fit alto con dominios de SCK; se ataca después de F3, cuando KPP facture.
- **HECHO** — `namp.cl` comprado en NIC Chile (2026-10-24, Webpay, boleta a persona natural). Hallazgo: NIC no ofrece servicio DNS (su FAQ lo confirma) y Hostinger solo gestiona DNS de dominios comprados con ellos (y no vende `.cl`) → **DNS en Cloudflare Free** (PoP Santiago). NS cambiados en NIC a `andy.ns.cloudflare.com` + par asignado; zona `.cl` publica cada 30 min. Registros A `DNS only` → `200.141.25.56`: `@`, `www`, `kpp`, `demo`, `status`.
- **HECHO** — Dokploy: GitHub App `Dokploy-2026-10-23-i5n9be` instalada solo sobre `kaipetpoint`; servicio compose `kpp` creado (repo `kaipetpoint`, branch `feat/deploy`, `./docker-compose.yml`). Uptime Kuma desplegado y respondiendo en sslip.io. Pendientes de cierre en [[Estado - Infraestructura NAMP]].
- **RIESGO** — Secretos de producción KPP (DB pass, JWT, seed) pegados en chat/Dokploy: si el historial se expone, rotar antes de datos reales de clientes.
- **HECHO** — ISO Manager v0.1.0 desarrollado (2026-10-25): matriz de cumplimiento ISO 9001/14001/45001/27001 operativa sobre SCK — estado/responsable/fecha/evidencia por cláusula, comentarios, campana con vencidos. Verificado E2E y publicado en `github.com/Nicolasmp92/isomanager` (privado). Proyecto propio en [[MOC - ISO Manager]]. Se adelantó respecto del plan "post-F3" por decisión del usuario.

## 2026-10-24 — SSH PC casa + backups KPP

- **HECHO** — PC de casa habilitado para `ssh vps` (llave `niko-desktop-devin` autorizada vía consola web Hostinger). Nota: la llave se generó con passphrase literal `""` por quoting de bash → `ssh-keygen -p` la dejó vacía.
- **HECHO** — Backup automático KPP: cron `15 4 * * *` → `~/backups/backup-kpp.sh` → `pg_dump -Fc` del contenedor `kpp-cytxcx-postgres-1` a `~/backups/kpp/`, retención 14 días. Dump de prueba 64KB OK.
- **PENDIENTE** — Copiar backups fuera del VPS (sync periódico a PC/storage externo).

## 2026-10-27 — Notificaciones por correo (decisión)

- **DECISIÓN** — KPP no notifica por correo (creación de usuario, cambio de clave): no hay infra de envío. Niko centralizará las cuentas de correo por su parte y a solicitud — no se contrata servicio transaccional (Resend/Brevo) hasta generar ingresos. Cuando toque: API transaccional gratis (Resend 3k/mes) + DNS en Cloudflare, eventos: usuario creado, clave cambiada, y recuperación de clave.
- **PENDIENTE** — Responsivo de `namp.cl` reportado "malísimo" por Niko → auditar a 360px y corregir (sesión 2026-10-27).

## 2026-11-04 — Panel Dokploy detrás de HTTPS

- **RIESGO → HECHO** — El panel Dokploy estaba expuesto por HTTP plano en `http://200.141.25.56:3000` (login admin sin cifrar, abierto a internet). Corregido: registro A `dokploy` (DNS only) en Cloudflare → Dokploy Settings → Web Server → Server Domain `dokploy.namp.cl` + HTTPS Let's Encrypt (SSL Labs: grado A). Luego `docker service update --publish-rm "published=3000,target=3000,mode=host" dokploy` + `ufw delete allow 3000/tcp`. Verificado desde nodos externos: `:3000` timeout, `https://dokploy.namp.cl` 200, `namp.cl` 200, `kpp.namp.cl` 302.
- **HECHO** — Gotcha: Docker publica puertos saltándose UFW; borrar la regla UFW sola no cierra el puerto. Además, el toggle HTTPS del Server Domain se activa aparte — guardar sin él deja el panel en HTTP plano.
- **HECHO** — Webhook URL de la GitHub App `Dokploy-2026-10-23-i5n9be` (github.com/settings/apps) actualizada por Niko a `https://dokploy.namp.cl/...` — necesario para que el auto-deploy On Push de `kaipetpoint` y `namp-ingenieria` siga funcionando tras cerrar `:3000`.


## 2026-11-26 — Correo empresa @namp.cl (pendiente retomar 2026-11-27)

- **PENDIENTE** — Montar correo empresa para `namp.cl`. Motivo: enviar el
  enlace de reunión a cliente DSpace-CRIS (`pvega@iplacex.cl`, IPLACEX)
  antes del martes 2026-12-01 15:00 — Niko no quiere usar el Gmail personal.
  Opción elegida como base: **Zoho Mail plan gratis** (5 usuarios, 5 GB,
  un dominio) con registros MX/SPF/DKIM en Cloudflare. Alternativa si se
  quiere ecosistema Google: Workspace Starter ~US$6/user/mes.
  Pasos: crear cuenta Zoho → verificar dominio → registros en Cloudflare →
  crear `nicolas@namp.cl` (o `contacto@namp.cl`) → enviar correo a Paula.
- **NOTA** — Relacionado con la decisión 2026-10-27 de no contratar
  transaccional: esto es buzón de persona, no envío de sistema.
