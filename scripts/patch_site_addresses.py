"""Actualiza direcciones, reservas y WhatsApp flotante en HTML estáticos."""
import glob
import os

ROOT = r"c:\xampp\htdocs\ictus"
BOOKING = "https://ff.healthatom.io/gHGMm0"
CASA = "Pasaje 12, Ignacio Carrera Pinto, Colina, Región Metropolitana"
ACON = "Av. Aconcagua 291, 2° Piso, Local 6, Colina"
CASA_MAP = "https://maps.google.com/maps?q=Pasaje+12+Ignacio+Carrera+Pinto+Colina+Chile"
ACON_MAP = "https://maps.google.com/maps?q=Avenida+Aconcagua+291+Local+6+Colina+Chile"

REPLACEMENTS = [
    ("Sucursal La Copa - Colina", "Casa Matriz (Pasaje 12)"),
    ("Sucursal La Copa", "Casa Matriz (Pasaje 12)"),
    ("WhatsApp La Copa", "WhatsApp Casa Matriz"),
    ("<h5>La Copa</h5>", "<h5>Casa Matriz (Pasaje 12)</h5>"),
    ("Doce 902, Colina, Región Metropolitana", CASA),
    ("Doce 902, Colina<br>Región Metropolitana", f"{CASA.split(', Colina')[0]}, Colina<br>Región Metropolitana"),
    ("Aconcagua 291 - Colina", ACON),
    ("Mapa Sucursal La Copa", "Mapa Casa Matriz (Pasaje 12)"),
    ("https://maps.app.goo.gl/S1TLGjspohLnwMct5", CASA_MAP),
    ("https://maps.google.com/maps?q=Aconcagua+291+Colina+Chile", ACON_MAP),
    (
        'href="contacto.html" class="btn-reserva"',
        f'href="{BOOKING}" class="btn-reserva" target="_blank" rel="noopener"',
    ),
    (
        'href="contacto.html" class="btn btn-primary-custom">Reserva tu hora',
        f'href="{BOOKING}" class="btn btn-primary-custom" target="_blank" rel="noopener">Reserva tu hora',
    ),
    (
        'href="https://wa.me/56934005411" class="whatsapp-float"',
        'href="https://wa.me/56983749487" class="whatsapp-float"',
    ),
]

FILES = glob.glob(os.path.join(ROOT, "*.html"))


def main():
    for path in FILES:
        name = os.path.basename(path)
        if name.startswith("especialidades"):
            continue
        text = open(path, encoding="utf-8").read()
        original = text
        for old, new in REPLACEMENTS:
            text = text.replace(old, new)
        if text != original:
            open(path, "w", encoding="utf-8").write(text)
            print("Actualizado:", name)


if __name__ == "__main__":
    main()
