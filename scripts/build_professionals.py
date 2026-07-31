"""
Genera fotos webp y HTML de profesionales desde Excel + assets/img.
Ejecutar: python scripts/build_professionals.py
"""
import hashlib
import json
import os
import re
import unicodedata

import openpyxl
from PIL import Image

ROOT = r"c:\xampp\htdocs\ictus"
IMG_DIR = os.path.join(ROOT, "assets", "img")
PROF_DIR = os.path.join(IMG_DIR, "profesionales")
MIN_REAL_PHOTO_BYTES = 4000  # recortes collage sin rostro suelen ser < 2 KB
SCAN_DIRS = [
    IMG_DIR,
    PROF_DIR,
    os.path.join(ROOT, "assets", "recursos"),
    os.path.join(ROOT, "assets", "recursos", "Profesionales"),
    os.path.join(ROOT, "assets", "recursos", "Profesionales", "frames"),
    os.path.join(IMG_DIR, "profesionales", "originales"),
]
RECURSOS_DIR = os.path.join(ROOT, "assets", "recursos")
REFERENCE_MAP_PATH = os.path.join(RECURSOS_DIR, "professionals-photo-map.json")
JSON_PATH = os.path.join(ROOT, "js", "professionals.json")
XLSX_PATH = os.path.join(
    ROOT, "assets", "recursos", "Profesionales Actualizado.xlsx"
)
BLOCK_PATH = os.path.join(ROOT, "partials", "professionals-block.html")
PAGE_PATHS = [
    (
        os.path.join(ROOT, "nuestra-clinica.html"),
        "Equipo clínico y administrativo de Clínica Ichtus — datos según nómina oficial.",
    ),
    (
        os.path.join(ROOT, "profesionales.html"),
        "Profesionales clínicos y administrativos según nómina oficial de la clínica.",
    ),
]

EXCLUDED_SLUGS = {
    "brigitte-guajardo-garcia",
    "karina-rodriguez-aguilar",
    "alan-free-fivette",
}

DISPLAY_NAMES = {
    "patricio-celedon-olivera": "Patricio Zeledón",
}

SPECIALTY_OVERRIDES = {
    "patricio-celedon-olivera": "Cirujano Maxilofacial / Implantólogo",
}

# Reasignación confirmada: cada uno recibe la foto que tenía el anterior en la cadena.
# Javier recibe la foto que estaba en Patricio (su retrato correcto).
PHOTO_SHIFT_SOURCES = {
    "javier-montecinos-nunez": "patricio-celedon-olivera",
    "hector-torres-orellana": "javier-montecinos-nunez",
    "gerardo-jaeschke-ubiergo": "hector-torres-orellana",
    "patricio-celedon-olivera": "gerardo-jaeschke-ubiergo",
}

# Mismo profesional con distinto slug en otra área (ej. administración).
PHOTO_SLUG_ALIASES = {
    "catherine-fuentes": "catherine-fuentes-caamano",
}

AREA_ORDER = [
    "ADMINISTRACION",
    "AREA MEDICINA",
    "AREA DENTAL",
    "RECEPCION",
]

ADMIN_PRO_ORDER = [
    "catherine-fuentes",
    "carlos-maureira",
]

# Corrección ortográfica al mostrar especialidades (Excel puede venir sin tildes).
SPECIALTY_SPELLING = [
    (r"\bDirectora Tecnica\b", "Directora Técnica"),
    (r"\bMedico/Neurologa\b", "Médico / Neuróloga"),
    (r"\bCirugia Gastrica/Bariatrica\b", "Cirugía Gástrica / Bariátrica"),
    (r"\bGinecologo\b", "Ginecólogo"),
    (r"\bFonoaudiologa\b", "Fonoaudióloga"),
    (r"\bKinesiologo\b", "Kinesiólogo"),
    (r"\bKinesiologa\b", "Kinesióloga"),
    (r"\bPsicologo\b", "Psicólogo"),
    (r"\bRehabilitacion\b", "Rehabilitación"),
    (r"\bEstetica\b", "Estética"),
    (r"\bEndodoncista\b", "Endodoncista"),
    (r"\bOdontopediatra\b", "Odontopediatra"),
    (r"\bPeriodoncista\b", "Periodoncista"),
]

