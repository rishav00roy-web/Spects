<?php
// Shared page frame for the public pages: <head>, top bar, footer and phone dock.
// Text carries data-hi="..." with the Hindi version; js/site.js swaps it when the visitor picks Hindi.

// Site down for work: true shows only the launch banner on / and sends every other public page there.
const SITE_DOWN = false;
// Inauguration: the banner and its timer show until this time (IST) unless Settings has another opening time.
const LAUNCH_AT = '2026-12-17 19:17';

// The launch video plays once per visitor from the opening until midnight on launch night.
function intro_due(): bool
{
    $now = time();
    return launched() && $now < strtotime('2026-12-18 00:00 Asia/Kolkata') && basename($_SERVER['SCRIPT_NAME'] ?? '') !== '404.php';
}

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// Social icons, shown wherever SPECTS has an account (links come from admin Settings).
function social_icons(string $cls): string
{
    $nets = [
        'youtube' => ['YouTube', '<path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.2 3.6-6.2 3.6Z"/>'],
        'facebook' => ['Facebook', '<path d="M24 12a12 12 0 1 0-13.9 11.9v-8.4H7.1V12h3V9.4c0-3 1.8-4.7 4.5-4.7 1.3 0 2.7.2 2.7.2v3h-1.5c-1.5 0-2 .9-2 1.9V12h3.4l-.5 3.5h-2.9v8.4A12 12 0 0 0 24 12Z"/>'],
        'instagram' => ['Instagram', '<path d="M12 2.2c3.2 0 3.6 0 4.8.1 3.3.1 4.8 1.7 4.9 4.9.1 1.3.1 1.6.1 4.8s0 3.6-.1 4.8c-.1 3.2-1.7 4.8-4.9 4.9-1.3.1-1.6.1-4.8.1s-3.6 0-4.8-.1c-3.3-.1-4.8-1.7-4.9-4.9-.1-1.3-.1-1.6-.1-4.8s0-3.6.1-4.8C2.4 4 3.9 2.4 7.2 2.3c1.2-.1 1.6-.1 4.8-.1ZM12 0C8.7 0 8.3 0 7.1.1 2.7.3.3 2.7.1 7.1 0 8.3 0 8.7 0 12s0 3.7.1 4.9c.2 4.4 2.6 6.8 7 7 1.2.1 1.6.1 4.9.1s3.7 0 4.9-.1c4.4-.2 6.8-2.6 7-7 .1-1.2.1-1.6.1-4.9s0-3.7-.1-4.9c-.2-4.4-2.6-6.8-7-7C15.7 0 15.3 0 12 0Zm0 5.8a6.2 6.2 0 1 0 0 12.4 6.2 6.2 0 0 0 0-12.4ZM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8Zm6.4-11.8a1.4 1.4 0 1 0 0 2.9 1.4 1.4 0 0 0 0-2.9Z"/>'],
    ];
    $out = '';
    foreach ($nets as $k => [$name, $path]) {
        $url = setting($k);
        if ($url === '') continue;
        $out .= '<a href="' . e($url) . '" target="_blank" rel="noopener" aria-label="SPECTS on ' . $name . '"><svg aria-hidden="true" viewBox="0 0 24 24" class="keep">' . $path . '</svg></a>';
    }
    return $out === '' ? '' : '<div class="social ' . $cls . '">' . $out . '</div>';
}

