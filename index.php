<?php
require_once __DIR__ . '/members/config.php';
$frontUser = current_user();

// .htaccess sender alle stier som ikke finnes hit (gamle WordPress-permalenker).
// Bare selve forsiden skal svare 200; alt annet får en ekte 404 med lenker videre.
$rsPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($rsPath !== '/' && $rsPath !== '/index.php') {
    http_response_code(404);
    header('X-Robots-Tag: noindex');
?>
<!doctype html>
<html lang="no">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Side ikke funnet | Rockeskolen</title>
  <meta name="robots" content="noindex">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/includes/front.css?v=20261209-1">
</head>
<body class="rs-front">
<?php include __DIR__ . '/includes/front-header.php'; ?>
  <main>
    <section class="f-hero" aria-labelledby="f-title">
      <div class="f-wrap" style="display:block">
        <p class="f-kicker">404</p>
        <h1 id="f-title">Side ikke funnet</h1>
        <p class="f-hero-lead">Adressen finnes ikke, eller siden er flyttet.</p>
        <p style="display:flex;flex-wrap:wrap;gap:12px;margin-top:24px">
          <a class="f-button" href="/">Til forsiden</a>
          <a class="f-button f-button--ghost" href="https://portal.rockeskolen.com">Musikkportalen</a>
          <a class="f-button f-button--ghost" href="https://portal.rockeskolen.com/verktoy">Verktøy</a>
          <a class="f-button f-button--ghost" href="mailto:post@rockeskolen.com">Kontakt</a>
        </p>
      </div>
    </section>
  </main>
</body>
</html>
<?php
    exit;
}
?>
<!doctype html>
<html lang="no">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Spill. Utforsk. Lag musikk. | Rockeskolen</title>
  <meta name="description" content="Rockeskolen er en digital læringsarena for musikalsk utvikling og kreativitet.">
  <link rel="canonical" href="https://rockeskolen.com/">
  <meta property="og:locale" content="nb_NO">
  <meta property="og:site_name" content="Rockeskolen">
  <meta property="og:type" content="website">
  <meta property="og:title" content="Spill. Utforsk. Lag musikk. | Rockeskolen">
  <meta property="og:description" content="Rockeskolen er en digital læringsarena for musikalsk utvikling og kreativitet.">
  <meta property="og:url" content="https://rockeskolen.com/">
  <meta property="og:image" content="https://rockeskolen.com/images/workshops.jpg">
  <meta property="og:image:secure_url" content="https://rockeskolen.com/images/workshops.jpg">
  <meta property="og:image:type" content="image/jpeg">
  <meta property="og:image:width" content="1024">
  <meta property="og:image:height" content="1280">
  <meta property="og:image:alt" content="Musiker arbeider med gitar og keyboard i Rockeskolens studio">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Spill. Utforsk. Lag musikk. | Rockeskolen">
  <meta name="twitter:description" content="Rockeskolen er en digital læringsarena for musikalsk utvikling og kreativitet.">
  <meta name="twitter:image" content="https://rockeskolen.com/images/workshops.jpg">
  <meta name="twitter:image:alt" content="Musiker arbeider med gitar og keyboard i Rockeskolens studio">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/includes/front.css?v=20261209-1">
