#!/usr/bin/env python3
"""Text-only entrances (teal + orange, no logos) for every pop-up.
Reads page.html (the review page the user uploaded) and school/../scratchpad/school-style-elementor.html,
writes the new review page and one Elementor file per pop-up into OUT."""
import os, re

D = os.path.dirname(os.path.abspath(__file__))
import sys
THEME = sys.argv[1] if len(sys.argv) > 1 else 'dark'   # 'dark' (School & Style teal) or 'light' (soft teal)
OUT = os.path.abspath(os.path.join(D, '..', *(['light'] if THEME == 'light' else [])))
os.makedirs(OUT, exist_ok=True)
PAGE = open(os.path.join(D, 'page.html')).read()
SCHOOL = open(os.path.join(D, 'scratchpad', 'school-style-elementor.html')).read()

FONTS = "@import url('https://fonts.googleapis.com/css2?family=League+Spartan:wght@800&family=Playfair+Display:ital,wght@0,700;1,700&family=Poppins:wght@600;700&display=swap');"
T, O = '#005656', '#E46D40'
LS = "'League Spartan','Arial Black',sans-serif"
PF = "'Playfair Display',Georgia,serif"
PP = "'Poppins',sans-serif"

def L(word, start=0, cls=''):
    c = f' class="{cls}"' if cls else ''
    return ''.join(f'<b{c} style="--i:{start + i}">{ch}</b>' if ch != ' ' else '<b class="sp"> </b>' for i, ch in enumerate(word))

SQUARE_H = '<span class="kx-H" aria-hidden="true"><svg viewBox="0 0 776 1139"><path fill="#DF642C" d="M0 0H263V435H510V0H776V1139H510V700H263V1139H0Z"/></svg></span>'

# ---------------------------------------------------------------- designs
def trivia_word():
    return f'<span class="tw tw-tv" aria-hidden="true"><span class="w">{L("TRIVIA")}</span></span>'

def trivia_css(W):
    return f'''{W} .tw-tv{{display:inline-flex;align-items:flex-end;padding:8px 6px 4px;font:800 54px/1 {LS};letter-spacing:.02em;color:{T};white-space:nowrap}}
{W} .tw-tv .w{{display:inline-flex;perspective:420px}}
{W} .tw-tv b{{display:inline-block;font-weight:inherit;transform-origin:50% 60%;backface-visibility:hidden;animation:twFlipIn .6s cubic-bezier(.2,1.4,.4,1) calc(.1s + var(--i) * .08s) both,twFlip 5.2s ease-in-out calc(2.2s + var(--i) * .1s) infinite}}
{W} .tw-tv .q{{display:inline-block;margin:0 0 -.04em .06em;font:italic 700 1.25em/1 {PF};color:{O};transform-origin:50% 88%;animation:twPop .55s cubic-bezier(.3,1.7,.5,1) .7s both,twThink 2.8s ease-in-out 1.4s infinite}}
@keyframes twFlipIn{{from{{opacity:0;transform:rotateX(-90deg)}}to{{opacity:1;transform:none}}}}
@keyframes twFlip{{0%,76%{{transform:rotateX(0);color:{T}}}80%{{color:{O}}}90%{{transform:rotateX(360deg);color:{O}}}97%,100%{{transform:rotateX(360deg);color:{T}}}}}
@keyframes twPop{{from{{opacity:0;transform:scale(0) rotate(-40deg)}}to{{opacity:1;transform:none}}}}
@keyframes twThink{{0%,100%{{transform:rotate(0) translateY(0)}}30%{{transform:rotate(14deg) translateY(-4px)}}60%{{transform:rotate(-8deg) translateY(0)}}}}'''

def dyk_word():
    return (f'<span class="tw tw-dk" aria-hidden="true"><span class="top">Did you</span>'
            f'<span class="mid">{L("KNOW")}<i class="q">?</i></span></span>')

def dyk_css(W):
    return f'''{W} .tw-dk{{display:inline-flex;flex-direction:column;align-items:flex-start;padding:6px 8px 4px;white-space:nowrap;text-align:left}}
{W} .tw-dk .top{{font:700 17px/1 {PP};letter-spacing:.42em;text-transform:uppercase;color:{O};margin:0 0 4px 3px;animation:twSlideR .6s cubic-bezier(.2,1.2,.4,1) .1s both}}
{W} .tw-dk .mid{{display:flex;align-items:flex-start;font:800 62px/.95 {LS};color:{T}}}
{W} .tw-dk .mid b{{display:inline-block;font-weight:inherit;transform-origin:50% 100%;animation:twBounce .6s cubic-bezier(.3,1.8,.5,1) calc(.35s + var(--i) * .09s) both,twNod 4.4s ease-in-out calc(2s + var(--i) * .12s) infinite}}
{W} .tw-dk .q{{display:inline-block;margin-left:.04em;font:italic 700 1.08em/.9 {PF};color:{O};transform-origin:50% 0;animation:twPop .55s cubic-bezier(.3,1.7,.5,1) .8s both,twSwing 2.4s ease-in-out 1.4s infinite}}
{W} summary:hover .tw-dk .mid b{{color:{O}}}{W} summary:hover .tw-dk .q{{color:{T}}}
@keyframes twSlideR{{from{{opacity:0;transform:translateX(-24px)}}to{{opacity:1;transform:none}}}}
@keyframes twBounce{{0%{{opacity:0;transform:scale(.2) translateY(30px)}}100%{{opacity:1;transform:none}}}}
@keyframes twNod{{0%,80%,100%{{transform:none}}86%{{transform:scaleY(.86) scaleX(1.08)}}92%{{transform:translateY(-6px)}}}}
@keyframes twSwing{{0%,100%{{transform:rotate(-14deg)}}50%{{transform:rotate(14deg)}}}}
@keyframes twPop{{from{{opacity:0;transform:scale(0) rotate(-40deg)}}to{{opacity:1;transform:none}}}}'''

