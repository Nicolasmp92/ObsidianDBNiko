---
description: "Estándares Front-End — Flutter/Dart minimalista: feature-first, BLoC, mobile-first real, analyze+test verdes"
trigger: always_on
---

# Estándares Front-End — Flutter/Dart (canónico del vault)

Versión canónica generalizada desde la adaptación de Sconect (`.devin/rules/frontend-standards.md`).
Cada repo Flutter la adapta a su contexto en su propio `.devin/rules/` — las mejoras
descubiertas en un repo se promueven de vuelta a este documento (ver
[[../reglas/Sincronización vault-devin|Sincronización vault ↔ .devin]]).

Stack vigente: **Flutter** (Dart ^3.11) con **flutter_bloc** para estado,
arquitectura feature-first en `lib/features/<dominio>/{data,domain,presentation}`.

# 0. Principio rector: minimalismo medible

- **Cada dependencia justifica su peso o no entra.** Antes de añadir un paquete
  de pub.dev: evaluar mantenimiento, popularidad, null-safety y si Flutter/Dart
  ya lo resuelve. Nuevas dependencias pasan por `interrogatorio-adopcion`.
- Menos reglas, más verificables: `flutter analyze` (flutter_lints) y
  `dart format` mandan sobre convenciones de estilo.
- Widgets `const` siempre que sea posible — es la micro-optimización con mayor
  retorno en rebuilds y es verificable por lint.

# 1. Arquitectura (feature-first)

- `lib/core/`: tema (`app_colors.dart` / theme data), config, widgets y
  utilidades transversales. Agnóstico al negocio.
- `lib/features/<dominio>/`: `data/` (datasources, repos impl), `domain/`
  (entidades, repos abstractos, casos de uso), `presentation/` (bloc, screens,
  widgets). La dependencia apunta hacia `domain`; `data` implementa, nunca al revés.
- **BLoC como patrón de estado**: events → bloc → states; nada de lógica de
  negocio en widgets ni `setState` en features grandes. `setState` queda
  reservado para widgets triviales y efímeros.
- **Lenguaje ubicuo en español** para el dominio visible; código e
  identificadores en inglés solo cuando es convención Dart/flutter.
- Sin `dynamic` salvo parsing justificado; modelos con `fromJson`/`toJson`
  explícitos. Nada de generación de código hasta que el dolor la justifique.
- **AHA (Avoid Hasty Abstractions):** duplicación leve > abstracción prematura.
  Un widget se extrae a `core/` cuando se repite en 3 lugares.

# 2. Auth y HTTP

- Cliente **Bearer**: token en storage seguro (`flutter_secure_storage` —
  pasa por interrogatorio antes de adoptarse). Nunca en `SharedPreferences` plano.
- Interceptar 401 → forzar re-login. Nunca loguear el token ni credenciales.
- `Cookie` httpOnly es solo para una eventual web admin; el app móvil no depende de ella.
- Timeouts explícitos en todo cliente HTTP; nada de esperas infinitas en red móvil.

# 3. UX

- WCAG 2.1+: contraste ≥ 4.5:1, **touch targets ≥ 48 px**.
- Paleta centralizada en `core/theme/` — sin colores mágicos sueltos en widgets.
- **Mobile-first real**: probar en pantalla angosta antes de cerrar una pantalla.
- Textos visibles al usuario en español.
- **Feedback de operaciones async obligatorio**: todo botón que dispara una
  operación de red muestra estado de carga (spinner o botón deshabilitado con
  indicador) y resultado (éxito/error). Nada de taps que "no hacen nada"
  mientras la red trabaja. Si la operación tarda, el usuario lo ve.
- **Acciones de diálogo por importancia**: en móvil los botones van en bloque
  vertical — la acción principal primero, la de salida después — y la jerarquía
  la comunica el color (relleno = principal, texto plano = salida), no el ancho.
  Patrón de referencia: `AccionesDialogo` de Sconect (`core/widgets/acciones_dialogo.dart`).
- Respeta `MediaQuery` y safe areas; nada de tamaños fijos que rompan en pantallas chicas.

# 4. Estado y rendimiento

- `BlocBuilder` con `buildWhen` cuando solo una parte del estado importa;
  `BlocListener` para efectos (navegación, snackbars), nunca ambos anidados sin criterio.
- Listas largas siempre con `ListView.builder` o equivalente lazy.
- Imágenes de red con cache (`cached_network_image` solo si pasa interrogatorio)
  y placeholder — nunca un hueco gris sin feedback.

# 5. Workflow y Testing

- `flutter analyze` + `flutter test` verdes antes de cerrar una tarea.
- `dart format` aplicado antes de commit.
- Tests junto a la feature (`test/` espejo de `lib/`). Bug fix → test de
  regresión primero.
- Naming: archivos `snake_case.dart` según convención Dart; clases `PascalCase`;
  una clase pública principal por archivo.
- Commits: Conventional Commits en español (`feat:`, `fix:`, `refactor:`,
  `style:`, `test:`, `chore:`), atómicos. Nunca `.env`, keystores, ni secretos.
- Ramas: una por cambio, `<tipo>/<descripcion-kebab>` desde `main`, merge vía PR/merge.

# 6. Relación con otros estándares

- El backend compartido (Spring) sigue los estándares de backend del kit,
  independientes del frontend.
- Una eventual web admin en Angular sigue [[Estándares Front-End - Angular]],
  no este documento.
