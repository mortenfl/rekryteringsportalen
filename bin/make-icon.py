import sys
from PIL import Image, ImageDraw, ImageFont
BLUE = (30, 78, 140, 255); BLUE_DARK = (21, 58, 105, 255); GOLD = (245, 166, 35, 255); WHITE = (255, 255, 255, 255)
FONT = '/usr/share/fonts/opentype/inter/Inter-ExtraBold.otf'

def star(d, cx, cy, r_out, r_in, fill):
    import math
    pts = []
    for i in range(10):
        r = r_out if i % 2 == 0 else r_in
        a = -math.pi / 2 + i * math.pi / 5
        pts.append((cx + r * math.cos(a), cy + r * math.sin(a)))
    d.polygon(pts, fill=fill)

def draw(size, with_star):
    S = 1024  # draw big, then downscale for crisp anti-aliasing
    img = Image.new('RGBA', (S, S), (0, 0, 0, 0))
    d = ImageDraw.Draw(img)
    radius = int(S * 0.22)
    # Subtle vertical gradient: primary → slightly darker.
    grad = Image.new('RGBA', (S, S))
    gd = ImageDraw.Draw(grad)
    for y in range(S):
        t = y / (S - 1)
        c = tuple(int(BLUE[i] * (1 - t) + BLUE_DARK[i] * t) for i in range(3)) + (255,)
        gd.line([(0, y), (S, y)], fill=c)
    mask = Image.new('L', (S, S), 0)
    ImageDraw.Draw(mask).rounded_rectangle([0, 0, S - 1, S - 1], radius=radius, fill=255)
    img.paste(grad, (0, 0), mask)
    # Letter R, optically centred (shifted left a bit when a star sits bottom-right).
    font = ImageFont.truetype(FONT, int(S * (0.70 if not with_star else 0.66)))
    bbox = d.textbbox((0, 0), 'R', font=font)
    w, h = bbox[2] - bbox[0], bbox[3] - bbox[1]
    x = (S - w) / 2 - bbox[0] - (S * 0.035 if with_star else 0)
    y = (S - h) / 2 - bbox[1] - (S * 0.02 if with_star else 0)
    d.text((x, y), 'R', font=font, fill=WHITE)
    if with_star:
        cx, cy, ro = S * 0.765, S * 0.745, S * 0.19
        star(d, cx, cy, ro + S * 0.035, (ro + S * 0.035) * 0.45, BLUE_DARK)  # outline ring for contrast
        star(d, cx, cy, ro, ro * 0.45, GOLD)
    return img.resize((size, size), Image.LANCZOS)

out = sys.argv[1]
sizes = [16, 24, 32, 48, 64, 128, 256]
frames = [draw(s, s >= 48) for s in sizes]
frames[-1].save(f'{out}/favicon.ico', format='ICO', sizes=[(s, s) for s in sizes], append_images=frames[:-1])
draw(512, True).save(f'{out}/site-icon-512.png')
draw(180, True).save(f'{out}/apple-touch-icon.png')
draw(32, False).save(f'{out}/favicon-32.png')
# Preview sheet on light and dark backgrounds.
sheet = Image.new('RGBA', (760, 330), (255, 255, 255, 255))
dark = Image.new('RGBA', (760, 165), (15, 35, 64, 255)); sheet.paste(dark, (0, 165))
x = 20
for s in [16, 32, 48, 64, 128]:
    f = draw(s, s >= 48)
    sheet.paste(f, (x, 82 - s // 2), f); sheet.paste(f, (x, 247 - s // 2), f)
    x += s + 40
big = draw(256, True).resize((150, 150), Image.LANCZOS); sheet.paste(big, (590, 8), big)
sheet.save(f'{out}/preview.png')
print('ok')
