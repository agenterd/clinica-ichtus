"""Quita 'Nuestra Clínica' del submenú; deja solo Profesionales y Testimonios."""
import glob
import os
import re

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
OLD = re.compile(
    r'(<ul class="dropdown-menu nav-specialty-menu">\s*)'
    r'<li><a class="dropdown-item" href="nuestra-clinica\.html" data-page="nuestra-clinica\.html">'
    r'<i class="bi bi-building me-1"></i>Nuestra Clínica</a></li>\s*',
    re.I,
)

for path in glob.glob(os.path.join(ROOT, "*.html")):
    text = open(path, encoding="utf-8").read()
    new_text, n = OLD.subn(r"\1", text)
    if n:
        open(path, "w", encoding="utf-8").write(new_text)
        print(os.path.basename(path))
