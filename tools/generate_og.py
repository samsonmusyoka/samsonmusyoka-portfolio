#!/usr/bin/env python3
"""Generate 1200×630 PNG social cards for seeded projects and articles."""
from pathlib import Path
from PIL import Image, ImageDraw, ImageFont

ROOT = Path(__file__).resolve().parents[1]
OUT = ROOT / "public/assets/img/og"
OUT.mkdir(parents=True, exist_ok=True)
ITEMS = {
    "multi-cloud-landing-zone": "Multi-Cloud Landing Zone",
    "zero-touch-onboarding": "Zero-Touch Onboarding",
    "kubernetes-migration": "Kubernetes Migration",
    "farm-to-table-iot": "Farm-to-Table IoT Dashboard",
    "iso-27001-readiness": "ISO 27001 Readiness",
    "whatsapp-business-api": "WhatsApp Business API",
    "blog-zero-touch-onboarding": "Zero-Touch Onboarding",
    "blog-terraform-landing-zone-checklist": "Terraform Landing Zone",
    "blog-kubernetes-production-readiness": "Kubernetes Readiness",
    "default": "Samson Musyoka",
}

def get_font(size, bold=False):
    for p in ["C:/Windows/Fonts/arialbd.ttf" if bold else "C:/Windows/Fonts/arial.ttf", "/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf" if bold else "/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf"]:
        if Path(p).exists(): return ImageFont.truetype(p, size)
    return ImageFont.load_default()

for slug, title in ITEMS.items():
    image = Image.new("RGB", (1200, 630), "#07111f")
    draw = ImageDraw.Draw(image)
    for y in range(630):
        t = y / 629
        draw.line((0, y, 1200, y), fill=(int(7 + 8*t), int(17 + 24*t), int(31 + 30*t)))
    for x in range(0, 1200, 60): draw.line((x, 0, x, 630), fill="#123047")
    for y in range(0, 630, 60): draw.line((0, y, 1200, y), fill="#123047")
    draw.rounded_rectangle((55, 55, 1145, 575), radius=28, outline="#28485e", width=2)
    draw.text((95, 105), "SAMSON MUSYOKA  /  CLOUD · AUTOMATION · ICT", font=get_font(23, True), fill="#39d9ff")
    words = title.split()
    lines, line = [], ""
    for word in words:
        candidate = (line + " " + word).strip()
        if draw.textlength(candidate, font=get_font(64, True)) > 980 and line:
            lines.append(line); line = word
        else: line = candidate
    if line: lines.append(line)
    y = 230
    for line in lines:
        draw.text((95, y), line, font=get_font(64, True), fill="#edf5ff"); y += 82
    draw.text((95, 505), "Reliable systems. Clear outcomes.", font=get_font(28), fill="#42e8b4")
    draw.text((95, 545), "samsonmusyoka.dev", font=get_font(20), fill="#9caec3")
    image.save(OUT / f"{slug}.png", optimize=True)
    print(slug)
