#!/usr/bin/env python3
"""Generate original, commercially usable tech-motion assets for the template.

No third-party footage is bundled. Output is deterministic and can be replaced with
licensed Pexels/Pixabay footage following the README media workflow.
"""
from pathlib import Path
import math
import random
import subprocess
from PIL import Image, ImageDraw, ImageFont, ImageFilter

ROOT = Path(__file__).resolve().parents[1]
POSTERS = ROOT / "public/assets/posters"
VIDEOS = ROOT / "public/assets/video"
POSTERS.mkdir(parents=True, exist_ok=True)
VIDEOS.mkdir(parents=True, exist_ok=True)
W, H = 1920, 1080


def font(size, bold=False):
    choices = [
        "C:/Windows/Fonts/arialbd.ttf" if bold else "C:/Windows/Fonts/arial.ttf",
        "/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf" if bold else "/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf",
    ]
    for choice in choices:
        if Path(choice).exists():
            return ImageFont.truetype(choice, size)
    return ImageFont.load_default()


def gradient(top, bottom):
    image = Image.new("RGB", (W, H))
    draw = ImageDraw.Draw(image)
    for y in range(H):
        t = y / (H - 1)
        color = tuple(int(top[i] * (1 - t) + bottom[i] * t) for i in range(3))
        draw.line((0, y, W, y), fill=color)
    return image


def cloud_poster():
    image = gradient((4, 15, 30), (9, 38, 56))
    glow = Image.new("RGBA", (W, H), (0, 0, 0, 0))
    gd = ImageDraw.Draw(glow)
    for x, y, r, color in [(420, 350, 300, (57, 217, 255, 95)), (1420, 720, 360, (66, 232, 180, 65)), (1200, 220, 220, (169, 151, 255, 50))]:
        gd.ellipse((x-r, y-r, x+r, y+r), fill=color)
    glow = glow.filter(ImageFilter.GaussianBlur(100))
    image = Image.alpha_composite(image.convert("RGBA"), glow)
    draw = ImageDraw.Draw(image)
    for x in range(0, W, 80):
        draw.line((x, 0, x, H), fill=(57, 217, 255, 18), width=1)
    for y in range(0, H, 80):
        draw.line((0, y, W, y), fill=(57, 217, 255, 18), width=1)
    nodes = [(300, 320), (650, 220), (980, 420), (1320, 260), (1620, 500), (1120, 760), (520, 700)]
    for a, b in zip(nodes, nodes[1:] + nodes[:1]):
        draw.line((*a, *b), fill=(57, 217, 255, 110), width=3)
    for i, (x, y) in enumerate(nodes):
        r = 18 if i % 2 else 26
        draw.ellipse((x-r, y-r, x+r, y+r), fill=(57, 217, 255, 210), outline=(220, 250, 255, 230), width=3)
        draw.ellipse((x-r-18, y-r-18, x+r+18, y+r+18), outline=(57, 217, 255, 70), width=2)
    draw.text((120, 910), "CLOUD  /  AUTOMATION  /  INFRASTRUCTURE", font=font(30, True), fill=(190, 235, 250, 180))
    return image.convert("RGB")


def code_poster():
    image = gradient((3, 9, 19), (9, 24, 39))
    draw = ImageDraw.Draw(image)
    random.seed(42)
    chars = "01{}[]<>/\\+=$#AWSK8s"
    f = font(24)
    for x in range(30, W, 42):
        for y in range(10, H, 38):
            if random.random() < 0.45:
                draw.text((x, y), random.choice(chars), font=f, fill=(57, 217, 255, random.randint(45, 130)))
    for i in range(7):
        x = 180 + i * 270
        draw.rounded_rectangle((x, 390 + (i % 2) * 80, x + 170, 610 + (i % 2) * 80), radius=18, outline=(66, 232, 180, 150), width=3)
        draw.line((x + 25, 455 + (i % 2) * 80, x + 145, 455 + (i % 2) * 80), fill=(57, 217, 255, 170), width=4)
        draw.line((x + 25, 500 + (i % 2) * 80, x + 110, 500 + (i % 2) * 80), fill=(169, 151, 255, 130), width=4)
    return image


def network_poster():
    image = gradient((5, 12, 25), (17, 31, 56))
    draw = ImageDraw.Draw(image)
    random.seed(7)
    points = [(random.randint(80, W-80), random.randint(80, H-80)) for _ in range(48)]
    for i, a in enumerate(points):
        distances = sorted(((math.dist(a, b), j, b) for j, b in enumerate(points) if i != j))[:3]
        for _, _, b in distances:
            draw.line((*a, *b), fill=(57, 217, 255, 60), width=2)
    for x, y in points:
        draw.ellipse((x-7, y-7, x+7, y+7), fill=(66, 232, 180, 210))
        draw.ellipse((x-20, y-20, x+20, y+20), outline=(57, 217, 255, 55), width=2)
    return image


def ffmpeg():
    import imageio_ffmpeg
    return imageio_ffmpeg.get_ffmpeg_exe()


def encode(poster_path, stem):
    filters = "zoompan=z='min(zoom+0.00035,1.10)':x='iw/2-(iw/zoom/2)':y='ih/2-(ih/zoom/2)':d=288:s=1920x1080:fps=24,drawgrid=w=80:h=80:t=1:c=0x39d9ff@0.05,format=yuv420p"
    mp4 = VIDEOS / f"{stem}.mp4"
    webm = VIDEOS / f"{stem}.webm"
    subprocess.run([ffmpeg(), "-y", "-loop", "1", "-i", str(poster_path), "-vf", filters, "-t", "12", "-an", "-c:v", "libx264", "-preset", "veryfast", "-crf", "31", "-movflags", "+faststart", str(mp4)], check=True, stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
    subprocess.run([ffmpeg(), "-y", "-loop", "1", "-i", str(poster_path), "-vf", filters, "-t", "12", "-an", "-c:v", "libvpx-vp9", "-b:v", "0", "-crf", "39", "-row-mt", "1", str(webm)], check=True, stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
    print(stem, mp4.stat().st_size, webm.stat().st_size)


if __name__ == "__main__":
    for name, maker in [("hero-cloud", cloud_poster), ("hero-code", code_poster), ("hero-network", network_poster)]:
        path = POSTERS / f"{name}.jpg"
        maker().save(path, "JPEG", quality=82, optimize=True, progressive=True)
        print(path.name, path.stat().st_size)
    encode(POSTERS / "hero-cloud.jpg", "hero-cloud")
    encode(POSTERS / "hero-code.jpg", "hero-code")
