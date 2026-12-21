<?php
// Reklameblokk for JamLab på forsiden av musikkportalen (HomepagePracticeSubscriber leser denne fila).
// Selvstendig: all CSS er prefikset rjp-. JamLab skal presenteres som øvingsverktøy, ikke som komp.
?>
<section class="rjp" aria-labelledby="rjp-title">
<style>
.rjp{box-sizing:border-box;max-width:1180px;margin:clamp(28px,5vw,56px) auto;padding:0 clamp(16px,3vw,24px);font-family:inherit}
.rjp *,.rjp *::before,.rjp *::after{box-sizing:border-box}
.rjp-card{display:grid;grid-template-columns:minmax(0,1.2fr) minmax(280px,.8fr);gap:clamp(22px,4vw,44px);align-items:center;overflow:hidden;border:1px solid rgba(255,59,68,.32);border-radius:20px;padding:clamp(18px,3vw,32px);color:#f4f5f8;background:radial-gradient(560px 320px at 100% 0%,rgba(255,40,52,.22),transparent 64%),linear-gradient(160deg,#16101a,#0d0b10 70%);box-shadow:0 22px 56px rgba(0,0,0,.32)}
.rjp-shot{display:block;border-radius:14px;overflow:hidden;line-height:0}
.rjp-shot img{width:100%;height:auto;display:block}
.rjp-kicker{display:inline-flex;align-items:center;gap:8px;margin:0 0 14px;color:#ffb3b6;font-size:13px;font-weight:900;letter-spacing:.08em;text-transform:uppercase}
.rjp-kicker b{padding:3px 9px;border-radius:999px;background:#ff2a35;color:#fff;letter-spacing:.06em}
.rjp h2{margin:0;color:#fff;font-size:clamp(34px,4.4vw,54px);line-height:1;letter-spacing:-.035em;font-weight:900}
.rjp h2 span{display:block;background:linear-gradient(90deg,#ff5a62,#ffb06a);-webkit-background-clip:text;background-clip:text;color:transparent}
.rjp-copy p{margin:16px 0 0;color:#c9c3c8;font-size:17px;line-height:1.6}
.rjp-copy p strong{color:#fff}
.rjp-points{display:flex;flex-wrap:wrap;gap:8px;margin:18px 0 24px;padding:0;list-style:none}
.rjp-points li{margin:0;padding:6px 11px;border:1px solid rgba(255,255,255,.14);border-radius:999px;background:rgba(255,255,255,.05);color:#e6e1e4;font-size:14px;font-weight:800}
.rjp-points li::before{content:none}
.rjp-actions{display:flex;flex-wrap:wrap;gap:12px}
.rjp-actions a{display:inline-flex;align-items:center;gap:8px;padding:13px 20px;border-radius:999px;font-weight:850;font-size:16px;text-decoration:none;transition:transform .15s ease,background .15s ease}
.rjp-actions a:hover{transform:translateY(-2px)}
.rjp-open{background:#ff2a35;color:#fff!important;box-shadow:0 10px 26px rgba(255,42,53,.35)}
.rjp-open:hover{background:#ff434d}
.rjp-more{border:1px solid rgba(255,255,255,.2);color:#f4f5f8!important;background:rgba(255,255,255,.04)}
@media(max-width:900px){.rjp-card{grid-template-columns:1fr}}
@media(max-width:560px){.rjp-copy p{font-size:16px}.rjp-points li{padding:5px 9px;font-size:13px}}
</style>
  <div class="rjp-card">
    <a class="rjp-shot" href="https://rockeskolen.com/tools/jamlab/" tabindex="-1" aria-hidden="true">
      <img src="https://rockeskolen.com/images/jamlab-promo.jpg" width="1600" height="900" loading="lazy" decoding="async" alt="">
    </a>
    <div class="rjp-copy">
      <p class="rjp-kicker"><b>Nytt</b> Øvingsverktøy</p>
      <h2 id="rjp-title">JamLab <span>øv med bandet</span></h2>
      <p>Velg en låt og øv sammen med trommer, bass og piano. Akkorden du skal ta lyser opp i takt, og du kan bytte toneart når du vil.</p>
      <p><strong>JamLab er laget for øving</strong>, ikke som komp på konsert eller i opptak.</p>
      <ul class="rjp-points">
        <li>Alle tonearter</li><li>Grep og kapo for gitar</li><li>Tre gratislåter</li><li>Spillelister med VIP</li>
      </ul>
      <div class="rjp-actions">
        <a class="rjp-open" href="https://rockeskolen.com/tools/jamlab/">Øv med JamLab <span aria-hidden="true">→</span></a>
        <a class="rjp-more" href="https://portal.rockeskolen.com/verktoy/jamlab">Les mer</a>
      </div>
    </div>
  </div>
</section>
