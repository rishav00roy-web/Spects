<?php
// Shared page frame for the public pages: <head>, top bar, footer and phone dock.
// Text carries data-hi="..." with the Hindi version; js/site.js swaps it when the visitor picks Hindi.

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function launched(): bool
{
    // No opening time set yet = keep showing the banner.
    $at = '';
    try {
        require_once dirname(__DIR__) . '/api/_lib.php';
        $at = trim((string)setting('launch_at'));
    } catch (Throwable $e) { /* database down: keep the banner */ }
    $t = $at === '' ? false : strtotime($at . ' Asia/Kolkata');
    return $t !== false && time() >= $t;
}

function page_head(string $title, string $desc, string $path, array $opt = []): void
{
    $url = 'https://spects.in' . $path;
    $img = $opt['image'] ?? 'https://spects.in/assets/og-share.jpg';
    $noindex = !empty($opt['noindex']) || !launched();
    ?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta name="theme-color" content="#08122b">
<?php if ($noindex): ?><meta name="robots" content="noindex">
<?php endif; ?>
<link rel="canonical" href="<?= e($url) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="SPECTS">
<meta property="og:locale" content="en_IN">
<meta property="og:locale:alternate" content="hi_IN">
<meta property="og:url" content="<?= e($url) ?>">
<meta property="og:title" content="<?= e($opt['og_title'] ?? $title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:image" content="<?= e($img) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="SPECTS presents University Premier League Season 01, Patna">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" type="image/png" href="/assets/favicon.png">
<link rel="apple-touch-icon" href="/assets/icon-192.png">
<link rel="manifest" href="/manifest.webmanifest">
<?= $opt['head'] ?? '' ?>
<link rel="preload" href="/fonts/cinzel-latin-800-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/styles.css?v=2">
</head>
<body class="<?= e($opt['body'] ?? 'sub') ?>">
<a class="skip" href="#main" data-hi="मुख्य भाग पर जाएँ">Skip to content</a>
<header class="nav" id="top">
  <a class="nav__brand" href="/" aria-label="SPECTS home">
    <img src="/assets/spects-crest.webp" alt="" width="36" height="34">
    <span>SPECTS</span>
  </a>
  <nav id="nav-links" class="nav__links" aria-label="Main">
<?php foreach ([['/upl', 'UPL 2027', 'UPL 2027'], ['/rules', 'Rules', 'नियम'], ['/gallery', 'Gallery', 'गैलरी'], ['/sponsors', 'Sponsors', 'प्रायोजक'], ['/talent', 'Talent Search', 'टैलेंट सर्च']] as [$href, $en, $hi]): ?>
    <a href="<?= $href ?>" data-hi="<?= $hi ?>"<?= $path === $href ? ' aria-current="page"' : '' ?>><?= $en ?></a>
<?php endforeach; ?>
    <a class="nav__call" href="tel:+917488511660" data-hi="कॉल करें: 74885 11660">Call 74885 11660</a>
  </nav>
  <div class="nav__right">
    <button class="nav__lang" type="button" data-lang-toggle lang="hi">हिंदी</button>
    <a class="btn btn--gold nav__cta" href="/#register" data-hi="पंजीकरण">Register</a>
    <button class="nav__toggle" type="button" aria-expanded="false" aria-controls="nav-links" aria-label="Menu" data-hi-aria-label="मेनू"><span></span><span></span></button>
  </div>
</header>
<div class="live" id="live" hidden aria-live="polite"></div>
<?php
}

