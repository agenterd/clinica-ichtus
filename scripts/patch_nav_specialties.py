#!/usr/bin/env python3
import re
import glob
import os

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))

OLD_TOGGLE = 'role="button" data-bs-toggle="dropdown" aria-expanded="false" '
TODAS_LINE = re.compile(
    r'\s*<li><a class="dropdown-item(?: active)?" href="especialidades\.html" data-page="especialidades\.html">Todas</a></li>\s*',
    re.MULTILINE,
)


def patch_file(path: str) -> bool:
    with open(path, encoding="utf-8") as f:
        content = f.read()
    original = content
    content = content.replace(OLD_TOGGLE, "")
    content = TODAS_LINE.sub("\n", content)
    if content == original:
        return False
    with open(path, "w", encoding="utf-8", newline="\n") as f:
        f.write(content)
    return True


def main() -> None:
    for path in glob.glob(os.path.join(ROOT, "**", "*.html"), recursive=True):
        if patch_file(path):
            print("updated", os.path.relpath(path, ROOT))


if __name__ == "__main__":
    main()
