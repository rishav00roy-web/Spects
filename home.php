<?php
require_once __DIR__ . '/inc/layout.php';
$ld = [
    '@context' => 'https://schema.org',
    '@graph' => [
        ['@type' => 'Organization', '@id' => 'https://spects.in/#org', 'name' => 'SPECTS (Sardar Patel Events cum Talent Search)', 'alternateName' => 'SPECTS',
            'url' => 'https://spects.in/', 'logo' => 'https://spects.in/assets/icon-512.png', 'telephone' => '+91-7488511660',
            'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Patna', 'addressRegion' => 'Bihar', 'addressCountry' => 'IN']],
        ['@type' => 'SportsEvent', 'name' => 'University Premier League (UPL) Season 01', 'sport' => 'Cricket',
            'startDate' => '2027-03-07', 'endDate' => '2027-03-17', 'eventStatus' => 'https://schema.org/EventScheduled',
            'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
            'location' => ['@type' => 'Place', 'name' => 'Patna', 'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Patna', 'addressRegion' => 'Bihar', 'addressCountry' => 'IN']],
            'image' => 'https://spects.in/assets/og-share.jpg', 'description' => '16 university cricket teams. Team entries close 27 January 2027.',
            'organizer' => ['@id' => 'https://spects.in/#org'], 'url' => 'https://spects.in/upl'],
    ],
];
page_head(
    'SPECTS · Sardar Patel Events cum Talent Search · University Premier League 2027',
    'SPECTS is an events and talent search group from Patna, Bihar. University Premier League (UPL) Season 01: 16 university teams, 7 to 17 March 2027. Team entries close 27 January 2027.',
    '/',
    [
        'body' => 'home',
        'og_title' => 'SPECTS · University Premier League, Season 01',
        'head' => '<link rel="preload" as="image" href="/assets/stadium-tall.webp" media="(max-width: 700px)">' . "\n"
            . '<link rel="preload" as="image" href="/assets/stadium-wide.webp" media="(min-width: 701px)">' . "\n"
            . '<script type="application/ld+json">' . json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>',
    ]
);
?>
<main id="main">
<section class="hero" aria-labelledby="hero-title">
  <picture class="hero__bg" aria-hidden="true">
    <source media="(min-width: 701px)" srcset="/assets/stadium-wide.webp">
    <img src="/assets/stadium-tall.webp" alt="" width="900" height="1512" fetchpriority="high">
  </picture>
  <div class="hero__brand">
    <img class="hero__crest" src="/assets/spects-crest.webp" alt="SPECTS crest with a portrait of Sardar Vallabhbhai Patel" width="545" height="518">
    <h1 id="hero-title" class="hero__word">SPECTS</h1>
    <p class="hero__name">Sardar Patel Events cum Talent Search</p>
    <p class="hero__hi" lang="hi">सरदार पटेल इवेंट्स कम टैलेंट सर्च</p>
    <p class="hero__line" data-hi="पटना, बिहार का एक इवेंट्स और टैलेंट सर्च समूह।">An events &amp; talent search group from Patna, Bihar.</p>
  </div>
  <aside class="pass" aria-labelledby="pass-title">
    <div class="pass__top">
      <img class="pass__crest" src="/assets/upl-crest.webp" alt="University Premier League crest" width="400" height="400">
      <div>
        <h2 id="pass-title" class="pass__title">University Premier League <span data-hi="सीज़न 01">Season 01</span></h2>
        <p class="pass__meta" data-hi="16 विश्वविद्यालय टीमें · 7–17 मार्च 2027 · पटना">16 university teams · 7–17 March 2027 · Patna</p>
      </div>
    </div>
    <div class="count" role="timer" aria-live="off" data-deadline="2027-01-27T23:59:59+05:30">
      <img class="count__ball" src="/assets/gold-ball.webp" alt="" width="400" height="400">
      <p class="count__label" data-hi="टीम पंजीकरण 27 जनवरी 2027 को बंद">Team entries close 27 January 2027</p>
      <div class="count__grid">
        <span><b data-unit="d">--</b> <i data-hi="दिन">days</i></span>
        <span><b data-unit="h">--</b> <i data-hi="घंटे">hrs</i></span>
        <span><b data-unit="m">--</b> <i data-hi="मिनट">min</i></span>
      </div>
    </div>
    <div class="pass__actions">
      <a class="btn btn--gold" href="#register" data-hi="अपने विश्वविद्यालय का पंजीकरण करें">Register your university</a>
      <a class="btn btn--ghost" href="/upl" data-hi="टीमें और मैच देखें">Teams and fixtures</a>
    </div>
  </aside>
