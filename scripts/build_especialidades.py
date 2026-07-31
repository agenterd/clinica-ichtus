"""Genera páginas de especialidades separadas para SEO."""
import os
import re
import sys

from especialidades_cards import DENTAL_CARDS, MEDICINA_CARDS

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from convenios_carousel import carousel_html

ROOT = r"c:\xampp\htdocs\ictus"
BASE_URL = "https://www.clinicaichtus.cl"
OG_IMAGE = BASE_URL + "/assets/img/logo/og-share.png"
OG_IMAGE_META = f"""  <meta property="og:site_name" content="Clínica Ichtus">
  <meta property="og:image" content="{OG_IMAGE}">
  <meta property="og:image:secure_url" content="{OG_IMAGE}">
  <meta property="og:image:type" content="image/png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="Clínica Ichtus — Sentirse Bien">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:image" content="{OG_IMAGE}">"""

HOURS_HTML = "Lunes a Viernes 08:30 - 20:30<br>Sábado 09:00 - 18:00"
CASA_MATRIZ_LABEL = "Casa Matriz (Pasaje 12)"
CASA_MATRIZ_ADDRESS = "Pasaje 12, Ignacio Carrera Pinto, Colina, Región Metropolitana"
ACONCAGUA_ADDRESS = "Av. Aconcagua 291, 2° Piso, Local 6, Colina"
BOOKING_URL = "https://ff.healthatom.io/gHGMm0"
WHATSAPP_FLOAT = "56983749487"
CONVENIOS_CAROUSEL = carousel_html(show_cta=True)
CASA_MATRIZ_MAP = "https://maps.google.com/maps?q=Pasaje+12+Ignacio+Carrera+Pinto+Colina+Chile"
ACONCAGUA_MAP = "https://maps.google.com/maps?q=Avenida+Aconcagua+291+Local+6+Colina+Chile"
LA_COPA_ADDRESS = CASA_MATRIZ_ADDRESS
LA_COPA_PHONES = (
    '<a href="https://wa.me/56983749487" class="wa-link" target="_blank" rel="noopener">'
    'WhatsApp: +56 9 8374 9487'
    '<img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a><br>'
    '<a href="https://wa.me/56971885319" class="wa-link" target="_blank" rel="noopener">'
    'WhatsApp: +56 9 7188 5319'
    '<img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a>'
)
ACONCAGUA_WA = (
    '<a href="https://wa.me/56934005411" class="wa-link" target="_blank" rel="noopener">'
    'WhatsApp: +56 9 3400 5411'
    '<img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a>'
)
LA_COPA_WA_PRIMARY = (
    '<a href="https://wa.me/56983749487" class="wa-link" target="_blank" rel="noopener">'
    'WhatsApp: +56 9 8374 9487'
    '<img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a>'
)
LA_COPA_WA_SECONDARY = (
    '<a href="https://wa.me/56971885319" class="wa-link" target="_blank" rel="noopener">'
    'WhatsApp: +56 9 7188 5319'
    '<img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a>'
)
INSTAGRAM_URL = "https://www.instagram.com/clinica_ichtus/"
FOOTER_CONTACT = f"""        <div class="col-md-4"><h5>Contacto</h5><p><a href="mailto:contacto@clinicaichtus.cl">contacto@clinicaichtus.cl</a></p><p class="mb-0"><strong>Horario</strong><br>{HOURS_HTML}</p></div>"""
FOOTER_LA_COPA = f"""        <div class="col-md-4"><h5>{CASA_MATRIZ_LABEL}</h5><p>{CASA_MATRIZ_ADDRESS}</p><p>{LA_COPA_WA_PRIMARY}</p><p>{LA_COPA_WA_SECONDARY}</p></div>"""
FOOTER_LA_COPA_WA = FOOTER_LA_COPA
FOOTER_LA_COPA_WA_EXT = FOOTER_LA_COPA
FOOTER_ACONCAGUA = f"""        <div class="col-md-4"><h5>Sucursal Aconcagua</h5><p>{ACONCAGUA_ADDRESS}</p><p>{ACONCAGUA_WA}</p></div>"""
FOOTER_ACONCAGUA_EXT = FOOTER_ACONCAGUA


