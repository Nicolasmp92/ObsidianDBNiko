# Regla crítica: un servidor por proyecto

**Estado:** CRÍTICA — sin excepciones. Establecida por el usuario 2026-12-18.

## La regla

Al levantar servidores locales (dev servers, builds servidas, backends, proxies), queda **estrictamente prohibido** dejar múltiples instancias del mismo servicio corriendo. Un servidor por proyecto, nada más.

## Lo que pasó (evidencia del daño)

2026-12-18, note ASUS TUF: una sesión de trabajo en Sconect dejó corriendo simultáneamente:
- **Dos** servidores python `http.server` en el mismo puerto 4205 (duplicado exacto)
- El dev server Flutter en 4204 (141MB RAM) sin uso, mientras se trabajaba con la build release en 4205
- Procesos java huérfanos de Maven/Gradle de sesiones anteriores

Resultado: RAM consumida sin propósito y confusión sobre qué servidor es el bueno.

## Protocolo obligatorio

1. **Antes de levantar un servidor, verificar si ya existe uno** en ese puerto/proyecto (`netstat -ano | grep <puerto>` o equivalente). Si existe: reusarlo o matarlo primero — nunca sumar un duplicado.
2. **Al terminar de usar un servidor, matarlo en la misma sesión** o documentar explícitamente en el punto de retomada que queda corriendo y por qué.
3. **Un solo servidor por proyecto por máquina.** Si el proyecto tiene dev (hot reload) y release-served, solo uno corre a la vez; el otro se baja.
4. **Al cerrar sesión**: auditar procesos huérfanos propios (java/python/dart/node) antes de dar por terminado.
