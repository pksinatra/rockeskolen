/*
 * Felles VIP-sperre for Rockeskolens verktøy.
 *
 * Bruk:
 *   el.innerHTML = RSVipLock.html({ item: 'Cm7', kind: 'chord' });
 *
 * kind: 'chord' | 'scale' | 'level' | 'feature'
 * Knappen sender til /members/upgrade.php?return=<denne siden>, slik at kjøperen
 * kommer tilbake til verktøyet etter betaling.
 * Norsk er standard. Engelsk bare når ?lang=en står i URL-en.
 */
(function (global) {
  'use strict';

  var UPGRADE_URL = '/members/upgrade.php';
  var LOGIN_URL = '/members/login.php';

  function isEnglish() {
    try {
      return new URLSearchParams(global.location.search).get('lang') === 'en';
    } catch (e) {
      return false;
    }
  }

  var TEXT = {
    nb: {
      title: {
        chord: '{item} er med i VIP',
        scale: '{item} er med i VIP',
        level: 'Dette nivået er med i VIP',
        feature: 'Denne funksjonen er med i VIP'
      },
      benefits: [
        'Alle akkordtyper i piano- og gitarakkorder, også dim, aug og utvidede akkorder',
        'Alle 38 skalaer på piano og gitar',
        'Alle nivåer i Monsterprøven og alle VIP-artiklene i musikkportalen'
      ],
      cta: 'Bli VIP fra 33,25 kr/mnd',
      price: '39,90 kr/mnd eller 399 kr/år · Avslutt når du vil',
      login: 'Har du VIP?',
      loginLink: 'Logg inn'
    },
    en: {
      title: {
        chord: '{item} is part of VIP',
        scale: '{item} is part of VIP',
        level: 'This level is part of VIP',
        feature: 'This feature is part of VIP'
      },
      benefits: [
        'Every chord type in piano and guitar chords, including dim, aug and extended chords',
        'All 38 scales on piano and guitar',
        'Every level in Monsterprøven and all VIP articles in the music portal'
      ],
      cta: 'Get VIP from NOK 33.25/month',
      price: 'NOK 39.90/month or NOK 399/year · Cancel any time',
      login: 'Already VIP?',
      loginLink: 'Log in'
    }
  };

  var CSS =
    '.rs-vip-lock{display:grid;grid-template-columns:1fr auto;gap:18px;align-items:center;' +
    'border:1px solid rgba(229,56,59,.45);background:linear-gradient(180deg,rgba(229,56,59,.10),rgba(21,21,29,.92));' +
    'border-radius:12px;padding:16px 18px;color:#ececf1;font-family:Inter,system-ui,-apple-system,"Segoe UI",sans-serif;text-align:left}' +
    '.rs-vip-lock h4{margin:0 0 4px;font-size:16px;font-weight:700;color:#fff}' +
    '.rs-vip-lock ul{margin:6px 0 0;padding-left:18px;color:#b9b9c6;font-size:14px;line-height:1.5}' +
    '.rs-vip-lock .rs-vip-cta{display:grid;gap:6px;justify-items:end;text-align:right}' +
    '.rs-vip-lock .rs-vip-btn{display:inline-flex;align-items:center;justify-content:center;border-radius:999px;' +
    'padding:10px 18px;font-weight:700;font-size:14px;text-decoration:none;background:#e5383b;color:#fff;border:1px solid #e5383b}' +
    '.rs-vip-lock .rs-vip-btn:hover,.rs-vip-lock .rs-vip-btn:focus-visible{background:#c92d30}' +
    '.rs-vip-lock .rs-vip-btn:focus-visible{outline:2px solid #fff;outline-offset:2px}' +
    '.rs-vip-lock small{color:#a3a3b2;font-size:12px}' +
    '.rs-vip-lock small a{color:#ececf1}' +
    '@media (max-width:640px){.rs-vip-lock{grid-template-columns:1fr}.rs-vip-lock .rs-vip-cta{justify-items:start;text-align:left}}';

  function injectCss() {
    if (document.getElementById('rs-vip-lock-css')) return;
    var style = document.createElement('style');
    style.id = 'rs-vip-lock-css';
    style.textContent = CSS;
    (document.head || document.documentElement).appendChild(style);
  }

  function escapeHtml(value) {
    return String(value == null ? '' : value)
      .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
  }

  function returnPath() {
    var loc = global.location;
    // Inne i en iframe (artikkel-embed) skal kjøperen tilbake til selve verktøyet.
    return loc.pathname + loc.search;
  }

  function upgradeHref() {
    return UPGRADE_URL + '?return=' + encodeURIComponent(returnPath());
  }

  function loginHref() {
    return LOGIN_URL + '?redirect=' + encodeURIComponent(returnPath());
  }

  function html(options) {
    options = options || {};
    injectCss();
    var t = isEnglish() ? TEXT.en : TEXT.nb;
    var kind = t.title[options.kind] ? options.kind : 'feature';
    var title = t.title[kind].replace('{item}', escapeHtml(options.item || ''));
    var items = t.benefits.map(function (b) { return '<li>' + escapeHtml(b) + '</li>'; }).join('');
    return '' +
      '<div class="rs-vip-lock" role="region" aria-label="VIP">' +
        '<div><h4>' + title + '</h4><ul>' + items + '</ul></div>' +
        '<div class="rs-vip-cta">' +
          '<a class="rs-vip-btn" href="' + upgradeHref() + '" target="_top">' + escapeHtml(t.cta) + '</a>' +
          '<small>' + escapeHtml(t.price) + '</small>' +
          (global.CL_IS_LOGGED_IN ? '' :
            '<small>' + escapeHtml(t.login) + ' <a href="' + loginHref() + '" target="_top">' + escapeHtml(t.loginLink) + '</a></small>') +
        '</div>' +
      '</div>';
  }

  global.RSVipLock = { html: html, upgradeHref: upgradeHref };
})(window);
