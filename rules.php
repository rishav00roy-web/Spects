<?php
require_once __DIR__ . '/inc/layout.php';
page_head('UPL Season 01 rules, FAQ and downloads · SPECTS',
    'Who can enter the All India University Premier League, the last date, match dates, entry fee and rules, with the rules and entry form to download.',
    '/rules', ['og_title' => 'UPL Season 01 · Rules and FAQ']);
?>
<main id="main" class="page">
  <header class="page__head">
    <h1 class="h2" data-hi="नियम और सवाल-जवाब">Rules and FAQ</h1>
    <p class="lede" data-hi="टीम भेजने से पहले विश्वविद्यालय जो पूछते हैं, उसके जवाब यहाँ हैं। कुछ और पूछना है? 74885 11660 पर कॉल करें।">What universities ask before they enter a team. Anything else? Call 74885 11660.</p>
  </header>
  <section class="block" aria-labelledby="dl-title" id="downloads" hidden>
    <h2 id="dl-title" class="h3" data-hi="डाउनलोड">Downloads</h2>
    <ul class="downloads" id="dl-list"></ul>
  </section>
  <section class="block" aria-labelledby="faq-title">
    <h2 id="faq-title" class="h3" data-hi="अक्सर पूछे जाने वाले सवाल">Frequently asked questions</h2>
    <div id="faq" class="faq"><p class="empty" data-hi="लोड हो रहा है…">Loading…</p></div>
  </section>
  <section class="block cta">
    <h2 class="h3" data-hi="टीम भेजने के लिए तैयार?">Ready to enter a team?</h2>
    <p><a class="btn btn--gold" href="/#register" data-hi="टीम का पंजीकरण करें">Register your university</a></p>
  </section>
</main>
<?php page_foot(['scripts' => '<script src="/js/rules.js?v=2" defer></script>']);