def page_h1_html(title: str) -> str:
    parts = title.split(" ", 1)
    if len(parts) == 1:
        return f'<span class="page-title-green">{parts[0]}</span>'
    return f'<span class="page-title-green">{parts[0]}</span> {parts[1]}'

TOP_BAR = f"""  <div class="top-bar">
    <div class="container">
      <div class="row align-items-center g-3">
        <div class="col-lg-3 col-md-4 text-center text-md-start"><a href="index.html"><img src="assets/img/logo/logo.png" alt="Clínica Ichtus" class="logo-img"></a></div>
        <div class="col-lg-3 col-md-4"><div class="info-item"><i class="bi bi-clock"></i><div><strong>Horario</strong>{HOURS_HTML}</div></div></div>
        <div class="col-lg-3 col-md-4"><div class="info-item"><i class="bi bi-geo-alt"></i><div><strong>{CASA_MATRIZ_LABEL}</strong>{CASA_MATRIZ_ADDRESS}<br>{LA_COPA_PHONES}</div></div></div>
        <div class="col-lg-3 col-md-4"><div class="info-item"><i class="bi bi-geo-alt"></i><div><strong>Sucursal Aconcagua</strong>{ACONCAGUA_ADDRESS}<br>{ACONCAGUA_WA}</div></div></div>
      </div>
    </div>
  </div>"""

NAV_LINKS = [
    ("index.html", "INICIO", False),
    ("nuestra-clinica.html", "NUESTRA CLÍNICA", False),
    ("especialidades.html", "ESPECIALIDADES", True),
    ("planes.html", "PLANES", False),
    ("convenios.html", "CONVENIOS", False),
    ("contacto.html", "CONTACTO", False),
]

SPECIALTY_ITEMS = [
    ("especialidades-dental.html", "Área Dental", "bi-heart-pulse"),
    ("especialidades-medicina.html", "Área Médica", "bi-plus-lg"),
]


def specialty_dropdown_items(active_page):
    lines = []
    for href, label, icon in SPECIALTY_ITEMS:
        cls = " active" if href == active_page else ""
        icon_html = f'<i class="bi {icon} me-1"></i>' if icon else ""
        lines.append(
            f'              <li><a class="dropdown-item{cls}" href="{href}" data-page="{href}">{icon_html}{label}</a></li>'
        )
    return "\n".join(lines)


