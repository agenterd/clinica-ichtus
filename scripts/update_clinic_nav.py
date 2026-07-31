"""Actualiza el ítem NUESTRA CLÍNICA a dropdown en todos los HTML."""
import glob
import os
import re

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))

NEW = """          <li class="nav-item dropdown nav-specialty-dropdown">
            <a class="nav-link dropdown-toggle" href="nuestra-clinica.html" data-page="nuestra-clinica.html">NUESTRA CLÍNICA</a>
            <ul class="dropdown-menu nav-specialty-menu">
              <li><a class="dropdown-item" href="profesionales.html" data-page="profesionales.html"><i class="bi bi-people me-1"></i>Profesionales</a></li>
              <li><a class="dropdown-item" href="testimonios.html" data-page="testimonios.html"><i class="bi bi-chat-quote me-1"></i>Testimonios</a></li>
            </ul>
          </li>"""

OLD = re.compile(
    r'          <li class="nav-item"><a class="nav-link(?: active)?" href="nuestra-clinica\.html" data-page="nuestra-clinica\.html">NUESTRA CLÍNICA</a></li>',
    re.I,
)

for path in glob.glob(os.path.join(ROOT, "*.html")):
    text = open(path, encoding="utf-8").read()
    new_text, n = OLD.subn(NEW, text)
    if n:
        open(path, "w", encoding="utf-8").write(new_text)
        print(f"Updated {os.path.basename(path)} ({n})")
