#!/usr/bin/env python3
"""
Exporta LOGO_COFFE_ok_TZ.ai a PNG para la web.

1. Copia el archivo a assets/img/cafeteria/LOGO_COFFE_ok_TZ.ai
2. Ejecuta: python scripts/convert_cafeteria_logo.py

Si el .ai no se puede leer, exporta manualmente desde Illustrator:
  Archivo → Exportar → Exportar como → logo.png (PNG, fondo transparente)
  y guárdalo como assets/img/cafeteria/logo.png
"""
from __future__ import annotations

import pathlib
import shutil
import sys

ROOT = pathlib.Path(__file__).resolve().parents[1]
CAFE = ROOT / "assets" / "img" / "cafeteria"
AI_NAMES = ("LOGO_COFFE_ok_TZ.ai", "logo-coffee.ai", "LOGO_COFFE_ok_TZ.AI")
OUT_PNG = CAFE / "logo.png"
OUT_ALT = CAFE / "LOGO_COFFE_ok_TZ.png"


def find_ai() -> pathlib.Path | None:
    for name in AI_NAMES:
        p = CAFE / name
        if p.is_file():
            return p
    for p in CAFE.glob("*.ai"):
        return p
    return None


def try_pymupdf(ai: pathlib.Path) -> bool:
    try:
        import fitz  # PyMuPDF
    except ImportError:
        return False

    doc = fitz.open(ai)
    if doc.page_count < 1:
        return False
    page = doc.load_page(0)
    zoom = 4.0
    mat = fitz.Matrix(zoom, zoom)
    pix = page.get_pixmap(matrix=mat, alpha=True)
    pix.save(str(OUT_PNG))
    shutil.copy2(OUT_PNG, OUT_ALT)
    print(f"OK {OUT_PNG} ({OUT_PNG.stat().st_size} bytes) from {ai.name}")
    return True


def main() -> int:
    CAFE.mkdir(parents=True, exist_ok=True)
    ai = find_ai()
    if ai is None:
        print("No se encontró .ai en assets/img/cafeteria/.")
        print("Coloca LOGO_COFFE_ok_TZ.ai ahí o exporta logo.png manualmente.")
        return 1
    if try_pymupdf(ai):
        return 0
    print("Instala PyMuPDF: pip install pymupdf")
    print("O exporta logo.png desde Illustrator en assets/img/cafeteria/")
    return 1


if __name__ == "__main__":
    sys.exit(main())
