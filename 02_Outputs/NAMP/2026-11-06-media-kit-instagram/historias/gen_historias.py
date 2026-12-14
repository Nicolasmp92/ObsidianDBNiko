#!/usr/bin/env python3
"""Genera las historias 1080x1920 para las destacadas desde la plantilla base.
Uso: python historias/gen_historias.py"""
import re, os

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
tpl = open(os.path.join(ROOT, "plantillas/plantilla-historia.html"), encoding="utf-8").read()

# extraer estilo base y svgs de la plantilla
style = re.search(r"<style>.*?</style>", tpl, re.S).group(0)
rings = re.search(r'<svg class="rings".*?</svg>', tpl, re.S).group(0)
brand_svg = re.search(r'<div class="brand">(.*?)</svg>', tpl, re.S).group(1) + "</svg>"

CSS_EXTRA = """
  /* bloques adicionales para historias de contenido */
  .items { display: flex; flex-direction: column; gap: 26px; width: 100%; max-width: 860px; text-align: left; }
  .item {
    display: flex; gap: 24px; align-items: flex-start;
    background: rgba(20,20,22,0.72); border: 1.5px solid var(--border);
    border-radius: 16px; padding: 30px 34px;
  }
  .item .num { font-size: 30px; font-weight: 800; color: var(--gold); opacity: .85; min-width: 62px; }
  .item h3 { font-size: 34px; font-weight: 700; color: var(--text); margin-bottom: 8px; }
  .item p { font-size: 26px; line-height: 1.45; color: var(--muted); }
  .shot {
    width: 860px; border-radius: 18px; overflow: hidden;
    border: 1.5px solid var(--border); background: var(--surface);
    box-shadow: 0 30px 80px rgba(0,0,0,0.5);
  }
  .shot .bar { display: flex; align-items: center; gap: 10px; padding: 16px 22px; border-bottom: 1.5px solid var(--border); }
  .shot .dot { width: 14px; height: 14px; border-radius: 50%; background: var(--border); }
  .shot .url { margin-left: 14px; font-size: 22px; color: var(--muted); }
  .shot img { display: block; width: 100%; }
  .chips2 { display: flex; gap: 18px; flex-wrap: wrap; justify-content: center; }
  .chip2 { font-size: 26px; font-weight: 600; padding: 14px 26px; border-radius: 999px; border: 1.5px solid var(--border); color: var(--emerald); }
  .chip2.gold { color: var(--gold); }
  .content.compact { padding: 200px 70px 230px; }
  h1.mid { font-size: 84px; }
  .cta.ghost { background: transparent; border: 1.5px solid var(--border); color: var(--text); }
"""

style = style.replace("</style>", CSS_EXTRA + "</style>")

def story(slug, body, compact=True):
    html = f"""<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="../brand/fonts.css">
{style}
</head>
<body>
  <div class="story">
    {rings}
    <div class="content{' compact' if compact else ''}">
      {body}
    </div>
  </div>
</body>
</html>
"""
    out = os.path.join(ROOT, "historias", slug + ".html")
    open(out, "w", encoding="utf-8").write(html)
    print("OK", slug)

BRAND = f"""<div class="brand">{brand_svg}<div class="word">NAMP<span> Ingeniería</span></div></div>"""

# ---------- servicios-01: los 3 servicios ----------
story("servicios-01", f"""
      <p class="eyebrow">Qué ofrecemos</p>
      <h1 class="mid">Un equipo para <span class="accent">cada etapa</span></h1>
      <div class="spacer"></div>
      <div class="items">
        <div class="item"><div class="num">01</div><div><h3>Consultoría tecnológica</h3><p>Auditamos tu stack y definimos una hoja de ruta clara.</p></div></div>
        <div class="item"><div class="num">02</div><div><h3>Desarrollo a medida</h3><p>Software propio, sin plantillas: web, móvil y APIs escalables.</p></div></div>
        <div class="item"><div class="num">03</div><div><h3>Soporte &amp; mantenimiento</h3><p>Monitoreo continuo y mejoras evolutivas para tus sistemas.</p></div></div>
      </div>
      <div class="spacer"></div>
      <div class="cta ghost">@namp.cl · namp.cl</div>
""")

