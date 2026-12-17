<?php
require_once __DIR__ . '/inc/layout.php';
page_head('UPL Season 01 · Teams, fixtures, scores and points table · SPECTS',
    'All India University Premier League Season 01, Patna, 7 to 17 March 2027: university teams from across India, match schedule, live scores, points table, player of the match and venue.',
    '/upl', ['og_title' => 'UPL Season 01 · Teams, fixtures and live scores']);
?>
<main id="main" class="page">
  <header class="page__head">
    <img src="/assets/upl-crest.webp" alt="" width="96" height="96">
    <h1 class="h2">All India University Premier League <span data-hi="सीज़न 01">Season 01</span></h1>
    <p class="lede" data-hi="7 से 17 मार्च 2027, पटना, बिहार में। पूरे भारत के विश्वविद्यालय।">7 to 17 March 2027 in Patna, Bihar, with universities from across India.</p>
    <nav class="jump" aria-label="On this page">
      <a href="#fixtures" data-hi="मैच">Fixtures</a><a href="#points" data-hi="अंक तालिका">Points table</a><a href="#teams" data-hi="टीमें">Teams</a><a href="#awards" data-hi="पुरस्कार">Awards</a><a href="#venue" data-hi="स्थान">Venue</a>
    </nav>
  </header>

  <section id="fixtures" class="block" aria-labelledby="fx-title">
    <div class="block__head">
      <h2 id="fx-title" class="h3" data-hi="मैच और नतीजे">Fixtures and results</h2>
      <label class="filter"><span data-hi="टीम चुनें">Show team</span> <select id="fx-team"><option value="" data-hi="सभी टीमें">All teams</option></select></label>
    </div>
    <div id="fx-list" class="fixtures"><p class="empty" data-hi="मैचों की सूची 27 जनवरी को पंजीकरण बंद होने के बाद यहाँ दी जाएगी।">The match list will be posted here after team entries close on 27 January.</p></div>
  </section>

  <section id="points" class="block" aria-labelledby="pt-title">
    <h2 id="pt-title" class="h3" data-hi="अंक तालिका">Points table</h2>
    <div id="pt-box"><p class="empty" data-hi="पहले मैच के बाद अंक तालिका अपने आप बनेगी।">The table fills in by itself after the first match.</p></div>
    <p class="small" data-hi="जीत पर 2 अंक, टाई या बिना नतीजे पर 1 अंक। बराबरी पर नेट रन रेट से फ़ैसला।">2 points for a win, 1 for a tie or no result. Level teams are split by net run rate.</p>
  </section>

  <section id="teams" class="block" aria-labelledby="tm-title">
    <h2 id="tm-title" class="h3" data-hi="टीमें">Teams</h2>
    <div id="tm-list" class="teams"><p class="empty" data-hi="पुष्टि होते ही टीमें यहाँ दिखेंगी। आपका विश्वविद्यालय अभी तक नहीं जुड़ा?">Teams appear here as they are confirmed. Your university not in yet?</p><p><a class="btn btn--gold" href="/#register" data-hi="टीम का पंजीकरण करें">Register a team</a></p></div>
  </section>

  <section id="awards" class="block" aria-labelledby="aw-title">
    <h2 id="aw-title" class="h3" data-hi="प्लेयर ऑफ़ द मैच">Player of the match</h2>
    <div id="potm" class="potm"><p class="empty" data-hi="हर मैच के बाद सर्वश्रेष्ठ खिलाड़ी यहाँ दिखेगा।">Each match's best player appears here after the game.</p></div>
    <div id="vote" hidden>
      <h3 class="h4" data-hi="फ़ैन्स का प्लेयर ऑफ़ द टूर्नामेंट">Fans' player of the tournament</h3>
      <p data-hi="अपना पसंदीदा खिलाड़ी चुनें। हर मोबाइल नंबर से एक वोट।">Pick your favourite player. One vote per mobile number.</p>
      <form class="form form--dark" data-form="vote" novalidate>
        <div class="cands" id="cands" role="radiogroup" aria-label="Players"></div>
        <label><span data-hi="आपका मोबाइल नंबर">Your mobile number</span><input name="phone" type="tel" inputmode="tel" autocomplete="tel" pattern="[0-9 +]{10,14}" required></label>
        <label class="hp" aria-hidden="true">Website <input name="website" tabindex="-1" autocomplete="off"></label>
        <p class="form__error" role="alert" hidden></p>
        <button class="btn btn--gold" type="submit" data-hi="वोट करें">Vote</button>
      </form>
      <div class="done" hidden tabindex="-1"><p class="done__kicker" data-hi="धन्यवाद! आपका वोट गिन लिया गया।">Thank you! Your vote is counted.</p></div>
    </div>
  </section>

  <section id="venue" class="block" aria-labelledby="vn-title">
    <h2 id="vn-title" class="h3" data-hi="स्थान">Venue</h2>
    <p class="venue__name" id="vn-name" data-hi="पटना, बिहार। मैदान की घोषणा जल्द होगी।">Patna, Bihar. The ground will be announced soon.</p>
    <p id="vn-addr" class="lede"></p>
    <p id="vn-notes" class="venue__notes"></p>
    <div class="map" id="vn-map" hidden></div>
    <p><a class="btn btn--ghost" id="vn-dir" hidden target="_blank" rel="noopener" data-hi="Google Maps में रास्ता देखें">Get directions in Google Maps</a></p>
  </section>
</main>
<?php page_foot(['scripts' => '<script src="/js/upl.js?v=2" defer></script>']);
