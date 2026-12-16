<?php
require_once __DIR__ . '/inc/layout.php';
http_response_code(404);
page_head('Page not found · SPECTS', 'This page does not exist on spects.in.', '/404', ['noindex' => true]);
?>
<main id="main" class="page notfound">
  <img src="/assets/gold-ball.webp" alt="" width="120" height="120">
  <h1 class="h2" data-hi="यह पेज नहीं मिला">This page isn't here</h1>
  <p class="lede" data-hi="लिंक में गलती हो सकती है। यहाँ से आगे बढ़ें:">The link may have a typo. Try one of these:</p>
  <p class="actions">
    <a class="btn btn--gold" href="/#register" data-hi="टीम का पंजीकरण करें">Register a team</a>
    <a class="btn btn--ghost" href="/upl" data-hi="टीमें और मैच">Teams and fixtures</a>
    <a class="btn btn--ghost" href="/" data-hi="होम पेज">Home page</a>
  </p>
</main>
<?php page_foot();
