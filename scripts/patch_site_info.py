"""Actualiza horario y dirección La Copa en HTML del sitio."""
import glob
import os

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
HOURS = "Lunes a Viernes 08:30 - 20:30<br>Sábado 09:00 - 18:00"
ADDR = "Doce 902, Colina, Región Metropolitana"
ADDR_CARD = "Doce 902, Colina<br>Región Metropolitana"
OLD_CONTACT = (
    '<div class="col-md-4"><h5>Contacto</h5>'
    '<p><a href="mailto:contacto@clinicaichtus.cl">contacto@clinicaichtus.cl</a></p></div>'
)
NEW_CONTACT = (
    f'<div class="col-md-4"><h5>Contacto</h5>'
    f'<p><a href="mailto:contacto@clinicaichtus.cl">contacto@clinicaichtus.cl</a></p>'
    f'<p class="mb-0"><strong>Horario</strong><br>{HOURS}</p></div>'
)
REPLACEMENTS = [
    ("Pasaje Mora 433, Colina Centro Piso 2", ADDR),
    ("Pasaje Mora 433<br>Colina Centro Piso 2", ADDR_CARD),
    ("Pasaje Mora 433, Colina", ADDR),
    (OLD_CONTACT, NEW_CONTACT),
]


def patch_file(path: str) -> bool:
    text = open(path, encoding="utf-8").read()
    orig = text
    for old, new in REPLACEMENTS:
        text = text.replace(old, new)
    if text != orig:
        open(path, "w", encoding="utf-8").write(text)
        return True
    return False


def main():
    for path in glob.glob(os.path.join(ROOT, "*.html")):
        if patch_file(path):
            print("updated", os.path.basename(path))


if __name__ == "__main__":
    main()
