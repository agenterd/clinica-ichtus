"""
Reorganiza assets/img: logo en img/logo, imágenes usadas sueltas en img/,
planes en assets/planes, elimina directorios de build/test.
Ejecutar: python scripts/reorganize_assets.py
"""
import os
import re
import shutil

ROOT = r"c:\xampp\htdocs\ictus"
IMG = os.path.join(ROOT, "assets", "img")
LOGO = os.path.join(IMG, "logo")
PLANES = os.path.join(ROOT, "assets", "planes")
OPT = os.path.join(IMG, "optimized")
PROF = os.path.join(IMG, "profesionales")

USED_WEBP = [
    "hero-01-smile-woman.webp",
    "hero-02-blonde-laugh.webp",
    "hero-03-happy-smile.webp",
    "hero-04-dental-care.webp",
    "about-dental-care.webp",
    "contact-form-care.webp",
    "cta-smile.webp",
    "gallery-dental-box.webp",
    "page-hero-clinic.webp",
    "page-hero-contact.webp",
    "page-hero-dental.webp",
    "page-hero-medicina.webp",
    "page-hero-pediatria.webp",
    "page-hero-estetica.webp",
    "page-hero-examenes.webp",
    "testimonial-angela-salinas.webp",
    "testimonial-carlos-vega.webp",
    "testimonial-maria-gonzalez.webp",
    "testimonial-patricia-ruiz.webp",
    "testimonial-rodrigo-munoz.webp",
]

PLAN_WEBP = {
    "plan-ortodoncia.webp": "plan1.webp",
    "plan-limpieza.webp": "plan2.webp",
    "plan-blanqueamiento.webp": "plan3.webp",
}

PLAN_ORIGIN = {
    "WhatsApp Image 2026-07-15 at 10.04.02.jpeg": "plan1-origin.jpeg",
    "WhatsApp Image 2026-07-15 at 10.04.02 (1).jpeg": "plan2-origin.jpeg",
    "WhatsApp Image 2026-07-15 at 10.04.01.jpeg": "plan3-origin.jpeg",
}

LOGO_FILES = {
    "favicon.ico": "favicon.ico",
    "favicon-32.png": "favicon-32.png",
    "favicon-48.png": "favicon-48.png",
    "favicon-256.png": "favicon-256.png",
    "logo-ichtus-celeste.png": "logo.png",
}

DIRS_TO_REMOVE = [
    os.path.join(IMG, "_pick"),
    os.path.join(IMG, "brandbook"),
    os.path.join(IMG, "optimized"),
    os.path.join(IMG, "stock"),
    os.path.join(IMG, "stock-src"),
    os.path.join(IMG, "demo"),
    os.path.join(ROOT, "assets", "recursos", "Profesionales"),
    os.path.join(ROOT, "assets", "videos", "demo-frames"),
]

REPLACE_IN_TEXT = [
    ("assets/planes/plan1.webp", "assets/planes/plan1.webp"),
    ("assets/planes/plan2.webp", "assets/planes/plan2.webp"),
    ("assets/planes/plan3.webp", "assets/planes/plan3.webp"),
    ("assets/img/", "assets/img/"),
    ("../assets/img/", "../assets/img/"),
    ("assets/img/logo/logo.png", "assets/img/logo/logo.png"),
    ("../assets/img/logo/logo.png", "../assets/img/logo/logo.png"),
    ("assets/img/logo/favicon.ico", "assets/img/logo/favicon.ico"),
    ("../assets/img/logo/favicon.ico", "../assets/img/logo/favicon.ico"),
    ("assets/img/logo/favicon-32.png", "assets/img/logo/favicon-32.png"),
    ("assets/img/logo/favicon-48.png", "assets/img/logo/favicon-48.png"),
    ("assets/img/logo/favicon-256.png", "assets/img/logo/favicon-256.png"),
]


def move_used_webp():
    os.makedirs(LOGO, exist_ok=True)
    os.makedirs(PLANES, exist_ok=True)
    for name in USED_WEBP:
        src = os.path.join(OPT, name)
        dst = os.path.join(IMG, name)
        if os.path.isfile(src):
            shutil.copy2(src, dst)
            print("img/", name)
        elif not os.path.isfile(dst):
            print("WARN missing", name)
    for old, new in PLAN_WEBP.items():
        src = os.path.join(OPT, old)
        dst = os.path.join(PLANES, new)
        if os.path.isfile(src):
            shutil.copy2(src, dst)
            print("planes/", new)


def setup_logo_and_planes():
    for src_name, dst_name in LOGO_FILES.items():
        src = os.path.join(IMG, src_name)
        dst = os.path.join(LOGO, dst_name)
        if os.path.isfile(src):
            shutil.copy2(src, dst)
            print("logo/", dst_name)
    for src_name, dst_name in PLAN_ORIGIN.items():
        src = os.path.join(PLANES, src_name)
        dst = os.path.join(PLANES, dst_name)
        if os.path.isfile(src):
            if os.path.isfile(dst):
                os.remove(dst)
            os.rename(src, dst)
            print("planes/", dst_name)


def clean_profesionales():
    if not os.path.isdir(PROF):
        return
    for f in os.listdir(PROF):
        if f.startswith("_collage_"):
            os.remove(os.path.join(PROF, f))
            print("removed collage", f)


def remove_loose_junk():
    for f in os.listdir(IMG):
        fp = os.path.join(IMG, f)
        if not os.path.isfile(fp):
            continue
        if f in LOGO_FILES or f == "whatsapp.svg":
            continue
        if f.endswith((".webp",)) and f in USED_WEBP:
            continue
        if f.startswith("WhatsApp") or f.endswith((".jpeg", ".jpg", ".png")):
            if f not in ("whatsapp.svg",):
                os.remove(fp)
                print("removed", f)


def remove_dirs():
    for d in DIRS_TO_REMOVE:
        if os.path.isdir(d):
            shutil.rmtree(d, ignore_errors=True)
            print("removed dir", os.path.relpath(d, ROOT))


def remove_recursos_junk():
    rec = os.path.join(ROOT, "assets", "recursos")
    for f in os.listdir(rec):
        if f.lower().endswith((".jpeg", ".jpg", ".png")):
            os.remove(os.path.join(rec, f))
            print("removed recursos", f)
    pmap = os.path.join(rec, "professionals-photo-map.json")
    if os.path.isfile(pmap):
        os.remove(pmap)


def patch_text_files():
    exts = (".html", ".css", ".js", ".json", ".php", ".py")
    for dirpath, _, files in os.walk(ROOT):
        if any(x in dirpath for x in ("PHPMailer", ".git", "node_modules")):
            continue
        for fn in files:
            if not fn.endswith(exts):
                continue
            path = os.path.join(dirpath, fn)
            try:
                text = open(path, encoding="utf-8").read()
            except (UnicodeDecodeError, OSError):
                continue
            orig = text
            for old, new in REPLACE_IN_TEXT:
                text = text.replace(old, new)
            if text != orig:
                open(path, "w", encoding="utf-8").write(text)
                print("patched", os.path.relpath(path, ROOT))


def main():
    move_used_webp()
    setup_logo_and_planes()
    clean_profesionales()
    remove_loose_junk()
    remove_dirs()
    remove_recursos_junk()
    patch_text_files()
    # quitar favicons/logo sueltos ya copiados a logo/
    for f in list(LOGO_FILES.keys()):
        p = os.path.join(IMG, f)
        if os.path.isfile(p):
            os.remove(p)
    print("Done.")


if __name__ == "__main__":
    main()