function page_foot(array $opt = []): void
{
    ?>
<section class="follow" id="follow" hidden aria-labelledby="follow-title">
  <h2 id="follow-title" class="follow__title" data-hi="SPECTS से जुड़े रहें">Follow SPECTS</h2>
  <p data-hi="नतीजे, खबरें और नई प्रतियोगिताएँ सबसे पहले पाएँ।">Get results, news and new competitions first.</p>
  <div class="follow__links">
    <a class="btn btn--gold" data-social="whatsapp_channel" hidden href="#" target="_blank" rel="noopener" data-hi="WhatsApp चैनल फ़ॉलो करें">Follow the WhatsApp Channel</a>
    <a class="btn btn--ghost" data-social="instagram" hidden href="#" target="_blank" rel="noopener">Instagram</a>
    <a class="btn btn--ghost" data-social="youtube" hidden href="#" target="_blank" rel="noopener">YouTube</a>
    <a class="btn btn--ghost" data-social="facebook" hidden href="#" target="_blank" rel="noopener">Facebook</a>
  </div>
</section>
<footer class="foot">
  <div class="foot__top">
    <div class="foot__brand">
      <a class="foot__logo" href="/" aria-label="SPECTS home"><img src="/assets/spects-crest.webp" alt="" width="56" height="53" loading="lazy"><span class="foot__word">SPECTS</span></a>
      <p data-hi="सरदार पटेल इवेंट्स कम टैलेंट सर्च, ऑल इंडिया यूनिवर्सिटी प्रीमियर लीग के आयोजक।">Sardar Patel Events cum Talent Search, organisers of the All India University Premier League.</p>
    </div>
    <nav class="foot__nav" aria-label="Footer">
      <div>
        <h2 class="foot__h">UPL 2027</h2>
        <ul>
          <li><a href="/#register" data-hi="टीम का पंजीकरण करें">Register a team</a></li>
          <li><a href="/upl#fixtures" data-hi="मैच और नतीजे">Fixtures and results</a></li>
          <li><a href="/upl#points" data-hi="अंक तालिका">Points table</a></li>
          <li><a href="/upl#teams" data-hi="टीमें">Teams</a></li>
          <li><a href="/rules" data-hi="नियम और सवाल-जवाब">Rules and FAQ</a></li>
        </ul>
      </div>
      <div>
        <h2 class="foot__h">SPECTS</h2>
        <ul>
          <li><a href="/talent" data-hi="टैलेंट सर्च">Talent search</a></li>
          <li><a href="/volunteer" data-hi="वॉलंटियर बनें">Volunteer</a></li>
          <li><a href="/sponsors" data-hi="प्रायोजक बनें">Become a sponsor</a></li>
          <li><a href="/gallery" data-hi="गैलरी और मीडिया">Gallery and media</a></li>
        </ul>
      </div>
    </nav>
    <div class="foot__contact">
      <h2 class="foot__h" data-hi="संपर्क">Contact</h2>
      <address><span data-hi="कृष्णा पटेल, निदेशक">Krishna Patel, Director</span><br><span data-hi="पटना, बिहार">Patna, Bihar</span></address>
      <a class="foot__phone" href="tel:+917488511660">+91 74885 11660</a>
      <a href="https://wa.me/917488511660" target="_blank" rel="noopener" data-hi="WhatsApp पर संदेश भेजें">Message on WhatsApp</a>
    </div>
  </div>
  <div class="foot__base">
    <p>© 2026 Sardar Patel Events cum Talent Search</p>
    <a href="/privacy" data-hi="गोपनीयता">Privacy</a>
    <p data-hi="डिज़ाइन और डेवलपमेंट: Lios Labs">Designed and developed by Lios Labs</p>
    <a class="foot__up" href="#top" data-hi="ऊपर जाएँ">Back to top</a>
  </div>
</footer>
<div class="dock" aria-label="Quick actions">
  <a class="btn btn--gold" href="/#register" data-hi="टीम पंजीकरण">Register team</a>
  <a class="btn btn--ghost dock__wa" href="https://wa.me/917488511660" target="_blank" rel="noopener" aria-label="WhatsApp SPECTS" data-hi-aria-label="SPECTS को WhatsApp करें">
    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.3 14.1c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.3-.7a11.4 11.4 0 0 1-4.5-4c-.4-.5-1.1-1.6-1.1-3s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .6l-.4.6-.4.4c-.1.2-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.3 2.4 1.5.3.1.5.1.6-.1l.9-1.1c.2-.3.4-.2.7-.1l1.9.9c.3.1.5.2.5.3.1.2.1.6-.1 1.2z"/></svg>
  </a>
  <a class="btn btn--ghost" href="tel:+917488511660" aria-label="Call 74885 11660" data-hi-aria-label="74885 11660 पर कॉल करें">
    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.6a1 1 0 0 1-.25 1z"/></svg>
  </a>
</div>
<script src="/js/site.js?v=2" defer></script>
<?= $opt['scripts'] ?? '' ?>
<script src="/js/lenis.min.js" defer></script>
<script src="/js/smooth.js?v=1" defer></script>
</body>
</html>
<?php
}
