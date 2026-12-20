# Verificación de renders mockups CRIS IPLACEX

Verificación ejecutada contra el servidor HTTP directo (`http://127.0.0.1:8791`), no solo contra archivos `file://`. Esto reproduce la condición real de navegación por HTTP y evita el falso negativo inicial de rutas `../assets`.

Criterio visual: `scrollWidth == viewport`, cero elementos desbordados visibles, cero imágenes rotas y cero errores de consola relevantes. El enlace skip-link fuera de pantalla se excluye por ser un patrón intencional de accesibilidad.

- explorar-desktop: overflowX=False, elementos desbordados=0, imágenes rotas=0, errores consola=0, hamburguesaVisible=False, alto=2807px
- explorar-mobile: overflowX=False, elementos desbordados=0, imágenes rotas=0, errores consola=0, hamburguesaVisible=True, alto=5116px
- index-desktop: overflowX=False, elementos desbordados=0, imágenes rotas=0, errores consola=0, hamburguesaVisible=False, alto=4565px
- index-mobile: overflowX=False, elementos desbordados=0, imágenes rotas=0, errores consola=0, hamburguesaVisible=True, alto=9610px
- persona-monica-stambuk-desktop: overflowX=False, elementos desbordados=0, imágenes rotas=0, errores consola=0, hamburguesaVisible=False, alto=2246px
- persona-monica-stambuk-mobile: overflowX=False, elementos desbordados=0, imágenes rotas=0, errores consola=0, hamburguesaVisible=True, alto=4449px
- proyecto-visual-computing-lab-desktop: overflowX=False, elementos desbordados=0, imágenes rotas=0, errores consola=0, hamburguesaVisible=False, alto=3019px
- proyecto-visual-computing-lab-mobile: overflowX=False, elementos desbordados=0, imágenes rotas=0, errores consola=0, hamburguesaVisible=True, alto=5119px
- publicacion-estado-arte-desktop: overflowX=False, elementos desbordados=0, imágenes rotas=0, errores consola=0, hamburguesaVisible=False, alto=2331px
- publicacion-estado-arte-mobile: overflowX=False, elementos desbordados=0, imágenes rotas=0, errores consola=0, hamburguesaVisible=True, alto=4795px
- unidad-ciied-desktop: overflowX=False, elementos desbordados=0, imágenes rotas=0, errores consola=0, hamburguesaVisible=False, alto=2640px
- unidad-ciied-mobile: overflowX=False, elementos desbordados=0, imágenes rotas=0, errores consola=0, hamburguesaVisible=True, alto=5324px

## Controles interactivos verificados

- Menú hamburguesa visible en mobile, oculto en desktop; abre la navegación con 7 enlaces.
- Header usa `position: sticky` y contiene barra de progreso de scroll; tras desplazamiento se verificó `transform: scaleX(0.13462)`.
- Botón de accesibilidad inferior izquierdo abre un panel funcional; la opción de texto grande aplicó `data-a11y-text="grande"` en `<html>`.
- Botón volver arriba inferior derecho permanece oculto al inicio, aparece tras scroll y devolvió la página a `scrollY < 20`.
- Sin errores de consola en las pruebas interactivas mobile/desktop.

## Corrección de solapamiento del hero

- Incidencia: la tarjeta flotante `13 docentes` cubría el texto de la imagen en distintas resoluciones.
- Corrección: `.visual-caption` dejó de ser texto absolutamente posicionado bajo las tarjetas y pasó a ser una banda propia dentro de `.orbit-card`; las tarjetas pueden seguir flotando sobre la fotografía, pero no invaden el caption.
- Control geométrico ejecutado en 360/390/768/980/1366 px: `oneCaption=false`, `twoCaption=false`, `overflowX=false` en todos los anchos.
- Evidencia: `control-hero-overlap.json`, `control-hero-visual-mobile-corregido.png`, `control-hero-desktop-corregido.png`.

Incidencia histórica corregida: las rutas originales `../assets/...` funcionaban al abrir los HTML como archivos locales, pero salían fuera de la raíz del servidor HTTP y devolvían 404. Los activos necesarios fueron copiados dentro de `mockups/assets/` y las referencias quedaron autocontenidas como `assets/...`.

Resultado global: OK — 12/12 vistas superan el control
## Corrección posterior — navbar sticky real

El usuario detectó que la barra de progreso se perdía al hacer scroll aunque `.site-header` tenía `position: sticky`. Se reprodujo la falla: a `scrollY=500` el header quedaba en `top=-500` en mobile. Causa confirmada: el elemento sticky estaba dentro de `#site-chrome`, cuyo alto terminaba en el propio header; CSS sticky queda limitado por ese contenedor padre.

Cambio acotado:

- la franja utility quedó fuera de `#site-chrome` para que pueda desplazarse y desaparecer;
- `#site-chrome` pasó a ser el contenedor sticky directo bajo `body`;
- `.site-header` quedó como contenido relativo dentro de ese shell sticky.

Auditoría posterior sobre las 6 vistas, mobile 390 px y desktop 1366 px, con `scrollY=1800`:

- 12/12 vistas con header visible en `top=0`;
- 12/12 con barra de progreso bajo el header;
- franja utility fuera de pantalla después del scroll en desktop;
- 0 overflow horizontal;
- 0 errores de consola.

Evidencia visual: `control-sticky-scroll-mobile.png` y `control-sticky-scroll-desktop.png`.

## Utility strip persistente compacta

Se implementó la decisión del usuario de mantener los accesos institucionales visibles junto al navbar superior. Verificación sobre `index.html` servido por HTTP:

- desktop 1366 px: utility visible en `top=0`, header bajo ella, ambos permanecen tras `scrollY=1800`; altura total del chrome aproximada 107,7 px;
- mobile 390 px: utility strip oculta como franja, pero los 5 accesos aparecen dentro del menú hamburguesa;
- cero overflow horizontal y cero errores de consola en la comprobación.

Evidencia: `control-utility-sticky-desktop.png` y `control-utility-menu-mobile.png`.