def dm_word():
    return f'<span class="tw tw-dm" aria-hidden="true"><span class="a">{L("DON’T")}</span><span class="b">{L("MISS", 5)}</span></span>'

def dm_css(W):
    return f'''{W} .tw-dm{{display:inline-flex;flex-direction:column;align-items:center;padding:10px 8px 6px;white-space:nowrap;transform:rotate(-4deg);animation:twSlam .55s cubic-bezier(.3,1.5,.5,1) .1s both,twThump 3.6s ease-in-out 1.6s infinite}}
{W} .tw-dm .a{{font:800 34px/1 {LS};letter-spacing:.14em;margin-right:-.14em;color:{T}}}
{W} .tw-dm .b{{font:800 66px/.9 {LS};letter-spacing:.02em;color:{O}}}
{W} .tw-dm b{{display:inline-block;font-weight:inherit}}
{W} .tw-dm .b b{{animation:twJolt 3.6s ease-in-out calc(1.6s + (var(--i) - 5) * .06s) infinite}}
{W} summary:hover .tw-dm .a{{color:{O}}}{W} summary:hover .tw-dm .b{{color:{T}}}
@keyframes twSlam{{0%{{opacity:0;transform:scale(2.4) rotate(-12deg)}}70%{{opacity:1;transform:scale(.94) rotate(-3deg)}}100%{{opacity:1;transform:rotate(-4deg)}}}}
@keyframes twThump{{0%,84%,100%{{transform:rotate(-4deg) scale(1)}}89%{{transform:rotate(-6deg) scale(1.08)}}94%{{transform:rotate(-3deg) scale(.98)}}}}
@keyframes twJolt{{0%,84%,100%{{transform:none}}89%{{transform:translateY(-7px)}}94%{{transform:translateY(2px)}}}}'''

def tmn_word():
    return (f'<span class="tw tw-tm" aria-hidden="true"><span class="l1">{L("TOUCH")}<i class="me">me</i></span>'
            f'<span class="l2">{L("NOT", 6)}</span></span>')

def tmn_css(W):
    return f'''{W} .tw-tm{{display:inline-flex!important;flex-direction:column!important;align-items:center!important;padding:6px 8px 4px!important;white-space:nowrap!important;cursor:pointer}}
{W} .tw-tm .l1{{display:flex!important;align-items:baseline!important;font:800 46px/1 {LS}!important;color:{T}!important}}
{W} .tw-tm .l2{{display:flex!important;font:800 58px/.92 {LS}!important;letter-spacing:.12em!important;margin-right:-.12em!important;color:{O}!important}}
{W} .tw-tm .me{{display:inline-block!important;margin:0 0 0 .14em!important;font:italic 700 46px/1 {PF}!important;color:{O}!important;animation:twGrow .6s cubic-bezier(.3,1.6,.5,1) calc(.1s + 5 * .07s) both,twFold 5s ease-in-out calc(2.2s + 5 * .08s) infinite!important}}
{W} .tw-tm b{{display:inline-block!important;font-weight:inherit!important;transform-origin:50% 100%!important;animation:twGrow .6s cubic-bezier(.3,1.6,.5,1) calc(.1s + var(--i) * .07s) both,twFold 5s ease-in-out calc(2.2s + var(--i) * .08s) infinite!important;transition:transform .25s ease!important}}
{W} .pleach-tmn-trigger:hover .tw-tm b,{W} .pleach-tmn-trigger:hover .tw-tm .me{{animation:none!important;transform:scaleY(.25)!important}}
@keyframes twGrow{{from{{opacity:0;transform:scaleY(0)}}to{{opacity:1;transform:none}}}}
@keyframes twFold{{0%,74%,100%{{transform:none}}80%{{transform:scaleY(.2) scaleX(1.12)}}88%{{transform:scaleY(1.06)}}}}'''

BIG_H = '<svg viewBox="0 0 776 1139" aria-hidden="true"><path d="M0 0H263V435H510V0H776V1139H510V700H263V1139H0Z"/></svg>'
# a bold block A drawn to match the square H
BIG_A = '<svg viewBox="0 0 900 1139" aria-hidden="true"><path fill-rule="evenodd" d="M300 0H600L900 1139H630L572 900H328L270 1139H0ZM450 290L368 660H532Z"/></svg>'

def _letter_word(cls, svg, name):
    return (f'<span class="tw {cls}" aria-hidden="true"><span class="big">{svg}</span>'
            f'<span class="lbl"><span class="k">Know the</span><span class="n">{name}</span></span></span>')

def kx_word():
    return _letter_word('tw-kx', BIG_H, 'Historian')

def ka_word():
    return _letter_word('tw-ka', BIG_A, 'Archaeologist')

