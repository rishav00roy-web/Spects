<?php
require_once __DIR__ . '/inc/layout.php';
page_head('Sponsor the All India University Premier League · SPECTS',
    'Put your brand in front of universities from across India, their students and families, and the national and local press for ten days of university cricket. Send a sponsorship enquiry to SPECTS.',
    '/sponsors', ['og_title' => 'Sponsor UPL Season 01 · SPECTS']);
?>
<main id="main" class="page">
  <header class="page__head">
    <h1 class="h2" data-hi="प्रायोजक और साथी">Sponsors and partners</h1>
    <p class="lede" data-hi="पूरे भारत के विश्वविद्यालय, उनके छात्र और परिवार, और मीडिया: दस दिनों तक, आपके ब्रांड के साथ।">Universities from across India, their students and families, and the press: ten days of cricket, with your brand on it.</p>
  </header>

  <section class="block" id="our-sponsors" hidden aria-labelledby="os-title">
    <h2 id="os-title" class="h3" data-hi="हमारे साथी">Our partners</h2>
    <div id="tiers"></div>
  </section>

  <section class="block" aria-labelledby="why-title">
    <h2 id="why-title" class="h3" data-hi="UPL के साथ क्यों जुड़ें">Why partner with UPL</h2>
    <ul class="ticks">
      <li data-hi="देश भर के सरकारी और निजी विश्वविद्यालयों की 16 से ज़्यादा टीमें, 7 से 17 मार्च 2027 तक पटना में।">More than 16 teams from government and private universities across India, playing in Patna from 7 to 17 March 2027.</li>
      <li data-hi="7 दिसंबर 2026 की प्रेस कॉन्फ़्रेंस से ही प्रिंट, इलेक्ट्रॉनिक और डिजिटल मीडिया की नज़र में।">Covered by print, electronic and digital media since the 7 December 2026 press conference.</li>
      <li data-hi="मैदान, जर्सी, स्कोर अपडेट, इस वेबसाइट और सोशल मीडिया पर आपके ब्रांड की जगह।">Your brand at the ground, on jerseys, on score updates, on this website and on social media.</li>
      <li data-hi="युवा प्रतिभा और विश्वविद्यालयों के गौरव से जुड़ने का मौका।">A link with young talent and university pride that people across India care about.</li>
    </ul>
  </section>

  <section class="register" id="enquire" aria-labelledby="enq-title">
    <div class="register__copy">
      <h2 id="enq-title" class="h2" data-hi="प्रायोजक बनें">Become a sponsor</h2>
      <p data-hi="अपनी जानकारी भेजें। SPECTS आपको प्रायोजन के विकल्प और दरें बताने के लिए कॉल करेगा।">Send your details. SPECTS will call you with the sponsorship options and rates.</p>
    </div>
    <form class="form" data-form="sponsor" novalidate>
      <label><span data-hi="आपका नाम">Your name</span><input name="name" autocomplete="name" required maxlength="120"></label>
      <label><span data-hi="कंपनी या ब्रांड">Company or brand</span><input name="org" autocomplete="organization" required maxlength="200"></label>
      <label><span data-hi="मोबाइल नंबर">Mobile number</span><input name="phone" type="tel" inputmode="tel" autocomplete="tel" pattern="[0-9 +]{10,14}" required></label>
      <label><span data-hi="ईमेल (वैकल्पिक)">Email (optional)</span><input name="email" type="email" autocomplete="email" maxlength="160"></label>
      <label><span data-hi="किसमें रुचि है">Interested in</span>
        <select name="category">
          <option value="Not sure yet" data-hi="अभी तय नहीं">Not sure yet</option>
          <option value="Title sponsor" data-hi="टाइटल प्रायोजक">Title sponsor</option>
          <option value="Powered by" data-hi="पावर्ड बाय">Powered by</option>
          <option value="Associate partner" data-hi="एसोसिएट पार्टनर">Associate partner</option>
          <option value="Media partner" data-hi="मीडिया पार्टनर">Media partner</option>
          <option value="Awards or prizes" data-hi="पुरस्कार या इनाम">Awards or prizes</option>
        </select>
      </label>
      <label><span data-hi="संदेश (वैकल्पिक)">Message (optional)</span><textarea name="message" rows="3" maxlength="2000"></textarea></label>
      <label class="hp" aria-hidden="true">Website <input name="website" tabindex="-1" autocomplete="off"></label>
      <p class="form__error" role="alert" hidden></p>
      <button class="btn btn--navy" type="submit" data-hi="जानकारी भेजें">Send enquiry</button>
    </form>
    <div class="done" hidden tabindex="-1">
      <p class="done__kicker" data-hi="धन्यवाद, हमें आपकी जानकारी मिल गई।">Thank you, we have your details.</p>
      <p data-hi="SPECTS जल्द ही आपको कॉल करेगा।">SPECTS will call you soon.</p>
    </div>
  </section>
</main>
<?php page_foot(['scripts' => '<script src="/js/sponsors.js?v=2" defer></script>']);
