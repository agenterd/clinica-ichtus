"""Descarga stock photos (Unsplash/Pexels) y regenera logo sin bordes blancos."""
import os
import shutil
import urllib.request

from PIL import Image, ImageDraw

ROOT = r"c:\xampp\htdocs\ictus"
IMG = os.path.join(ROOT, "assets", "img")
OPT = os.path.join(IMG, "optimized")
SRC = os.path.join(IMG, "stock-src")
BRAND_P19 = os.path.join(IMG, "brandbook", "brandbook_page_19.png")

# Stock libre de uso (Unsplash / Pexels) — estilo demo, sin profesionales del equipo
STOCK = {
    "hero-01-smile-woman": {
        "url": "https://images.unsplash.com/photo-1489278353717-f64c6ee8a4d2?auto=format&fit=crop&w=1920&q=85",
        "file": "hero-01.jpg",
    },
    "hero-02-blonde-laugh": {
        "url": "https://images.pexels.com/photos/23643818/pexels-photo-23643818.jpeg?auto=compress&cs=tinysrgb&w=1920",
        "file": "hero-02.jpg",
    },
    "hero-03-happy-smile": {
        "url": "https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=1920&q=85",
        "file": "hero-03.jpg",
    },
    "hero-04-dental-care": {
        "url": "https://images.unsplash.com/photo-1606811841689-23dfddce3e95?auto=format&fit=crop&w=1920&q=85",
        "file": "hero-04.jpg",
    },
    "about-dental-care": {
        "url": "https://images.unsplash.com/photo-1609840114035-3c981b782dfe?auto=format&fit=crop&w=1920&q=85",
        "file": "about-dental.jpg",
    },
    "clinic-dental-care": {
        "file": "clinic-dental-care.jpg",
        "local": os.path.join(ROOT, "assets", "img", "stock", "clinic-dental-care.jpg"),
        "credit": "Andrew Lozovyi / Depositphotos #245269066",
        "trim_white": True,
    },
    "cta-smile": {
        "url": "https://images.unsplash.com/photo-1675526607070-f5cbd71dde92?auto=format&fit=crop&w=1920&q=85",
        "file": "cta-smile.jpg",
    },
    "page-hero-clinic": {
        "url": "https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1920&q=85",
        "file": "clinic-interior.jpg",
    },
    "page-hero-contact": {
        "url": "https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1920&q=85",
        "file": "hero-medicina-contact.jpg",
    },
    "page-hero-dental": {
        "url": "https://images.unsplash.com/photo-1609840114035-3c981b782dfe?auto=format&fit=crop&w=1920&q=85",
        "file": "hero-dental.jpg",
    },
    "page-hero-medicina": {
        "url": "https://images.pexels.com/photos/6129042/pexels-photo-6129042.jpeg?auto=compress&cs=tinysrgb&w=1920",
        "file": "hero-medicina.jpg",
    },
    "page-hero-pediatria": {
        "url": "https://images.unsplash.com/photo-1632053002928-1919605ee6f7?auto=format&fit=crop&w=1920&q=85",
        "file": "hero-pediatria.jpg",
    },
    "page-hero-estetica": {
        "url": "https://images.unsplash.com/photo-1552693673-1bf958298935?auto=format&fit=crop&w=1920&q=85",
        "file": "hero-estetica.jpg",
    },
    "page-hero-examenes": {
        "url": "https://images.pexels.com/photos/356040/pexels-photo-356040.jpeg?auto=compress&cs=tinysrgb&w=1920",
        "file": "hero-examenes.jpg",
    },
    "contact-form-care": {
        "url": "https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1400&q=85",
        "file": "contact-form-care.jpg",
    },
    "testimonial-angela-salinas": {
        "url": "https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=800&h=800&q=85",
        "file": "testimonial-angela.jpg",
    },
    "testimonial-carlos-vega": {
        "url": "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=800&h=800&q=85",
        "file": "testimonial-carlos.jpg",
    },
    "testimonial-maria-gonzalez": {
        "url": "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=800&h=800&q=85",
        "file": "testimonial-maria.jpg",
    },
    "testimonial-patricia-ruiz": {
        "url": "https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=800&h=800&q=85",
        "file": "testimonial-patricia.jpg",
    },
    "testimonial-rodrigo-munoz": {
        "url": "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=800&h=800&q=85",
        "file": "testimonial-rodrigo.jpg",
    },
    "gallery-waiting": {
        "url": "https://images.unsplash.com/photo-1746173098875-3b56381b09b3?auto=format&fit=crop&w=1920&q=85",
        "file": "gallery-waiting.jpg",
    },
    "gallery-dental-box": {
        "url": "https://images.pexels.com/photos/6627535/pexels-photo-6627535.jpeg?auto=compress&cs=tinysrgb&w=1920",
        "file": "gallery-box.jpg",
    },
    "about-clinic-team": {
        "url": "https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1920&q=85",
        "file": "about-clinic.jpg",
    },
}


