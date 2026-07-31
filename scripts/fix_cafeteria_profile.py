#!/usr/bin/env python3
"""Validate cafeteria reel thumbnail only (does not clone it into logo/profile)."""
import json
import pathlib
import urllib.request

ROOT = pathlib.Path(__file__).resolve().parents[1] / "assets" / "img" / "cafeteria"
OEMBED = ROOT / "_oembed.json"
REEL = ROOT / "instagram-reel-como-llegar.jpg"


def download(url: str) -> bytes:
    req = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0"})
    with urllib.request.urlopen(req, timeout=60) as resp:
        return resp.read()


def main() -> None:
    if not OEMBED.is_file():
        raise SystemExit("Missing _oembed.json")

    meta = json.loads(OEMBED.read_text(encoding="utf-8"))
    data = download(meta["thumbnail_url"])
    if len(data) < 500 or not data.startswith(b"\xff\xd8"):
        raise SystemExit(f"Invalid JPEG ({len(data)} bytes)")

    REEL.write_bytes(data)
    print(f"OK reel {REEL.name} ({REEL.stat().st_size} bytes)")


if __name__ == "__main__":
    main()