def _letter_css(W, cls, h):
    return f"""{W} .{cls}{{position:relative;display:inline-flex;flex-direction:column;align-items:center;padding:6px 10px 4px;white-space:nowrap}}
{W} .{cls} .big{{display:block;line-height:0;animation:twLetIn .7s cubic-bezier(.2,1.4,.4,1) .1s both,twLetBob 4.6s ease-in-out 1.6s infinite}}
{W} .{cls} .big svg{{display:block;width:auto;height:{h}px;fill:{O};transition:transform .3s ease}}
{W} .{cls} .lbl{{position:absolute;left:50%;top:100%;display:flex;flex-direction:column;align-items:center;margin-top:6px;opacity:0;transform:translate(-50%,-8px);transition:opacity .3s ease,transform .3s ease;pointer-events:none}}
{W} .{cls} .k{{font:700 11px/1 {PP};letter-spacing:.42em;margin-right:-.42em;text-transform:uppercase;color:{O}}}
{W} .{cls} .n{{margin-top:4px;font:italic 700 24px/1 {PF};color:{O}}}
{W} summary:hover .{cls} .lbl,{W} summary:focus-visible .{cls} .lbl{{opacity:1;transform:translate(-50%,0)}}
{W} summary:hover .{cls} .big svg{{transform:scale(1.06)}}
@keyframes twLetIn{{from{{opacity:0;transform:translateY(24px) scale(.6)}}to{{opacity:1;transform:none}}}}
@keyframes twLetBob{{0%,100%{{transform:none}}50%{{transform:translateY(-5px)}}}}"""

def kx_css(W):
    return _letter_css(W, 'tw-kx', 104)

def ka_css(W):
    return _letter_css(W, 'tw-ka', 104)

REDUCED = '@media (prefers-reduced-motion:reduce){{{W} .tw,{W} .tw *{{animation:none!important}}}}'

# widget id, summary class, close class, zone class, word, css, file
SPEC = {
 's-ticket':   dict(W='#btv-widget',  S='btv-stage', X='btv-x', Z='btv-zone', word=trivia_word, css=trivia_css, f='trivia-ticket-elementor.html'),
 's-stamp':    dict(W='#btvs-widget', S='btv-stage', X='btv-x', Z='btv-zone', word=trivia_word, css=trivia_css, f='trivia-stamp-elementor.html'),
 's-note':     dict(W='#btvn-widget', S='btv-stage', X='btv-x', Z='btv-zone', word=trivia_word, css=trivia_css, f='trivia-banknote-elementor.html'),
 's-hist':     dict(W='#kx-widget',   S='kx-icon',   X='kx-x',  Z='kx-zone',  word=kx_word,     css=kx_css,     f='know-the-historian-elementor.html'),
 's-arch':     dict(W='#ka-widget',   S='ka-icon',   X='ka-x',  Z='ka-zone',  word=ka_word,     css=ka_css,     f='know-the-archaeologist-elementor.html'),
}

def textify_summary(code, sp):
    W, S, X, Z = sp['W'], sp['S'], sp['X'], sp['Z']
    m = re.search(r'<summary class="' + S + r'"[^>]*>', code)
    assert m, S
    code = code[:m.end()] + sp['word']() + code[m.end():]
    css = f'''<style>
{FONTS}
/* ---------- text-only entrance: no logo, just the name in teal and orange ---------- */
{W} .{S} > :not(.tw):not(.{X}){{display:none!important}}
{W} .{S}{{display:flex!important;justify-content:center;align-items:center}}
{W} .{Z}[open] .tw{{visibility:hidden}}
{W} .{Z} .{S} > .tw.tw{{display:inline-flex!important}}
{W} .tw{{cursor:pointer;-webkit-tap-highlight-color:transparent}}
{sp['css'](W)}
{REDUCED.format(W=W)}
</style>'''
    return code + css


# ---------------------------------------------------------------- subtle green inside the cards (images and text untouched)
_BG = '#196B76'   # the original Touch Me Not teal, used on every card
_HAND = lambda W: (W+' .cl-title{color:#FAF9F6!important}'+W+' .cl-title span{color:#FF9A6E!important}'
                   +W+' .cl-text p{color:#E3EFEC!important}'+W+' .cl-text strong{color:#FFFFFF!important}'
                   +W+' .cl-text strong[style*="--k:1"],'+W+' .cl-text strong:nth-of-type(2){color:#FF9A6E!important}')
GREEN = {
 's-ticket': '#btv-widget .ct-paper{background:'+_BG+'!important}#btv-widget .ct-main{background-image:radial-gradient(rgba(255,255,255,.06) 1.2px,transparent 1.6px)!important}'+_HAND('#btv-widget'),
 's-stamp':  '#btvs-widget .cs-big{background:'+_BG+'!important}#btvs-widget .cs-in{background:radial-gradient(rgba(255,255,255,.06) 1.2px,transparent 1.6px) 0 0/16px 16px,transparent!important;border-color:rgba(250,249,246,.75)!important}'
             '#btvs-widget .cs-country,#btvs-widget .cs-cap{color:#FAF9F6!important}#btvs-widget .cs-val{color:#FF9A6E!important}'+_HAND('#btvs-widget'),
 's-note':   '#btvn-widget .pp-card.c-notebg{background:'+_BG+'!important}#btvn-widget .cl-body{background-color:rgba(0,0,0,.16)!important}'
             '#btvn-widget .cn-name,#btvn-widget .cn-serial{color:#FAF9F6!important}#btvn-widget .cn-serial.s1{color:#FF9A6E!important}#btvn-widget .cn-micro{color:rgba(250,249,246,.5)!important}#btvn-widget .cn-den{color:#FF9A6E!important}'+_HAND('#btvn-widget'),
 's-portrait': '#dykc-widget .dp-panel{background:'+_BG+'!important}#dykc-widget .dp-panel li{color:#E3EFEC!important}#dykc-widget .dp-panel strong{color:#FF9A6E!important}',
 's-petal':  '#dm-widget .pp-card.c-petal{background:'+_BG+'!important}#dm-widget .cp-kick{color:#FF9A6E!important}#dm-widget .cp-title{color:#FAF9F6!important}#dm-widget .cp-title span{color:#FF9A6E!important}'
             '#dm-widget .cp-text{color:#E3EFEC!important}#dm-widget .cp-text strong{color:#FFFFFF!important}#dm-widget .cp-col{color:#FF9A6E!important}',
 's-hist':   '#kx-widget .kx-card{background-color:#196B76!important}#kx-widget .kx-kick{color:#FF9A6E!important;text-shadow:none!important}',
 's-arch':   '#ka-widget .ka-card{background-color:#196B76!important}#ka-widget .ka-kick{color:#FF9A6E!important;text-shadow:none!important}',
}
# teal strokes inside drawn decorations (loops, doodles) turn cream so they show on the teal
SVG_SWAP = {'s-ticket','s-stamp','s-note','s-hist','s-arch'}
def swap_svg_teal(code):
    def f(m):
        u = m.group(0)
        return u.replace('%23005656','%23FAF9F6').replace('%23005656'.lower(),'%23FAF9F6').replace('#005656','#FAF9F6')
    return re.sub(r'url\((["\']?)data:image/svg\+xml[^)]*\)', f, code)

