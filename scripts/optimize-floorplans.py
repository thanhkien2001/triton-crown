#!/usr/bin/env python3
"""Tối ưu ảnh mặt bằng tầng (Section 10) từ 'LAYOUT MB TÒA A/B' -> WebP nhẹ, giữ nét.

- Cắt bỏ viền trong suốt thừa (autocrop theo alpha) để bản vẽ lớn và rõ hơn trong khung.
- 28 ảnh mặt bằng tầng: ghép nền kem #f5eddf (khớp tuyệt đối stage & lightbox) -> RGB WebP
  giúp giảm ~25–48% dung lượng so với RGBA mà vẫn giữ trọn độ nét chữ/đường nét:
  Desktop max 1800px (q=82, nét cả khi zoom lightbox), Mobile max 1000px (q=80).
- Đồng bộ ra cả storage/app/public/landing-v2/floorplans/ và
  platform/themes/ripple/assets/images/landing/floorplans/.
"""
from concurrent.futures import ProcessPoolExecutor
from pathlib import Path
import shutil
from PIL import Image

ROOT = Path(__file__).resolve().parent.parent
OUT_STORAGE = ROOT / 'storage/app/public/landing-v2/floorplans'
OUT_ASSETS = ROOT / 'platform/themes/ripple/assets/images/landing/floorplans'
A = ROOT / 'LAYOUT MB TÒA A'
B = ROOT / 'LAYOUT MB TÒA B'

STAGE_BG = (245, 237, 223)  # #f5eddf

SOURCES = {
    'basement-b2': A / 'Tầng hầm B2.png',  # trùng md5 với B/B2.png
    'basement-b1': A / 'Tầng hầm B1.png',  # trùng md5 với B/B1.png
    'ta-tret':     A / 'A Tầng trệt.png',
    'ta-02':       A / 'A-02.png',
    'ta-rooftop':  A / 'A_Rooftop.png',
    'ta-12a':      A / 'A_12A.png',
    'tb-tret':     B / 'B_Tầng trệt.png',
    'tb-02':       B / 'B_2.png',
    'tb-03':       B / 'B_3.png',
    'tb-04':       B / 'B_4.png',
    'tb-05-09':    B / 'B_5-9.png',
    'tb-10-16':    B / 'B_10-16.png',
    'tb-17':       B / 'B_17.png',
    'tb-18':       B / 'B_18.png',
    'tb-rooftop':  B / 'B_Rooftop.png',
}
for n in (3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 14, 15, 16):
    SOURCES[f'ta-{n:02d}'] = A / f'A_{n}.png'

PAD = 24


def process_one(args: tuple[str, Path]) -> list[str]:
    slug, src = args
    im = Image.open(src).convert('RGBA')
    bbox = im.getchannel('A').point(lambda v: 255 if v > 8 else 0).getbbox()
    if bbox:
        l, t, r, b = bbox
        im = im.crop((max(0, l - PAD), max(0, t - PAD), min(im.width, r + PAD), min(im.height, b + PAD)))

    bg = Image.new('RGB', im.size, STAGE_BG)
    bg.paste(im, mask=im.getchannel('A'))
    im = bg

    lines = []
    for suffix, longest, quality in (('', 1800, 82), ('-m', 1000, 80)):
        v = im
        scale = longest / max(v.size)
        if scale < 1:
            v = v.resize((round(v.width * scale), round(v.height * scale)), Image.LANCZOS)
        dst = OUT_STORAGE / f'{slug}{suffix}.webp'
        v.save(dst, 'WEBP', quality=quality, method=6)
        shutil.copy2(dst, OUT_ASSETS / dst.name)
        lines.append(f'{dst.name:24} {v.width:4}x{v.height:<4} {dst.stat().st_size/1024:6.1f} KB')
    return lines


if __name__ == '__main__':
    OUT_STORAGE.mkdir(parents=True, exist_ok=True)
    OUT_ASSETS.mkdir(parents=True, exist_ok=True)
    items = sorted(SOURCES.items())
    with ProcessPoolExecutor() as pool:
        for lines in pool.map(process_one, items):
            for line in lines:
                print(line)
