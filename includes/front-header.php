<?php
// Felles toppmeny for rockeskolen.com (forsiden, workshop, VIP-siden og 404).
// Stilen ligger i includes/front.css. Gjester ser «Bli VIP». Har siden allerede
// lastet members/config.php, tilpasses knappene den innloggede brukeren.
$rsHeaderUser = function_exists('current_user') ? current_user() : null;
$rsHeaderIsVip = $rsHeaderUser && function_exists('has_rockeskolen_access') && has_rockeskolen_access($rsHeaderUser);
$rsHeaderPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$rsHeaderOnUpgrade = $rsHeaderPath === '/members/upgrade.php';
?>
  <header class="f-header">
    <div class="f-wrap">
      <a class="f-logo" href="/" aria-label="Rockeskolen – forside"><img src="/images/rock-logo.png" alt="Rockeskolen" width="600" height="210"></a>
      <nav class="f-nav" aria-label="Hovednavigasjon">
        <span class="f-nav-links">
          <a href="https://portal.rockeskolen.com">Musikkportalen</a>
          <a href="https://portal.rockeskolen.com/musikkteori">Musikkteori</a>
          <a href="https://portal.rockeskolen.com/verktoy">Verktøy</a>
          <a href="/workshop/">Workshops</a>
          <a href="/skoler/">For skoler</a>
        </span>
        <?php if ($rsHeaderUser): ?>
          <a class="f-nav-login" href="/members/account.php">Min konto</a>
        <?php else: ?>
          <a class="f-nav-login" href="/members/login.php">Logg inn</a>
        <?php endif; ?>
        <?php if (!$rsHeaderIsVip && !$rsHeaderOnUpgrade): ?>
          <a class="f-nav-vip" href="/members/upgrade.php">Bli VIP</a>
        <?php endif; ?>
        <details class="f-help">
          <summary aria-label="Meny" title="Meny">☰</summary>
          <div class="f-help-panel">
            <p class="f-help-title">Utforsk</p>
            <a href="https://portal.rockeskolen.com">Musikkportalen</a>
            <a href="https://portal.rockeskolen.com/musikkteori">Musikkteori</a>
            <a href="https://portal.rockeskolen.com/musikk-i-praksis">Musikk i praksis</a>
            <a href="https://portal.rockeskolen.com/verktoy">Verktøy</a>
            <p class="f-help-title">Rockeskolen</p>
            <a href="/workshop/">Workshops</a>
            <a href="/skoler/">For skoler</a>
            <a href="/members/upgrade.php">Bli VIP</a>
            <p class="f-help-title">Spørsmål?</p>
            <a href="mailto:post@rockeskolen.com">Kontakt oss</a>
          </div>
        </details>
      </nav>
    </div>
  </header>