function launched(): bool
{
    if (SITE_DOWN) return false;
    // The site is open. Only a future opening time in Settings brings the banner back until then.
    $at = '';
    try {
        require_once dirname(__DIR__) . '/api/_lib.php';
        $at = trim((string)setting('launch_at'));
    } catch (Throwable $e) { /* database down: use the inauguration time */ }
    if ($at === '') $at = LAUNCH_AT;
    $t = $at === '' ? false : strtotime($at . ' Asia/Kolkata');
    return $t === false || time() >= $t;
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
<link rel="stylesheet" href="/styles.css?v=3">
</head>
<body class="<?= e($opt['body'] ?? 'sub') ?>">
<a class="skip" href="#main" data-hi="मुख्य भाग पर जाएँ">Skip to content</a>
<header class="masthead" id="top">
  <a class="masthead__brand" href="/" aria-label="SPECTS home">
    <img src="/assets/spects-crest.webp" alt="" width="36" height="34">
    <span>SPECTS</span>
  </a>
  <?= social_icons('social--top') ?>
  <button class="masthead__lang" type="button" data-lang-toggle lang="hi">हिंदी</button>
</header>
<?php
// The island: one floating bar for moving around, registering and following a live match.
// Phones: bottom of the screen, in thumb reach. Computers: top centre.
$tab = fn(string $href, string $en, string $hi, string $icon, string $cls = '') =>
    '<a class="island__tab ' . $cls . '" href="' . $href . '"' . ($path === $href ? ' aria-current="page"' : '') . '>'
    . '<svg aria-hidden="true" viewBox="0 0 24 24">' . $icon . '</svg><span data-hi="' . $hi . '">' . $en . '</span></a>';
$I = [
  'home' => '<path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
  'upl' => '<path d="M8 4h8v5a4 4 0 0 1-8 0zM8 6H5a3 3 0 0 0 3 4m8-4h3a3 3 0 0 1-3 4m-4 3v4m-4 4h8m-6-4h4"/>',
  'rules' => '<path d="M6 3h9l3 3v15H6zm3 6h6m-6 4h6m-6 4h4"/>',
];
?>
<nav class="island" id="island" aria-label="Main">
  <div class="island__live"><div class="live" id="live" hidden aria-live="polite"></div></div>
  <div class="island__sheet" id="more" hidden>
    <a class="island__brand" href="/" data-hi="होम">Home</a>
    <a class="sheet__m" href="/gallery" data-hi="गैलरी">Gallery</a>
    <a class="sheet__m" href="/sponsors" data-hi="प्रायोजक">Sponsors</a>
    <a class="sheet__m" href="/talent" data-hi="टैलेंट सर्च">Talent Search</a>
    <a href="/volunteer" data-hi="वॉलंटियर बनें">Volunteer</a>
    <div class="sheet__contact">
      <a class="btn btn--ghost" href="https://wa.me/916204362330" target="_blank" rel="noopener"><svg aria-hidden="true" viewBox="0 0 24 24" class="fill"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.3 14.1c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.3-.7a11.4 11.4 0 0 1-4.5-4c-.4-.5-1.1-1.6-1.1-3s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .6l-.4.6-.4.4c-.1.2-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.3 2.4 1.5.3.1.5.1.6-.1l.9-1.1c.2-.3.4-.2.7-.1l1.9.9c.3.1.5.2.5.3.1.2.1.6-.1 1.2z"/></svg><span>WhatsApp</span></a>
      <a class="btn btn--ghost" href="tel:+916204362330" data-hi="कॉल करें">Call</a>
    </div>
  </div>
  <div class="island__row">
    <a class="island__logo" href="/" aria-label="SPECTS home"><img src="/assets/spects-crest.webp" alt="" width="28" height="27"><span>SPECTS</span></a>
    <?= $tab('/', 'Home', 'होम', $I['home'], 'tab--phone') ?>
    <?= $tab('/upl', 'UPL', 'UPL', $I['upl']) ?>
    <?= $tab('/rules', 'Rules', 'नियम', $I['rules']) ?>
    <a class="island__tab tab--wide" href="/gallery"<?= $path === '/gallery' ? ' aria-current="page"' : '' ?> data-hi="गैलरी">Gallery</a>
    <a class="island__tab tab--wide" href="/sponsors"<?= $path === '/sponsors' ? ' aria-current="page"' : '' ?> data-hi="प्रायोजक">Sponsors</a>
    <a class="island__tab tab--wide" href="/talent"<?= $path === '/talent' ? ' aria-current="page"' : '' ?> data-hi="टैलेंट सर्च">Talent Search</a>
    <button class="island__tab island__more" type="button" aria-expanded="false" aria-controls="more"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 12h.01M12 12h.01M19 12h.01" class="dots"/></svg><span data-hi="और">More</span></button>
    <?= social_icons('social--island') ?>
    <button class="island__lang" type="button" data-lang-toggle lang="hi">हिंदी</button>
    <a class="btn btn--gold island__cta" href="/#register" data-hi="पंजीकरण">Register</a>
  </div>
</nav>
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
      <p data-hi="सरदार पटेल इवेंट्स कम टैलेंट सर्च, यूनिवर्सिटी प्रीमियर लीग (UPL) के आयोजक। पैन इंडिया।">Sardar Patel Events cum Talent Search, organisers of the University Premier League (UPL). Pan India.</p>
      <?= social_icons('social--foot') ?>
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
      <a class="foot__phone" href="tel:+916204362330">+91 62043 62330</a>
      <a href="mailto:support@spects.in">support@spects.in</a>
      <a href="https://wa.me/916204362330" target="_blank" rel="noopener" data-hi="WhatsApp पर संदेश भेजें">Message on WhatsApp</a>
    </div>
  </div>
  <div class="foot__base">
    <p>© 2026 Sardar Patel Events cum Talent Search</p>
    <a href="/privacy" data-hi="गोपनीयता">Privacy</a>
    <p data-hi="डिज़ाइन और डेवलपमेंट: Lios Labs">Designed and developed by Lios Labs</p>
    <a class="foot__up" href="#top" data-hi="ऊपर जाएँ">Back to top</a>
  </div>
</footer>
<script src="/js/site.js?v=2" defer></script>
<?= $opt['scripts'] ?? '' ?>
<script src="/js/lenis.min.js" defer></script>
<script src="/js/smooth.js?v=1" defer></script>
<?php if (intro_due()): readfile(__DIR__ . '/intro.html'); ?>
<script>try{if(!localStorage.getItem("spects-intro"))spectsIntro()}catch(e){spectsIntro()}</script>
<?php endif; ?>
</body>
</html>
<?php
}

// Before the opening, every public page except the front door sends visitors to the banner.
if (!in_array(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), ['/', '/index.php'], true) && !launched()) { header('Location: /', true, 302); exit; }
