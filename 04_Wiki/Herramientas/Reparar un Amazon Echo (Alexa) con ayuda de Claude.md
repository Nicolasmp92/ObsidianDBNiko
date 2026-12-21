---
tipo: nota-tecnica
actualizado: 2026-12-20
tags: [herramientas, alexa, echo, reparacion, ia]
---

# Reparar un Amazon Echo (Alexa) con ayuda de Claude

> **Pregunta que responde esta nota:** tengo un Echo/Alexa fallando — ¿cómo lo diagnostico y reparo usando a Claude como guía técnica?
>
> **Respuesta corta:** Claude no repara el equipo — actúa como técnico de consulta. El flujo que funciona: (1) identificar modelo/generación, (2) descartar lo obvio por software (reinicio → reset parcial → factory reset), (3) si es hardware, usar iFixit + Claude para interpretar síntomas → placa sospechosa, y (4) decidir repuesto vs reemplazo. El 80% de las fallas de Alexa se resuelven en la capa de software/red sin abrir el equipo. El detalle abajo.

## 1. Cómo entra Claude en el proceso

Claude sirve en tres momentos concretos del arreglo:

| Momento | Qué pedirle a Claude | Qué NO puede hacer |
|---|---|---|
| **Diagnóstico** | Describir síntomas exactos (colores del anillo, sonidos, comportamiento al enchufar) → te devuelve la lista de causas ordenadas por probabilidad | Ver el equipo; hay que describirle todo |
| **Desarmado** | Explicarle qué modelo es → te guía paso a paso con advertencias (dónde están los tornillos ocultos, qué cintas ZIF no tirar, qué adhesivo ceder con calor) | No tiene la vista en tiempo real — complementar con fotos del propio equipo y guías iFixit |
| **Decisión** | Con síntoma + foto de la placa (descrita) te ayuda a decidir entre resoldar/reponer placa vs declararlo muerto | No mide voltajes ni garantiza el repuesto |

**Tip de prompting que funciona mejor:** darle el modelo exacto + la generación + los síntomas observados en orden cronológico ("enchufo → no enciende nada / anillo violeta oscila / suena distorsionado"). Claude diagnostica mucho mejor con lenguaje de observación que con "está mala".

## 2. Capa 1 — Software y red (resolver sin destornillador)

Orden de agotamiento antes de sospechar hardware:

1. **Reinicio duro**: desenchufar el adaptador, esperar **10–30 s**, reenchufar. Resuelve la mayoría de los "no responde".
2. **Verificar alimentación**: usar SOLO el adaptador original — los Echo son sensibles a fuentes genéricas de menor amperaje (Echo Dot 2ª: 9W; modelos grandes: 15–30W). Un adaptador sub-potenciado da síntomas fantasmas: se apaga, no responde, anillo errático.
3. **Mute/cobertura**: anillo rojo = micrófono apagado (botón de mute). Anillo violeta oscilante = intentando conectar WiFi.
4. **WiFi**: acercar al router, alejar de microondas/monitores de bebé; clave es **case-sensitive**; reiniciar router 30 s y dejar que el Echo conecte primero.
5. **Reset parcial** (conserva dispositivos smart home): mantener botón **Action 20 s** → anillo se apaga y vuelve → modo setup.
6. **Factory reset** (borra todo): mantener **Volumen− + Micrófono off 20 s** (Echo Dot gen 2–5). Gen 1: botón físico debajo con clip. Gen 6/Dot Max: combinaciones distintas (ver tabla oficial Amazon).
7. **Desregistrar**: si vas a vender/donar o el equipo queda zombie, quitarlo de la cuenta Amazon desde la app — eso borra la asociación que a veces impide re-emparejar.

## 3. Capa 2 — Hardware (con iFixit + Claude)

Puntuación de reparabilidad iFixit del Echo original: **7/10** — desarmable pero complejo; sin documentación oficial, el reensamblado es la parte difícil.

**Síntoma → placa sospechosa** (arquitectura de 3 placas + parlantes en la mayoría de los Echo):

| Síntoma | Probable causa | Pieza |
|---|---|---|
| No enciende nada | Adaptador muerto → cable cortado → placa de poder | Power/Speaker driver board |
| Enciende pero suena distorsionado o sin audio | Driver de parlantes | Power/Speaker board o parlante mismo |
| No conecta WiFi ni Bluetooth con red sana | Módulo inalámbrico | Motherboard (MLB) |
| Anillo no ilumina / micrófonos muertos | Placa superior de micrófonos | MIC board |
| Enciende tras golpe/caída pero falla intermitente | Ribbon ZIF flojo | Re-sentar cables ribbon |

