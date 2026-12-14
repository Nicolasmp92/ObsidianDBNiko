---
tipo: guia-acciones
proyecto: namp
estado: en-curso
actualizado: 2026-12-14
tags: [instagram, marketing, manual-usuario]
---

# Acciones manuales — Lanzamiento Instagram NAMP

Todo lo que solo tú puedes hacer, en orden, con tiempos estimados.
Cada bloque es independiente: puedes hacer uno, seguir con otras cosas
y retomar después. Marca los `[x]` a medida que avanzas.

**No hace falta internet especial ni PC para los bloques 1-3: solo el
teléfono con Instagram instalado.**

---

## Bloque 1 — Limpieza de la cuenta (teléfono, ~15 min)

La cuenta existe con contenido antiguo. Regla: **archivar, no eliminar**
(archivar es reversible, queda en "Tu actividad → Archivadas").

- [x] Abrir Instagram → tu perfil → menú **☰** (arriba a la derecha)
- [x] *Tu actividad* → *Fotos y videos* → *Publicaciones*
- [x] *Seleccionar* → marcar todas → **Archivar**
- [x] Si hay reels: pestaña *Reels* dentro de Tu actividad → mismo proceso
- [x] Destacadas viejas: en el perfil, mantener presionada cada una →
      *Eliminar destacada* (las historias quedan archivadas, no se pierden)
- [x] Etiquetadas: pestaña de etiquetas del perfil → fotos personales →
      ⋯ → *Ocultar de mi perfil*
- [x] Opcional: dejar de seguir cuentas ajenas a la marca

**Puedes parar aquí y seguir otro día. Lo archivado es recuperable.**

---

## Bloque 2 — Configurar el perfil (teléfono, ~10 min)

### 2.1 Descargar el avatar al teléfono

Abre en el navegador del teléfono:

```
https://namp.cl/media-ig/avatar-instagram.png
```

Mantén presionada la imagen → *Descargar/Guardar imagen*.

### 2.2 Datos del perfil

En Instagram: perfil → *Editar perfil*:

- [x] **Foto de perfil:** la que acabas de descargar
- [x] **Nombre visible:** `NAMP Ingeniería`
- [x] **Usuario (handle):** `@namp.cl`
      - Si dice que no está disponible, prueba en orden:
        `@nampingenieria` → `@namp_ingenieria`
      - **Anota aquí cuál quedó:** ______________
- [x] **Bio** (copiar exactamente estas 3 líneas):

```
Consultora de servicios informáticos — Santiago, Chile
Desarrollo a medida · consultoría · soporte
Pruébalo: demo-kpp.namp.cl
```

- [x] **Enlace:** `namp.cl`
- [x] Guardar

### 2.3 Convertir a cuenta profesional

- [x] Perfil → ☰ → *Configuración* → *Tipo de cuenta y herramientas* →
      *Cambiar a cuenta profesional*
- [x] Categoría: **Empresa de software** (o Servicio de TI)
- [x] Tipo: **Empresa** (no Creador)
- [x] Correo de contacto público: `contacto@namp.cl`
- [x] WhatsApp de contacto: `+56 9 6397 8090`
- [x] Cuando pregunte por vincular página de Facebook: puedes saltarlo
      por ahora (será necesario en el Bloque 4, pero no para publicar manual)

**No pierdes nada al convertir: posts, seguidores y mensajes quedan igual.**

---

## Bloque 3 — Publicar las 3 piezas semilla (teléfono, ~10 min)

Un perfil vacío no convierte: publica las 3 antes de compartir el handle
con nadie. Orden importante: primero la presentación, al final el producto.

### Post 1 — Presentación

- [x] En el navegador del teléfono abre y descarga:
      `https://namp.cl/media-ig/post-01-lanzamiento.png`
- [x] Abre el caption en otra pestaña:
      `https://namp.cl/media-ig/caption-post-01-lanzamiento.txt`
      → selecciona todo y copia
- [x] Instagram → botón **+** → *Publicación* → elige el PNG descargado
- [x] **Importante:** en la pantalla de recorte, pellizca para que la
      imagen quede completa en formato cuadrado (viene lista 1080×1080,
      no debería pedir recorte)
- [x] Pega el caption en el texto → *Compartir*

### Post 2 — Servicios

- [x] Descargar: `https://namp.cl/media-ig/post-02-servicios.png`
- [x] Caption: `https://namp.cl/media-ig/caption-post-02-servicios.txt`
- [x] Publicar igual que el anterior

### Post 3 — KPP con demo

- [x] Descargar: `https://namp.cl/media-ig/post-03-kpp.png`
- [x] Caption: `https://namp.cl/media-ig/caption-post-03-kpp.txt`
- [x] Publicar igual

- [x] Verificación final: mira tu perfil — deben verse las 3 piezas en
      la grilla, en orden inverso (KPP arriba). La grilla se ve
      coherente porque las 3 comparten sistema visual.

**Hasta aquí el Instagram ya está vivo y presentable. Los bloques
siguientes son automatización — hazlos con calma, no son urgentes.**

---

## Bloque 4 — Setup Meta para publicación por API (PC, ~25 min, otro día)

Con esto `publish.py` publica con un comando y se puede programar
contenido. Instrucciones detalladas también en
`02_Outputs/NAMP/2026-11-06-media-kit-instagram/PUBLICACION.md`.

### 4.1 Página de Facebook (requisito de la API, ~5 min)

- [ ] Entrar a `facebook.com/pages/create` con tu Facebook personal
- [ ] Nombre: `NAMP Ingeniería`, categoría: Software/Servicios informáticos
- [ ] No hace falta alimentarla — la API la exige, nadie la verá
- [ ] Vincularla: Instagram → ☰ → *Configuración* → *Cuenta* →
      *Vincular a otras apps* → Facebook