# Sin foto oficial: no generar ni reutilizar imágenes de otros profesionales
BLOCK_PHOTO_SLUGS = {
    "josefina-acevedo-rada",
}

# Mapeo confirmado: archivo fuente -> slug (complementado por professionals-photo-map.json)
PHOTO_MAP = {
    "WhatsApp Image 2025-07-15 at 15.24.37.jpeg": "stephanie-garrido-gonzalez",
    "WhatsApp Image 2025-07-15 at 15.24.38.jpeg": "felipe-berrios-riquelme",
    "WhatsApp Image 2025-07-15 at 15.24.38 (1).jpeg": "hector-torres-orellana",
    "WhatsApp Image 2025-07-15 at 15.24.39.jpeg": "ariel-carrera-abreu",
    "WhatsApp Image 2025-07-15 at 15.24.39 (1).jpeg": "andrei-morgado-ibar",
    "WhatsApp Image 2025-07-15 at 15.24.40.jpeg": "jose-mora-arce",
    "WhatsApp Image 2025-07-15 at 15.24.40 (1).jpeg": "muriel-rivas-sanchez",
    "WhatsApp Image 2025-07-15 at 15.24.41.jpeg": "karina-rodriguez-aguilar",
    "WhatsApp Image 2025-07-15 at 15.24.41 (1).jpeg": "fretsybeth-baldovino-bolivar",
    "WhatsApp Image 2025-07-15 at 15.24.42.jpeg": "javier-montecinos-nunez",
    "WhatsApp Image 2025-07-15 at 15.24.42 (1).jpeg": "emilio-figueroa-mejias",
    "WhatsApp Image 2025-07-15 at 15.24.43.jpeg": "patricio-celedon-olivera",
    "WhatsApp Image 2025-07-15 at 15.24.44.jpeg": "gerardo-jaeschke-ubiergo",
    "WhatsApp Image 2025-07-15 at 15.24.44 (2).jpeg": "camila-navea-castro",
    "WhatsApp Image 2025-07-15 at 15.24.45.jpeg": "paz-silva-bahamondes",
    "WhatsApp Image 2026-07-15 at 10.03.29.jpeg": "stephanie-garrido-gonzalez",
    "WhatsApp Image 2026-07-15 at 10.03.30.jpeg": "felipe-berrios-riquelme",
    "WhatsApp Image 2026-07-15 at 10.03.30 (1).jpeg": "hector-torres-orellana",
    "WhatsApp Image 2026-07-15 at 10.03.30 (2).jpeg": "ariel-carrera-abreu",
    "WhatsApp Image 2026-07-15 at 10.03.30 (3).jpeg": "andrei-morgado-ibar",
    "WhatsApp Image 2026-07-15 at 10.03.30 (4).jpeg": "jose-mora-arce",
    "WhatsApp Image 2026-07-15 at 10.03.31.jpeg": "muriel-rivas-sanchez",
    "WhatsApp Image 2026-07-15 at 10.03.31 (1).jpeg": "karina-rodriguez-aguilar",
    "WhatsApp Image 2026-07-15 at 10.03.31 (2).jpeg": "fretsybeth-baldovino-bolivar",
    "WhatsApp Image 2026-07-15 at 10.03.31 (3).jpeg": "javier-montecinos-nunez",
    "WhatsApp Image 2026-07-15 at 10.03.31 (4).jpeg": "emilio-figueroa-mejias",
    "WhatsApp Image 2026-07-15 at 10.03.31 (5).jpeg": "patricio-celedon-olivera",
    "WhatsApp Image 2026-07-15 at 10.03.32.jpeg": "gerardo-jaeschke-ubiergo",
    "WhatsApp Image 2026-07-15 at 10.03.32 (2).jpeg": "camila-navea-castro",
    "WhatsApp Image 2026-07-15 at 10.03.32 (3).jpeg": "paz-silva-bahamondes",
    "Carlos-Maureira.png": "carlos-maureira",
    "catherine-fuentes.jpeg": "catherine-fuentes-caamano",
    "miguel-fuentes.jpeg": "miguel-fuentes",
    "pablo-rojas.jpeg": "pablo-rojas-diaz",
    "calos-maureira.jpeg": "carlos-maureira",
}