def shared_nav(active_page):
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
          <a href="{BOOKING_URL}" class="btn-reserva" target="_blank" rel="noopener"><i class="bi bi-calendar-check"></i> Reserva tu hora</a>
          <a href="https://www.facebook.com/clinica.ichtus/" target="_blank" rel="noopener" class="social-link" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
          <a href="{INSTAGRAM_URL}" target="_blank" rel="noopener" class="social-link" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
        </div>
      </div>
    </div>
  </nav>"""

SPECIALTIES = [
    {
        "slug": "dental",
        "file": "especialidades-dental.html",
        "icon": "bi-heart-pulse",
        "hero_class": "page-hero--dental",
        "nav_label": "Área Dental",
        "isotipo": "assets/img/isotipo-dental.webp",
        "isotipo_alt": "Isotipo Área Dental Clínica Ichtus",
        "title": "Área Dental en Colina | Ortodoncia, Implantes — Clínica Ichtus",
        "description": "Odontología general, ortodoncia, endodoncia, implantes, periodoncia, estética facial, ortodoncia interceptiva y radiografías en Clínica Ichtus Colina.",
        "keywords": "dentista Colina, ortodoncia Colina, endodoncia, implantes dentales, periodoncia, estética facial, radiografías dentales, clínica dental Colina",
        "h1": "ÁREA DENTAL",
        "lead": "Diagnóstico, prevención y tratamiento de enfermedades bucales con tecnología de punta en Colina.",
        "hub_summary": "Odontología General, Ortodoncia, Endodoncia, Implantes, Periodoncia, Estética Facial, Ortodoncia Interceptiva y Radiografías periapicales y panorámicas.",
        "cards": DENTAL_CARDS,
    },
    {
        "slug": "medicina",
        "file": "especialidades-medicina.html",
        "icon": "bi-plus-lg",
        "hero_class": "page-hero--medicina",
        "nav_label": "Área Médica",
        "isotipo": "assets/img/isotipo-medicina.webp",
        "isotipo_alt": "Isotipo Área Médica Clínica Ichtus",
        "title": "Área Médica en Colina | Medicina General y Especialidades — Clínica Ichtus",
        "description": "Medicina general, cirugía gástrica, kinesiología, fonoaudiología, psicología, neurología, traumatología, exámenes, ecografías y más en Clínica Ichtus Colina.",
        "keywords": "medicina general Colina, psicólogo Colina, kinesiología, neurología Colina, traumatología, ecografías Colina, exámenes de laboratorio",
        "h1": "ÁREA MÉDICA",
        "lead": "Atención primaria y especialidades médicas para adultos y niños, con chequeos preventivos y seguimiento integral.",
        "hub_summary": "Medicina General, Cirugía Gástrica, Kinesiología, Fonoaudiología, Psicología, Neurología, Traumatología, Toma de Exámenes, Ecografías y más.",
        "cards": MEDICINA_CARDS,
    },
]

NAV_ITEMS = [(s["slug"], s["file"], s["nav_label"], s["icon"]) for s in SPECIALTIES]


def subnav(active_slug):
    links = ['<a href="especialidades.html">Todas</a>']
    for slug, file, label, icon in NAV_ITEMS:
        cls = ' class="active"' if slug == active_slug else ""
        links.append(
            f'<a href="{file}"{cls}><i class="bi {icon}"></i>{label}</a>'
        )
    return "\n        ".join(links)


def accordion_html(spec):
    accordion_id = f"accordion{spec['slug'].capitalize()}"
    parts = [f'<div class="accordion specialty-accordion" id="{accordion_id}">']
    for i, card in enumerate(spec["cards"]):
        open_first = i == 0
        collapsed = "" if open_first else " collapsed"
        show = " show" if open_first else ""
        expanded = "true" if open_first else "false"
        body = card["detail"]
        parts.append(
            f'<div class="accordion-item"><h2 class="accordion-header">'
            f'<button class="accordion-button{collapsed}" type="button" data-bs-toggle="collapse" '
            f'data-bs-target="#{card["id"]}" aria-expanded="{expanded}">{card["title"]}</button></h2>'
            f'<div id="{card["id"]}" class="accordion-collapse collapse{show}" data-bs-parent="#{accordion_id}">'
            f'<div class="accordion-body">{body}</div></div></div>'
        )
    parts.append("</div>")
    return "\n          ".join(parts)


def list_html_from_cards(cards):
    return "\n              ".join(f"<li>{c['title']}</li>" for c in cards)


def content_block(spec):
    return f"""          <ul class="specialty-list mb-4">
              {list_html_from_cards(spec["cards"])}
          </ul>
          {accordion_html(spec)}"""


def page_html(spec, active=True):
    canonical = f"https://www.clinicaichtus.cl/{spec['file']}"
    return f"""<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{spec["title"]}</title>
  <meta name="description" content="{spec["description"]}">
  <meta name="keywords" content="{spec["keywords"]}">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="{canonical}">
  <meta property="og:title" content="{spec["title"]}">
  <meta property="og:description" content="{spec["description"]}">
  <meta property="og:type" content="website">
  <meta property="og:url" content="{canonical}">
{OG_IMAGE_META}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>

{TOP_BAR}

