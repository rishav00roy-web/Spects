<?php
require_once __DIR__ . '/inc/layout.php';
page_head('SPECTS Talent Search · Apply',
    'SPECTS looks for young players and performers in colleges and universities across India. Apply with a short video link: cricket, singing, dance, anchoring, acting and more.',
    '/talent', ['og_title' => 'SPECTS Talent Search · Apply now']);
?>
<main id="main" class="page">
  <header class="page__head page__head--photo">
    <img class="page__photo" src="/assets/work-talent.webp" alt="A young batter in the nets with a coach watching" width="760" height="1158">
    <div>
      <h1 class="h2" data-hi="टैलेंट सर्च">Talent Search</h1>
      <p class="lede" data-hi="हम कॉलेजों और विश्वविद्यालयों में युवा खिलाड़ियों और कलाकारों को खोजते हैं और उन्हें ऐसा मंच देते हैं जिसे लोग देखते हैं।">We look for young players and performers in colleges and universities, and give them a stage people watch.</p>
    </div>
  </header>
  <section class="register" aria-labelledby="ap-title">
    <div class="register__copy">
      <h2 id="ap-title" class="h2" data-hi="आवेदन करें">Apply</h2>
      <p data-hi="अपनी जानकारी और अपने हुनर का एक छोटा वीडियो लिंक भेजें (YouTube, Instagram या Google Drive)। चुने गए आवेदकों से SPECTS संपर्क करेगा।">Send your details and a link to a short video of your talent (YouTube, Instagram or Google Drive). SPECTS will contact shortlisted applicants.</p>
    </div>
    <form class="form" data-form="talent" novalidate>
      <label><span data-hi="पूरा नाम">Full name</span><input name="name" autocomplete="name" required maxlength="120"></label>
      <label><span data-hi="उम्र">Age</span><input name="age" type="number" inputmode="numeric" min="8" max="60" required></label>
      <label><span data-hi="मोबाइल नंबर">Mobile number</span><input name="phone" type="tel" inputmode="tel" autocomplete="tel" pattern="[0-9 +]{10,14}" required></label>
      <label><span data-hi="शहर">City</span><input name="city" autocomplete="address-level2" required maxlength="100"></label>
      <label><span data-hi="कॉलेज या विश्वविद्यालय (वैकल्पिक)">College or university (optional)</span><input name="org" maxlength="200"></label>
      <label><span data-hi="हुनर">Talent</span>
        <select name="category" required>
          <option value="" data-hi="चुनें">Choose one</option>
          <option value="Cricket" data-hi="क्रिकेट">Cricket</option>
          <option value="Other sport" data-hi="अन्य खेल">Other sport</option>
          <option value="Singing" data-hi="गायन">Singing</option>
          <option value="Dance" data-hi="नृत्य">Dance</option>
          <option value="Anchoring" data-hi="एंकरिंग">Anchoring</option>
          <option value="Acting" data-hi="अभिनय">Acting</option>
          <option value="Other" data-hi="अन्य">Other</option>
        </select>
      </label>
      <label><span data-hi="वीडियो लिंक (वैकल्पिक)">Video link (optional)</span><input name="link" type="url" inputmode="url" placeholder="https://" maxlength="500"></label>
      <label><span data-hi="अपने बारे में कुछ लिखें (वैकल्पिक)">Tell us about yourself (optional)</span><textarea name="message" rows="3" maxlength="2000"></textarea></label>
      <label class="hp" aria-hidden="true">Website <input name="website" tabindex="-1" autocomplete="off"></label>
      <p class="form__error" role="alert" hidden></p>
      <button class="btn btn--navy" type="submit" data-hi="आवेदन भेजें">Send application</button>
    </form>
    <div class="done" hidden tabindex="-1">
      <p class="done__kicker" data-hi="आवेदन मिल गया। शुभकामनाएँ!">Application received. Good luck!</p>
      <p data-hi="चुने जाने पर SPECTS आपको कॉल करेगा।">SPECTS will call you if you are shortlisted.</p>
    </div>
  </section>
</main>
<?php page_foot();