NAME_ALIASES = {
    "andrei morgado": "andrei-morgado-ibar",
    "ariel carrera": "ariel-carrera-abreu",
    "catherine fuentes": "catherine-fuentes-caamano",
    "felipe berrios": "felipe-berrios-riquelme",
    "hector torres": "hector-torres-orellana",
    "karina rodriguez": "karina-rodriguez-aguilar",
    "stephanie garrido": "stephanie-garrido-gonzalez",
    "sthepanie garrido": "stephanie-garrido-gonzalez",
    "paz silva": "paz-silva-bahamondes",
    "camila navea": "camila-navea-castro",
    "fretsybeth baldovino": "fretsybeth-baldovino-bolivar",
    "javier montecinos": "javier-montecinos-nunez",
    "muriel rivas": "muriel-rivas-sanchez",
    "patricio celedon": "patricio-celedon-olivera",
    "emilio figueroa": "emilio-figueroa-mejias",
    "gerardo j": "gerardo-jaeschke-ubiergo",
    "gerardo jaeschke": "gerardo-jaeschke-ubiergo",
    "jose mora": "jose-mora-arce",
    "josefina acevedo": "josefina-acevedo-rada",
    "carlos maureira": "carlos-maureira",
    "miguel fuentes": "miguel-fuentes",
    "pablo rojas": "pablo-rojas-diaz",
}

# Extracción collage (fila, col, cols_en_fila, slug)
COLLAGE_CELLS = [
    (0, 0, 6, "andrei-morgado-ibar"),
    (0, 1, 6, "ariel-carrera-abreu"),
    (0, 3, 6, "felipe-berrios-riquelme"),
    (0, 4, 6, "hector-torres-orellana"),
    (0, 5, 6, "karina-rodriguez-aguilar"),
    (1, 0, 6, "stephanie-garrido-gonzalez"),
    (1, 1, 6, "paz-silva-bahamondes"),
    (1, 2, 6, "camila-navea-castro"),
    (1, 3, 6, "fretsybeth-baldovino-bolivar"),
    (1, 4, 6, "javier-montecinos-nunez"),
    (1, 5, 6, "muriel-rivas-sanchez"),
    (2, 0, 5, "patricio-celedon-olivera"),
    (2, 2, 5, "emilio-figueroa-mejias"),
    (2, 3, 5, "gerardo-jaeschke-ubiergo"),
    (2, 4, 5, "jose-mora-arce"),
]


def slugify(name):
    s = unicodedata.normalize("NFKD", name)
    s = s.encode("ascii", "ignore").decode("ascii")
    s = s.lower()
    s = re.sub(r"[^a-z0-9]+", "-", s).strip("-")
    return s


def normalize_key(text):
    return re.sub(r"[^a-z0-9]", "", slugify(text))


def save_webp(src_path, dest_path, size=800):
    im = Image.open(src_path)
    if im.mode in ("RGBA", "P"):
        im = im.convert("RGB")
    im.thumbnail((size, size), Image.LANCZOS)
    im.save(dest_path, "WEBP", quality=88, method=6)


def effective_photo_slug(slug):
    return PHOTO_SLUG_ALIASES.get(slug, slug)