GREEN_LIGHT = {
 's-ticket': '#btv-widget .ct-paper{background-color:#D4E7E2!important}',
 's-stamp':  '#btvs-widget .cs-big{background-color:#D4E7E2!important}#btvs-widget .cs-in{background:radial-gradient(rgba(0,86,86,.09) 1.2px,transparent 1.6px) 0 0/16px 16px,linear-gradient(160deg,#DFEEEA,#C9E0DA)!important}',
 's-note':   '#btvn-widget .pp-card.c-notebg{background:linear-gradient(135deg,#C8E0D9 0%,#D9EAE5 55%,#C3DCD5 100%)!important}#btvn-widget .cl-body{background-color:rgba(234,244,241,.92)!important}',
 's-portrait': '#dykc-widget .dp-panel{background-color:#DCEBE7!important}',
 's-petal':  '#dm-widget .pp-card.c-petal{background:linear-gradient(150deg,#E3F0EC 0%,#D1E5E0 60%,#BFD9D2 100%)!important}',
 's-hist':   '#kx-widget .kx-card{background-color:#D4E7E2!important}#kx-widget .kx-notes{background-color:#EBF4F1!important}',
 's-arch':   '#ka-widget .ka-card{background-color:#D4E7E2!important}#ka-widget .ka-notes{background-color:#EBF4F1!important}',
}
# keep every card's inside teal: the orange Did You Know poster and the orange ticket stubs turn teal too
GREEN['s-portrait'] = ('#dykc-widget .dp-card{background:#196B76!important}#dykc-widget .dp-panel{background:rgba(0,0,0,.16)!important}'
                       '#dykc-widget .dp-panel li{color:#E3EFEC!important}#dykc-widget .dp-panel strong{color:#FF9A6E!important}'
                       '#dykc-widget .dp-topic{background:#E46D40!important;color:#fff!important}')
# the ticket stubs keep their orange
# the ticket and stamp cards now use the banknote layout, so they take the banknote's colours too
for _g in (GREEN, GREEN_LIGHT):
    _g['s-ticket'] = _g['s-note'].replace('#btvn-widget', '#btv-widget')
    _g['s-stamp'] = _g['s-note'].replace('#btvn-widget', '#btvs-widget')
if THEME == 'light':
    GREEN, SVG_SWAP = GREEN_LIGHT, set()

# ---------------------------------------------------------------- every entrance title in orange only
_O, _PEACH = '#E46D40', '#F6CBB9'
ORANGE = {
 's-ticket': '#btv-widget .tw-tv,#btv-widget .tw-tv b{color:%(o)s!important}',
 's-stamp':  '#btvs-widget .tw-tv,#btvs-widget .tw-tv b{color:%(o)s!important}',
 's-note':   '#btvn-widget .tw-tv,#btvn-widget .tw-tv b{color:%(o)s!important}',
 's-hist':   '#kx-widget .tw-kx .k,#kx-widget .tw-kx .n{color:%(o)s!important}#kx-widget .tw-kx .big svg{fill:%(o)s!important}',
 's-arch':   '#ka-widget .tw-ka .k,#ka-widget .tw-ka .n{color:%(o)s!important}#ka-widget .tw-ka .big svg{fill:%(o)s!important}',
 's-portrait': '#dykc-widget .dyk-ttl b,#dykc-widget .dyk-ttl b.qm,#dykc-widget .dyk-stage:hover .dyk-ttl b,#dykc-widget .dyk-stage:hover .dyk-ttl b.qm{color:%(o)s!important;text-shadow:3px 3px 0 %(p)s!important}#dykc-widget .dyk-ttl em{display:none!important}',
 's-petal':  '#dm-widget .dm-icon .dm-lt{fill:%(o)s!important}',
 's-wide':   '#pleach-tmn-wrapper .pleach-tmn-breathe{color:%(o)s!important}',
 's-school': '#ss-widget .ss-ttl .l1 b,#ss-widget .ss-icon:hover .ss-ttl .l1 b,#ss-widget .ss-ttl .amp,#ss-widget .ss-icon:hover .ss-ttl .amp{color:%(o)s!important}'
             '#ss-widget .ss-icon:hover .ss-ttl .l2 b{-webkit-text-stroke-color:%(o)s!important;background-image:linear-gradient(%(o)s,%(o)s)!important}',
}
ORANGE = {k: '<style>/* entrance title in orange only */' + v % {'o': _O, 'p': _PEACH} + '</style>' for k, v in ORANGE.items()}

