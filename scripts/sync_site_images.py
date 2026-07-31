"""
Extrae imágenes del DEMO.mp4, las empareja con fuentes HD y regenera logo/favicons.
"""
import json
import os
import shutil
import subprocess
from io import BytesIO

from PIL import Image, ImageOps

ROOT = r"c:\xampp\htdocs\ictus"
IMG = os.path.join(ROOT, "assets", "img")
OPT = os.path.join(IMG, "optimized")
DEMO = os.path.join(ROOT, "assets", "videos", "DEMO.mp4")
FRAMES = os.path.join(ROOT, "assets", "videos", "demo-frames")
USER_LOGO = os.path.join(
    ROOT,
    "assets",
    "c__Users_gonza_AppData_Roaming_Cursor_User_workspaceStorage_f90c9b1a85e3b616267b7c8b3347625e_images_image-5d929fab-f2e1-4635-8da5-783c9df068f4.png",
)
BRAND_P19 = os.path.join(IMG, "brandbook", "brandbook_page_19.png")
MANIFEST = os.path.join(ROOT, "js", "site-images.json")

# Recorte hero en frames demo (848x480)
HERO_CROP = (0, 95, 848, 370)

# Mapeo manual confirmado demo -> fuente HD
SITE_MAP = {
    "hero-01-smile-woman": {
        "demo_frames": [1, 2, 3, 4, 5, 6],
        "source": None,  # stock; extraer de demo
        "alt": "Sonrisa saludable Clínica Ichtus",
    },
    "hero-02-bearded-pro": {
        "demo_frames": [],
        "source": os.path.join(IMG, "WhatsApp Image 2025-07-15 at 15.24.44.jpeg"),
        "alt": "Profesional Clínica Ichtus",
    },
    "hero-03-karina": {
        "source": os.path.join(IMG, "WhatsApp Image 2025-07-15 at 15.24.41.jpeg"),
        "alt": "Atención dental Clínica Ichtus",
    },
    "hero-04-muriel": {
        "source": os.path.join(IMG, "WhatsApp Image 2025-07-15 at 15.24.40 (1).jpeg"),
        "alt": "Clínica Ichtus Colina",
    },
    "about-dental-care": {
        "demo_frames": [8, 9, 10, 11],
        "source": os.path.join(IMG, "WhatsApp Image 2025-07-15 at 15.24.42 (1).jpeg"),
        "alt": "Atención odontológica Clínica Ichtus",
    },
    "about-clinic-team": {
        "source": os.path.join(IMG, "WhatsApp Image 2025-07-15 at 15.24.39.jpeg"),
        "alt": "Equipo Clínica Ichtus",
    },
    "clinic-dental-care": {
        "source": os.path.join(IMG, "stock", "clinic-dental-care.jpg"),
        "alt": "Paciente en control de ortodoncia en Clínica Ichtus Colina",
    },
    "gallery-waiting-jose": {
        "source": os.path.join(IMG, "WhatsApp Image 2025-07-15 at 15.24.40.jpeg"),
        "alt": "Sala de espera Clínica Ichtus",
    },
    "gallery-box-emilio": {
        "source": os.path.join(IMG, "WhatsApp Image 2025-07-15 at 15.24.42 (1).jpeg"),
        "alt": "Box dental Clínica Ichtus",
    },
    "gallery-values": {
        "source": os.path.join(IMG, "brandbook", "brandbook_page_10.png"),
        "alt": "Valores Clínica Ichtus",
    },
    "cta-smile": {
        "source": os.path.join(IMG, "WhatsApp Image 2025-07-15 at 15.24.45.jpeg"),
        "alt": "Promoción Clínica Ichtus",
    },
    "page-hero-clinic": {
        "demo_frames": [13, 14, 16],
        "source": os.path.join(IMG, "WhatsApp Image 2025-07-15 at 15.24.40.jpeg"),
        "alt": "Instalaciones Clínica Ichtus",
    },
    "page-hero-contact": {
        "demo_frames": [18, 25],
        "source": os.path.join(IMG, "WhatsApp Image 2025-07-15 at 15.24.42.jpeg"),
        "alt": "Contacto Clínica Ichtus",
    },
    "plan-ortodoncia": {
        "source": os.path.join(ROOT, "assets", "planes", "plan1-origin.jpeg"),
        "alt": "Ortodoncia Dr Mora y Dr Andrei",
    },
    "plan-limpieza": {
        "source": os.path.join(ROOT, "assets", "planes", "plan2-origin.jpeg"),
        "alt": "Limpieza óxido nitroso",
    },
    "plan-blanqueamiento": {
        "source": os.path.join(ROOT, "assets", "planes", "plan3-origin.jpeg"),
        "alt": "Blanqueamiento dental",
    },
}


def ahash(im, size=16):
    im = ImageOps.grayscale(im.resize((size, size), Image.LANCZOS))
    px = list(im.getdata())
    avg = sum(px) / len(px)
    bits = "".join("1" if p >= avg else "0" for p in px)
    return bits


def hamming(a, b):
    return sum(x != y for x, y in zip(a, b))


def ensure_frames():
    os.makedirs(FRAMES, exist_ok=True)
    if not os.listdir(FRAMES):
        subprocess.run(
            [
                "ffmpeg",
                "-y",
                "-i",
                DEMO,
                "-vf",
                "fps=1",
                "-q:v",
                "2",
                os.path.join(FRAMES, "frame_%03d.jpg"),
            ],
            check=True,
            capture_output=True,
        )


