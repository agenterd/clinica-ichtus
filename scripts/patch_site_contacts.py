"""Actualiza teléfonos, Instagram y dirección Aconcagua en HTML."""
import glob
import os

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))

REPLACEMENTS = [
    ("https://www.instagram.com/clinicaictus/", "https://www.instagram.com/clinica_ichtus/"),
    ("Aconcagua 453 - Colina", "Aconcagua 291 - Colina"),
    ("Aconcagua+453+Colina+Chile", "Aconcagua+291+Colina+Chile"),
    ("56924025411", "56934005411"),
    ("+56 9 2402 5411", "+56 9 3400 5411"),
    (
        "Doce 902, Colina, Región Metropolitana<br>"
        '<a href="https://wa.me/56982740437" class="wa-link" target="_blank" rel="noopener">'
        "WhatsApp: +56 9 8274 0437"
        '<img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a>',
        "Doce 902, Colina, Región Metropolitana<br>"
        'Tel. principal: <a href="tel:+56983749487">+56 9 8374 9487</a><br>'
        'Tel. secundario: <a href="tel:+56971885319">+56 9 7188 5319</a>',
    ),
    (
        "<strong>Sucursal La Copa - Colina</strong>Doce 902, Colina, Región Metropolitana<br>\n"
        '            <a href="https://wa.me/56982740437" class="wa-link" target="_blank" rel="noopener">'
        "WhatsApp: +56 9 8274 0437"
        '<img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a>',
        "<strong>Sucursal La Copa - Colina</strong>Doce 902, Colina, Región Metropolitana<br>\n"
        '            Tel. principal: <a href="tel:+56983749487">+56 9 8374 9487</a><br>\n'
        '            Tel. secundario: <a href="tel:+56971885319">+56 9 7188 5319</a>',
    ),
    (
        "<p>Doce 902, Colina, Región Metropolitana</p>"
        '<p><a href="https://wa.me/56982740437" target="_blank" rel="noopener">'
        '<img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"> '
        "WhatsApp: +56 9 8274 0437</a>",
        "<p>Doce 902, Colina, Región Metropolitana</p>"
        '<p>Tel. principal: <a href="tel:+56983749487">+56 9 8374 9487</a></p>'
        '<p>Tel. secundario: <a href="tel:+56971885319">+56 9 7188 5319</a>',
    ),
    (
        "<p>Doce 902, Colina, Región Metropolitana</p>"
        '<p><a href="https://wa.me/56982740437">WhatsApp: +56 9 8274 0437</a></p>',
        "<p>Doce 902, Colina, Región Metropolitana</p>"
        '<p>Tel. principal: <a href="tel:+56983749487">+56 9 8374 9487</a></p>'
        '<p>Tel. secundario: <a href="tel:+56971885319">+56 9 7188 5319</a>',
    ),
    (
        '<p><a href="https://wa.me/56982740437" target="_blank" rel="noopener">'
        "WhatsApp: +56 9 8274 0437</a></p></div>\n"
        '        <div class="col-md-4"><h5>Sucursal Aconcagua</h5>',
        '<p>Tel. principal: <a href="tel:+56983749487">+56 9 8374 9487</a></p>'
        '<p>Tel. secundario: <a href="tel:+56971885319">+56 9 7188 5319</a></p></div>\n'
        '        <div class="col-md-4"><h5>Sucursal Aconcagua</h5>',
    ),
    ("https://wa.me/56982740437", "https://wa.me/56934005411"),
    ("+56 9 8274 0437", "+56 9 3400 5411"),
    ("tel:+56982740437", "tel:+56983749487"),
    (
        '<div class="col-lg-3 col-md-6"><div class="contact-card reveal"><i class="bi bi-telephone"></i>'
        "<h5>Teléfono</h5><p><a href=\"tel:+56983749487\">+56 9 8374 9487</a></p></div></div>",
        '<div class="col-lg-3 col-md-6"><div class="contact-card reveal"><i class="bi bi-telephone"></i>'
        "<h5>Teléfono La Copa</h5>"
        '<p><a href="tel:+56983749487">+56 9 8374 9487</a> (principal)</p>'
        '<p><a href="tel:+56971885319">+56 9 7188 5319</a> (secundario)</p></div></div>',
    ),
    (
        '<div class="col-lg-3 col-md-6"><div class="contact-card reveal reveal-delay-3">'
        '<img src="assets/img/whatsapp.svg" alt="" class="contact-wa-icon"><h5>WhatsApp</h5>'
        '<p><a href="https://wa.me/56934005411" class="wa-link" target="_blank" rel="noopener">'
        '+56 9 3400 5411<img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a></p></div></div>',
        '<div class="col-lg-3 col-md-6"><div class="contact-card reveal reveal-delay-3">'
        '<img src="assets/img/whatsapp.svg" alt="" class="contact-wa-icon"><h5>WhatsApp Aconcagua</h5>'
        '<p><a href="https://wa.me/56934005411" class="wa-link" target="_blank" rel="noopener">'
        '+56 9 3400 5411<img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a></p></div></div>',
    ),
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
    targets = glob.glob(os.path.join(ROOT, "*.html"))
    targets += glob.glob(os.path.join(ROOT, "flow", "*.php"))
    for path in targets:
        if patch_file(path):
            print("updated", os.path.relpath(path, ROOT))


if __name__ == "__main__":
    main()