def reorder_areas(areas):
    by_name = {a["area"]: a for a in areas}
    ordered = []
    for key in AREA_ORDER:
        if key in by_name:
            area = by_name[key]
            if key == "ADMINISTRACION":
                rank = {s: i for i, s in enumerate(ADMIN_PRO_ORDER)}
                area["profesionales"].sort(
                    key=lambda p: rank.get(p["slug"], len(ADMIN_PRO_ORDER))
                )
            ordered.append(area)
    for area in areas:
        if area["area"] not in AREA_ORDER:
            ordered.append(area)
    return ordered


def filter_excluded(areas):
    for area in areas:
        area["profesionales"] = [
            p for p in area["profesionales"] if p["slug"] not in EXCLUDED_SLUGS
        ]
    return areas


def load_professionals_from_xlsx():
    wb = openpyxl.load_workbook(XLSX_PATH)
    ws = wb["Hoja1"]
    areas = []
    current = None
    for row in ws.iter_rows(min_row=3, values_only=True):
        b = row[1] if len(row) > 1 else None
        c = row[2] if len(row) > 2 else None
        d = row[3] if len(row) > 3 else None
        e = row[4] if len(row) > 4 else None
        if not c or str(c).strip().lower() == "profesional":
            continue
        if b:
            label = str(b).strip().upper()
            if label.startswith("AREA") or label in ("RECEPCION", "ADMINISTRACION"):
                current = str(b).strip()
                if current.upper() == "ADMINISTRACION":
                    current = "ADMINISTRACION"
                areas.append({"area": current, "profesionales": []})
        if current:
            areas[-1]["profesionales"].append(_prof_row(c, d, e))
    return areas


def format_specialty(text):
    if not text:
        return text
    result = str(text).strip()
    for pattern, repl in SPECIALTY_SPELLING:
        result = re.sub(pattern, repl, result, flags=re.IGNORECASE)
    return re.sub(r"\s*/\s*", " / ", result)


def _prof_row(c, d, e):
    nombre = str(c).strip()
    esp = format_specialty(str(d).strip() if d else "")
    slug = slugify(nombre)
    if slug in DISPLAY_NAMES:
        nombre = DISPLAY_NAMES[slug]
    if slug in SPECIALTY_OVERRIDES:
        esp = SPECIALTY_OVERRIDES[slug]
    return {
        "nombre": nombre,
        "cargo": esp,
        "especialidad": esp,
        "rut": str(e).strip() if e else "",
        "slug": slug,
    }


def apply_photo_shift():
    """Cadena de fotos: Javier←Patricio, Héctor←Javier, Gerardo←Héctor, Patricio←Gerardo."""
    paths = {
        slug: os.path.join(PROF_DIR, f"{slug}.webp")
        for slug in PHOTO_SHIFT_SOURCES
    }
    original = {}
    for slug, path in paths.items():
        if os.path.isfile(path):
            with open(path, "rb") as fh:
                original[slug] = fh.read()
    if len(original) < 4:
        print("Advertencia: cadena de fotos incompleta, se omite reasignación.")
        return
    for target, source in PHOTO_SHIFT_SOURCES.items():
        data = original.get(source)
        if data:
            with open(paths[target], "wb") as fh:
                fh.write(data)
    print("Fotos reasignadas: Javier, Héctor, Gerardo, Patricio.")


def purge_orphan_photos(valid_slugs):
    valid = set(valid_slugs) | {"placeholder"}
    for fname in os.listdir(PROF_DIR):
        if not fname.endswith(".webp"):
            continue
        slug = fname[:-5]
        if slug not in valid:
            os.remove(os.path.join(PROF_DIR, fname))
            print("Eliminada foto huérfana:", fname)


def load_reference_photo_map():
    """Carga mapeo oficial desde assets/recursos/professionals-photo-map.json."""
    merged_files = dict(PHOTO_MAP)
    aliases = dict(NAME_ALIASES)
    if not os.path.isfile(REFERENCE_MAP_PATH):
        return merged_files, aliases
    data = json.load(open(REFERENCE_MAP_PATH, encoding="utf-8"))
    merged_files.update(data.get("files", {}))
    aliases.update(data.get("name_aliases", {}))
    return merged_files, aliases


