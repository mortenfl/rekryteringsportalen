# Build the header logo mark as SVG: blue rounded square, white "R" (Inter ExtraBold outline), gold star.
# Geometry matches bin/make-icon.py (with-star variant) on a 100x100 canvas.
import math, sys
from fontTools.ttLib import TTFont
from fontTools.pens.svgPathPen import SVGPathPen
from fontTools.pens.boundsPen import BoundsPen

font = TTFont('/usr/share/fonts/opentype/inter/Inter-ExtraBold.otf')
gs = font.getGlyphSet()
name = font.getBestCmap()[ord('R')]
bp = BoundsPen(gs); gs[name].draw(bp); xmin, ymin, xmax, ymax = bp.bounds
pen = SVGPathPen(gs); gs[name].draw(pen); d = pen.getCommands()

# Fit the glyph: cap height ≈ 48% of the square, centred slightly left/up to leave room for the star.
target_h = 52.0
k = target_h / (ymax - ymin)
w = (xmax - xmin) * k
tx = (100 - w) / 2 - 3.5 - xmin * k
ty = (100 - target_h) / 2 - 2 + ymax * k  # font y-axis points up → flip

def star(cx, cy, ro, ri):
    pts = []
    for i in range(10):
        r = ro if i % 2 == 0 else ri
        a = -math.pi / 2 + i * math.pi / 5
        pts.append(f'{cx + r * math.cos(a):.2f},{cy + r * math.sin(a):.2f}')
    return ' '.join(pts)

cx, cy, ro = 76.5, 74.5, 19.0
svg = f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" role="img" aria-hidden="true" focusable="false">
<defs><linearGradient id="rp-mark-bg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#1E4E8C"/><stop offset="1" stop-color="#153A69"/></linearGradient></defs>
<rect width="100" height="100" rx="22" fill="url(#rp-mark-bg)"/>
<path fill="#fff" transform="translate({tx:.2f} {ty:.2f}) scale({k:.5f} {-k:.5f})" d="{d}"/>
<polygon fill="#153A69" points="{star(cx, cy, ro + 3.5, (ro + 3.5) * 0.45)}"/>
<polygon fill="#F5A623" points="{star(cx, cy, ro, ro * 0.45)}"/>
</svg>'''
open(sys.argv[1], 'w').write(svg)
print(len(svg), 'bytes')