# ---------- servicios-02: cómo trabajamos ----------
story("servicios-02", f"""
      <p class="eyebrow">Cómo trabajamos</p>
      <h1 class="mid">De la idea al <span class="accent">sistema andando</span></h1>
      <div class="spacer"></div>
      <div class="items">
        <div class="item"><div class="num">01</div><div><h3>Conversamos</h3><p>Nos cuentas tu problema o idea, sin compromiso.</p></div></div>
        <div class="item"><div class="num">02</div><div><h3>Propuesta clara</h3><p>Alcance, plazos y precio por escrito antes de partir.</p></div></div>
        <div class="item"><div class="num">03</div><div><h3>Desarrollo iterativo</h3><p>Avances visibles cada semana, no una caja negra.</p></div></div>
        <div class="item"><div class="num">04</div><div><h3>Soporte continuo</h3><p>Quedamos contigo después del lanzamiento.</p></div></div>
      </div>
      <div class="spacer"></div>
      <div class="cta ghost">@namp.cl · namp.cl</div>
""")

# ---------- proyectos-01: KPP en producción ----------
story("proyectos-01", f"""
      <p class="eyebrow">Producto en producción</p>
      <h1 class="mid">Kai<span class="accent">Pet</span>Point</h1>
      <p class="sub">Punto de venta para tiendas de mascotas, diseñado y operado por nosotros.</p>
      <div class="spacer"></div>
      <div class="shot">
        <div class="bar"><span class="dot"></span><span class="dot"></span><span class="dot"></span><span class="url">demo-kpp.namp.cl</span></div>
        <img src="../assets/kpp-pos.png" alt="POS KaiPetPoint">
      </div>
      <div class="spacer"></div>
      <div class="cta ghost">@namp.cl · namp.cl</div>
""")

# ---------- demo-kpp-01: invitación al demo ----------
story("demo-kpp-01", f"""
      <p class="eyebrow">Demo abierto</p>
      <h1 class="mid">Pruébalo <span class="accent">libremente</span></h1>
      <p class="sub">Sin registro, sin tarjeta. Entra y explora: los datos se reinician cada noche.</p>
      <div class="spacer"></div>
      <div class="shot">
        <div class="bar"><span class="dot"></span><span class="dot"></span><span class="dot"></span><span class="url">demo-kpp.namp.cl</span></div>
        <img src="../assets/kpp-panel.png" alt="Panel KaiPetPoint">
      </div>
      <div class="spacer"></div>
      <div class="cta">demo-kpp.namp.cl</div>
""")

# ---------- demo-kpp-02: qué puedes probar ----------
story("demo-kpp-02", f"""
      <p class="eyebrow">Demo abierto</p>
      <h1 class="mid">¿Qué puedes <span class="accent">probar?</span></h1>
      <div class="spacer"></div>
      <div class="items">
        <div class="item"><div class="num">→</div><div><h3>Ventas y escáner</h3><p>Arma el carrito escaneando o buscando productos.</p></div></div>
        <div class="item"><div class="num">→</div><div><h3>Caja y arqueo</h3><p>Apertura de turno, movimientos y cierre.</p></div></div>
        <div class="item"><div class="num">→</div><div><h3>Inventario</h3><p>Stock, alertas de quiebre y venta a granel.</p></div></div>
        <div class="item"><div class="num">→</div><div><h3>Despachos y clientes</h3><p>Zonas de reparto, fiado y cuenta corriente.</p></div></div>
      </div>
      <div class="spacer"></div>
      <div class="cta">demo-kpp.namp.cl</div>
""")

# ---------- contacto-01: canales ----------
story("contacto-01", f"""
      <p class="eyebrow">Hablemos</p>
      <h1 class="mid">Cuéntanos tu <span class="accent">idea</span></h1>
      <div class="spacer"></div>
      <div class="items">
        <div class="item"><div class="num">WA</div><div><h3>WhatsApp</h3><p>+56 9 6397 8090 — respuesta el mismo día.</p></div></div>
        <div class="item"><div class="num">@</div><div><h3>Correo</h3><p>contacto@namp.cl</p></div></div>
        <div class="item"><div class="num">DM</div><div><h3>Instagram</h3><p>Escríbenos directo por aquí, lo revisamos siempre.</p></div></div>
      </div>
      <div class="spacer"></div>
      <div class="cta">namp.cl</div>
""")