# ---------------------------------------------------------------- titles inside the cards: orange, one display font
_TF = "'Playfair Display',Georgia,serif"
_TIMPORT = "@import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600;1,700&family=Poppins:wght@400;500;600;700&display=swap');"
# soft orange shades that sit well on the teal; names on the cream note paper keep a deeper orange
# titles all in the soft orange on the teal; names on the cream note paper in brand orange
_T1, _T2, _TP = ('#F4A27C', '#F4A27C', '#E46D40') if THEME != 'light' else ('#E46D40', '#E46D40', '#E46D40')
def _hand(W):
    return (f"{W} .cl-title{{font:700 30px/1.1 {_TF}!important;letter-spacing:-.01em!important;color:{_T1}!important}}"
            f"{W} .cl-title span{{font-style:italic!important;font-weight:600!important;color:{_T2}!important}}"
            f"@media (max-width:600px){{{W} .cl-title{{font-size:25px!important}}}}")
TITLES = {
 's-ticket': _hand('#btv-widget') + '#btv-widget .cl-title{font-size:27px!important}', 's-stamp': _hand('#btvs-widget'), 's-note': _hand('#btvn-widget'),
 's-petal':  f"#dm-widget .cp-title{{font:700 25px/1.1 {_TF}!important;font-variant:normal!important;letter-spacing:-.01em!important;color:{_T1}!important}}#dm-widget .cp-title span{{font-style:italic!important;font-weight:600!important;color:{_T2}!important}}",
 's-hist':   f"#kx-widget .kx-name{{font:italic 700 25px/1.1 {_TF}!important;color:{_TP}!important}}",
 's-arch':   f"#ka-widget .ka-name{{font:italic 700 25px/1.1 {_TF}!important;color:{_TP}!important}}",
 's-portrait': f"#dykpc-in .dp-title{{font-family:{_TF}!important;font-weight:800!important;letter-spacing:-.01em!important;color:{_T1}!important;text-shadow:none!important}}#dykpc-in .dp-title b{{color:{_T1}!important}}#dykpc-in .dp-title b.qm{{color:{_T2}!important}}",
 's-wide':   "" + f".pleach-tmn-modal .cw-title{{font-family:{_TF}!important;font-weight:700!important;letter-spacing:-.01em!important;color:{_T1}!important}}.pleach-tmn-modal .cw-title b{{font-style:italic!important;font-weight:600!important;color:{_T2}!important}}",
 's-school': ("#ss-widget .ss-card{background-color:#196B76!important}#ss-widget .ss-body{background:linear-gradient(rgba(255,255,255,.04) 1px,transparent 1px) 0 0/24px 24px,linear-gradient(90deg,rgba(255,255,255,.04) 1px,transparent 1px) 0 0/24px 24px,#196B76!important}" if THEME != 'light' else '') + f"#ss-widget .ss-title{{font-family:{_TF}!important;font-weight:700!important;letter-spacing:-.01em!important;color:{_T1}!important}}#ss-widget .ss-title i{{font-weight:600!important;color:{_T2}!important}}",
}
# ---------------------------------------------------------------- only one circle and one underline per card
_UNDER = ("url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 60' preserveAspectRatio='none'%3E"
          "%3Cpath d='M6 46 C30 40 44 54 70 46 C96 38 110 54 136 46 C160 39 176 52 196 44' fill='none' stroke='%23E46D40' stroke-width='3' "
          "stroke-linecap='round' stroke-linejoin='round' vector-effect='non-scaling-stroke'/%3E%3C/svg%3E\")")
def _once(W):
    return (f'{W} .cl-text strong[style*="--k:2"]::after,{W} .cl-text strong[style*="--k:3"]::after{{display:none!important}}'
            f'{W} .cl-text strong[style*="--k:1"]::after{{inset:auto -4px -9px -4px!important;height:12px!important;background-image:{_UNDER}!important}}')
# ---------------------------------------------------------------- fonts: Playfair Display, Cinzel and Poppins (handwriting stays)
_PP, _CZ, _PFD = "'Poppins',sans-serif", "'Cinzel',serif", "'Playfair Display',Georgia,serif"
FONTFIX = {
 's-ticket': _once('#btv-widget'),
 's-stamp':  _once('#btvs-widget'),
 's-note':   _once('#btvn-widget') + f"#btvn-widget .cn-serial{{font-family:{_CZ}!important;font-weight:700!important;letter-spacing:.08em!important}}",
 's-petal':  f"#dm-widget .cp-kick{{font-family:{_CZ}!important;font-weight:700!important;letter-spacing:.14em!important}}",
 's-hist':   (f"#kx-widget .kx-card p,#kx-widget .kx-card p *,#kx-widget .kx-nw{{font-family:{_PP}!important}}"
              f"#kx-widget .kx-tp-l,#kx-widget .kx-tp-l *,#kx-widget .kx-card .hd,#kx-widget .kx-card .no,#kx-widget .kx-card em{{font-family:{_PFD}!important}}"
              "#kx-widget .kx-u2,#kx-widget .kx-u3{background-image:none!important}"),
 's-arch':   (f"#ka-widget .ka-card p,#ka-widget .ka-card p *{{font-family:{_PP}!important}}"
              "#ka-widget .ka-u2,#ka-widget .ka-u3{background-image:none!important}"),
 's-portrait': (f"#dykpc-in .dp-panel,#dykpc-in .dp-panel *{{font-family:{_PP}!important}}#dykpc-in .dp-topic{{font-family:{_CZ}!important;font-weight:700!important}}"
                f"#dykpc-in .dp-card text{{font-family:{_PFD}!important}}"),
 's-wide':   f".pleach-tmn-modal .cw-kick{{font-family:{_CZ}!important;font-weight:700!important}}",
}
# the cinema ticket photo: frame the carved lion sculpture rather than the dancer
FONTFIX['s-ticket'] += "#btv-widget .cn-vig img{object-position:11% 50%!important}"   # shows both the carved lion and the dancer
_KICK = lambda W: (f"{W} .cl-kick{{display:flex;align-items:center;gap:10px;margin:0 0 2px;font:700 12px/1 {_CZ};letter-spacing:.28em;"
                   f"text-transform:uppercase;color:#F4A27C}}{W} .cl-kick::before{{content:'';width:26px;height:2px;border-radius:2px;background:#E46D40}}"
                   f"{W} .cl-kick b{{font-weight:700;color:#FAF9F6}}")
