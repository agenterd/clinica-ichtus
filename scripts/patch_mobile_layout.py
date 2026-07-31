"""Actualiza nav con submenú de especialidades."""
import glob
import os
import re

ROOT = r"c:\xampp\htdocs\ictus"

NAV_LINKS = [
    ("index.html", "INICIO", False),
    ("nuestra-clinica.html", "NUESTRA CLÍNICA", False),
    ("especialidades.html", "ESPECIALIDADES", True),
    ("planes.html", "PLANES", False),
    ("contacto.html", "CONTACTO", False),
]

SPECIALTY_ITEMS = [
    ("especialidades-dental.html", "Dental", "bi-heart-pulse"),
    ("especialidades-medicina.html", "Medicina", "bi-plus-lg"),
    ("especialidades-pediatria.html", "Pediatría", "bi-heart"),
    ("especialidades-estetica.html", "Estética", "bi-stars"),
    ("especialidades-examenes.html", "Exámenes", "bi-clipboard2-pulse"),
]

PRELOADER_RE = re.compile(
    r'\s*<div id="preloader" class="preloader">\s*<div class="preloader-inner">.*?</div>\s*</div>\s*',
    re.DOTALL,
)

NAV_RE = re.compile(
    r'<nav class="main-nav navbar navbar-expand-lg navbar-light sticky-top">.*?</nav>',
    re.DOTALL,
)


def detect_active(content, filename):
    m = re.search(r'data-page="([^"]+)"[^>]*class="[^"]*\bactive\b', content)
    if m:
        return m.group(1)
    m = re.search(r'class="[^"]*\bactive\b[^"]*"[^>]*data-page="([^"]+)"', content)
    if m:
        return m.group(1)
    if filename.startswith("especialidades"):
        return filename
    return filename


def specialty_dropdown_items(active_page):
    lines = []
    for href, label, icon in SPECIALTY_ITEMS:
        cls = " active" if href == active_page else ""
        icon_html = f'<i class="bi {icon} me-1"></i>' if icon else ""
        lines.append(
            f'              <li><a class="dropdown-item{cls}" href="{href}" data-page="{href}">{icon_html}{label}</a></li>'
        )
    return "\n".join(lines)


def build_nav(active_page):
    items = []
    esp_active = active_page == "especialidades.html" or active_page.startswith(
        "especialidades-"
    )

    for href, label, is_dropdown in NAV_LINKS:
        if is_dropdown:
            cls = " active" if esp_active else ""
            sub = specialty_dropdown_items(active_page)
            items.append(
                f"""          <li class="nav-item dropdown nav-specialty-dropdown">
            <a class="nav-link dropdown-toggle{cls}" href="especialidades.html" data-page="especialidades.html">ESPECIALIDADES</a>
            <ul class="dropdown-menu nav-specialty-menu">
{sub}
            </ul>
          </li>"""
            )
        else:
            cls = " active" if href == active_page else ""
            items.append(
                f'          <li class="nav-item"><a class="nav-link{cls}" href="{href}" data-page="{href}">{label}</a></li>'
            )

    links = "\n".join(items)
    return f"""  <nav class="main-nav navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
      <a class="navbar-brand d-lg-none" href="index.html">
        <img src="assets/img/logo/logo.png" alt="Clínica Ichtus" class="logo-img-sm">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavCollapse" aria-controls="mainNavCollapse" aria-expanded="false" aria-label="Abrir menú">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNavCollapse">
        <ul class="navbar-nav me-lg-auto">
{links}
        </ul>
        <div class="nav-actions d-flex align-items-center flex-wrap gap-2">
          <a href="contacto.html" class="btn-reserva"><i class="bi bi-calendar-check"></i> Reserva tu hora</a>
          <a href="https://www.facebook.com/clinica.ichtus/" target="_blank" rel="noopener" class="social-link" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
          <a href="https://www.instagram.com/clinicaictus/" target="_blank" rel="noopener" class="social-link" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
        </div>
      </div>
    </div>
  </nav>"""


def patch_file(path):
    name = os.path.basename(path)
    with open(path, encoding="utf-8") as f:
        content = f.read()

    if name != "index.html":
        content = PRELOADER_RE.sub("\n", content)
    elif 'class="page-home"' not in content:
        content = content.replace("<body>", '<body class="page-home">', 1)

    if not NAV_RE.search(content):
        print("SKIP nav:", name)
        return

    active = detect_active(content, name)
    content = NAV_RE.sub(build_nav(active), content, count=1)

    with open(path, "w", encoding="utf-8") as f:
        f.write(content)
    print("OK", name)


def main():
    for path in glob.glob(os.path.join(ROOT, "*.html")):
        patch_file(path)


if __name__ == "__main__":
    main()
