<?php
declare(strict_types=1);
// Rockeskolens Musikkstudio: VIP-status fra verktøyoppsettet, uten felles toppmeny (studioets egen logo lenker til forsiden). Studioet er bare på norsk.
require_once dirname(__DIR__) . '/tools/shared/bootstrap.php';
header('Content-Type: text/html; charset=UTF-8');
header('Content-Language: nb');
?><!doctype html>
<html lang="nb">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="theme-color" content="#07080C">
<title>Rockeskolens Musikkstudio – lag låter i nettleseren</title>
<meta name="description" content="Bygg hele låter av akkorder rett i nettleseren. Rockeskolens Musikkstudio har deler og arrangement, akkordmaskin med forslag, trommemaskin, bass, synth, sampler, opptak og MIDI-eksport. Eksport, opptak, flere prosjekter og egne lydfiler krever VIP.">
<link rel="canonical" href="https://rockeskolen.com/studio/">
<link rel="icon" type="image/png" href="/images/rockeskolen-r-icon.png">
<meta property="og:locale" content="nb_NO">
<meta property="og:site_name" content="Rockeskolen">
<meta property="og:type" content="website">
<meta property="og:title" content="Rockeskolens Musikkstudio – lag låter i nettleseren">
<meta property="og:description" content="Deler, arrangement, akkordmaskin med forslag, trommer, bass, synth og sampler i ett låtstudio, uten installasjon. Eksport, opptak og flere prosjekter med VIP.">
<meta property="og:url" content="https://rockeskolen.com/studio/">
<meta property="og:image" content="https://rockeskolen.com/images/share/musikkstudio-v2.jpg">
<meta property="og:image:secure_url" content="https://rockeskolen.com/images/share/musikkstudio-v2.jpg">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Rockeskolens Musikkstudio med trommemaskinen og spor for trommer, bass, synth, akkordmaskin og sampler">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Rockeskolens Musikkstudio – lag låter i nettleseren">
<meta name="twitter:description" content="Deler, arrangement, akkordmaskin med forslag, trommer, bass, synth og sampler i ett låtstudio, uten installasjon. Eksport, opptak og flere prosjekter med VIP.">
<meta name="twitter:image" content="https://rockeskolen.com/images/share/musikkstudio-v2.jpg">
<meta name="twitter:image:alt" content="Rockeskolens Musikkstudio med trommemaskinen og spor for trommer, bass, synth, akkordmaskin og sampler">
<script type="application/ld+json">{"@context":"https://schema.org","@type":"WebApplication","name":"Rockeskolens Musikkstudio","url":"https://rockeskolen.com/studio/","image":"https://rockeskolen.com/images/share/musikkstudio-v2.jpg","description":"Låtstudio i nettleseren for akkordbasert komponering, med deler og arrangement, akkordmaskin med forslag, trommemaskin, bass, synth, sampler, opptak og MIDI-eksport.","applicationCategory":"MultimediaApplication","operatingSystem":"Alle (nettleser)","inLanguage":"nb","isAccessibleForFree":true,"offers":{"@type":"Offer","price":"0","priceCurrency":"NOK"},"publisher":{"@type":"Organization","name":"Rockeskolen","url":"https://rockeskolen.com/"}}</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap">
<link rel="stylesheet" href="/tools/shared/site.css?v=20261130-1">
<script src="/tools/shared/vip-lock.js?v=20261201-1"></script>
<script>window.CL_IS_LOGGED_IN=<?php echo $isLoggedIn ? 'true' : 'false'; ?>;window.CL_IS_PRO=<?php echo $isPro ? 'true' : 'false'; ?>;window.CL_UPGRADE_URL="/members/upgrade.php";</script>
<style>
html{padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}body{margin:0}
/* Layout: sticky transport bar, track tabs, one editor panel at a time. Hardware-panel feel: slate neutrals, one colour per track. */
:root{
  --bg:#ECEEF3; --panel:#FFFFFF; --panel-2:#F5F6F9; --line:#D7DBE4; --line-2:#BCC2CF;
  --fg:#1A1F2E; --muted:#5B6275; --accent:#2D55E0; --accent-fg:#FFFFFF;
  --cell:#E3E6ED; --cell-alt:#D8DCE5; --key-blk:#2A3040; --key-blk-fg:#C9CFDC;
  --roll-in:#FFFFFF; --roll-out:#EEF0F5; --lcd-bg:#1C2232; --lcd-fg:#9ED2FF; --lcd-dim:#5F7593;
  --mute:#D98A14; --rec:#D93838; --ph:#1A1F2E; --shadow:0 1px 2px rgba(20,28,48,.08),0 4px 14px rgba(20,28,48,.06);
  --t-drums:#E0572F; --t-synth:#1E83CF; --t-chords:#7B50D4; --t-sampler:#0D9480; --t-audio:#C7820F; --t-bass:#C93A78; --t-mix:#2D55E0;
  --f-display:'Space Grotesk',ui-sans-serif,system-ui,sans-serif;
  --f-body:'Inter',ui-sans-serif,system-ui,-apple-system,'Segoe UI',sans-serif;
  --f-mono:'JetBrains Mono',ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;
  --fn-T:#12906E; --fn-S:#B4741A; --fn-D:#D0453A; --fn-X:#6E59C9;
  --p0:#0F8C7E; --p1:#C23B76; --p2:#C27A0E; --p3:#6C4FD0; --p4:#2A6FD6; --p5:#3E8E2F; --p6:#5A6478; --p7:#D25A3C; --t-song:#2D55E0;
}
@media (prefers-color-scheme: dark){ :root:not([data-theme="light"]){
  --bg:#10141C; --panel:#181D28; --panel-2:#1E2431; --line:#2A3141; --line-2:#3B4357;
  --fg:#E6E9F1; --muted:#97A0B4; --accent:#7391FF; --accent-fg:#0B1020;
  --cell:#232A38; --cell-alt:#293142; --key-blk:#0E1219; --key-blk-fg:#8E97AB;
  --roll-in:#1E2431; --roll-out:#171C26; --lcd-bg:#0A0D13; --lcd-fg:#9ED2FF; --lcd-dim:#4C6380;
  --mute:#F0A43A; --rec:#FF5A5A; --ph:#E6E9F1; --shadow:0 1px 2px rgba(0,0,0,.3);
  --t-drums:#FF7650; --t-synth:#4AAEFF; --t-chords:#A88AFF; --t-sampler:#2FC8B0; --t-audio:#F2AF45; --t-bass:#FF70A8; --t-mix:#7391FF;
  --fn-T:#3DD6A8; --fn-S:#F2B54A; --fn-D:#FF6B5E; --fn-X:#B49BFF;
  --p0:#33C9B4; --p1:#FF6FA8; --p2:#F2B54A; --p3:#A88AFF; --p4:#6CA8FF; --p5:#7BD06A; --p6:#9AA4BA; --p7:#FF8A6A; --t-song:#7391FF;
  color-scheme:dark }}
:root[data-theme="dark"]{
  --bg:#10141C; --panel:#181D28; --panel-2:#1E2431; --line:#2A3141; --line-2:#3B4357;
  --fg:#E6E9F1; --muted:#97A0B4; --accent:#7391FF; --accent-fg:#0B1020;
  --cell:#232A38; --cell-alt:#293142; --key-blk:#0E1219; --key-blk-fg:#8E97AB;
  --roll-in:#1E2431; --roll-out:#171C26; --lcd-bg:#0A0D13; --lcd-fg:#9ED2FF; --lcd-dim:#4C6380;
  --mute:#F0A43A; --rec:#FF5A5A; --ph:#E6E9F1; --shadow:0 1px 2px rgba(0,0,0,.3);
  --t-drums:#FF7650; --t-synth:#4AAEFF; --t-chords:#A88AFF; --t-sampler:#2FC8B0; --t-audio:#F2AF45; --t-bass:#FF70A8; --t-mix:#7391FF;
  --fn-T:#3DD6A8; --fn-S:#F2B54A; --fn-D:#FF6B5E; --fn-X:#B49BFF;
  --p0:#33C9B4; --p1:#FF6FA8; --p2:#F2B54A; --p3:#A88AFF; --p4:#6CA8FF; --p5:#7BD06A; --p6:#9AA4BA; --p7:#FF8A6A; --t-song:#7391FF;
  color-scheme:dark }
*{box-sizing:border-box}
[hidden]{display:none!important}
html,body{background:var(--bg)}
body{color:var(--fg);font:14px/1.45 var(--f-body);padding-left:max(16px,env(safe-area-inset-left,0px));padding-right:max(16px,env(safe-area-inset-right,0px));padding-block:0 40px;-webkit-tap-highlight-color:transparent}
body::before{content:"";position:fixed;inset:0 0 auto;height:env(safe-area-inset-top,0px);z-index:10;background:var(--bg)}
button{font:inherit;color:inherit;background:none;border:0;cursor:pointer;padding:0}
select,input{font:inherit;color:inherit}
:focus-visible{outline:2px solid var(--accent);outline-offset:2px}
.app{max-width:1280px;margin:0 auto;display:flex;flex-direction:column;gap:14px}

/* Transport */
.top{position:sticky;top:env(safe-area-inset-top,0px);z-index:6;background:var(--bg);box-shadow:0 0 0 100vmax var(--bg);clip-path:inset(0 -100vmax);padding-block:12px 10px;border-bottom:1px solid var(--line);display:flex;flex-wrap:wrap;align-items:center;gap:10px 14px}
.brand{display:flex;align-items:center;gap:9px;margin-right:auto;min-width:0}
.brand svg{flex:none}
.brand b{font:700 17px var(--f-display);letter-spacing:-.01em;display:block;line-height:1.1}
.brand span{font:500 11px var(--f-mono);color:var(--muted);letter-spacing:.08em;text-transform:uppercase}
.brand b .beta-tag{display:inline-block;margin-left:8px;padding:2px 7px;border-radius:999px;background:var(--accent);color:var(--accent-fg);font:800 10px/1.4 var(--f-body);letter-spacing:.08em;text-transform:uppercase;vertical-align:3px}
.transport{display:flex;flex-wrap:wrap;align-items:center;gap:8px 10px}
.play{width:46px;height:46px;border-radius:50%;background:var(--accent);color:var(--accent-fg);display:grid;place-items:center;box-shadow:var(--shadow);flex:none}
.play[aria-pressed="true"]{background:var(--fg);color:var(--bg)}
.lcd{background:var(--lcd-bg);color:var(--lcd-fg);border-radius:9px;padding:7px 12px;display:flex;align-items:baseline;gap:12px;font-family:var(--f-mono);font-variant-numeric:tabular-nums;min-width:148px}
.lcd-pos{font-size:19px;font-weight:700;letter-spacing:.02em;min-width:6ch}
.lcd-sig{font-size:11px;color:var(--lcd-dim)}
.lcd.count .lcd-pos{color:var(--mute)}
.field{display:flex;align-items:center;height:38px;border:1px solid var(--line);background:var(--panel);border-radius:9px;overflow:hidden}
.field button{width:30px;height:100%;color:var(--muted);font-size:17px}
.field button:hover{color:var(--fg);background:var(--panel-2)}
.field input{width:46px;border:0;background:none;text-align:center;font:700 15px var(--f-mono);font-variant-numeric:tabular-nums;-moz-appearance:textfield}
.field input::-webkit-inner-spin-button{-webkit-appearance:none}
.field small{font:600 10px var(--f-body);letter-spacing:.06em;color:var(--muted);padding-right:4px}
.tsel{display:flex;flex-direction:column;gap:2px}
.tsel span,.ctl-l{font:600 10.5px var(--f-body);letter-spacing:.07em;text-transform:uppercase;color:var(--muted)}
select{height:34px;border-radius:8px;border:1px solid var(--line);background:var(--panel);padding:0 8px;max-width:100%}
.tbtn{height:38px;min-width:38px;border-radius:9px;border:1px solid var(--line);background:var(--panel);display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:0 10px;color:var(--muted)}
.tbtn[aria-pressed="true"]{color:var(--accent-fg);background:var(--accent);border-color:transparent}
.btn{height:36px;padding:0 14px;border-radius:9px;border:1px solid var(--line);background:var(--panel);display:inline-flex;align-items:center;gap:7px;font-weight:500;white-space:nowrap}
.btn:hover{border-color:var(--line-2)}
.btn.primary{background:var(--accent);color:var(--accent-fg);border-color:transparent}
.btn.ghost{background:transparent}
.btn.warn{color:var(--rec)}
.swing{display:flex;flex-direction:column;gap:2px}
.swing input{width:96px;accent-color:var(--accent)}