</head>
<body class="rs-front">
<?php include __DIR__ . '/includes/front-header.php'; ?>

  <main>
    <section class="f-hero" aria-labelledby="f-title">
      <div class="f-wrap">
        <div>
          <p class="f-kicker">Rockeskolen </p>
          <h1 id="f-title"><span>Spill.</span><span>Utforsk.</span><span>Lag musikk.</span></h1>
          <p class="f-hero-lead">Utforsk musikk gjennom interaktive verktøy, praktiske eksempler og kunnskap du kan bruke når du spiller og skaper musikk.</p>
          <div class="f-hero-actions">
            <a class="f-button" href="https://portal.rockeskolen.com">Til musikkportalen <span aria-hidden="true">→</span></a>
            <a class="f-button f-button--ghost" href="/workshop/">Workshops <span aria-hidden="true">→</span></a>
          </div>
        </div>
        <div class="f-hero-media">
          <picture>
            <source srcset="/images/workshops.webp" type="image/webp">
            <img src="/images/workshops.jpg" alt="To unge musikere spiller gitar og keyboard i Rockeskolens studio" width="1024" height="1280" fetchpriority="high">
          </picture>
          <div class="f-eq" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></div>
        </div>
      </div>
    </section>

    <section class="f-stats" aria-label="Rockeskolen i tall">
      <div class="f-wrap">
        <div class="f-stat"><strong>10</strong><span>læringsstier i musikkteori</span></div>
        <div class="f-stat"><strong>50+</strong><span>artikler med lyd og interaktive eksempler</span></div>
        <div class="f-stat"><strong>12</strong><span>musikkverktøy du kan spille på</span></div>
        <div class="f-stat"><strong>FEIDE</strong><span>innlogging for skoler</span></div>
      </div>
    </section>

    <?php include __DIR__ . '/includes/studio-promo.php'; ?>

    <section class="f-section" aria-labelledby="f-try-title">
      <div class="f-wrap f-try">
        <div class="f-try-copy">
          <p class="f-kicker">Prøv nå</p>
          <h2 id="f-try-title">Fire akkorder. Tusenvis av låter.</h2>
          <p class="f-section-lead">Trykk på en progresjon og hør den. Se akkordene på noter og tangenter, og hør hvorfor noen rekkefølger bare fungerer.</p>
          <ul>
            <li>Popprogresjonen I–V–vi–IV</li>
            <li>Den følelsesladede vi–IV–I–V</li>
            <li>Jazzkadensen ii–V–I</li>
          </ul>
          <a class="f-button f-button--ghost" href="https://portal.rockeskolen.com/musikkteori">Lær mer i musikkteori <span aria-hidden="true">→</span></a>
        </div>
        <div class="f-try-frame">
          <iframe src="/tools/notes/progression.php?progression=1564&amp;lang=no" title="Spill akkordprogresjoner" loading="lazy"></iframe>
        </div>
      </div>
    </section>

    <section class="f-section" aria-labelledby="f-explore-title">
      <div class="f-wrap">
        <p class="f-kicker">Rockeskolens Musikkportal</p>
        <h2 id="f-explore-title">Utforsk musikken.</h2>
        <p class="f-section-lead">Kunnskap, verktøy og oppslag samlet på ett sted – åpent for alle, med mer for medlemmer.</p>
        <div class="f-cards">
          <a class="f-card f-card--red" href="https://portal.rockeskolen.com/musikkteori"><span>Musikkteori</span><strong>Se, hør og forstå</strong><p>Læringsstier fra noter og rytme til tonearter og form.</p><b>Start en læringssti →</b></a>
          <a class="f-card f-card--blue" href="https://portal.rockeskolen.com/verktoy"><span>Verktøy</span><strong>Spill med en gang</strong><p>Akkorder, skalaer, kvintsirkel og tuner for piano og gitar.</p><b>Åpne verktøyene →</b></a>
          <a class="f-card f-card--purple" href="/tools/intervals/?mode=quiz"><span>Gehør</span><strong>Hvor gode ører har du?</strong><p>Ti tilfeldige intervaller. Del resultatet og utfordre en venn.</p><b>Ta intervallquizen →</b></a>
          <a class="f-card f-card--amber" href="https://portal.rockeskolen.com/musikk-i-praksis"><span>Musikk i praksis</span><strong>Fra idé til ferdig låt</strong><p>Låtskriving, samspill, øving og hvordan du gir ut musikken din.</p><b>Les og lag →</b></a>
        </div>
      </div>
    </section>

    <section class="f-section" aria-labelledby="f-workshop-title">
      <div class="f-wrap">
        <div class="f-workshop">
          <img src="/images/kurs-workshops-samspill.jpg" alt="Unge musikere spiller sammen i Rockeskolens workshop" width="1800" height="1162" loading="lazy">
          <div class="f-workshop-copy">
            <p class="f-kicker">Sammen med andre</p>
            <h2 id="f-workshop-title">Workshops og kurs.</h2>
            <p class="f-section-lead">Ekte musikkarbeid: spille sammen, lage noe, forstå mer – og dra hjem med mer lyd i kroppen.</p>
            <ul class="f-workshop-list">
              <li><strong>Bandverksted</strong><span>Samspill, groove og roller i bandet</span></li>
              <li><strong>Låtskriving</strong><span>Fra idé til skisse uten sperre</span></li>
              <li><strong>Musikkproduksjon</strong><span>Beats, lyd og arrangement</span></li>
              <li><strong>Musikkteori i praksis</strong><span>Teori koblet til instrument og øre</span></li>
            </ul>
            <a class="f-button" href="/workshop/">Se workshops <span aria-hidden="true">→</span></a>
          </div>
        </div>
      </div>
    </section>

    <section class="f-section" aria-labelledby="f-join-title">
      <div class="f-wrap">
        <p class="f-kicker">Bli med</p>
        <h2 id="f-join-title">Én konto. Hele Rockeskolen.</h2>
        <div class="f-duo">
          <div class="f-panel">
            <h3>Gratis konto</h3>
            <p>Én innlogging for Rockeskolen og musikkportalen, og varsel om nytt innhold og nye verktøy.</p>
            <a class="f-button f-button--ghost" href="/members/register.php?redirect=%2Fmembers%2Fportal.php">Opprett gratis konto</a>
          </div>
          <div class="f-panel f-panel--vip">
            <h3>VIP</h3>
            <p>Alle akkorder, skalaer og funksjoner i verktøyene, og alt VIP-innhold i musikkportalen.</p>
            <p class="f-price">39,90 kr/mnd eller 299 kr/år</p>
            <a class="f-button" href="/members/upgrade.php">Bli VIP</a>
          </div>
          <div class="f-panel">
            <h3>For skoler</h3>
            <p>Pilot fra januar 2027. Elever og lærere logger inn med FEIDE, og vi følger dere tett i starten.</p>
            <a class="f-button f-button--ghost" href="/skoler/">Bli pilotskole</a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="f-footer">
    <div class="f-wrap">
      <img src="/images/rock-logo.png" alt="Rockeskolen" width="600" height="210">
      <nav aria-label="Bunnmeny">
        <a href="https://portal.rockeskolen.com">Musikkportalen</a>
        <a href="/workshop/">Workshops</a>
        <a href="/skoler/">For skoler</a>
        <a href="mailto:post@rockeskolen.com">Kontakt</a>
      </nav>
    </div>
  </footer>
  <script>
    // Hjelpemenyen lukkes ved klikk utenfor og med Escape.
    (function () {
      var help = document.querySelector('.f-help');
      if (!help) return;
      document.addEventListener('click', function (e) { if (help.open && !help.contains(e.target)) help.open = false; });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && help.open) { help.open = false; help.querySelector('summary').focus(); } });
    })();
  </script>
</body>
</html>
