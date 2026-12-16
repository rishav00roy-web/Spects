// Sponsors page: logos grouped by tier.
(() => {
  const { $, esc, site } = window.SPECTS;
  site.then((d) => {
    if (!d || !d.sponsors.length) return;
    const tiers = [...new Set(d.sponsors.map((s) => s.tier))];
    $("#tiers").innerHTML = tiers.map((tier) => `<h3 class="partners__title">${esc(tier)}</h3><div class="logos">${d.sponsors.filter((s) => s.tier === tier).map((s) => {
      const inner = s.logo ? `<img src="${esc(s.logo)}" alt="${esc(s.name)}" loading="lazy">` : `<span>${esc(s.name)}</span>`;
      return s.url ? `<a href="${esc(s.url)}" target="_blank" rel="noopener sponsored">${inner}</a>` : `<div>${inner}</div>`;
    }).join("")}</div>`).join("");
    $("#our-sponsors").hidden = false;
  });
})();