def best_demo_crop(frame_nums):
    best = None
    best_size = 0
    for n in frame_nums:
        path = os.path.join(FRAMES, f"frame_{n:03d}.jpg")
        if not os.path.isfile(path):
            continue
        im = Image.open(path).convert("RGB")
        crop = im.crop(HERO_CROP)
        if crop.width * crop.height > best_size:
            best_size = crop.width * crop.height
            best = crop
    return best


def save_webp(src_path_or_im, slug, max_w=1920, quality=90):
    os.makedirs(OPT, exist_ok=True)
    if isinstance(src_path_or_im, str):
        im = Image.open(src_path_or_im)
    else:
        im = src_path_or_im
    if im.mode in ("RGBA", "P"):
        im = im.convert("RGB")
    w, h = im.size
    if w > max_w:
        im = im.resize((max_w, int(h * max_w / w)), Image.LANCZOS)
    out = os.path.join(OPT, f"{slug}.webp")
    im.save(out, "WEBP", quality=quality, method=6)
    return f"assets/img/{slug}.webp"


def match_source_to_demo(demo_im, search_dirs):
    if demo_im is None:
        return None
    demo_h = ahash(demo_im)
    best_path, best_dist = None, 999
    for d in search_dirs:
        if not os.path.isdir(d):
            continue
        for fn in os.listdir(d):
            if not fn.lower().endswith((".jpg", ".jpeg", ".png", ".webp")):
                continue
            if fn.startswith("favicon") or "brandbook_page" in fn and "page_10" not in fn:
                if "brandbook" in fn and "page_10" not in fn:
                    pass
            path = os.path.join(d, fn)
            try:
                src = Image.open(path).convert("RGB")
                dist = hamming(demo_h, ahash(src))
                if dist < best_dist:
                    best_dist = dist
                    best_path = path
            except OSError:
                pass
    return best_path if best_dist < 20 else None


def build_assets():
    ensure_frames()
    manifest = {}
    search = [IMG, os.path.join(ROOT, "assets", "planes"), os.path.join(IMG, "brandbook")]

    for slug, cfg in SITE_MAP.items():
        src = cfg.get("source")
        frames = cfg.get("demo_frames", [])
        if frames and not src:
            demo_crop = best_demo_crop(frames)
            matched = match_source_to_demo(demo_crop, search)
            src = matched
            if not src and demo_crop:
                tmp = os.path.join(OPT, f"_demo_{slug}.jpg")
                demo_crop.save(tmp, "JPEG", quality=95)
                src = tmp
        elif frames and src:
            demo_crop = best_demo_crop(frames)
            matched = match_source_to_demo(demo_crop, search)
            if matched and os.path.getsize(matched) > os.path.getsize(src):
                src = matched

        if not src or not os.path.isfile(src):
            print("SKIP (sin fuente):", slug)
            continue

        url = save_webp(src, slug)
        manifest[slug] = {"webp": url, "alt": cfg["alt"], "source": os.path.basename(src)}
        print("OK", slug, "<-", os.path.basename(src))

    with open(MANIFEST, "w", encoding="utf-8") as f:
        json.dump(manifest, f, ensure_ascii=False, indent=2)
    return manifest


def crop_logo_from_brandbook():
    """Variación gradiente, recorte cuadrado apretado."""
    im = Image.open(BRAND_P19).convert("RGB")
    w, h = im.size
    panel = im.crop((int(w * 0.08), int(h * 0.12), int(w * 0.92), int(h * 0.46)))
    pw, ph = panel.size
    side = min(pw, ph)
    left = (pw - side) // 2
    top = (ph - side) // 2
    return panel.crop((left, top, left + side, top + side))


def build_logo_and_favicons():
    # Preferir imagen del usuario; fallback brandbook
    if os.path.isfile(USER_LOGO):
        base = Image.open(USER_LOGO).convert("RGB")
    else:
        base = crop_logo_from_brandbook()

    w, h = base.size
    # recorte horizontal -> cuadrado centrado (como referencia del usuario)
    side = int(min(w, h * 1.05))
    left = (w - side) // 2
    top = max(0, (h - side) // 2 - int(h * 0.02))
    logo_sq = base.crop((left, top, left + side, top + side))

    logo_header = logo_sq.resize((640, 640), Image.LANCZOS)
    logo_header.save(os.path.join(IMG, "logo-ichtus-celeste.png"), "PNG", optimize=True)

    # versión teal plana para preloader alternativo
    teal = Image.open(BRAND_P19).convert("RGB")
    tw, th = teal.size
    panel2 = teal.crop((int(tw * 0.08), int(th * 0.52), int(tw * 0.92), int(th * 0.88)))
    panel2.save(os.path.join(IMG, "logo-ichtus-teal.png"), "PNG", optimize=True)

    icon = logo_sq.resize((256, 256), Image.LANCZOS)

    for size, name in [(16, "favicon-16.png"), (32, "favicon-32.png"), (48, "favicon-48.png"), (256, "favicon-256.png")]:
        logo_sq.resize((size, size), Image.LANCZOS).save(os.path.join(IMG, name), "PNG", optimize=True)

    logo_sq.resize((32, 32), Image.LANCZOS).save(
        os.path.join(IMG, "favicon.ico"), format="ICO", sizes=[(32, 32)]
    )
    print("Logo y favicons actualizados")


if __name__ == "__main__":
    build_logo_and_favicons()
    build_assets()
