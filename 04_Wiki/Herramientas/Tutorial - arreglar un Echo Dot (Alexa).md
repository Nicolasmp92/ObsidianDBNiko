---
tipo: tutorial
actualizado: 2026-12-21
tags: [herramientas, alexa, echo-dot, reparacion, tutorial]
---

# Tutorial — arreglar un Echo Dot (Alexa)

> **Pregunta que responde esta nota:** mi Echo Dot falla — ¿qué hago, paso a paso, para revivirlo?
>
> **Respuesta corta:** seguir los pasos en orden y no saltarse ninguno. El ~80% de las fallas se resuelve entre el Paso 1 y el Paso 5 (software/red), sin destornillador. Solo si tras el factory reset el Dot no entra a modo setup (anillo naranja) se pasa a hardware. Investigación de fondo en [[Reparar un Amazon Echo (Alexa) con ayuda de Claude]].

## Paso 0 — Identifica tu generación y tu síntoma

Los botones de reset cambian según la generación, así que esto va primero. Mira la **etiqueta bajo el equipo** (modelo) o en la app Alexa: *Dispositivos → Echo y Alexa → tu Dot → Información del dispositivo*.

| Generación | Aspecto | Modelo (etiqueta) |
|---|---|---|
| 1ª (2016) | "Puck" plano, 2 botones arriba | — (botón de reset oculto en la base) |
| 2ª (2016) | Puck plano, 4 botones arriba | RS03QR |
| 3ª (2018/19) | Puck grueso cubierto de tela | D9N29T / C78MP8 |
| 4ª (2020) | **Esfera**, anillo de luz en la base | B7W64E |
| 5ª (2022) | Esfera (igual a la 4ª por fuera) | C2N6L4 (con reloj: C4E8S3) |
| 6ª / Dot Max (2025) | Esfera más reciente, **barra** de luz | — (combos distintos, ver Paso 4) |

Y traduce el anillo de luz antes de tocar nada:

| Color / patrón | Significado |
|---|---|
| Naranja girando | Modo setup (esperando configuración en la app) |
| Violeta oscilante | Intentando conectar al WiFi / falla de red |
| Rojo fijo | Micrófono silenciado (botón 🚫 presionado) |
| Azul + cian girando | Escuchando / procesando — el equipo está vivo |
| Apagado total | Sin alimentación o micrófono muteado sin anillo |

## Paso 1 — Reinicio duro

- [ ] Desenchufa el adaptador de la corriente (no solo del Dot).
- [ ] Espera **30 segundos** completos.
- [ ] Reenchufa y espera 1–2 min a que termine el arranque (anillo azul → apagado).

Si responde a "Alexa" → listo. Si no, sigue.

## Paso 2 — Descarta la alimentación

- [ ] Usa **solo el adaptador original** del Dot. Uno genérico de menor amperaje produce síntomas fantasmas: se apaga solo, anillo errático, no responde.
- [ ] Revisa el cable en toda su extensión: dobleces agudos cerca de las puntas, mordidas de mascota, pinzamientos.
- [ ] Si tienes multímetro: mide que el adaptador entregue su voltaje nominal (impreso en la etiqueta, típico 12V o 15V según gen).
- [ ] Prueba otro enchufe de pared directo (sin alargador ni protector).

## Paso 3 — Descarta el WiFi

- [ ] Anillo rojo fijo → presiona el botón 🚫 (micrófono): estaba muteado, no roto.
- [ ] Reinicia el router 30 s; espera a que el Dot reconecte **antes** que el resto de los equipos.
- [ ] Acerca el Dot al router temporalmente; aléjalo de microondas y monitores de bebé.
- [ ] Si cambiaste la clave del WiFi: en la app Alexa, *Dispositivos → tu Dot → Cambiar red WiFi* — la clave es **case-sensitive**.

## Paso 4 — Reset parcial (conserva tus dispositivos smart home)

- [ ] **Gen 2–5:** mantén presionado el botón **Action** (el del punto) **20 s** → el anillo se apaga y vuelve → entra a modo setup.
- [ ] **Gen 6:** mantén **Mic off + Vol up 15 s** → barra naranja.
- [ ] **Gen 1:** clip en el agujero de reset de la base.
- [ ] Vuelve a configurar en la app Alexa (*+ → Agregar dispositivo*).

## Paso 5 — Factory reset (borra todo, última opción de software)

- [ ] **Gen 2–5:** mantén **Vol − + Mic off 20 s** → anillo se apaga y vuelve → modo setup.
- [ ] **Gen 6:** mantén **Vol − + Mic off 25 s** → barra naranja.
- [ ] Reconfigura desde cero en la app.
- [ ] Si el Dot quedó "zombie" en tu cuenta: app Alexa → *Dispositivos → tu Dot → ⚙ → Desregistrar*, y vuelve a agregarlo.

**Criterio de corte:** si después del factory reset el anillo **nunca** llega a naranja/modo setup, es hardware. No seguir insistiendo por software.

## Paso 6 — Hardware (solo si llegaste hasta acá)

Antes de abrir, el check de mayor retorno es el **adaptador**: un Dot "muerto" con fuente quemada revive por ~US$8–12 consiguiendo el repuesto exacto (mismo voltaje y amperaje — que "calce" no basta).

Si el adaptador mide bien:

| Síntoma | Pieza sospechosa |
|---|---|
| No enciende nada, adaptador bueno | Placa de poder |
| Enciende, suena distorsionado o mudo | Parlante o placa driver (pieza más fácil de reemplazar) |
| No conecta WiFi/BT con red sana | Placa madre → casi siempre conviene equipo nuevo |
| Anillo no ilumina / no escucha | Placa de micrófonos |
| Falla intermitente tras caída | Cable ribbon ZIF flojo → re-sentar |

Guías por modelo en iFixit (reparabilidad 7/10; los tornillos van **escondidos bajo la pata de goma adhesiva** y los ribbons ZIF se abren levantando la pestaña, nunca tirando). Proceso completo y decisión repuesto-vs-nuevo en [[Reparar un Amazon Echo (Alexa) con ayuda de Claude]].

## Resumen en una línea

```
Reinicio 30 s → adaptador original → WiFi/mute → Action 20 s → Vol−+Mic off 20 s → ¿naranja? → app │ ¿nada? → adaptador → iFixit → repuesto vs nuevo
```

## Fuentes

- Amazon Help — *Reset Your Echo Dot (2nd–5th Gen)*, *Reset Your Echo Dot (6th Gen)*, *Which Echo Dot Do I Have?* (amazon.com, consultado 2026-12-21)
- iFixit — *Amazon Echo Troubleshooting*, *Amazon Echo Teardown* (ifixit.com, consultado 2026-12-20)
- Tabla de modelos/codenames — wiki BitByte y getpinna.dev (consultado 2026-12-21)
