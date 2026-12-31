"""Know the Conservator: built from the finished archaeologist pop-up (same card, notes and colours),
with a block C entrance and a portrait that is laid brick by brick."""
import re
from urllib.parse import quote

BIG_C = '<svg viewBox="0 0 860 1139" aria-hidden="true"><path d="M784.4 188.6A450 570 0 1 0 784.4 951.4L598.6 777.4A200 310 0 1 1 598.6 362.6Z"/></svg>'
SMALL_C = ('<span class="kc-C" aria-hidden="true"><svg viewBox="0 0 860 1139"><path fill="#DF642C" '
           'd="M784.4 188.6A450 570 0 1 0 784.4 951.4L598.6 777.4A200 310 0 1 1 598.6 362.6Z"/></svg></span>')

# placeholder portrait (replace the link in --kc-photo with the conservator's real photo)
_SIL = ("<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 160 190'><rect width='160' height='190' fill='#D9C9A8'/>"
        "<circle cx='80' cy='74' r='34' fill='#8C7A5B'/><path d='M14 190c4-46 32-70 66-70s62 24 66 70z' fill='#8C7A5B'/></svg>")
PLACEHOLDER = "data:image/svg+xml," + quote(_SIL, safe="/:=' ")

def bricks(rows=10, cols=4):
    """Brick spans that each show their own piece of the photo, laid from the bottom row up."""
    out, h = [], 100 / rows
    for r in range(rows):
        w = 100 / cols
        edges = [i * w for i in range(cols + 1)] if r % 2 == 0 else [0] + [w / 2 + i * w for i in range(cols)] + [100]
        for c, (a, b) in enumerate(zip(edges, edges[1:])):
            bw, top = b - a, r * h
            px = 0 if bw >= 100 else a / (100 - bw) * 100
            py = 0 if h >= 100 else top / (100 - h) * 100
            d = 0.9 + (rows - 1 - r) * 0.17 + c * 0.05
            out.append(f'<i class="kc-brick" style="left:{a:.3f}%;top:{top:.3f}%;width:{bw:.3f}%;height:{h:.3f}%;'
                       f'background-size:{10000 / bw:.3f}% {10000 / h:.3f}%;background-position:{px:.3f}% {py:.3f}%;--d:{d:.2f}s"></i>')
    return ''.join(out)

CSS = """
/* ---------- Know the Conservator: the portrait is laid brick by brick ---------- */
#kc-widget .kc-photo .kc-face,#kc-widget .kc-photo .kc-dust,#kc-widget .kc-photo .kc-flash,#kc-widget .kc-brush{display:none!important}
#kc-widget .kc-wall{position:absolute;left:8px;top:8px;right:8px;bottom:30px;overflow:hidden;background:#cdbb98}
#kc-widget .kc-brick{position:absolute;display:block;background-image:var(--kc-photo);background-repeat:no-repeat;
  box-shadow:inset 0 0 0 1px rgba(255,253,247,.85);opacity:0}
#kc-widget .kc-zone[open] .kc-brick{animation:kcLay .5s cubic-bezier(.3,1.35,.5,1) var(--d) both,kcSet .8s ease 3.4s forwards}
@keyframes kcLay{from{opacity:0;transform:translateY(-160%) rotate(-4deg)}to{opacity:1;transform:none}}
@keyframes kcSet{to{box-shadow:inset 0 0 0 1px rgba(255,253,247,0)}}
#kc-widget .kc-trowel{position:absolute;right:-4px;bottom:22px;width:34px;height:34px;opacity:0;z-index:3;transform-origin:20% 80%}
#kc-widget .kc-zone[open] .kc-trowel{animation:kcTrowel 2.6s ease-in-out .9s both}
@keyframes kcTrowel{0%{opacity:0;transform:translateY(0) rotate(-20deg)}10%{opacity:1}50%{transform:translateY(-110px) rotate(10deg)}90%{opacity:1;transform:translateY(-190px) rotate(-10deg)}100%{opacity:0;transform:translateY(-200px)}}
#kc-widget .kc-kick .kc-C{display:inline-grid;place-items:center;width:20px;height:20px}#kc-widget .kc-kick .kc-C svg{display:block;width:auto;height:15px}
#kc-widget .kc-kick img{display:none!important}
@media (prefers-reduced-motion:reduce){#kc-widget .kc-brick{animation:none!important;opacity:1;box-shadow:none}#kc-widget .kc-trowel{display:none}}
"""

