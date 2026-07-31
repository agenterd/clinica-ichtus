"""
Genera sitemap.xml y robots.txt desde el catálogo SEO del sitio.
Ejecutar: python scripts/build_sitemap.py
"""
import os
from datetime import date
from xml.etree.ElementTree import Element, SubElement, tostring
from xml.dom import minidom

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
BASE_URL = "https://www.clinicaichtus.cl"

# Catálogo oficial: título, description y keywords deben coincidir con cada HTML.
PAGES = [
    {
        "loc": "/",
        "file": "index.html",
        "priority": "1.0",
        "changefreq": "weekly",
        "title": "Clínica Ichtus Colina | Dental y Médica — Sentirse Bien",
        "description": "Clínica Ichtus en Colina: odontología, ortodoncia, medicina general, pediatría y más. Atención integral para ti y tu familia. Reserva tu hora hoy.",
        "keywords": "clínica dental Colina, clínica médica Colina, ortodoncia Colina, dentista Colina, Clínica Ichtus, limpieza dental, óxido nitroso, medicina general",
    },
    {
        "loc": "/cafeteria.html",
        "file": "cafeteria.html",
        "priority": "0.88",
        "changefreq": "monthly",
        "title": "Coffee Break Ichtus | Cafetería en Colina",
        "description": "Cafetería Coffee Break en Clínica Ichtus, sucursal Aconcagua. Café y ambiente acogedor. @coffebreak.ichtus",
        "keywords": "cafetería Colina, coffee break Ichtus, café Clínica Ichtus, coffebreak.ichtus, Aconcagua 291",
    },
    {
        "loc": "/nuestra-clinica.html",
        "file": "nuestra-clinica.html",
        "priority": "0.9",
        "changefreq": "monthly",
        "title": "Nuestra Clínica | Clínica Ichtus Colina",
        "description": "Conoce Clínica Ichtus: misión, visión y equipo de profesionales en odontología y medicina general en Colina.",
        "keywords": "clínica Ichtus, nosotros, misión, visión, profesionales dentales Colina, equipo médico Colina",
    },
    {
        "loc": "/profesionales.html",
        "file": "profesionales.html",
        "priority": "0.85",
        "changefreq": "monthly",
        "title": "Profesionales | Clínica Ichtus Colina",
        "description": "Conoce al equipo de profesionales de Clínica Ichtus: odontología, medicina y áreas de apoyo en Colina.",
        "keywords": "profesionales Clínica Ichtus, dentista Colina, médicos Colina, equipo dental Colina, ortodoncista Colina, odontólogos Colina",
    },
    {
        "loc": "/testimonios.html",
        "file": "testimonios.html",
        "priority": "0.8",
        "changefreq": "monthly",
        "title": "Testimonios | Clínica Ichtus Colina",
        "description": "Opiniones y experiencias de pacientes de Clínica Ichtus en odontología y medicina general en Colina.",
        "keywords": "testimonios Clínica Ichtus, opiniones pacientes dental Colina, reseñas clínica dental, experiencias pacientes Colina",
    },
    {
        "loc": "/especialidades.html",
        "file": "especialidades.html",
        "priority": "0.9",
        "changefreq": "monthly",
        "title": "Especialidades Dentales y Médicas en Colina | Clínica Ichtus",
        "description": "Conoce todas las especialidades de Clínica Ichtus en Colina: dental, medicina, pediatría, estética facial, exámenes y ecografías. Atención integral para tu familia.",
        "keywords": "especialidades Clínica Ichtus, clínica dental Colina, clínica médica Colina, ortodoncia, medicina general, pediatría, ecografías Colina",
    },
    {
        "loc": "/especialidades-dental.html",
        "file": "especialidades-dental.html",
        "priority": "0.85",
        "changefreq": "monthly",
        "title": "Especialidades Dentales en Colina | Ortodoncia, Implantes — Clínica Ichtus",
        "description": "Odontología general, ortodoncia, endodoncia, implantes, odontopediatría, periodoncia y sedación con óxido nitroso en Clínica Ichtus Colina.",
        "keywords": "dentista Colina, ortodoncia Colina, endodoncia, implantes dentales, odontopediatría, periodoncia, clínica dental Colina",
    },
    {
        "loc": "/especialidades-medicina.html",
        "file": "especialidades-medicina.html",
        "priority": "0.85",
        "changefreq": "monthly",
        "title": "Medicina General y Especialidades Médicas en Colina | Clínica Ichtus",
        "description": "Medicina general, psicología, ginecología, kinesiología, nutrición, traumatología, cirugía gástrica y neurología en Clínica Ichtus Colina.",
        "keywords": "medicina general Colina, psicólogo Colina, ginecólogo Colina, kinesiología, nutricionista, neurología Colina",
    },
    {
        "loc": "/especialidades-pediatria.html",
        "file": "especialidades-pediatria.html",
        "priority": "0.85",
        "changefreq": "monthly",
        "title": "Pediatría Integral en Colina | Clínica Ichtus",
        "description": "Pediatría integral, control niño sano, odontopediatría, psicología infantil y kinesiología respiratoria pediátrica en Clínica Ichtus Colina.",
        "keywords": "pediatría Colina, control niño sano, pediatra Colina, salud infantil, odontopediatría Colina",
    },
    {
        "loc": "/especialidades-estetica.html",
        "file": "especialidades-estetica.html",
        "priority": "0.85",
        "changefreq": "monthly",
        "title": "Estética Facial en Colina | Botox, Rellenos — Clínica Ichtus",
        "description": "Estética facial no quirúrgica: perfilado de labios, botox, mesoterapia, bioestimulación de colágeno e hilos PDO en Clínica Ichtus Colina.",
        "keywords": "estética facial Colina, botox Colina, rellenos labiales, mesoterapia, hilos PDO, armonización facial",
    },
    {
        "loc": "/especialidades-examenes.html",
        "file": "especialidades-examenes.html",
        "priority": "0.85",
        "changefreq": "monthly",
        "title": "Exámenes de Laboratorio y Ecografías en Colina | Clínica Ichtus",
        "description": "Toma de exámenes de laboratorio, ecografías abdominal, ginecológica, mamaria, tiroidea y fonoaudiología en Clínica Ichtus Colina.",
        "keywords": "exámenes de sangre Colina, ecografías Colina, laboratorio clínico, ecografía ginecológica, fonoaudiología Colina",
    },
    {
        "loc": "/planes.html",
        "file": "planes.html",
        "priority": "0.9",
        "changefreq": "weekly",
        "title": "Planes y Promociones | Clínica Ichtus Colina",
        "description": "Promociones Clínica Ichtus: ortodoncia Dr. Mora y Dr. Andrei, limpieza con óxido nitroso y blanqueamiento dental. Paga en línea con Flow.",
        "keywords": "promociones dental Colina, ortodoncia precio Colina, limpieza dental óxido nitroso, blanqueamiento dental Colina, pagar online clínica dental",
    },
    {
        "loc": "/convenios.html",
        "file": "convenios.html",
        "priority": "0.85",
        "changefreq": "monthly",
        "title": "Convenios Dentales en Colina | Gendarmería, Bomberos, Carabineros — Clínica Ichtus",
        "description": "Convenios de odontología en Clínica Ichtus Colina: Gendarmería, Bomberos, Carabineros, Colegio de Profesores, adultos mayores y más instituciones. Beneficios preferenciales en Casa Matriz y Aconcagua.",
        "keywords": "convenio dental Colina, convenios Clínica Ichtus, dentista convenio Gendarmería Chacabuco, Bomberos Colina Lampa dental, Carabineros dentista Colina, Colegio de Profesores odontología, adultos mayores dental Colina, descuentos odontología Colina, convenio empresas salud Colina",
    },
    {
        "loc": "/contacto.html",
        "file": "contacto.html",
        "priority": "0.9",
        "changefreq": "monthly",
        "title": "Contacto | Clínica Ichtus Colina",
        "description": "Contacta a Clínica Ichtus en Colina. WhatsApp, teléfono, email y ubicación de sucursales La Copa y Aconcagua.",
        "keywords": "contacto clínica Ichtus, dentista Colina teléfono, WhatsApp clínica dental Colina, dirección Clínica Ichtus",
    },
]


