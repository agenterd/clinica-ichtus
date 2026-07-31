"""Genera el bloque HTML del carrusel de convenios (6 logos visibles por slide)."""
import os

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
PARTIAL = os.path.join(ROOT, "partials", "convenios-carousel.html")
PER_SLIDE = 6

LOGOS = [
    ("carabineros.png", "Convenio Carabineros Provincial Chacabuco"),
    ("bomberos.png", "Convenio Bomberos Colina Lampa"),
    ("bienestar.png", "Convenio Servicio de Bienestar Colina"),
    ("colegio-de-profesores.png", "Convenio Colegio de Profesores Provincial Chacabuco"),
    ("gendarmeri-a.png", "Convenio Gendarmería Provincial Chacabuco"),
    ("corporacio-n.png", "Convenio Corporación Municipal"),
    ("hacienda-chicureo.png", "Convenio Hacienda Chicureo"),
    ("terracars.png", "Convenio Terracars"),
    ("socios-terracars.png", "Convenio Socios Terracars"),
    ("corazo-n-azul.png", "Convenio Corazón en Azul"),
    ("cristianos.png", "Convenio Cristianos"),
    ("adulto-mayor-agrupacion-de-baile-a-mayor.png", "Convenio Agrupación Baile Adulto Mayor"),
    ("adulto-mayor-alicia-castan-eda.png", "Convenio Alicia Castañeda Adulto Mayor"),
    ("adulto-mayor-amigos-de-la-cueca.png", "Convenio Amigos de la Cueca"),
    ("adulto-mayor-la-vida-es-un-tango.png", "Convenio La Vida es un Tango"),
    ("adulto-mayor-nuevo-milenio.png", "Convenio Nuevo Milenio"),
    ("terracars-1.png", "Convenio Terracars"),
]


def _chunks(items, size):
    for i in range(0, len(items), size):
        yield items[i : i + size]


def _slide_cells(logos):
    cells = []
    for file, alt in logos:
        cells.append(
            f'              <div class="col-6 col-md-2">\n'
            f'                <img class="convenio-carousel-logo" src="assets/img/convenios/logos/{file}" '
            f'alt="{alt}" loading="lazy" width="320" height="320">\n'
            f"              </div>"
        )
    return "\n".join(cells)


def carousel_html(show_cta=True):
    slides = list(_chunks(LOGOS, PER_SLIDE))
    indicators = []
    inner = []
    for i, chunk in enumerate(slides):
        active = " active" if i == 0 else ""
        active_attr = ' class="active"' if i == 0 else ""
        current = ' aria-current="true"' if i == 0 else ""
        indicators.append(
            f'        <button type="button" data-bs-target="#conveniosLogoCarousel" '
            f'data-bs-slide-to="{i}"{active_attr}{current} aria-label="Convenios {i + 1}"></button>'
        )
        inner.append(
            f'        <div class="carousel-item{active}">\n'
            f'          <div class="row g-3 justify-content-center align-items-center">\n'
            f"{_slide_cells(chunk)}\n"
            f"          </div>\n"
            f"        </div>"
        )

    cta = ""
    if show_cta:
        cta = """
      <div class="text-center mt-3 reveal">
        <a href="convenios.html" class="btn btn-outline-custom">Ver todos los convenios</a>
      </div>"""

    return f"""  <section class="py-5 bg-light convenios-home-section">
    <div class="container py-4">
      <h2 class="section-title reveal">Nuestros convenios</h2>
      <p class="text-center text-muted mb-4 reveal">Beneficios preferenciales para afiliados, empresas e instituciones aliadas a Clínica Ichtus.</p>
      <div class="convenios-carousel-wrap reveal">
        <div id="conveniosLogoCarousel" class="carousel slide convenios-logo-carousel" data-bs-ride="carousel" data-bs-interval="6000">
          <div class="carousel-indicators convenios-logo-carousel-indicators">
{chr(10).join(indicators)}
          </div>
          <div class="carousel-inner">
{chr(10).join(inner)}
          </div>
          <button class="carousel-control-prev hero-carousel-control convenios-logo-carousel-control" type="button" data-bs-target="#conveniosLogoCarousel" data-bs-slide="prev" aria-label="Anterior">
            <span class="hero-carousel-control-icon"><i class="bi bi-chevron-left"></i></span>
          </button>
          <button class="carousel-control-next hero-carousel-control convenios-logo-carousel-control" type="button" data-bs-target="#conveniosLogoCarousel" data-bs-slide="next" aria-label="Siguiente">
            <span class="hero-carousel-control-icon"><i class="bi bi-chevron-right"></i></span>
          </button>
        </div>
      </div>{cta}
    </div>
  </section>
"""


def write_partial():
    html = carousel_html(show_cta=True)
    open(PARTIAL, "w", encoding="utf-8").write(html)
    return PARTIAL


if __name__ == "__main__":
    path = write_partial()
    print("Creado:", path)
