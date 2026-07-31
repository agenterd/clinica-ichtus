"""Genera profesionales.html y testimonios.html (borradores, sin enlace en menú)."""
import os
import sys

ROOT = r"c:\xampp\htdocs\ictus"
sys.path.insert(0, os.path.join(ROOT, "scripts"))
from convenios_carousel import carousel_html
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
LA_COPA_ADDRESS = CASA_MATRIZ_ADDRESS
LA_COPA_PHONES = (
    "Tel. principal: <a href=\"tel:+56983749487\">+56 9 8374 9487</a><br>"
    "Tel. secundario: <a href=\"tel:+56971885319\">+56 9 7188 5319</a>"
)
ACONCAGUA_WA = (
    '<a href="https://wa.me/56934005411" class="wa-link" target="_blank" rel="noopener">'
    "WhatsApp: +56 9 3400 5411"
    '<img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a>'
)
INSTAGRAM_URL = "https://www.instagram.com/clinica_ichtus/"
FOOTER_CONTACT = f"""        <div class="col-md-4"><h5>Contacto</h5><p><a href="mailto:contacto@clinicaichtus.cl">contacto@clinicaichtus.cl</a></p><p class="mb-0"><strong>Horario</strong><br>{HOURS_HTML}</p></div>"""
FOOTER_LA_COPA_WA = f"""        <div class="col-md-4"><h5>{CASA_MATRIZ_LABEL}</h5><p>{CASA_MATRIZ_ADDRESS}</p><p><a href="https://wa.me/56983749487" class="wa-link" target="_blank" rel="noopener">WhatsApp: +56 9 8374 9487<img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a></p><p><a href="https://wa.me/56971885319" class="wa-link" target="_blank" rel="noopener">WhatsApp: +56 9 7188 5319<img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a></p></div>"""
FOOTER_ACONCAGUA = f"""        <div class="col-md-4"><h5>Sucursal Aconcagua</h5><p>{ACONCAGUA_ADDRESS}</p><p><a href="https://wa.me/56934005411" class="wa-link" target="_blank" rel="noopener">WhatsApp: +56 9 3400 5411<img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a></p></div>"""
PRO_BLOCK = os.path.join(ROOT, "partials", "professionals-block.html")
SPECIALTIES_GRID = open(
    os.path.join(ROOT, "partials", "specialties-areas.html"), encoding="utf-8"
).read()

