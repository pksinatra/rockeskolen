<?php
// Reklameblokk for Musikkstudio. Brukes på rockeskolen.com (index.php) og portalen
// (HomepagePracticeSubscriber leser denne fila). Selvstendig: all CSS er prefikset rsp-.
?>
<section class="rsp" aria-labelledby="rsp-title">
<style>
.rsp{box-sizing:border-box;max-width:1180px;margin:clamp(28px,5vw,56px) auto;padding:0 clamp(16px,3vw,24px);font-family:inherit}
.rsp *,.rsp *::before,.rsp *::after{box-sizing:border-box}
.rsp-card{position:relative;display:grid;grid-template-columns:minmax(280px,.85fr) minmax(0,1.15fr);gap:clamp(24px,4vw,48px);align-items:center;overflow:hidden;border:1px solid rgba(255,59,68,.32);border-radius:20px;padding:clamp(26px,4.5vw,52px);color:#f4f5f8;background:radial-gradient(620px 340px at 92% 6%,rgba(255,40,52,.30),transparent 64%),radial-gradient(520px 320px at 0% 100%,rgba(255,110,60,.14),transparent 62%),linear-gradient(160deg,#1a1014,#0d0b10 70%);box-shadow:0 22px 56px rgba(0,0,0,.32)}
.rsp-card::before{content:"";position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.035) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.035) 1px,transparent 1px);background-size:32px 32px;-webkit-mask-image:linear-gradient(90deg,transparent,#000 40%,#000);mask-image:linear-gradient(90deg,transparent,#000 40%,#000);pointer-events:none}
.rsp-copy{position:relative}
.rsp-kicker{display:inline-flex;align-items:center;gap:8px;margin:0 0 14px;color:#ffb3b6;font-size:13px;font-weight:900;letter-spacing:.08em;text-transform:uppercase}
.rsp-kicker b{padding:3px 9px;border-radius:999px;background:#ff2a35;color:#fff;letter-spacing:.06em}
.rsp h2{margin:0;color:#fff;font-size:clamp(36px,5.2vw,62px);line-height:.98;letter-spacing:-.035em;font-weight:900}
.rsp h2 span{display:block;background:linear-gradient(90deg,#ff5a62,#ffb06a);-webkit-background-clip:text;background-clip:text;color:transparent}
.rsp-copy p{margin:18px 0 0;color:#c9c3c8;font-size:18px;line-height:1.6}
.rsp-points{display:flex;flex-wrap:wrap;gap:8px;margin:20px 0 26px;padding:0;list-style:none}
.rsp-points li{margin:0;padding:6px 11px;border:1px solid rgba(255,255,255,.14);border-radius:999px;background:rgba(255,255,255,.05);color:#e6e1e4;font-size:14px;font-weight:800}
.rsp-points li::before{content:none}
.rsp-actions{display:flex;flex-wrap:wrap;gap:12px}
.rsp-actions a{display:inline-flex;align-items:center;gap:8px;padding:13px 20px;border-radius:999px;font-weight:850;font-size:16px;text-decoration:none;transition:transform .15s ease,background .15s ease}
.rsp-actions a:hover{transform:translateY(-2px)}
.rsp-open{background:#ff2a35;color:#fff!important;box-shadow:0 10px 26px rgba(255,42,53,.35)}
.rsp-open:hover{background:#ff434d}
.rsp-more{border:1px solid rgba(255,255,255,.2);color:#f4f5f8!important;background:rgba(255,255,255,.04)}
.rsp-stage{position:relative;--beat:2.4s}
.rsp-win{border:1px solid rgba(255,255,255,.14);border-radius:14px;background:rgba(14,11,15,.9);box-shadow:0 30px 70px rgba(0,0,0,.45),0 0 0 1px rgba(255,59,68,.14);overflow:hidden;transform:perspective(1400px) rotateY(-7deg) rotateX(3deg);transform-origin:left center}
.rsp-bar{display:flex;align-items:center;gap:10px;padding:11px 14px;border-bottom:1px solid rgba(255,255,255,.08);background:rgba(255,255,255,.03)}
.rsp-play{width:30px;height:30px;border-radius:50%;background:#ff2a35;display:grid;place-items:center;box-shadow:0 0 18px rgba(255,42,53,.55)}
.rsp-play::before{content:"";margin-left:3px;border-left:10px solid #fff;border-top:6px solid transparent;border-bottom:6px solid transparent}
.rsp-lcd{font:800 15px/1 ui-monospace,SFMono-Regular,Menlo,monospace;color:#ff4a52;padding:7px 10px;border-radius:7px;background:#000;letter-spacing:.04em}
.rsp-meta{margin-left:auto;color:#a99fa6;font-size:12px;font-weight:800}
.rsp-song{position:relative;display:grid;grid-template-columns:1fr 2fr 1.4fr;gap:3px;padding:10px 14px 4px}
.rsp-song span{height:22px;border-radius:5px;padding:4px 8px;font-size:11px;font-weight:900;color:#140c10}
.rsp-song span:nth-child(1){background:#7bd06a}.rsp-song span:nth-child(2){background:#33c9b4}.rsp-song span:nth-child(3){background:#ff6fa8}
.rsp-head{position:absolute;top:6px;bottom:0;left:14px;width:2px;background:#fff;box-shadow:0 0 10px #fff;animation:rspHead calc(var(--beat)*4) linear infinite}
.rsp-tracks{display:flex;gap:6px;flex-wrap:wrap;padding:8px 14px}
.rsp-tracks span{padding:5px 9px;border-radius:7px;border:1px solid rgba(255,255,255,.1);font-size:11px;font-weight:850;color:#d3ccd1;display:inline-flex;align-items:center;gap:6px}
.rsp-tracks span::before{content:"";width:7px;height:7px;border-radius:50%;background:var(--c)}
.rsp-tracks .on{border-color:#ff3b44;background:rgba(255,59,68,.16);color:#fff}
.rsp-chords{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;padding:6px 14px 14px}
.rsp-chord{position:relative;padding:12px 10px 10px;border-radius:10px;border:1px solid rgba(255,255,255,.1);background:linear-gradient(160deg,rgba(255,255,255,.06),rgba(255,255,255,.02));animation:rspPulse calc(var(--beat)*4) linear infinite}
.rsp-chord:nth-child(2){animation-delay:var(--beat)}.rsp-chord:nth-child(3){animation-delay:calc(var(--beat)*2)}.rsp-chord:nth-child(4){animation-delay:calc(var(--beat)*3)}
.rsp-chord small{display:flex;justify-content:space-between;color:#a99fa6;font-size:10px;font-weight:850}
.rsp-chord small i{font-style:normal;color:var(--f)}
.rsp-chord strong{display:block;margin:8px 0 2px;color:#fff;font-size:clamp(22px,2.4vw,30px);line-height:1}
.rsp-chord strong sup{font-size:.5em;margin-left:1px}
.rsp-chord em{display:block;font-style:normal;font-size:10px;font-weight:850;color:var(--f)}
.rsp-keys{display:flex;height:34px;margin-top:9px;border-radius:4px;overflow:hidden;gap:1px}
.rsp-keys i{flex:1;background:#ecebef;border-radius:0 0 2px 2px}
.rsp-keys i.k{background:var(--f);box-shadow:inset 0 -6px 0 rgba(0,0,0,.18)}
@keyframes rspHead{from{left:14px}to{left:calc(100% - 16px)}}
@keyframes rspPulse{0%,24%{border-color:rgba(255,59,68,.9);box-shadow:0 0 0 1px rgba(255,59,68,.6),0 0 26px rgba(255,59,68,.35);transform:translateY(-2px)}25%,100%{border-color:rgba(255,255,255,.1);box-shadow:none;transform:none}}
@media(prefers-reduced-motion:reduce){.rsp-head,.rsp-chord{animation:none}}
@media(max-width:900px){.rsp-card{grid-template-columns:1fr}.rsp-win{transform:none}}
@media(max-width:560px){.rsp-copy p{font-size:16px}.rsp-points li{padding:5px 9px;font-size:13px}.rsp-chords{grid-template-columns:repeat(2,1fr)}.rsp-keys{height:26px}.rsp-meta{display:none}}
</style>
  <div class="rsp-card">
    <div class="rsp-copy">
      <p class="rsp-kicker"><b>Nytt</b> Rett i nettleseren</p>
      <h2 id="rsp-title">Musikkstudio <span>med akkordmaskin</span></h2>
      <p>Velg akkordene, så følger hele bandet. Trommer, bass og synth spiller med på akkordrekka di, og du bygger låta del for del med intro, vers og refreng.</p>
      <ul class="rsp-points">
        <li>Akkordmaskin</li><li>Trommer, bass og synth</li><li>Deler og arrangement</li><li>Eksport med VIP</li>
      </ul>
      <div class="rsp-actions">
        <a class="rsp-open" href="https://rockeskolen.com/studio/">Åpne Musikkstudio <span aria-hidden="true">→</span></a>
        <a class="rsp-more" href="https://rockeskolen.com/tool.php?slug=musikkstudio">Les mer</a>
      </div>
    </div>
    <div class="rsp-stage" aria-hidden="true">
      <div class="rsp-win">
        <div class="rsp-bar"><span class="rsp-play"></span><span class="rsp-lcd">2.1.1</span><span class="rsp-meta">A-moll · 4/4 · 96 BPM</span></div>
        <div class="rsp-song"><span>Intro</span><span>Vers ×2</span><span>Refreng</span><i class="rsp-head"></i></div>
        <div class="rsp-tracks"><span style="--c:#FF7650">Trommer</span><span style="--c:#FF70A8">Bass</span><span style="--c:#4AAEFF">Synth</span><span class="on" style="--c:#FF3B44">Akkordmaskin</span><span style="--c:#2FC8B0">Sampler</span></div>
        <div class="rsp-chords">
          <div class="rsp-chord" style="--f:#3DD6A8"><small><span>Takt 1</span><i>i7</i></small><strong>Am<sup>7</sup></strong><em>Tonika</em><div class="rsp-keys"><i></i><i></i><i></i><i></i><i class="k"></i><i class="k"></i><i></i><i class="k"></i><i></i><i class="k"></i></div></div>
          <div class="rsp-chord" style="--f:#F2B54A"><small><span>Takt 2</span><i>VImaj7</i></small><strong>F<sup>maj7</sup></strong><em>Subdominant</em><div class="rsp-keys"><i></i><i></i><i></i><i class="k"></i><i></i><i class="k"></i><i></i><i class="k"></i><i></i><i class="k"></i></div></div>
          <div class="rsp-chord" style="--f:#3DD6A8"><small><span>Takt 3</span><i>III</i></small><strong>C</strong><em>Tonika</em><div class="rsp-keys"><i class="k"></i><i></i><i class="k"></i><i></i><i class="k"></i><i></i><i></i><i></i><i></i><i></i></div></div>
          <div class="rsp-chord" style="--f:#FF6B5E"><small><span>Takt 4</span><i>VII</i></small><strong>G</strong><em>Dominant</em><div class="rsp-keys"><i></i><i></i><i></i><i></i><i class="k"></i><i></i><i class="k"></i><i></i><i class="k"></i><i></i></div></div>
        </div>
      </div>
    </div>
  </div>
</section>