for _k, _w in (('s-ticket', '#btv-widget'), ('s-stamp', '#btvs-widget'), ('s-note', '#btvn-widget')):
    FONTFIX[_k] += _KICK(_w)
for _k, _v in FONTFIX.items():
    TITLES[_k] = TITLES.get(_k, '') + _v
for _k, _v in TITLES.items():
    ORANGE[_k] = ORANGE.get(_k, '') + '<style>' + _TIMPORT + '/* card title in orange */' + _v + '</style>'

def widget_code(sec):
    a = sec.index('<div class="row-trigger">') + len('<div class="row-trigger">')
    b = sec.rindex('</div>')
    return a, b


# ---------------------------------------------------------------- all three Trivia cards share the banknote layout
# (image left, text right); only the divider between them differs: ticket tear-line, stamp perforation, banknote thread
def _section_code(sid):
    m = re.search(r'<section class="row[^"]*" id="' + sid + r'">', PAGE)
    j = PAGE.index('</section>', m.end()); sec = PAGE[m.end():j]
    a, b = widget_code(sec)
    return sec[a:b]

def square_photo(W):
    return (f"{W} .cn-vig{{aspect-ratio:1!important;max-width:230px!important;border-radius:6px!important;border:5px solid #FAF9F6!important;"
            f"box-shadow:0 12px 24px -8px rgba(0,0,0,.45)!important}}{W} .cn-vig img{{border-radius:2px}}"
            f"@media (max-width:700px){{{W} .cn-vig{{max-width:200px!important}}}}")

def _trivia_from_note(sid, W):
    note = _section_code('s-note').replace(' data-card="right"', '')
    own = _section_code(sid)
    img = re.search(r'<img [^>]*>', own[own.index('class="btv-pop"'):]).group(0)
    title = re.search(r'<h3 class="cl-title">.*?</h3>', own, re.S).group(0)
    text = re.search(r'<div class="cl-text">.*?</div>', own, re.S).group(0)
    label = re.search(r'<article class="pp-card[^"]*" aria-label="([^"]*)"', own).group(1)
    code = note.replace('#btvn-widget', W).replace('id="btvn-widget"', 'id="' + W[1:] + '"')
    code = re.sub(r'(<article class="pp-card c-notebg" aria-label=")[^"]*"', lambda m: m.group(1) + label + '"', code, count=1)
    code = re.sub(r'(<span class="cn-vig">)<img [^>]*>', lambda m: m.group(1) + img, code, count=1)
    code = re.sub(r'<h3 class="cl-title">.*?</h3>', lambda m: title, code, count=1, flags=re.S)
    code = re.sub(r'<div class="cl-text">.*?</div>', lambda m: text, code, count=1, flags=re.S)
    cap = 'Filmed here &#8226; 1984' if sid == 's-ticket' else 'Gangaikonda Cholapuram'
    code = re.sub(r'<span class="cn-name">[^<]*</span>', '<span class="cn-name">' + cap + '</span>', code, count=1)
    kind = 'CINEMA TICKET' if sid == 's-ticket' else 'STAMP'
    code = re.sub(r'<!-- TRIVIA on a BANKNOTE.*?-->', '<!-- TRIVIA as a ' + kind + ' (CSS only): photo on the left, the handwritten note on the right, with a '
                  + ('rolling film strip' if sid == 's-ticket' else 'stamp perforation') + ' between them. Tap outside or the X to close. Paste this whole block into ONE Elementor HTML widget. -->', code, count=1, flags=re.S)
    if sid == 's-ticket':
        # a black film strip with one line of sprocket holes that rolls like a running reel
        div = (f"{W} .cn-in{{grid-template-columns:36% 18px 1fr!important}}"
               f"{W} .cn-thread{{box-shadow:none!important;background:#161616!important;overflow:hidden!important}}"
               f"{W} .cn-thread::after{{content:''!important;position:absolute;left:5px!important;right:5px!important;top:-16px!important;bottom:-16px!important;inset:auto;width:auto;height:auto;transform:none;"
               f"background:repeating-linear-gradient(180deg,#FAF9F6 0 8px,transparent 8px 16px)!important;border-radius:1px;animation:cnReel 1.1s linear infinite!important}}"
               f"@keyframes cnReel{{from{{transform:translateY(0)}}to{{transform:translateY(16px)}}}}"
               f"@media (max-width:700px){{{W} .cn-in{{grid-template-columns:1fr!important}}"
               f"{W} .cn-thread{{display:block!important;width:auto;justify-self:stretch;height:18px;margin:0 -16px!important}}"
               f"{W} .cn-thread::after{{left:-16px!important;right:-16px!important;top:5px!important;bottom:5px!important;"
               f"background:repeating-linear-gradient(90deg,#FAF9F6 0 8px,transparent 8px 16px)!important;animation-name:cnReelX!important}}"
               f"@keyframes cnReelX{{from{{transform:translateX(0)}}to{{transform:translateX(16px)}}}}}}"
               f"@media (prefers-reduced-motion:reduce){{{W} .cn-thread::after{{animation:none!important}}}}")
    else:
        # a stamp perforation: a narrow paper margin with a line of punched holes
        holes = "radial-gradient(circle,#196B76 3.4px,transparent 3.9px)"
        # the stamp's perforated outer edge (half-circle cuts all the way round)
        smask = "linear-gradient(#000 0 0) content-box,radial-gradient(circle,transparent 6.5px,#000 7px) -13px -13px/26px 26px round"
        edge = (f"{W} .btv-pop{{filter:drop-shadow(0 18px 22px rgba(1,61,57,.28)) drop-shadow(0 2px 2px rgba(1,61,57,.2))}}"
                f"{W} .pp-card.c-notebg{{padding:13px;border-radius:0!important;box-shadow:none!important;"
                f"-webkit-mask:{smask};-webkit-mask-composite:source-over;mask:{smask};mask-composite:add}}"
                f"{W} .cn-frame{{inset:20px!important;border-radius:0!important}}")
        div = edge + (f"{W} .cn-thread{{width:14px;justify-self:center;overflow:visible!important;"
               f"background:{holes} 50% 4px/14px 12px repeat-y,#EEE8DC!important;"
               f"box-shadow:-1px 0 0 rgba(0,0,0,.12),1px 0 0 rgba(0,0,0,.12)!important}}"
               f"{W} .cn-thread::after{{display:none}}"
               f"@media (max-width:700px){{{W} .cn-thread{{display:block!important;width:auto;justify-self:stretch;height:14px;margin:0 -16px!important;"
               f"background:{holes} 4px 50%/12px 14px repeat-x,#EEE8DC!important;box-shadow:0 -1px 0 rgba(0,0,0,.12),0 1px 0 rgba(0,0,0,.12)!important}}}}")
    extra = (square_photo(W) + f"{W} .cn-serial,{W} .cn-den,{W} .cn-micro,{W} .cn-guil,{W} .cn-spec{{display:none!important}}"
             f"{W} .cn-vig img{{filter:none!important}}" + div)
    return code, extra

