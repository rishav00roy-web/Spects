// Gallery: photos open full screen with swipe; YouTube videos load only when tapped, to save data.
(() => {
  const { $, $$, esc, t, api, fmtDate } = window.SPECTS;
  const box = $("#photos");
  api("gallery").then((d) => {
    if (d.photos.length) box.insertAdjacentHTML("afterbegin", d.photos.map((p) => `<figure><a href="${esc(p.full)}" data-full><img src="${esc(p.thumb)}" alt="${esc(p.caption)}" loading="lazy"${p.w ? ` width="${p.w}" height="${p.h}"` : ""}></a>${p.caption ? `<figcaption>${esc(p.caption)}</figcaption>` : ""}</figure>`).join(""));
    if (d.videos.length) {
      $("#videos").innerHTML = d.videos.map((v) => `<figure class="video"><button type="button" data-yt="${esc(v.youtube)}" aria-label="${esc(t("Play video", "वीडियो चलाएँ"))}: ${esc(v.caption)}"><img src="https://i.ytimg.com/vi/${esc(v.youtube)}/hqdefault.jpg" alt="" loading="lazy"><span class="play" aria-hidden="true">▶</span></button>${v.caption ? `<figcaption>${esc(v.caption)}</figcaption>` : ""}</figure>`).join("");
      $("#videos-block").hidden = false;
    }
    if (d.press.length) {
      $("#press").innerHTML = d.press.map((n) => `<li>${n.image ? `<a href="${esc(n.image)}" data-full class="press__img"><img src="${esc(n.image)}" alt="" loading="lazy"></a>` : ""}<div><p class="press__src">${esc(n.source)} · ${esc(fmtDate(n.published_on))}</p><p class="press__title">${n.link ? `<a href="${esc(n.link)}" target="_blank" rel="noopener">${esc(n.title)}</a>` : esc(n.title)}</p></div></li>`).join("");
      $("#press-block").hidden = false;
    }
  }).catch(() => {});

  document.addEventListener("click", (e) => {
    const yt = e.target.closest("[data-yt]");
    if (yt) yt.outerHTML = `<iframe src="https://www.youtube-nocookie.com/embed/${encodeURIComponent(yt.dataset.yt)}?autoplay=1&rel=0" title="Video" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>`;
  });

  // Lightbox
  const lb = $("#lightbox");
  const img = $("img", lb);
  const cap = $(".lightbox__cap", lb);
  let items = [], i = 0;
  const show = (n) => {
    i = (n + items.length) % items.length;
    const a = items[i];
    img.src = a.getAttribute("href");
    img.alt = $("img", a)?.alt || "";
    cap.textContent = a.closest("figure, li")?.querySelector("figcaption, .press__title")?.textContent || "";
  };
  document.addEventListener("click", (e) => {
    const a = e.target.closest("a[data-full]");
    if (!a || !lb.showModal) return;
    e.preventDefault();
    items = $$("a[data-full]");
    show(items.indexOf(a));
    lb.showModal();
  });
  lb.addEventListener("click", (e) => {
    if (e.target.closest("[data-close]") || e.target === lb) lb.close();
    if (e.target.closest("[data-next]")) show(i + 1);
    if (e.target.closest("[data-prev]")) show(i - 1);
  });
  lb.addEventListener("keydown", (e) => { if (e.key === "ArrowRight") show(i + 1); if (e.key === "ArrowLeft") show(i - 1); });
  let x0 = null;
  lb.addEventListener("touchstart", (e) => { x0 = e.touches[0].clientX; }, { passive: true });
  lb.addEventListener("touchend", (e) => { if (x0 === null) return; const dx = e.changedTouches[0].clientX - x0; if (Math.abs(dx) > 50) show(i + (dx < 0 ? 1 : -1)); x0 = null; });
})();