{shared_nav(spec["file"])}

  <header class="page-hero {spec["hero_class"]} reveal">
    <h1>{page_h1_html(spec["h1"])}</h1>
  </header>

  <section class="py-4 bg-light border-bottom">
    <div class="container">
      <nav class="specialty-breadcrumb reveal" aria-label="Breadcrumb">
        <a href="index.html">Inicio</a> <span>/</span>
        <a href="especialidades.html">Especialidades</a> <span>/</span>
        <span>{spec["nav_label"]}</span>
      </nav>
      <nav class="specialty-subnav reveal" aria-label="Áreas de especialidades">
        {subnav(spec["slug"])}
      </nav>
      <div class="specialty-intro reveal">
        <div class="specialty-intro-brand">
          <img src="{spec["isotipo"]}" alt="{spec["isotipo_alt"]}" width="120" height="120">
        </div>
        <p>{spec["lead"]}</p>
      </div>
    </div>
  </section>

  <section class="py-5">
    <div class="container py-2">
      <div class="specialty-block reveal">
        {content_block(spec)}
      </div>
    </div>
  </section>

{CONVENIOS_CAROUSEL}

  <section class="cta-banner reveal">
    <div class="container">
      <h2>¿Necesita atención en {spec["nav_label"]}?</h2>
      <p class="lead mb-0">Agenda tu hora en Clínica Ichtus Colina.</p>
      <a href="{BOOKING_URL}" class="btn btn-light me-2 mt-3" target="_blank" rel="noopener">Agendar hora</a>
      <a href="planes.html" class="btn btn-outline-light mt-3">Ver promociones</a>
    </div>
  </section>

  <footer class="site-footer">
    <div class="container">
      <div class="row g-4">
        {FOOTER_CONTACT}
        {FOOTER_LA_COPA}
        {FOOTER_ACONCAGUA}
      </div>
      <div class="copyright">
        <p>&copy; Ichtus SpA desde 2022 - 2026</p>
        <p class="copyright-credit">desarrollado por <a href="https://www.i-tech.cl/" target="_blank" rel="noopener">AGENCIA I-TECH</a></p>
      </div>
    </div>
  </footer>

  <a href="https://wa.me/{WHATSAPP_FLOAT}" class="whatsapp-float" target="_blank" rel="noopener" aria-label="WhatsApp"><img src="assets/img/whatsapp.svg" alt="WhatsApp"></a>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/config.js"></script>
  <script src="js/main.js"></script>
</body>
</html>
"""


def hub_html():
    area_cards = []
    for spec in SPECIALTIES:
        area_cards.append(
            f"""        <div class="col-lg-6">
          <a href="{spec["file"]}" class="spec-area-hub-card reveal">
            <div class="spec-area-hub-brand">
              <img src="{spec["isotipo"]}" alt="{spec["isotipo_alt"]}" loading="lazy" width="280" height="280">
            </div>
            <div class="spec-area-hub-body">
              <h2>{spec["nav_label"]}</h2>
              <div class="spec-card-rule" aria-hidden="true"></div>
              <p>{spec["hub_summary"]}</p>
              <span class="spec-card-link">Ver Especialidad <i class="bi bi-chevron-right"></i></span>
            </div>
          </a>
        </div>"""
        )
    cards_html = "\n".join(area_cards)
    return f"""<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Especialidades Dentales y Médicas en Colina | Clínica Ichtus</title>
  <meta name="description" content="Área Dental y Área Médica de Clínica Ichtus en Colina: ortodoncia, implantes, medicina general, kinesiología, neurología, exámenes y más.">
  <meta name="keywords" content="especialidades Clínica Ichtus, clínica dental Colina, clínica médica Colina, ortodoncia, medicina general, kinesiología, ecografías Colina">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="https://www.clinicaichtus.cl/especialidades.html">
  <meta property="og:title" content="Especialidades Dentales y Médicas en Colina | Clínica Ichtus">
  <meta property="og:description" content="Área Dental y Área Médica de Clínica Ichtus en Colina: ortodoncia, implantes, medicina general, kinesiología, neurología, exámenes y más.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://www.clinicaichtus.cl/especialidades.html">
{OG_IMAGE_META}
  <link rel="icon" type="image/x-icon" href="assets/img/logo/favicon.ico">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>

