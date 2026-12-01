<?php
require $_SERVER['DOCUMENT_ROOT'] . '/members/config.php';

refresh_user_from_db();

$user = current_user();
$isLoggedIn = (bool)$user;

$selectedType = $_POST['type'] ?? 'vip_yearly';
if (!in_array($selectedType, ['vip_monthly', 'vip_yearly'], true)) {
    $selectedType = 'vip_monthly';
}

$prefillName  = trim($_POST['name'] ?? '');
$prefillEmail = trim($_POST['email'] ?? ($user['email'] ?? ''));

$formError = null;

// Lenker til medlemsvilkår og personvern. Settes når sidene er publisert;
// da vises lenkene og avkrysningen før betaling blir påkrevd.
$termsUrl = null;    // f.eks. '/vilkar/'
$privacyUrl = null;  // f.eks. '/personvern/'

// En artikkel i musikkportalen kan sende hit med ?destination=; husk den,
// slik at kvitteringssiden og innloggede VIP-er kommer tilbake til artikkelen.
$portalDestination = $_GET['destination'] ?? null;
if (is_string($portalDestination) && $portalDestination !== '' && $portalDestination[0] === '/'
    && !str_starts_with($portalDestination, '//') && strlen($portalDestination) <= 400
    && !preg_match('/[\x00-\x1F\x7F\\\\]/', $portalDestination)) {
    $_SESSION['portal_destination'] = $portalDestination;
}

// Et verktøy på rockeskolen.com kan sende hit med ?return=/tools/...; husk den,
// slik at kjøperen kommer tilbake til verktøyet etter betaling.
$toolReturn = $_GET['return'] ?? null;
if (is_string($toolReturn) && str_starts_with($toolReturn, '/tools/')
    && !str_starts_with($toolReturn, '//') && strlen($toolReturn) <= 400
    && !preg_match('/[\x00-\x1F\x7F\\\\]/', $toolReturn)) {
    $_SESSION['tool_return'] = $toolReturn;
}

// Hvis bruker allerede er logget inn og har tilgang, send til konto (eller tilbake til artikkelen/verktøyet)
if ($isLoggedIn && in_array(($user['role'] ?? ''), VIP_ROLES, true)) {
    $destination = $_SESSION['portal_destination'] ?? null;
    $toolDestination = $_SESSION['tool_return'] ?? null;
    unset($_SESSION['portal_destination'], $_SESSION['tool_return']);
    if ($destination !== null) {
        header('Location: /members/portal.php?destination=' . rawurlencode($destination));
    } elseif ($toolDestination !== null) {
        header('Location: ' . $toolDestination);
    } else {
        header('Location: /members/account.php');
    }
    exit;
}

// Hvis skjema sendes inn, lagre navn+epost i session og send videre til Stripe
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['start_checkout'])) {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $type  = $_POST['type'] ?? 'vip_monthly';

    if (!in_array($type, ['vip_monthly', 'vip_yearly'], true)) {
        $type = 'vip_monthly';
    }
    if ($isLoggedIn) {
        $email = (string)($user['email'] ?? '');
    }

    if ($termsUrl !== null && ($_POST['accept_terms'] ?? '') !== '1') {
        $formError = 'Kryss av for at du godtar medlemsvilkårene.';
    } elseif ($name === '') {
        $formError = 'Skriv inn navnet ditt.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $formError = 'Skriv inn en gyldig e-postadresse.';
    } else {
        if (!$isLoggedIn) {
            $existing = $pdo->prepare('SELECT id FROM ' . USER_TABLE . ' WHERE email = ? AND is_active = 1 LIMIT 1');
            $existing->execute([strtolower($email)]);
            if ($existing->fetchColumn()) {
                $formError = 'Det finnes allerede en konto med denne e-postadressen. Logg inn før du kjøper VIP.';
            }
        }
    }

    if ($formError === null) {
        $_SESSION['pending_checkout'] = [
            'name'  => $name,
            'email' => $email,
            'type'  => $type,
        ];

        header("Location: /members/stripe_checkout.php?type=" . urlencode($type));
        exit;
    }
}

