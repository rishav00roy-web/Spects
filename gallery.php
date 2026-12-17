<?php
require_once __DIR__ . '/inc/layout.php';
page_head('Gallery, videos and press coverage · SPECTS',
    'Photos and videos from SPECTS events and the All India University Premier League, and what newspapers and TV channels have reported.',
    '/gallery', ['og_title' => 'SPECTS · Gallery and media']);
?>
<main id="main" class="page">
  <header class="page__head">
    <h1 class="h2" data-hi="गैलरी और मीडिया">Gallery and media</h1>
  </header>
  <section class="block" aria-labelledby="ph-title">
    <h2 id="ph-title" class="h3" data-hi="तस्वीरें">Photos</h2>
    <div id="photos" class="gallery">
      <figure><a href="/assets/upl-poster.webp" data-full><img src="/assets/upl-poster.webp" alt="UPL Season 01 poster" loading="lazy" width="585" height="824"></a><figcaption data-hi="आधिकारिक पोस्टर">Official poster</figcaption></figure>
      <figure><a href="/assets/press-invite.webp" data-full><img src="/assets/press-invite.webp" alt="Hindi media invitation to the press conference" loading="lazy" width="555" height="824"></a><figcaption lang="hi">मीडिया आमंत्रण</figcaption></figure>
    </div>
  </section>
  <section class="block" aria-labelledby="vd-title" id="videos-block" hidden>
    <h2 id="vd-title" class="h3" data-hi="वीडियो">Videos</h2>
    <div id="videos" class="videos"></div>
  </section>
  <section class="block" aria-labelledby="pr-title" id="press-block" hidden>
    <h2 id="pr-title" class="h3" data-hi="खबरों में SPECTS">In the news</h2>
    <ul id="press" class="press"></ul>
  </section>
</main>
<dialog class="lightbox" id="lightbox" aria-label="Photo">
  <img alt="">
  <p class="lightbox__cap"></p>
  <div class="lightbox__bar"><button type="button" data-prev aria-label="Previous photo">‹</button><button type="button" data-close data-hi="बंद करें">Close</button><button type="button" data-next aria-label="Next photo">›</button></div>
</dialog>
<?php page_foot(['scripts' => '<script src="/js/gallery.js?v=2" defer></script>']);
