<?php
require_once __DIR__ . '/inc/layout.php';
page_head('Pay the UPL entry fee · SPECTS', 'Pay the All India University Premier League Season 01 entry fee by UPI and send SPECTS the transaction number.', '/pay', ['noindex' => true]);
?>
<main id="main" class="page">
  <header class="page__head">
    <h1 class="h2" data-hi="प्रवेश शुल्क भरें">Pay the entry fee</h1>
  </header>
  <section class="block" id="nofee" hidden>
    <p class="lede" data-hi="अभी ऑनलाइन कोई प्रवेश शुल्क नहीं लिया जा रहा। कोई शुल्क होगा तो SPECTS कॉल पर बताएगा।">There is no entry fee to pay online right now. If there is a fee, SPECTS will tell you when they call.</p>
    <p><a class="btn btn--gold" href="/#register" data-hi="टीम का पंजीकरण करें">Register a team</a></p>
  </section>
  <section class="block pay" id="payblock" hidden>
    <ol class="steps">
      <li>
        <h2 class="h4" data-hi="1. UPI से भुगतान करें">1. Pay by UPI</h2>
        <p class="pay__amt"><span data-hi="राशि">Amount</span> <strong id="amt"></strong></p>
        <p><a class="btn btn--gold" id="upi-btn" data-hi="UPI ऐप से भुगतान करें">Pay with a UPI app</a></p>
        <p class="small" data-hi="कंप्यूटर पर हैं? फ़ोन के UPI ऐप से यह QR कोड स्कैन करें।">On a computer? Scan this QR code with any UPI app on your phone.</p>
        <canvas id="upi-qr" width="600" height="600" aria-label="UPI QR code"></canvas>
        <p class="small"><span data-hi="UPI ID:">UPI ID:</span> <b id="upi-id"></b></p>
      </li>
      <li>
        <h2 class="h4" data-hi="2. ट्रांज़ैक्शन नंबर भेजें">2. Send us the transaction number</h2>
        <p data-hi="भुगतान के बाद, अपने UPI ऐप में UTR या UPI Ref नंबर देखें (आमतौर पर 12 अंक) और यहाँ लिखें।">After paying, find the UTR or UPI reference number in your UPI app (usually 12 digits) and enter it here.</p>
        <form class="form form--dark" data-form="payment" novalidate>
          <label><span data-hi="पंजीकरण नंबर">Entry number</span><input name="ref" id="ref" required placeholder="UPL-014" autocapitalize="characters" maxlength="16"></label>
          <label><span data-hi="भुगतान करने वाले का नाम">Name of the person who paid</span><input name="name" autocomplete="name" required maxlength="120"></label>
          <label><span data-hi="मोबाइल नंबर">Mobile number</span><input name="phone" type="tel" inputmode="tel" autocomplete="tel" pattern="[0-9 +]{10,14}" required></label>
          <label><span data-hi="UTR / UPI Ref नंबर">UTR / UPI reference number</span><input name="utr" inputmode="numeric" required minlength="8" maxlength="40"></label>
          <label class="hp" aria-hidden="true">Website <input name="website" tabindex="-1" autocomplete="off"></label>
          <p class="form__error" role="alert" hidden></p>
          <button class="btn btn--gold" type="submit" data-hi="भेजें">Send</button>
        </form>
        <div class="done" hidden tabindex="-1">
          <p class="done__kicker" data-hi="धन्यवाद! हम आपके भुगतान की जाँच करके पुष्टि करेंगे।">Thank you! We'll check the payment and confirm.</p>
        </div>
      </li>
    </ol>
  </section>
</main>
<?php page_foot(['scripts' => '<script src="/js/qrcode.js" defer></script><script src="/js/pay.js?v=2" defer></script>']);
