"""Remasteriza banners de convenios: misma composición 1280×600, más nitidez + versión 2x."""
import os

from PIL import Image, ImageEnhance, ImageFilter

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
ARCHIVE = os.path.join(ROOT, "assets", "recursos", "convenios", "banners-1280x600")
BANNERS = os.path.join(ROOT, "assets", "img", "convenios", "banners")
TARGET = (1280, 600)
TARGET_2X = (2560, 1200)

FILES = {
    "gendarmeria.jpg": "gendarmeria",
    "adultos-mayores.jpg": "adultos-mayores",
    "bomberos.jpg": "bomberos",
    "colegio-profesores.jpg": "colegio-profesores",
}


def upscale(img: Image.Image, size: tuple[int, int]) -> Image.Image:
    if img.size == size:
        return img.copy()
    return img.resize(size, Image.Resampling.LANCZOS)


def remaster(img: Image.Image, size: tuple[int, int]) -> Image.Image:
    out = upscale(img, size)
    out = out.filter(ImageFilter.UnsharpMask(radius=1.0, percent=110, threshold=2))
    out = ImageEnhance.Contrast(out).enhance(1.03)
    out = ImageEnhance.Color(out).enhance(1.02)
    return out


def save_webp(img: Image.Image, path: str) -> None:
    img.save(path, "WEBP", quality=94, method=6, exact=False)


def main():
    os.makedirs(BANNERS, exist_ok=True)
    for src_name, slug in FILES.items():
        src = os.path.join(ARCHIVE, src_name)
        if not os.path.isfile(src):
            print("skip", src_name)
            continue
        base = Image.open(src).convert("RGB")
        for size, suffix in ((TARGET, ""), (TARGET_2X, "@2x")):
            out = remaster(base, size)
            path = os.path.join(BANNERS, f"{slug}{suffix}.webp")
            save_webp(out, path)
            print("created", path, out.size, f"{os.path.getsize(path) // 1024} KB")


if __name__ == "__main__":
    main()