def slug_from_filename(fname):
    """Empareja archivos nombrados como en carpeta Profesionales (Paz Silva.jpeg, etc.)."""
    base = os.path.splitext(fname)[0].lower().strip()
    base = re.sub(r"\.(jpg|jpeg|png|webp)$", "", base, flags=re.I)
    if base in NAME_ALIASES:
        return NAME_ALIASES[base]
    key = normalize_key(base)
    for label, slug in NAME_ALIASES.items():
        if normalize_key(label) == key or normalize_key(label) in key:
            return slug
    return None


def build_photo_map_from_names(professionals):
    """Busca archivos cuyo nombre contenga partes del profesional."""
    extra = {}
    scan_dirs = SCAN_DIRS
    files = []
    for d in scan_dirs:
        if not os.path.isdir(d):
            continue
        for f in os.listdir(d):
            if f.lower().endswith((".jpg", ".jpeg", ".png", ".webp")):
                if f in ("placeholder.webp",) or f.startswith("favicon"):
                    continue
                if f.startswith("WhatsApp Image 2025-07-15 at 15.36"):
                    continue
                files.append(os.path.join(d, f))

    for fp in files:
        fname = os.path.basename(fp)
        alias_slug = slug_from_filename(fname)
        if alias_slug:
            extra[fname] = alias_slug
            continue

    for p in professionals:
        slug = p["slug"]
        name_key = normalize_key(p["nombre"])
        parts = [normalize_key(x) for x in p["nombre"].split() if len(x) > 2]
        for fp in files:
            fname = os.path.basename(fp)
            if fname in extra:
                continue
            fn = normalize_key(os.path.splitext(fname)[0])
            if name_key and name_key in fn:
                extra[fname] = slug
                break
            if len(parts) >= 2 and parts[0] in fn and parts[1] in fn:
                extra[fname] = slug
                break
    return extra


def extract_collage(collage_path):
    if not os.path.isfile(collage_path):
        return
    im = Image.open(collage_path)
    w, h = im.size
    cell_h = h // 3
    for row, col, cols, slug in COLLAGE_CELLS:
        cw = w // cols
        x0, x1 = col * cw, (col + 1) * cw
        y0, y1 = row * cell_h, row * cell_h + int(cell_h * 0.82)
        crop = im.crop((x0, y0, x1, y1))
        tmp = os.path.join(PROF_DIR, f"_collage_{slug}.jpg")
        crop.save(tmp, "JPEG", quality=92)
        dest = os.path.join(PROF_DIR, f"{slug}.webp")
        # Solo usar collage si no hay HD individual más grande
        if os.path.isfile(dest):
            if os.path.getsize(dest) > 8000:
                continue
        save_webp(tmp, dest, size=600)


