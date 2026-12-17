<?php
require_once __DIR__ . '/inc/layout.php';
page_head('Volunteer at UPL Season 01 · SPECTS',
    'Students can help run the All India University Premier League in Patna, 7 to 17 March 2027: scoring, ground crew, media and photos, hospitality.',
    '/volunteer', ['og_title' => 'Volunteer at UPL Season 01']);
?>
<main id="main" class="page">
  <header class="page__head">
    <h1 class="h2" data-hi="वॉलंटियर बनें">Volunteer at UPL</h1>
    <p class="lede" data-hi="7 से 17 मार्च 2027 तक पटना में ऑल इंडिया यूनिवर्सिटी प्रीमियर लीग चलाने में मदद करें। मैदान के अंदर से क्रिकेट देखें और आयोजन का अनुभव पाएँ।">Help run the All India University Premier League in Patna from 7 to 17 March 2027. See the cricket from inside the ground and learn how a big event works.</p>
  </header>
  <section class="register" aria-labelledby="vo-title">
    <div class="register__copy">
      <h2 id="vo-title" class="h2" data-hi="नाम लिखवाएँ">Sign up</h2>
      <p data-hi="टूर्नामेंट से पहले SPECTS आपको पूरी जानकारी के लिए कॉल करेगा।">SPECTS will call you before the tournament with the details.</p>
    </div>
    <form class="form" data-form="volunteer" novalidate>
      <label><span data-hi="पूरा नाम">Full name</span><input name="name" autocomplete="name" required maxlength="120"></label>
      <label><span data-hi="मोबाइल नंबर">Mobile number</span><input name="phone" type="tel" inputmode="tel" autocomplete="tel" pattern="[0-9 +]{10,14}" required></label>
      <label><span data-hi="कॉलेज या विश्वविद्यालय">College or university</span><input name="org" maxlength="200"></label>
      <label><span data-hi="शहर">City</span><input name="city" autocomplete="address-level2" maxlength="100"></label>
      <label><span data-hi="किस काम में मदद करना चाहेंगे">How would you like to help?</span>
        <select name="category" required>
          <option value="" data-hi="चुनें">Choose one</option>
          <option value="Scoring" data-hi="स्कोरिंग">Scoring</option>
          <option value="Ground crew" data-hi="ग्राउंड क्रू">Ground crew</option>
          <option value="Media and photos" data-hi="मीडिया और फ़ोटो">Media and photos</option>
          <option value="Hospitality" data-hi="मेहमानों की देखभाल">Hospitality</option>
          <option value="Anything" data-hi="कोई भी काम">Anything that's needed</option>
        </select>
      </label>
      <label><span data-hi="कौन से दिन आ सकते हैं (वैकल्पिक)">Which days can you come? (optional)</span><textarea name="message" rows="2" maxlength="2000"></textarea></label>
      <label class="hp" aria-hidden="true">Website <input name="website" tabindex="-1" autocomplete="off"></label>
      <p class="form__error" role="alert" hidden></p>
      <button class="btn btn--navy" type="submit" data-hi="नाम भेजें">Sign up</button>
    </form>
    <div class="done" hidden tabindex="-1">
      <p class="done__kicker" data-hi="धन्यवाद! आपका नाम लिख लिया गया।">Thank you! You're on the list.</p>
      <p data-hi="SPECTS आपको कॉल करेगा।">SPECTS will call you.</p>
    </div>
  </section>
</main>
<?php page_foot();