HEAD = """<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{full_title}</title>
  <meta name="description" content="{description}">
  <meta name="keywords" content="{keywords}">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="{canonical}">
  <meta property="og:title" content="{og_title}">
  <meta property="og:description" content="{og_description}">
  <meta property="og:type" content="website">
  <meta property="og:url" content="{canonical}">
{og_image_meta}
  <link rel="icon" type="image/x-icon" href="assets/img/logo/favicon.ico">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>

  <div class="top-bar">
    <div class="container">
      <div class="row align-items-center g-3">
        <div class="col-lg-3 col-md-4 text-center text-md-start"><a href="index.html"><img src="assets/img/logo/logo.png" alt="Clínica Ichtus" class="logo-img"></a></div>
        <div class="col-lg-3 col-md-4"><div class="info-item"><i class="bi bi-clock"></i><div><strong>Horario</strong>Lunes a Viernes 08:30 - 20:30<br>Sábado 09:00 - 18:00</div></div></div>
        <div class="col-lg-3 col-md-4"><div class="info-item"><i class="bi bi-geo-alt"></i><div><strong>Casa Matriz (Pasaje 12)</strong>Pasaje 12, Ignacio Carrera Pinto, Colina, Región Metropolitana<br><a href="https://wa.me/56983749487" class="wa-link" target="_blank" rel="noopener">WhatsApp: +56 9 8374 9487<img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a><br><a href="https://wa.me/56971885319" class="wa-link" target="_blank" rel="noopener">WhatsApp: +56 9 7188 5319<img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a></div></div></div>
        <div class="col-lg-3 col-md-4"><div class="info-item"><i class="bi bi-geo-alt"></i><div><strong>Sucursal Aconcagua</strong>Av. Aconcagua 291, 2° Piso, Local 6, Colina<br><a href="https://wa.me/56934005411" class="wa-link" target="_blank" rel="noopener">WhatsApp: +56 9 3400 5411<img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a></div></div></div>
      </div>
    </div>
  </div>

  <nav class="main-nav navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
      <a class="navbar-brand d-lg-none" href="index.html">
        <img src="assets/img/logo/logo.png" alt="Clínica Ichtus" class="logo-img-sm">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavCollapse" aria-controls="mainNavCollapse" aria-expanded="false" aria-label="Abrir menú">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNavCollapse">
        <ul class="navbar-nav me-lg-auto">
          <li class="nav-item"><a class="nav-link" href="index.html" data-page="index.html">INICIO</a></li>
          <li class="nav-item dropdown nav-specialty-dropdown">
            <a class="nav-link dropdown-toggle" href="nuestra-clinica.html" data-page="nuestra-clinica.html">NUESTRA CLÍNICA</a>
            <ul class="dropdown-menu nav-specialty-menu">
              <li><a class="dropdown-item" href="profesionales.html" data-page="profesionales.html"><i class="bi bi-people me-1"></i>Profesionales</a></li>
              <li><a class="dropdown-item" href="testimonios.html" data-page="testimonios.html"><i class="bi bi-chat-quote me-1"></i>Testimonios</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown nav-specialty-dropdown">
            <a class="nav-link dropdown-toggle" href="especialidades.html" data-page="especialidades.html">ESPECIALIDADES</a>
            <ul class="dropdown-menu nav-specialty-menu">
              <li><a class="dropdown-item" href="especialidades-dental.html" data-page="especialidades-dental.html"><i class="bi bi-heart-pulse me-1"></i>Área Dental</a></li>
              <li><a class="dropdown-item" href="especialidades-medicina.html" data-page="especialidades-medicina.html"><i class="bi bi-plus-lg me-1"></i>Área Médica</a></li>
            </ul>
          </li>
          <li class="nav-item"><a class="nav-link" href="planes.html" data-page="planes.html">PLANES</a></li>
          <li class="nav-item"><a class="nav-link" href="convenios.html" data-page="convenios.html">CONVENIOS</a></li>
          <li class="nav-item"><a class="nav-link" href="contacto.html" data-page="contacto.html">CONTACTO</a></li>
        </ul>
        <div class="nav-actions d-flex align-items-center flex-wrap gap-2">
          <a href="https://ff.healthatom.io/gHGMm0" class="btn-reserva" target="_blank" rel="noopener"><i class="bi bi-calendar-check"></i> Reserva tu hora</a>
          <a href="https://www.facebook.com/clinica.ichtus/" target="_blank" rel="noopener" class="social-link" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
          <a href="https://www.instagram.com/clinica_ichtus/" target="_blank" rel="noopener" class="social-link" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
        </div>
      </div>
    </div>
  </nav>
"""


def seo_head(full_title, description, keywords, path):
    canonical = BASE_URL + path
    og_title = full_title.split("|")[0].strip()
    return HEAD.format(
        full_title=full_title,
        description=description,
        keywords=keywords,
        canonical=canonical,
        og_title=og_title,
        og_description=description,
        og_image_meta=OG_IMAGE_META,
    )


FOOTER = f"""
{carousel_html(show_cta=True)}
  <section class="cta-banner reveal">
    <div class="container">
      <h2>¿Listo para agendar tu consulta?</h2>
      <p class="lead mb-0">Contáctanos o revisa nuestros planes con precios especiales.</p>
      <div class="cta-banner-actions">
        <a href="contacto.html" class="btn btn-light">Contactar</a>
        <a href="planes.html" class="btn btn-outline-light">Ver Planes</a>
      </div>
    </div>
  </section>

  <footer class="site-footer">
    <div class="container">
      <div class="row g-4">
        {FOOTER_CONTACT}
        {FOOTER_LA_COPA_WA}
        {FOOTER_ACONCAGUA}
      </div>
      <div class="text-center mt-4">
        <a href="https://www.facebook.com/clinica.ichtus/" target="_blank" rel="noopener" class="social-link"><i class="bi bi-facebook"></i></a>
        <a href="https://www.instagram.com/clinica_ichtus/" target="_blank" rel="noopener" class="social-link"><i class="bi bi-instagram"></i></a>
      </div>
      <div class="copyright">
        <p>&copy; Ichtus SpA desde 2022 - 2026</p>
        <p class="copyright-credit">desarrollado por <a href="https://www.i-tech.cl/" target="_blank" rel="noopener">AGENCIA I-TECH</a></p>
      </div>
    </div>
  </footer>

  <a href="https://wa.me/56983749487" class="whatsapp-float" target="_blank" rel="noopener" aria-label="WhatsApp"><img src="assets/img/whatsapp.svg" alt="WhatsApp"></a>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/config.js"></script>
  <script src="js/main.js"></script>
</body>
</html>
"""