page = PAGE
files = {}
for m in list(re.finditer(r'<section class="row[^"]*" id="(s-[a-z]+)">', PAGE)):
    sid = m.group(1)
    j = page.index('</section>', page.index(m.group(0)))
    start = page.index(m.group(0)) + len(m.group(0))
    sec = page[start:j]
    a, b = widget_code(sec)
    code = sec[a:b]
    if sid == 's-portrait':
        f = 'did-you-know-crown-elementor.html'   # the words DID YOU KNOW? stay exactly as they were
    elif sid == 's-petal':
        # keep the DON'T MISS letters exactly as they were; drop the museum, pin and birds
        k = code.index('class="dm-lt')
        v = code.rindex('<svg class="dm-sv" viewBox="0 0 1254 1254"', 0, k)
        code = code[:v] + code[v:].replace('viewBox="0 0 1254 1254"', 'viewBox="770 360 490 610"', 1)
        code += '''<style>
/* ---------- text-only entrance: no museum or pin, just the words DON'T MISS ---------- */
#dm-widget .dm-icon .dm-sv:not(:has(.dm-lt)),#dm-widget .dm-icon .dm-bird,#dm-widget .dm-icon .dm-ic > :not(.dm-sv){display:none!important}
#dm-widget .dm-icon .dm-ic{display:flex!important;justify-content:center;width:auto!important;height:auto!important;margin:0 auto!important}
#dm-widget .dm-icon .dm-sv:has(.dm-lt){position:static!important;display:block!important;width:120px!important;height:150px!important;inset:auto!important;transform:none!important}
</style>'''
        f = 'dont-miss-elementor.html'
    elif sid == 's-wide':
        # the original Touch Me Not button, a little smaller
        code = code.replace('<!-- ELEMENTOR HTML WIDGET START:', '''<style>
#pleach-tmn-wrapper .pleach-tmn-circle{width:48px!important;height:48px!important}
#pleach-tmn-wrapper .pleach-tmn-trigger-icon{width:23px!important;height:23px!important}
#pleach-tmn-wrapper .pleach-tmn-trigger-inner{gap:9px!important}
#pleach-tmn-wrapper .pleach-tmn-touch-text{font-size:11px!important}
#pleach-tmn-wrapper .pleach-tmn-breathe{font-size:17px!important}
#pleach-tmn-wrapper .pleach-tmn-ring-1{animation:pleachRadiateSm 2.5s infinite cubic-bezier(.2,0,.2,1)!important}
#pleach-tmn-wrapper .pleach-tmn-ring-2{animation:pleachRadiateSm 2.5s infinite cubic-bezier(.2,0,.2,1) 1.25s!important}
#pleach-tmn-wrapper .pleach-tmn-circle::after{width:96px!important;height:96px!important}
@keyframes pleachRadiateSm{0%{width:48px;height:48px;opacity:1}100%{width:88px;height:88px;opacity:0}}
</style>
<!-- ELEMENTOR HTML WIDGET START:''', 1)
        f = 'touch-me-not-elementor.html'
    else:
        sp = SPEC[sid]
        _extra = ''
        if sid in ('s-ticket', 's-stamp'):
            code, _extra = _trivia_from_note(sid, sp['W'])
        code = textify_summary(code, sp)
        code += '<style>/* same layout as the banknote; only the divider differs */' + _extra + '</style>' if _extra else ''
        if sid == 's-hist':
            img = '<img class="kx-tint" src="https://heritejindia.com/wp-content/uploads/2026/12/Historian-Icon.png" alt="">'
            code = code.replace(img, SQUARE_H)  # the one left is the card's small label
            code += ('<style>#kx-widget .kx-H{position:relative;z-index:1;display:grid;place-items:center;color:#DF642C}'
                     '#kx-widget .kx-kick .kx-H{width:20px;height:20px}#kx-widget .kx-kick .kx-H svg{display:block;width:auto;height:15px}</style>')
        f = sp['f']
    _kick = ('Trivia' if sid in ('s-ticket', 's-stamp', 's-note') else None)
    if _kick:
        code = code.replace('<h3 class="cl-title">', '<span class="cl-kick">' + _kick + '</span><h3 class="cl-title">', 1)
    if sid == 's-note':
        code += '<style>/* square photo */' + square_photo('#btvn-widget') + '</style>'
    if sid in SVG_SWAP:
        code = swap_svg_teal(code)
    if sid in GREEN:
        code += '<style>/* teal inside the card, light text */' + GREEN[sid] + '</style>'
    code += ORANGE.get(sid, '')
    page = page[:start] + sec[:a] + code + sec[b:] + page[j:]
    std = code.replace('<div data-card="right" id="btvn-widget"', '<div id="btvn-widget"', 1)
    files[f] = std