{TOP_BAR}

{shared_nav("especialidades.html")}

  <header class="page-hero page-hero--medicina reveal">
    <h1>{page_h1_html("NUESTRAS ESPECIALIDADES")}</h1>
    <p>Atención dental y médica integral para toda la familia en Colina.</p>
  </header>

  <section class="py-5 spec-cards-section">
    <div class="container py-4">
      <div class="row g-4 justify-content-center spec-hub-row">
{cards_html}
      </div>
    </div>
  </section>

{CONVENIOS_CAROUSEL}

  <section class="cta-banner reveal">
    <div class="container">
      <h2>¿Necesita alguna de estas especialidades?</h2>
      <a href="{BOOKING_URL}" class="btn btn-light me-2" target="_blank" rel="noopener">Agendar hora</a>
      <a href="planes.html" class="btn btn-outline-light">Ver promociones</a>
    </div>
  </section>

  <footer class="site-footer">
    <div class="container">
      <div class="row g-4">
        {FOOTER_CONTACT}
        {FOOTER_LA_COPA}
        {FOOTER_ACONCAGUA}
      </div>
      <div class="copyright">
        <p>&copy; Ichtus SpA desde 2022 - 2026</p>
        <p class="copyright-credit">desarrollado por <a href="https://www.i-tech.cl/" target="_blank" rel="noopener">AGENCIA I-TECH</a></p>
      </div>
    </div>
  </footer>

  <a href="https://wa.me/{WHATSAPP_FLOAT}" class="whatsapp-float" target="_blank" rel="noopener" aria-label="WhatsApp"><img src="assets/img/whatsapp.svg" alt="WhatsApp"></a>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/config.js"></script>
  <script src="js/main.js"></script>
</body>
</html>
"""


NAV_DROPDOWN_RE = re.compile(
    r'<li><a class="dropdown-item" href="especialidades-dental\.html"[^>]*>.*?</li>\s*'
    r'<li><a class="dropdown-item" href="especialidades-medicina\.html"[^>]*>.*?</li>\s*'
    r'(?:<li><a class="dropdown-item" href="especialidades-(?:pediatria|estetica|examenes)\.html"[^>]*>.*?</li>\s*)+',
    re.DOTALL,
)

NAV_DROPDOWN_HTML = """<li><a class="dropdown-item" href="especialidades-dental.html" data-page="especialidades-dental.html"><i class="bi bi-heart-pulse me-1"></i>Área Dental</a></li>
              <li><a class="dropdown-item" href="especialidades-medicina.html" data-page="especialidades-medicina.html"><i class="bi bi-plus-lg me-1"></i>Área Médica</a></li>"""


def patch_nav_dropdowns():
    updated = []
    for name in os.listdir(ROOT):
        if not name.endswith(".html"):
            continue
        path = os.path.join(ROOT, name)
        with open(path, encoding="utf-8") as f:
            html = f.read()
        new_html, count = NAV_DROPDOWN_RE.subn(NAV_DROPDOWN_HTML, html)
        if count:
            with open(path, "w", encoding="utf-8") as f:
                f.write(new_html)
            updated.append(name)
    return updated


def main():
    open(os.path.join(ROOT, "especialidades.html"), "w", encoding="utf-8").write(hub_html())
    for spec in SPECIALTIES:
        path = os.path.join(ROOT, spec["file"])
        open(path, "w", encoding="utf-8").write(page_html(spec))
        print("Generado:", spec["file"])
    patched = patch_nav_dropdowns()
    for name in patched:
        print("Nav actualizado:", name)
    print("Hub: especialidades.html")


if __name__ == "__main__":
    main()
