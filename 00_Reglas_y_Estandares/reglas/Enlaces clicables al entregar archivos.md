# Regla — Enlace clicable al entregar archivos

Siempre que se genere, cree o entregue un archivo (documento, informe, guía,
PDF, script, plantilla, etc.), la respuesta al usuario debe incluir la
referencia clicable al archivo en el formato del agente:

```
<ref_file file="C:/ruta/absoluta/al/archivo.md" />
```

## Por qué

Permite abrir el entregable con un solo clic desde el chat, sin navegar el
árbol de carpetas. Sin el enlace, el usuario puede terminar abriendo otro
archivo (ej. un log mencionado de paso) y confundirlo con el resultado.

## Alcance

- Aplica a todo agente que trabaje en este vault, en cualquier PC.
- Aplica al archivo principal entregado; los archivos auxiliares mencionados
  (logs, fuentes) también se enlazan si se citan en la respuesta.
- Complementa, no reemplaza, el registro tipificado en `log.md`
  (`02_Outputs/log.md` para entregables).

## Origen

Solicitado por el usuario el 2026-12-18 tras generar la
[[Guia - Replicacion del cerebro del vault|guía de replicación del cerebro]],
donde la ausencia de enlace directo causó que abriera el log en vez del
documento.