SCHOOL = SCHOOL + ORANGE['s-school']
# Know the Conservator (new, row 10): built from the finished archaeologist pop-up
import sys as _sys; _sys.path.insert(0, D)
from conservator import build as _build_kc
files['know-the-conservator-elementor.html'] = _build_kc(files['know-the-archaeologist-elementor.html'])

# School & Style row (new, row 09)
row = f'''<section class="row " id="s-school">
  <div class="row-copy">
    <span class="row-num">09</span>
    <h2>School &amp; Style</h2>
    <p class="row-shape"><span class="shape-ic"><svg viewBox="0 0 40 28"><path d="M6 2h28l4 4v16l-4 4H6l-4-4V6z"/></svg></span>Card opens as a <b>blueprint sheet</b></p>
    <p class="row-blurb">The architecture note for the temple, drawn like an architect's sheet with cut corners.</p>
  </div>
  <div class="row-trigger">{SCHOOL}</div>
</section>
'''
k = page.rindex('</section>') + len('</section>\n')
page = page[:k] + row + page[k:]
row_kc = f'''<section class="row flip" id="s-cons">
  <div class="row-copy">
    <span class="row-num">10</span>
    <h2>Know the Conservator</h2>
    <p class="row-shape"><span class="shape-ic"><svg viewBox="0 0 40 28"><path d="M4 24h32M4 18h14M22 18h14M10 12h20M4 6h14M22 6h14"/></svg></span>Card opens as a <b>notebook</b></p>
    <p class="row-blurb">Entrance: just a big orange C. Hover over it and KNOW THE CONSERVATOR appears underneath. Inside, the portrait is laid brick by brick, then the notes are typed.</p>
  </div>
  <div class="row-trigger">{files['know-the-conservator-elementor.html']}</div>
</section>
'''
k = page.rindex('</section>') + len('</section>\n')
page = page[:k] + row_kc + page[k:]
files['school-style-elementor.html'] = SCHOOL

# relabel blurbs that still talk about icons


BLURB = {
 's-ticket': 'Entrance: just the word TRIVIA in orange. The letters roll like a scoreboard. Inside: photo on the left, the note on the right, with a rolling film strip between them.',
 's-petal': 'Entrance: just the words DON\u2019T MISS, hopping in a loop, without the museum and pin. Its card is shaped like a petal.',
 's-hist': 'Entrance: just a big orange H. Hover over it and KNOW THE HISTORIAN appears underneath. Its card opens a book that turns its pages.',
 's-arch': 'Entrance: just a big orange A. Hover over it and KNOW THE ARCHAEOLOGIST appears underneath. Inside, a brush sweeps the dust off his portrait.',
 's-stamp': 'Entrance: the same TRIVIA words. Inside: the same layout as the other Trivia cards, with a stamp perforation between the photo and the note.',
 's-note': 'Entrance: the same TRIVIA words. Inside: photo on the left, the note on the right, with a banknote security thread between them.',
}
for sid, txt in BLURB.items():
    i = page.index(f'id="{sid}"'); a = page.index('<p class="row-blurb">', i) + len('<p class="row-blurb">'); b = page.index('</p>', a)
    page = page[:a] + txt + page[b:]
# review page only: the School & Style row sits on the right, so open its card toward the left there
page = page.replace('</head>', """<style>
#s-school #ss-widget .ss-card{left:auto;right:0;transform:none}
#s-school #ss-widget .ss-zone[open] .ss-card{animation-name:ssCardInR}
#s-school #ss-widget .ss-zone[open] .ss-x{left:auto;right:16px}
@keyframes ssCardInR{from{opacity:0;transform:translateY(18px) scale(.96)}to{opacity:1;transform:none}}
@media (max-width:760px){#s-school #ss-widget .ss-card{left:50%;right:auto;transform:translateX(-50%)}#s-school #ss-widget .ss-zone[open] .ss-card{animation-name:ssCardIn}#s-school #ss-widget .ss-zone[open] .ss-x{left:calc(50% + var(--sw) / 2 - 48px);right:auto}}
</style>
</head>""", 1)

open(os.path.join(OUT, 'popup-shapes-preview.html'), 'w').write(page)
for f, c in files.items():
    open(os.path.join(OUT, f), 'w').write(c)
print('page', len(page)); [print(' ', f, len(c)) for f, c in files.items()]