def file_lastmod(filename):
    path = os.path.join(ROOT, filename)
    if os.path.isfile(path):
        ts = os.path.getmtime(path)
        return date.fromtimestamp(ts).isoformat()
    return date.today().isoformat()


def build_sitemap():
    urlset = Element("urlset")
    urlset.set("xmlns", "http://www.sitemaps.org/schemas/sitemap/0.9")

    for page in PAGES:
        url = SubElement(urlset, "url")
        SubElement(url, "loc").text = BASE_URL + page["loc"]
        SubElement(url, "lastmod").text = file_lastmod(page["file"])
        SubElement(url, "changefreq").text = page["changefreq"]
        SubElement(url, "priority").text = page["priority"]

    xml_bytes = tostring(urlset, encoding="utf-8")
    pretty = minidom.parseString(xml_bytes).toprettyxml(indent="  ", encoding="utf-8")
    out = os.path.join(ROOT, "sitemap.xml")
    with open(out, "wb") as f:
        f.write(pretty)
    print("Creado:", out, f"({len(PAGES)} URLs)")


def build_robots():
    content = f"""User-agent: *
Allow: /

Sitemap: {BASE_URL}/sitemap.xml
"""
    out = os.path.join(ROOT, "robots.txt")
    open(out, "w", encoding="utf-8").write(content)
    print("Creado:", out)


if __name__ == "__main__":
    build_sitemap()
    build_robots()