$h = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="no">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Bli VIP | Rockeskolen</title>
  <meta name="description" content="VIP gir alle akkorder, skalaer og nivåer i Rockeskolens verktøy og alle VIP-artiklene i musikkportalen. 39,90 kr/mnd eller 399 kr/år.">
  <link rel="canonical" href="https://rockeskolen.com/members/upgrade.php">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/includes/front.css?v=20261130-1">
  <style>
    .v-main { padding: clamp(36px, 6vw, 72px) 0 80px; }
    .v-hero { display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(0, .85fr); gap: clamp(28px, 4vw, 56px); align-items: start; }
    @media (max-width: 900px) { .v-hero { grid-template-columns: 1fr; } }
    .v-badge { display: inline-block; margin-bottom: 14px; padding: 5px 11px; border-radius: 999px; background: rgba(239, 32, 41, .16); border: 1px solid rgba(239, 32, 41, .5); color: #fff; font-size: 12px; font-weight: 800; letter-spacing: .04em; }
    .v-hero h1 { margin: 0 0 14px; font-size: clamp(36px, 5.4vw, 64px); font-weight: 900; letter-spacing: -.035em; line-height: 1.02; text-wrap: balance; }
    .v-lead { margin: 0 0 22px; max-width: 600px; color: var(--f-muted); font-size: clamp(17px, 1.6vw, 19px); }
    .v-gets { list-style: none; margin: 0; padding: 0; display: grid; gap: 14px; }
    .v-gets li { display: grid; grid-template-columns: 22px minmax(0, 1fr); gap: 12px; }
    .v-gets li::before { content: ""; width: 18px; height: 18px; margin-top: 3px; border-radius: 50%; background: rgba(239, 32, 41, .16); border: 2px solid var(--f-red); }
    .v-gets b { display: block; font-weight: 700; }
    .v-gets small { display: block; color: var(--f-muted); font-size: 14px; }
    .v-buy { border: 1px solid var(--f-line); border-radius: 18px; background: var(--f-panel); padding: 22px; display: grid; gap: 14px; }
    .v-buy h2 { margin: 0; font-size: 20px; font-weight: 800; }
    .v-plan { display: grid; grid-template-columns: 20px minmax(0, 1fr) auto; gap: 12px; align-items: center; padding: 14px 16px; border: 1px solid var(--f-line); border-radius: 14px; background: rgba(255,255,255,.03); cursor: pointer; }
    .v-plan:has(input:checked) { border-color: var(--f-red); background: linear-gradient(180deg, rgba(239,32,41,.12), rgba(255,255,255,.02)); }
    .v-plan input { accent-color: var(--f-red); width: 18px; height: 18px; margin: 0; }
    .v-plan b { display: block; }
    .v-plan small { display: block; color: var(--f-muted); font-size: 13px; }
    .v-price { font-weight: 900; font-size: 20px; text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; }
    .v-price small { display: block; font-size: 12px; font-weight: 600; color: var(--f-muted); }
    .v-was { display: block; font-size: 12px; font-weight: 700; color: #d9d9e3; }
    .v-was s { color: #ff8a8f; text-decoration-thickness: 2px; }
    .v-save { display: inline-block; margin-left: 6px; padding: 1px 7px; border-radius: 999px; background: var(--f-red); color: #fff; font-size: 11px; font-weight: 800; vertical-align: 1px; }
    .v-field { display: grid; gap: 6px; }
    .v-field label { font-size: 13px; font-weight: 600; color: var(--f-muted); }
    .v-field input { width: 100%; padding: 12px 14px; border-radius: 10px; border: 1px solid var(--f-line); background: #0b0d14; color: var(--f-text); font: inherit; }
    .v-field input:focus-visible { outline: 2px solid var(--f-red); outline-offset: 1px; }
    .v-field input[readonly] { color: var(--f-muted); }
    .v-submit { width: 100%; justify-content: center; border: 0; cursor: pointer; font: inherit; font-weight: 800; font-size: 16px; }
    .v-fine { display: grid; gap: 4px; color: var(--f-muted); font-size: 13px; }
    .v-fine span::before { content: "✓  "; color: #4fbf7f; font-weight: 800; }
    .v-terms { display: grid; grid-template-columns: 18px minmax(0, 1fr); gap: 10px; color: var(--f-muted); font-size: 13px; }
    .v-terms input { accent-color: var(--f-red); margin: 2px 0 0; }
    .v-note { margin: 0; color: var(--f-muted); font-size: 13px; }
    .v-alert { padding: 12px 14px; border-radius: 10px; border: 1px solid rgba(255, 98, 104, .5); background: rgba(255, 98, 104, .1); color: #ffb3b6; font-size: 14px; }
    .v-section { margin-top: clamp(48px, 7vw, 80px); }
    .v-section h2 { margin: 0 0 16px; font-size: clamp(24px, 3vw, 32px); font-weight: 900; letter-spacing: -.02em; }
    .v-table-wrap { overflow-x: auto; border: 1px solid var(--f-line); border-radius: 14px; }
    .v-table { width: 100%; min-width: 560px; border-collapse: collapse; font-size: 15px; }
    .v-table th, .v-table td { padding: 12px 16px; border-bottom: 1px solid var(--f-line); text-align: left; }
    .v-table th { background: var(--f-panel); color: var(--f-muted); font-size: 12px; text-transform: uppercase; letter-spacing: .08em; }
    .v-table td + td, .v-table th + th { text-align: center; font-variant-numeric: tabular-nums; }
    .v-table td:last-child { font-weight: 800; color: #fff; }
    .v-table tr:last-child td { border-bottom: 0; }
    .v-footer { margin-top: 48px; padding-top: 18px; border-top: 1px solid var(--f-line); display: flex; flex-wrap: wrap; gap: 18px; color: var(--f-muted); font-size: 14px; }
    .v-footer a { color: var(--f-muted); }
  </style>
</head>
<body class="rs-front">
<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/front-header.php'; ?>
<main class="v-main">
  <div class="f-wrap">
    <section class="v-hero" aria-labelledby="v-title">
      <div>
        <span class="v-badge">Introduksjonspris · Vanlig pris er 49,90 kr/mnd og 499 kr/år</span>
        <h1 id="v-title">Hele Rockeskolen, uten sperrer.</h1>
        <p class="v-lead">Alle akkorder, skalaer og nivåer i verktøyene, og alle VIP-artiklene i musikkportalen. Én konto på rockeskolen.com og portal.rockeskolen.com.</p>
        <ul class="v-gets">
          <li><span><b>Alle 37 akkordtyper i pianoakkorder</b><small>Gjester har 5 og gratis konto har 8. VIP gir blant annet dim, aug, 9, 11 og 13.</small></span></li>
          <li><span><b>Alle 38 skalaer på piano og gitar</b><small>Uten VIP har pianoskalaer 8 og gitarskalaer 5. VIP gir blant annet flere moduser og harmonisk og melodisk moll.</small></span></li>
          <li><span><b>Alle 26 nivåer i Monsterprøven</b><small>Uten VIP er første nivå i hver av de sju delprøvene åpent.</small></span></li>
          <li><span><b>Alle VIP-artiklene i musikkportalen</b><small>Blant annet hele serien «Gi ut din egen musikk».</small></span></li>
          <li><span><b>Nye verktøy og funksjoner når de kommer</b><small>Introduksjonsprisen beholder du så lenge abonnementet er aktivt.</small></span></li>
        </ul>
      </div>

      <form class="v-buy" id="checkout" method="post">
        <h2>Velg VIP</h2>
        <?php if ($formError): ?>
          <div class="v-alert" role="alert"><?= $h($formError) ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['cancel'])): ?>
          <div class="v-alert" role="status">Betalingen ble avbrutt. Du er ikke belastet.</div>
        <?php endif; ?>

        <label class="v-plan">
          <input type="radio" name="type" value="vip_monthly" <?= $selectedType === 'vip_monthly' ? 'checked' : '' ?>>
          <span><b>Månedlig</b><small>Introduksjonspris. Fornyes hver måned.</small></span>
          <span class="v-price"><span class="v-was">Vanlig pris <s>49,90 kr</s></span>39,90 kr<small>per måned</small></span>
        </label>
        <label class="v-plan">
          <input type="radio" name="type" value="vip_yearly" <?= $selectedType === 'vip_yearly' ? 'checked' : '' ?>>
          <span><b>Årlig <span class="v-save">Spar 17 %</span></b><small>Tilsvarer 33,25 kr/mnd. Fornyes hvert år.</small></span>
          <span class="v-price"><span class="v-was">Vanlig pris <s>499 kr</s></span>399 kr<small>per år</small></span>
        </label>

        <div class="v-field">
          <label for="v-name">Navn</label>
          <input id="v-name" type="text" name="name" value="<?= $h($prefillName) ?>" required autocomplete="name">
        </div>
        <div class="v-field">
          <label for="v-email">E-postadresse</label>
          <input id="v-email" type="email" name="email" value="<?= $h($prefillEmail) ?>" required autocomplete="email" <?= $isLoggedIn ? 'readonly' : '' ?>>
        </div>

        <?php if ($termsUrl): ?>
          <label class="v-terms">
            <input type="checkbox" name="accept_terms" value="1" required>
            <span>Jeg godtar <a href="<?= $h($termsUrl) ?>" target="_blank" rel="noopener">medlemsvilkårene</a> og ber om tilgang med én gang. Jeg forstår at angreretten da går tapt.</span>
          </label>
        <?php endif; ?>

        <button class="f-button v-submit" type="submit" id="checkoutBtn" name="start_checkout" value="1">Gå til betaling</button>
        <div class="v-fine">
          <span>Avslutt når du vil fra kontosiden din</span>
          <span>Sikker kortbetaling via Stripe</span>
        </div>
        <?php if ($isLoggedIn): ?>
          <p class="v-note">VIP knyttes til kontoen din (<?= $h($user['email'] ?? '') ?>).</p>
        <?php else: ?>
          <p class="v-note">Har du konto? <a href="/members/login.php?redirect=/members/upgrade.php">Logg inn</a> først, så knyttes VIP til kontoen din. Vil du bare ha en gratis konto, <a href="/members/register.php">opprett den her</a>.</p>
        <?php endif; ?>
      </form>
    </section>

    <section class="v-section" aria-labelledby="v-compare">
      <h2 id="v-compare">Gratis og VIP</h2>
      <div class="v-table-wrap">
        <table class="v-table">
          <thead><tr><th>Hva du får</th><th>Gjest</th><th>Gratis konto</th><th>VIP</th></tr></thead>
          <tbody>
            <tr><td>Akkordtyper i pianoakkorder</td><td>5</td><td>8</td><td>37</td></tr>
            <tr><td>Skalaer i pianoskalaer</td><td>8</td><td>8</td><td>38</td></tr>
            <tr><td>Skalaer i gitarskalaer</td><td>5</td><td>5</td><td>38</td></tr>
            <tr><td>Nivåer i Monsterprøven</td><td>7</td><td>7</td><td>26</td></tr>
            <tr><td>Artikler i musikkportalen</td><td>De åpne</td><td>De åpne og gratisartiklene</td><td>Alle</td></tr>
            <tr><td>Tuner, intervaller og kvintsirkelen</td><td>✓</td><td>✓</td><td>✓</td></tr>
          </tbody>
        </table>
      </div>
    </section>

    <footer class="v-footer">
      <?php if ($termsUrl): ?><a href="<?= $h($termsUrl) ?>">Medlemsvilkår</a><?php endif; ?>
      <?php if ($privacyUrl): ?><a href="<?= $h($privacyUrl) ?>">Personvern</a><?php endif; ?>
      <span>Spørsmål? post@rockeskolen.com</span>
    </footer>
  </div>
</main>
<script>
document.getElementById('checkout').addEventListener('submit', function () {
  var btn = document.getElementById('checkoutBtn');
  btn.textContent = 'Sender deg til betaling …';
});
</script>
</body>
</html>
