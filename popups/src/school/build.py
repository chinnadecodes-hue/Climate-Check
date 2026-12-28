#!/usr/bin/env python3
"""School & Style pop-up (CSS only) -> scratchpad/school-style-elementor.html"""
import base64, io, os
from PIL import Image

D = os.path.dirname(os.path.abspath(__file__))
SP = os.path.join(D, '..', 'scratchpad')

def data_uri(path, q=78):
    b = io.BytesIO()
    Image.open(path).convert('RGB').save(b, 'WEBP', quality=q)
    return 'data:image/webp;base64,' + base64.b64encode(b.getvalue()).decode()

# Main photo: the temple tower used elsewhere on the page.
IMG_MAIN = 'https://heritejindia.com/wp-content/uploads/2026/11/95ff289addc4b1b6bca333e2017a5598.jpg'
# Relief photo: temporary, cut from the reference screenshot. Swap for the real upload link.
IMG_RELIEF = data_uri(os.path.join(D, 'relief.png'))

TOWER = ('<svg viewBox="0 0 40 44" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round">'
         '<path class="t5" d="M17.5 7.5Q20 2 22.5 7.5Z"/><path class="t4" d="M15 13h10l-2-5.5h-6z"/>'
         '<path class="t3" d="M12 20h16l-3-7H15z"/><path class="t2" d="M9 28h22l-3-8H12z"/>'
         '<path class="t1" d="M5 37h30l-4-9H9z"/><path class="tb" d="M3 41h34"/><path class="td" d="M17.5 41v-6a2.5 2.5 0 0 1 5 0v6"/></svg>')

# Two tiny tower outlines for the comparison: straight sides vs softer curved sides.
CMP_A = ('<svg viewBox="0 0 60 70" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" stroke-linecap="round">'
         '<path class="sd" d="M10 64 27 10h6l17 54"/><path class="sd s2" d="M15 50h30M19 37h22M23 24h14"/>'
         '<path class="sd s3" d="M27 10q3-7 6 0M6 64h48"/></svg>')
CMP_B = ('<svg viewBox="0 0 60 70" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" stroke-linecap="round">'
         '<path class="sd" d="M10 64C20 52 24 30 27 12h6c3 18 7 40 17 52"/><path class="sd s2" d="M13.5 54h33M19 41h22M23 26h14"/>'
         '<path class="sd s3" d="M25 12q5-11 10 0M6 64h48"/></svg>')