TESTIMONIALS_SECTION = """
  <section class="testimonial-section testimonial-section--page">
    <div class="testimonial-photo-strip" aria-hidden="true">
      <img src="assets/img/testimonial-angela-salinas.webp" alt="" class="testimonial-strip-img is-active" data-slide="0">
      <img src="assets/img/testimonial-carlos-vega.webp" alt="" class="testimonial-strip-img" data-slide="1">
      <img src="assets/img/testimonial-maria-gonzalez.webp" alt="" class="testimonial-strip-img" data-slide="2">
      <img src="assets/img/testimonial-patricia-ruiz.webp" alt="" class="testimonial-strip-img" data-slide="3">
      <img src="assets/img/testimonial-rodrigo-munoz.webp" alt="" class="testimonial-strip-img" data-slide="4">
    </div>
    <div class="testimonial-overlay"></div>
    <div class="container testimonial-content-wrap reveal">
      <div id="testimonialCarousel" class="carousel slide testimonial-carousel" data-bs-ride="carousel" data-bs-interval="7000">
        <div class="carousel-inner">
          <div class="carousel-item active" data-slide="0">
            <div class="testimonial-avatar"><img src="assets/img/testimonial-angela-salinas.webp" alt="Angela Salinas, paciente"></div>
            <div class="quote-icon">&ldquo;</div>
            <blockquote>Son muy profesionales al momento de sus procesos, aparte de amables y preocupados de que quede conforme con el trabajo que ellos dan. Los recomiendo.</blockquote>
            <div class="testimonial-stars" aria-label="5 estrellas"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
            <p class="author">Angela Salinas</p>
            <p class="testimonial-role">Paciente dental</p>
          </div>
          <div class="carousel-item" data-slide="1">
            <div class="testimonial-avatar"><img src="assets/img/testimonial-carlos-vega.webp" alt="Carlos Vega, paciente"></div>
            <div class="quote-icon">&ldquo;</div>
            <blockquote>Excelente atención, desde la recepción hasta el tratamiento. Clínica Ichtus es sin duda la mejor opción en Colina.</blockquote>
            <div class="testimonial-stars" aria-label="5 estrellas"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
            <p class="author">Carlos Vega</p>
            <p class="testimonial-role">Paciente</p>
          </div>
          <div class="carousel-item" data-slide="2">
            <div class="testimonial-avatar"><img src="assets/img/testimonial-maria-gonzalez.webp" alt="María González, paciente"></div>
            <div class="quote-icon">&ldquo;</div>
            <blockquote>Me hicieron sentir muy cómoda durante mi tratamiento de ortodoncia. El equipo es cercano y explica cada paso con paciencia.</blockquote>
            <div class="testimonial-stars" aria-label="5 estrellas"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
            <p class="author">María González</p>
            <p class="testimonial-role">Paciente ortodoncia</p>
          </div>
          <div class="carousel-item" data-slide="3">
            <div class="testimonial-avatar"><img src="assets/img/testimonial-patricia-ruiz.webp" alt="Patricia Ruiz, paciente"></div>
            <div class="quote-icon">&ldquo;</div>
            <blockquote>Llevé a mi hija a odontopediatría y la experiencia fue excelente. Profesionales, amables y muy buenos con los niños.</blockquote>
            <div class="testimonial-stars" aria-label="5 estrellas"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
            <p class="author">Patricia Ruiz</p>
            <p class="testimonial-role">Paciente pediatría</p>
          </div>
          <div class="carousel-item" data-slide="4">
            <div class="testimonial-avatar"><img src="assets/img/testimonial-rodrigo-munoz.webp" alt="Rodrigo Muñoz, paciente"></div>
            <div class="quote-icon">&ldquo;</div>
            <blockquote>Atención médica rápida y resolutiva. Pude agendar hora sin complicaciones y me entregaron el diagnóstico claro el mismo día.</blockquote>
            <div class="testimonial-stars" aria-label="5 estrellas"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
            <p class="author">Rodrigo Muñoz</p>
            <p class="testimonial-role">Paciente medicina general</p>
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
        <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
      </div>
    </div>
  </section>
"""