</section>

<section class="upl" id="upl" aria-labelledby="upl-title">
  <div class="upl__copy">
    <p class="upl__hi" lang="hi">विश्वविद्यालय क्रिकेट का महाकुंभ</p>
    <h2 id="upl-title" class="h2" data-hi="सोलह विश्वविद्यालय। एक ट्रॉफी। पटना में दस दिन।">Sixteen universities. One trophy. Ten days in Patna.</h2>
    <p class="lede" data-hi="यूनिवर्सिटी प्रीमियर लीग सरकारी और निजी विश्वविद्यालयों की क्रिकेट टीमों को एक मैदान पर, एक खिताब के लिए लाती है। सीज़न 01 की शुरुआत 7 मार्च 2027 को होगी और 17 मार्च को ग्रैंड फ़ाइनल होगा।">The University Premier League brings government and private university cricket teams to one ground, for one title. Season 01 opens on 7 March 2027 and ends with the grand finale on 17 March.</p>
    <p class="lede lede--hi" lang="hi">16 विश्वविद्यालय टीमें · प्रतिभा को अवसर · विश्वविद्यालयों का गौरव</p>
    <p><a class="btn btn--ghost" href="/rules" data-hi="नियम और सवाल-जवाब पढ़ें">Read the rules and FAQ</a></p>
  </div>
  <div class="ticket" aria-label="UPL Season 01 at a glance">
    <div class="ticket__head">
      <span class="ticket__league">UPL</span>
      <span class="ticket__season" data-hi="सीज़न 01 · 2027">Season 01 · 2027</span>
    </div>
    <dl class="ticket__rows">
      <div><dt data-hi="टीमें">Teams</dt><dd data-hi="16 विश्वविद्यालय">16 universities</dd></div>
      <div><dt data-hi="पहला मैच">First match</dt><dd data-hi="07 मार्च 2027">07 March 2027</dd></div>
      <div><dt data-hi="ग्रैंड फ़ाइनल">Grand finale</dt><dd data-hi="17 मार्च 2027">17 March 2027</dd></div>
      <div><dt data-hi="स्थान">Venue</dt><dd data-hi="पटना, बिहार">Patna, Bihar</dd></div>
      <div><dt data-hi="कौन खेल सकता है">Open to</dt><dd data-hi="सरकारी और निजी विश्वविद्यालय">Government &amp; private universities</dd></div>
    </dl>
    <div class="ticket__stub">
      <span data-hi="पंजीकरण बंद">Entry closes</span>
      <strong data-hi="27 जन॰ 2027">27 Jan 2027</strong>
    </div>
  </div>
</section>

<section class="road" id="road" aria-labelledby="road-title">
  <div class="road__inner">
    <div class="road__text">
      <h2 id="road-title" class="h2" data-hi="फ़ाइनल तक का सफ़र">The road to the final</h2>
      <div class="road__track">
        <div class="road__rail" aria-hidden="true"><span class="road__fill"></span></div>
        <ol class="road__stops">
          <li class="stop is-done"><time datetime="2026-12-07" data-hi="07 दिसं॰ 2026">07 Dec 2026</time><strong data-hi="प्रेस कॉन्फ़्रेंस">Press conference</strong><span data-hi="होटल Matrya International, बोरिंग रोड, पटना में घोषणा।">Announced at Hotel Matrya International, Boring Road, Patna.</span></li>
          <li class="stop is-done"><time datetime="2026-12-17" data-hi="17 दिसं॰ 2026">17 Dec 2026</time><strong data-hi="spects.in लाइव">spects.in goes live</strong><span data-hi="पंजीकरण और ताज़ा खबरें, एक जगह।">Registrations and updates, in one place.</span></li>
          <li class="stop"><time datetime="2027-01-27" data-hi="27 जन॰ 2027">27 Jan 2027</time><strong data-hi="टीम पंजीकरण बंद">Team entries close</strong><span data-hi="विश्वविद्यालयों के लिए टीम भेजने की अंतिम तिथि।">Last date for universities to enter a side.</span></li>
          <li class="stop"><time datetime="2027-03-07" data-hi="07 मार्च 2027">07 Mar 2027</time><strong data-hi="पहली गेंद">First ball</strong><span data-hi="पटना में लीग मैच शुरू।">League matches begin in Patna.</span></li>
          <li class="stop stop--final"><time datetime="2027-03-17" data-hi="17 मार्च 2027">17 Mar 2027</time><strong data-hi="ग्रैंड फ़ाइनल">Grand finale</strong><span data-hi="एक विश्वविद्यालय पहली UPL ट्रॉफी उठाएगा।">One university lifts the first UPL trophy.</span></li>
        </ol>
      </div>
    </div>
    <img class="road__trophy" src="/assets/trophy.webp" alt="The gold UPL trophy" width="700" height="1399" loading="lazy">
  </div>
