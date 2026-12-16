---
tipo: moc-proyecto
estado: inicializando
creado: 2026-12-16
tags: [proyecto, atalaya, saas, mercado-publico]
---
# MOC — Atalaya

Radar de licitaciones de Mercado Público Chile. Vigila las compras públicas por las empresas y les avisa solo lo que calza con su perfil — elimina las horas de scroll manual en mercadopublico.cl. Base: StarterCustomeKit v2.

## Accesos rápidos

- **Repo local** → `C:\Users\ferlu\Desktop\Desarrollo\atalaya` (GitHub pendiente de crear)
- **Idea original** → [[../Empresa/Ideas]] (sección Radar de licitaciones, 2026-12-15)
- **Quiero levantar el stack** → backend `mvn spring-boot:run` (:8086) + `npm start` (:4206); login `nikolasmp92@gmail.com` / `niko9214` (convención unificada)
- **Mapa de puertos compartidos** → 8086 API / 4206 dev / 4006 SSR (siguientes libres tras BeanFlow 8085)

## El dolor (cliente real)

Empresa amiga revende cotizando en Mercado Público. Una persona pierde **horas diarias de scroll** filtrando licitaciones manualmente. Dolor recurrente, medible en horas/hombre, declarado por el propio cliente — primera idea del pipeline que nace con demanda validada.

## PMV acotado (línea vertical primero)

1. **Preferencias de licitaciones por empresa** — corazón del producto: palabras clave, rubros/categorías de producto, regiones, rangos de monto, tipos de compra. CRUD propio gestionado por cada tenant. *(énfasis del usuario 2026-12-16: la gestión de preferencias es parte explícita del alcance, no solo las notificaciones)*
2. **Monitor** — job que consulta la API de licitaciones diarias y matchea contra perfiles activos.
3. **Notificación** — correo (infra `namp-mailer` lista) + campana in-app con link directo a la licitación.
4. **Bandeja de oportunidades** — estados: nueva / en seguimiento / descartada / cotizada. La empresa deja de "buscar" y pasa a "decidir".

Multi-tenant desde el diseño aunque el primer cliente sea uno solo.

## API de Mercado Público (verificado 2026-12-16)

- Base: `https://api.mercadopublico.cl/servicios/v1/publico/licitaciones.json` — GET con parámetros, JSON por defecto (también XML/JSONP).
- **Acceso: ticket gratuito** solicitado en desarrolladores.mercadopublico.cl con **ClaveÚnica** → llega por correo. **ACCIÓN HUMANA PENDIENTE (Niko).**
- Consultas: licitaciones diarias, por código, por estado/día, por organismo o proveedor. Listados por fecha = info básica; **detalle solo por código** (`?codigo=`).
- Estados por código numérico: publicada=5, cerrada, desierta, adjudicada, revocada, suspendida (diccionario de datos en chilecompra.cl).
- **Restricción conocida: la API rechaza peticiones simultáneas** → el monitor debe serializar llamadas con pausas y reintentos (backoff).
- Cobertura: +1.000 organismos del Estado, +118.000 proveedores, datos en tiempo real.

## Investigación pendiente antes de codificar el monitor

- Incumbentes de alertas de licitaciones en Chile (incl. alertas nativas de mercadopublico.cl): precios, cobertura, por qué no resuelven el scroll. El diferenciador candidato: matching fino por perfil de reventa + bandeja de gestión.
- Completitud de campos de la API para el matching (¿viene rubro/categoría estructurada o solo texto libre?) — definirá si el match es por keywords, códigos de categoría o ambos.

## Riesgos

- Descarrilar foco KPP → PMV acotado, nada de features extra hasta que el cliente piloto use la bandeja.
- Límites/latencia de la API (rechazo de simultáneas) → monitor conservador desde el diseño.
- El ticket depende de ClaveÚnica de Niko — bloqueo externo para probar con datos reales.

## Convenciones heredadas

- Stack SCK v2 completo: Angular 22 SSR + Spring Boot 3.5, JWT dual cookie/Bearer, Flyway, mobile-first, `.devin/` metodológico incluido.
- Reglas frontend en `.devin/rules/frontend-standards.md` (mismas de SCK/KPP/Frunexis).
- Rama por cambio `<tipo>/<descripcion>`, Conventional Commits en español.