TESTIMONIALS_MAP = """
  <div class="home-map-section testimonial-page-map reveal">
    <iframe
      class="map-embed map-embed--home map-embed--la-copa"
      loading="lazy"
      referrerpolicy="no-referrer-when-downgrade"
      title="Mapa Casa Matriz (Pasaje 12) — Clínica Ichtus Colina"
    ></iframe>
  </div>
"""


def intro_block(img, alt, h3_blocks):
    items = ""
    for title, text in h3_blocks:
        items += f"          <h3>{title}</h3>\n          <p>{text}</p>\n"
    return f"""  <section class="py-5">
    <div class="container py-4">
      <div class="row g-4 align-items-center mb-5">
        <div class="col-lg-6 reveal"><img src="{img}" alt="{alt}" class="about-img rounded shadow-sm" loading="lazy"></div>
        <div class="col-lg-6 about-text reveal reveal-delay-1">
{items}        </div>
      </div>
    </div>
  </section>
"""


SPECIALTIES_BLOCK = f"""
  <section class="py-5 spec-cards-section">
    <div class="container py-4">
      <h2 class="section-title reveal">Nuestras especialidades</h2>
{SPECIALTIES_GRID}    </div>
  </section>
"""


def build_profesionales():
    pro_block = open(PRO_BLOCK, encoding="utf-8").read()
    body = f"""{seo_head(
        "Profesionales | Clínica Ichtus Colina",
        "Conoce al equipo de profesionales de Clínica Ichtus: odontología, medicina y áreas de apoyo en Colina.",
        "profesionales Clínica Ichtus, dentista Colina, médicos Colina, equipo dental Colina, ortodoncista Colina, odontólogos Colina",
        "/profesionales.html",
    )}

  <header class="page-hero page-hero--profesionales reveal">
    <h1><span class="page-title-green">NUESTROS</span> PROFESIONALES</h1>
    <p>Especialistas en salud dental y médica que te acompañan con experiencia y calidez.</p>
  </header>

  <section id="profesionales" class="py-5 bg-light">
    <div class="container py-4">
      <h2 class="section-title reveal">Equipo Ichtus</h2>
      <p class="text-center text-muted mb-4 reveal">Profesionales clínicos y administrativos según nómina oficial de la clínica.</p>
{pro_block}
    </div>
  </section>
{SPECIALTIES_BLOCK}
{FOOTER}"""
    path = os.path.join(ROOT, "profesionales.html")
    open(path, "w", encoding="utf-8").write(body)
    print("Creado:", path)


def build_testimonios():
    intro = intro_block(
        "assets/img/testimonial-maria-gonzalez.webp",
        "Paciente satisfecha con atención en Clínica Ichtus",
        [
            (
                "Voces de nuestros pacientes",
                "La confianza de quienes nos eligen es nuestro mejor respaldo. Estas son experiencias reales de personas atendidas en dental, medicina y especialidades.",
            ),
            (
                "Experiencia y calidez",
                "Nos importa que te sientas escuchado, informado y acompañado en cada visita, desde la recepción hasta el tratamiento.",
            ),
            (
                "Tu opinión nos impulsa",
                "Seguimos mejorando gracias al feedback de familias y pacientes que confían en Ichtus para cuidar su salud en Colina.",
            ),
        ],
    )
    body = f"""{seo_head(
        "Testimonios | Clínica Ichtus Colina",
        "Opiniones y experiencias de pacientes de Clínica Ichtus en odontología y medicina general en Colina.",
        "testimonios Clínica Ichtus, opiniones pacientes dental Colina, reseñas clínica dental, experiencias pacientes Colina",
        "/testimonios.html",
    )}

  <header class="page-hero page-hero--testimonios reveal">
    <h1><span class="page-title-green">TESTIMONIOS</span></h1>
    <p>Lo que dicen quienes confían en nosotros para cuidar su salud y la de su familia.</p>
  </header>

{intro}
{TESTIMONIALS_SECTION}
{TESTIMONIALS_MAP}
{FOOTER}"""
    path = os.path.join(ROOT, "testimonios.html")
    open(path, "w", encoding="utf-8").write(body)
    print("Creado:", path)


if __name__ == "__main__":
    build_profesionales()
    build_testimonios()