### 4.2 App de Meta + token (~15 min)

- [ ] `developers.facebook.com` → *Mis apps* → *Crear app* → tipo **Business**
      → nombre `NAMP Instagram`
- [ ] En el panel de la app: *Agregar producto* → **Instagram** →
      *API setup with Instagram login*
- [ ] En *Generate access token*: autorizar con la cuenta `@namp.cl`
- [ ] Permisos necesarios: `instagram_basic` + `instagram_content_publish`
- [ ] Copiar el token (ojo: el de larga duración — hay instrucción en
      PUBLICACION.md para intercambiarlo por uno de 60 días)
- [ ] Anotar el **IG User ID** (aparece en el mismo panel)

### 4.3 Entregarme las credenciales de forma segura

**NO las pegues en el chat.** Haz esto:

- [ ] Copia el archivo `.env.example` del kit como `.env` en la misma
      carpeta (`02_Outputs/NAMP/2026-11-06-media-kit-instagram/`)
- [ ] Rellena ahí el token y el IG User ID (el archivo está en gitignore,
      no se sube a ningún lado)
- [ ] Avísame "listo el .env" y yo lo tomo del archivo

---

## Bloque 5 — API key de Gemini para nanobanana (PC, ~10 min)

Para generar imágenes de ambiente fotográficas con IA (mejora visual
de futuros posts). Costo: ~$0.04 USD por imagen (25 imágenes por dólar).

- [ ] Entrar a `aistudio.google.com` con tu cuenta Google
- [ ] Menú lateral → *Get API key* → *Create API key*
- [ ] Seleccionar proyecto existente o crear uno nuevo
- [ ] **Activar billing** en ese proyecto (pedirá tarjeta en Google Cloud
      — el consumo real será de centavos; puedes poner alerta de
      presupuesto en $2 USD para tranquilidad)
- [ ] Guardar la key en el mismo `.env` del Bloque 4.3 como
      `GEMINI_API_KEY=...`
- [ ] Avísame — yo construyo la prueba de concepto con la primera
      imagen generada para que evalúes calidad antes de seguir

**Alternativa gratis para evaluar antes de meter tarjeta:** en
`aistudio.google.com` puedes generar imágenes manualmente en la interfaz
sin API key. Si quieres probar el estilo primero, dime y te paso los
prompts listos para copiar/pegar ahí.

---

## Referencia rápida — lo que NO depende de ti

Mientras tú haces esto, yo puedo ir avanzando en:

- [ ] Prueba de concepto nanobanana (queda lista esperando tu key)
- [ ] Historias para las destacadas (plantilla lista, falta contenido)
- [ ] Calendario editorial de los siguientes productos (DSpace-CRIS/IPLACEX,
      MP, etc.)
- [ ] Pipeline completo de generación automatizada

Cuando termines cada bloque, avísame cuál quedó — no hace falta orden
estricto después del Bloque 3.

---

## Bloque 6 — Historias y destacadas (teléfono, 20 min)

Las 6 historias para alimentar las 4 destacadas ya están listas y en URLs
públicas. Descárgalas en el teléfono o compu (donde publiques) desde:

| Historia | URL |
|---|---|
| Servicios 1 — los 3 servicios | `https://namp.cl/media-ig/historias/servicios-01.png` |
| Servicios 2 — cómo trabajamos | `https://namp.cl/media-ig/historias/servicios-02.png` |
| Proyectos — KPP en producción | `https://namp.cl/media-ig/historias/proyectos-01.png` |
| Demo KPP 1 — pruébalo libremente | `https://namp.cl/media-ig/historias/demo-kpp-01.png` |
| Demo KPP 2 — qué puedes probar | `https://namp.cl/media-ig/historias/demo-kpp-02.png` |
| Contacto — canales | `https://namp.cl/media-ig/historias/contacto-01.png` |

### 6.1 Publicar las historias

- [ ] Publicar las 6 como historias (mejor desde el teléfono: la app de
      escritorio no siempre permite historias). Puedes publicarlas todas
      seguidas — no saturan el feed de nadie.
- [ ] En **demo-kpp-01** y **demo-kpp-02**: antes de publicar, agregar
      sticker de **enlace** con `https://demo-kpp.namp.cl` (etiqueta:
      "Probar demo"). Es el único link clickeable que existe en historias
      — vale oro.
- [ ] En **contacto-01**: sticker de enlace con `https://namp.cl`
      (opcional; también puedes dejar el sticker de WhatsApp si aparece).

### 6.2 Crear/rellenar las destacadas

Las portadas ya las tienes (se publican como portada al crear la
destacada). Para cada una:

- [ ] **Servicios**: portada `destacada-servicios.png` + historias
      servicios-01 y servicios-02
- [ ] **Proyectos**: portada `destacada-proyectos.png` + historia
      proyectos-01
- [ ] **Demo KPP**: portada `destacada-demo-kpp.png` + historias
      demo-kpp-01 y demo-kpp-02
- [ ] **Contacto**: portada `destacada-contacto.png` + historia
      contacto-01

Cómo: mantén presionada la portada vacía (o crea destacada nueva desde
una historia publicada → *Destacar* → asignar nombre) → *Editar
destacada* → *Editar portada* → elegir la imagen de portada desde la
galería.

Las portadas están en el kit local
(`02_Outputs\NAMP\2026-11-06-media-kit-instagram\`) o búscalas en
`https://namp.cl/media-ig/destacada-servicios.png` (idem proyectos,
demo-kpp, contacto).
