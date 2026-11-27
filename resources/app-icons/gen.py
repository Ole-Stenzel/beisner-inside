from fontTools.ttLib import TTFont
from fontTools.pens.svgPathPen import SVGPathPen
from fontTools.pens.boundsPen import BoundsPen
import json

font = TTFont('inter-tight-latin-700-normal.woff')
gs = font.getGlyphSet(); cmap = font.getBestCmap(); upm = font['head'].unitsPerEm
hmtx = font['hmtx']

def text_path(txt, size, cx, baseline, track=0.0):
    """Text als SVG-Pfad, zentriert auf cx."""
    scale = size / upm
    names = [cmap[ord(ch)] for ch in txt]
    widths = [hmtx[n][0] for n in names]
    total = sum(widths) + track * upm * (len(txt) - 1)
    x = cx / scale - total / 2
    out = []
    for n, w in zip(names, widths):
        pen = SVGPathPen(gs)
        gs[n].draw(pen)
        d = pen.getCommands()
        if d:
            out.append(f'<path transform="translate({x*scale:.2f} {baseline}) scale({scale:.5f} {-scale:.5f})" d="{d}"/>')
        x += w + track * upm
    return ''.join(out), total * scale

# Symbole (Linienzeichnung in 24er-Raster, wie im Dashboard)
G = {
 'inside':   '<rect x="3.5" y="3.5" width="7" height="7" rx="1.6"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.6"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.6"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.6"/>',
 'stock':    '<path d="m12 3 9 4.8-9 4.8-9-4.8z"/><path d="m3 12 9 4.8 9-4.8"/><path d="m3 16.2 9 4.8 9-4.8"/>',
 'prices':   '<path d="M17.2 6.3A7 7 0 1 0 17.2 17.7"/><path d="M4.5 10.2h9M4.5 13.8h9"/>',
 'crm':      '<circle cx="9" cy="8" r="3.4"/><path d="M2.8 20a6.2 6.2 0 0 1 12.4 0"/><path d="M15.8 4.8a3.4 3.4 0 0 1 0 6.4M18 14.2a6.2 6.2 0 0 1 3.2 5.8"/>',
 'time':     '<circle cx="12" cy="12" r="8.6"/><path d="M12 7v5.2l3.4 2.2"/>',
 'prompt':   '<path d="m4 20 10.5-10.5"/><path d="m12.5 7.5 4 4"/><path d="M17.5 2.8v3.4M15.8 4.5h3.4M20.2 8.6v2.2M19.1 9.7h2.2M8.8 2.8v2.2M7.7 3.9h2.2"/>',
 'social':   '<path d="M4 5.5h16a1.5 1.5 0 0 1 1.5 1.5v8.5a1.5 1.5 0 0 1-1.5 1.5h-9l-4.5 3.5V17H4a1.5 1.5 0 0 1-1.5-1.5V7A1.5 1.5 0 0 1 4 5.5z"/><path d="M8.6 11.2a1.7 1.7 0 0 1 3.4-1.1 1.7 1.7 0 0 1 3.4 1.1c0 1.9-3.4 3.6-3.4 3.6s-3.4-1.7-3.4-3.6z"/>',
 'news':     '<path d="M5 4.5h11.5v15H6.5A2 2 0 0 1 4.5 17.5V5a.5.5 0 0 1 .5-.5z"/><path d="M16.5 8.5H19a.5.5 0 0 1 .5.5v8.5a2 2 0 0 1-2 2h-1"/><path d="M7.5 8h6M7.5 11h6M7.5 14h4"/>',
 'calendar': '<rect x="3.5" y="5" width="17" height="15.5" rx="2"/><path d="M3.5 9.8h17M8 3v4M16 3v4"/><path d="m8.8 14.6 2.2 2.2 4.4-4.4"/>',
}
APPS = [
 # key, Wort, Teilprojekt, Farbe oben, Farbe unten
 ('inside',  'INSIDE',  'BeisnerINSIDE / BeisnerDASHBOARD', '#4C6CF0', '#2B44B8'),
 ('stock',   'STOCK',   'BeisnerPAPERSTOCK',  '#14A3C7', '#0B6E8C'),
 ('prices',  'PRICES',  'BeisnerPAPERPRICES', '#E39A1B', '#B06A00'),
 ('crm',     'CRM',     'BeisnerCRM',         '#E0534A', '#A8302A'),
 ('time',    'TIME',    'BeisnerTIME',        '#2FA463', '#1A7041'),
 ('prompt',  'PROMPT',  'BeisnerPROMPT',       '#7556D6', '#4A2FA0'),
 ('social',  'SOCIAL',  'BeisnerSOCIALMEDIA',  '#D6418F', '#9C1F62'),
 ('news',    'NEWS',    'BeisnerNEWS',         '#4F5B6B', '#2A323D'),
 ('calendar','CALENDAR','BeisnerCALENDAR',     '#169C8E', '#0B6A60'),
]
R = 230  # Eckenradius bei 1024 (≈ 22 %)

def icon(key, word, top, bot, with_word=True):
    g = G[key]
    if with_word:
        gs_, gx, gy = 18.5, 512, 395     # Symbolgröße / Mitte
    else:
        gs_, gx, gy = 24, 512, 512
    s = gs_ ; tx = gx - 12*s; ty = gy - 12*s
    bri, _ = text_path('BEISNER', 54, 512, 168, track=0.18) if with_word else ('', 0)
    wsize = 150 if len(word) <= 6 else 122
    wp, ww = text_path(word, wsize, 512, 880, track=0.02) if with_word else ('', 0)
    return f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024" width="1024" height="1024">
<defs><linearGradient id="g" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="{top}"/><stop offset="1" stop-color="{bot}"/></linearGradient>
<linearGradient id="s" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff" stop-opacity=".18"/><stop offset=".5" stop-color="#fff" stop-opacity="0"/></linearGradient></defs>
<rect width="1024" height="1024" rx="{R}" fill="url(#g)"/>
<rect width="1024" height="1024" rx="{R}" fill="url(#s)"/>
<g fill="#fff" fill-opacity=".72">{bri}</g>
<g transform="translate({tx:.1f} {ty:.1f}) scale({s})" fill="none" stroke="#fff" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">{g}</g>
<g fill="#fff">{wp}</g>
</svg>'''

import os
os.makedirs('svg', exist_ok=True)
meta = []
for key, word, name, top, bot in APPS:
    open(f'svg/beisner-{key}.svg','w').write(icon(key, word, top, bot, True))
    open(f'svg/beisner-{key}-symbol.svg','w').write(icon(key, word, top, bot, False))
    meta.append(dict(key=key, word=word, name=name, top=top, bot=bot))
json.dump(meta, open('apps.json','w'), ensure_ascii=False, indent=1)
print('ok', len(meta))