**Puntos de desarmado que valen oro** (iFixit teardown Echo):
- La base se abre pelando la **pata de goma adhesiva** — debajo hay 4 tornillos **T10 Torx larguísimos** (~43 mm). No hay tornillos a la vista: Amazon sella estéticamente.
- Las 3 placas se comunican por **cables ribbon con conectores ZIF** — levantar la pestañita café/negra ANTES de tirar la cinta; tirarla con pestaña cerrada la rompe.
- La cubierta de tela va pegada — se retira con cuidado y hay que re-adherirla (cinta) al cerrar.
- **Parlantes = componente más probable de fallar y el más fácil de reemplazar.**

**Herramientas:** destornillador Torx T10, spudger/púas de apertura, pinzas, pistola de calor suave (adhesivos), multímetro (verificar que el adaptador entregue su voltaje nominal), y cinta para re-ensamble de la tela.

## 4. Caso especial — equipo en blacklist de Amazon

Si el Echo fue reportado como robado/fraudulento, Amazon lo mete en blacklist: **no se registra en ninguna cuenta y no hay desbloqueo oficial**. La única vía de resurrección es reemplazar el firmware de fábrica — pero depende del modelo:

| Modelo (etiqueta) | Equipo | ¿Unlock público? |
|---|---|---|
| RS03QR | Echo Dot 2ª gen | ✅ amonet |
| XC56PY | Echo 2ª gen | ✅ |
| D9N29T | Echo Dot 3ª gen (2018) | ✅ |
| **C78MP8** | **Echo Dot 3ª rev. "crumpet"** | **❌ sin exploit conocido** (issue echo-dot-assist #178) |
| B7W64E | Echo Dot 4ª gen | 🚧 en progreso |
| C2N6L4 | Echo Dot 5ª gen | ✅ firebreak |
| Con reloj / Pop / Dot Max | — | ❌ |

Con unlock, el flujo es: exploit (soldando/puenteando test pads en placa) → Linux → satélite de voz de **Home Assistant** → Claude como agente conversacional. Proyectos: `echo-dot-assist` (GitHub Gamer92000) y Pinna (getpinna.dev).

**Sin unlock disponible, la única resurrección real es "reshell"**: vaciar la carcasa y meterle un cerebro nuevo (ej. Raspberry Pi Zero 2W + micrófono USB corriendo el mismo satélite de HA). Reusa el cuerpo de tela; el hardware original queda descartado. Caso documentado: unidad `C78MP8` en blacklist, verificada sin exploit el 2026-12-21.

## 5. Decisión económica

- **Repuesto vs equipo nuevo**: las placas sueltas se consiguen en eBay/AliExpress por US$10–25 + envío; un Echo Dot nuevo cuesta ~US$30–50. Vale la pena abrir si la falla apunta a parlante o power board; si es motherboard, casi siempre conviene reemplazo.
- **Adaptador**: es el repuesto de mejor retorno — un Echo "muerto" con fuente quemada revive por US$8–12 (verificar voltaje/amperaje exactos: mal común usar una genérica que "calza").
- **Criterio de corte**: si tras factory reset el equipo no entra ni a modo setup (anillo naranja), es hardware — no seguir intentando por software.

## 6. Flujo resumido

```
Falla reportada
  → Reinicio 30 s + adaptador original          ¿revive? → listo
  → Reset parcial (Action 20 s)                 ¿revive? → listo
  → Factory reset (Vol− + Mic off 20 s)         ¿entra a setup? → reconfigurar en app
  → Hardware: iFixit teardown del modelo exacto
      → multímetro al adaptador → power board → ZIF re-seat
      → placa identificada → cotizar repuesto vs equipo nuevo
```

## Fuentes

- Amazon Help — *Alexa Doesn't Understand or Respond to Your Request*; *Reset Your Echo Dot (2nd–5th Gen)*; *Restart Your Alexa Built-in Device* (amazon.com, consultado 2026-12-20)
- iFixit — *Amazon Echo Troubleshooting*, *Amazon Echo Teardown* (repairability 7/10), *Power and Speaker Driver Board Replacement* (guía 57009), *Motherboard Replacement* (guía 60656), *Echo 2nd Gen / Echo Dot 2nd Gen Troubleshooting* (ifixit.com, consultado 2026-12-20)
- iTechGuides / mobilestalk — combinaciones de reset por generación, incl. Echo Dot 6ª gen y Dot Max (consultado 2026-12-20)
