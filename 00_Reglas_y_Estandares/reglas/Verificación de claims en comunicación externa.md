# Verificación de claims en comunicación externa

Toda comunicación que sale del vault hacia afuera — correos de postulación, cotizaciones, propuestas comerciales, posts, media kits — y que contiene **claims factuales sobre proyectos, productos, stacks o resultados** se construye consultando las fuentes canónicas en el momento de escribir, no desde la memoria de sesión.

## Origen de la regla

2026-12-17: al redactar un correo de postulación laboral se afirmó que existía "una app de trazabilidad de fruta en Flutter" — fusión inexistente de dos proyectos reales (Frunexis, sistema web Angular de trazabilidad agrícola; Sconect, plataforma clínica Flutter). El mismo error omitió el mejor argumento disponible: Sconect opera agendamiento por WhatsApp vía n8n en producción, un match directo con la oferta. La causa fue redactar desde memoria de sesión sin abrir un solo MOC, estando las fuentes a un comando de distancia — la violación exacta del principio de `continuidad-sesion` ("estado verificable del disco, no memoria de conversación") aplicado a comunicación externa.

## Procedimiento

Antes de escribir cualquier pieza externa con claims sobre proyectos:

1. **Abrir el MOC de cada proyecto mencionado** — el stack, estado y evidencia vigentes están ahí, no en la memoria.
2. **Verificar cada claim individualmente**: stack técnico, estado (producción/demo/descartado), métricas, fechas. Si un claim no tiene fuente verificable, se reformula o se elimina.
3. **Minar antes de escribir**: revisar los MOCs de proyectos relevantes buscando *también* lo que no se sabía — la mejor evidencia suele ser la que la memoria no tenía presente (el caso n8n/WhatsApp de Sconect).
4. La memoria de sesión sirve como índice de *dónde* buscar, nunca como evidencia.

## Excepción

Comunicación puramente interna o conversacional sin claims factuales (coordinación, avances informales entre sesiones) no requiere el procedimiento — aunque la verificación sigue siendo buena práctica.
