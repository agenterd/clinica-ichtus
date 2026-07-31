#!/usr/bin/env python3
"""Try to fetch Coffee Break profile/logo into assets/img/cafeteria/logo.png."""
import json
import pathlib
import re
import urllib.request

ROOT = pathlib.Path(__file__).resolve().parents[1]
CAFE = ROOT / "assets" / "img" / "cafeteria"
LOGO = CAFE / "logo.png"
PROFILE_HTML = CAFE / "_profile.html"
OEMBED = CAFE / "_oembed.json"


def download(url: str) -> bytes:
    req = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0"})
    with urllib.request.urlopen(req, timeout=60) as resp:
        return resp.read()


def main() -> None:
    candidates: list[str] = []

    if PROFILE_HTML.is_file():
        html = PROFILE_HTML.read_text(encoding="utf-8", errors="ignore")
        for match in re.finditer(r"https://[^\"\\]+", html):
            u = match.group(0)
            if "cdninstagram" in u and ("s150x150" in u or "profile" in u.lower()):
                candidates.append(u.split("\\u0026")[0])

    # Dedupe preserving order
    seen: set[str] = set()
    unique = []
    for u in candidates:
        if u not in seen:
            seen.add(u)
            unique.append(u)

    for url in unique[:5]:
        try:
            data = download(url)
            if len(data) > 500 and data[:3] in (b"\xff\xd8\xff", b"\x89PN", b"RIFF"):
                LOGO.write_bytes(data)
                print(f"OK logo from profile ({len(data)} bytes)")
                return
        except Exception as exc:  # noqa: BLE001
            print("skip", url[:80], exc)

    print("No profile logo found; keep existing logo.png if present")


if __name__ == "__main__":
    main()