def sync_photos(professionals):
    os.makedirs(PROF_DIR, exist_ok=True)
    for slug in BLOCK_PHOTO_SLUGS:
        blocked = os.path.join(PROF_DIR, f"{slug}.webp")
        if os.path.isfile(blocked):
            os.remove(blocked)
    global PHOTO_MAP, NAME_ALIASES
    PHOTO_MAP, NAME_ALIASES = load_reference_photo_map()
    combined_map = {
        fname: slug
        for fname, slug in PHOTO_MAP.items()
        if slug not in BLOCK_PHOTO_SLUGS
    }
    combined_map.update(
        {
            fname: slug
            for fname, slug in build_photo_map_from_names(professionals).items()
            if slug not in BLOCK_PHOTO_SLUGS
        }
    )

    # Duplicados 2026: mismo hash que 2025 — usar PHOTO_MAP por hash
    hash_to_slug = {}
    for fname, slug in combined_map.items():
        path = None
        for base in SCAN_DIRS:
            candidate = os.path.join(base, fname)
            if os.path.isfile(candidate):
                path = candidate
                break
        if path:
            h = hashlib.md5(open(path, "rb").read()).hexdigest()
            hash_to_slug[h] = slug

    for fname in os.listdir(IMG_DIR):
        if not fname.lower().endswith((".jpg", ".jpeg", ".png")):
            continue
        if "WhatsApp" not in fname:
            continue
        path = os.path.join(IMG_DIR, fname)
        h = hashlib.md5(open(path, "rb").read()).hexdigest()
        slug = combined_map.get(fname) or hash_to_slug.get(h)
        if slug in BLOCK_PHOTO_SLUGS:
            continue
        if slug:
            hash_to_slug[h] = slug
            save_webp(path, os.path.join(PROF_DIR, f"{slug}.webp"))

    for fname, slug in combined_map.items():
        for base in SCAN_DIRS:
            path = os.path.join(base, fname)
            if os.path.isfile(path):
                save_webp(path, os.path.join(PROF_DIR, f"{slug}.webp"))
                break

    for base in SCAN_DIRS:
        if not os.path.isdir(base):
            continue
        for fname in os.listdir(base):
            if not fname.lower().endswith((".jpg", ".jpeg", ".png")):
                continue
            if fname.startswith("_collage_") or fname.startswith("favicon"):
                continue
            path = os.path.join(base, fname)
            h = hashlib.md5(open(path, "rb").read()).hexdigest()
            slug = combined_map.get(fname) or hash_to_slug.get(h)
            if slug in BLOCK_PHOTO_SLUGS:
                continue
            if slug and slug != "placeholder":
                hash_to_slug[h] = slug
                dest = os.path.join(PROF_DIR, f"{slug}.webp")
                if not os.path.isfile(dest) or os.path.getsize(dest) < 12000:
                    save_webp(path, dest)

    collage_candidates = [
        os.path.join(RECURSOS_DIR, "WhatsApp Image 2025-07-15 at 15.36.42.jpeg"),
        os.path.join(IMG_DIR, "WhatsApp Image 2026-07-15 at 10.03.32 (5).jpeg"),
    ]
    for cp in collage_candidates:
        extract_collage(cp)

    for fname in os.listdir(PROF_DIR):
        if not fname.endswith(".webp") or fname == "placeholder.webp":
            continue
        path = os.path.join(PROF_DIR, fname)
        if os.path.getsize(path) < MIN_REAL_PHOTO_BYTES:
            os.remove(path)

    # Placeholder
    logo = Image.open(os.path.join(IMG_DIR, "logo", "logo.png")).convert("RGB")
    logo.thumbnail((400, 400), Image.LANCZOS)
    bg = Image.new("RGB", (400, 500), (95, 216, 214))
    bg.paste(logo, ((400 - logo.width) // 2, (500 - logo.height) // 2))
    bg.save(os.path.join(PROF_DIR, "placeholder.webp"), "WEBP", quality=85)


def is_real_photo_file(path):
    return os.path.isfile(path) and os.path.getsize(path) >= MIN_REAL_PHOTO_BYTES


def photo_url(slug):
    eff = effective_photo_slug(slug)
    p = os.path.join(PROF_DIR, eff + ".webp")
    if eff != "placeholder" and is_real_photo_file(p):
        return f"assets/img/profesionales/{eff}.webp"
    return "assets/img/profesionales/placeholder.webp"


def has_photo(slug):
    return is_real_photo_file(
        os.path.join(PROF_DIR, f"{effective_photo_slug(slug)}.webp")
    )


def display_cargo(p):
    if p["cargo"].lower() in ("muriel",):
        return p["especialidad"]
    return p["cargo"]


def role_html(p):
    cargo = display_cargo(p)
    esp = (p.get("especialidad") or "").strip()
    parts = [f'<p class="pro-card-role">{cargo}</p>'] if cargo else []
    if esp and normalize_key(esp) != normalize_key(cargo):
        parts.append(f'<p class="pro-card-meta">{esp}</p>')
    if p.get("rut"):
        parts.append(f'<p class="pro-card-rut">RUT: {p["rut"]}</p>')
    return "\n            ".join(parts)


def home_display_role(p):
    role = display_cargo(p) or (p.get("especialidad") or "")
    return format_specialty(role)


def sort_by_photo(professionals):
    with_photo = [p for p in professionals if has_photo(p["slug"])]
    without = [p for p in professionals if not has_photo(p["slug"])]
    return with_photo + without


def sort_areas(areas):
    for area in areas:
        area["profesionales"] = sort_by_photo(area["profesionales"])
    return areas


def render_pro_card(p, delay_suffix=" reveal"):
    src = (
        photo_url(p["slug"])
        if has_photo(p["slug"])
        else "assets/img/profesionales/placeholder.webp"
    )
    return f"""        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
          <div class="pro-card{delay_suffix}">
            <div class="pro-card-photo">
              <img src="{src}" alt="{p['nombre']}" loading="lazy">
            </div>
            <div class="pro-card-body">
              <h5>{p['nombre']}</h5>
              {role_html(p)}
            </div>
          </div>
        </div>"""


def area_label(area_name):
    labels = {
        "RECEPCION": "Recepción",
        "ADMINISTRACION": "Administración",
        "AREA MEDICINA": "Médica",
        "AREA DENTAL": "Dental",
    }
    return labels.get(area_name, area_name.replace("AREA ", "").title())


def build_html(areas):
    parts = []
    for area in areas:
        label = area_label(area["area"])
        parts.append(f'      <h3 class="section-subtitle reveal mt-5 mb-4">{label}</h3>')
        parts.append('      <div class="row">')
        for i, p in enumerate(area["profesionales"]):
            delay = [
                " reveal",
                " reveal reveal-delay-1",
                " reveal reveal-delay-2",
                " reveal reveal-delay-3",
            ][i % 4]
            parts.append(render_pro_card(p, delay))
        parts.append("      </div>")
    return "\n".join(parts)


HOME_FEATURED_MAX = None


def build_home_carousel(areas):
    pros = []
    for area in areas:
        if area["area"] in ("RECEPCION", "ADMINISTRACION"):
            continue
        pros.extend(p for p in area["profesionales"] if has_photo(p["slug"]))

    if HOME_FEATURED_MAX:
        pros = pros[:HOME_FEATURED_MAX]

    chunk_size = 4
    slides = [pros[i : i + chunk_size] for i in range(0, len(pros), chunk_size)]
    if not slides:
        return ""

    indicators = []
    for i in range(len(slides)):
        active = "active" if i == 0 else ""
        current = ' aria-current="true"' if i == 0 else ""
        indicators.append(
            f'            <button type="button" data-bs-target="#prosHomeCarousel" data-bs-slide-to="{i}" class="{active}"{current} aria-label="Profesionales {i + 1}"></button>'
        )

    items = []
    for i, chunk in enumerate(slides):
        cards = []
        for p in chunk:
            role = home_display_role(p)
            src = photo_url(p["slug"])
            cards.append(
                f"""                <div class="col-6 col-md-3">
                  <div class="pro-card pro-card--home">
                    <div class="pro-card-photo pro-card-photo--home">
                      <img src="{src}" alt="{p['nombre']}" loading="lazy">
                    </div>
                    <h5>{p['nombre']}</h5>
                    <p>{role}</p>
                  </div>
                </div>"""
            )
        active = " active" if i == 0 else ""
        items.append(
            f"""            <div class="carousel-item{active}">
              <div class="row g-4 justify-content-center">
{chr(10).join(cards)}
              </div>
            </div>"""
        )

    return f"""        <div id="prosHomeCarousel" class="carousel slide pro-carousel" data-bs-ride="carousel" data-bs-interval="6000">
          <div class="carousel-indicators pros-carousel-indicators">
{chr(10).join(indicators)}
          </div>
          <div class="carousel-inner">
{chr(10).join(items)}
          </div>
          <button class="carousel-control-prev pros-carousel-control" type="button" data-bs-target="#prosHomeCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
          </button>
          <button class="carousel-control-next pros-carousel-control" type="button" data-bs-target="#prosHomeCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Siguiente</span>
          </button>
        </div>"""


def update_index_carousel(carousel_html, featured_count):
    index_path = os.path.join(ROOT, "index.html")
    page = open(index_path, encoding="utf-8").read()
    subtitle = (
        f"Profesionales de nuestro equipo clínico — {featured_count} "
        "especialistas."
    )
    page = re.sub(
        r'<p class="text-center text-muted mb-4 reveal">[^<]*</p>\s*\n\s*<div class="pros-carousel-wrap reveal">',
        f'<p class="text-center text-muted mb-4 reveal">{subtitle}</p>\n\n      <div class="pros-carousel-wrap reveal">',
        page,
        count=1,
    )
    start = page.find('<div class="pros-carousel-wrap reveal">')
    end_marker = '      <div class="text-center mt-4 reveal">'
    end = page.find(end_marker, start)
    if start == -1 or end == -1:
        print("No se encontró carrusel en index.html")
        return
    new_block = (
        '      <div class="pros-carousel-wrap reveal">\n'
        + carousel_html
        + "\n      </div>\n\n"
    )
    page = page[:start] + new_block + page[end:]
    open(index_path, "w", encoding="utf-8").write(page)
    print("Actualizado:", index_path)


def has_real_photo(slug):
    return "placeholder" not in photo_url(slug)


def list_without_photo(areas):
    missing = []
    for area in areas:
        for p in area["profesionales"]:
            if not has_real_photo(p["slug"]):
                missing.append(p["nombre"])
    return missing


def update_page(block_html, page_path, subtitle):
    page = open(page_path, encoding="utf-8").read()
    start = page.find('<section id="profesionales"')
    end = page.find("</section>", start)
    if start == -1 or end == -1:
        print("No se encontró sección profesionales en", page_path)
        return
    marker = f'<p class="text-center text-muted mb-4 reveal">{subtitle}</p>'
    marker_pos = page.find(marker, start)
    if marker_pos == -1:
        print("No se encontró marcador en", page_path)
        return
    head = page[start : marker_pos + len(marker)]
    tail = "\n    </div>\n  </section>"
    new_section = head + "\n" + block_html + tail
    page = page[:start] + new_section + page[end + len("</section>") :]
    open(page_path, "w", encoding="utf-8").write(page)
    print("Actualizado:", page_path)


def main():
    areas = load_professionals_from_xlsx()
    areas = filter_excluded(areas)
    areas = reorder_areas(areas)
    all_pros = [p for a in areas for p in a["profesionales"]]
    valid_slugs = {p["slug"] for p in all_pros}

    sync_photos(all_pros)
    apply_photo_shift()
    purge_orphan_photos(valid_slugs)

    with open(JSON_PATH, "w", encoding="utf-8") as f:
        json.dump(areas, f, ensure_ascii=False, indent=2)

    areas = sort_areas(areas)

    with_photo = sum(1 for p in all_pros if has_photo(p["slug"]))
    print(
        f"Profesionales: {len(all_pros)} | Con foto: {with_photo} | "
        f"Sin foto (placeholder): {len(all_pros) - with_photo}"
    )

    block = build_html(areas)
    os.makedirs(os.path.dirname(BLOCK_PATH), exist_ok=True)
    open(BLOCK_PATH, "w", encoding="utf-8").write(block)
    for page_path, subtitle in PAGE_PATHS:
        update_page(block, page_path, subtitle)

    carousel = build_home_carousel(areas)
    if carousel:
        featured_count = sum(
            1
            for a in areas
            if a["area"] not in ("RECEPCION", "ADMINISTRACION")
            for p in a["profesionales"]
            if has_photo(p["slug"])
        )
        update_index_carousel(carousel, featured_count)

    missing = list_without_photo(areas)
    print(f"Sin foto ({len(missing)}):")
    for name in missing:
        print(f"  - {name}")


if __name__ == "__main__":
    main()
