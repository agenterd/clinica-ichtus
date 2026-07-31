"""Inserta el carrusel de convenios antes de la última sección de cada página."""
import glob
import os
import re

from convenios_carousel import carousel_html

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
BLOCK = carousel_html(show_cta=True)
MARKER = "<!-- CONVENIOS-CAROUSEL -->"
SKIP = {"convenios.html"}


def remove_old_blocks(html: str) -> str:
    html = re.sub(
        r"\s*<section class=\"py-5 bg-light convenios-home-section\">.*?</section>\s*",
        "\n",
        html,
        flags=re.DOTALL,
    )
    if MARKER in html:
        html = re.sub(
            rf"\s*{re.escape(MARKER)}.*?{re.escape(MARKER)}\s*",
            "\n",
            html,
            flags=re.DOTALL,
        )
    return html


def insert_before_last_section(html: str, filename: str) -> str:
    html = remove_old_blocks(html)
    wrapped = f"\n  {MARKER}\n{BLOCK}\n  {MARKER}\n"

    if filename == "index.html":
        if MARKER in html:
            return html
        for needle in (
            "  </section>\n\n  <footer class=\"site-footer\">",
            "  </section>\n<footer class=\"site-footer\">",
        ):
            if needle in html:
                insert_at = needle.index("<footer")
                return html.replace(
                    needle,
                    needle[:insert_at] + wrapped + "\n  " + needle[insert_at:],
                    1,
                )
        return html.replace("\n  <footer class=\"site-footer\">", wrapped + "\n  <footer class=\"site-footer\">", 1)

    if '<section class="cta-banner' in html:
        return html.replace('<section class="cta-banner', wrapped + '\n  <section class="cta-banner', 1)

    return html.replace("\n  <footer class=\"site-footer\">", wrapped + "\n  <footer class=\"site-footer\">", 1)


def main():
    for path in sorted(glob.glob(os.path.join(ROOT, "*.html"))):
        name = os.path.basename(path)
        if name in SKIP:
            continue
        text = open(path, encoding="utf-8").read()
        updated = insert_before_last_section(text, name)
        if updated != text:
            open(path, "w", encoding="utf-8").write(updated)
            print("updated", name)


if __name__ == "__main__":
    main()
