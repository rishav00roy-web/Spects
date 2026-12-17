// Rules page: FAQ and downloads, edited in the admin.
(() => {
  const { $, esc, t, api, onLang } = window.SPECTS;
  let d = null;
  const draw = () => {
    if (!d) return;
    $("#faq").innerHTML = d.faq.map((f, i) => `<details class="qa"${i === 0 ? " open" : ""}><summary>${esc(t(f.q, f.q_hi))}</summary><p>${esc(t(f.a, f.a_hi)).replace(/\n/g, "<br>")}</p></details>`).join("");
    if (d.downloads.length) {
      $("#dl-list").innerHTML = d.downloads.map((x) => `<li><a href="${esc(x.url)}" target="_blank" rel="noopener"><span class="dl__icon" aria-hidden="true">${x.mime === "application/pdf" ? "PDF" : "IMG"}</span>${esc(x.caption)}</a></li>`).join("");
      $("#downloads").hidden = false;
    }
  };
  api("faq").then((x) => { d = x; draw(); }).catch(() => { $("#faq").innerHTML = ""; });
  onLang(draw);
})();
