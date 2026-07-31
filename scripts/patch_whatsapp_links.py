"""Estandariza enlaces WhatsApp con wa.me, wa-link e icono."""
import glob
import os

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
WA_ICON = '<img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18">'

def wa_link(number: str, label: str) -> str:
    return (
        f'<a href="https://wa.me/{number}" class="wa-link" target="_blank" rel="noopener">'
        f"{label}{WA_ICON}</a>"
    )

ACONCAGUA_WA = wa_link("56934005411", "WhatsApp: +56 9 3400 5411")
LA_COPA_WA_PRIMARY = wa_link("56983749487", "WhatsApp: +56 9 8374 9487")
LA_COPA_WA_SECONDARY = wa_link("56971885319", "WhatsApp: +56 9 7188 5319")

REPLACEMENTS = [
    (
        "Tel. principal: <a href=\"tel:+56983749487\">+56 9 8374 9487</a><br>\n"
        "            Tel. secundario: <a href=\"tel:+56971885319\">+56 9 7188 5319</a>",
        f"{LA_COPA_WA_PRIMARY}<br>\n            {LA_COPA_WA_SECONDARY}",
    ),
    (
        "Tel. principal: <a href=\"tel:+56983749487\">+56 9 8374 9487</a><br>"
        "Tel. secundario: <a href=\"tel:+56971885319\">+56 9 7188 5319</a>",
        f"{LA_COPA_WA_PRIMARY}<br>{LA_COPA_WA_SECONDARY}",
    ),
    (
        '<p class="mb-1">Tel. principal: <a href="tel:+56983749487">+56 9 8374 9487</a></p>'
        '<p class="mb-2">Tel. secundario: <a href="tel:+56971885319">+56 9 7188 5319</a></p>',
        f'<p class="mb-1">{LA_COPA_WA_PRIMARY}</p><p class="mb-2">{LA_COPA_WA_SECONDARY}</p>',
    ),
    (
        "<p>Tel. principal: <a href=\"tel:+56983749487\">+56 9 8374 9487</a></p>"
        "<p>Tel. secundario: <a href=\"tel:+56971885319\">+56 9 7188 5319</a></div>",
        f"<p>{LA_COPA_WA_PRIMARY}</p><p>{LA_COPA_WA_SECONDARY}</p></div>",
    ),
    (
        "<p>Tel. principal: <a href=\"tel:+56983749487\">+56 9 8374 9487</a></p>"
        "<p>Tel. secundario: <a href=\"tel:+56971885319\">+56 9 7188 5319</a></p></div>",
        f"<p>{LA_COPA_WA_PRIMARY}</p><p>{LA_COPA_WA_SECONDARY}</p></div>",
    ),
    (
        '<h5>Teléfono La Copa</h5><p><a href="tel:+56983749487">+56 9 8374 9487</a> (principal)</p>'
        '<p><a href="tel:+56971885319">+56 9 7188 5319</a> (secundario)</p>',
        f"<h5>WhatsApp La Copa</h5><p>{LA_COPA_WA_PRIMARY}</p><p>{LA_COPA_WA_SECONDARY}</p>",
    ),
    (
        '<a href="https://wa.me/56934005411" target="_blank" rel="noopener">'
        '<img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"> '
        "WhatsApp: +56 9 3400 5411</a>",
        ACONCAGUA_WA,
    ),
    ('<p><a href="https://wa.me/56934005411">WhatsApp: +56 9 3400 5411</a></p>', f"<p>{ACONCAGUA_WA}</p>"),
    (
        '<p><a href="https://wa.me/56934005411" target="_blank" rel="noopener">WhatsApp: +56 9 3400 5411</a></p>',
        f"<p>{ACONCAGUA_WA}</p>",
    ),
    (
        '<p><a href="https://wa.me/56934005411" class="wa-link" target="_blank" rel="noopener">'
        "+56 9 3400 5411"
        '<img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a></p>',
        f"<p>{ACONCAGUA_WA}</p>",
    ),
    (
        "<p>Doce 902, Colina, Región Metropolitana</p></div>\n"
        '        <div class="col-md-4"><h5>Sucursal Aconcagua</h5><p>Aconcagua 291 - Colina</p></div>',
        "<p>Doce 902, Colina, Región Metropolitana</p>"
        f"<p>{LA_COPA_WA_PRIMARY}</p>"
        f"<p>{LA_COPA_WA_SECONDARY}</p></div>\n"
        '        <div class="col-md-4"><h5>Sucursal Aconcagua</h5><p>Aconcagua 291 - Colina</p>'
        f"<p>{ACONCAGUA_WA}</p></div>",
    ),
    (
        "<p>Doce 902, Colina, Región Metropolitana</p></div>\n"
        "                {FOOTER_ACONCAGUA}",
        "<p>Doce 902, Colina, Región Metropolitana</p>"
        f"<p>{LA_COPA_WA_PRIMARY}</p>"
        f"<p>{LA_COPA_WA_SECONDARY}</p></div>\n"
        "                {FOOTER_ACONCAGUA}",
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
    for path in glob.glob(os.path.join(ROOT, "*.html")):
        if patch_file(path):
            print("updated", os.path.basename(path))


if __name__ == "__main__":
    main()