TROWEL = ('<span class="kc-trowel" aria-hidden="true"><svg viewBox="0 0 40 40"><path d="M6 34l10-10" stroke="#8C5A2B" stroke-width="4" stroke-linecap="round"/>'
          '<path d="M14 22L34 4l2 14-14 8z" fill="#E46D40" stroke="#FAF9F6" stroke-width="1.5" stroke-linejoin="round"/></svg></span>')

def build(arch):
    code = re.sub(r'data:image/[a-z]+;base64,[A-Za-z0-9+/=]+', PLACEHOLDER, arch)
    code = code.replace('#ka-widget', '#kc-widget').replace('id="ka-widget"', 'id="kc-widget"')
    code = re.sub(r'\bka-', 'kc-', code)
    code = re.sub(r'\bka([A-Z]\w*)', r'kc\1', code)
    code = re.sub(r'\bka(Rows\d+)', r'kc\1', code)
    # entrance: big C, hover label
    code = re.sub(r'(<span class="big">)<svg viewBox="0 0 900 1139".*?</svg>', lambda m: m.group(1) + BIG_C, code, count=1, flags=re.S)
    code = code.replace('<span class="n">Archaeologist</span>', '<span class="n">Conservator</span>', 1)
    code = code.replace('Know the Archaeologist', 'Know the Conservator')
    code = code.replace('<img class="kc-tint" src="https://heritejindia.com/wp-content/uploads/2026/12/Archaeologist-Icon.png" alt=""><span>Know the Conservator</span>',
                        SMALL_C + '<span>Know the Conservator</span>', 1)
    # the photo: a wall of bricks, each carrying its piece of the portrait
    code = re.sub(r'<figure class="kc-photo" role="img" aria-label="[^"]*">',
                  f'<figure class="kc-photo" role="img" aria-label="Portrait of [Conservator\u2019s name]" style="--kc-photo:url(&quot;{PLACEHOLDER}&quot;)">'
                  f'<span class="kc-wall" aria-hidden="true">{bricks()}</span>', code, count=1)
    code = re.sub(r'(<span class="kc-brush" aria-hidden="true">)<svg.*?</svg></span>', TROWEL, code, count=1, flags=re.S)
    code = re.sub(r'<span class="kc-plate">.*?</span>', '<span class="kc-plate">[Name] &middot; [years]</span>', code, count=1, flags=re.S)
    code = re.sub(r'<span class="kc-seal" aria-hidden="true">[^<]*</span>', '<span class="kc-seal" aria-hidden="true">C</span>', code, count=1)
    code = re.sub(r'<h4 class="kc-name">.*?</h4>', '<h4 class="kc-name">[Conservator&rsquo;s name]</h4>', code, count=1, flags=re.S)
    code = re.sub(r'<span class="kc-life">.*?</span>', '<span class="kc-life">[years] &nbsp;|&nbsp; Conservator</span>', code, count=1, flags=re.S)
    code = re.sub(r'<div class="kc-text">.*?</div>',
                  '<div class="kc-text"><p>[Name] led the conservation of the Brihadisvara Temple at Gangaikonda Cholapuram for the '
                  '<span class="kc-nw"><strong class="kc-u1">[organisation]</strong></span> from <span class="kc-nw"><strong class="kc-u2">[year]</strong></span>. '
                  '[What was preserved, restored or rebuilt, stone by stone.]</p>'
                  '<p>[Where the work is recorded, or what visitors can still see of it today.]</p></div>', code, count=1, flags=re.S)
    code = re.sub(r'<!-- KNOW THE ARCHAEOLOGIST.*?-->',
                  '<!-- KNOW THE CONSERVATOR (no script needed): paste this whole block into an Elementor HTML widget. Entrance: a big C; '
                  'hover shows KNOW THE CONSERVATOR. Inside, the portrait is laid brick by brick. Replace the [bracketed] details, and put the '
                  'conservator\u2019s photo link in --kc-photo (on the figure tag). Tap outside or the X to close. -->', code, count=1, flags=re.S)
    return code + '<style>' + CSS + '</style>'
