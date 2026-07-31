"""Parchea nav CONVENIOS y email contacto@clinicaichtus.cl en todas las páginas HTML."""
import os
import re

ROOT = r"c:\xampp\htdocs\ictus"

CONVENIOS_NAV = (
    '          <li class="nav-item"><a class="nav-link" href="convenios.html" data-page="convenios.html">CONVENIOS</a></li>\n'
)


def patch_file(path):
    with open(path, encoding="utf-8") as f:
        html = f.read()
    original = html
    html = html.replace("contacto@clinicaichtus.cl", "contacto@clinicaichtus.cl")
    if "convenios.html" not in html:
        html, n = re.subn(
            r'(\s*)<li class="nav-item"><a class="nav-link([^"]*)" href="contacto\.html" data-page="contacto\.html">CONTACTO</a></li>',
            CONVENIOS_NAV + r'\1<li class="nav-item"><a class="nav-link\2" href="contacto.html" data-page="contacto.html">CONTACTO</a></li>',
            html,
            count=1,
        )
    if html != original:
        with open(path, "w", encoding="utf-8") as f:
            f.write(html)
        return True
    return False


def main():
    for name in sorted(os.listdir(ROOT)):
        if not name.endswith(".html"):
            continue
        if patch_file(os.path.join(ROOT, name)):
            print("Actualizado:", name)


if __name__ == "__main__":
    main()
