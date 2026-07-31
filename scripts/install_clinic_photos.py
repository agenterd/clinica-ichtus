"""Convierte fotos WhatsApp de la clínica a WebP con nombres semánticos."""
from __future__ import annotations

import shutil
from pathlib import Path

from PIL import Image

ROOT = Path(__file__).resolve().parents[1]
IMG = ROOT / "assets" / "img"
RECURSOS = IMG / "recursos"
RECURSOS.mkdir(parents=True, exist_ok=True)

MAP = {
    "WhatsApp Image 2026-07-22 at 10.37.53.jpeg": "page-nuestra-clinica",
    "WhatsApp Image 2026-07-22 at 10.37.53 (3).jpeg": "page-hero-profesionales",
    "WhatsApp Image 2026-07-22 at 10.37.54.jpeg": "page-hero-planes",
    "WhatsApp Image 2026-07-22 at 10.37.54 (2).jpeg": "page-hero-contact",
    "WhatsApp Image 2026-07-22 at 10.37.53 (1).jpeg": "page-hero-dental",
    "WhatsApp Image 2026-07-22 at 10.37.53 (2).jpeg": "page-hero-medicina",
}

ARCHIVE_OLD = {
    "page-nuestra-clinica": ["page-hero-clinic.webp"],
    "page-hero-profesionales": ["page-hero-profesionales.webp"],
    "page-hero-planes": ["hero-03-happy-smile.webp"],
    "page-hero-contact": ["page-hero-contact.webp"],
    "page-hero-dental": ["page-hero-dental.webp"],
    "page-hero-medicina": ["page-hero-medicina.webp"],
}

EXTRAS = [
    "WhatsApp Image 2026-07-22 at 10.37.54 (1).jpeg",
    "WhatsApp Image 2026-07-22 at 10.37.54 (3).jpeg",
]


def main() -> None:
    for source_name, target_base in MAP.items():
        src = IMG / source_name
        if not src.is_file():
            print(f"Omitido (no existe): {source_name}")
            continue

        for old in ARCHIVE_OLD.get(target_base, []):
            old_path = IMG / old
            if old_path.is_file():
                dest = RECURSOS / old
                if not dest.is_file():
                    shutil.move(str(old_path), str(dest))
                    print(f"Archivado: recursos/{old}")

        dest_webp = IMG / f"{target_base}.webp"
        with Image.open(src) as im:
            im.convert("RGB").save(dest_webp, "WEBP", quality=82, method=6)
        print(f"Creado: {target_base}.webp")

        archived = RECURSOS / source_name
        if not archived.is_file():
            shutil.move(str(src), str(archived))

    for extra in EXTRAS:
        path = IMG / extra
        if path.is_file():
            dest = RECURSOS / extra
            if not dest.is_file():
                shutil.move(str(path), str(dest))
                print(f"Extra en recursos/: {extra}")

    print("Listo.")


if __name__ == "__main__":
    main()