</section>

<section class="work" aria-labelledby="work-title">
  <h2 id="work-title" class="h2" data-hi="SPECTS क्या करता है">What SPECTS does</h2>
  <ul class="work__list">
    <li id="events">
      <figure class="work__img"><img src="/assets/work-events.webp" alt="A speaker on a lit stage at a university event, students watching" width="760" height="1158" loading="lazy"></figure>
      <div>
        <h3 data-hi="इवेंट्स">Events</h3>
        <p data-hi="हम खेल और सांस्कृतिक आयोजन की योजना बनाते और चलाते हैं, प्रेस रूम से समापन समारोह तक।">We plan and run sporting and cultural events, from the press room to the closing ceremony.</p>
      </div>
    </li>
    <li id="talent">
      <figure class="work__img"><img src="/assets/work-talent.webp" alt="A young batter in the nets with a coach watching" width="760" height="1158" loading="lazy"></figure>
      <div>
        <h3 data-hi="टैलेंट सर्च">Talent Search</h3>
        <p data-hi="हम कॉलेजों और विश्वविद्यालयों में युवा खिलाड़ियों और कलाकारों को खोजते हैं और उन्हें ऐसा मंच देते हैं जिसे लोग देखते हैं।">We look for young players and performers in colleges and universities, and give them a stage people watch.</p>
        <p><a class="btn btn--ghost" href="/talent" data-hi="टैलेंट सर्च में आवेदन करें">Apply to the talent search</a></p>
      </div>
    </li>
    <li id="competitions">
      <figure class="work__img"><img src="/assets/work-competitions.webp" alt="Two university cricket teams shaking hands under floodlights" width="760" height="1158" loading="lazy"></figure>
      <div>
        <h3 data-hi="प्रतियोगिताएँ">Competitions</h3>
        <p data-hi="तय तारीखों, निष्पक्ष नियमों और असली फ़ाइनल वाली लीग और टूर्नामेंट। यूनिवर्सिटी प्रीमियर लीग पहली है।">Leagues and tournaments with fixed dates, fair rules and a real final. The University Premier League is the first.</p>
      </div>
    </li>
  </ul>
</section>

