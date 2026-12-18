---
tipo: decision
proyecto: repositorios-digitales-uoh / editora
estado: registrada — pendiente validación institucional
creado: 2026-10-27
tags: [editora, decision, jefaturas, koha, biblioteca, alcance]
---

# 2026-10-27 — Reunión de jefaturas: alcance institucional ampliado

Registro de la reunión (usuario + Bernardo Rojas + Cristóbal Merchán)
que cambió el alcance del desarrollo propio. Separa lo dicho en la
reunión de nuestra interpretación técnica.

## A. Lo que se dijo — `[HECHO VERIFICADO]` (relato del usuario)

1. **Bernardo:** el alcance de la web **ya no es solo la Editorial** —
   también debe cubrir la **digitalización de libros de la Biblioteca**.
2. **Cristóbal:** si es desarrollo propio, se puede **interconectar con
   Koha** para obtener la metadata de los libros y, con esa metadata,
   ir al **repositorio de libros** para mostrarlos.
3. **Cristóbal:** con un **panel a la medida** se puede resguardar el
   **proceso bibliográfico de la Editorial**, y lo nuevo que ingrese por
   Editorial puede almacenarse tanto en la **metadata de Koha** como en
   el **repositorio de libros**.
4. **Cristóbal:** la idea de un desarrollo más moderno tiene bastante
   potencial; hay «arta información que podríamos interconectar
   fácilmente».

## B. Interpretación técnica — `[INFERENCIA]`

- La plataforma deja de ser «frontend de una editorial» y pasa a ser un
  **sistema de registro bibliográfico-editorial** con portal público:
  ingresa, valida, guarda el proceso y publica.
- **Koha es la fuente de verdad de la metadata bibliográfica**; el
  repositorio de libros (`.6`, FTP) es el depósito de archivos. El
  desarrollo propio se posiciona como la **capa de proceso y
  presentación** entre ambos.
- El flujo editorial nuevo se escribe en **dos destinos
  institucionales** (Koha + repositorio), no solo en la plataforma —
  eso implica escritura, no solo lectura, contra Koha.
- La app Laravel **NubeUOH** (`koha-dev`, 172.16.0.138) probablemente
  ya hace parte de este papel hoy (front de libros digitales). Si es
  así, la plataforma la **sucede o la absorbe** — pregunta abierta
  para Cristóbal.

## C. Evidencia técnica levantada el mismo día — `[HECHO VERIFICADO]`

| Capacidad | Estado al 27-oct |
|---|---|
| Koha REST API v1 | **Viva** en `https://buscador.uoh.cl:8443/api/v1/` (interfaz staff): 198 paths; `/api/v1/public/biblios/{id}` entrega MARCXML y marc-in-json **sin credenciales** |
| Registros Koha | MARC21, migrados de SIRSI (`003=SIRSI`) |
| OAI-PMH del OPAC | **Vivo** en `https://buscador.uoh.cl/opac/oai.pl` — Identify OK, formatos `oai_dc`/`marc21`/`marcxml`, `deletedRecord: persistent`. Repo ID aún por defecto `KOHA-OAI-TEST` |
| Búsqueda pública en API | No existe endpoint `/public/biblios` de listado — la lectura masiva sin credenciales sería vía OAI-PMH |
| Escritura en Koha | **No verificada** — requiere cuenta staff habilitada para API |
| Repositorio de libros `.6` | **Caído** desde el 23-oct (incidente Proxmox, SOP-10593); contrato de archivos desconocido |
| NubeUOH `.138` | Responde :80 con app Laravel + login; sin acceso, código y relación con `.6` por confirmar |

## D. Consecuencias sobre el trabajo previo

| Pieza | Efecto |
|---|---|
| OMP ensayo + tema | Queda como **referencia funcional y fallback**; su flujo editorial es el benchmark. No se descarta |
| Editora (prototipo Angular+Spring) | Pasa de «producto editorial propio» a **núcleo del PMV institucional**; la rebanada catálogo ya cubre el subdominio público |
| Rebanada vertical | Sigue válida: catálogo, ficha, descarga, panel — pero el modelo debe absorber *procedencia* (Koha/Editorial) e *identificadores* (biblionumber, ISBN) |
| Decisión «OMP vs propio» | Se reabre a favor de **propio con OMP de respaldo**, condicionada a que las integraciones Koha/repo resulten reales |

## E. Condiciones de falsación — si se cumple una, se reevalúa

1. Cristóbal/DTI no habilitan escritura en Koha vía API ni un canal
   alternativo documentado → el panel deja de poder «guardar el proceso
   en Koha»; la plataforma pasaría a ser solo lectura + portal.
2. El repositorio `.6` no tiene un contrato recuperable (estructura de
   archivos enlazable a biblionumber) ni se puede instalar una API →
   la plataforma tendría que ser ella misma el depósito de archivos.
3. La institución no acepta la propiedad intelectual compartida /
   licencia open source → se reevalúa donación vs desarrollo interno.

## F. Pendientes que esta decisión crea

- [ ] Contrato del repositorio `.6`: estructura de carpetas, convención
      de nombres, cómo enlaza hoy Koha → archivo. **Responsable: Cristóbal.**
- [ ] Cuenta staff de Koha con permisos API (lectura completa + edición
      de registros) para probar escritura del campo 856. **DTI/Cristóbal.**
- [ ] ¿NubeUOH queda reemplazada, convive o se migra? **Cristóbal.**
- [ ] Acuerdo escrito de propiedad/licencia antes de invertir más
      desarrollo. **Bernardo + usuario.**
- [ ] Nombre institucional de la plataforma (el nombre de trabajo
      «Editora» ya no cubre Biblioteca). **Jefaturas.**