def trim_white_margins(im, row_thresh=0.92, col_thresh=0.92):
    """Recorta filas/columnas casi blancas (p. ej. bordes de exportación)."""
    im = im.convert("RGB")
    px = im.load()
    w, h = im.size

    def is_white(p):
        return p[0] >= 240 and p[1] >= 240 and p[2] >= 240

    def row_white(y):
        return sum(1 for x in range(w) if is_white(px[x, y])) / w

    def col_white(x):
        return sum(1 for y in range(h) if is_white(px[x, y])) / h

    t = 0
    while t < h and row_white(t) >= row_thresh:
        t += 1
    b = h - 1
    while b >= t and row_white(b) >= row_thresh:
        b -= 1
    l = 0
    while l < w and col_white(l) >= col_thresh:
        l += 1
    r = w - 1
    while r >= l and col_white(r) >= col_thresh:
        r -= 1
    return im.crop((l, t, r + 1, b + 1))


def download_stock():
    os.makedirs(SRC, exist_ok=True)
    os.makedirs(OPT, exist_ok=True)
    for slug, info in STOCK.items():
        dest = os.path.join(SRC, info["file"])
        if not os.path.isfile(dest):
            if info.get("local") and os.path.isfile(info["local"]):
                os.makedirs(os.path.dirname(dest), exist_ok=True)
                shutil.copy2(info["local"], dest)
                print("Copiado local", slug, "...")
            elif info.get("url"):
                print("Descargando", slug, "...")
                req = urllib.request.Request(
                    info["url"],
                    headers={"User-Agent": "Mozilla/5.0 (ClinicaIchtus/1.0)"},
                )
                with urllib.request.urlopen(req, timeout=60) as r:
                    open(dest, "wb").write(r.read())
            else:
                print("Omitido", slug, "(sin fuente)")
                continue
        im = Image.open(dest).convert("RGB")
        if info.get("trim_white"):
            im = trim_white_margins(im)
            im.save(dest, "JPEG", quality=92)
        w, h = im.size
        if w > 1920:
            im = im.resize((1920, int(h * 1920 / w)), Image.LANCZOS)
        im.save(os.path.join(OPT, f"{slug}.webp"), "WEBP", quality=88, method=6)
        print("OK", slug)


def crop_logo_tight():
    """Recorta solo el panel gradiente del brandbook, sin márgenes ni textos laterales."""
    im = Image.open(BRAND_P19).convert("RGB")
    w, h = im.size
    # Solo el rectángulo gradiente (derecha del panel, sin "Variación color 1")
    panel = im.crop((int(w * 0.34), int(h * 0.118), int(w * 0.92), int(h * 0.452)))

    px = panel.load()
    pw, ph = panel.size
    l, t, r, b = pw, ph, 0, 0
    for y in range(ph):
        for x in range(pw):
            red, green, blue = px[x, y]
            # Ignorar blanco puro y negro (texto del brandbook)
            if red > 248 and green > 248 and blue > 248:
                continue
            if red < 30 and green < 30 and blue < 30:
                continue
            l = min(l, x)
            t = min(t, y)
            r = max(r, x)
            b = max(b, y)

    logo = panel.crop((l, t, r + 1, b + 1))

    lw, lh = logo.size
    side = max(lw, lh)
    # Relleno con píxel del borde izquierdo (gradiente), nunca blanco
    corner = logo.getpixel((0, lh // 2))
    square = Image.new("RGB", (side, side), corner)
    square.paste(logo, ((side - lw) // 2, (side - lh) // 2))

    square.save(os.path.join(IMG, "logo-ichtus-celeste.png"), "PNG", optimize=True)

    fish = square.crop((int(side * 0.52), int(side * 0.20), int(side * 0.93), int(side * 0.72)))
    for size, name in [(16, "favicon-16.png"), (32, "favicon-32.png")]:
        fish.resize((size, size), Image.LANCZOS).save(os.path.join(IMG, name), "PNG", optimize=True)
    for size, name in [(48, "favicon-48.png"), (256, "favicon-256.png")]:
        square.resize((size, size), Image.LANCZOS).save(os.path.join(IMG, name), "PNG", optimize=True)
    square.resize((32, 32), Image.LANCZOS).save(
        os.path.join(IMG, "favicon.ico"), format="ICO", sizes=[(32, 32)]
    )
    print("Logo sin bordes blancos OK")


if __name__ == "__main__":
    download_stock()
    crop_logo_tight()