<section class="register" id="register" aria-labelledby="register-title">
  <div class="register__copy">
    <h2 id="register-title" class="h2" data-hi="अपनी विश्वविद्यालय टीम का पंजीकरण करें">Enter your university team</h2>
    <p data-hi="ये जानकारी भरें। आपको तुरंत एक पंजीकरण नंबर मिलेगा, और SPECTS आपको प्रवेश फ़ॉर्म और नियमों के लिए कॉल करेगा।">Fill in these details. You get an entry number straight away, and SPECTS will call you with the entry form and rules.</p>
    <p class="register__deadline"><span data-hi="अंतिम तिथि:">Last date:</span> <strong data-hi="27 जनवरी 2027">27 January 2027</strong></p>
  </div>
  <form class="form" id="reg-form" data-form="register" novalidate>
    <label><span data-hi="विश्वविद्यालय या कॉलेज">University or college</span>
      <input name="university" autocomplete="organization" required maxlength="200">
    </label>
    <fieldset class="choice">
      <legend data-hi="विश्वविद्यालय का प्रकार">Type of university</legend>
      <label><input type="radio" name="uni_type" value="Government" required> <span data-hi="सरकारी">Government</span></label>
      <label><input type="radio" name="uni_type" value="Private"> <span data-hi="निजी">Private</span></label>
    </fieldset>
    <label><span data-hi="शहर">City</span>
      <input name="city" autocomplete="address-level2" required maxlength="100">
    </label>
    <label><span data-hi="टीम मैनेजर का नाम">Team manager's name</span>
      <input name="name" autocomplete="name" required maxlength="120">
    </label>
    <label><span data-hi="मोबाइल नंबर">Mobile number</span>
      <input name="phone" type="tel" inputmode="tel" autocomplete="tel" pattern="[0-9 +]{10,14}" required>
    </label>
    <label><span data-hi="ईमेल (वैकल्पिक)">Email (optional)</span>
      <input name="email" type="email" autocomplete="email" maxlength="160">
    </label>
    <label><span data-hi="कप्तान का नाम (वैकल्पिक)">Captain's name (optional)</span>
      <input name="captain" maxlength="120">
    </label>
    <label class="hp" aria-hidden="true">Website <input name="website" tabindex="-1" autocomplete="off"></label>
    <p class="form__error" role="alert" hidden></p>
    <button class="btn btn--navy" type="submit" data-hi="टीम का पंजीकरण करें">Register the team</button>
    <p class="register__alt"><span data-hi="बात करना चाहते हैं? निदेशक कृष्णा पटेल को कॉल करें:">Prefer to talk? Call Krishna Patel, Director, on</span> <a href="tel:+917488511660">74885 11660</a>.</p>
  </form>
  <div class="done" id="reg-done" hidden tabindex="-1">
    <p class="done__kicker" data-hi="पंजीकरण हो गया">You're registered</p>
    <p class="done__ref"><span data-hi="आपका पंजीकरण नंबर">Your entry number</span> <strong data-ref>UPL-000</strong></p>
    <p data-hi="यह नंबर संभाल कर रखें। SPECTS आपको कॉल करेगा। नीचे दबाकर इसे WhatsApp पर भी भेजें।">Keep this number. SPECTS will call you. Tap below to send it on WhatsApp too, so we have it in our chat.</p>
    <p class="done__dup" hidden data-hi="इस मोबाइल नंबर से पहले भी पंजीकरण हुआ है। हम दोनों को जाँच लेंगे।">This mobile number has registered before. We'll check both entries.</p>
    <a class="btn btn--navy" data-wa target="_blank" rel="noopener" data-hi="WhatsApp पर भेजें">Send on WhatsApp</a>
    <a class="btn btn--ghost-dark" data-pay hidden href="/pay" data-hi="प्रवेश शुल्क भरें">Pay the entry fee</a>
  </div>
</section>

<section class="sponsors-strip" id="sponsors-strip" hidden aria-labelledby="sp-title">
  <h2 id="sp-title" class="eyebrow" data-hi="हमारे साथी">Our partners</h2>
  <div class="sponsors-strip__row" data-sponsors></div>
  <a href="/sponsors" data-hi="प्रायोजक बनें">Become a sponsor</a>
</section>

<section class="updates" id="updates" aria-labelledby="updates-title">
  <h2 id="updates-title" class="h2" data-hi="ताज़ा खबरें">Updates</h2>
  <div class="updates__grid">
    <div class="updates__news" data-news>
      <article class="post">
        <time datetime="2026-12-07" data-hi="7 दिसंबर 2026">7 December 2026</time>
        <h3 data-hi="UPL सीज़न 01 की प्रेस में घोषणा">UPL Season 01 announced to the press</h3>
        <p data-hi="SPECTS ने होटल Matrya International, बोरिंग रोड, पटना में मीडिया के सामने यूनिवर्सिटी प्रीमियर लीग प्रस्तुत की: 16 विश्वविद्यालय टीमें, 7 से 17 मार्च 2027 तक मैच।">SPECTS presented the University Premier League to print, electronic and digital media at Hotel Matrya International, Boring Road, Patna: 16 university teams, matches from 7 to 17 March 2027.</p>
      </article>
    </div>
    <div class="posters">
      <figure class="poster">
        <img src="/assets/upl-poster.webp" alt="UPL Season 01 poster: 16 university teams, 7 to 17 March 2027, Patna, Bihar" width="585" height="824" loading="lazy">
        <figcaption data-hi="आधिकारिक पोस्टर">Official poster</figcaption>
      </figure>
      <figure class="poster">
        <img src="/assets/press-invite.webp" alt="Hindi media invitation to the UPL press conference on 7 December 2026" width="555" height="824" loading="lazy">
        <figcaption lang="hi">मीडिया आमंत्रण</figcaption>
      </figure>
    </div>
  </div>
  <p><a class="btn btn--ghost" href="/gallery" data-hi="गैलरी और मीडिया कवरेज देखें">See the gallery and press coverage</a></p>
</section>
</main>
<?php page_foot(['scripts' => '<script src="/js/gsap.min.js" defer></script>
<script src="/js/ScrollTrigger.min.js" defer></script>
<script src="/js/SplitText.min.js" defer></script>
<script src="/main.js?v=2" defer></script>']);