/* Tabs */
.tabs{display:flex;gap:8px;overflow-x:auto;scrollbar-width:none;padding:2px}
.tabs::-webkit-scrollbar{display:none}
.tab{flex:0 0 auto;display:flex;border:1px solid var(--line);background:var(--panel);border-radius:11px;overflow:hidden}
.tab.active{border-color:var(--tc);box-shadow:inset 0 -3px 0 var(--tc)}
.tab-b{display:flex;flex-direction:column;align-items:flex-start;gap:6px;padding:9px 12px 10px;min-width:112px;text-align:left}
.tab-n{font:600 14px var(--f-display);display:flex;align-items:center;gap:7px}
.tab-n::before{content:"";width:8px;height:8px;border-radius:2px;background:var(--tc)}
.led{width:100%;height:4px;border-radius:2px;background:var(--cell);overflow:hidden}
.led i{display:block;height:100%;width:0;background:var(--tc);transition:width .05s linear}
.ms{width:30px;font:700 11px var(--f-mono);color:var(--muted);border-left:1px solid var(--line)}
.ms:hover{background:var(--panel-2)}
.ms.m[aria-pressed="true"]{background:var(--mute);color:#fff}
.ms.s[aria-pressed="true"]{background:var(--accent);color:var(--accent-fg)}

/* Panel */
.panel{background:var(--panel);border:1px solid var(--line);border-radius:14px;padding:16px;display:flex;flex-direction:column;gap:16px;box-shadow:var(--shadow);min-width:0}
.phead{display:flex;flex-wrap:wrap;gap:10px 18px;justify-content:space-between;align-items:flex-start}
.phead h2{margin:0;font:700 21px var(--f-display);letter-spacing:-.01em;display:flex;align-items:center;gap:9px;text-wrap:balance}
.phead h2::before{content:"";width:12px;height:12px;border-radius:3px;background:var(--tc)}
.phead p{margin:3px 0 0;color:var(--muted);max-width:62ch}
.ctls{display:flex;flex-wrap:wrap;gap:12px 20px;align-items:flex-end}
.ctl{display:grid;grid-template-columns:1fr auto;gap:4px 8px;align-items:center;min-width:0}
.ctl .ctl-l{grid-column:1}
.ctl output{grid-column:2;font:500 11.5px var(--f-mono);font-variant-numeric:tabular-nums;color:var(--fg);text-align:right}
.ctl input[type=range],.ctl select,.ctl .seg{grid-column:1 / -1}
.ctl input[type=range]{width:136px;accent-color:var(--tc,var(--accent));margin:0}
.seg{display:inline-flex;background:var(--cell);border-radius:9px;padding:3px;gap:2px;flex-wrap:wrap}
.seg-b{height:30px;padding:0 10px;border-radius:7px;font-weight:500;font-size:13px;color:var(--muted)}
.seg-b[aria-pressed="true"]{background:var(--panel);color:var(--fg);box-shadow:0 1px 2px rgba(0,0,0,.14)}
.row{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
.sub{font:600 11px var(--f-body);letter-spacing:.07em;text-transform:uppercase;color:var(--muted);margin:0}
.notice{border:1px dashed var(--line-2);border-radius:10px;padding:10px 12px;color:var(--muted);font-size:13px;max-width:70ch}
.notice b{color:var(--fg)}

/* Step grid */
.seq-wrap{overflow-x:auto;padding:2px 2px 8px;margin:0 -2px}
.seq{display:grid;grid-template-columns:var(--lw,118px) repeat(var(--steps),var(--cw));gap:var(--gap,3px);width:max-content}
.seq-bi{grid-column:span 16;font:600 12.5px var(--f-display);padding:5px 8px;border-radius:6px;background:var(--panel-2);border:1px solid var(--line);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-bottom:2px}
.seq-bi small{font:500 11px var(--f-mono);color:var(--muted);margin-left:6px}
.seq-bi.empty{color:var(--muted);font-weight:500}
.seq-bi-l{font:600 10.5px var(--f-body);letter-spacing:.07em;text-transform:uppercase;color:var(--muted);display:flex;align-items:center}
.seq.tiny .cell{border-radius:2px}
.seq-corner,.seq-lbl{position:sticky;left:0;z-index:2;background:var(--panel)}
.seq-lbl{text-align:left;font-size:12.5px;font-weight:500;padding:0 8px 0 2px;height:var(--ch,34px);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:flex;align-items:center;gap:7px}
.seq-lbl::before{content:"";width:6px;height:6px;border-radius:50%;background:var(--tc);opacity:.55;flex:none}
.seq-lbl:hover{color:var(--tc)}
.seq-hd{font:500 10px var(--f-mono);color:var(--muted);height:16px;display:flex;align-items:flex-end;padding-left:2px}
.seq-hd.bar{color:var(--fg);font-weight:700}
.seq-hd.ph{color:var(--tc)}
.cell{height:var(--ch,34px);border-radius:5px;background:var(--cell);transition:background .06s;font:700 11px var(--f-mono);color:var(--fg);overflow:hidden}
.cell.alt{background:var(--cell-alt)}
.cell.bar{box-shadow:calc(var(--gap,3px) * -1) 0 0 0 var(--line-2)}
.cell:hover{filter:brightness(.96)}
.cell.on{background:color-mix(in srgb,var(--tc) 58%,var(--cell))}
.cell.acc{background:var(--tc);color:#fff}
.cell.ph{box-shadow:inset 0 0 0 2px var(--ph)}

/* Piano roll */
.roll-wrap{overflow:auto;max-height:min(560px,68vh);border:1px solid var(--line);border-radius:10px;overscroll-behavior:contain}
.roll{display:grid;grid-template-columns:var(--kw,58px) auto;width:max-content}
.roll-keys{position:sticky;left:0;z-index:3;background:var(--panel);border-right:1px solid var(--line-2)}
.rk{display:block;width:var(--kw,58px);overflow:hidden;white-space:nowrap;height:var(--rh);font:500 10.5px var(--f-mono);text-align:right;padding-right:7px;color:var(--muted);border-bottom:1px solid var(--line)}
.rk.blk{background:var(--key-blk);color:var(--key-blk-fg)}
.rk.ton{color:var(--tc);font-weight:700}
.rk.blk.ton{color:var(--tc)}
.roll-area{position:relative;width:calc(var(--steps) * var(--cw));touch-action:pan-x pan-y;cursor:crosshair}
.roll-area::before{content:"";position:absolute;inset:0;pointer-events:none;z-index:1;
  background-image:linear-gradient(to right,var(--line-2) 1px,transparent 1px),linear-gradient(to right,var(--line-2) 1px,transparent 1px),linear-gradient(to right,var(--line) 1px,transparent 1px);
  background-size:calc(var(--cw) * 16) 100%,calc(var(--cw) * 4) 100%,var(--cw) 100%;opacity:.9}
.rrow{height:var(--rh);border-bottom:1px solid var(--line);background:var(--roll-out)}
.rrow.insc{background:var(--roll-in)}
.notes{position:absolute;inset:0;z-index:2;pointer-events:none}
.note{position:absolute;height:calc(var(--rh) - 3px);margin-top:1px;background:var(--tc);border-radius:4px;box-shadow:inset 0 0 0 1px rgba(0,0,0,.18)}
.roll-ph{position:absolute;top:0;bottom:0;left:0;width:var(--cw);z-index:1;background:color-mix(in srgb,var(--tc) 16%,transparent);pointer-events:none;transform:translateX(-9999px)}

/* Chords */
.cgrid{display:grid;grid-template-columns:repeat(auto-fill,minmax(176px,1fr));gap:10px}
.ccard{border:1px solid var(--line);border-radius:12px;padding:12px;background:var(--panel-2);display:flex;flex-direction:column;gap:7px;min-width:0}
.ccard.ph{border-color:var(--tc);box-shadow:0 0 0 1px var(--tc)}
.cc-top{display:flex;justify-content:space-between;align-items:center}
.cc-bar{font:600 10.5px var(--f-body);letter-spacing:.07em;text-transform:uppercase;color:var(--muted)}
.cc-rn{font:700 14px var(--f-display);color:var(--fnc,var(--tc))}
.cc-sym{font:700 30px/1.1 var(--f-display);letter-spacing:-.01em;text-align:left;color:var(--fg)}
.cc-sym .q{font-size:.58em;font-weight:500;margin-left:1px}
.cc-sym.empty{color:var(--muted)}
.cc-tones{font:500 12px var(--f-mono);color:var(--muted);min-height:1.4em}
.cc-sel{display:grid;grid-template-columns:1fr 1.3fr;gap:6px}
.cc-sel select{height:32px;font-size:13px;width:100%}
.progs{display:flex;flex-wrap:wrap;gap:6px}
.chip{height:32px;padding:0 12px;border-radius:16px;border:1px solid var(--line);background:var(--panel-2);font:600 13px var(--f-display)}
.chip:hover{border-color:var(--tc);color:var(--tc)}
.ccard{cursor:pointer;transition:border-color .15s,box-shadow .15s;border-top:3px solid var(--fnc,var(--line))}
.ccard.sel{background:var(--panel);border-color:var(--tc);border-top-color:var(--fnc,var(--tc));box-shadow:0 0 0 2px color-mix(in srgb,var(--tc) 40%,transparent)}
.ccard:focus-visible{outline:2px solid var(--accent);outline-offset:2px}
.cc-fn{display:flex;align-items:center;gap:6px;font:600 12px var(--f-body);color:var(--fnc,var(--muted));min-height:1.3em}
.cc-fn::before{content:"";flex:none;width:8px;height:8px;border-radius:50%;background:var(--fnc,var(--line-2))}
.mk{display:block;width:100%;height:auto;max-height:42px}
.mk .w{fill:#fff;stroke:var(--line-2);stroke-width:.6}
.mk .b{fill:var(--key-blk)}
.mk .on{fill:var(--fnc,var(--tc))}
.mk .held{fill:var(--panel);stroke:var(--fg);stroke-width:.8}
.mk-empty{height:36px;border-radius:6px;background:var(--cell)}
.brain{border:1px solid var(--line);border-radius:12px;background:var(--panel-2);padding:14px 16px;display:grid;gap:16px}
.brain-h{display:flex;flex-wrap:wrap;justify-content:space-between;gap:10px;align-items:center}
.brain-h h3{margin:0;font:700 17px var(--f-display);display:flex;align-items:baseline;gap:10px}
.brain-bar{font:600 11px var(--f-body);letter-spacing:.07em;text-transform:uppercase;color:var(--tc)}
.brain-act{display:flex;flex-wrap:wrap;gap:8px}
.brain-act .btn[disabled]{opacity:.45;cursor:default}
.brow{display:grid;gap:8px}
.brow-h{display:flex;flex-wrap:wrap;gap:8px 14px;align-items:center;justify-content:space-between}
.brow-h .ctl-l{display:none}
.bchips{display:flex;flex-wrap:wrap;gap:8px}
.bchip{display:flex;flex-wrap:wrap;column-gap:8px;align-items:baseline;text-align:left;padding:7px 12px 8px;border-radius:10px;border:1px solid var(--line);border-left:4px solid var(--fnc,var(--line-2));background:var(--panel);max-width:250px;transition:border-color .12s,transform .12s}
.bchip:hover{border-color:var(--fnc);transform:translateY(-1px)}
.bchip.cur{box-shadow:inset 0 0 0 1px var(--fnc);background:color-mix(in srgb,var(--fnc) 12%,var(--panel))}
.bchip .rn{font:700 12px var(--f-display);color:var(--fnc)}
.bchip b{font:700 17px/1.15 var(--f-display);color:var(--fg)}
.bchip b .q{font-size:.68em;font-weight:500;margin-left:1px}
.bchip small{flex-basis:100%;color:var(--muted);font-size:12px;line-height:1.3;margin-top:2px}
@media (max-width:640px){ .bchips{display:grid;grid-template-columns:repeat(2,minmax(0,1fr))} .bchip{max-width:none} .brain{padding:12px} }
.legend{display:flex;flex-wrap:wrap;gap:6px 16px;font-size:12px;color:var(--muted);border-top:1px solid var(--line);padding-top:10px}
.legend span{display:inline-flex;align-items:center;gap:6px}
.legend span:not(.lg-held)::before{content:"";width:9px;height:9px;border-radius:50%;background:var(--fnc)}

/* Sampler */
.pads{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px;max-width:640px}
.pad{aspect-ratio:1.5;border-radius:11px;background:var(--panel-2);border:1px solid var(--line);display:flex;flex-direction:column;justify-content:space-between;padding:9px 10px;text-align:left;min-width:0;transition:background .12s}
.pad.sel{border-color:var(--tc);box-shadow:0 0 0 1px var(--tc)}
.pad.hit{background:color-mix(in srgb,var(--tc) 34%,var(--panel-2))}
.pad-n{font:600 13.5px var(--f-display);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.pad-k{font:500 10px var(--f-mono);color:var(--muted);display:flex;justify-content:space-between;gap:4px}
.pad.empty .pad-n{color:var(--muted)}

/* Audio */
.recbar{display:flex;flex-wrap:wrap;align-items:center;gap:12px}
.recbtn{width:56px;height:56px;border-radius:50%;border:2px solid var(--rec);display:grid;place-items:center;flex:none}
.recbtn i{width:22px;height:22px;border-radius:50%;background:var(--rec);transition:border-radius .15s,transform .15s}
.recbtn[aria-pressed="true"] i{border-radius:4px;transform:scale(.85)}
.recbtn[aria-pressed="true"]{animation:pulse 1.2s ease-in-out infinite}
@keyframes pulse{50%{box-shadow:0 0 0 6px color-mix(in srgb,var(--rec) 22%,transparent)}}
.recstat{font:600 14px var(--f-display)}
.recstat small{display:block;font:400 12.5px var(--f-body);color:var(--muted)}
.inmeter{width:140px;height:6px;border-radius:3px;background:var(--cell);overflow:hidden}
.inmeter i{display:block;height:100%;width:0;background:var(--rec)}
.takes{display:flex;flex-wrap:wrap;gap:6px;align-items:center}
.take{height:32px;padding:0 12px;border-radius:16px;border:1px solid var(--line);background:var(--panel-2);font:600 13px var(--f-display)}
.take[aria-pressed="true"]{background:var(--tc);border-color:var(--tc);color:#fff}
.recstat.armed{color:var(--mute)}
.recstat.live{color:var(--rec)}
.lat{font:500 12.5px var(--f-mono);color:var(--muted)}
.lat b{color:var(--fg)}
.wave{position:relative;border:1px solid var(--line);border-radius:10px;background:var(--panel-2);height:130px;overflow:hidden}
.wave canvas{display:block;width:100%;height:100%}
.wave .wph{position:absolute;top:0;bottom:0;width:2px;background:var(--ph);left:0;opacity:0}
.wave .wempty{position:absolute;inset:0;display:grid;place-items:center;color:var(--muted);font-size:13px;text-align:center;padding:12px}

/* Mixer */
.mixer{display:grid;grid-template-columns:repeat(auto-fill,minmax(196px,1fr));gap:10px}
.strip{border:1px solid var(--line);border-radius:12px;padding:12px;background:var(--panel-2);display:flex;flex-direction:column;gap:11px;min-width:0}
.strip-h{display:flex;align-items:center;justify-content:space-between;gap:8px}
.strip-h b{font:600 15px var(--f-display);display:flex;align-items:center;gap:7px}
.strip-h b::before{content:"";width:9px;height:9px;border-radius:2px;background:var(--tc)}
.strip .ctl input[type=range]{width:100%}
.strip .ms{border:1px solid var(--line);border-radius:6px;height:26px}
.smeter{height:6px;border-radius:3px;background:var(--cell);overflow:hidden}
.smeter i{display:block;height:100%;width:0;background:var(--tc)}
.eq{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px}
.eq .ctl input[type=range]{width:100%}
.strip.master{border-color:var(--line-2)}

/* Modal + toast */
.modal{position:fixed;inset:0;z-index:30;background:rgba(10,14,22,.5);display:grid;place-items:center;padding:16px}
.mcard{background:var(--panel);border:1px solid var(--line);border-radius:16px;width:100%;max-width:540px;max-height:88vh;overflow:auto;padding:20px;display:flex;flex-direction:column;gap:14px}
.mcard h2{margin:0;font:700 20px var(--f-display)}
.xlist{display:grid;gap:8px}
.vip-lock{font:700 10.5px var(--f-mono);letter-spacing:.04em;color:var(--bg);background:var(--accent);border-radius:5px;padding:2px 6px;margin-left:8px;vertical-align:2px}
.xbtn{display:grid;grid-template-columns:auto 1fr;gap:2px 12px;text-align:left;border:1px solid var(--line);border-radius:11px;padding:11px 13px;background:var(--panel-2)}
.xbtn:hover{border-color:var(--accent)}
.xbtn b{font:600 14.5px var(--f-display)}
.xbtn span{grid-column:2;color:var(--muted);font-size:12.5px}
.xbtn .ext{grid-row:1 / span 2;font:700 11px var(--f-mono);background:var(--cell);border-radius:6px;padding:6px 7px;align-self:center;min-width:46px;text-align:center}
.toast{position:fixed;left:50%;bottom:calc(18px + env(safe-area-inset-bottom,0px));transform:translateX(-50%);z-index:40;background:var(--fg);color:var(--bg);padding:10px 16px;border-radius:10px;font-weight:500;max-width:calc(100% - 32px);box-shadow:var(--shadow)}
.foot{color:var(--muted);font-size:12px;display:flex;flex-wrap:wrap;gap:6px 16px}
.foot kbd{font:600 11px var(--f-mono);border:1px solid var(--line-2);border-radius:4px;padding:0 4px}
/* ---------- Song: parts, arrangement, lyrics (v2) ---------- */
.tbtn:disabled{opacity:.4;cursor:default}
.lcd-sig{display:flex;flex-direction:column;line-height:1.15}
.lcd-part{color:var(--lcd-fg);opacity:.75;font-size:10.5px;max-width:13ch;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.field small{white-space:nowrap}
.song-strip{display:flex;flex-direction:column;gap:9px;min-width:0}
.ss-row{display:flex;flex-wrap:wrap;align-items:flex-end;gap:10px 16px;min-width:0}
.ss-mode{display:flex;flex-direction:column;gap:3px}
.pchips{display:flex;flex-wrap:wrap;gap:6px;align-items:center;flex:1 1 280px;min-width:0}
.pchip{height:34px;padding:0 12px 0 10px;border-radius:17px;border:1px solid var(--line);background:var(--panel);display:inline-flex;align-items:center;gap:7px;font:600 13.5px var(--f-display);white-space:nowrap}
.pchip::before{content:"";width:9px;height:9px;border-radius:50%;background:var(--pc)}
.pchip.cur{border-color:var(--pc);box-shadow:inset 0 0 0 1px var(--pc);background:color-mix(in srgb,var(--pc) 12%,var(--panel))}
.pchip.live::before{animation:blink .5s ease-in-out infinite alternate}
@keyframes blink{to{opacity:.25}}
.pchip-new{height:34px;border-radius:17px;border-style:dashed;color:var(--muted);font-weight:500;max-width:130px}
.ss-set{display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end}
.ss-set select{max-width:190px}
.mini{position:relative;display:flex;gap:3px;height:30px;border-radius:8px;overflow:hidden;background:var(--cell)}
.mb{flex:1 1 0;min-width:22px;background:color-mix(in srgb,var(--pc) 30%,var(--panel));color:var(--fg);font:600 11px var(--f-body);padding:0 6px;display:flex;align-items:center;gap:4px;overflow:hidden;white-space:nowrap;border-top:3px solid var(--pc)}
.mb span{overflow:hidden;text-overflow:ellipsis}
.mb small{font:500 10px var(--f-mono);color:var(--muted)}
.mb.cur{background:color-mix(in srgb,var(--pc) 48%,var(--panel))}
.mb.sel{box-shadow:inset 0 0 0 2px var(--fg)}
.mb.live{background:var(--pc);color:#fff}
.mb.live small{color:#fff}
.mini-ph{position:absolute;top:0;bottom:0;width:2px;background:var(--ph);left:0;opacity:0;pointer-events:none}
.mini-empty{margin:auto;color:var(--muted);font-size:12px}
.ptag{display:inline-flex;align-items:center;gap:6px;font:600 13px var(--f-display);padding:3px 10px;border-radius:12px;background:color-mix(in srgb,var(--pc) 16%,var(--panel-2));color:var(--fg);vertical-align:middle;margin-left:4px}
.ptag::before{content:"";width:8px;height:8px;border-radius:50%;background:var(--pc)}
.phead h2 > span{display:inline-flex;align-items:center;flex-wrap:wrap;gap:4px}
.song-head{display:flex;flex-wrap:wrap;gap:10px 20px;align-items:center}
.title-in{flex:1 1 280px;min-width:0;font:700 24px var(--f-display);letter-spacing:-.01em;border:0;border-bottom:2px solid var(--line);background:transparent;padding:4px 2px;color:var(--fg)}
.title-in:focus{outline:none;border-color:var(--accent)}
.song-meta{display:flex;gap:14px;color:var(--muted);font-size:13px}
.song-meta b{font:700 15px var(--f-mono);color:var(--fg);font-variant-numeric:tabular-nums}
.ssec{display:flex;flex-direction:column;gap:10px;border-top:1px solid var(--line);padding-top:14px}
.ssec-h h3{margin:0;font:700 16px var(--f-display)}
.ssec-h p{margin:2px 0 0;color:var(--muted);font-size:13px;max-width:72ch}
.arr{display:flex;flex-wrap:wrap;gap:8px;align-items:stretch}
.ablk{display:flex;flex-direction:column;width:178px;border:1px solid var(--line);border-left:5px solid var(--pc);border-radius:10px;background:var(--panel-2);overflow:hidden}
.ablk.sel{border-color:var(--pc);box-shadow:0 0 0 1px var(--pc)}
.ablk.live{background:color-mix(in srgb,var(--pc) 18%,var(--panel-2))}
.ablk.drag{opacity:.45}
.ablk.over{box-shadow:-4px 0 0 0 var(--accent)}
.ablk-main{display:flex;flex-direction:column;align-items:flex-start;gap:2px;padding:9px 10px 6px;text-align:left;cursor:grab}
.ablk-n{font:700 14.5px var(--f-display)}
.ablk-m{font-size:12px;color:var(--muted)}
.ablk-m b{color:var(--fg)}
.ablk-c{font:500 11.5px var(--f-mono);color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:100%}
.ablk-ctl{display:flex;align-items:center;gap:1px;padding:2px 4px 4px;border-top:1px solid var(--line)}
.ib{width:26px;height:26px;border-radius:6px;color:var(--muted);font-size:15px;line-height:1}
.ib:hover:not(:disabled){background:var(--cell);color:var(--fg)}
.ib:disabled{opacity:.3;cursor:default}
.ablk-r{font:600 11.5px var(--f-mono);min-width:22px;text-align:center}
.ablk-ctl .ib:last-child{margin-left:auto}
.ablk.add{border-style:dashed;border-left-width:1px;justify-content:center;padding:10px;background:transparent}
.ablk.add select{width:100%}
.parts{display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:10px}
.pcard{border:1px solid var(--line);border-top:4px solid var(--pc);border-radius:12px;background:var(--panel-2);padding:12px;display:flex;flex-direction:column;gap:10px;min-width:0}
.pcard.cur{box-shadow:0 0 0 1px var(--pc)}
.pc-top{display:flex;align-items:center;gap:8px}
.pc-color{width:22px;height:22px;border-radius:50%;background:var(--pc);flex:none;border:2px solid var(--panel)}
.pc-name{flex:1;min-width:0;font:700 16px var(--f-display);border:0;border-bottom:1px solid transparent;background:transparent;padding:2px 0;color:var(--fg)}
.pc-name:hover,.pc-name:focus{border-color:var(--line-2);outline:none}
.pc-used{font-size:11.5px;color:var(--muted);white-space:nowrap}
.pc-chords{font:600 13px var(--f-mono);color:var(--fg);overflow-wrap:anywhere}
.pc-set{display:flex;flex-wrap:wrap;gap:10px}
.pc-set select{max-width:200px}
.pc-act{display:flex;flex-wrap:wrap;gap:6px}
.pc-act .btn{height:32px;padding:0 11px;font-size:13px}
.btn.armed{background:var(--rec);color:#fff;border-color:transparent}
.btn:disabled{opacity:.45;cursor:default}
.btn-sel{height:36px;border-radius:9px}
.sheet{display:grid;gap:10px}
.sblk{border-left:4px solid var(--pc);padding:4px 0 4px 12px;display:grid;gap:6px}
.sblk-h{display:flex;gap:10px;align-items:baseline;font-size:12.5px;color:var(--muted)}
.sblk-h b{font:700 13px var(--f-display);letter-spacing:.05em;text-transform:uppercase;color:var(--fg)}
.sbars{display:grid;grid-template-columns:repeat(var(--n),minmax(0,1fr));border-left:2px solid var(--fg);max-width:640px}
.sbar{display:flex;justify-content:space-around;gap:4px;padding:4px 6px;border-right:2px solid var(--fg);border-bottom:1px solid var(--line);font:700 14px var(--f-display);min-width:0}
.sbar span{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.sblk textarea{width:100%;max-width:640px;border:1px solid var(--line);border-radius:8px;background:var(--panel);padding:8px 10px;font:14px/1.5 var(--f-body);color:var(--fg);resize:vertical}
.sblk textarea:focus{outline:2px solid var(--accent);outline-offset:0}
/* Chord cards with halves */
.ccard{cursor:default}
.ccard.split{grid-column:span 2}
.cc-split{font:600 11px var(--f-body);color:var(--muted);border:1px solid var(--line);border-radius:6px;padding:2px 7px;background:var(--panel)}
.cc-split:hover{color:var(--fg);border-color:var(--line-2)}
.cc-halves{display:grid;grid-template-columns:repeat(auto-fit,minmax(0,1fr));gap:8px}
.chalf{display:flex;flex-direction:column;gap:6px;border-radius:9px;padding:8px;border:1px solid transparent;border-top:3px solid var(--fnc,var(--line));background:var(--panel);cursor:pointer;min-width:0}
.chalf.sel{border-color:var(--tc);border-top-color:var(--fnc,var(--tc));box-shadow:0 0 0 2px color-mix(in srgb,var(--tc) 35%,transparent)}
.chalf.ph{box-shadow:inset 0 0 0 2px var(--ph)}
.chalf:focus-visible{outline:2px solid var(--accent);outline-offset:2px}
.cc-half{font:600 10.5px var(--f-body);letter-spacing:.06em;text-transform:uppercase;color:var(--muted)}
.cc-sym .sl{font-size:.62em;font-weight:500;color:var(--muted)}
.bchip b .sl{font-size:.68em;font-weight:500}
.cc-sel{grid-template-columns:1fr 1.3fr}
.cc-sel select:last-child{grid-column:1 / -1}
/* Piano roll chord tones */
.roll-area::before{background-size:var(--bar) 100%,var(--beat) 100%,var(--cw) 100%}
.roll-box{display:flex;flex-direction:column;gap:6px;min-width:0}
.roll-tools{display:flex;justify-content:flex-end}
.ctones{position:absolute;inset:0;z-index:1;pointer-events:none}
.ctone{position:absolute;height:var(--rh);background:color-mix(in srgb,var(--tc) 13%,transparent);border-top:1px solid color-mix(in srgb,var(--tc) 25%,transparent)}
.ctone.root{background:color-mix(in srgb,var(--tc) 24%,transparent)}
/* Projects */
.plist{display:grid;gap:8px}
.pitem{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:8px 12px;border:1px solid var(--line);border-radius:11px;padding:10px 12px;background:var(--panel-2)}
.pitem.cur{border-color:var(--accent)}
.pi-t{display:flex;flex-direction:column;min-width:0}
.pi-t b{font:600 15px var(--f-display)}
.pi-t span{font-size:12px;color:var(--muted)}
.pi-a{display:flex;gap:6px;align-items:center}
.pi-a .btn{height:32px;padding:0 11px;font-size:13px}
.pi-open{font:600 12px var(--f-body);color:var(--accent);padding:0 6px}
.xwhat{display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end}
@media (max-width:640px){
  .ccard.split{grid-column:auto}
  .ablk{width:calc(50% - 4px)}
  .title-in{font-size:20px}
  .ss-set{width:100%}
  .lcd-part{max-width:9ch}
}
@media (max-width:640px){
  .brand{width:100%}
  .lcd{min-width:0}
  .swing input{width:80px}
  .pads{grid-template-columns:repeat(4,minmax(0,1fr))}
  .pad{aspect-ratio:1.1}
  .ctl input[type=range]{width:118px}
}
@media (prefers-reduced-motion:reduce){*{transition:none!important;animation:none!important}}
</style>
<style id="edition-style">
/* Rockeskolen: dark by default (black with red accents), light when chosen with the theme button. Inter throughout. Overrides the shared theme variables. */
:root:not([data-theme="light"]):not(#rs){
  --bg:#07080C; --panel:#10121A; --panel-2:#161925; --line:#23263A; --line-2:#34384F;
  --fg:#F5F6F8; --muted:#A9ADB8; --accent:#EF2029; --accent-fg:#FFFFFF;
  --cell:#1A1D2A; --cell-alt:#20243A; --key-blk:#05060A; --key-blk-fg:#8E93A3;
  --roll-in:#161925; --roll-out:#0D0F16; --lcd-bg:#000000; --lcd-fg:#FF4A52; --lcd-dim:#8A3A40;
  --mute:#FFB547; --rec:#FF4A52; --ph:#F5F6F8; --shadow:0 1px 2px rgba(0,0,0,.4),0 8px 24px rgba(0,0,0,.28);
  --t-drums:#FF7650; --t-synth:#4AAEFF; --t-chords:#A88AFF; --t-sampler:#2FC8B0; --t-audio:#F2AF45; --t-bass:#FF70A8; --t-mix:#EF2029; --t-song:#EF2029;
  --fn-T:#3DD6A8; --fn-S:#F2B54A; --fn-D:#FF6B5E; --fn-X:#B49BFF;
  --p0:#33C9B4; --p1:#FF6FA8; --p2:#F2B54A; --p3:#A88AFF; --p4:#6CA8FF; --p5:#7BD06A; --p6:#9AA4BA; --p7:#FF8A6A;
  --f-display:'Inter',ui-sans-serif,system-ui,-apple-system,'Segoe UI',sans-serif;
  color-scheme:dark }
:root[data-theme="light"]:not(#rs){
  --bg:#F3F3F5; --panel:#FFFFFF; --panel-2:#F7F7F9; --line:#DEDFE5; --line-2:#C5C7D0;
  --fg:#111218; --muted:#5E6170; --accent:#D9141C; --accent-fg:#FFFFFF;
  --cell:#E6E7EC; --cell-alt:#DCDDE4; --key-blk:#1B1C24; --key-blk-fg:#C9CBD4;
  --roll-in:#FFFFFF; --roll-out:#F0F0F3; --lcd-bg:#0B0B0F; --lcd-fg:#FF4A52; --lcd-dim:#8A3A40;
  --mute:#D98A14; --rec:#D93838; --ph:#111218; --shadow:0 1px 2px rgba(20,20,30,.08),0 4px 14px rgba(20,20,30,.06);
  --t-drums:#E0572F; --t-synth:#1E83CF; --t-chords:#7B50D4; --t-sampler:#0D9480; --t-audio:#C7820F; --t-bass:#C93A78; --t-mix:#D9141C; --t-song:#D9141C;
  --fn-T:#12906E; --fn-S:#B4741A; --fn-D:#D0453A; --fn-X:#6E59C9;
  --p0:#0F8C7E; --p1:#C23B76; --p2:#C27A0E; --p3:#6C4FD0; --p4:#2A6FD6; --p5:#3E8E2F; --p6:#5A6478; --p7:#D25A3C;
  --f-display:'Inter',ui-sans-serif,system-ui,-apple-system,'Segoe UI',sans-serif;
  color-scheme:light }
.brand svg{display:none}
.brand::before{content:"";flex:none;width:28px;height:28px;background:var(--accent);-webkit-mask:url(/images/rockeskolen-r-icon.png) center/contain no-repeat;mask:url(/images/rockeskolen-r-icon.png) center/contain no-repeat}
.brand b{font-weight:800;letter-spacing:-.02em}
:root:not([data-theme="light"]) .mk .w{fill:#E9EAEE}
.btn.primary,.play{box-shadow:0 0 0 1px rgba(239,32,41,.35),0 6px 18px rgba(239,32,41,.22)}
:root[data-theme="light"] .btn.primary,:root[data-theme="light"] .play{box-shadow:0 0 0 1px rgba(217,20,28,.25),0 4px 12px rgba(217,20,28,.16)}
.play[aria-pressed="true"]{background:var(--fg);color:var(--bg)}
a.brand{color:inherit;text-decoration:none}
a.brand:hover b{color:var(--accent)}
</style>
</head>
<body>

<script>try{var t=localStorage.getItem("studio-theme");if(t==="light"||t==="dark")document.documentElement.dataset.theme=t}catch(e){}</script>
<div class="app">
  <header class="top">
    <div class="brand">
      <svg width="30" height="30" viewBox="0 0 30 30" aria-hidden="true"><rect x="3" y="18" width="16" height="6" rx="2" fill="var(--t-chords)"/><rect x="7" y="11" width="16" height="6" rx="2" fill="var(--t-synth)"/><rect x="11" y="4" width="16" height="6" rx="2" fill="var(--t-drums)"/></svg>
      <div><b data-b="name"></b><span data-b="sub"></span></div>
    </div>
    <div class="transport">
      <button id="btnPlay" class="play" aria-pressed="false" data-ta="play"><svg id="icoPlay" width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><path d="M5 3.2v11.6c0 .6.7 1 1.2.7l9-5.8a.8.8 0 0 0 0-1.4l-9-5.8C5.7 2.2 5 2.6 5 3.2z" fill="currentColor"/></svg></button>
      <div class="lcd" id="lcd"><span class="lcd-pos" id="lcdPos">1.1.1</span><span class="lcd-sig"><span id="lcdSig">4/4</span><span id="lcdPart" class="lcd-part"></span></span></div>
      <div class="field" data-tt="tempo"><button id="bpmDown" data-ta="tempoDown">−</button><input id="bpm" type="number" min="40" max="240" inputmode="numeric" data-ta="tempo"><small id="bpmUnit">♩/min</small><button id="bpmUp" data-ta="tempoUp">+</button></div>
      <button id="btnMetro" class="tbtn" aria-pressed="false" data-ta="metronome" data-tt="metronome"><svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><path d="M6.5 2h5l3 14h-11z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M9 12.5L13.5 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></button>
      <label class="tsel"><span data-t="meter"></span><select id="meter"><option value="4/4">4/4</option><option value="3/4">3/4</option><option value="6/8">6/8</option></select></label>
      <label class="tsel"><span data-t="songKey"></span><select id="key"></select></label>
      <label class="swing"><span class="ctl-l"><span data-t="swing"></span> <output id="swingOut">0</output></span><input id="swing" type="range" min="0" max="100" step="1"></label>
      <button id="btnUndo" class="tbtn" data-ta="undo" data-tt="undoTitle" disabled><svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><path d="M7 4L3 8l4 4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.5 8H11a4 4 0 0 1 0 8H8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></button>
      <button id="btnRedo" class="tbtn" data-ta="redo" data-tt="redoTitle" disabled><svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><path d="M11 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.5 8H7a4 4 0 0 0 0 8h3" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></button>
      <button id="btnTheme" class="tbtn" data-ta="toDark" data-tt="toDark"></button>
      <button id="btnReset" class="btn" data-t="resetBtn" data-tt="resetNote"></button>
      <button id="btnWipe" class="btn warn" data-t="wipeBtn" data-tt="wipeNote"></button>
      <button id="btnProjects" class="btn" data-t="projects"></button>
      <button id="btnExport" class="btn primary" data-t="export"></button>
    </div>
  </header>
  <div class="song-strip" id="songStrip"></div>
  <nav class="tabs" id="tabs" data-ta="tracksNav"></nav>
  <main id="editor"></main>
  <div class="foot" data-th="foot"></div>
</div>

<div class="modal" id="modal" hidden role="dialog" aria-modal="true" aria-labelledby="mTitle">
  <div class="mcard">
    <div class="row" style="justify-content:space-between"><h2 id="mTitle" data-t="export"></h2><button class="btn ghost" id="mClose" data-t="close"></button></div>
    <div class="xwhat">
      <div class="ctl"><span class="ctl-l" data-t="xFrom"></span><div class="seg" role="group" data-ta="xWhat"><button type="button" class="seg-b" id="xWhatSong" aria-pressed="true" data-t="xSong"></button><button type="button" class="seg-b" id="xWhatPart" aria-pressed="false" data-t="xPart"></button></div></div>
      <label class="ctl" id="repsWrap" hidden><span class="ctl-l" data-t="xReps"></span><select id="reps"><option value="1">1×</option><option value="2">2×</option><option value="4" selected>4×</option><option value="8">8×</option></select></label>
    </div>
    <div class="xlist">
      <button class="xbtn" id="xMidi"><i class="ext">MIDI</i><b data-t="xMidiB"></b><span data-t="xMidiS"></span></button>
      <button class="xbtn" id="xWav"><i class="ext">WAV</i><b data-t="xWavB"></b><span data-t="xWavS"></span></button>
      <button class="xbtn" id="xSheet"><i class="ext">HTML</i><b data-t="xSheetB"></b><span data-t="xSheetS"></span></button>
      <button class="xbtn" id="xPro"><i class="ext">CHO</i><b data-t="xProB"></b><span data-t="xProS"></span></button>
      <button class="xbtn" id="xSave"><i class="ext">JSON</i><b data-t="xSaveB"></b><span data-t="xSaveS"></span></button>
      <button class="xbtn" id="xOpen"><i class="ext" data-t="xOpenExt"></i><b data-t="xOpenB"></b><span data-t="xOpenS"></span></button>
    </div>
    <p class="notice" id="mNote" hidden></p>
    <input type="file" id="openFile" accept=".json,application/json" hidden>
  </div>
</div>
<div class="modal" id="pmodal" hidden role="dialog" aria-modal="true" aria-labelledby="pTitle">
  <div class="mcard">
    <div class="row" style="justify-content:space-between"><h2 id="pTitle" data-t="projects"></h2><button class="btn ghost" id="pClose" data-t="close"></button></div>
    <div class="row"><button class="btn primary" id="pNew" data-t="pNew"></button><button class="btn" id="pDemo" data-t="pDemo"></button></div>
    <div class="plist" id="plist"></div>
    <p class="notice" data-t="pNote"></p>
  </div>
</div>
<div class="modal" id="vmodal" hidden role="dialog" aria-modal="true" aria-labelledby="vTitle">
  <div class="mcard">
    <div class="row" style="justify-content:space-between"><h2 id="vTitle" data-t="vipTitle"></h2><button class="btn ghost" id="vClose" data-t="close"></button></div>
    <p id="vText"></p>
    <div id="vBox"></div>
    <div class="row" id="vLinks"><a class="btn primary" id="vUpgrade" data-t="vipUpgrade"></a><a class="btn" id="vLogin" data-t="vipLogin"></a></div>
  </div>
</div>
<div class="toast" id="toast" hidden role="status" aria-live="polite"></div>
<input type="file" id="audioFile" accept="audio/*" hidden>

<script>
'use strict';
/* ============================================================
   EDITION: Rockeskolens Musikkstudio (norsk).
   Alt som skiller denne utgaven fra ChordLink Studio ligger her:
   BRAND (navn, lagring, filer) og T (alle synlige tekster).
   Motoren under er felles og skal holdes lik i begge utgavene.
   Nye funksjoner kommer først i ChordLink Studio og porteres hit ved behov.
   ============================================================ */
const BRAND = {
  name:'Rockeskolens Musikkstudio',
  sub:'Låtstudio',
  lang:'nb', locale:'nb-NO',
  lsKey:'rockeskolen-musikkstudio-v1',
  legacyKeys:[],
  dbName:'rockeskolen-musikkstudio',
  filePrefix:'musikkstudio',
  sheetFooter:'Laget i Rockeskolens Musikkstudio – rockeskolen.com/studio',
  defaultTheme:'dark',   // Rockeskolen er mørkt til brukeren velger lys modus
  asciiChords:true,   // Rockeskolen: akkordnavn og tonearter som Bb, F#m og Eb-dur; enkelttoner beholder ♭/♯
  // VIP: satt av PHP (tools/shared/bootstrap.php). Uten den (lokal test uten PHP-oppsett) er alt åpent.
  vip: typeof window.CL_IS_PRO === 'boolean' ? {isPro:window.CL_IS_PRO, loggedIn:!!window.CL_IS_LOGGED_IN,
    upgradeUrl:'/members/upgrade.php?return=' + encodeURIComponent('/studio/'), loginUrl:'/members/login.php?redirect=' + encodeURIComponent('/studio/'),
    // Felles VIP-boks for Rockeskolens verktøy (tools/shared/vip-lock.js) med pris og fordeler, når den finnes
    html:()=>window.RSVipLock ? window.RSVipLock.html({kind:'feature'}) : ''} : null,
};
const T = {
  /* Static page */
  play:'Spill av (mellomrom)', stop:'Stopp (mellomrom)',
  tempo:'Tempo', tempoDown:'Senk tempo', tempoUp:'Øk tempo', perMin:'/min',
  metronome:'Metronom', meter:'Taktart', songKey:'Låtens toneart', swing:'Swing',
  undo:'Angre (⌘Z)', undoTitle:'Angre (⌘Z / Ctrl+Z)', redo:'Gjør om (⇧⌘Z)', redoTitle:'Gjør om (⇧⌘Z / Ctrl+Y)',
  toLight:'Bytt til lys modus', toDark:'Bytt til mørk modus',
  projects:'Prosjekter', export:'Eksporter', tracksNav:'Spor',
  foot:'<span><kbd>Mellomrom</kbd> spill/stopp</span><span><kbd>⌘Z</kbd> angre · <kbd>⇧⌘Z</kbd> gjør om</span><span>Dobbelttrykk på en glidebryter for å nullstille</span><span>Prosjektene lagres automatisk i denne nettleseren</span>',
  close:'Lukk', xFrom:'Lyd og MIDI fra', xWhat:'Hva skal eksporteres', xSong:'Hele låta', xPart:'Delen', xPartNamed:n=>'Delen «' + n + '»', xReps:'Gjentakelser av delen',
  xMidiB:'MIDI-fil', xMidiS:'Trommer (kanal 10, GM), bass, synth, akkordmaskin og sampler som egne spor, med tempo, taktart, toneart, deler som markører og akkordsymboler.',
  xWavB:'Lydfil', xWavS:'Ferdig miks i 44,1 kHz / 16 bit stereo, med effekter og opptak.',
  xSheetB:'Akkordark', xSheetS:'Hele låta med deler, akkorder per takt og tekst. Klar til utskrift.',
  xProB:'ChordPro', xProS:'Akkordark som tekstfil for SongbookPro, OnSong og andre sangbok-apper.',
  xSaveB:'Prosjektfil', xSaveS:'Hele låta: deler, arrangement, tekst, lyder og miks. Opptak og egne lydfiler er ikke med.',
  xOpenExt:'ÅPNE', xOpenB:'Åpne prosjektfil', xOpenS:'Last inn en lagret .json-fil som nytt prosjekt.',
  pNew:'Nytt prosjekt', pDemo:'Åpne eksempelet',
  pNote:'Prosjektene, med opptak og egne lydfiler, lagres i denne nettleseren på denne enheten. Bruk «Prosjektfil» under Eksporter for å flytte et prosjekt til en annen enhet.',

  /* Music terms */
  keyLabel:(tonic, mode) => `${tonic}-${mode}`,   // Rockeskolen: A-moll, Eb-dur
  keyGroups:{dur:'Dur', moll:'Moll'},
  qualMaj:'dur', qualMin:'m (moll)',
  fn:{T:'Tonika', S:'Subdominant', D:'Dominant', X:'Kromatisk'},
  fnLegendX:'Lånt / kromatisk',
  domHarmMinor:'Dominant (harmonisk moll)',
  secDomTo:c=>`Bidominant til ${c}`, tritoneTo:c=>`Tritonus-sub til ${c}`,
  borrowedMinor:'Lånt fra moll', borrowedMajor:'Lånt fra dur', chromatic:'Kromatisk',
  domHome:c=>`Dominant – drar hjem til ${c}`, secDomToward:c=>`Bidominant – drar mot ${c}`,
  flow:{'D>T':'Dominanten løser seg til tonika', 'S>D':'Bygger spenning mot dominanten', 'T>S':'Beveger seg bort fra hjem', 'S>T':'Plagal – myk vei hjem'},
  fifthDown:'Kvintfall – den sterkeste bevegelsen', fifthUp:'Kvint opp', stepUp:'Trinn opp', stepDown:'Trinn ned',
  thirdLeap:'Terssprang – mange felles toner', chromBass:'Kromatisk bass', deceptive:'Skuffende kadens – en overraskende vending',
  shares:n=>`Deler ${n} toner – myk overgang`,
  startHome:'Starter hjemme på tonika', leadsTo:c=>`Leder fint videre til ${c}`,
  borrowMinorDark:'Lånt fra moll – mørkere farge', borrowMajorBright:'Lånt fra dur – lysere farge',
  sameFn:(fn, n)=>`Samme funksjon (${fn.toLowerCase()}), deler ${n} toner`,
  newColor:'Ny farge, samme grunntone',
  borrowMinorDarkShort:'Lånt fra moll – mørkere', borrowMajorBrightShort:'Lånt fra dur – lysere',
  tritoneSub:'Tritonus-substitutt – bassen går kromatisk', tritoneGlide:c=>`Tritonus-sub – glir et halvtrinn ned til ${c}`,
  intervalNames:{2:'sekund',3:'ters',4:'kvart',5:'kvint',6:'sekst',7:'septim',9:'none'},

  /* Names in tables (keyed by id) */
  tracks:{drums:'Trommer', bass:'Bass', synth:'Synth', chords:'Akkordmaskin', sampler:'Sampler', audio:'Opptak'},
  drumRows:{kick:'Basstromme', snare:'Skarptromme', clap:'Håndklapp', rim:'Kantslag', chh:'Hi-hat lukket', ohh:'Hi-hat åpen', tom:'Tom'},
  drumPresets:{pop:'Pop', boom:'Boom bap', house:'Four on the floor', half:'Halvtakt', dembow:'Dembow', shuffle:'Shuffle', sparse:'Enkel (intro)', vals:'Vals', pop3:'Pop 3/4', six:'6/8-ballade', sixrock:'6/8-rock'},
  synthPresets:{bass:'Bass', sub:'Sub', acid:'Acid', pluck:'Pluck', lead:'Lead', supers:'Supersag'},
  bassPresets:{finger:'Fingerbass', picked:'Plekter', synth:'Synthbass', fat:'Fet analog', sub:'Sub', reese:'Reese'},
  bassPatterns:{whole:'Helnoter', rootfifth:'Grunntone – kvint', quarter:'Fjerdedeler', eighth:'Åttedeler', pop:'Pop', off:'Offbeat', vals:'Vals', rf3:'Grunntone – kvint', q3:'Fjerdedeler', six1:'Helnoter', six2:'Grunntone – kvint', six3:'Driv'},
  builtin:{vinyl:'Vinylknitter', riser:'Riser', impact:'Impact', subdrop:'Sub-drop', shaker:'Shaker-loop', zap:'Zap'},
  ownSound:n=>'Egen lyd ' + n,
  chordSounds:{ep:'El-piano', pad:'Pad', strings:'Strykere', organ:'Orgel'},
  chordRhythms:{pad:'Liggende', ballade:'Ballade (brutt anslag)', stabs:'Offbeat-stabs', skank:'Reggae-skank (2 og 4)', charleston:'Charleston', komp:'Pop-komp', quarters:'Fjerdedeler', pump:'Pumpende åttedeler', funk:'Funk-stabs', bossa:'Bossa nova (3-3-4-3-3)', vals:'Vals (2 og 3)', sixeight:'6/8 brutt', sixpulse:'6/8 åttedeler'},
  arps:{arp8:'Opp 1/8', arp16:'Opp 1/16', down16:'Ned 1/16', updown16:'Opp og ned 1/16', alberti:'Alberti 1/16', pedal:'Pedaltone 1/16', trip:'Trioler opp og ned'},
  fills:{'':'Ingen', snare:'Virvel på skarptromme', tom:'Tom-fill', build:'Oppbygging (hele takten)', stop:'Trommepause'},
  delayDivs:{'8':'1/8', '8d':'1/8 punktert', '4':'1/4', '8t':'1/8 triol'},
  partNames:['Intro','Vers','Pre-chorus','Refreng','Bro','Mellomspill','Solo','Outro'],
  defPart:'Vers', partFallback:'Del',
  demoTitle:'Eksempel i A-moll',

  /* Undo, recording, export */
  undone:'Angret', redone:'Gjort om',
  takeName:n=>'Tagning ' + n,
  takeSaved:(imported, name, part)=>(imported ? 'Importert: ' : 'Lagret ') + name + ' i ' + part,
  calibFail:'Fant ikke klikkene. Bruk høyttalere, ikke hodetelefoner, og prøv igjen i et stille rom.',
  calibDone:ms=>'Forsinkelse målt: ' + ms + ' ms',
  midiSampler:'Sampler (C4 = pad 1)',
  fileProject:'prosjekt', fileSheet:'akkordark',
  noDownload:'Nedlasting er ikke tilgjengelig i denne visningen.',
  saved:n=>'Lagret ' + n,
  saveFailed:code=>'Kunne ikke lagre filen (' + (code || 'ukjent feil') + ').',
  metaKey:k=>`Toneart: ${k}`, metaTempo:b=>`Tempo: ${b} BPM`, metaMeter:m=>`Taktart: ${m}`,
  untitled:'Uten tittel', newKey:k=>`Ny toneart: ${k}`, sheetTitle:'Akkordark',
  popupBlocked:'Nettleseren blokkerte utskriftsvinduet. Last ned akkordarket i stedet.',

  /* UI helpers */
  asSong:k=>`Som låta (${k})`,
  zoom:'Zoom', zoomLevels:['Hele delen','Middels','Detalj'],
  panC:'Senter', panL:'V ', panR:'H ', pct:' %', semi:' halvt.',
  listen:'Lytt', listenTo:l=>'Lytt: ' + l,
  cellAria:(label, bar, step)=>`${label}, takt ${bar}, steg ${step}`,

  /* Song panel */
  songTab:'Låt',
  songDesc:'Bygg låta av deler. Hver del har egne akkorder og mønstre, mens lydene og miksen er felles for hele låta. Velg «Låt» ved Spill for å høre arrangementet fra valgt blokk.',
  titlePh:'Skriv låttittel', titleAria:'Låttittel',
  barsWord:n=>n === 1 ? 'takt' : 'takter', nBars:n=>`${n} ${n === 1 ? 'takt' : 'takter'}`, minWord:' min', partsWord:n=>n === 1 ? ' del' : ' deler',
  addedPart:n=>`«${n}» er lagt til i arrangementet`,
  copiedPart:n=>`Kopi laget: «${n}». Legg den inn i arrangementet der den skal brukes.`,
  deletedPart:n=>`«${n}» er slettet. Trykk Angre for å få den tilbake.`,
  newPart:'Ny del', newPartOpt:'+ Ny del',
  choose:l=>`Velg ${l}`,
  moveLeft:'Flytt til venstre', fewerReps:'Færre repetisjoner', moreReps:'Flere repetisjoner', moveRight:'Flytt til høyre', removeFromArr:'Fjern fra arrangementet',
  addToArr:'Legg til del i arrangementet', addBlock:'+ Legg til blokk',
  arrTitle:'Arrangement', arrDesc:'Trykk på en blokk for å velge den og redigere delen. Dra blokkene, eller bruk pilene, for å endre rekkefølgen.',
  arrEmpty:'Arrangementet er tomt. Legg til en blokk for å bygge låta.',
  partNameAria:'Navn på delen', keyIn:n=>`Toneart i ${n}`,
  del:'Slett', confirmDel:'Bekreft sletting', confirm:'Bekreft',
  changeColor:'Bytt farge', changeColorOf:n=>`Bytt farge på ${n}`,
  usedIn:n=>n ? `${n}× i låta` : 'Ikke i bruk',
  barsLbl:'Takter', key:'Toneart', drumFill:'Trommefill',
  editChords:'Rediger akkorder', duplicate:'Dupliser',
  partsTitle:'Deler', partsDesc:'Gi delene navn, lengde og eventuelt egen toneart. En toneart per del gir modulasjon, for eksempel et halvt trinn opp i siste refreng.',
  lyricsFor:l=>`Tekst til ${l}`, lyricsSame:n=>`Samme tekst som forrige ${n}. Skriv her for å bruke en egen tekst.`, lyricsPh:'Skriv teksten her …',
  dlSheet:'Last ned akkordark', dlPro:'Last ned ChordPro', print:'Skriv ut',
  sheetSecTitle:'Tekst og akkordark', sheetSecDesc:'Skriv teksten til hver blokk. Et tomt felt bruker teksten fra forrige gang samme del ble brukt, slik at et refreng bare trenger å skrives én gang.',

  /* Drums */
  drumTitle:'Trommemaskin ', drumDesc:'Trykk på et felt for et slag, én gang til for aksent, og en tredje gang for å fjerne det. Trykk på et instrumentnavn for å høre lyden.',
  pattern:'Mønster', choosePattern:'Velg mønster …', fillAtEnd:'Fill i slutten av delen', tune:'Stemming', decay:'Klanglengde',
  copyBar1:'Kopier takt 1 til alle', clear:'Tøm',
  fillNoteBar:'erstatter trommene i siste takt av delen.', fillNoteBeat:'erstatter trommene på siste slag av delen.',

  /* Bass */
  bassTitle:'Bass ', bassDesc:'Marker hvilke taktslag bassen skal spille. Trykk én gang for grunntone (1), én gang til for kvint (5), og en tredje gang for å fjerne anslaget. Tonene hentes fra akkordene i delen, og en slash-akkord som C/E gir E i bassen.',
  sound:'Lyd', off:'Av', on:'På', glideTime:'Glidetid',
  noteLen:'Tonelengde', short:'Kort', half:'Halv', toNext:'Til neste anslag',
  register:'Register', regLow:'Lavt (E1–D♯2)', regHigh:'Høyt (E2–D♯3)',
  filter:'Filter', reso:'Resonans',
  noChordsB:'Ingen akkorder i denne delen ennå. ', noChordsT:'Bassen spiller grunntone og kvint av akkordene i Akkordmaskin. ', goChords:'Gå til Akkordmaskin',
  restNoChord:'Pause – ingen akkord', hits:'Anslag', chord:'Akkord',

  /* Synth */
  synthTitle:'Synth ', synthDesc:'Trykk i rutenettet for å legge inn en tone, og trykk på den igjen for å fjerne den. Med mus kan du dra for å gjøre tonen lengre. Fargede felt viser akkordtonene i hver takt, og lys bakgrunn viser skalaen.',
  wave:'Bølgeform', waves:{sine:'Sinus', triangle:'Trekant', sawtooth:'Sag', square:'Firkant', super:'Super'},
  newNoteLen:'Ny tonelengde', lockTo:'Lås tonene til', lockFree:'Fri', lockScale:'Skala', lockChord:'Akkordtoner',
  range:'Område', filterEnv:'Filterkonvolutt', clearNotes:'Tøm toner', pianoRoll:'Pianorull',

  /* Chords */
  playStyle:'Spillemåte', rhythms:'Rytmer', arpeggio:'Arpeggio', playStyleInPart:'Spillemåte i delen',
  bassRoot:'Bass: grunntone', chordTonesGrp:'Akkordtoner', otherBass:'Andre basstoner',
  chordsDesc:(part, key, own)=>`Akkordene gjelder delen «${part}» i ${key}${own ? ' (egen toneart)' : ''}. Trykk på en takt for å velge den. «Del i to» gir to akkorder i samme takt, og basstonen kan velges for slash-akkorder som C/E.`,
  chordsTitle:'Akkordmaskin ', brightness:'Lysstyrke', octave:'Oktav', rootInBass:'Grunntone i bass',
  progsIn:k=>`Progresjoner i ${k}`,
  barN:n=>`Takt ${n}`, oneChord:'Én akkord i takten', twoChords:'To akkorder i takten', merge:'Slå sammen', split:'Del i to',
  selectBar:(n, half)=>`Velg takt ${n}${half === 1 ? ', første halvdel' : half === 2 ? ', andre halvdel' : ''}`,
  halfLbl:i=>i ? '2. halvdel' : '1. halvdel', rest:'Pause',
  rootBar:n=>`Grunntone takt ${n}`, typeBar:n=>`Akkordtype takt ${n}`, bassBar:n=>`Basstone takt ${n}`,
  newProg:p=>'Ny progresjon: ' + p, filled:'Tomme takter er fylt',
  brain:'Akkordhjernen', brainBar:(n, half)=>`Takt ${n}${half === 1 ? ', 1. halvdel' : half === 2 ? ', 2. halvdel' : ''}`,
  fillEmptyTitle:'Fyller tomme takter med akkordene som passer best', fillEmpty:'Fyll tomme takter',
  surpriseTitle:'Lager en ny progresjon som starter på tonika', surprise:'Overrask meg', undoBtn:'Angre',
  chordsIn:k=>`Akkorder i ${k}`, chordType:'Akkordtype', triads:'Treklanger', sevenths:'Firklanger',
  fitsBetween:(a, b)=>`Passer mellom ${a} og ${b}`, fitsAfter:a=>`Passer etter ${a}`, goodStarts:'Gode startakkorder',
  replaceWith:c=>`Bytt ut ${c} med`, heldDot:'Prikk = tonen ligger fra forrige akkord',

  /* Sampler */
  emptySlot:'Tom plass',
  samplerTitle:'Sampler ', samplerDesc:'Åtte pads med innebygde lyder og plass til egne lydfiler. Lydene er felles for hele låta, mens mønsteret hører til delen. «Loop til takt» strekker lyden så den varer nøyaktig én takt.',
  padN:n=>'Pad ' + n, padLoop:'LOOP', padLoad:'LAST INN', selPad:'Valgt pad', pitch:'Tonehøyde', level:'Nivå',
  playback:'Avspilling', oneShot:'Enkeltslag', loopBar:'Loop til takt', loadFile:'Last inn lydfil …', clearPattern:'Tøm mønster',

  /* Recording */
  measuring:'Måler …', measure:'Mål forsinkelse',
  micOff:'Mikrofonen er av', savingTake:'Lagrer tagning …', ready:'Klar til opptak',
  micFirst:'Trykk på opptaksknappen. Første gang spør nettleseren om tilgang til mikrofonen.',
  nextPass:'Opptaket starter ved begynnelsen av neste runde av delen.', afterCount:'Opptaket starter etter én takt inntelling.', rightAway:'Opptaket starter med en gang.',
  countIn:'Inntelling …', waitBar1:'Venter på takt 1 …', pressCancel:'Trykk igjen for å avbryte.',
  recording:(n, part)=>`Tar opp tagning ${n} i ${part}`,
  loopRecOn:'Hver runde blir en ny tagning. Trykk igjen for å stoppe.', loopRecOff:'Stopper etter denne runden. Trykk igjen for å stoppe nå.',
  recTitle:'Opptak ', recDesc:'Spill inn vokal, gitar eller annet sammen med delen. Står avspillingen stille, starter den med inntelling. Spiller den allerede, starter opptaket fra takt 1 i neste runde. Hver runde lagres som en tagning i delen, og den valgte tagningen spilles hver gang delen brukes i låta.',
  record:'Ta opp', inLevel:'Inngangsnivå',
  micBlockedB:'Fikk ikke tilgang til mikrofonen. ', micBlockedT:'Tillat mikrofon for siden i nettleseren og prøv igjen. Du kan også importere en lydfil.',
  countInLbl:'Inntelling', oneBar:'1 takt', recLbl:'Opptak', onePass:'Én runde', passOnPass:'Runde på runde', monitor:'Medlytt',
  takesIn:p=>`Tagninger i ${p}`, noneYet:'Ingen ennå', none:'Ingen', delSelected:'Slett valgt', importFile:'Importer lydfil …',
  noTake:'Ingen tagning valgt i denne delen. Ta opp eller importer en fil.',
  sysLatency:'Forsinkelse i systemet', notMeasured:'Ikke målt (anslått)', measured:' målt', fineTune:'Finjustering',
  latencyNote:'Mål forsinkelsen én gang per enhet. Bruk høyttalere og hold mikrofonen nær dem: appen spiller seks klikk og måler hvor lang tid lyden bruker gjennom systemet. Ta deretter opp med hodetelefoner, så musikken ikke lekker inn i opptaket. Tagningene lagres i nettleseren sammen med prosjektet.',

  /* Mixer */
  mixTitle:'Mikser og effekter', mixDesc:'Nivå, panorering, tre-bånds EQ og send til romklang og ekko for hvert spor. Miksen er felles for hele låta.',
  mute:'Demp', solo:'Solo', pan:'Panorering', eqLow:'Bass', eqMid:'Mellom', eqHigh:'Diskant', reverb:'Romklang', delay:'Ekko',
  master:'Master', masterLevel:'Masternivå', comp:'Kompressor', revLen:'Romklang lengde', delayTime:'Ekkotid', delayFb:'Ekko tilbakekobling', delayTone:'Ekko tone',
  mixerTab:'Mikser',

  /* Shell */
  whatToPlay:'Hva skal spilles', playPart:'Del', playSong:'Låt',
  playPartTitle:'Spill valgt del i loop', playSongTitle:'Spill hele arrangementet fra valgt blokk',
  choosePart:'Velg del', keyInPart:'Toneart i delen', barsInPart:'Takter i delen', barsOpts:n=>n === 1 ? '1 takt' : `${n} takter`,
  playLbl:'Spill', arrangement:'Arrangement', blockTitle:(l, n)=>`${l} – ${n} takter`, arrEmptyShort:'Arrangementet er tomt',
  countInLcd:'Inntelling',
  noIdb:'Denne nettleseren lar ikke appen lagre flere prosjekter (for eksempel i privat modus). Prosjektet du jobber med, lagres likevel. Bruk «Prosjektfil» under Eksporter for å ta vare på det.',
  projDeleted:'Prosjektet er slettet',
  projMeta:(parts, bars, when)=>`${parts} ${parts === 1 ? 'del' : 'deler'} · ${bars} takter · endret ${when}`,
  isOpen:'Åpent', open:'Åpne', opened:t=>'Åpnet ' + (t || 'prosjektet'), openFailed:'Prosjektet kunne ikke åpnes.', copySuffix:' (kopi)', copied:'Kopi laget',
  meterToast:m=>`Taktart ${m}`,
  working:'Jobber …', wentWrong:m=>'Noe gikk galt: ' + m,
  openedAsNew:f=>'Åpnet ' + f + ' som nytt prosjekt', notAProject:'Filen kunne ikke leses som et prosjekt fra Musikkstudio.',
  resetBtn:'Gjenopprett standard',
  resetNote:'Starter studioet slik det er første gang, med eksempellåta og standard lyder, miks og innstillinger. Prosjektene dine blir liggende.',
  resetDone:'Studioet er tilbake i startposisjon. Forrige prosjekt ligger under Prosjekter.',
  wipeBtn:'Slett alt', wipeConfirm:'Bekreft: slett alt',
  wipeNote:'Sletter alle prosjekter, opptak og egne lyder i denne nettleseren.',
  wipeDone:'Alt er slettet. Du har nå et tomt prosjekt.',
  vipTitle:'Krever VIP', vipUpgrade:'Bli VIP', vipLogin:'Logg inn', vipBadge:'VIP',
  vipText:{export:'Eksport til MIDI, WAV og ChordPro krever VIP.', sheet:'Akkordark for utskrift krever VIP.', projects:'Å lagre mer enn ett prosjekt krever VIP.', rec:'Opptak med tagninger krever VIP.', samples:'Egne lydfiler i sampleren krever VIP.', default:'Dette krever VIP.'},
  resetNoteOne:'Erstatter prosjektet ditt med eksempellåta og standardinnstillinger.',
  resetConfirmOne:'Bekreft: erstatt prosjektet', resetReplaced:'Studioet er tilbake i startposisjon.',
  newProjToast:'Nytt prosjekt', demoOpened:'Eksempelet er åpnet som nytt prosjekt',
  loaded:f=>'Lastet inn ' + f, noAudio:'Fant ikke lyd i filen. Prøv WAV, MP3, M4A eller OGG.',
};

// Rockeskolen: ingen toppmeny over studioet, så studiologoen lenker til forsiden.
(()=>{ const b = document.querySelector('.app .brand'); if (!b) return;
  const a = document.createElement('a'); a.href = '/'; a.className = 'brand'; a.title = 'Til forsiden av Rockeskolen';
  while (b.firstChild) a.appendChild(b.firstChild); b.replaceWith(a); })();

/* ============================================================
   SHARED ENGINE — keep identical in ChordLink Studio and Rockeskolens Musikkstudio.
   Texts come from T, names and storage from BRAND (see EDITION above).
   ============================================================ */
/* ============================================================
   MUSIC THEORY — letter-based spelling (B, not H)
   ============================================================ */
const LETTERS = 'CDEFGAB';
const NAT = [0,2,4,5,7,9,11];
const ACC = {'-2':'𝄫','-1':'♭','0':'','1':'♯','2':'𝄪'};
/* Notes are stored with ♭/♯ (𝄫/𝄪). Reading also accepts b, #, x, bb and ## (Bb, F#, Fx). */
function parseNote(n){ const li = LETTERS.indexOf(n[0]); let acc = 0;
  for (const ch of n.slice(1)){ if (ch==='♯' || ch==='#') acc++; else if (ch==='♭' || ch==='b') acc--; else if (ch==='𝄪' || ch==='x') acc+=2; else if (ch==='𝄫') acc-=2; }
  return {li, acc}; }
/* Turns any spelling of a note name into the stored form, or null: 'bb' → B♭, 'F#' → F♯, 'Ebb' → E𝄫 */
function canonNote(n){
  if (typeof n !== 'string') return null; n = n.trim();
  const m = /^([A-Ga-g])((?:♭|♯|𝄫|𝄪|b|#|x)*)$/.exec(n); if (!m) return null;
  let acc = 0; for (const ch of m[2]){ acc += ch === '♯' || ch === '#' ? 1 : ch === '♭' || ch === 'b' ? -1 : ch === '𝄪' || ch === 'x' ? 2 : -2; }
  return acc < -2 || acc > 2 ? null : m[1].toUpperCase() + (ACC[acc] ?? ''); }
/* Chord names and keys: ♭/♯ or Bb/F# (BRAND.asciiChords). Single notes always keep ♭/♯. */
const chordTxt = n => BRAND.asciiChords ? String(n).replace(/𝄫/g, 'bb').replace(/𝄪/g, '##').replace(/♭/g, 'b').replace(/♯/g, '#') : String(n);
function pcOf(n){ const p = parseNote(n); return ((NAT[p.li] + p.acc) % 12 + 12) % 12; }
function spell(root, semis, degree){
  const r = parseNote(root), li = (r.li + degree - 1) % 7, target = (pcOf(root) + semis) % 12;
  let a = ((target - NAT[li]) % 12 + 12) % 12; if (a > 6) a -= 12;
  return LETTERS[li] + (ACC[a] ?? '?'); }
const MODES = {dur:[0,2,4,5,7,9,11], moll:[0,2,3,5,7,8,10]};
function scaleNames(key){ return MODES[key.mode].map((s,i)=>spell(key.tonic, s, i+1)); }
function fifthsOf(n){ const p = parseNote(n); return [0,2,4,-1,1,3,5][p.li] + 7*p.acc; }
function keySig(key){ return fifthsOf(key.tonic) - (key.mode==='moll' ? 3 : 0); }
const KEYS = [
  ...['C','G','D','A','E','B','F♯','D♭','A♭','E♭','B♭','F'].map(t=>({tonic:t, mode:'dur'})),
  ...['A','E','B','F♯','C♯','G♯','D','G','C','F','B♭','E♭'].map(t=>({tonic:t, mode:'moll'}))];
const keyId = k => k.tonic + '|' + k.mode;
const keyLabel = k => T.keyLabel(chordTxt(k.tonic), k.mode);

const QUALS = {
  maj:  {sym:'',     lbl:T.qualMaj,       iv:[[0,1],[4,3],[7,5]],             rn:''},
  m:    {sym:'m',    lbl:T.qualMin,  iv:[[0,1],[3,3],[7,5]],  minor:true, rn:''},
  '7':  {sym:'7',    lbl:'7',         iv:[[0,1],[4,3],[7,5],[10,7]],      rn:'7'},
  maj7: {sym:'maj7', lbl:'maj7',      iv:[[0,1],[4,3],[7,5],[11,7]],      rn:'maj7'},
  m7:   {sym:'m7',   lbl:'m7',        iv:[[0,1],[3,3],[7,5],[10,7]], minor:true, rn:'7'},
  m7b5: {sym:'m7♭5', lbl:'m7♭5',      iv:[[0,1],[3,3],[6,5],[10,7]], minor:true, rn:'ø7'},
  dim:  {sym:'dim',  lbl:'dim',       iv:[[0,1],[3,3],[6,5]],  minor:true, rn:'°'},
  dim7: {sym:'dim7', lbl:'dim7',      iv:[[0,1],[3,3],[6,5],[9,7]],  minor:true, rn:'°7'},
  aug:  {sym:'aug',  lbl:'aug',       iv:[[0,1],[4,3],[8,5]],             rn:'+'},
  sus2: {sym:'sus2', lbl:'sus2',      iv:[[0,1],[2,2],[7,5]],             rn:'sus2'},
  sus4: {sym:'sus4', lbl:'sus4',      iv:[[0,1],[5,4],[7,5]],             rn:'sus4'},
  '6':  {sym:'6',    lbl:'6',         iv:[[0,1],[4,3],[7,5],[9,6]],       rn:'add6'},
  m6:   {sym:'m6',   lbl:'m6',        iv:[[0,1],[3,3],[7,5],[9,6]],  minor:true, rn:'add6'},
  add9: {sym:'add9', lbl:'add9',      iv:[[0,1],[4,3],[7,5],[14,9]],      rn:'add9'},
  '9':  {sym:'9',    lbl:'9',         iv:[[0,1],[4,3],[7,5],[10,7],[14,9]], rn:'9'},
  m9:   {sym:'m9',   lbl:'m9',        iv:[[0,1],[3,3],[7,5],[10,7],[14,9]], minor:true, rn:'9'},
  maj9: {sym:'maj9', lbl:'maj9',      iv:[[0,1],[4,3],[7,5],[11,7],[14,9]], rn:'maj9'},
};
const ROOTS = []; for (const L of LETTERS) for (const a of ['♭','','♯']) if (!['C♭','B♯','E♯','F♭'].includes(L+a)) ROOTS.push(L+a);
function chordTones(ch){ return QUALS[ch.q].iv.map(([s,d])=>spell(ch.root, s, d)); }
function romanOf(ch, key){
  const deg = (parseNote(ch.root).li - parseNote(key.tonic).li + 7) % 7;
  const expect = pcOf(scaleNames(key)[deg]);
  let d = ((pcOf(ch.root) - expect) % 12 + 12) % 12; if (d > 6) d -= 12;
  const acc = chordTxt(d < 0 ? '♭'.repeat(-d) : '♯'.repeat(d));
  let num = ['I','II','III','IV','V','VI','VII'][deg];
  const Q = QUALS[ch.q]; if (Q.minor) num = num.toLowerCase();
  return acc + num + Q.rn; }
const SHARP_N = ['C','C♯','D','D♯','E','F','F♯','G','G♯','A','A♯','B'];
const FLAT_N  = ['C','D♭','D','E♭','E','F','G♭','G','A♭','A','B♭','B'];
function midiName(m, key){
  const sc = scaleNames(key), byPc = {}; sc.forEach(n => byPc[pcOf(n)] = n);
  const pc = m % 12, name = byPc[pc] || (keySig(key) < 0 ? FLAT_N : SHARP_N)[pc];
  const acc = parseNote(name).acc; return name + (Math.floor((m - acc) / 12) - 1); }

/* Voice leading: pick the inversion/octave closest to the previous chord */
function voicingCandidates(ch){
  const rp = pcOf(ch.root), rel = [...new Set(QUALS[ch.q].iv.map(x=>x[0] % 12))], out = [];
  for (let inv = 0; inv < rel.length; inv++){
    const ord = rel.slice(inv).concat(rel.slice(0, inv));
    for (let base = 50; base <= 66; base++){
      if (base % 12 !== (rp + ord[0]) % 12) continue;
      const notes = [base];
      for (let i = 1; i < ord.length; i++){ let m = notes[i-1] + 1; while (m % 12 !== (rp + ord[i]) % 12) m++; notes.push(m); }
      if (notes[notes.length-1] <= 79) out.push(notes);
    }}
  return out; }
const mean = a => a.reduce((s,x)=>s+x,0) / a.length;
function bestVoicing(ch, prev){
  let best = null, bc = Infinity;
  for (const v of voicingCandidates(ch)){
    let c;
    if (!prev) c = Math.abs(mean(v) - 62);
    else { c = Math.abs(mean(v) - mean(prev)) * 0.6 + 0.12 * Math.abs(mean(v) - 62);
      for (const n of v) c += Math.min(...prev.map(p=>Math.abs(p-n))) * 0.5; }
    if (c < bc){ bc = c; best = v; } }
  return best; }
/* Loop-aware voicing: bar 1 is voiced against the last bar, so the loop's wrap-around is smooth too */
function voiceLoop(list, bars){
  const pass = start => { let prev = start; return list.slice(0, bars).map(ch => ch ? (prev = bestVoicing(ch, prev)) : null); };
  const first = pass(null), last = [...first].reverse().find(Boolean) || null;
  return last ? pass(last) : first; }

/* ============================================================
   CHORD BRAIN — harmonic function, next-chord suggestions, substitutions
   ============================================================ */
const DIATONIC = {
  dur: {tri:['maj','m','m','maj','maj','m','dim'], sev:['maj7','m7','m7','maj7','7','m7','m7b5'], fn:['T','S','T','S','D','T','D']},
  moll:{tri:['m','dim','maj','m','m','maj','maj'], sev:['m7','m7b5','maj7','m7','m7','maj7','7'],  fn:['T','S','T','S','D','S','D']}};
const FN_NAME = T.fn;
const chordName = ch => chordTxt(ch.root + QUALS[ch.q].sym + (ch.bass ? '/' + ch.bass : ''));
const chordPcs = ch => [...new Set(QUALS[ch.q].iv.map(([s])=>(pcOf(ch.root) + s) % 12))];
const sameChord = (a, b) => !!a && !!b && pcOf(a.root) === pcOf(b.root) && a.q === b.q;
const isSeventh = ch => QUALS[ch.q].iv.length >= 4;
const isDomQ = q => q === '7' || q === '9';
const parallel = key => ({tonic:key.tonic, mode:key.mode === 'dur' ? 'moll' : 'dur'});
const scalePcs = key => scaleNames(key).map(pcOf);
function respell(name, key){
  const pc = pcOf(name);
  if (/[𝄫𝄪]/.test(name) || ['E♯','B♯','F♭','C♭'].includes(name)) return (keySig(key) < 0 ? FLAT_N : SHARP_N)[pc];
  return name; }
const mk = (root, q, key) => ({root:respell(root, key), q});
function degreeOf(ch, key){
  const deg = (parseNote(ch.root).li - parseNote(key.tonic).li + 7) % 7;
  let off = ((pcOf(ch.root) - pcOf(scaleNames(key)[deg])) % 12 + 12) % 12; if (off > 6) off -= 12;
  return {deg, off}; }
const inKey = (ch, key) => { const sp = scalePcs(key); return chordPcs(ch).every(p=>sp.includes(p)); };
function diatonicChords(key, sev){ const sc = scaleNames(key), D = DIATONIC[key.mode]; return sc.map((r, i)=>({root:r, q:(sev ? D.sev : D.tri)[i]})); }
/* What a chord does in the key (and on the way to the next chord) */
function analyze(ch, key, next){
  if (!ch) return null;
  const {deg, off} = degreeOf(ch, key), D = DIATONIC[key.mode];
  if (off === 0 && inKey(ch, key)) return {fn:D.fn[deg], label:FN_NAME[D.fn[deg]]};
  if (key.mode === 'moll' && deg === 4 && off === 0 && ['maj','7','9','sus4'].includes(ch.q)) return {fn:'D', label:T.domHarmMinor};
  if (next && !sameChord(ch, next)){
    const toNext = (pcOf(ch.root) - pcOf(next.root) + 12) % 12;
    if (toNext === 7 && ['maj','7','9','dim7'].includes(ch.q)) return {fn:'X', label:T.secDomTo(chordName(next))};
    if (toNext === 1 && isDomQ(ch.q)) return {fn:'X', label:T.tritoneTo(chordName(next))}; }
  const par = parallel(key), pd = degreeOf(ch, par);
  if (pd.off === 0 && inKey(ch, par)) return {fn:DIATONIC[par.mode].fn[pd.deg], label:key.mode === 'dur' ? T.borrowedMinor : T.borrowedMajor, borrowed:true};
  return {fn:'X', label:T.chromatic}; }
/* Chords from the parallel key that sound good borrowed (iv, ♭VI, ♭VII in major; IV, V in minor) */
function borrowedChords(key, sev){
  const sc = scaleNames(parallel(key));
  if (key.mode === 'dur') return [mk(sc[3], sev ? 'm7' : 'm', key), mk(sc[5], sev ? 'maj7' : 'maj', key), mk(sc[6], sev ? '7' : 'maj', key)];
  return [mk(scaleNames(key)[4], '7', key), mk(scaleNames(key)[3], sev ? '7' : 'maj', key)]; }
const secDom = (target, key) => mk(spell(target.root, 7, 5), '7', key);
const tritoneOf = (dom, key) => mk(spell(dom.root, 6, 5), '7', key);
/* V7 of the tonic is the key's own dominant, not a secondary one */
const domWhy = (target, key) => pcOf(target.root) === pcOf(key.tonic) ? T.domHome(chordName(target)) : T.secDomToward(chordName(target));

const FLOW = {T:{T:.3, S:1.5, D:1}, S:{T:1, S:.5, D:2}, D:{T:3, S:-1.5, D:.2}, X:{T:.5, S:.5, D:.5}};
const FLOW_WHY = T.flow;
/* Score how well chord b follows chord a; returns {score, why} with the strongest reason */
function motion(a, b, key, next){
  const reasons = [];
  const add = (v, why) => reasons.push([v, why]);
  const iv = (pcOf(b.root) - pcOf(a.root) + 12) % 12;
  if (iv === 5) add(2.5, T.fifthDown);
  else if (iv === 7) add(.8, T.fifthUp);
  else if (iv === 2 || iv === 10) add(1, iv === 2 ? T.stepUp : T.stepDown);
  else if ([3,4,8,9].includes(iv)) add(.9, T.thirdLeap);
  else if (iv === 1 || iv === 11) add(.2, T.chromBass);
  const fa = analyze(a, key, b).fn, fb = analyze(b, key, next).fn, fl = FLOW[fa][fb] ?? 0;
  const deceptive = fa === 'D' && fb === 'T' && pcOf(b.root) !== pcOf(key.tonic);
  const home = pcOf(b.root) === pcOf(key.tonic);
  add(fl, deceptive ? T.deceptive : fa === 'S' && fb === 'T' && !home ? '' : FLOW_WHY[fa + '>' + fb] || '');
  const common = chordPcs(a).filter(p=>chordPcs(b).includes(p)).length;
  add(common * .5, common >= 2 ? T.shares(common) : '');
  const score = reasons.reduce((s, [v])=>s + v, 0);
  const why = reasons.filter(([, w])=>w).sort((x, y)=>y[0] - x[0])[0]?.[1] || '';
  return {score, why}; }
/* Next-chord suggestions for a bar, given the chords around it (the loop wraps) */
function suggestFor(prev, next, cur, key, sev){
  const cands = [...diatonicChords(key, sev).map(c=>({...c, kind:'dia'})), ...borrowedChords(key, sev).map(c=>({...c, kind:'borrow'}))];
  if (next){ const sd = secDom(next, key); cands.push({...sd, kind:'sec'}); }
  const seen = new Set(), out = [];
  for (const c of cands){
    const name = chordName(c); if (seen.has(name) || sameChord(c, cur) || (prev && pcOf(c.root) === pcOf(prev.root)) || (next && pcOf(c.root) === pcOf(next.root))) continue; seen.add(name);
    let score = 0, why = '';
    if (prev){ const m = motion(prev, c, key, next); score += m.score; why = m.why; }
    else { const f = analyze(c, key, next).fn; score += f === 'T' ? 3 : f === 'S' ? 1 : .5; why = f === 'T' ? T.startHome : ''; }
    if (next){ const m2 = motion(c, next, key, null); score += m2.score * .55;
      if (m2.score > 3 && (!prev || m2.score * .55 > score - m2.score * .55)) why = T.leadsTo(chordName(next)); }
    if (c.kind === 'borrow'){ score -= 1.6; why = (key.mode === 'dur' ? T.borrowMinorDark : T.borrowMajorBright); }
    if (c.kind === 'sec'){ score += 1.2; why = domWhy(next, key); }
    out.push({ch:{root:c.root, q:c.q}, score, why}); }
  return out.sort((a, b)=>b.score - a.score).slice(0, 6); }
/* Alternatives for the chord already in a bar */
function substitutesFor(cur, prev, next, key){
  if (!cur) return [];
  const out = [], seen = new Set([chordName(cur)]);
  const push = (ch, why) => { const n = chordName(ch); if (seen.has(n) || !QUALS[ch.q]) return; seen.add(n); out.push({ch, why}); };
  const a = analyze(cur, key, next), sev = isSeventh(cur);
  if (a.fn !== 'X') for (const d of diatonicChords(key, sev)){
    const da = analyze(d, key, next), common = chordPcs(d).filter(p=>chordPcs(cur).includes(p)).length;
    if (da.fn === a.fn && common >= 2) push(d, T.sameFn(FN_NAME[a.fn], common)); }
  const COLORS = {maj:['maj7','add9','sus2','sus4','6'], m:['m7','m9','m6'], '7':['9','sus4'], maj7:['maj9','6','maj'], m7:['m9','m'], m7b5:['dim7'], dim:['dim7','m7b5'], sus4:['7','maj'], sus2:['add9','maj'], '9':['7'], m9:['m7'], maj9:['maj7'], '6':['maj7'], m6:['m7'], add9:['maj','maj9'], dim7:['dim'], aug:['maj']};
  for (const q of COLORS[cur.q] || []) push({root:cur.root, q}, T.newColor);
  const {deg, off} = degreeOf(cur, key);
  if (off === 0){ const par = parallel(key), pc = diatonicChords(par, sev)[deg];
    const bc = mk(pc.root, pc.q, key); if (!inKey(bc, key)) push(bc, key.mode === 'dur' ? T.borrowMinorDarkShort : T.borrowMajorBrightShort); }
  if (isDomQ(cur.q)) push(tritoneOf(cur, key), T.tritoneSub);
  if (next){ const sd = secDom(next, key); push(sd, domWhy(next, key)); push(tritoneOf(sd, key), T.tritoneGlide(chordName(next))); }
  return out.slice(0, 8); }
const pickWeighted = arr => { const w = arr.map((x, i)=>Math.max(.2, x.score) * (i === 0 ? 1.4 : 1)), t = w.reduce((a, b)=>a + b, 0); let r = Math.random()*t;
  for (let i = 0; i < arr.length; i++){ r -= w[i]; if (r <= 0) return arr[i]; } return arr[0]; };

/* ============================================================
   CONSTANTS & STATE
   A song is a list of parts (Intro, Vers, Refreng …) and an arrangement that
   orders them. Sounds, mix and effects are shared; chords and patterns live in
   each part. Grids hold 16 slots per bar (index = bar*16 + step) so changing
   the time signature never shifts what has been entered.
   ============================================================ */
const MAXBARS = 8, SLOTS = 16, MAX = MAXBARS*SLOTS;
const METERS = {
  '4/4':{spb:16, beat:4, half:8, ts:[4,2,24,8], label:'4/4', tempo:'♩'},
  '3/4':{spb:12, beat:4, half:8, ts:[3,2,24,8], label:'3/4', tempo:'♩'},
  '6/8':{spb:12, beat:6, half:6, ts:[6,3,36,8], label:'6/8', tempo:'♩.'}};
const MET = () => METERS[state.meter] || METERS['4/4'];
const spb = () => MET().spb;
const slotOf = pos => Math.floor(pos/spb())*SLOTS + pos % spb();
const posOf = slot => Math.floor(slot/SLOTS)*spb() + slot % SLOTS;
const slotVisible = slot => slot % SLOTS < spb();
const partLen = p => p.bars*spb();
const P = () => state.parts[state.cur] || state.parts[0];
const partById = id => state.parts.find(p=>p.id === id);
const partKey = p => p.key || state.key;
const newId = () => Math.random().toString(36).slice(2, 10);

const TRACKS = [
  {id:'drums', name:'Trommer'}, {id:'bass', name:'Bass'}, {id:'synth', name:'Synth'}, {id:'chords', name:'Akkordmaskin'},
  {id:'sampler', name:'Sampler'}, {id:'audio', name:'Opptak'}];
const DRUM_ROWS = [
  {id:'kick', gm:36}, {id:'snare', gm:38}, {id:'clap', gm:39},
  {id:'rim', gm:37}, {id:'chh', gm:42}, {id:'ohh', gm:46},
  {id:'tom', gm:45}];
const DRUM_PRESETS = {
  pop:   {kick:'X.....x...X.....', snare:'....X.......X...', clap:'............x...', chh:'x.x.x.x.x.x.x...', ohh:'..............x.'},
  boom:  {kick:'X.....x...xx....', snare:'....X.......X...', chh:'X.x.X.x.X.x.X.x.', rim:'...........x....'},
  house: {kick:'X...X...X...X...', clap:'....x.......x...', chh:'x...x...x...x...', ohh:'..x...x...x...x.'},
  half:  {kick:'X.......x.x.....', snare:'........X.......', chh:'x.x.x.x.x.x.x.x.', rim:'..x.......x..x..'},
  dembow:{kick:'X...X...X...X...', snare:'...x..x....x..x.', chh:'x.x.x.x.x.x.x.x.'},
  shuffle:{kick:'X.....x.X.......', snare:'....X.......X...', chh:'x..xx..xx..xx..x', tom:'..............x.'},
  sparse:{kick:'X.......X.......', chh:'x.x.x.x.x.x.x.x.'},
  vals:  {meter:'3/4', kick:'X...........', snare:'....x...x...', chh:'x.x.x.x.x.x.'},
  pop3:  {meter:'3/4', kick:'X.....x.....', snare:'........X...', chh:'x.x.x.x.x.x.', ohh:'..........x.'},
  six:   {meter:'6/8', kick:'X...........', snare:'......X.....', chh:'x.x.x.x.x.x.'},
  sixrock:{meter:'6/8', kick:'X...x.....x.', snare:'......X.....', chh:'x.x.x.x.x.x.', ohh:'..........x.'}};
const presetsFor = (obj) => Object.entries(obj).filter(([, v]) => (v.meter || '4/4') === state.meter);
const SYNTH_PRESETS = {
  bass:  {p:{wave:'sawtooth', cutoff:700,  reso:7,  envAmt:1600, attack:.004, decay:.18, sustain:.45, release:.07, detune:0}},
  sub:   {p:{wave:'sine',     cutoff:2000, reso:.7, envAmt:0,    attack:.006, decay:.2,  sustain:.9,  release:.1,  detune:0}},
  acid:  {p:{wave:'sawtooth', cutoff:380,  reso:16, envAmt:3200, attack:.003, decay:.14, sustain:.12, release:.05, detune:0}},
  pluck: {p:{wave:'sawtooth', cutoff:800,  reso:4,  envAmt:4200, attack:.002, decay:.16, sustain:0,   release:.18, detune:0}},
  lead:  {p:{wave:'square',   cutoff:2200, reso:3,  envAmt:1500, attack:.01,  decay:.3,  sustain:.7,  release:.2,  detune:0}},
  supers:{p:{wave:'super', cutoff:2600, reso:1,  envAmt:1000, attack:.04,  decay:.4,  sustain:.7,  release:.4,  detune:14}}};
const BASS_PRESETS = {
  finger:{midi:33, p:{wave:'triangle', cutoff:1100, reso:.8, envAmt:700,  attack:.004, decay:.4,  sustain:.5,  release:.09, detune:0}},
  picked:{midi:34, p:{wave:'sawtooth', cutoff:1300, reso:2,  envAmt:2600, attack:.002, decay:.2,  sustain:.38, release:.06, detune:0}},
  synth: {midi:38, p:{wave:'sawtooth', cutoff:480,  reso:8,  envAmt:1800, attack:.003, decay:.18, sustain:.45, release:.07, detune:0}},
  fat:   {midi:39, p:{wave:'super',    cutoff:420,  reso:5,  envAmt:1400, attack:.005, decay:.3,  sustain:.6,  release:.1,  detune:8}},
  sub:   {midi:38, p:{wave:'sine',     cutoff:1500, reso:.7, envAmt:0,    attack:.006, decay:.25, sustain:.9,  release:.1,  detune:0}},
  reese: {midi:39, p:{wave:'super',    cutoff:700,  reso:2,  envAmt:300,  attack:.02,  decay:.5,  sustain:.8,  release:.15, detune:22}}};
const BASS_PATTERNS = {
  whole:  {p:'1...............'},
  rootfifth:{p:'1.......5.......'},
  quarter:{p:'1...1...5...1...'},
  eighth: {p:'1.1.1.1.1.1.5.5.'},
  pop:    {p:'1..1..1.5..1..5.'},
  off:    {p:'..1...1...1...1.'},
  vals:   {meter:'3/4', p:'1...........'},
  rf3:    {meter:'3/4', p:'1.......5...'},
  q3:     {meter:'3/4', p:'1...5...5...'},
  six1:   {meter:'6/8', p:'1...........'},
  six2:   {meter:'6/8', p:'1.....5.....'},
  six3:   {meter:'6/8', p:'1.1.1.5.5.5.'}};
function applyBassPattern(p, id){ const pat = BASS_PATTERNS[id].p;
  for (let b = 0; b < MAXBARS; b++) for (let i = 0; i < SLOTS; i++){ const c = pat[i]; p.bass[b*SLOTS+i] = c === '1' ? 1 : c === '5' ? 2 : 0; } }
const BUILTIN = T.builtin;
const DEFAULT_PADS = [
  {src:'vinyl', mode:'bar', pitch:0, db:-6}, {src:'riser', mode:'one', pitch:0, db:-4},
  {src:'impact', mode:'one', pitch:0, db:-2}, {src:'subdrop', mode:'one', pitch:0, db:-3},
  {src:'shaker', mode:'bar', pitch:0, db:-6}, {src:'zap', mode:'one', pitch:0, db:-8},
  {src:'user', name:T.ownSound(1), mode:'one', pitch:0, db:0}, {src:'user', name:T.ownSound(2), mode:'one', pitch:0, db:0}];
const CHORD_SOUNDS = ['ep','pad','strings','organ'].map(k=>[k, T.chordSounds[k]]);
const CHORD_RHYTHMS = {
  pad:       {hits:[[0,16]]},
  ballade:   {hits:[[0,8,.7],[8,8,.6]], roll:.035},
  stabs:     {hits:[[2,1],[6,1],[10,1],[14,1]]},
  skank:     {hits:[[4,1,.75],[12,1,.75]]},
  charleston:{hits:[[0,2,.75],[6,2,.65]]},
  komp:      {hits:[[0,5,.75],[6,3,.6],[10,6,.68]], roll:.012},
  quarters:  {hits:[[0,3,.72],[4,3,.6],[8,3,.66],[12,3,.6]]},
  pump:      {hits:[0,2,4,6,8,10,12,14].map((x,i)=>[x,1.6,i % 2 ? .48 : .72])},
  funk:      {hits:[[0,1,.8],[3,1,.6],[6,1,.7],[8,1,.55],[11,1,.7],[14,1,.6]]},
  bossa:     {hits:[[0,2,.7],[3,2,.6],[6,2,.65],[10,2,.62],[13,2,.6]]},
  vals:      {meter:'3/4', hits:[[4,3,.62],[8,3,.58]]},
  sixeight:  {meter:'6/8', hits:[[0,6,.7],[6,6,.6]], roll:.03},
  sixpulse:  {meter:'6/8', hits:[0,2,4,6,8,10].map((x,i)=>[x,1.6,i % 3 ? .5 : .72])}};
const ARPS = {
  arp8:    {rate:2,   order:'up'},
  arp16:   {rate:1,   order:'up'},
  down16:  {rate:1,   order:'down'},
  updown16:{rate:1,   order:'updown'},
  alberti: {rate:1,   order:'alberti'},
  pedal:   {rate:1,   order:'pedal'},
  trip:    {rate:4/3, order:'updown'}};
const FILLS = T.fills;
const DELAY_DIVS = ['8','8d','4','8t'].map(k=>[k, T.delayDivs[k]]);
const DELAY_STEPS = {'8':2, '8d':3, '4':4, '8t':4/3};
const PART_NAMES = T.partNames;
/* Colour per part name. Knows the Norwegian and English names, so projects from either edition keep their colours. */
const NAME_COLOR = {intro:6, vers:0, verse:0, 'pre-chorus':2, refreng:1, chorus:1, bro:3, bridge:3, mellomspill:4, interlude:4, solo:5, outro:7};
/* Table names from T, keyed by id */
for (const t of TRACKS) t.name = T.tracks[t.id];
for (const r of DRUM_ROWS) r.name = T.drumRows[r.id];
for (const [tbl, names] of [[DRUM_PRESETS, T.drumPresets], [SYNTH_PRESETS, T.synthPresets], [BASS_PRESETS, T.bassPresets], [BASS_PATTERNS, T.bassPatterns], [CHORD_RHYTHMS, T.chordRhythms], [ARPS, T.arps]])
  for (const k of Object.keys(tbl)) tbl[k].name = names[k];

const zeros = () => Array(MAX).fill(0);
const fitGrid = a => Array.from({length:MAX}, (_,i)=>(a||[])[i]|0);
function colorFor(name, used=[]){
  const k = String(name).toLowerCase().replace(/\s*\d+$/, '').trim();
  if (k in NAME_COLOR) return NAME_COLOR[k];
  for (let i = 0; i < 8; i++) if (!used.includes(i)) return i;
  return used.length % 8; }
function uniqueName(base){
  const names = new Set(state.parts.map(p=>p.name));
  if (!names.has(base)) return base;
  const stem = base.replace(/\s*\d+$/, ''); let n = 2; while (names.has(`${stem} ${n}`)) n++; return `${stem} ${n}`; }
function blankPart(name=T.defPart, bars=4, used=[]){ return {
  id:newId(), name, color:colorFor(name, used), bars, key:null, style:'komp', fill:'',
  chords:Array.from({length:MAXBARS}, ()=>[null]),
  drums:Object.fromEntries(DRUM_ROWS.map(r=>[r.id, zeros()])), bass:zeros(), notes:[], pads:Array.from({length:8}, zeros), take:null}; }
function defaultMix(){ return {
  drums:  {db:-3, pan:0,    low:0, mid:0, high:0, rev:.06, del:0,   mute:false, solo:false},
  bass:   {db:-3, pan:0,    low:0, mid:0, high:0, rev:0,   del:0,   mute:false, solo:false},
  synth:  {db:-9, pan:.15,  low:0, mid:0, high:0, rev:.12, del:.22, mute:false, solo:false},
  chords: {db:-7, pan:-.12, low:-2, mid:0, high:0, rev:.28, del:.14, mute:false, solo:false},
  sampler:{db:-6, pan:.1,   low:0, mid:0, high:0, rev:.2,  del:0,   mute:false, solo:false},
  audio:  {db:-3, pan:0,    low:0, mid:0, high:0, rev:.16, del:0,   mute:false, solo:false}}; }
function blankState(){ const p = blankPart(T.defPart); return {
  v:3, id:newId(), title:'', bpm:96, swing:0, meter:'4/4', zoom:1, metronome:false, key:{tonic:'A', mode:'moll'}, view:'song',
  parts:[p], arr:[{id:newId(), part:p.id, reps:1, lyrics:''}], cur:0, play:'part', arrSel:0,
  drums:{kit:{tune:0, decay:1}},
  bass:{preset:'finger', params:{...BASS_PRESETS.finger.p}, len:'half', glide:false, glideTime:.08, octave:0},
  synth:{preset:'pluck', params:{...SYNTH_PRESETS.pluck.p}, view:60, noteLen:2, lock:'free'},
  chords:{sound:'ep', style:'komp', bright:.5, octave:0, bass:false, sev:false},
  sampler:{sel:0, pads:DEFAULT_PADS.map(p=>({...p}))},
  audio:{offsetMs:0, latencyMs:null, countIn:true, loopRec:true, monitor:false},
  mix:defaultMix(),
  fx:{master:-2, comp:true, revSize:2.2, delayDiv:'8d', delayFb:.32, delayTone:3800}}; }
function applyDrumPreset(p, id){
  const pr = DRUM_PRESETS[id], L = (pr.kick || pr.snare || '').length || 16;
  for (const r of DRUM_ROWS){ const pat = pr[r.id] || '.'.repeat(L);
    for (let b = 0; b < MAXBARS; b++) for (let i = 0; i < L; i++){ const c = pat[i]; p.drums[r.id][b*SLOTS+i] = c==='X' ? 2 : c==='x' ? 1 : 0; } } }
function progChords(key, prog){ const sc = scaleNames(key); return prog.map(([deg,q])=>({root:sc[deg-1], q})); }
const PROGS = {
  dur: [[[1,'maj'],[5,'maj'],[6,'m'],[4,'maj']], [[1,'maj'],[6,'m'],[4,'maj'],[5,'maj']], [[2,'m7'],[5,'7'],[1,'maj7'],[1,'maj7']], [[1,'maj7'],[4,'maj7'],[3,'m7'],[6,'m7']]],
  moll:[[[1,'m7'],[6,'maj7'],[3,'maj'],[7,'maj']], [[1,'m'],[4,'m'],[5,'7'],[1,'m']], [[2,'m7b5'],[5,'7'],[1,'m'],[1,'m']], [[1,'m'],[7,'maj'],[6,'maj'],[5,'7']]]};
const setBars = (p, chs) => { for (let b = 0; b < MAXBARS; b++) p.chords[b] = [chs[b % chs.length] ? {...chs[b % chs.length]} : null]; };

/* Demo song in A minor: Intro – Vers ×2 – Refreng – Vers ×2 – Refreng ×2 – Bro – Refreng ×2 */
function exampleState(){
  const s = blankState(), key = s.key;
  const intro = blankPart(PART_NAMES[0], 4, []), vers = blankPart(PART_NAMES[1], 4, []), ref = blankPart(PART_NAMES[3], 4, []);
  // Intro: i7 – VImaj7 – III – VII, pads, sparse drums, whole-note bass
  setBars(intro, progChords(key, PROGS.moll[0])); intro.style = 'pad'; intro.fill = 'snare';
  applyDrumPreset(intro, 'sparse'); applyBassPattern(intro, 'whole'); intro.pads[0][0] = 1; intro.pads[0][16] = 1; intro.pads[0][32] = 1; intro.pads[0][48] = 1; intro.pads[1][48] = 1;
  // Vers: same chords, pop groove with fill. The synth is left empty for the user to fill.
  setBars(vers, progChords(key, PROGS.moll[0])); vers.style = 'komp';
  applyDrumPreset(vers, 'pop'); applyBassPattern(vers, 'pop');
  const g = vers.drums, f = 48;
  for (let i = 12; i < 16; i++){ g.chh[f+i] = 0; g.ohh[f+i] = 0; g.clap[f+i] = 0; }
  g.snare[f+13] = 1; g.snare[f+15] = 2; g.tom[f+14] = 1; g.tom[f+11] = 1;
  // Refreng: VI – III – VII – i, pumping eighths, house groove
  setBars(ref, progChords(key, [[6,'maj'],[3,'maj'],[7,'maj'],[1,'m']])); ref.style = 'pump'; ref.fill = 'build';
  applyDrumPreset(ref, 'house'); applyBassPattern(ref, 'eighth'); ref.pads[2][0] = 1;
  s.parts = [intro, vers, ref]; s.title = T.demoTitle;
  const A = (p, reps=1) => ({id:newId(), part:p.id, reps, lyrics:''});
  s.arr = [A(intro), A(vers, 2), A(ref)];
  s.cur = 1; s.view = 'song';
  return s; }

const validChord = c => { if (!c || !QUALS[c.q]) return null; const root = canonNote(c.root), bass = canonNote(c.bass);
  return root ? {root, q:c.q, ...(bass ? {bass} : {})} : null; };
const validKey = k => { const tonic = k && canonNote(k.tonic), key = tonic && {tonic, mode:k.mode}; return key && KEYS.some(x=>keyId(x) === keyId(key)) ? key : null; };
function normPart(r, used){
  const d = blankPart(r && r.name || T.partFallback, 4, used); if (!r || typeof r !== 'object') return d;
  const p = {...d};
  if (typeof r.id === 'string' && r.id) p.id = r.id;
  if (typeof r.name === 'string' && r.name.trim()) p.name = r.name.slice(0, 40);
  p.color = Number.isInteger(r.color) && r.color >= 0 && r.color < 8 ? r.color : colorFor(p.name, used);
  p.bars = [1,2,4,8].includes(+r.bars) ? +r.bars : 4;
  p.key = validKey(r.key);
  p.style = CHORD_RHYTHMS[r.style] || ARPS[r.style] ? r.style : 'komp';
  p.fill = r.fill in FILLS ? r.fill : '';
  p.take = typeof r.take === 'string' ? r.take : null;
  p.chords = Array.from({length:MAXBARS}, (_, b)=>{ const c = (r.chords || [])[b]; const a = (Array.isArray(c) ? c : [c]).slice(0, 2).map(validChord); return a.length ? a : [null]; });
  p.drums = Object.fromEntries(DRUM_ROWS.map(row=>[row.id, fitGrid((r.drums || {})[row.id])]));
  p.bass = fitGrid(r.bass); p.pads = Array.from({length:8}, (_, i)=>fitGrid((r.pads || [])[i]));
  p.notes = (Array.isArray(r.notes) ? r.notes : []).filter(n=>n && Number.isFinite(+n.step) && Number.isFinite(+n.pitch) && +n.step >= 0 && +n.step < MAX)
    .map(n=>({step:+n.step|0, pitch:Math.max(0, Math.min(127, +n.pitch|0)), len:Math.max(1, +n.len || 1), vel:+n.vel || .8}));
  return p; }
function normalize(raw){
  const d = blankState(); if (!raw || typeof raw !== 'object') return d;
  raw = JSON.parse(JSON.stringify(raw));
  if (!Array.isArray(raw.parts)){
    // Projects from before song parts: one loop becomes the first verse
    raw.parts = [{name:T.defPart, bars:raw.bars, style:raw.chords && raw.chords.style, chords:((raw.chords && raw.chords.list) || []).map(c=>[c]),
      drums:raw.drums && raw.drums.grid, bass:raw.bass && raw.bass.grid, notes:raw.synth && raw.synth.notes, pads:raw.sampler && raw.sampler.grid}];
    raw.arr = null; raw.view = raw.view || 'chords'; }
  const rawParts = raw.parts, rawArr = raw.arr;
  delete raw.parts; delete raw.arr; delete raw.bars;
  for (const [k, sub] of [['drums','grid'],['bass','grid'],['synth','notes'],['chords','list'],['sampler','grid']]) if (raw[k]) delete raw[k][sub];
  const merge = (a, b) => { if (Array.isArray(a)) return Array.isArray(b) ? b : a;
    if (a && typeof a === 'object'){ const o = {...a}; if (b && typeof b === 'object') for (const k of Object.keys(b)) o[k] = k in a ? merge(a[k], b[k]) : b[k]; return o; }
    return b === undefined || b === null && a !== null ? a : b; };
  const s = merge(d, raw);
  const used = [];
  s.parts = rawParts.slice(0, 16).map(r=>{ const p = normPart(r, used); used.push(p.color); return p; });
  if (!s.parts.length) s.parts = [blankPart(T.defPart)];
  const ids = new Set(); s.parts.forEach(p=>{ while (ids.has(p.id)) p.id = newId(); ids.add(p.id); });
  s.arr = Array.isArray(rawArr) ? rawArr.filter(a=>a && ids.has(a.part)).slice(0, 64).map(a=>({id:typeof a.id === 'string' ? a.id : newId(), part:a.part,
    reps:Math.max(1, Math.min(8, a.reps|0 || 1)), lyrics:typeof a.lyrics === 'string' ? a.lyrics.slice(0, 4000) : ''})) : [{id:newId(), part:s.parts[0].id, reps:1, lyrics:''}];
  s.sampler.pads = Array.from({length:8}, (_,i)=>({...DEFAULT_PADS[i], ...(s.sampler.pads[i] || {})}));
  if (!METERS[s.meter]) s.meter = '4/4';
  if (![1,2,3].includes(+s.zoom)) s.zoom = 1; s.zoom = +s.zoom;
  s.key = validKey(s.key) || {tonic:'C', mode:'dur'};
  if (!['free','scale','chord'].includes(s.synth.lock)) s.synth.lock = 'free';
  s.cur = Math.max(0, Math.min(s.parts.length - 1, s.cur|0));
  s.arrSel = Math.max(0, Math.min(Math.max(0, s.arr.length - 1), s.arrSel|0));
  if (!['part','song'].includes(s.play)) s.play = 'part';
  if (!['song','drums','bass','synth','chords','sampler','audio','mixer'].includes(s.view)) s.view = 'song';
  if (typeof s.title !== 'string') s.title = ''; s.title = s.title.slice(0, 80);
  if (typeof s.id !== 'string' || !s.id) s.id = newId();
  s.v = 3;
  return s; }

/* ---------- Storage keys come from BRAND (beta keeps its own projects) ---------- */
const LS_KEY = BRAND.lsKey;
const LEGACY_KEYS = BRAND.legacyKeys;
const lsGet = k => { try { return localStorage.getItem(k); } catch(e){ return null; } };
const lsSet = (k, v) => { try { localStorage.setItem(k, v); } catch(e){} };
let state;
{ let raw = lsGet(LS_KEY);
  if (!raw) for (const k of LEGACY_KEYS){ raw = lsGet(k); if (raw) break; }
  try { state = raw ? normalize(JSON.parse(raw)) : exampleState(); } catch(e){ state = exampleState(); } }

/* ---------- Caches, saving and undo/redo ---------- */
const evCache = new Map();
const UI_KEYS = ['view', 'zoom', 'cur', 'play', 'arrSel'];
function snap(){ const o = {}; for (const k of Object.keys(state)) if (!UI_KEYS.includes(k)) o[k] = state[k]; return JSON.stringify(o); }
const H = {undo:[], redo:[], base:null, timer:null};
function commitHistory(){
  clearTimeout(H.timer); H.timer = null;
  const s = snap(); if (H.base === null){ H.base = s; return; }
  if (s === H.base) return;
  H.undo.push(H.base); if (H.undo.length > 80) H.undo.shift();
  H.redo.length = 0; H.base = s; updateUndoUI(); }
let saveTimer = null;
function saveSoon(){
  clearTimeout(saveTimer); saveTimer = setTimeout(persist, 500);
  clearTimeout(H.timer); H.timer = setTimeout(commitHistory, 450); }
function changed(){ evCache.clear(); commitHistory(); clearTimeout(saveTimer); saveTimer = setTimeout(persist, 400); }
function restoreSnap(json){
  const keep = {view:state.view, zoom:state.zoom, cur:state.cur, play:state.play, arrSel:state.arrSel};
  state = normalize({...JSON.parse(json), ...keep}); evCache.clear(); H.base = snap();
  syncTopbar(); if (S.g) applyMix(S.g); persist(); render(); updateUndoUI(); }
function undo(){ commitHistory(); if (!H.undo.length) return; H.redo.push(H.base); restoreSnap(H.undo.pop()); toast(T.undone); }
function redo(){ commitHistory(); if (!H.redo.length) return; H.undo.push(H.base); restoreSnap(H.redo.pop()); toast(T.redone); }
function resetHistory(){ H.undo.length = 0; H.redo.length = 0; H.base = snap(); updateUndoUI(); }

/* ---------- Chords per part: a bar holds one chord, or two when split ---------- */
function chordSlots(p){
  const out = [], n = spb(), half = MET().half;
  for (let b = 0; b < p.bars; b++){ const cs = p.chords[b];
    if (cs.length > 1){ out.push({b, i:0, ch:cs[0], start:b*n, len:half}); out.push({b, i:1, ch:cs[1], start:b*n + half, len:n - half}); }
    else out.push({b, i:0, ch:cs[0], start:b*n, len:n}); }
  return out; }
function chordAt(p, pos){ const n = spb(), b = Math.floor(pos/n), cs = p.chords[b]; if (!cs) return null;
  return cs.length > 1 && pos % n >= MET().half ? cs[1] : cs[0]; }

/* ============================================================
   BUILT-IN SAMPLES (synthesised, no external files)
   ============================================================ */
const SR = 44100;
function genSamples(){
  const N = s => Math.floor(SR*s), rnd = () => Math.random()*2-1, out = {};
  const norm = d => { let pk = 0; for (const x of d) pk = Math.max(pk, Math.abs(x)); if (pk > 0) for (let i = 0; i < d.length; i++) d[i] *= .9/pk; return d; };
  { const n = N(2.5), d = new Float32Array(n); let lp = 0;
    for (let i = 0; i < n; i++){ lp += .12*(rnd()-lp); d[i] = lp*.06; }
    for (let k = 0; k < 80; k++){ const p = Math.floor(Math.random()*(n-500)), a = Math.random()**2*.6+.05;
      for (let j = 0; j < 400; j++) d[p+j] += rnd()*a*Math.exp(-j/22); }
    out.vinyl = norm(d).map(x=>x*.5); }
  { const n = N(2.4), d = new Float32Array(n); let low = 0, band = 0, ph = 0;
    for (let i = 0; i < n; i++){ const t = i/n, fc = 200*Math.pow(30,t), f = 2*Math.sin(Math.PI*Math.min(fc,SR/6)/SR);
      const hi = rnd()-low-.22*band; band += f*hi; low += f*band; ph += 110*Math.pow(8,t)/SR;
      const env = Math.pow(t,1.7)*(i > n-800 ? (n-i)/800 : 1); d[i] = (band*.5 + ((ph%1)*2-1)*.18)*env; }
    out.riser = norm(d); }
  { const n = N(2), d = new Float32Array(n); let ph = 0, lp = 0;
    for (let i = 0; i < n; i++){ const t = i/SR; ph += (32 + 40*Math.exp(-t/.12))/SR; lp += .08*(rnd()-lp);
      d[i] = Math.sin(2*Math.PI*ph)*Math.exp(-t/.55)*Math.min(1,t/.002) + lp*2.2*Math.exp(-t/.09); }
    out.impact = norm(d); }
  { const n = N(1.6), d = new Float32Array(n); let ph = 0;
    for (let i = 0; i < n; i++){ const t = i/SR; ph += (30 + 80*Math.exp(-t/.25))/SR; d[i] = Math.sin(2*Math.PI*ph)*Math.exp(-t/.7)*Math.min(1,t/.004); }
    out.subdrop = norm(d); }
  { const n = N(.35), d = new Float32Array(n); let ph = 0;
    for (let i = 0; i < n; i++){ const t = i/SR; ph += (80 + 2400*Math.exp(-t/.04))/SR; d[i] = ((ph%1) < .5 ? .6 : -.6)*Math.exp(-t/.09); }
    out.zap = norm(d); }
  { const n = N(2.5), d = new Float32Array(n), step = n/8; let lp = 0;
    for (let k = 0; k < 8; k++){ const st = Math.floor(k*step), a = k%2 ? .45 : .8;
      for (let j = 0; j < N(.12) && st+j < n; j++){ const x = rnd(); lp += .5*(x-lp); const t = j/SR; d[st+j] += (x-lp)*a*Math.min(1,t/.006)*Math.exp(-t/.035); } }
    out.shaker = norm(d); }
  return out; }
const SAMPLE_DATA = genSamples();
const builtinCache = {};
function builtinBuffer(id){
  if (builtinCache[id]) return builtinCache[id];
  const data = SAMPLE_DATA[id]; if (!data) return null;
  let b; try { b = new AudioBuffer({length:data.length, numberOfChannels:1, sampleRate:SR}); } catch(e){ b = S.ctx.createBuffer(1, data.length, SR); }
  b.getChannelData(0).set(data); return builtinCache[id] = b; }


/* ============================================================
   AUDIO ENGINE
   ============================================================ */
const S = {ctx:null, g:null, playing:false, step:0, nextTime:0, timer:null, visQueue:[], cur:null, song:false, liveAi:-1,
           userBuf:[], takes:[], pending:[], input:null, calib:false, rec:null, levels:{}};
const mtof = m => 440*Math.pow(2,(m-69)/12);
const dbToGain = db => db <= -40 ? 0 : Math.pow(10, db/20);
/* One step is a sixteenth. Tempo counts quarters in 4/4 and 3/4, dotted quarters in 6/8. */
const stepDur = () => 60/state.bpm/(state.meter === '6/8' ? 6 : 4);
const swingOff = st => (st % 2 === 1) ? state.swing/100 * stepDur()/3 : 0;
const delaySec = () => DELAY_STEPS[state.fx.delayDiv] * stepDur();
const noiseCache = new WeakMap();
function noiseBuf(ctx){ if (!noiseCache.has(ctx)){ const b = ctx.createBuffer(1, ctx.sampleRate*2, ctx.sampleRate), d = b.getChannelData(0);
  for (let i = 0; i < d.length; i++) d[i] = Math.random()*2-1; noiseCache.set(ctx, b); } return noiseCache.get(ctx); }
function makeIR(ctx, sec){
  const len = Math.floor(ctx.sampleRate*sec), b = ctx.createBuffer(2, len, ctx.sampleRate), pre = Math.floor(ctx.sampleRate*.012);
  for (let c = 0; c < 2; c++){ const d = b.getChannelData(c); for (let i = pre; i < len; i++) d[i] = (Math.random()*2-1)*Math.pow(1-i/len, 3.4)*.6; }
  return b; }
function buildGraph(ctx, live){
  const g = {ctx, live, ch:{}, padSrc:{}, sources:new Set(), lastOhh:null};
  g.out = ctx.createGain(); g.out.connect(ctx.destination);
  g.master = ctx.createGain();
  g.comp = ctx.createDynamicsCompressor(); g.comp.threshold.value = -14; g.comp.knee.value = 8; g.comp.ratio.value = 3; g.comp.attack.value = .006; g.comp.release.value = .2;
  g.compIn = ctx.createGain(); g.dryIn = ctx.createGain();
  g.master.connect(g.compIn); g.compIn.connect(g.comp); g.comp.connect(g.out);
  g.master.connect(g.dryIn); g.dryIn.connect(g.out);
  g.revIn = ctx.createGain(); g.conv = ctx.createConvolver(); g.conv.buffer = makeIR(ctx, state.fx.revSize); g.irSize = state.fx.revSize;
  g.revIn.connect(g.conv); g.conv.connect(g.master);
  g.delIn = ctx.createGain(); g.delay = ctx.createDelay(4); g.delTone = ctx.createBiquadFilter(); g.delTone.type = 'lowpass'; g.delFb = ctx.createGain();
  g.delIn.connect(g.delay); g.delay.connect(g.delTone); g.delTone.connect(g.delFb); g.delFb.connect(g.delay); g.delTone.connect(g.master);
  for (const t of TRACKS){
    const c = {};
    c.input = ctx.createGain();
    c.low = ctx.createBiquadFilter(); c.low.type = 'lowshelf'; c.low.frequency.value = 180;
    c.mid = ctx.createBiquadFilter(); c.mid.type = 'peaking'; c.mid.frequency.value = 1100; c.mid.Q.value = .8;
    c.high = ctx.createBiquadFilter(); c.high.type = 'highshelf'; c.high.frequency.value = 5200;
    c.pan = ctx.createStereoPanner(); c.fader = ctx.createGain(); c.rev = ctx.createGain(); c.del = ctx.createGain();
    c.input.connect(c.low); c.low.connect(c.mid); c.mid.connect(c.high); c.high.connect(c.pan); c.pan.connect(c.fader);
    c.fader.connect(g.master); c.fader.connect(c.rev); c.rev.connect(g.revIn); c.fader.connect(c.del); c.del.connect(g.delIn);
    if (live){ c.an = ctx.createAnalyser(); c.an.fftSize = 512; c.fader.connect(c.an); }
    g.ch[t.id] = c; }
  if (live){ g.metro = ctx.createGain(); g.metro.gain.value = .55; g.metro.connect(ctx.destination);
    g.masterAn = ctx.createAnalyser(); g.masterAn.fftSize = 512; g.out.connect(g.masterAn); }
  return g; }
function applyMix(g){
  const now = g.ctx.currentTime, set = (p, v) => g.live ? p.setTargetAtTime(v, now, .02) : p.setValueAtTime(v, 0);
  const anySolo = TRACKS.some(t=>state.mix[t.id].solo);
  for (const t of TRACKS){ const m = state.mix[t.id], c = g.ch[t.id], on = !m.mute && (!anySolo || m.solo);
    set(c.fader.gain, on ? dbToGain(m.db) : 0); set(c.pan.pan, m.pan);
    set(c.low.gain, m.low); set(c.mid.gain, m.mid); set(c.high.gain, m.high); set(c.rev.gain, m.rev); set(c.del.gain, m.del); }
  const fx = state.fx;
  set(g.master.gain, dbToGain(fx.master)); set(g.compIn.gain, fx.comp ? 1 : 0); set(g.dryIn.gain, fx.comp ? 0 : 1);
  set(g.delay.delayTime, delaySec()); set(g.delFb.gain, fx.delayFb); set(g.delTone.frequency, fx.delayTone);
  if (g.irSize !== fx.revSize){ g.conv.buffer = makeIR(g.ctx, fx.revSize); g.irSize = fx.revSize; } }
function mixChanged(){ if (S.g) applyMix(S.g); saveSoon(); }

function ensureCtx(){
  if (!S.ctx){ const AC = window.AudioContext || window.webkitAudioContext;
    S.ctx = new AC({latencyHint:'interactive'}); S.g = buildGraph(S.ctx, true); applyMix(S.g); }
  if (S.ctx.state === 'suspended') S.ctx.resume();
  return S.ctx; }

/* ---------- Instruments ---------- */
function perc(param, t, peak, attack, decay){
  param.setValueAtTime(.0001, t); param.exponentialRampToValueAtTime(Math.max(peak,.0002), t+attack);
  param.exponentialRampToValueAtTime(.0001, t+attack+decay); }
function noiseSrc(g, t, dur){ const s = g.ctx.createBufferSource(); s.buffer = noiseBuf(g.ctx); s.start(t, Math.random()*1.5); s.stop(t+dur); return s; }
function playDrum(g, id, t, vel, pf = 1){
  const ctx = g.ctx, out = g.ch.drums.input, tune = Math.pow(2, state.drums.kit.tune/12), dm = state.drums.kit.decay;
  const osc = (type, f) => { const o = ctx.createOscillator(); o.type = type; o.frequency.setValueAtTime(f, t); return o; };
  const amp = () => ctx.createGain();
  const filt = (type, f, q=.7) => { const b = ctx.createBiquadFilter(); b.type = type; b.frequency.value = f; b.Q.value = q; return b; };
  switch (id){
    case 'kick': { const o = osc('sine', 165*tune), a = amp(); o.frequency.exponentialRampToValueAtTime(44*tune, t+.11);
      perc(a.gain, t, vel*1.1, .003, .42*dm); o.connect(a).connect(out); o.start(t); o.stop(t+.5*dm+.05);
      const c = osc('triangle', 900), ca = amp(); perc(ca.gain, t, vel*.25, .001, .012); c.connect(ca).connect(out); c.start(t); c.stop(t+.03); break; }
    case 'snare': { const o = osc('triangle', 195*tune), a = amp(); o.frequency.exponentialRampToValueAtTime(160*tune, t+.08);
      perc(a.gain, t, vel*.55, .002, .11*dm); o.connect(a).connect(out); o.start(t); o.stop(t+.2*dm);
      const n = noiseSrc(g, t, .3*dm), f = filt('highpass', 1300), na = amp(); perc(na.gain, t, vel*.7, .002, .19*dm); n.connect(f).connect(na).connect(out); break; }
    case 'clap': { const n = noiseSrc(g, t, .35), f = filt('bandpass', 1150, 1.4), a = amp();
      a.gain.setValueAtTime(.0001, t);
      for (const k of [0,.011,.022]){ a.gain.exponentialRampToValueAtTime(vel*.9, t+k+.001); a.gain.exponentialRampToValueAtTime(vel*.12, t+k+.009); }
      a.gain.exponentialRampToValueAtTime(vel*.8, t+.034); a.gain.exponentialRampToValueAtTime(.0001, t+.034+.19*dm);
      n.connect(f).connect(a).connect(out); break; }
    case 'rim': { const o = osc('triangle', 1650*tune), a = amp(); perc(a.gain, t, vel*.5, .001, .03);
      const f = filt('bandpass', 1700, 3); o.connect(f).connect(a).connect(out); o.start(t); o.stop(t+.06);
      const n = noiseSrc(g, t, .05), nf = filt('highpass', 3000), na = amp(); perc(na.gain, t, vel*.25, .001, .02); n.connect(nf).connect(na).connect(out); break; }
    case 'chh': { if (g.lastOhh && g.lastOhh.t < t){ const p = g.lastOhh.gain; p.cancelScheduledValues(t); p.setTargetAtTime(.0001, t, .008); g.lastOhh = null; }
      const n = noiseSrc(g, t, .12), f = filt('highpass', 7200), b = filt('peaking', 10000, 1), a = amp(); b.gain.value = 6;
      perc(a.gain, t, vel*.42, .001, .05*dm); n.connect(f).connect(b).connect(a).connect(out); break; }
    case 'ohh': { const n = noiseSrc(g, t, .6*dm+.05), f = filt('highpass', 6600), a = amp();
      perc(a.gain, t, vel*.36, .002, .36*dm); n.connect(f).connect(a).connect(out); g.lastOhh = {gain:a.gain, t}; break; }
    case 'tom': { const o = osc('sine', 190*tune*pf), a = amp(); o.frequency.exponentialRampToValueAtTime(105*tune*pf, t+.2);
      perc(a.gain, t, vel*.85, .003, .34*dm); o.connect(a).connect(out); o.start(t); o.stop(t+.4*dm+.05); break; } } }

function playSynth(g, midi, t, dur, vel, p, dest, from = null, glide = 0){
  const ctx = g.ctx, f = mtof(midi), flt = ctx.createBiquadFilter(), vca = ctx.createGain();
  flt.type = 'lowpass'; flt.Q.value = p.reso;
  const waves = p.wave === 'super' ? [['sawtooth',-(p.detune||12)],['sawtooth',0],['sawtooth',(p.detune||12)]] : [[p.wave, p.detune||0]];
  const oscs = waves.map(([w, det]) => { const o = ctx.createOscillator(); o.type = w; o.frequency.value = f; o.detune.value = det;
    if (from != null && glide > 0){ o.frequency.setValueAtTime(mtof(from), t); o.frequency.exponentialRampToValueAtTime(f, t + glide); }
    o.connect(flt); return o; });
  flt.connect(vca); vca.connect(dest);
  const A = Math.max(.002, p.attack), D = Math.max(.01, p.decay), R = Math.max(.01, p.release), Sus = p.sustain;
  const peak = vel*.34/Math.sqrt(waves.length), end = t + Math.max(dur, A+.005);
  vca.gain.setValueAtTime(0, t); vca.gain.linearRampToValueAtTime(peak, t+A);
  vca.gain.setTargetAtTime(peak*Sus, t+A, D/3); vca.gain.setTargetAtTime(0, end, R/3);
  const c = Math.min(p.cutoff, 18000), top = Math.min(c + p.envAmt, 18000);
  flt.frequency.setValueAtTime(c, t); flt.frequency.linearRampToValueAtTime(top, t+A);
  flt.frequency.setTargetAtTime(c + (top-c)*Sus, t+A, D/3); flt.frequency.setTargetAtTime(c, end, R/3);
  const stopAt = end + R*2.5 + .05; oscs.forEach(o => { o.start(t); o.stop(stopAt); }); }
function playEP(g, midi, t, dur, vel, bright, dest){
  const ctx = g.ctx, f = mtof(midi), car = ctx.createOscillator(), mod = ctx.createOscillator(), mg = ctx.createGain(), amp = ctx.createGain();
  car.frequency.value = f; mod.frequency.value = f; const idx = (1 + 2.4*bright)*f;
  mg.gain.setValueAtTime(idx, t); mg.gain.setTargetAtTime(idx*.12, t, .3);
  mod.connect(mg); mg.connect(car.frequency);
  const tine = ctx.createOscillator(), tg = ctx.createGain(); tine.frequency.value = f*4; perc(tg.gain, t, vel*.04*(.5+bright), .001, .08);
  const peak = vel*.2, end = t + dur;
  amp.gain.setValueAtTime(0, t); amp.gain.linearRampToValueAtTime(peak, t+.004); amp.gain.setTargetAtTime(peak*.32, t+.004, .7); amp.gain.setTargetAtTime(0, end, .09);
  car.connect(amp); amp.connect(dest); tine.connect(tg); tg.connect(dest);
  const stop = end + .6; [car, mod].forEach(o=>{ o.start(t); o.stop(stop); }); tine.start(t); tine.stop(t+.2); }
function playOrgan(g, midi, t, dur, vel, bright, dest){
  const ctx = g.ctx, f = mtof(midi), amp = ctx.createGain(), peak = vel*.1, end = t + dur;
  const bars = [[1,1],[2,.55+.3*bright],[3,.3+.3*bright],[4,.15*bright+.1],[6,.12*bright]];
  amp.gain.setValueAtTime(0, t); amp.gain.linearRampToValueAtTime(peak, t+.01); amp.gain.setValueAtTime(peak, end); amp.gain.linearRampToValueAtTime(0, end+.06);
  amp.connect(dest);
  for (const [r, lv] of bars){ const o = ctx.createOscillator(), og = ctx.createGain(); o.frequency.value = f*r; og.gain.value = lv; o.connect(og); og.connect(amp); o.start(t); o.stop(end+.1); } }
function playChordNote(g, e, t){
  const c = state.chords, dest = g.ch.chords.input, sd = stepDur(), dur = e.len*sd, b = c.bright;
  switch (c.sound){
    case 'ep': return playEP(g, e.midi, t, dur, e.vel, b, dest);
    case 'organ': return playOrgan(g, e.midi, t, dur, e.vel, b, dest);
    case 'pad': return playSynth(g, e.midi, t, dur, e.vel*.55, {wave:'super', cutoff:500+2600*b, reso:.8, envAmt:500, attack:.4, decay:1, sustain:.85, release:1.1, detune:9}, dest);
    case 'strings': return playSynth(g, e.midi, t, dur, e.vel*.5, {wave:'super', cutoff:900+3600*b, reso:.5, envAmt:300, attack:.22, decay:.8, sustain:.9, release:.7, detune:6}, dest); } }
function arpSequence(notes, order){
  const v = [...notes].sort((a,b)=>a-b), pool = v.concat(v.map(n=>n+12)), n = v.length;
  switch (order){
    case 'up': return pool;
    case 'down': return [...pool].reverse();
    case 'updown': return pool.concat([...pool].reverse().slice(1, -1));
    case 'alberti': { const out = []; for (let k = 1; k < n-1; k++) out.push(v[0], v[n-1], v[k], v[n-1]); return out.length ? out : [v[0], v[n-1]]; }
    case 'pedal': return pool.slice(1).flatMap(x=>[v[0], x]); }
  return pool; }
/* Chord events for one part. Rhythm patterns are laid over each bar; when a bar is split,
   each hit sounds the chord of the half it falls in, and a held hit restarts on the new chord. */
function computeChordEvents(p){
  const c = state.chords, ev = [], sl = chordSlots(p), voiced = voiceLoop(sl.map(s=>s.ch), sl.length), n = spb();
  const style = p.style, R = CHORD_RHYTHMS[style], A = ARPS[style];
  const hits = R ? R.hits.filter(([s0])=>s0 < n).map(([s0, len, vel])=>[s0, Math.min(len, n - s0), vel ?? .7]) : [];
  sl.forEach((s, k) => {
    if (!s.ch) return;
    const notes = voiced[k].map(m=>m + 12*c.octave), rs = s.start % n, re = rs + s.len, base = s.start - rs;
    if (R){
      const push = (st, len, vel) => notes.forEach((m, i)=>ev.push({pos:base + st, len, midi:m, vel, off:i*(R.roll || 0)}));
      let atStart = false;
      for (const [s0, len, vel] of hits) if (s0 >= rs && s0 < re){ push(s0, Math.min(len, re - s0), vel); if (s0 === rs) atStart = true; }
      if (!atStart){ const held = hits.filter(([s0, len])=>s0 < rs && s0 + len > rs).pop(); if (held) push(rs, Math.min(held[0] + held[1], re) - rs, held[2]); }
    } else if (A){
      const seq = arpSequence(notes, A.order), count = Math.max(1, Math.floor(s.len/A.rate + 1e-6));
      for (let i = 0; i < count; i++){ const at = i*A.rate, st = Math.floor(at + 1e-6);
        ev.push({pos:s.start + st, frac:at - st, len:A.rate*.9, midi:seq[i % seq.length], vel:Math.abs((rs + at) % MET().beat) < 1e-6 ? .72 : .55}); } }
    if (c.bass) ev.push({pos:s.start, len:style === 'pad' ? s.len : Math.min(8, s.len), midi:36 + pcOf(s.ch.bass || s.ch.root), vel:.7}); });
  return ev; }
/* Bass: rhythm is entered, pitch comes from the chord (root or slash bass for 1, the chord's own fifth for 5) */
function chordFifth(ch){ const f = QUALS[ch.q].iv.find(x=>x[1] === 5); return f ? f[0] : 7; }
const lowNote = (name, oct) => 28 + ((pcOf(name) - 4 + 12) % 12) + 12*oct;
function bassNote(ch, v, oct){ return v === 2 ? lowNote(ch.root, oct) + chordFifth(ch) : lowNote(ch.bass || ch.root, oct); }
function computeBassEvents(p){
  const b = state.bass, total = partLen(p), hits = [];
  for (let pos = 0; pos < total; pos++){ const v = p.bass[slotOf(pos)]; if (!v) continue; const ch = chordAt(p, pos); if (!ch) continue;
    hits.push({pos, v, midi:bassNote(ch, v, b.octave)}); }
  hits.forEach((e, i) => { const nx = hits[(i+1) % hits.length], pv = hits[(i-1+hits.length) % hits.length];
    const dist = ((nx.pos - e.pos + total) % total) || total;
    e.len = b.len === 'short' ? 1 : b.len === 'half' ? Math.max(1, dist/2) : dist;
    e.from = b.glide && hits.length > 1 && pv.midi !== e.midi ? pv.midi : null; });
  return hits; }
const byPos = list => { const m = new Map(); for (const e of list){ if (!m.has(e.pos)) m.set(e.pos, []); m.get(e.pos).push(e); } return m; };
function events(p){
  let e = evCache.get(p.id);
  if (!e){ const ch = computeChordEvents(p), bs = computeBassEvents(p);
    const nt = p.notes.filter(n=>slotVisible(n.step)).map(n=>({...n, pos:posOf(n.step)}));
    e = {chords:byPos(ch), bass:byPos(bs), notes:byPos(nt), bassList:bs}; evCache.set(p.id, e); }
  return e; }
/* Drum fills replace the drums on the last beat (or last bar) of a part */
function fillHits(p, pos){
  if (!p.fill) return null;
  const len = partLen(p), beat = MET().beat;
  if (p.fill === 'build'){ const from = len - spb(); if (pos < from) return null; const k = pos - from, n = spb();
    const out = []; if (k < n/2 ? k % 2 === 0 : true) out.push(['snare', .35 + .65*k/(n-1)]); if (k % MET().beat === 0) out.push(['kick', .85]); return out; }
  const from = len - beat; if (pos < from) return null; const k = pos - from;
  switch (p.fill){
    case 'snare': return [['snare', .45 + .55*k/(beat-1)], ...(k === 0 ? [['kick', .9]] : [])];
    case 'tom': return [['tom', .9, 1.55 - .75*k/(beat-1)], ...(k === 0 ? [['kick', .9]] : [])];
    case 'stop': return []; }
  return null; }
function padBuffer(i){ const p = state.sampler.pads[i]; return p.src === 'user' ? S.userBuf[i] || null : builtinBuffer(p.src); }
function playSample(g, i, t, vel=1){
  const buf = padBuffer(i); if (!buf) return;
  const p = state.sampler.pads[i], ctx = g.ctx, src = ctx.createBufferSource(), a = ctx.createGain();
  src.buffer = buf; let rate = Math.pow(2, p.pitch/12);
  if (p.mode === 'bar') rate *= buf.duration / (stepDur()*spb());
  src.playbackRate.value = rate; a.gain.value = dbToGain(p.db)*vel;
  const prev = g.padSrc[i]; if (prev){ try { prev.stop(t); } catch(e){} }
  src.connect(a); a.connect(g.ch.sampler.input); src.start(t); g.padSrc[i] = src;
  if (g.live){ g.sources.add(src); src.onended = () => g.sources.delete(src); } }
const takeOf = p => S.takes.find(t=>t.id === p.take && t.part === p.id) || null;
function playAudio(g, p, t){
  const tk = takeOf(p); if (!tk) return; const buf = tk.buf;
  const src = g.ctx.createBufferSource(); src.buffer = buf; src.connect(g.ch.audio.input);
  const off = state.audio.offsetMs/1000, loop = stepDur()*partLen(p);
  if (off >= 0) src.start(t + off, 0); else src.start(t, Math.min(-off, buf.duration - .01));
  src.stop(t + loop + Math.max(off, 0));
  if (g.live){ g.sources.add(src); src.onended = () => g.sources.delete(src); } }
function click(g, t, level){
  const o = g.ctx.createOscillator(), a = g.ctx.createGain(); o.frequency.value = level === 2 ? 1760 : level === 1 ? 1460 : 1180;
  perc(a.gain, t, level === 2 ? .55 : level === 1 ? .42 : .3, .001, .045); o.connect(a); a.connect(g.metro); o.start(t); o.stop(t+.06); }
/* Metronome: quarters in 4/4 and 3/4; eighths in 6/8 with a lighter accent on 4 */
function clickLevel(posInBar){
  if (state.meter === '6/8') return posInBar % 2 ? -1 : posInBar === 0 ? 2 : posInBar === 6 ? 1 : 0;
  return posInBar % 4 ? -1 : posInBar === 0 ? 2 : 0; }
function scheduleStep(g, p, pos, t, live){
  const sd = stepDur(), slot = slotOf(pos), E = events(p), fh = fillHits(p, pos);
  if (fh) for (const [id, v, pf] of fh) playDrum(g, id, t, v, pf);
  else for (const r of DRUM_ROWS){ const v = p.drums[r.id][slot]; if (v) playDrum(g, r.id, t, v === 2 ? 1 : .68); }
  for (const e of E.bass.get(pos) || []) playSynth(g, e.midi, t, e.len*sd, .85, state.bass.params, g.ch.bass.input, e.from, state.bass.glideTime);
  for (const n of E.notes.get(pos) || []) playSynth(g, n.pitch, t, n.len*sd, n.vel || .8, state.synth.params, g.ch.synth.input);
  for (const e of E.chords.get(pos) || []) playChordNote(g, e, t + (e.off || 0) + (e.frac || 0)*sd);
  for (let i = 0; i < 8; i++){ const v = p.pads[i][slot]; if (v) playSample(g, i, t, v === 2 ? 1 : .8); }
  if (pos === 0 && !(live && S.rec)) playAudio(g, p, t);
  if (live && state.metronome){ const lv = clickLevel(pos % spb()); if (lv >= 0) click(g, t, lv); } }

/* ---------- Song timeline ---------- */
function blockLabels(){
  const count = {}, seen = {};
  state.arr.forEach(a=>{ count[a.part] = (count[a.part] || 0) + 1; });
  return state.arr.map(a=>{ const p = partById(a.part); if (!p) return '';
    seen[a.part] = (seen[a.part] || 0) + 1; return count[a.part] > 1 ? `${p.name} ${seen[a.part]}` : p.name; }); }
function timeline(){
  const segs = []; let pos = 0;
  state.arr.forEach((a, ai) => { const p = partById(a.part); if (!p) return;
    for (let r = 0; r < a.reps; r++){ segs.push({ai, r, part:p, start:pos, len:partLen(p)}); pos += partLen(p); } });
  return {segs, total:pos}; }
function segAt(tl, gpos){ for (const s of tl.segs) if (gpos < s.start + s.len) return s; return tl.segs[tl.segs.length - 1]; }
const fmtTime = sec => `${Math.floor(sec/60)}:${String(Math.round(sec % 60)).padStart(2, '0')}`;

/* ---------- Transport ---------- */
function tick(){
  const ahead = S.ctx.currentTime + .12;
  while (S.nextTime < ahead){
    const st = S.step; let p, pos, seg = null;
    if (st < 0){ const pib = st + spb(), lv = clickLevel(pib); if (lv >= 0) click(S.g, S.nextTime, lv);
      S.visQueue.push({pos:st, pid:P().id, ai:-1, time:S.nextTime}); }
    else {
      if (S.song){ const tl = timeline(); if (!tl.segs.length){ S.song = false; continue; }
        if (st >= tl.total){ S.step = 0; continue; }
        seg = segAt(tl, st); p = seg.part; pos = st - seg.start; }
      else { p = P(); pos = st; if (pos >= partLen(p)){ S.step = 0; continue; } }
      const t = S.nextTime + swingOff(pos);
      if (pos === 0 && S.rec && !S.song) recLoopBoundary(t);
      scheduleStep(S.g, p, pos, t, true);
      S.visQueue.push({pos, pid:p.id, ai:seg ? seg.ai : -1, gpos:st, time:t}); }
    S.nextTime += stepDur(); S.step++; } }
function startTransport(opts={}){
  ensureCtx(); S.song = state.play === 'song' && state.arr.length > 0 && !opts.countIn;
  let start = 0;
  if (S.song){ const tl = timeline(), seg = tl.segs.find(s=>s.ai === state.arrSel && s.r === 0); start = seg ? seg.start : 0; }
  S.playing = true; S.step = opts.countIn ? -spb() : start;
  S.nextTime = S.ctx.currentTime + .08; S.visQueue = [];
  clearInterval(S.timer); S.timer = setInterval(tick, 25); tick(); updatePlayBtn(); }
function stopTransport(){
  S.playing = false; clearInterval(S.timer); S.timer = null; S.visQueue = [];
  if (S.g){ const now = S.ctx.currentTime; for (const s of S.g.sources){ try { s.stop(now + .02); } catch(e){} } S.g.sources.clear(); }
  if (S.rec) stopRecording();
  S.cur = null; S.liveAi = -1; currentPanel.setStep(-1); setLcd(null); updatePlayBtn(); updateLive(); }
function togglePlay(){ S.playing ? stopTransport() : startTransport(); }

/* ---------- Recording ----------
   The mic stays open once allowed. Audio is captured with timestamps from the audio clock,
   each loop pass of the current part becomes a take for that part. */
function latencySec(){
  if (state.audio.latencyMs != null) return state.audio.latencyMs/1000;
  const c = S.ctx; return (c.outputLatency || c.baseLatency || 0) + (c.baseLatency || 0); }
async function enableInput(){
  if (S.input) return true;
  if (needVip('rec')) return false;
  ensureCtx();
  try {
    if (!navigator.mediaDevices?.getUserMedia) throw new Error('none');
    const stream = await navigator.mediaDevices.getUserMedia({audio:{echoCancellation:false, noiseSuppression:false, autoGainControl:false}});
    const ctx = S.ctx, src = ctx.createMediaStreamSource(stream), proc = ctx.createScriptProcessor(2048, 1, 1), sink = ctx.createGain(), mon = ctx.createGain();
    sink.gain.value = 0; mon.gain.value = state.audio.monitor ? 1 : 0;
    src.connect(proc); proc.connect(sink); sink.connect(ctx.destination); src.connect(mon); mon.connect(S.g.ch.audio.input);
    S.input = {stream, src, proc, sink, mon, peak:0, chunks:[]};
    proc.onaudioprocess = onInput;
    showMicHelp(false); updateRecUI(); return true;
  } catch(e){ showMicHelp(true); return false; } }
function onInput(e){
  const I = S.input; if (!I) return;
  const d = e.inputBuffer.getChannelData(0), t = e.playbackTime;
  let pk = 0; for (let i = 0; i < d.length; i += 4){ const a = Math.abs(d[i]); if (a > pk) pk = a; } I.peak = Math.max(pk, I.peak*.85);
  if (S.rec || S.calib || S.pending.length) I.chunks.push({t, data:new Float32Array(d)});
  const lat = latencySec();
  for (const pd of [...S.pending]) if (t > pd.end + lat + .2){ S.pending.splice(S.pending.indexOf(pd), 1); addTake(sliceCapture(pd.start + lat, pd.end + lat), null, pd.part); }
  const need = Math.min(...S.pending.map(x=>x.start), S.rec?.passStart ?? Infinity, S.calib ? -Infinity : Infinity) + lat - .5;
  if (need === Infinity) I.chunks.length = 0;
  else while (I.chunks.length && I.chunks[0].t + I.chunks[0].data.length/S.ctx.sampleRate < need) I.chunks.shift(); }
function sliceCapture(t0, t1){
  const sr = S.ctx.sampleRate, len = Math.max(1, Math.floor((t1 - t0)*sr)), out = new Float32Array(len);
  for (const c of S.input.chunks){ const k0 = Math.round((c.t - t0)*sr);
    for (let i = 0; i < c.data.length; i++){ const k = k0 + i; if (k >= 0 && k < len) out[k] = c.data[i]; } }
  const b = S.ctx.createBuffer(1, len, sr); b.getChannelData(0).set(out); return b; }
function addTake(buf, name, partId){
  const p = partById(partId) || P(), n = S.takes.filter(t=>t.part === p.id).length + 1;
  const tk = {id:newId(), name:name || T.takeName(n), buf, part:p.id};
  S.takes.push(tk); p.take = tk.id; saveSoon(); storeTake(tk);
  toast(T.takeSaved(!!name, tk.name, p.name));
  if (state.view === 'audio') render(); else renderTabs(); }
function deleteTake(tk){
  S.takes.splice(S.takes.indexOf(tk), 1); dbDelete('audio', `${state.id}|take|${tk.id}`);
  const p = partById(tk.part); if (p && p.take === tk.id){ const rest = S.takes.filter(t=>t.part === p.id); p.take = rest.length ? rest[rest.length-1].id : null; saveSoon(); } }
function recLoopBoundary(t){
  const r = S.rec;
  if (r.state === 'rec'){ S.pending.push({start:r.passStart, end:t, part:r.part});
    if (!state.audio.loopRec){ S.rec = null; updateRecUI(); return; } }
  r.state = 'rec'; r.passStart = t; r.pass = (r.pass || 0) + 1; updateRecUI(); }
async function toggleRec(){
  if (S.rec){ stopRecording(); return; }
  if (!(await enableInput())) return;
  if (state.play === 'song'){ if (S.playing) stopTransport(); setPlayMode('part'); }
  S.rec = {state:'armed', part:P().id};
  if (!S.playing) startTransport({countIn:state.audio.countIn});
  updateRecUI(); }
function stopRecording(){
  const r = S.rec; S.rec = null;
  if (r && r.state === 'rec'){ const end = S.ctx.currentTime; if (end - r.passStart > .5) S.pending.push({start:r.passStart, end, part:r.part}); }
  updateRecUI(); }
function setMonitor(on){ state.audio.monitor = on; saveSoon(); if (S.input) S.input.mon.gain.setTargetAtTime(on ? 1 : 0, S.ctx.currentTime, .02); }
async function calibrate(){
  if (!(await enableInput())) return;
  if (S.playing) stopTransport();
  const ctx = S.ctx, n = 6, gap = .45, t0 = ctx.currentTime + .4, times = [];
  S.input.chunks.length = 0; S.calib = true; setCalibUI(true);
  for (let i = 0; i < n; i++){ const t = t0 + i*gap, o = ctx.createOscillator(), a = ctx.createGain(); o.type = 'square'; o.frequency.value = 2000;
    a.gain.setValueAtTime(0, t); a.gain.linearRampToValueAtTime(.8, t + .0005); a.gain.setValueAtTime(.8, t + .006); a.gain.linearRampToValueAtTime(0, t + .008);
    o.connect(a); a.connect(ctx.destination); o.start(t); o.stop(t + .02); times.push(t); }
  await new Promise(r=>setTimeout(r, (t0 + n*gap + .7 - ctx.currentTime)*1000));
  const chunks = S.input.chunks.slice(); S.calib = false; S.input.chunks.length = 0;
  const sr = ctx.sampleRate, delays = [];
  for (const tc of times){
    const samples = []; for (const c of chunks) for (let i = 0; i < c.data.length; i++){ const ts = c.t + i/sr; if (ts >= tc && ts < tc + .35) samples.push([ts, Math.abs(c.data[i])]); }
    let mx = 0; for (const [, a] of samples) if (a > mx) mx = a;
    if (mx < .03) continue;
    const hit = samples.find(([, a]) => a >= mx*.5); if (hit) delays.push(hit[0] - tc); }
  setCalibUI(false);
  if (delays.length < 3){ toast(T.calibFail); return; }
  delays.sort((a,b)=>a-b); const med = delays[Math.floor(delays.length/2)];
  state.audio.latencyMs = Math.round(med*1000); saveSoon(); toast(T.calibDone(state.audio.latencyMs));
  if (state.view === 'audio') render(); }

/* ============================================================
   EXPORT: MIDI, WAV, ZIP, CHORD SHEET
   ============================================================ */
const enc = new TextEncoder();
function vlq(n){ const b = [n & 127]; while ((n >>= 7)) b.unshift((n & 127) | 128); return b; }
function midiTrack(name, events){
  const nm = enc.encode(name);
  const all = [{tick:0, o:0, d:[0xFF,0x03,...vlq(nm.length),...nm]}, ...events].sort((a,b)=>a.tick - b.tick || a.o - b.o);
  const bytes = []; let last = 0;
  for (const e of all){ bytes.push(...vlq(e.tick - last), ...e.d); last = e.tick; }
  bytes.push(...vlq(0), 0xFF, 0x2F, 0x00);
  const len = bytes.length; return [0x4D,0x54,0x72,0x6B, (len>>>24)&255, (len>>>16)&255, (len>>>8)&255, len&255, ...bytes]; }
/* What to export: the whole arrangement, or the current part repeated */
function sequence(kind, reps=1){
  if (kind === 'song'){ const tl = timeline(); if (tl.segs.length) return tl; }
  const p = P(), len = partLen(p), segs = [];
  for (let r = 0; r < reps; r++) segs.push({part:p, start:r*len, len, ai:-1, r});
  return {segs, total:len*reps}; }
const TOM_GM = [50, 48, 47, 45, 43, 41];
function buildMidi(kind, reps){
  const PPQ = 480, T16 = 120, seq = sequence(kind, reps), labels = blockLabels();
  const sw = s => s % 2 ? Math.round(state.swing/100*T16/3) : 0;
  const note = (arr, tick, dur, ch, n, v) => { n = Math.max(0, Math.min(127, n)); arr.push({tick, o:1, d:[0x90|ch, n, Math.max(1, Math.min(127, Math.round(v)))]}, {tick:tick + Math.max(1, dur), o:0, d:[0x80|ch, n, 0]}); };
  const text = (arr, tick, type, s) => { const b = enc.encode(s); arr.push({tick, o:0, d:[0xFF, type, ...vlq(b.length), ...b]}); };
  const qbpm = state.meter === '6/8' ? state.bpm*1.5 : state.bpm, tempo = Math.round(60000000/qbpm);
  const conductor = [{tick:0, o:0, d:[0xFF,0x51,0x03,(tempo>>16)&255,(tempo>>8)&255,tempo&255]}, {tick:0, o:0, d:[0xFF,0x58,0x04,...MET().ts]}];
  if (state.title) text(conductor, 0, 0x01, state.title);
  const drums = [], bass = [], synth = [], chords = [], smp = [];
  const synthProg = state.synth.params.wave === 'super' ? 81 : state.synth.view <= 36 ? 38 : 80;
  const chordProg = {ep:4, pad:89, strings:48, organ:16}[state.chords.sound];
  synth.push({tick:0, o:0, d:[0xC0, synthProg]}); chords.push({tick:0, o:0, d:[0xC1, chordProg]});
  bass.push({tick:0, o:0, d:[0xC3, (BASS_PRESETS[state.bass.preset] || BASS_PRESETS.finger).midi]});
  if (state.bass.glide) bass.push({tick:0, o:0, d:[0xB3, 5, Math.min(127, Math.round(state.bass.glideTime/.4*127))]}, {tick:0, o:0, d:[0xB3, 65, 127]});
  let lastKey = null;
  for (const seg of seq.segs){
    const p = seg.part, base = seg.start*T16, E = events(p), key = partKey(p);
    if (keyId(key) !== lastKey){ conductor.push({tick:base, o:0, d:[0xFF,0x59,0x02, keySig(key) & 255, key.mode === 'moll' ? 1 : 0]}); lastKey = keyId(key); }
    if (seg.r === 0 && seg.ai >= 0) text(conductor, base, 0x06, labels[seg.ai]);
    for (const s of chordSlots(p)) if (s.ch) text(conductor, base + s.start*T16, 0x01, chordName(s.ch));
    for (let pos = 0; pos < seg.len; pos++){
      const tk = base + pos*T16 + sw(pos), slot = slotOf(pos), fh = fillHits(p, pos);
      if (fh){ fh.forEach(([id, v, pf]) => { const gm = id === 'tom' ? TOM_GM[Math.max(0, Math.min(5, Math.round((1.55 - (pf || 1))/.75*5)))] : DRUM_ROWS.find(r=>r.id === id).gm; note(drums, tk, 60, 9, gm, v*120); }); }
      else for (const row of DRUM_ROWS){ const v = p.drums[row.id][slot]; if (v) note(drums, tk, 60, 9, row.gm, v === 2 ? 118 : 88); }
      for (const e of E.bass.get(pos) || []) note(bass, tk, Math.round(e.len*T16) - (state.bass.glide ? 0 : 4), 3, e.midi, e.v === 1 ? 108 : 96);
      for (const n of E.notes.get(pos) || []) note(synth, tk, Math.round(n.len*T16) - 4, 0, n.pitch, (n.vel || .8)*127);
      for (const e of E.chords.get(pos) || []) note(chords, tk + Math.round((e.frac || 0)*T16 + (e.off || 0)/stepDur()*T16), Math.round(e.len*T16) - 4, 1, e.midi, e.vel*127);
      for (let i = 0; i < 8; i++) if (p.pads[i][slot]) note(smp, tk, T16, 4, 60 + i, 100); } }
  const tracks = [midiTrack(state.title || BRAND.name, conductor), midiTrack(T.tracks.drums, drums), midiTrack(T.tracks.bass, bass), midiTrack(T.tracks.synth, synth), midiTrack(T.tracks.chords, chords), midiTrack(T.midiSampler, smp)];
  const head = [0x4D,0x54,0x68,0x64, 0,0,0,6, 0,1, 0,tracks.length, (PPQ>>8)&255, PPQ&255];
  return new Uint8Array([...head, ...tracks.flat()]); }
const CRC = (() => { const t = new Uint32Array(256); for (let n = 0; n < 256; n++){ let c = n; for (let k = 0; k < 8; k++) c = c & 1 ? 0xEDB88320 ^ (c >>> 1) : c >>> 1; t[n] = c >>> 0; } return t; })();
function crc32(u8){ let c = 0xFFFFFFFF; for (let i = 0; i < u8.length; i++) c = CRC[(c ^ u8[i]) & 255] ^ (c >>> 8); return (c ^ 0xFFFFFFFF) >>> 0; }
function zip(files){
  const parts = [], central = []; let off = 0;
  const u16 = v => [v & 255, (v >>> 8) & 255], u32 = v => [v & 255, (v >>> 8) & 255, (v >>> 16) & 255, (v >>> 24) & 255];
  const d = new Date(), dt = ((d.getFullYear()-1980) << 9) | ((d.getMonth()+1) << 5) | d.getDate(), tm = (d.getHours() << 11) | (d.getMinutes() << 5);
  for (const f of files){ const name = enc.encode(f.name), crc = crc32(f.data), n = f.data.length;
    const lh = new Uint8Array([...u32(0x04034b50), ...u16(20), ...u16(0x0800), ...u16(0), ...u16(tm), ...u16(dt), ...u32(crc), ...u32(n), ...u32(n), ...u16(name.length), ...u16(0), ...name]);
    central.push(new Uint8Array([...u32(0x02014b50), ...u16(20), ...u16(20), ...u16(0x0800), ...u16(0), ...u16(tm), ...u16(dt), ...u32(crc), ...u32(n), ...u32(n), ...u16(name.length), ...u16(0), ...u16(0), ...u16(0), ...u16(0), ...u32(0), ...u32(off), ...name]));
    parts.push(lh, f.data); off += lh.length + n; }
  const cdSize = central.reduce((s,c)=>s + c.length, 0);
  const end = new Uint8Array([...u32(0x06054b50), ...u16(0), ...u16(0), ...u16(files.length), ...u16(files.length), ...u32(cdSize), ...u32(off), ...u16(0)]);
  return new Blob([...parts, ...central, end], {type:'application/zip'}); }
function encodeWav(buf){
  const ch = buf.numberOfChannels, n = buf.length, sr = buf.sampleRate, ab = new ArrayBuffer(44 + n*ch*2), v = new DataView(ab);
  const str = (o, s) => { for (let i = 0; i < s.length; i++) v.setUint8(o+i, s.charCodeAt(i)); };
  str(0,'RIFF'); v.setUint32(4, 36 + n*ch*2, true); str(8,'WAVE'); str(12,'fmt '); v.setUint32(16,16,true); v.setUint16(20,1,true); v.setUint16(22,ch,true);
  v.setUint32(24,sr,true); v.setUint32(28,sr*ch*2,true); v.setUint16(32,ch*2,true); v.setUint16(34,16,true); str(36,'data'); v.setUint32(40,n*ch*2,true);
  const data = Array.from({length:ch}, (_,c)=>buf.getChannelData(c)); let o = 44;
  for (let i = 0; i < n; i++) for (let c = 0; c < ch; c++){ const s = Math.max(-1, Math.min(1, data[c][i])); v.setInt16(o, s < 0 ? s*0x8000 : s*0x7FFF, true); o += 2; }
  return new Uint8Array(ab); }
async function renderWav(kind, reps){
  const sd = stepDur(), seq = sequence(kind, reps), dur = seq.total*sd + Math.max(2, state.fx.revSize);
  const OAC = window.OfflineAudioContext || window.webkitOfflineAudioContext, oc = new OAC(2, Math.ceil(SR*dur), SR);
  const g = buildGraph(oc, false); applyMix(g);
  for (const seg of seq.segs) for (let pos = 0; pos < seg.len; pos++) scheduleStep(g, seg.part, pos, .05 + (seg.start + pos)*sd + swingOff(pos), false);
  return encodeWav(await oc.startRendering()); }
const slug = s => s.toLowerCase().replace(/♯|#/g,'is').replace(/♭/g,'b').replace(/[æ]/g,'ae').replace(/[ø]/g,'o').replace(/[å]/g,'a').replace(/[^\w]+/g,'-').replace(/^-+|-+$/g,'').slice(0, 48);
function projectName(kind){
  const base = state.title ? slug(state.title) : BRAND.filePrefix + '-' + (slug(chordSlots(P()).filter(s=>s.ch).map(s=>chordName(s.ch)).join('-')) || T.fileProject);
  return base + (kind === 'part' ? '-' + slug(P().name) : '') + '-' + state.bpm + 'bpm'; }
const inArtifact = () => typeof window.claude?.use === 'function';
async function offerFile(filename, data){
  if (inArtifact()){
    let dl = null; try { dl = await window.claude.use('downloads'); } catch(e){}
    if (!dl){ toast(T.noDownload); return; }
    const ext = filename.split('.').pop(); let name = filename, payload = data instanceof Blob ? data : new Blob([data]);
    if (!['json','zip','txt','csv','html'].includes(ext)){ payload = zip([{name:filename, data:data instanceof Uint8Array ? data : new Uint8Array(await new Blob([data]).arrayBuffer())}]); name = filename.replace(/\.[^.]+$/, '') + '.zip'; }
    try { await dl.save({filename:name, data:payload}); toast(T.saved(name)); }
    catch(e){ if (e?.code !== 'declined') toast(T.saveFailed(e?.code)); }
  } else {
    const url = URL.createObjectURL(data instanceof Blob ? data : new Blob([data]));
    const a = document.createElement('a'); a.href = url; a.download = filename; document.body.append(a); a.click(); a.remove();
    setTimeout(()=>URL.revokeObjectURL(url), 4000); toast(T.saved(filename)); } }

/* ---------- Chord sheet: one block per arrangement entry, with chords per bar and lyrics ---------- */
function blockLyrics(ai){
  const a = state.arr[ai]; if (a.lyrics.trim()) return {text:a.lyrics, inherited:false};
  for (let k = ai - 1; k >= 0; k--) if (state.arr[k].part === a.part && state.arr[k].lyrics.trim()) return {text:state.arr[k].lyrics, inherited:true};
  return {text:'', inherited:false}; }
function barsOf(p){ return Array.from({length:p.bars}, (_, b)=>p.chords[b].map(c=>c ? chordName(c) : '–')); }
function sheetBlocks(){
  const labels = blockLabels();
  return state.arr.map((a, ai)=>{ const p = partById(a.part); if (!p) return null;
    const ly = blockLyrics(ai); return {label:labels[ai], part:p, reps:a.reps, bars:barsOf(p), key:partKey(p), lyrics:ly.text, inherited:ly.inherited}; }).filter(Boolean); }
const meta = () => [T.metaKey(keyLabel(state.key)), T.metaTempo(state.bpm), T.metaMeter(state.meter)];
function chordProText(){
  const L = [`{title: ${state.title || T.untitled}}`, `{key: ${chordTxt(state.key.tonic)}${state.key.mode === 'moll' ? 'm' : ''}}`, `{tempo: ${state.bpm}}`, `{time: ${state.meter}}`, ''];
  /* ChordPro sections from the part name; Norwegian and English names both work */
  const env = n => { const k = n.toLowerCase(); return /^ver(s|se)\b/.test(k) ? 'verse' : /^(refreng|chorus)\b/.test(k) ? 'chorus' : /^(bro|bridge)\b/.test(k) ? 'bridge' : null; };
  let lastKey = keyId(state.key);
  for (const b of sheetBlocks()){
    if (keyId(b.key) !== lastKey){ L.push(`{comment: ${T.newKey(keyLabel(b.key))}}`); lastKey = keyId(b.key); }
    const e = env(b.part.name), label = b.label + (b.reps > 1 ? ` (×${b.reps})` : '');
    L.push(e ? `{start_of_${e}: ${label}}` : `{comment: ${label}}`);
    L.push('| ' + b.bars.map(bar=>bar.map(c=>`[${c}]`).join(' ')).join(' | ') + ' |');
    if (b.lyrics.trim()) L.push(...b.lyrics.replace(/\r/g, '').split('\n'));
    if (e) L.push(`{end_of_${e}}`);
    L.push(''); }
  return L.join('\n'); }
const esc = s => String(s).replace(/[&<>"]/g, c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
function sheetHTML(){
  const blocks = sheetBlocks().map(b=>`<section><h2>${esc(b.label)}${b.reps > 1 ? ` <small>×${b.reps}</small>` : ''}${keyId(b.key) !== keyId(state.key) ? ` <small>· ${esc(keyLabel(b.key))}</small>` : ''}</h2>
<div class="bars">${b.bars.map(bar=>`<div class="bar">${bar.map(c=>`<span>${esc(c)}</span>`).join('')}</div>`).join('')}</div>
${b.lyrics.trim() ? `<p class="ly">${esc(b.lyrics)}</p>` : ''}</section>`).join('\n');
  return `<!doctype html><html lang="${BRAND.lang}"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>${esc(state.title || T.sheetTitle)}</title><style>
body{font:15px/1.5 -apple-system,'Segoe UI',Inter,sans-serif;color:#111;background:#fff;max-width:780px;margin:0 auto;padding:28px 20px}
h1{font-size:26px;margin:0}.meta{color:#555;margin:4px 0 22px;font-size:13px}
section{margin:0 0 18px;break-inside:avoid}h2{font-size:15px;margin:0 0 6px;text-transform:uppercase;letter-spacing:.06em}h2 small{text-transform:none;letter-spacing:0;color:#666;font-weight:500}
.bars{display:grid;grid-template-columns:repeat(4,1fr);border-left:2px solid #111}.bar{display:flex;justify-content:space-around;gap:6px;padding:6px 8px;border-right:2px solid #111;border-top:1px solid #ccc;border-bottom:1px solid #ccc;font-weight:700;font-size:17px}
.ly{white-space:pre-wrap;margin:8px 0 0}footer{margin-top:28px;color:#888;font-size:11px}
@media print{body{padding:0}}</style></head><body>
<h1>${esc(state.title || T.untitled)}</h1><p class="meta">${meta().map(esc).join(' · ')}</p>
${blocks}
<footer>${esc(BRAND.sheetFooter)}</footer></body></html>`; }
function printSheet(){
  const w = window.open('', '_blank'); if (!w){ toast(T.popupBlocked); return; }
  w.document.open(); w.document.write(sheetHTML()); w.document.close(); w.focus(); setTimeout(()=>w.print(), 300); }

/* ============================================================
   PROJECT LIBRARY — projects, takes and own samples in IndexedDB
   ============================================================ */
const DB_NAME = BRAND.dbName;
let dbP = null;
function db(){
  if (!dbP) dbP = new Promise((res, rej)=>{
    if (!window.indexedDB){ rej(new Error('no idb')); return; }
    const rq = indexedDB.open(DB_NAME, 1);
    rq.onupgradeneeded = () => { const d = rq.result; d.createObjectStore('projects', {keyPath:'id'}); d.createObjectStore('audio', {keyPath:'key'}); };
    rq.onsuccess = () => res(rq.result); rq.onerror = () => rej(rq.error); }).catch(e=>{ console.warn('IndexedDB unavailable', e); return null; });
  return dbP; }
async function dbDo(store, mode, fn){
  const d = await db(); if (!d) return null;
  return new Promise((res, rej)=>{ const tx = d.transaction(store, mode), st = tx.objectStore(store); const r = fn(st);
    tx.oncomplete = () => res(r && 'result' in r ? r.result : undefined); tx.onerror = () => rej(tx.error); tx.onabort = () => rej(tx.error); }).catch(e=>{ console.warn(e); return null; }); }
const dbPut = (store, v) => dbDo(store, 'readwrite', st=>st.put(v));
const dbGet = (store, k) => dbDo(store, 'readonly', st=>st.get(k));
const dbDelete = (store, k) => dbDo(store, 'readwrite', st=>st.delete(k));
const dbAll = (store, range) => dbDo(store, 'readonly', st=>st.getAll(range));
const prefix = pid => IDBKeyRange.bound(pid + '|', pid + '|￿');
function persist(){
  clearTimeout(saveTimer); saveTimer = null;
  const json = JSON.stringify(state); lsSet(LS_KEY, json);
  const nBars = state.arr.reduce((s, a)=>{ const p = partById(a.part); return s + (p ? p.bars*a.reps : 0); }, 0);
  dbPut('projects', {id:state.id, title:state.title, updated:Date.now(), parts:state.parts.length, bars:nBars, state:json}); }
const chans = buf => Array.from({length:buf.numberOfChannels}, (_, c)=>new Float32Array(buf.getChannelData(c)));
function makeBuffer(ch, sr){
  let b; try { b = new AudioBuffer({length:ch[0].length, numberOfChannels:ch.length, sampleRate:sr}); }
  catch(e){ ensureCtx(); b = S.ctx.createBuffer(ch.length, ch[0].length, sr); }
  ch.forEach((d, c)=>b.getChannelData(c).set(d)); return b; }
function storeTake(tk){ dbPut('audio', {key:`${state.id}|take|${tk.id}`, kind:'take', id:tk.id, name:tk.name, part:tk.part, sr:tk.buf.sampleRate, ch:chans(tk.buf)}); }
function storePad(i, buf, name){ dbPut('audio', {key:`${state.id}|pad|${i}`, kind:'pad', i, name, sr:buf.sampleRate, ch:chans(buf)}); }
async function loadAudio(pid){
  S.takes = []; S.userBuf = [];
  const rows = await dbAll('audio', prefix(pid)); if (!rows || pid !== state.id) return;
  for (const r of rows){
    try { const buf = makeBuffer(r.ch, r.sr);
      if (r.kind === 'take') S.takes.push({id:r.id, name:r.name, part:r.part, buf});
      else if (r.kind === 'pad') S.userBuf[r.i] = buf; } catch(e){ console.warn(e); } }
  if (rows.length) render(); }
async function copyAudio(fromId, toId){
  const rows = await dbAll('audio', prefix(fromId)); if (!rows) return;
  for (const r of rows) await dbPut('audio', {...r, key:r.key.replace(fromId + '|', toId + '|')}); }
async function deleteProject(id){
  await dbDelete('projects', id);
  const rows = await dbAll('audio', prefix(id)); if (rows) for (const r of rows) await dbDelete('audio', r.key); }
async function listProjects(){
  const rows = await dbAll('projects'); if (!rows) return null;
  return rows.sort((a, b)=>b.updated - a.updated); }

/* ============================================================
   UI HELPERS
   ============================================================ */
const $ = (s, r=document) => r.querySelector(s);
function h(tag, attrs, ...kids){
  const el = document.createElement(tag); let value;
  for (const [k, v] of Object.entries(attrs || {})){
    if (v == null || v === false) continue;
    if (k === 'class') el.className = v; else if (k === 'style') el.style.cssText = v; else if (k === 'value') value = v;
    else if (k.startsWith('on') && typeof v === 'function') el.addEventListener(k.slice(2), v); else el.setAttribute(k, v === true ? '' : v); }
  for (const kid of kids.flat()){ if (kid == null || kid === false) continue; el.append(kid.nodeType ? kid : document.createTextNode(String(kid))); }
  if (value !== undefined) el.value = value; return el; }
function slider(o){
  const fmt = o.fmt || (v=>String(v)), out = h('output', {}, fmt(o.value));
  const inp = h('input', {type:'range', id:o.id, min:o.min, max:o.max, step:o.step ?? 'any', 'aria-label':o.label, value:o.value});
  inp.addEventListener('input', ()=>{ const v = parseFloat(inp.value); out.textContent = fmt(v); o.onInput && o.onInput(v); });
  if (o.onChange) inp.addEventListener('change', ()=>o.onChange(parseFloat(inp.value)));
  if (o.reset != null) inp.addEventListener('dblclick', ()=>{ inp.value = o.reset; inp.dispatchEvent(new Event('input')); inp.dispatchEvent(new Event('change')); });
  return h('label', {class:'ctl'}, h('span', {class:'ctl-l'}, o.label), out, inp); }
function seg(o){
  const wrap = h('div', {class:'seg', role:'group', 'aria-label':o.label});
  for (const [v, t] of o.options){ const b = h('button', {type:'button', class:'seg-b', 'aria-pressed':String(String(v) === String(o.value))}, t);
    b.addEventListener('click', ()=>{ wrap.querySelectorAll('.seg-b').forEach(x=>x.setAttribute('aria-pressed','false')); b.setAttribute('aria-pressed','true'); o.onChange(v); });
    wrap.append(b); }
  return o.bare ? wrap : h('div', {class:'ctl'}, h('span', {class:'ctl-l'}, o.label), wrap); }
function sel(o){
  const s = h('select', {id:o.id, 'aria-label':o.label}, o.options.map(([v,t])=>h('option', {value:String(v)}, t)));
  s.value = String(o.value); s.addEventListener('change', ()=>o.onChange(s.value));
  return o.bare ? s : h('label', {class:'ctl'}, h('span', {class:'ctl-l'}, o.label), s); }
function keyOptions(withSong){
  const s = h('select', {});
  if (withSong) s.append(h('option', {value:''}, T.asSong(keyLabel(state.key))));
  for (const [lbl, mode] of [[T.keyGroups.dur,'dur'],[T.keyGroups.moll,'moll']]) s.append(h('optgroup', {label:lbl}, KEYS.filter(k=>k.mode === mode).map(k=>h('option', {value:keyId(k)}, keyLabel(k)))));
  return s; }
function head(title, desc, ...ctls){ return h('div', {class:'phead'}, h('div', {}, h('h2', {}, title), desc && h('p', {}, desc)), ctls.length ? h('div', {class:'ctls'}, ctls) : null); }
const partTag = () => { const p = P(); return h('span', {class:'ptag', style:`--pc:var(--p${p.color})`}, p.name); };
let toastTimer;
function toast(msg){ const t = $('#toast'); t.textContent = msg; t.hidden = false; clearTimeout(toastTimer); toastTimer = setTimeout(()=>t.hidden = true, 2600); }
/* Zoom: level 1 fits the whole part in the panel, level 3 is the detailed view */
const ZOOM_LBL = T.zoomLevels;
const labelW = () => window.innerWidth < 640 ? 88 : 118;
function layout(steps, lead, noGap){
  const full = window.innerWidth < 640 ? 26 : 30, ed = $('#editor');
  const avail = Math.max(200, (ed && ed.clientWidth ? ed.clientWidth : window.innerWidth - 32) - 38 - lead - (noGap ? 4 : 0));
  const calc = gp => Math.floor((avail - gp*steps)/steps);
  let gap = noGap ? 0 : 3, fit = calc(gap);
  if (!noGap && fit < 16){ gap = 2; fit = calc(gap); }
  if (!noGap && fit < 10){ gap = 1; fit = calc(gap); }
  fit = Math.max(4, Math.min(fit, 64));
  const top = Math.max(full, fit), z = +state.zoom || 1;
  const cw = z === 1 ? fit : z === 3 ? top : Math.round((fit + top)/2);
  return {cw, gap:noGap ? 0 : z === 1 ? gap : cw < 10 ? 1 : cw < 16 ? 2 : 3}; }
function zoomCtl(){ return slider({label:T.zoom, min:1, max:3, step:1, value:state.zoom || 1, fmt:v=>ZOOM_LBL[v-1], onChange:v=>{ state.zoom = v; saveSoon(); render(); }}); }
const fmtDb = v => v <= -40 ? '−∞' : (v > 0 ? '+' : v < 0 ? '−' : '') + Math.abs(v).toFixed(1) + ' dB';
const fmtPan = v => Math.abs(v) < .02 ? T.panC : (v < 0 ? T.panL : T.panR) + Math.round(Math.abs(v)*100);
const fmtPct = v => Math.round(v*100) + T.pct;
const fmtSec = v => v < 1 ? Math.round(v*1000) + ' ms' : v.toFixed(2) + ' s';
const fmtHz = v => v >= 1000 ? (v/1000).toFixed(1) + ' kHz' : Math.round(v) + ' Hz';
const signed = (v, unit='') => (v > 0 ? '+' : v < 0 ? '−' : '') + Math.abs(v) + unit;
/* Beat label inside a bar: quarters in 4/4 and 3/4, eighth count (1–6) in 6/8 */
const beatLabel = pib => String(state.meter === '6/8' ? pib/2 + 1 : pib/4 + 1);
function copyBar1(arrs, p){ for (const a of arrs) for (let b = 1; b < p.bars; b++) for (let i = 0; i < SLOTS; i++) a[b*SLOTS+i] = a[i]; }

/* Step grid shared by drums, bass and sampler. Columns are steps in time; cells write to bar slots. */
function stepGrid(rows, p, onCell, opts={}){
  const steps = partLen(p), n = spb(), beat = MET().beat;
  const lw = labelW(), L = layout(steps, lw), cw = L.cw, showTxt = cw >= 15;
  const grid = h('div', {class:'seq' + (cw < 12 ? ' tiny' : ''), style:`--steps:${steps};--cw:${cw}px;--gap:${L.gap}px;--lw:${lw}px`}), cols = Array.from({length:steps}, ()=>[]);
  if (opts.barInfo){ grid.append(h('div', {class:'seq-corner seq-bi-l'}, opts.barInfoLabel || '')); opts.barInfo.forEach(node=>{ node.style.gridColumn = `span ${n}`; grid.append(node); }); }
  grid.append(h('div', {class:'seq-corner'}));
  for (let s = 0; s < steps; s++){ const pib = s % n;
    const hd = h('div', {class:'seq-hd' + (pib === 0 ? ' bar' : '')}, pib === 0 ? String(s/n + 1) : pib % beat === 0 ? beatLabel(pib) : '');
    grid.append(hd); cols[s].push(hd); }
  rows.forEach((r, ri) => {
    grid.append(h('button', {type:'button', class:'seq-lbl', title:T.listenTo(r.label), onclick:r.audition}, r.label));
    for (let s = 0; s < steps; s++){
      const slot = slotOf(s), pib = s % n, b = h('button', {type:'button'});
      const paint = () => { const v = r.cells[slot];
        b.className = 'cell' + (Math.floor(pib/beat) % 2 ? ' alt' : '') + (pib === 0 && s ? ' bar' : '') + (opts.cls ? opts.cls(v) : (v ? ' on' : '') + (v === 2 ? ' acc' : ''));
        if (opts.text) b.textContent = showTxt ? opts.text(v) : '';
        b.setAttribute('aria-pressed', String(!!v));
        b.setAttribute('aria-label', T.cellAria(r.label, Math.floor(s/n)+1, pib+1) + (opts.text && v ? ', ' + opts.text(v) : '')); };
      paint(); b.addEventListener('click', ()=>{ onCell(ri, slot, s); paint(); }); grid.append(b); cols[s].push(b); } });
  let last = -1;
  return {el:h('div', {class:'seq-wrap'}, grid), setStep(st){ if (last >= 0 && cols[last]) cols[last].forEach(c=>c.classList.remove('ph')); if (st >= 0 && cols[st]) cols[st].forEach(c=>c.classList.add('ph')); last = st; }}; }

/* ============================================================
   PANELS
   ============================================================ */
let currentPanel = {setStep(){}};
function audition(fn){ ensureCtx(); fn(S.g, S.ctx.currentTime + .01); }
const fnVar = a => a ? `--fnc:var(--fn-${a.fn})` : '';
function slashLabel(ch){
  if (!ch || !ch.bass) return '';
  const tones = chordTones(ch), k = tones.findIndex(t=>pcOf(t) === pcOf(ch.bass));
  return '/' + (k > 0 ? QUALS[ch.q].iv[k][1] : ch.bass); }
const romanFull = (ch, key) => romanOf(ch, key) + slashLabel(ch);
const symEl = ch => [chordTxt(ch.root), h('span', {class:'q'}, chordTxt(QUALS[ch.q].sym)), ch.bass ? h('span', {class:'sl'}, '/' + chordTxt(ch.bass)) : null];
const slotChordText = p => chordSlots(p).map(s=>s.ch ? chordName(s.ch) : '–');

/* ---------- Song: arrangement, parts, lyrics and chord sheet ---------- */
function selectPart(i){ state.cur = i; saveSoon(); render(); }
function selectBlock(ai){ state.arrSel = ai; const idx = state.parts.findIndex(p=>p.id === state.arr[ai].part); if (idx >= 0) state.cur = idx; saveSoon(); render(); }
function setPlayMode(v){ state.play = v; saveSoon(); if (S.playing && !S.rec){ stopTransport(); startTransport(); } renderStrip(); }
function addPart(name){
  const p = blankPart(uniqueName(name), 4, state.parts.map(x=>x.color));
  state.parts.push(p); state.arr.push({id:newId(), part:p.id, reps:1, lyrics:''});
  state.cur = state.parts.length - 1; state.arrSel = state.arr.length - 1; changed(); render(); toast(T.addedPart(p.name)); }
function duplicatePart(i){
  const src = state.parts[i], p = JSON.parse(JSON.stringify(src)); p.id = newId(); p.name = uniqueName(src.name); p.take = null;
  state.parts.splice(i + 1, 0, p); state.cur = i + 1; changed(); render(); toast(T.copiedPart(p.name)); }
function deletePart(i){
  if (state.parts.length < 2) return;
  const p = state.parts[i]; state.parts.splice(i, 1); state.arr = state.arr.filter(a=>a.part !== p.id);
  state.cur = Math.min(state.cur, state.parts.length - 1); state.arrSel = Math.min(state.arrSel, Math.max(0, state.arr.length - 1));
  changed(); render(); toast(T.deletedPart(p.name)); }
function moveBlock(ai, to){
  if (to < 0 || to >= state.arr.length || to === ai) return;
  const [a] = state.arr.splice(ai, 1); state.arr.splice(to, 0, a); state.arrSel = to; changed(); render(); }
function sec(title, desc, ...kids){ return h('section', {class:'ssec'}, h('div', {class:'ssec-h'}, h('h3', {}, title), desc ? h('p', {}, desc) : null), ...kids); }
function newPartSelect(cls){
  const s = h('select', {class:cls || '', 'aria-label':T.newPart}, h('option', {value:''}, T.newPartOpt), PART_NAMES.map(n=>h('option', {value:n}, n)));
  s.addEventListener('change', ()=>{ if (s.value) addPart(s.value); }); return s; }
const twoStep = (btn, label, armedLabel, fn) => { let armed = 0;
  btn.addEventListener('click', e=>{ e.stopPropagation(); if (Date.now() - armed > 3000){ armed = Date.now(); btn.textContent = armedLabel; btn.classList.add('armed'); setTimeout(()=>{ btn.textContent = label; btn.classList.remove('armed'); }, 3000); return; } fn(); }); return btn; };

function renderSong(panel){
  const labels = blockLabels(), tl = timeline(), secs = tl.total*stepDur();
  panel.append(head(T.songTab, T.songDesc));
  const title = h('input', {id:'songTitle', class:'title-in', type:'text', placeholder:T.titlePh, maxlength:'80', value:state.title, 'aria-label':T.titleAria, autocomplete:'off'});
  title.addEventListener('input', ()=>{ state.title = title.value; saveSoon(); });
  panel.append(h('div', {class:'song-head'}, title,
    h('div', {class:'song-meta'}, h('span', {}, h('b', {}, String(tl.total/spb())), ' ' + T.barsWord(tl.total/spb())), h('span', {}, h('b', {}, fmtTime(secs)), T.minWord), h('span', {}, h('b', {}, String(state.parts.length)), T.partsWord(state.parts.length)))));

  // Arrangement
  const arr = h('div', {class:'arr', role:'list'});
  let dragFrom = -1;
  state.arr.forEach((a, ai) => { const p = partById(a.part); if (!p) return;
    const ib = (txt, label, fn, dis) => h('button', {type:'button', class:'ib', 'aria-label':label, title:label, disabled:dis, onclick:e=>{ e.stopPropagation(); fn(); }}, txt);
    const blk = h('div', {class:'ablk' + (ai === state.arrSel ? ' sel' : ''), style:`--pc:var(--p${p.color})`, role:'listitem', draggable:'true', 'data-ai':String(ai)},
      h('button', {type:'button', class:'ablk-main', onclick:()=>selectBlock(ai), 'aria-label':T.choose(labels[ai]), 'aria-pressed':String(ai === state.arrSel)},
        h('span', {class:'ablk-n'}, labels[ai]),
        h('span', {class:'ablk-m'}, T.nBars(p.bars), a.reps > 1 ? h('b', {}, ` × ${a.reps}`) : null),
        h('span', {class:'ablk-c'}, slotChordText(p).slice(0, 8).join(' '))),
      h('div', {class:'ablk-ctl'},
        ib('‹', T.moveLeft, ()=>moveBlock(ai, ai - 1), ai === 0),
        ib('−', T.fewerReps, ()=>{ a.reps--; changed(); render(); }, a.reps <= 1),
        h('span', {class:'ablk-r'}, '×' + a.reps),
        ib('+', T.moreReps, ()=>{ a.reps++; changed(); render(); }, a.reps >= 8),
        ib('›', T.moveRight, ()=>moveBlock(ai, ai + 1), ai === state.arr.length - 1),
        ib('✕', T.removeFromArr, ()=>{ state.arr.splice(ai, 1); state.arrSel = Math.min(state.arrSel, Math.max(0, state.arr.length - 1)); changed(); render(); })));
    blk.addEventListener('dragstart', e=>{ dragFrom = ai; blk.classList.add('drag'); try { e.dataTransfer.setData('text/plain', String(ai)); e.dataTransfer.effectAllowed = 'move'; } catch(_){} });
    blk.addEventListener('dragend', ()=>{ blk.classList.remove('drag'); arr.querySelectorAll('.over').forEach(x=>x.classList.remove('over')); });
    blk.addEventListener('dragover', e=>{ if (dragFrom < 0) return; e.preventDefault(); blk.classList.add('over'); });
    blk.addEventListener('dragleave', ()=>blk.classList.remove('over'));
    blk.addEventListener('drop', e=>{ e.preventDefault(); const from = dragFrom; dragFrom = -1; moveBlock(from, ai); });
    arr.append(blk); });
  const add = sel({bare:true, label:T.addToArr, value:'', options:[['', T.addBlock], ...state.parts.map(p=>[p.id, p.name])],
    onChange:v=>{ if (!v) return; state.arr.push({id:newId(), part:v, reps:1, lyrics:''}); state.arrSel = state.arr.length - 1; changed(); render(); }});
  arr.append(h('div', {class:'ablk add'}, add));
  panel.append(sec(T.arrTitle, T.arrDesc, arr));
  if (!state.arr.length) arr.prepend(h('p', {class:'notice'}, T.arrEmpty));

  // Parts
  const parts = h('div', {class:'parts'});
  state.parts.forEach((p, i) => {
    const used = state.arr.filter(a=>a.part === p.id).length;
    const name = h('input', {type:'text', class:'pc-name', value:p.name, maxlength:'40', 'aria-label':T.partNameAria});
    name.addEventListener('change', ()=>{ p.name = name.value.trim() || T.partFallback; changed(); render(); });
    const keySel = keyOptions(true); keySel.value = p.key ? keyId(p.key) : ''; keySel.setAttribute('aria-label', T.keyIn(p.name));
    keySel.addEventListener('change', ()=>{ if (!keySel.value) p.key = null; else { const [tonic, mode] = keySel.value.split('|'); p.key = {tonic, mode}; } changed(); render(); });
    const del = twoStep(h('button', {type:'button', class:'btn ghost warn', disabled:state.parts.length < 2}, T.del), T.del, T.confirmDel, ()=>deletePart(i));
    parts.append(h('div', {class:'pcard' + (i === state.cur ? ' cur' : ''), style:`--pc:var(--p${p.color})`},
      h('div', {class:'pc-top'},
        h('button', {type:'button', class:'pc-color', title:T.changeColor, 'aria-label':T.changeColorOf(p.name), onclick:()=>{ p.color = (p.color + 1) % 8; changed(); render(); }}),
        name, h('span', {class:'pc-used'}, T.usedIn(used))),
      h('div', {class:'pc-chords'}, slotChordText(p).join('  ')),
      h('div', {class:'pc-set'},
        h('label', {class:'ctl'}, h('span', {class:'ctl-l'}, T.barsLbl), seg({bare:true, label:T.barsLbl, value:p.bars, options:[[1,'1'],[2,'2'],[4,'4'],[8,'8']], onChange:v=>{ p.bars = +v; changed(); render(); }})),
        h('label', {class:'ctl'}, h('span', {class:'ctl-l'}, T.key), keySel),
        sel({label:T.drumFill, value:p.fill, options:Object.entries(FILLS), onChange:v=>{ p.fill = v; changed(); }})),
      h('div', {class:'pc-act'},
        h('button', {type:'button', class:'btn', onclick:()=>{ state.cur = i; state.view = 'chords'; saveSoon(); render(); }}, T.editChords),
        h('button', {type:'button', class:'btn ghost', onclick:()=>duplicatePart(i)}, T.duplicate), del))); });
  panel.append(sec(T.partsTitle, T.partsDesc, parts, h('div', {class:'row'}, newPartSelect('btn-sel'))));

  // Lyrics and chord sheet
  const sheet = h('div', {class:'sheet'});
  state.arr.forEach((a, ai) => { const p = partById(a.part); if (!p) return;
    const ly = blockLyrics(ai);
    const ta = h('textarea', {rows:String(Math.max(2, Math.min(8, (a.lyrics.match(/\n/g) || []).length + 2))), 'aria-label':T.lyricsFor(labels[ai]), placeholder:ly.inherited ? T.lyricsSame(p.name) : T.lyricsPh, value:a.lyrics});
    ta.addEventListener('input', ()=>{ a.lyrics = ta.value; saveSoon(); });
    sheet.append(h('div', {class:'sblk', style:`--pc:var(--p${p.color})`},
      h('div', {class:'sblk-h'}, h('b', {}, labels[ai]), a.reps > 1 ? h('span', {}, `× ${a.reps}`) : null, p.key ? h('span', {}, keyLabel(p.key)) : null),
      h('div', {class:'sbars', style:`--n:${Math.min(4, p.bars)}`}, barsOf(p).map(bar=>h('div', {class:'sbar'}, bar.map(c=>h('span', {}, c))))),
      ta)); });
  const acts = h('div', {class:'row'},
    h('button', {type:'button', class:'btn primary', onclick:()=>offerFile(projectName('song') + '-' + T.fileSheet + '.html', new Blob([sheetHTML()], {type:'text/html'}))}, T.dlSheet),
    h('button', {type:'button', class:'btn', onclick:()=>offerFile(projectName('song') + '.chopro', new Blob([chordProText()], {type:'text/plain'}))}, T.dlPro),
    inArtifact() ? null : h('button', {type:'button', class:'btn', onclick:printSheet}, T.print));
  panel.append(sec(T.sheetSecTitle, T.sheetSecDesc, sheet, acts));
  let lastAi = -2;
  currentPanel = {setStep(){ if (S.liveAi === lastAi) return; lastAi = S.liveAi; arr.querySelectorAll('.ablk').forEach(b=>b.classList.toggle('live', +b.dataset.ai === S.liveAi)); }}; }

/* ---------- Drums ---------- */
function renderDrums(panel){
  const p = P(), d = state.drums;
  panel.append(head(h('span', {}, T.drumTitle, partTag()), T.drumDesc,
    sel({label:T.pattern, options:[['', T.choosePattern], ...presetsFor(DRUM_PRESETS).map(([k,v])=>[k, v.name])], value:'', onChange:v=>{ if (!v) return; applyDrumPreset(p, v); changed(); render(); }}),
    sel({label:T.fillAtEnd, value:p.fill, options:Object.entries(FILLS), onChange:v=>{ p.fill = v; changed(); }}),
    slider({label:T.tune, min:-12, max:12, step:1, value:d.kit.tune, reset:0, fmt:v=>signed(v, T.semi), onInput:v=>{ d.kit.tune = v; saveSoon(); }}),
    slider({label:T.decay, min:.4, max:1.8, step:.01, value:d.kit.decay, reset:1, fmt:fmtPct, onInput:v=>{ d.kit.decay = v; saveSoon(); }}),
    h('div', {class:'row'},
      p.bars > 1 && h('button', {class:'btn', onclick:()=>{ copyBar1(DRUM_ROWS.map(r=>p.drums[r.id]), p); changed(); render(); }}, T.copyBar1),
      h('button', {class:'btn warn', onclick:()=>{ for (const r of DRUM_ROWS) p.drums[r.id].fill(0); changed(); render(); }}, T.clear))));
  if (p.fill) panel.append(h('p', {class:'notice'}, h('b', {}, FILLS[p.fill] + ': '), p.fill === 'build' ? T.fillNoteBar : T.fillNoteBeat));
  const g = stepGrid(DRUM_ROWS.map(r=>({label:r.name, cells:p.drums[r.id], audition:()=>audition((gg,t)=>playDrum(gg, r.id, t, .9))})), p, (ri, slot)=>{
    const r = DRUM_ROWS[ri], a = p.drums[r.id]; a[slot] = (a[slot] + 1) % 3; if (a[slot]) audition((gg,t)=>playDrum(gg, r.id, t, a[slot] === 2 ? 1 : .68)); changed(); });
  panel.append(h('div', {class:'roll-box'}, h('div', {class:'roll-tools'}, zoomCtl()), g.el)); currentPanel = {setStep:g.setStep}; }

/* ---------- Bass ---------- */
function renderBass(panel){
  const p = P(), b = state.bass, pr = b.params;
  const cutToV = c => Math.log(c/60)/Math.log(250), vToCut = v => 60*Math.pow(250, v);
  const hear = (v, pos) => { const ch = chordAt(p, pos) || chordSlots(p).map(s=>s.ch).find(Boolean); if (ch) audition((g,t)=>playSynth(g, bassNote(ch, v, b.octave), t, .45, .85, b.params, g.ch.bass.input)); };
  panel.append(head(h('span', {}, T.bassTitle, partTag()), T.bassDesc,
    sel({label:T.sound, value:b.preset, options:Object.entries(BASS_PRESETS).map(([k,v])=>[k, v.name]), onChange:v=>{ b.preset = v; b.params = {...BASS_PRESETS[v].p}; changed(); render(); hear(1, 0); }}),
    sel({label:T.pattern, value:'', options:[['', T.choosePattern], ...presetsFor(BASS_PATTERNS).map(([k,v])=>[k, v.name])], onChange:v=>{ if (!v) return; applyBassPattern(p, v); changed(); render(); }}),
    seg({label:'Portamento', value:b.glide ? 1 : 0, options:[[0,T.off],[1,T.on]], onChange:v=>{ b.glide = v == 1; changed(); }}),
    slider({label:T.glideTime, min:.02, max:.4, step:.005, value:b.glideTime, reset:.08, fmt:fmtSec, onInput:v=>{ b.glideTime = v; saveSoon(); }})));
  panel.append(h('div', {class:'ctls'},
    seg({label:T.noteLen, value:b.len, options:[['short',T.short],['half',T.half],['full',T.toNext]], onChange:v=>{ b.len = v; changed(); }}),
    seg({label:T.register, value:b.octave, options:[[0,T.regLow],[1,T.regHigh]], onChange:v=>{ b.octave = +v; changed(); }}),
    slider({label:T.filter, min:0, max:1, step:.001, value:cutToV(pr.cutoff), fmt:v=>fmtHz(vToCut(v)), onInput:v=>{ pr.cutoff = vToCut(v); saveSoon(); }}),
    slider({label:T.reso, min:.1, max:20, step:.1, value:pr.reso, fmt:v=>v.toFixed(1), onInput:v=>{ pr.reso = v; saveSoon(); }}),
    slider({label:'Release', min:.01, max:1.5, step:.01, value:pr.release, fmt:fmtSec, onInput:v=>{ pr.release = v; saveSoon(); }}),
    h('div', {class:'row'},
      p.bars > 1 && h('button', {class:'btn', onclick:()=>{ copyBar1([p.bass], p); changed(); render(); }}, T.copyBar1),
      h('button', {class:'btn warn', onclick:()=>{ p.bass.fill(0); changed(); render(); }}, T.clear))));
  if (!chordSlots(p).some(s=>s.ch))
    panel.append(h('p', {class:'notice'}, h('b', {}, T.noChordsB), T.noChordsT, h('button', {class:'btn', style:'margin-left:6px;height:30px', onclick:()=>setView('chords')}, T.goChords)));
  const barInfo = Array.from({length:p.bars}, (_, k) => { const cs = p.chords[k].filter(Boolean);
    if (!cs.length) return h('div', {class:'seq-bi empty'}, T.restNoChord);
    const info = cs.map(ch=>`1 = ${ch.bass || ch.root} · 5 = ${spell(ch.root, chordFifth(ch), 5)}`).join('  |  ');
    return h('div', {class:'seq-bi', title:info}, p.chords[k].map(ch=>ch ? chordName(ch) : '–').join('  '), h('small', {}, info)); });
  const g = stepGrid([{label:T.hits, cells:p.bass, audition:()=>hear(1, 0)}], p, (ri, slot, pos)=>{
    p.bass[slot] = (p.bass[slot] + 1) % 3; if (p.bass[slot]) hear(p.bass[slot], pos); changed(); },
    {barInfo, barInfoLabel:T.chord, text:v=>v === 1 ? '1' : v === 2 ? '5' : '', cls:v=>v === 1 ? ' on acc' : v === 2 ? ' on' : ''});
  g.el.querySelector('.seq').style.setProperty('--ch', '46px');
  panel.append(h('div', {class:'roll-box'}, h('div', {class:'roll-tools'}, zoomCtl()), g.el)); currentPanel = {setStep:g.setStep}; }

/* ---------- Synth with piano roll ---------- */
function renderSynth(panel){
  const p = P(), sy = state.synth, pr = sy.params, steps = partLen(p);
  const presetSel = sel({label:T.sound, options:Object.entries(SYNTH_PRESETS).map(([k,v])=>[k, v.name]), value:sy.preset, onChange:v=>{ sy.preset = v; sy.params = {...SYNTH_PRESETS[v].p}; saveSoon(); render(); audition((g,t)=>playSynth(g, sy.view + 9, t, .4, .8, sy.params, g.ch.synth.input)); }});
  const cutToV = c => Math.log(c/60)/Math.log(250), vToCut = v => 60*Math.pow(250, v);
  panel.append(head(h('span', {}, T.synthTitle, partTag()), T.synthDesc,
    presetSel,
    seg({label:T.wave, value:pr.wave, options:['sine','triangle','sawtooth','square','super'].map(k=>[k, T.waves[k]]), onChange:v=>{ pr.wave = v; saveSoon(); }}),
    seg({label:T.newNoteLen, value:sy.noteLen, options:[[1,'1/16'],[2,'1/8'],[4,'1/4'],[8,'1/2'],[16,'1/1']], onChange:v=>{ sy.noteLen = +v; saveSoon(); }}),
    seg({label:T.lockTo, value:sy.lock, options:[['free',T.lockFree],['scale',T.lockScale],['chord',T.lockChord]], onChange:v=>{ sy.lock = v; saveSoon(); }}),
    sel({label:T.range, value:sy.view, options:[[24,'C1–B2'],[36,'C2–B3'],[48,'C3–B4'],[60,'C4–B5'],[72,'C5–B6']], onChange:v=>{ sy.view = +v; saveSoon(); render(); }})));
  panel.append(h('div', {class:'ctls'},
    slider({label:T.filter, min:0, max:1, step:.001, value:cutToV(pr.cutoff), fmt:v=>fmtHz(vToCut(v)), onInput:v=>{ pr.cutoff = vToCut(v); saveSoon(); }}),
    slider({label:T.reso, min:.1, max:20, step:.1, value:pr.reso, fmt:v=>v.toFixed(1), onInput:v=>{ pr.reso = v; saveSoon(); }}),
    slider({label:T.filterEnv, min:0, max:6000, step:10, value:pr.envAmt, fmt:fmtHz, onInput:v=>{ pr.envAmt = v; saveSoon(); }}),
    slider({label:'Attack', min:.002, max:1.5, step:.001, value:pr.attack, fmt:fmtSec, onInput:v=>{ pr.attack = v; saveSoon(); }}),
    slider({label:'Decay', min:.02, max:2, step:.01, value:pr.decay, fmt:fmtSec, onInput:v=>{ pr.decay = v; saveSoon(); }}),
    slider({label:'Sustain', min:0, max:1, step:.01, value:pr.sustain, fmt:fmtPct, onInput:v=>{ pr.sustain = v; saveSoon(); }}),
    slider({label:'Release', min:.01, max:2.5, step:.01, value:pr.release, fmt:fmtSec, onInput:v=>{ pr.release = v; saveSoon(); }}),
    h('button', {class:'btn warn', onclick:()=>{ p.notes = []; changed(); render(); }}, T.clearNotes)));
  const lo = sy.view, rows = 24, hi = lo + rows - 1, kw = window.innerWidth < 640 ? 46 : 58, cw = layout(steps, kw, true).cw, rh = 22, key = partKey(p), tonicPc = pcOf(key.tonic), n = spb();
  const scalePcs = MODES[key.mode].map(s=>(tonicPc + s) % 12), scale = new Set(scalePcs);
  const keys = h('div', {class:'roll-keys'}), area = h('div', {class:'roll-area', role:'grid', 'aria-label':T.pianoRoll, style:`--bar:${n*cw}px;--beat:${MET().beat*cw}px`});
  for (let m = hi; m >= lo; m--){ const pc = m % 12, blk = [1,3,6,8,10].includes(pc);
    keys.append(h('button', {type:'button', class:'rk' + (blk ? ' blk' : '') + (pc === tonicPc ? ' ton' : ''), onclick:()=>audition((g,t)=>playSynth(g, m, t, .35, .8, sy.params, g.ch.synth.input))}, midiName(m, key)));
    area.append(h('div', {class:'rrow' + (scale.has(pc) ? ' insc' : '')})); }
  const tones = h('div', {class:'ctones'});
  for (const s of chordSlots(p)) if (s.ch){ const pcs = chordPcs(s.ch), rp = pcOf(s.ch.root);
    for (let m = lo; m <= hi; m++) if (pcs.includes(m % 12)) tones.append(h('div', {class:'ctone' + (m % 12 === rp ? ' root' : ''), style:`left:${s.start*cw}px;width:${s.len*cw}px;top:${(hi - m)*rh}px`})); }
  const layer = h('div', {class:'notes'}), ph = h('div', {class:'roll-ph'}); area.append(tones, layer, ph);
  const draw = () => { layer.textContent = '';
    for (const nt of p.notes){ if (nt.pitch < lo || nt.pitch > hi || !slotVisible(nt.step)) continue; const x = posOf(nt.step); if (x >= steps) continue;
      layer.append(h('div', {class:'note', style:`left:${x*cw + 1}px;top:${(hi - nt.pitch)*rh}px;width:${Math.min(nt.len, steps - x)*cw - 2}px`})); } };
  draw();
  const allowed = col => { if (sy.lock === 'free') return null; const ch = chordAt(p, col); return sy.lock === 'chord' && ch ? chordPcs(ch) : scalePcs; };
  const snap = (pitch, col) => { const ok = allowed(col); if (!ok || ok.includes(pitch % 12)) return pitch;
    for (let d = 1; d < 7; d++){ if (ok.includes((pitch + d) % 12) && pitch + d <= hi) return pitch + d; if (ok.includes((pitch - d + 12) % 12) && pitch - d >= lo) return pitch - d; } return pitch; };
  const locate = e => { const r = area.getBoundingClientRect(), col = Math.floor((e.clientX - r.left)/cw), row = Math.floor((e.clientY - r.top)/rh);
    return (col < 0 || col >= steps || row < 0 || row >= rows) ? null : {col, pitch:hi - row}; };
  const toggleAt = pos => {
    const hit = p.notes.find(nt=>slotVisible(nt.step) && nt.pitch === pos.pitch && pos.col >= posOf(nt.step) && pos.col < posOf(nt.step) + nt.len);
    if (hit){ p.notes.splice(p.notes.indexOf(hit), 1); draw(); changed(); return null; }
    const pitch = snap(pos.pitch, pos.col);
    const nt = {step:slotOf(pos.col), pitch, len:Math.min(sy.noteLen, steps - pos.col), vel:.8}; p.notes.push(nt); draw();
    audition((g,t)=>playSynth(g, nt.pitch, t, Math.min(.4, nt.len*stepDur()), .8, sy.params, g.ch.synth.input)); changed(); return nt; };
  let drag = null, tap = null;
  area.addEventListener('pointerdown', e=>{ const pos = locate(e); if (!pos) return;
    if (e.pointerType === 'mouse'){ e.preventDefault(); const nt = toggleAt(pos); if (nt){ drag = nt; area.setPointerCapture(e.pointerId); } }
    else tap = {x:e.clientX, y:e.clientY, pos}; });
  area.addEventListener('pointermove', e=>{ if (!drag) return; const r = area.getBoundingClientRect(), col = Math.floor((e.clientX - r.left)/cw), x = posOf(drag.step);
    const len = Math.max(1, Math.min(col - x + 1, steps - x)); if (len !== drag.len){ drag.len = len; draw(); } });
  area.addEventListener('pointerup', e=>{ if (drag){ drag = null; changed(); }
    if (tap && Math.hypot(e.clientX - tap.x, e.clientY - tap.y) < 10) toggleAt(tap.pos); tap = null; });
  area.addEventListener('pointercancel', ()=>{ drag = null; tap = null; });
  const wrap = h('div', {class:'roll-wrap'}, h('div', {class:'roll', style:`--steps:${steps};--cw:${cw}px;--rh:${rh}px;--kw:${kw}px`}, keys, area));
  panel.append(h('div', {class:'roll-box'}, h('div', {class:'roll-tools'}, zoomCtl()), wrap));
  requestAnimationFrame(()=>{ const first = p.notes.filter(nt=>nt.pitch >= lo && nt.pitch <= hi).sort((a,b)=>b.pitch - a.pitch)[0];
    if (first) wrap.scrollTop = Math.max(0, (hi - first.pitch)*rh - 60); });
  currentPanel = {setStep(st){ ph.style.transform = st >= 0 ? `translateX(${st*cw}px)` : 'translateX(-9999px)'; }}; }

/* ---------- Chords: chord machine + chord brain ---------- */
function styleSel(p){
  const fits = v => !v.meter || v.meter === state.meter;
  const s = h('select', {id:'chordStyle', 'aria-label':T.playStyle},
    h('optgroup', {label:T.rhythms}, Object.entries(CHORD_RHYTHMS).filter(([, v])=>fits(v)).map(([k,v])=>h('option', {value:k}, v.name))),
    h('optgroup', {label:T.arpeggio}, Object.entries(ARPS).map(([k,v])=>h('option', {value:k}, v.name))));
  s.value = p.style; if (s.value !== p.style) s.value = 'komp';
  s.addEventListener('change', ()=>{ p.style = s.value; changed(); });
  return h('label', {class:'ctl'}, h('span', {class:'ctl-l'}, T.playStyleInPart), s); }
/* Mini keyboard C3–B5 showing the voiced notes; notes kept from the previous chord get a dot */
function miniKeys(notes, held){
  const lo = 48, hi = 83, W = 10, BLK = [1,3,6,8,10], whites = [], blacks = [];
  let x = 0;
  for (let m = lo; m <= hi; m++){
    if (BLK.includes(m % 12)) blacks.push([m, x - 3.2]); else { whites.push([m, x]); x += W; } }
  const ns = 'http://www.w3.org/2000/svg', svg = document.createElementNS(ns, 'svg');
  svg.setAttribute('viewBox', `0 0 ${x} 36`); svg.setAttribute('class', 'mk'); svg.setAttribute('aria-hidden', 'true');
  const rect = (m, rx, w, hgt, cls) => { const r = document.createElementNS(ns, 'rect');
    Object.entries({x:rx, y:0, width:w, height:hgt, rx:1.4, class:cls + (notes.includes(m) ? ' on' : '')}).forEach(([k, v])=>r.setAttribute(k, v)); svg.append(r);
    if (held.includes(m)){ const c = document.createElementNS(ns, 'circle');
      Object.entries({cx:rx + w/2, cy:hgt - 5, r:1.9, class:'held'}).forEach(([k, v])=>c.setAttribute(k, v)); svg.append(c); } };
  whites.forEach(([m, wx])=>rect(m, wx + .3, W - .6, 36, 'w'));
  blacks.forEach(([m, bx])=>rect(m, bx, 6.4, 22, 'b'));
  return svg; }
function bassSelect(ch, label, onChange){
  const s = h('select', {'aria-label':label}, h('option', {value:''}, T.bassRoot));
  if (ch){ const tones = chordTones(ch), iv = QUALS[ch.q].iv, NAMES = T.intervalNames;
    s.append(h('optgroup', {label:T.chordTonesGrp}, tones.slice(1).map((t, k)=>h('option', {value:t}, `/${chordTxt(t)} (${NAMES[iv[k+1][1]] || iv[k+1][1]})`))));
    s.append(h('optgroup', {label:T.otherBass}, [...(ch.bass && !ROOTS.includes(ch.bass) && !tones.includes(ch.bass) ? [ch.bass] : []), ...ROOTS.filter(r=>!tones.some(t=>pcOf(t) === pcOf(r)))].map(r=>h('option', {value:r}, '/' + chordTxt(r))))); }
  s.value = ch && ch.bass ? ch.bass : ''; s.disabled = !ch; s.addEventListener('change', ()=>onChange(s.value)); return s; }
let chordSel = {b:0, i:0};
function renderChords(panel){
  const p = P(), c = state.chords, key = partKey(p), bars = p.bars;
  let slots = chordSlots(p);
  let k0 = slots.findIndex(s=>s.b === chordSel.b && s.i === chordSel.i); if (k0 < 0){ k0 = 0; chordSel = {b:0, i:0}; }
  const N = slots.length;
  const around = k => N < 2 ? {prev:null, next:null} : {prev:slots[(k - 1 + N) % N].ch, next:slots[(k + 1) % N].ch};
  const prev = ch => { const v = bestVoicing(ch, null); audition((g,t)=>{ v.forEach(m=>playChordNote(g, {midi:m + 12*c.octave, len:8, vel:.7}, t)); if (ch.bass) playSynth(g, lowNote(ch.bass, 0) + 12, t, .6, .7, state.bass.params, g.ch.bass.input); }); };
  const sevFlavor = () => { const f = slots.map(s=>s.ch).filter(Boolean); return f.length ? f.filter(isSeventh).length * 2 >= f.length : !!c.sev; };
  const apply = (k, ch, opts={}) => { const s = slots[k]; p.chords[s.b][s.i] = ch ? validChord(ch) : null; changed();
    if (opts.advance && k + 1 < N && !slots[k + 1].ch) chordSel = {b:slots[k+1].b, i:slots[k+1].i}; render(); if (ch && !opts.silent) prev(p.chords[s.b][s.i]); };
  const desc = T.chordsDesc(p.name, keyLabel(key), !!p.key);
  panel.append(head(h('span', {}, T.chordsTitle, partTag()), desc,
    seg({label:T.sound, value:c.sound, options:CHORD_SOUNDS, onChange:v=>{ c.sound = v; changed(); }}),
    styleSel(p),
    slider({label:T.brightness, min:0, max:1, step:.01, value:c.bright, reset:.5, fmt:fmtPct, onInput:v=>{ c.bright = v; saveSoon(); }}),
    seg({label:T.octave, value:c.octave, options:[[-1,'−1'],[0,'0'],[1,'+1']], onChange:v=>{ c.octave = +v; changed(); }}),
    seg({label:T.rootInBass, value:c.bass ? 1 : 0, options:[[0,T.off],[1,T.on]], onChange:v=>{ c.bass = v == 1; changed(); }})));
  panel.append(h('div', {}, h('p', {class:'sub', style:'margin-bottom:8px'}, T.progsIn(keyLabel(key))),
    h('div', {class:'progs'}, PROGS[key.mode].map(pg=>{ const chs = progChords(key, pg);
      return h('button', {type:'button', class:'chip', title:chs.map(chordName).join(' – '), onclick:()=>{ setBars(p, chs); chordSel = {b:0, i:0}; changed(); render(); }}, chs.map(x=>romanOf(x, key)).join(' – ')); }))));
  const voiced = voiceLoop(slots.map(s=>s.ch), N);
  const grid = h('div', {class:'cgrid'}), halves = [];
  const brain = h('section', {class:'brain', 'aria-live':'polite'});
  const select = k => { const s = slots[k]; if (chordSel.b === s.b && chordSel.i === s.i) return; chordSel = {b:s.b, i:s.i};
    halves.forEach((el, j)=>{ el.classList.toggle('sel', j === k); el.setAttribute('aria-pressed', String(j === k)); }); renderBrain(); };
  for (let b = 0; b < bars; b++){
    const cs = p.chords[b], split = cs.length > 1;
    const card = h('div', {class:'ccard' + (split ? ' split' : '')},
      h('div', {class:'cc-top'}, h('span', {class:'cc-bar'}, T.barN(b+1)),
        h('button', {type:'button', class:'cc-split', title:split ? T.oneChord : T.twoChords, onclick:()=>{
          if (split){ p.chords[b] = [cs[0]]; chordSel = {b, i:0}; } else { p.chords[b] = [cs[0], cs[0] ? {root:cs[0].root, q:cs[0].q} : null]; chordSel = {b, i:1}; }
          changed(); render(); }}, split ? T.merge : T.split)));
    const row = h('div', {class:'cc-halves'});
    cs.forEach((ch, i) => {
      const k = slots.findIndex(s=>s.b === b && s.i === i), {next} = around(k), a = analyze(ch, key, next);
      const pv = voiced[(k - 1 + N) % N] || [], v = voiced[k] || [];
      const setChord = (root, q, bass) => apply(k, root ? {root, q:q || 'maj', bass} : null);
      const sym = ch ? h('button', {type:'button', class:'cc-sym', title:T.listen, onclick:e=>{ e.stopPropagation(); prev(ch); }}, ...symEl(ch)) : h('div', {class:'cc-sym empty'}, '—');
      const el = h('div', {class:'chalf' + (k === k0 ? ' sel' : ''), style:fnVar(a), role:'button', tabindex:'0', 'aria-pressed':String(k === k0),
          'aria-label':T.selectBar(b+1, split ? i + 1 : 0),
          onclick:()=>select(k), onkeydown:e=>{ if ((e.key === 'Enter' || e.key === ' ') && e.target === el){ e.preventDefault(); select(k); } }},
        h('div', {class:'cc-top'}, h('span', {class:'cc-half'}, split ? T.halfLbl(i) : ''), h('span', {class:'cc-rn'}, ch ? romanFull(ch, key) : '')),
        sym, h('div', {class:'cc-fn'}, a ? a.label : T.rest),
        ch ? miniKeys(v, N > 1 && !(k === 0 && !slots[N-1].ch) ? v.filter(m=>pv.includes(m)) : []) : h('div', {class:'mk-empty'}),
        h('div', {class:'cc-tones'}, ch ? chordTones(ch).join(' · ') : ''),
        h('div', {class:'cc-sel'},
          sel({bare:true, label:T.rootBar(b+1), value:ch ? ch.root : '', options:[['','—'], ...(ch && !ROOTS.includes(ch.root) ? [[ch.root, chordTxt(ch.root)]] : []), ...ROOTS.map(r=>[r, chordTxt(r)])], onChange:v=>setChord(v, ch?.q)}),
          sel({bare:true, label:T.typeBar(b+1), value:ch ? ch.q : 'maj', options:Object.entries(QUALS).map(([kq,q])=>[kq, chordTxt(q.lbl)]), onChange:v=>setChord(ch ? ch.root : scaleNames(key)[0], v)}),
          bassSelect(ch, T.bassBar(b+1), v=>setChord(ch.root, ch.q, v || undefined))));
      halves[k] = el; row.append(el); });
    card.append(row); grid.append(card); }
  panel.append(grid, brain);

  const bchip = (ch, why, onclick, extra='') => { const a = analyze(ch, key, null);
    return h('button', {type:'button', class:'bchip' + extra, style:fnVar(a), title:why ? `${chordName(ch)} – ${why}` : chordName(ch), onclick},
      h('span', {class:'rn'}, romanOf(ch, key)), h('b', {}, ...symEl(ch)), why ? h('small', {}, why) : null); };
  function fillEmpty(random){
    const sev = random ? !!c.sev : sevFlavor();
    if (random){ for (let b = 0; b < bars; b++) p.chords[b] = [null]; p.chords[0] = [diatonicChords(key, sev)[0]]; slots = chordSlots(p); }
    const n = slots.length;
    for (let k = 0; k < n; k++){ if (slots[k].ch) continue;
      const pr = n > 1 ? slots[(k - 1 + n) % n].ch : null, nx = n > 1 ? slots[(k + 1) % n].ch : null;
      const opts = suggestFor(pr, nx, null, key, sev); if (!opts.length) continue;
      const pick = random ? pickWeighted(opts.slice(0, 4)) : opts[0];
      p.chords[slots[k].b][slots[k].i] = {...pick.ch}; slots[k].ch = pick.ch; }
    changed(); render(); toast(random ? T.newProg(slotChordText(p).join(' – ')) : T.filled); }
  function renderBrain(){
    brain.replaceChildren();
    const k = slots.findIndex(s=>s.b === chordSel.b && s.i === chordSel.i), s = slots[k], ch = s.ch, {prev:pr, next:nx} = around(k), sev = c.sev;
    const empties = slots.some(x=>!x.ch);
    brain.append(h('div', {class:'brain-h'},
      h('h3', {}, T.brain, h('span', {class:'brain-bar'}, T.brainBar(s.b+1, p.chords[s.b].length > 1 ? s.i + 1 : 0))),
      h('div', {class:'brain-act'},
        h('button', {type:'button', class:'btn', disabled:!empties, title:T.fillEmptyTitle, onclick:()=>fillEmpty(false)}, T.fillEmpty),
        h('button', {type:'button', class:'btn', title:T.surpriseTitle, onclick:()=>fillEmpty(true)}, T.surprise),
        h('button', {type:'button', class:'btn ghost', disabled:!H.undo.length, onclick:undo}, T.undoBtn))));
    brain.append(h('div', {class:'brow'},
      h('div', {class:'brow-h'}, h('p', {class:'sub'}, T.chordsIn(keyLabel(key))),
        seg({label:T.chordType, value:sev ? 1 : 0, options:[[0,T.triads],[1,T.sevenths]], onChange:v=>{ c.sev = v == 1; saveSoon(); renderBrain(); }})),
      h('div', {class:'bchips'}, diatonicChords(key, sev).map(d=>bchip(d, '', ()=>apply(k, d, {advance:true}), sameChord(d, ch) ? ' cur' : '')))));
    const sugg = suggestFor(pr, nx, ch, key, sevFlavor());
    const title = pr ? (nx && !ch ? T.fitsBetween(chordName(pr), chordName(nx)) : T.fitsAfter(chordName(pr))) : T.goodStarts;
    brain.append(h('div', {class:'brow'}, h('p', {class:'sub'}, title),
      h('div', {class:'bchips'}, sugg.map(sg=>bchip(sg.ch, sg.why, ()=>apply(k, sg.ch, {advance:true}))))));
    if (ch){ const subs = substitutesFor(ch, pr, nx, key);
      if (subs.length) brain.append(h('div', {class:'brow'}, h('p', {class:'sub'}, T.replaceWith(chordName(ch))),
        h('div', {class:'bchips'}, subs.map(sb=>bchip(sb.ch, sb.why, ()=>apply(k, sb.ch)))))); }
    brain.append(h('div', {class:'legend'}, ['T','S','D','X'].map(f=>h('span', {style:`--fnc:var(--fn-${f})`}, f === 'X' ? T.fnLegendX : FN_NAME[f])),
      h('span', {class:'lg-held'}, T.heldDot))); }
  renderBrain();
  let last = -1;
  currentPanel = {setStep(st){ const k = st >= 0 ? slots.findIndex(s=>st >= s.start && st < s.start + s.len) : -1; if (k === last) return; halves[last]?.classList.remove('ph'); halves[k]?.classList.add('ph'); last = k; }}; }

/* ---------- Sampler ---------- */
function padName(i){ const pd = state.sampler.pads[i]; return pd.src === 'user' ? (S.userBuf[i] ? pd.name : pd.name || T.emptySlot) : BUILTIN[pd.src]; }
let loadPadIndex = 0;
function renderSampler(panel){
  const p = P(), sm = state.sampler, pd = sm.pads[sm.sel];
  panel.append(head(h('span', {}, T.samplerTitle, partTag()), T.samplerDesc));
  const pads = h('div', {class:'pads'});
  sm.pads.forEach((x, i) => { const empty = x.src === 'user' && !S.userBuf[i];
    const b = h('button', {type:'button', class:'pad' + (i === sm.sel ? ' sel' : '') + (empty ? ' empty' : '')},
      h('span', {class:'pad-n'}, padName(i)), h('span', {class:'pad-k'}, h('span', {}, T.padN(i+1)), h('span', {}, x.mode === 'bar' ? T.padLoop : empty ? T.padLoad : '')));
    b.addEventListener('click', ()=>{ const same = sm.sel === i; sm.sel = i; saveSoon();
      if (empty && !needVip('samples')){ loadPadIndex = i; $('#audioFile').dataset.target = 'pad'; $('#audioFile').click(); }
      else { audition((g,t)=>playSample(g, i, t)); b.classList.add('hit'); setTimeout(()=>b.classList.remove('hit'), 140); }
      if (!same) render(); });
    pads.append(b); });
  panel.append(pads);
  panel.append(h('div', {class:'ctls'},
    h('div', {class:'ctl'}, h('span', {class:'ctl-l'}, T.selPad), h('b', {style:'grid-column:1/-1;font:600 15px var(--f-display)'}, `${sm.sel+1} · ${padName(sm.sel)}`)),
    slider({label:T.pitch, min:-12, max:12, step:1, value:pd.pitch, reset:0, fmt:v=>signed(v, T.semi), onInput:v=>{ pd.pitch = v; saveSoon(); }, onChange:()=>audition((g,t)=>playSample(g, sm.sel, t))}),
    slider({label:T.level, min:-30, max:6, step:.5, value:pd.db, reset:0, fmt:fmtDb, onInput:v=>{ pd.db = v; saveSoon(); }}),
    seg({label:T.playback, value:pd.mode, options:[['one',T.oneShot],['bar',T.loopBar]], onChange:v=>{ pd.mode = v; saveSoon(); render(); }}),
    vipBadge(h('button', {class:'btn', onclick:vipGate('samples', ()=>{ loadPadIndex = sm.sel; $('#audioFile').dataset.target = 'pad'; $('#audioFile').click(); })}, T.loadFile)),
    h('button', {class:'btn warn', onclick:()=>{ p.pads.forEach(r=>r.fill(0)); changed(); render(); }}, T.clearPattern)));
  const g = stepGrid(sm.pads.map((x, i)=>({label:`${i+1} ${padName(i)}`, cells:p.pads[i], audition:()=>audition((gg,t)=>playSample(gg, i, t))})), p, (ri, slot)=>{
    const a = p.pads[ri]; a[slot] = a[slot] ? 0 : 1; if (a[slot]) audition((gg,t)=>playSample(gg, ri, t)); changed(); });
  panel.append(h('div', {class:'roll-box'}, h('div', {class:'roll-tools'}, zoomCtl()), g.el)); currentPanel = {setStep:g.setStep}; }

/* ---------- Recording ---------- */
function showMicHelp(on){ const n = $('#micHelp'); if (n) n.hidden = !on; S.micBlocked = on; }
function setCalibUI(on){ const b = $('#calBtn'); if (b){ b.disabled = on; b.textContent = on ? T.measuring : T.measure; } }
function updateRecUI(){
  const b = $('#recBtn'), st = $('#recStat'); if (!b) return;
  const r = S.rec; b.setAttribute('aria-pressed', String(!!r));
  st.className = 'recstat' + (r ? (r.state === 'rec' ? ' live' : ' armed') : '');
  let main, sub;
  const n = S.takes.filter(t=>t.part === P().id).length;
  if (!r){ main = !S.input ? T.micOff : S.pending.length ? T.savingTake : T.ready;
    sub = !S.input ? T.micFirst :
      S.playing ? T.nextPass : state.audio.countIn ? T.afterCount : T.rightAway; }
  else if (r.state === 'armed'){ main = S.step < 0 || !S.playing ? T.countIn : T.waitBar1; sub = T.pressCancel; }
  else { main = T.recording(n + S.pending.length + 1, P().name); sub = state.audio.loopRec ? T.loopRecOn : T.loopRecOff; }
  st.firstChild.textContent = main; st.lastChild.textContent = sub; }
function drawWave(){
  const cv = $('#waveCv'); if (!cv) return;
  const p = P(), box = cv.parentElement, dpr = window.devicePixelRatio || 1, W = box.clientWidth, H = box.clientHeight;
  cv.width = W*dpr; cv.height = H*dpr; const x = cv.getContext('2d'); x.scale(dpr, dpr); x.clearRect(0, 0, W, H);
  const cs = getComputedStyle(document.documentElement), col = cs.getPropertyValue('--t-audio').trim(), line = cs.getPropertyValue('--line').trim(), line2 = cs.getPropertyValue('--line-2').trim();
  const total = partLen(p), beat = MET().beat, n = spb();
  for (let s = beat; s < total; s += beat){ x.fillStyle = s % n ? line : line2; x.fillRect(Math.round(s/total*W), 0, 1, H); }
  const tk = takeOf(p); $('#waveEmpty').hidden = !!tk; if (!tk) return;
  const d = tk.buf.getChannelData(0), sr = tk.buf.sampleRate, loop = stepDur()*total, off = state.audio.offsetMs/1000;
  x.fillStyle = col; const mid = H/2;
  for (let px = 0; px < W; px++){ const t0 = px/W*loop - off, t1 = (px+1)/W*loop - off; const i0 = Math.max(0, Math.floor(t0*sr)), i1 = Math.min(d.length, Math.floor(t1*sr));
    if (i1 <= i0) continue; let mn = 1, mx = -1; for (let i = i0; i < i1; i += Math.max(1, (i1-i0) >> 6)){ const v = d[i]; if (v < mn) mn = v; if (v > mx) mx = v; }
    x.fillRect(px, mid - mx*mid*.92, 1, Math.max(1, (mx - mn)*mid*.92)); } }
function renderAudio(panel){
  const A = state.audio, p = P();
  panel.append(head(h('span', {}, T.recTitle, partTag()), T.recDesc));
  const recBtn = h('button', {type:'button', id:'recBtn', class:'recbtn', 'aria-pressed':'false', 'aria-label':T.record}, h('i'));
  recBtn.addEventListener('click', toggleRec);
  panel.append(h('div', {class:'recbar'}, recBtn,
    h('div', {id:'recStat', class:'recstat'}, T.ready, h('small', {}, '')),
    h('div', {class:'ctl'}, h('span', {class:'ctl-l'}, T.inLevel), h('div', {class:'inmeter', style:'grid-column:1/-1'}, h('i', {id:'inMeter'})))));
  panel.append(h('p', {class:'notice', id:'micHelp', hidden:!S.micBlocked}, h('b', {}, T.micBlockedB), T.micBlockedT));
  panel.append(h('div', {class:'ctls'},
    seg({label:T.countInLbl, value:A.countIn ? 1 : 0, options:[[0,T.off],[1,T.oneBar]], onChange:v=>{ A.countIn = v == 1; saveSoon(); updateRecUI(); }}),
    seg({label:T.recLbl, value:A.loopRec ? 1 : 0, options:[[0,T.onePass],[1,T.passOnPass]], onChange:v=>{ A.loopRec = v == 1; saveSoon(); updateRecUI(); }}),
    seg({label:T.monitor, value:A.monitor ? 1 : 0, options:[[0,T.off],[1,T.on]], onChange:v=>setMonitor(v == 1)})));
  const mine = S.takes.filter(t=>t.part === p.id);
  const takes = h('div', {class:'takes'}, h('span', {class:'ctl-l', style:'margin-right:4px'}, T.takesIn(p.name)));
  if (!mine.length) takes.append(h('span', {class:'lat'}, T.noneYet));
  mine.forEach(tk => takes.append(h('button', {type:'button', class:'take', 'aria-pressed':String(tk.id === p.take), onclick:()=>{ p.take = tk.id; saveSoon(); render(); }}, tk.name)));
  if (mine.length) takes.append(h('button', {class:'btn ghost', style:'height:32px', onclick:()=>{ p.take = null; saveSoon(); render(); }}, T.none));
  const selTk = takeOf(p); if (selTk) takes.append(h('button', {class:'btn warn', style:'height:32px', onclick:()=>{ deleteTake(selTk); render(); }}, T.delSelected));
  takes.append(vipBadge(h('button', {class:'btn', style:'height:32px', onclick:vipGate('rec', ()=>{ $('#audioFile').dataset.target = 'audio'; $('#audioFile').click(); })}, T.importFile)));
  panel.append(takes);
  panel.append(h('div', {class:'wave'}, h('canvas', {id:'waveCv'}), h('div', {class:'wph', id:'wavePh'}), h('div', {class:'wempty', id:'waveEmpty'}, T.noTake)));
  panel.append(h('div', {class:'ctls'},
    h('div', {class:'ctl'}, h('span', {class:'ctl-l'}, T.sysLatency),
      h('span', {class:'lat', style:'grid-column:1/-1'}, A.latencyMs != null ? h('b', {}, A.latencyMs + ' ms') : T.notMeasured, A.latencyMs != null ? T.measured : '')),
    h('button', {class:'btn', id:'calBtn', onclick:calibrate}, T.measure),
    slider({label:T.fineTune, min:-150, max:150, step:1, value:A.offsetMs, reset:0, fmt:v=>signed(v, ' ms'), onInput:v=>{ A.offsetMs = v; saveSoon(); drawWave(); }})));
  panel.append(h('p', {class:'notice'}, T.latencyNote));
  updateRecUI(); requestAnimationFrame(drawWave);
  const wph = $('#wavePh', panel);
  currentPanel = {setStep(st){ if (st < 0){ wph.style.opacity = 0; return; } wph.style.opacity = .7; wph.style.left = (st/partLen(p)*100) + '%'; }}; }

/* ---------- Mixer ---------- */
function renderMixer(panel){
  panel.append(head(T.mixTitle, T.mixDesc));
  const mixer = h('div', {class:'mixer'});
  for (const t of TRACKS){ const m = state.mix[t.id];
    const msBtn = (k, txt, title) => { const b = h('button', {type:'button', class:'ms ' + k, title, 'aria-pressed':String(m[k === 'm' ? 'mute' : 'solo'])}, txt);
      b.addEventListener('click', ()=>{ const f = k === 'm' ? 'mute' : 'solo'; m[f] = !m[f]; b.setAttribute('aria-pressed', String(m[f])); mixChanged(); renderTabs(); }); return b; };
    mixer.append(h('div', {class:'strip', style:`--tc:var(--t-${t.id})`},
      h('div', {class:'strip-h'}, h('b', {}, t.name), h('div', {class:'row', style:'gap:4px'}, msBtn('m', 'M', T.mute), msBtn('s', 'S', T.solo))),
      h('div', {class:'smeter'}, h('i', {'data-meter':t.id})),
      slider({label:T.level, min:-40, max:6, step:.5, value:m.db, reset:0, fmt:fmtDb, onInput:v=>{ m.db = v; mixChanged(); }}),
      slider({label:T.pan, min:-1, max:1, step:.01, value:m.pan, reset:0, fmt:fmtPan, onInput:v=>{ m.pan = v; mixChanged(); }}),
      h('div', {class:'eq'}, [['low',T.eqLow],['mid',T.eqMid],['high',T.eqHigh]].map(([k, l])=>slider({label:l, min:-12, max:12, step:.5, value:m[k], reset:0, fmt:v=>signed(v), onInput:v=>{ m[k] = v; mixChanged(); }}))),
      slider({label:T.reverb, min:0, max:1, step:.01, value:m.rev, reset:0, fmt:fmtPct, onInput:v=>{ m.rev = v; mixChanged(); }}),
      slider({label:T.delay, min:0, max:1, step:.01, value:m.del, reset:0, fmt:fmtPct, onInput:v=>{ m.del = v; mixChanged(); }}))); }
  const fx = state.fx;
  mixer.append(h('div', {class:'strip master', style:'--tc:var(--t-mix)'},
    h('div', {class:'strip-h'}, h('b', {}, T.master)), h('div', {class:'smeter'}, h('i', {'data-meter':'master'})),
    slider({label:T.masterLevel, min:-24, max:6, step:.5, value:fx.master, reset:0, fmt:fmtDb, onInput:v=>{ fx.master = v; mixChanged(); }}),
    seg({label:T.comp, value:fx.comp ? 1 : 0, options:[[0,T.off],[1,T.on]], onChange:v=>{ fx.comp = v == 1; mixChanged(); }}),
    slider({label:T.revLen, min:.4, max:6, step:.1, value:fx.revSize, reset:2.2, fmt:v=>v.toFixed(1) + ' s', onChange:v=>{ fx.revSize = v; mixChanged(); }}),
    sel({label:T.delayTime, value:fx.delayDiv, options:DELAY_DIVS, onChange:v=>{ fx.delayDiv = v; mixChanged(); }}),
    slider({label:T.delayFb, min:0, max:.85, step:.01, value:fx.delayFb, reset:.32, fmt:fmtPct, onInput:v=>{ fx.delayFb = v; mixChanged(); }}),
    slider({label:T.delayTone, min:600, max:12000, step:10, value:fx.delayTone, reset:3800, fmt:fmtHz, onInput:v=>{ fx.delayTone = v; mixChanged(); }})));
  panel.append(mixer); }

/* ============================================================
   SHELL: song strip, tabs, transport, meters, modals
   ============================================================ */
let meterEls = {};
function collectMeters(){ meterEls = {}; document.querySelectorAll('[data-meter]').forEach(el=>{ (meterEls[el.dataset.meter] ||= []).push(el); }); }
/* Strip under the transport: play mode, part selector, part length/key and a map of the whole song */
function renderStrip(){
  const el = $('#songStrip'); el.textContent = '';
  const p = P(), labels = blockLabels(), tl = timeline();
  const mode = h('div', {class:'seg', role:'group', 'aria-label':T.whatToPlay},
    [['part',T.playPart],['song',T.playSong]].map(([v, t])=>h('button', {type:'button', class:'seg-b', 'aria-pressed':String(state.play === v), title:v === 'part' ? T.playPartTitle : T.playSongTitle, onclick:()=>setPlayMode(v)}, t)));
  const chips = h('div', {class:'pchips', role:'group', 'aria-label':T.choosePart});
  state.parts.forEach((x, i)=>chips.append(h('button', {type:'button', class:'pchip' + (i === state.cur ? ' cur' : ''), style:`--pc:var(--p${x.color})`, 'data-pid':x.id, 'aria-pressed':String(i === state.cur), onclick:()=>selectPart(i)}, x.name)));
  chips.append(newPartSelect('pchip-new'));
  const keySel = keyOptions(true); keySel.value = p.key ? keyId(p.key) : ''; keySel.id = 'partKey'; keySel.setAttribute('aria-label', T.keyInPart);
  keySel.addEventListener('change', ()=>{ if (!keySel.value) p.key = null; else { const [tonic, mode] = keySel.value.split('|'); p.key = {tonic, mode}; } changed(); render(); });
  const bars = sel({id:'partBars', label:T.barsInPart, value:p.bars, options:[1,2,4,8].map(n=>[n, T.barsOpts(n)]), onChange:v=>{ p.bars = +v; changed(); render(); }});
  el.append(h('div', {class:'ss-row'},
    h('div', {class:'ss-mode'}, h('span', {class:'ctl-l'}, T.playLbl), mode),
    chips,
    h('div', {class:'ss-set'}, bars, h('label', {class:'ctl'}, h('span', {class:'ctl-l'}, T.keyInPart), keySel))));
  const mini = h('div', {class:'mini', id:'mini', role:'list', 'aria-label':T.arrangement});
  state.arr.forEach((a, ai)=>{ const x = partById(a.part); if (!x) return;
    mini.append(h('button', {type:'button', role:'listitem', class:'mb' + (ai === state.arrSel ? ' sel' : '') + (x.id === p.id ? ' cur' : ''), 'data-ai':String(ai),
      style:`--pc:var(--p${x.color});flex-grow:${partLen(x)*a.reps}`, title:T.blockTitle(labels[ai], x.bars*a.reps), onclick:()=>selectBlock(ai)},
      h('span', {}, labels[ai]), a.reps > 1 ? h('small', {}, '×' + a.reps) : null)); });
  if (!state.arr.length) mini.append(h('span', {class:'mini-empty'}, T.arrEmptyShort));
  mini.append(h('i', {class:'mini-ph', id:'miniPh'}));
  el.append(mini); updateLive(); }
function updateLive(){
  const playingPid = S.playing && S.cur ? S.cur.pid : null;
  document.querySelectorAll('#mini .mb').forEach(b=>b.classList.toggle('live', S.playing && S.song && +b.dataset.ai === S.liveAi));
  document.querySelectorAll('.pchip[data-pid]').forEach(b=>b.classList.toggle('live', !!playingPid && b.dataset.pid === playingPid));
  const ph = $('#miniPh'); if (ph && !(S.playing && S.song)) ph.style.opacity = 0; }
function renderTabs(){
  const nav = $('#tabs'); nav.textContent = '';
  const anySolo = TRACKS.some(t=>state.mix[t.id].solo);
  nav.append(h('div', {class:'tab' + (state.view === 'song' ? ' active' : ''), style:'--tc:var(--t-song)'},
    h('button', {type:'button', class:'tab-b', 'aria-current':state.view === 'song' ? 'page' : null, onclick:()=>setView('song')}, h('span', {class:'tab-n'}, T.songTab), h('span', {class:'led'}, h('i', {'data-meter':'master'})))));
  for (const t of TRACKS){ const m = state.mix[t.id];
    const ms = (f, txt, title) => { const b = h('button', {type:'button', class:'ms ' + (f === 'mute' ? 'm' : 's'), title, 'aria-label':`${title} ${t.name}`, 'aria-pressed':String(m[f])}, txt);
      b.addEventListener('click', ()=>{ m[f] = !m[f]; mixChanged(); renderTabs(); if (state.view === 'mixer') render(); }); return b; };
    nav.append(h('div', {class:'tab' + (state.view === t.id ? ' active' : ''), style:`--tc:var(--t-${t.id})` + (m.mute || (anySolo && !m.solo) ? ';opacity:.62' : '')},
      h('button', {type:'button', class:'tab-b', 'aria-current':state.view === t.id ? 'page' : null, onclick:()=>setView(t.id)}, h('span', {class:'tab-n'}, t.name), h('span', {class:'led'}, h('i', {'data-meter':t.id}))),
      ms('mute', 'M', T.mute), ms('solo', 'S', T.solo))); }
  nav.append(h('div', {class:'tab' + (state.view === 'mixer' ? ' active' : ''), style:'--tc:var(--t-mix)'},
    h('button', {type:'button', class:'tab-b', 'aria-current':state.view === 'mixer' ? 'page' : null, onclick:()=>setView('mixer')}, h('span', {class:'tab-n'}, T.mixerTab), h('span', {class:'led'}, h('i', {'data-meter':'master'})))));
  collectMeters(); }
function setView(v){ state.view = v; saveSoon(); render(); window.scrollTo({top:0}); }
function render(){
  renderStrip(); renderTabs(); const ed = $('#editor'); ed.textContent = '';
  const v = state.view, p = h('section', {class:'panel', style:`--tc:var(--t-${v === 'mixer' ? 'mix' : v})`}); ed.append(p);
  currentPanel = {setStep(){}};
  ({song:renderSong, drums:renderDrums, bass:renderBass, synth:renderSynth, chords:renderChords, sampler:renderSampler, audio:renderAudio, mixer:renderMixer})[v](p);
  collectMeters(); $('#lcdSig').textContent = state.meter; if (!S.playing) setLcd(null);
  if (S.playing && S.cur && S.cur.pid === P().id) currentPanel.setStep(S.cur.pos); }
function setLcd(it){
  const lcd = $('#lcd'), pos = $('#lcdPos'), part = $('#lcdPart');
  if (!it){ lcd.classList.remove('count'); pos.textContent = '1.1.1'; part.textContent = P().name; return; }
  if (it.pos < 0){ lcd.classList.add('count'); const pib = it.pos + spb(); pos.textContent = '−' + (Math.ceil((spb() - pib)/(state.meter === '6/8' ? 2 : 4))); part.textContent = T.countInLcd; return; }
  const n = spb(), pib = it.pos % n, d = state.meter === '6/8' ? 2 : 4;
  lcd.classList.remove('count'); pos.textContent = `${Math.floor(it.pos/n) + 1}.${Math.floor(pib/d) + 1}.${pib % d + 1}`;
  const x = partById(it.pid); part.textContent = it.ai >= 0 ? blockLabels()[it.ai] : x ? x.name : ''; }
function updatePlayBtn(){
  const b = $('#btnPlay'); b.setAttribute('aria-pressed', String(S.playing)); b.setAttribute('aria-label', S.playing ? T.stop : T.play);
  $('#icoPlay').innerHTML = S.playing ? '<rect x="4" y="4" width="10" height="10" rx="1.5" fill="currentColor"/>' : '<path d="M5 3.2v11.6c0 .6.7 1 1.2.7l9-5.8a.8.8 0 0 0 0-1.4l-9-5.8C5.7 2.2 5 2.6 5 3.2z" fill="currentColor"/>'; }
/* Light/dark mode: the choice is stored per browser; without a choice the studio uses BRAND.defaultTheme, or else follows the system. Hidden when BRAND.themeToggle is false. */
const ICO_SUN = '<svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><circle cx="9" cy="9" r="3.4" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M9 1.8v1.8M9 14.4v1.8M1.8 9h1.8M14.4 9h1.8M3.9 3.9l1.3 1.3M12.8 12.8l1.3 1.3M3.9 14.1l1.3-1.3M12.8 5.2l1.3-1.3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>';
const ICO_MOON = '<svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><path d="M14.8 11.2A6.2 6.2 0 0 1 6.8 3.2a6.2 6.2 0 1 0 8 8z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>';
function curTheme(){ return document.documentElement.dataset.theme || BRAND.defaultTheme || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'); }
function syncThemeBtn(){ const b = $('#btnTheme'); if (!b || b.hidden) return; const dark = curTheme() === 'dark', l = dark ? T.toLight : T.toDark;
  b.innerHTML = dark ? ICO_SUN : ICO_MOON; b.title = l; b.setAttribute('aria-label', l); }
function toggleTheme(){ const next = curTheme() === 'dark' ? 'light' : 'dark'; document.documentElement.dataset.theme = next;
  try { localStorage.setItem('studio-theme', next); } catch(e){}
  syncThemeBtn(); render(); if (state.view === 'audio') drawWave(); }
function updateUndoUI(){ const u = $('#btnUndo'), r = $('#btnRedo'); if (u) u.disabled = !H.undo.length; if (r) r.disabled = !H.redo.length; }
const meterBuf = new Float32Array(512);
function frame(){
  requestAnimationFrame(frame);
  if (!S.ctx) return;
  if (S.playing){ const now = S.ctx.currentTime; let cur = null; while (S.visQueue.length && S.visQueue[0].time <= now) cur = S.visQueue.shift();
    if (cur){ S.cur = cur; setLcd(cur);
      currentPanel.setStep(cur.pos >= 0 && cur.pid === P().id ? cur.pos : -1);
      if (cur.ai !== S.liveAi){ S.liveAi = cur.ai; updateLive(); if (state.view === 'song') currentPanel.setStep(); }
      const ph = $('#miniPh');
      if (ph && S.song && cur.gpos != null){ const tl = timeline(); ph.style.opacity = 1; ph.style.left = (cur.gpos/Math.max(1, tl.total)*100) + '%'; }
      if (cur.pos === 0 && S.rec) updateRecUI(); } }
  const read = an => { an.getFloatTimeDomainData(meterBuf); let pk = 0; for (let i = 0; i < meterBuf.length; i++){ const v = Math.abs(meterBuf[i]); if (v > pk) pk = v; } return pk; };
  for (const id of [...TRACKS.map(t=>t.id), 'master']){ const els = meterEls[id]; if (!els) continue;
    const an = id === 'master' ? S.g.masterAn : S.g.ch[id].an, pk = read(an), lv = S.levels[id] = Math.max(pk, (S.levels[id] || 0)*.88);
    const w = Math.min(100, Math.max(0, (20*Math.log10(lv + 1e-6) + 48)/48*100)); for (const el of els) el.style.width = w + '%'; }
  const im = $('#inMeter'); if (im) im.style.width = (S.input ? Math.min(100, Math.max(0, (20*Math.log10(S.input.peak + 1e-6) + 54)/54*100)) : 0) + '%'; }

function syncTopbar(){
  $('#bpm').value = state.bpm; $('#bpmUnit').textContent = MET().tempo + T.perMin; $('#meter').value = state.meter; $('#key').value = keyId(state.key);
  $('#swing').value = state.swing; $('#swingOut').textContent = state.swing + T.pct; $('#btnMetro').setAttribute('aria-pressed', String(state.metronome)); }
function loadState(s, opts={}){
  if (S.playing) stopTransport();
  state = s; evCache.clear(); persist(); resetHistory();
  syncTopbar(); if (S.g) applyMix(S.g); render();
  if (!opts.keepAudio) loadAudio(state.id); }

/* ---------- VIP ----------
   BRAND.vip is set by PHP in editions with members (ChordLink: pro/vip, Rockeskolen: vip). Without it everything is open.
   Free: all tracks and sounds, the Chord brain, parts and arrangement, playback and one project in the browser.
   Members: more projects, export (MIDI, WAV, ChordPro), chord sheet, recording with takes and own audio files in the sampler.  */
const VIP = BRAND.vip || null;
const vipOk = () => !VIP || VIP.isPro;
function needVip(what){
  if (vipOk()) return false;
  $('#vText').textContent = T.vipText[what] || T.vipText.default;
  $('#vUpgrade').href = VIP.upgradeUrl; const li = $('#vLogin'); li.href = VIP.loginUrl; li.hidden = VIP.loggedIn;
  const box = VIP.html ? VIP.html() : ''; $('#vBox').innerHTML = box; $('#vLinks').hidden = !!box;
  closeModals(); $('#vmodal').hidden = false; $('#vClose').focus(); return true; }
const vipGate = (what, fn) => (...a) => { if (!needVip(what)) return fn(...a); };
const vipBadge = el => { if (!vipOk()) el.append(h('span', {class:'vip-lock'}, T.vipBadge)); return el; };

/* ---------- Projects ---------- */
async function renderProjects(){
  const list = $('#plist'); list.textContent = '';
  persist(); const rows = await listProjects();
  if (!rows){ list.append(h('p', {class:'notice'}, T.noIdb)); return; }
  const fmtD = t => new Date(t).toLocaleString(BRAND.locale, {day:'numeric', month:'short', hour:'2-digit', minute:'2-digit'});
  for (const r of rows){
    const isCur = r.id === state.id;
    const del = twoStep(h('button', {type:'button', class:'btn ghost warn', disabled:isCur}, T.del), T.del, T.confirm, async ()=>{ await deleteProject(r.id); renderProjects(); toast(T.projDeleted); });
    list.append(h('div', {class:'pitem' + (isCur ? ' cur' : '')},
      h('div', {class:'pi-t'}, h('b', {}, r.title || T.untitled), h('span', {}, T.projMeta(r.parts, r.bars, fmtD(r.updated)))),
      h('div', {class:'pi-a'},
        isCur ? h('span', {class:'pi-open'}, T.isOpen) : h('button', {type:'button', class:'btn', onclick:()=>{ persist(); try { loadState(normalize(JSON.parse(r.state))); closeModals(); toast(T.opened(r.title)); } catch(e){ toast(T.openFailed); } }}, T.open),
        h('button', {type:'button', class:'btn ghost', onclick:vipGate('projects', async ()=>{ const s = normalize(JSON.parse(r.state)); const old = s.id; s.id = newId(); s.title = (s.title || T.untitled) + T.copySuffix;
          await copyAudio(old, s.id); await dbPut('projects', {id:s.id, title:s.title, updated:Date.now(), parts:r.parts, bars:r.bars, state:JSON.stringify(s)}); renderProjects(); toast(T.copied); })}, T.duplicate),
        del))); } }
/* Restore default: the studio as on the first visit — the example song with default sounds, mix and settings —
   opened as a new project. Saved projects, takes and own sounds are kept. */
async function startOver(){
  const replace = !vipOk(), old = state.id;
  chordSel = {b:0, i:0}; newProject(exampleState()); window.scrollTo({top:0});
  if (replace){ await deleteProject(old); toast(T.resetReplaced); } else toast(T.resetDone); }
/* Delete everything: clears this edition's current project and the whole project library (projects, takes,
   own sounds), then starts over with an empty project (Restore default is the one that loads the example song). Older storage keys from earlier versions are left alone, since another page
   on the same site may still need them; they are only read when the current key is empty, and it is written again right away. */
async function wipeAll(){
  if (S.rec) stopRecording(); if (S.playing) stopTransport();
  clearTimeout(saveTimer); saveTimer = null; S.pending = [];
  try { localStorage.removeItem(LS_KEY); } catch(e){}
  await dbDo('projects', 'readwrite', st=>st.clear()); await dbDo('audio', 'readwrite', st=>st.clear());
  S.takes = []; S.userBuf = []; chordSel = {b:0, i:0};
  loadState(blankState(), {keepAudio:true}); closeModals(); window.scrollTo({top:0}); toast(T.wipeDone); }
function newProject(s){ persist(); s.id = newId(); S.takes = []; S.userBuf = []; loadState(s, {keepAudio:true}); closeModals(); }
function closeModals(){ for (const m of document.querySelectorAll('.modal')) m.hidden = true; }

function initShell(){
  const bpm = $('#bpm');
  const setBpm = v => { v = Math.max(40, Math.min(240, Math.round(v) || 96)); state.bpm = v; bpm.value = v; if (S.g) applyMix(S.g); changed(); if (state.view === 'audio') drawWave(); if (state.view === 'song') render(); };
  bpm.addEventListener('change', ()=>setBpm(+bpm.value));
  $('#bpmDown').addEventListener('click', ()=>setBpm(state.bpm - 1)); $('#bpmUp').addEventListener('click', ()=>setBpm(state.bpm + 1));
  $('#btnMetro').addEventListener('click', ()=>{ state.metronome = !state.metronome; $('#btnMetro').setAttribute('aria-pressed', String(state.metronome)); saveSoon(); });
  $('#meter').addEventListener('change', e=>{ state.meter = e.target.value; if (S.g) applyMix(S.g); changed(); syncTopbar(); render(); toast(T.meterToast(state.meter)); });
  const keySel = $('#key'); const ko = keyOptions(false); keySel.append(...ko.childNodes);
  keySel.addEventListener('change', ()=>{ const [tonic, mode] = keySel.value.split('|'); state.key = {tonic, mode}; changed(); render(); });
  const sw = $('#swing'), swo = $('#swingOut');
  sw.addEventListener('input', ()=>{ state.swing = +sw.value; swo.textContent = state.swing + T.pct; saveSoon(); });
  $('#btnPlay').addEventListener('click', togglePlay);
  $('#btnUndo').addEventListener('click', undo); $('#btnRedo').addEventListener('click', redo);
  if (BRAND.themeToggle === false) $('#btnTheme').hidden = true; else { $('#btnTheme').addEventListener('click', toggleTheme); syncThemeBtn(); }
  document.addEventListener('keydown', e=>{
    const typing = ['INPUT','SELECT','TEXTAREA'].includes(e.target.tagName) || e.target.isContentEditable;
    const modalOpen = [...document.querySelectorAll('.modal')].some(m=>!m.hidden);
    if ((e.metaKey || e.ctrlKey) && !typing && !modalOpen){
      const k = e.key.toLowerCase();
      if (k === 'z' && !e.shiftKey){ e.preventDefault(); undo(); return; }
      if ((k === 'z' && e.shiftKey) || k === 'y'){ e.preventDefault(); redo(); return; } }
    if (e.key === 'Escape' && modalOpen){ closeModals(); return; }
    if (e.code !== 'Space' || e.repeat || modalOpen || typing || e.target.tagName === 'BUTTON') return;
    e.preventDefault(); togglePlay(); });
  // Export modal
  const modal = $('#modal'), note = $('#mNote');
  let what = 'song';
  const setWhat = v => { what = v; $('#xWhatSong').setAttribute('aria-pressed', String(v === 'song')); $('#xWhatPart').setAttribute('aria-pressed', String(v === 'part')); $('#repsWrap').hidden = v !== 'part';
    $('#xWhatPart').textContent = T.xPartNamed(P().name); };
  $('#xWhatSong').addEventListener('click', ()=>setWhat('song')); $('#xWhatPart').addEventListener('click', ()=>setWhat('part'));
  $('#btnExport').addEventListener('click', ()=>{ note.hidden = true; setWhat(state.arr.length ? 'song' : 'part'); modal.hidden = false; $('#mClose').focus(); });
  $('#mClose').addEventListener('click', closeModals);
  for (const m of document.querySelectorAll('.modal')) m.addEventListener('click', e=>{ if (e.target === m) closeModals(); });
  const reps = () => +$('#reps').value;
  const busy = (btn, fn) => async () => { if (btn.disabled) return; btn.disabled = true; const b = btn.querySelector('b'), t = b.textContent; b.textContent = T.working;
    try { await fn(); } catch(e){ note.hidden = false; note.textContent = T.wentWrong(e?.message || e); } finally { btn.disabled = false; b.textContent = t; } };
  vipBadge($('#xMidi b')); $('#xMidi').addEventListener('click', vipGate('export', busy($('#xMidi'), ()=>offerFile(projectName(what) + '.mid', buildMidi(what, reps())))));
  vipBadge($('#xWav b')); $('#xWav').addEventListener('click', vipGate('export', busy($('#xWav'), async ()=>offerFile(projectName(what) + '.wav', await renderWav(what, reps())))));
  vipBadge($('#xSheet b')); $('#xSheet').addEventListener('click', vipGate('sheet', busy($('#xSheet'), ()=>offerFile(projectName('song') + '-' + T.fileSheet + '.html', new Blob([sheetHTML()], {type:'text/html'})))));
  vipBadge($('#xPro b')); $('#xPro').addEventListener('click', vipGate('export', busy($('#xPro'), ()=>offerFile(projectName('song') + '.chopro', new Blob([chordProText()], {type:'text/plain'})))));
  $('#xSave').addEventListener('click', busy($('#xSave'), ()=>offerFile(projectName('song') + '.json', new Blob([JSON.stringify(state, null, 1)], {type:'application/json'}))));
  $('#xOpen').addEventListener('click', vipGate('projects', ()=>$('#openFile').click()));
  $('#openFile').addEventListener('change', async e=>{ const f = e.target.files[0]; e.target.value = ''; if (!f) return;
    try { const s = normalize(JSON.parse(await f.text())); newProject(s); toast(T.openedAsNew(f.name)); }
    catch(err){ note.hidden = false; note.textContent = T.notAProject; } });
  // Projects modal
  $('#btnProjects').addEventListener('click', ()=>{ $('#pmodal').hidden = false; renderProjects(); $('#pClose').focus(); });
  $('#pClose').addEventListener('click', closeModals);
  $('#pNew').addEventListener('click', vipGate('projects', ()=>{ const s = blankState(); s.key = {...state.key}; s.bpm = state.bpm; s.meter = state.meter; newProject(s); toast(T.newProjToast); }));
  $('#pDemo').addEventListener('click', vipGate('projects', ()=>{ newProject(exampleState()); toast(T.demoOpened); }));
  vipBadge($('#pNew')); vipBadge($('#pDemo'));
  // Without VIP there is only one project, so Restore default replaces it and asks first
  if (vipOk()) $('#btnReset').addEventListener('click', startOver);
  else { $('#btnReset').title = T.resetNoteOne; twoStep($('#btnReset'), T.resetBtn, T.resetConfirmOne, startOver); }
  $('#vClose').addEventListener('click', closeModals);
  twoStep($('#btnWipe'), T.wipeBtn, T.wipeConfirm, wipeAll);
  // Audio files (sampler pads + recording track)
  $('#audioFile').addEventListener('change', async e=>{ const f = e.target.files[0], target = e.target.dataset.target; e.target.value = ''; if (!f) return;
    ensureCtx();
    try { const buf = await S.ctx.decodeAudioData(await f.arrayBuffer());
      if (target === 'pad'){ const i = loadPadIndex; S.userBuf[i] = buf; const pd = state.sampler.pads[i]; pd.src = 'user'; pd.name = f.name.replace(/\.[^.]+$/, '').slice(0, 18); storePad(i, buf, pd.name); saveSoon(); render(); audition((g,t)=>playSample(g, i, t)); toast(T.loaded(f.name)); }
      else addTake(buf, f.name.replace(/\.[^.]+$/, '').slice(0, 24)); }
    catch(err){ toast(T.noAudio); } });
  window.addEventListener('resize', ()=>{ clearTimeout(window.__rz); window.__rz = setTimeout(()=>{ if (['drums','bass','synth','sampler'].includes(state.view)) render(); else if (state.view === 'audio') drawWave(); }, 200); });
  window.addEventListener('pagehide', persist);
  document.addEventListener('visibilitychange', ()=>{ if (document.hidden) persist(); });
  try { matchMedia('(prefers-color-scheme: dark)').addEventListener('change', ()=>{ syncThemeBtn(); if (state.view === 'audio') drawWave(); }); } catch(e){}
}

/* Fill the static page from BRAND and T */
function applyStaticTexts(){
  document.documentElement.lang = BRAND.lang;
  document.querySelectorAll('[data-b]').forEach(el=>{ el.textContent = BRAND[el.dataset.b]; });
  if (BRAND.badge) document.querySelector('.brand b[data-b="name"]')?.append(h('span', {class:'beta-tag', title:BRAND.badgeTitle || ''}, BRAND.badge));
  document.querySelectorAll('[data-t]').forEach(el=>{ el.textContent = T[el.dataset.t]; });
  document.querySelectorAll('[data-th]').forEach(el=>{ el.innerHTML = T[el.dataset.th]; });
  document.querySelectorAll('[data-ta]').forEach(el=>{ el.setAttribute('aria-label', T[el.dataset.ta]); });
  document.querySelectorAll('[data-tt]').forEach(el=>{ el.title = T[el.dataset.tt]; }); }

applyStaticTexts(); initShell(); syncTopbar(); resetHistory(); render(); persist(); loadAudio(state.id); requestAnimationFrame(frame);
</script>

</body>
</html>