HTML = f'''<!-- SCHOOL & STYLE (no script needed): paste this whole block into an Elementor HTML widget.
     Highlighted words sit inside <strong>...</strong>. Image links: the two <img src="..."> inside .ss-photos. -->
<div id="ss-widget"><details class="ss-zone"><summary class="ss-icon" aria-label="School and Style: tap to read about the temple's architecture">
<span class="ss-icon-in"><span class="ss-ttl"><span class="l1"><b style="--i:0">S</b><b style="--i:1">C</b><b style="--i:2">H</b><b style="--i:3">O</b><b style="--i:4">O</b><b style="--i:5">L</b></span><span class="l2"><i class="amp">&amp;</i><b style="--i:0">S</b><b style="--i:1">T</b><b style="--i:2">Y</b><b style="--i:3">L</b><b style="--i:4">E</b></span></span></span></span>
<span class="ss-x" aria-label="Close"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg></span></summary>
<div class="ss-card" role="region" aria-label="School and Style">
 <div class="ss-body">
  <div class="ss-photos">
   <span class="ss-main"><img src="{IMG_MAIN}" alt="The vimana of the Brihadisvara temple at Gangaikonda Cholapuram" loading="lazy"><i class="ss-scan" aria-hidden="true"></i></span>
   <span class="ss-relief"><span class="ss-rimg"><img src="{IMG_RELIEF}" alt="A carved dancing figure in a wall niche of the temple" loading="lazy"></span></span>
  </div>
  <div class="ss-copy">
   <h3 class="ss-title">School <i>&amp;</i> Style</h3>
   <div class="ss-tags"><span>Dravidian</span><span>Chola</span></div>
   <p>The temple follows the <strong>Dravidian</strong> architectural style, characteristic of the <strong class="t">Chola dynasty</strong>. It represents the peak of Chola temple architecture, with its <strong>pyramidal vimana</strong>, grand gateways, and meticulously planned enclosures.</p>
   <p>Unlike its predecessor at Thanjavur, the Gangaikonda Cholapuram temple exhibits <strong class="t">softer curves</strong> and more <strong>intricate detailing</strong> in its superstructure.</p>
   <div class="ss-cmp" aria-hidden="true">
    <span class="ss-cmp-it a">{CMP_A}<b>Thanjavur</b><em>straight, steep lines</em></span>
    <span class="ss-vs">vs</span>
    <span class="ss-cmp-it b">{CMP_B}<b>Gangaikonda Cholapuram</b><em>softer curves</em></span>
   </div>
  </div>
 </div>
</div></details></div>
<style>
@import url('https://fonts.googleapis.com/css2?family=League+Spartan:wght@800&family=Playfair+Display:ital,wght@0,700;1,700&family=Poppins:wght@400;500;600;700&display=swap');
#ss-widget{{--teal:#005656;--or:#E46D40;--cream:#FAF9F6;--ink:#1f3b3b;--sw:min(860px,calc(100vw - 24px));position:relative;font-family:'Poppins',sans-serif}}
#ss-widget *,#ss-widget *::before,#ss-widget *::after{{box-sizing:border-box}}
#ss-widget:has(.ss-zone[open]){{z-index:2147483000}}
:where(.elementor-element,.elementor-section,.elementor-column,.elementor-container,.elementor-widget-wrap,.e-con,.e-con-inner,.elementor-top-section,.elementor-inner-section):has(#ss-widget .ss-zone[open]){{position:relative;z-index:2147483000!important}}
#ss-widget .ss-zone{{position:relative;width:max-content;max-width:100%;margin:0 auto 1.5rem;text-align:center}}
#ss-widget .ss-icon{{display:block;list-style:none;cursor:pointer;outline:none;-webkit-tap-highlight-color:transparent;padding:6px 0 0}}
#ss-widget .ss-icon::-webkit-details-marker{{display:none}}
#ss-widget .ss-icon::marker{{content:''}}
/* tap anywhere outside closes */
#ss-widget .ss-zone[open] .ss-icon::before{{content:'';position:fixed;inset:-100vh -100vw;z-index:55;cursor:default}}
#ss-widget .ss-icon-in{{display:inline-block}}
#ss-widget .ss-zone[open] .ss-icon-in{{visibility:hidden}}
#ss-widget .ss-ttl{{display:inline-flex;flex-direction:column;align-items:flex-start;padding:4px 8px 2px;font:800 44px/.95 'League Spartan','Arial Black',sans-serif;letter-spacing:.02em;text-transform:uppercase;white-space:nowrap}}
#ss-widget .ss-ttl .l1,#ss-widget .ss-ttl .l2{{display:flex;align-items:flex-end;overflow:hidden;padding:4px 2px 0}}
#ss-widget .ss-ttl b{{display:inline-block;font-weight:inherit}}
/* SCHOOL: solid teal blocks, laid one by one from below */
#ss-widget .ss-ttl .l1 b{{color:#005656;animation:ssBuild .55s cubic-bezier(.2,1.25,.4,1) calc(.1s + var(--i) * .08s) both}}
/* STYLE: orange outline that fills up like liquid, then drains and refills on a loop */
#ss-widget .ss-ttl .l2{{margin-left:.12em}}
#ss-widget .ss-ttl .l2 b{{color:transparent;-webkit-text-stroke:2px #E46D40;background:linear-gradient(#E46D40,#E46D40) 0 100%/100% 0 no-repeat;-webkit-background-clip:text;background-clip:text;animation:ssBuild .55s cubic-bezier(.2,1.25,.4,1) calc(.75s + var(--i) * .08s) both,ssFill 4.8s ease-in-out calc(1.4s + var(--i) * .12s) infinite}}
#ss-widget .ss-ttl .amp{{display:inline-block;margin:0 .16em .02em 0;font:italic 700 .9em/1 'Playfair Display',Georgia,serif;color:#E46D40;text-transform:none;transform-origin:50% 85%;animation:ssAmpIn .6s cubic-bezier(.2,1.6,.4,1) .6s both,ssSwing 3.2s ease-in-out 1.6s infinite}}
#ss-widget .ss-icon:hover .ss-ttl .l1 b{{color:#E46D40}}
#ss-widget .ss-icon:hover .ss-ttl .l2 b{{-webkit-text-stroke-color:#005656;background-image:linear-gradient(#005656,#005656);background-size:100% 100%}}
#ss-widget .ss-icon:hover .ss-ttl .amp{{color:#005656}}
@keyframes ssBuild{{0%{{opacity:0;transform:translateY(105%)}}100%{{opacity:1;transform:none}}}}
@keyframes ssFill{{0%{{background-size:100% 0}}30%,70%{{background-size:100% 100%}}100%{{background-size:100% 0}}}}
@keyframes ssAmpIn{{0%{{opacity:0;transform:scale(0) rotate(-90deg)}}100%{{opacity:1;transform:none}}}}
@keyframes ssSwing{{0%,100%{{transform:rotate(0)}}25%{{transform:rotate(-12deg)}}50%{{transform:rotate(8deg)}}75%{{transform:rotate(-3deg)}}}}
/* close button */
#ss-widget .ss-x{{display:none}}
#ss-widget .ss-zone[open] .ss-x{{position:absolute;z-index:62;top:24px;left:calc(50% + var(--sw) / 2 - 54px);width:30px;height:30px;display:flex;align-items:center;justify-content:center;border-radius:50%;border:1.5px solid #FAF9F6;background:#E46D40;color:#fff;cursor:pointer;transition:background .25s,color .25s,transform .4s;animation:ssFade .3s ease .35s both}}
#ss-widget .ss-zone[open] .ss-x:hover{{background:#FAF9F6;color:#E46D40;transform:rotate(90deg)}}
#ss-widget .ss-x svg{{width:14px;height:14px}}
/* card */
#ss-widget .ss-card{{position:absolute;z-index:60;top:0;left:50%;width:var(--sw);transform:translateX(-50%);text-align:left;cursor:default;filter:drop-shadow(0 22px 34px rgba(0,40,40,.32))}}
#ss-widget .ss-zone[open] .ss-card{{animation:ssCardIn .55s cubic-bezier(.2,1.15,.4,1) both}}
/* blueprint sheet with cut corners */
#ss-widget .ss-body{{--cut:22px;position:relative;display:grid;grid-template-columns:44% 1fr;gap:36px;padding:44px 44px 44px;color:#EAF3F1;background-color:#005656;
 background-image:linear-gradient(rgba(255,255,255,.045) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.045) 1px,transparent 1px),linear-gradient(rgba(255,255,255,.018) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.018) 1px,transparent 1px),radial-gradient(120% 90% at 20% 0,#0a6e6c,#004848);
 background-size:100px 100px,100px 100px,20px 20px,20px 20px,100% 100%;
 clip-path:polygon(var(--cut) 0,calc(100% - var(--cut)) 0,100% var(--cut),100% calc(100% - var(--cut)),calc(100% - var(--cut)) 100%,var(--cut) 100%,0 calc(100% - var(--cut)),0 var(--cut))}}
/* drawn frame: cream border inset, with a cut-corner outline */
#ss-widget .ss-body::before{{content:'';position:absolute;inset:12px;pointer-events:none;border:1.5px solid rgba(250,249,246,.55);
 clip-path:polygon(14px 0,calc(100% - 14px) 0,100% 14px,100% calc(100% - 14px),calc(100% - 14px) 100%,14px 100%,0 calc(100% - 14px),0 14px)}}
#ss-widget .ss-body::after{{content:'';position:absolute;inset:12px;pointer-events:none;
 background:linear-gradient(45deg,transparent calc(50% - 1px),rgba(250,249,246,.55) 0 calc(50% + .5px),transparent 0) 0 0/14px 14px no-repeat,linear-gradient(-45deg,transparent calc(50% - 1px),rgba(250,249,246,.55) 0 calc(50% + .5px),transparent 0) 100% 0/14px 14px no-repeat,linear-gradient(-45deg,transparent calc(50% - 1px),rgba(250,249,246,.55) 0 calc(50% + .5px),transparent 0) 0 100%/14px 14px no-repeat,linear-gradient(45deg,transparent calc(50% - 1px),rgba(250,249,246,.55) 0 calc(50% + .5px),transparent 0) 100% 100%/14px 14px no-repeat}}
#ss-widget .ss-zone[open] .ss-body::before,#ss-widget .ss-zone[open] .ss-body::after{{animation:ssFrame .9s ease .15s both}}
/* photos */
#ss-widget .ss-photos{{position:relative;min-height:390px}}
#ss-widget .ss-main{{position:absolute;left:8px;top:8px;width:70%;height:80%;overflow:hidden;border:2px solid #FAF9F6;outline:1.5px dashed rgba(250,249,246,.45);outline-offset:6px;background:#0b4a48}}
#ss-widget .ss-photos img{{display:block;width:100%;height:100%;object-fit:cover}}
#ss-widget .ss-scan{{position:absolute;left:0;right:0;top:0;height:30%;background:linear-gradient(rgba(228,109,64,0),rgba(228,109,64,.35) 85%,#E46D40 86% 88%,transparent 0);opacity:0;pointer-events:none}}
#ss-widget .ss-relief{{position:absolute;right:0;bottom:0;width:46%;aspect-ratio:1}}
#ss-widget .ss-relief::before{{content:'';position:absolute;inset:-9px;border-radius:50%;border:1.5px dashed rgba(250,249,246,.65)}}
#ss-widget .ss-rimg{{position:absolute;inset:0;border-radius:50%;overflow:hidden;border:3px solid #E46D40;box-shadow:0 0 0 4px #005656,0 12px 24px rgba(0,0,0,.35);background:#0b4a48}}
#ss-widget .ss-zone[open] .ss-main{{animation:ssRiseImg .7s cubic-bezier(.2,1.1,.4,1) .25s both}}
#ss-widget .ss-zone[open] .ss-main img{{animation:ssPan 9s ease-in-out .9s infinite alternate}}
#ss-widget .ss-zone[open] .ss-scan{{animation:ssScan 1.4s ease-in-out .8s both}}
#ss-widget .ss-zone[open] .ss-relief{{animation:ssZoomIn .6s cubic-bezier(.2,1.4,.4,1) .7s both}}
#ss-widget .ss-zone[open] .ss-relief::before{{animation:ssSpin 24s linear infinite}}
/* copy */
#ss-widget .ss-title{{margin:0 0 12px;font:700 36px/1.1 'Playfair Display',serif;color:#FAF9F6;letter-spacing:0;text-transform:none}}
#ss-widget .ss-title i{{color:#E46D40;font-style:italic}}
#ss-widget .ss-tags{{display:flex;flex-wrap:wrap;gap:6px;margin:0 0 16px}}
#ss-widget .ss-tags span{{padding:4px 10px;border:1px solid rgba(250,249,246,.6);font:600 11px/1.2 'Poppins',sans-serif;letter-spacing:.04em;color:#FAF9F6}}
#ss-widget .ss-tags span:nth-child(2){{border-color:#E46D40;background:#E46D40;color:#fff}}
#ss-widget .ss-copy p{{margin:0 0 12px;font:400 14.5px/1.7 'Poppins',sans-serif;color:#E3EFEC}}
#ss-widget .ss-copy strong{{font-weight:600;color:#FF9A6E}}
#ss-widget .ss-copy strong.t{{color:#fff}}
#ss-widget .ss-zone[open] .ss-title,#ss-widget .ss-zone[open] .ss-tags,#ss-widget .ss-zone[open] .ss-copy p,#ss-widget .ss-zone[open] .ss-cmp{{animation:ssUp .5s ease both}}
#ss-widget .ss-zone[open] .ss-title{{animation-delay:.4s}}#ss-widget .ss-zone[open] .ss-tags{{animation-delay:.5s}}#ss-widget .ss-zone[open] .ss-copy p{{animation-delay:.6s}}#ss-widget .ss-zone[open] .ss-copy p+p{{animation-delay:.75s}}#ss-widget .ss-zone[open] .ss-cmp{{animation-delay:.9s}}
/* comparison */
#ss-widget .ss-cmp{{display:flex;align-items:center;gap:10px;margin-top:6px;padding:10px 14px;border:1.5px dashed rgba(250,249,246,.45);background:rgba(0,0,0,.12)}}
#ss-widget .ss-cmp-it{{flex:1;display:grid;grid-template-columns:40px 1fr;column-gap:10px;align-items:center}}
#ss-widget .ss-cmp-it svg{{grid-row:span 2;width:40px;height:auto}}
#ss-widget .ss-cmp-it.a{{color:#FAF9F6}}#ss-widget .ss-cmp-it.b{{color:#E46D40}}
#ss-widget .ss-cmp-it b{{font:600 12px/1.25 'Poppins',sans-serif;color:#FAF9F6}}
#ss-widget .ss-cmp-it em{{font:italic 700 13px/1.3 'Playfair Display',serif;color:#FF9A6E}}
#ss-widget .ss-cmp-it.b b{{color:#FF9A6E}}#ss-widget .ss-cmp-it.b em{{color:#FAF9F6}}
#ss-widget .ss-vs{{font:italic 700 16px/1 'Playfair Display',serif;color:#E46D40}}
#ss-widget .ss-cmp .sd{{stroke-dasharray:160;stroke-dashoffset:160}}
#ss-widget .ss-zone[open] .ss-cmp .sd{{animation:ssDraw 1s ease 1.2s forwards}}
#ss-widget .ss-zone[open] .ss-cmp .s2{{animation-delay:1.6s}}#ss-widget .ss-zone[open] .ss-cmp .s3{{animation-delay:1.9s}}
#ss-widget .ss-zone[open] .ss-cmp-it.b .sd{{animation-delay:1.8s}}#ss-widget .ss-zone[open] .ss-cmp-it.b .s2{{animation-delay:2.2s}}#ss-widget .ss-zone[open] .ss-cmp-it.b .s3{{animation-delay:2.5s}}
@keyframes ssFrame{{from{{opacity:0;transform:scale(1.03)}}to{{opacity:1;transform:none}}}}
@keyframes ssGrowY{{from{{transform:scaleY(0)}}to{{transform:none}}}}
@keyframes ssScan{{0%{{opacity:1;transform:translateY(-100%)}}90%{{opacity:1}}100%{{opacity:0;transform:translateY(340%)}}}}
@keyframes ssZoomIn{{from{{opacity:0;transform:scale(.3) rotate(-30deg)}}to{{opacity:1;transform:none}}}}
@keyframes ssSpin{{to{{transform:rotate(360deg)}}}}
@keyframes ssDraw{{to{{stroke-dashoffset:0}}}}
@keyframes ssTier{{0%,100%{{fill:transparent}}25%,45%{{fill:rgba(228,109,64,.85)}}}}
@keyframes ssBob{{0%,100%{{transform:translateY(0)}}50%{{transform:translateY(-4px)}}}}
@keyframes ssRise{{from{{opacity:0;transform:translateY(10px)}}to{{opacity:1;transform:none}}}}
@keyframes ssAmp{{0%,100%{{transform:rotate(0) scale(1)}}40%{{transform:rotate(-12deg) scale(1.2)}}60%{{transform:rotate(8deg) scale(1.1)}}}}
@keyframes ssNudge{{0%,100%{{transform:translateX(0)}}50%{{transform:translateX(4px)}}}}
@keyframes ssFade{{from{{opacity:0}}to{{opacity:1}}}}
@keyframes ssPop{{from{{transform:translateX(-50%) scale(0)}}to{{transform:translateX(-50%) scale(1)}}}}
@keyframes ssCardIn{{from{{opacity:0;transform:translateX(-50%) translateY(18px) scale(.96)}}to{{opacity:1;transform:translateX(-50%)}}}}
@keyframes ssRiseImg{{from{{opacity:0;transform:translateY(30px)}}to{{opacity:1;transform:none}}}}
@keyframes ssSlide{{from{{opacity:0;transform:translate(30px,20px) rotate(12deg)}}to{{opacity:1;transform:rotate(3deg)}}}}
@keyframes ssPan{{from{{transform:scale(1.04) translateY(0)}}to{{transform:scale(1.12) translateY(-4%)}}}}
@keyframes ssUp{{from{{opacity:0;transform:translateY(12px)}}to{{opacity:1;transform:none}}}}
@keyframes ssMark{{to{{background-size:100% 2px}}}}
@media (max-width:760px){{
 #ss-widget .ss-body{{--cut:16px;grid-template-columns:1fr;gap:26px;padding:40px 22px 40px}}
 #ss-widget .ss-photos{{min-height:0;height:min(330px,82vw)}}
 #ss-widget .ss-main{{width:64%;height:84%}}
 #ss-widget .ss-relief{{width:42%}}
 #ss-widget .ss-title{{font-size:30px}}
 #ss-widget .ss-ttl{{font-size:40px}}
 #ss-widget .ss-copy p{{font-size:14px;line-height:1.65}}
 #ss-widget .ss-zone[open] .ss-x{{top:20px;left:calc(50% + var(--sw) / 2 - 48px)}}
}}
}}
@media (max-width:420px){{
 #ss-widget .ss-cmp{{flex-direction:column;align-items:stretch;gap:8px}}
 #ss-widget .ss-vs{{text-align:center}}
}}
@media (prefers-reduced-motion:reduce){{#ss-widget *,#ss-widget *::before,#ss-widget *::after{{animation-duration:.01s!important;animation-iteration-count:1!important}}#ss-widget .ss-ttl b,#ss-widget .ss-ttl .amp,</style>'''

os.makedirs(SP, exist_ok=True)
open(os.path.join(SP, 'school-style-elementor.html'), 'w').write(HTML)
print('ok', len(HTML))
