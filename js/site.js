// SPECTS — shared page behaviour: language switch, menu, live scores, forms, visitor count. Plain JS, no build step.
(() => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const store = {
    get: (k) => { try { return localStorage.getItem(k); } catch { return null; } },
    set: (k, v) => { try { localStorage.setItem(k, v); } catch { /* private mode */ } },
  };
  const esc = (s) => String(s ?? "").replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));

  // ---- language ----
  let lang = store.get("lang") || ((navigator.language || "").toLowerCase().startsWith("hi") ? "hi" : "en");
  const langFns = [];
  const t = (en, hi) => (lang === "hi" && hi ? hi : en);
  function applyLang() {
    document.documentElement.lang = lang;
    $$("[data-hi]").forEach((el) => {
      if (!("en" in el.dataset)) el.dataset.en = el.textContent;
      el.textContent = lang === "hi" ? el.dataset.hi : el.dataset.en;
    });
    $$("[data-hi-aria-label]").forEach((el) => {
      if (!("enAria" in el.dataset)) el.dataset.enAria = el.getAttribute("aria-label") || "";
      el.setAttribute("aria-label", lang === "hi" ? el.dataset.hiAriaLabel : el.dataset.enAria);
    });
    $$("[data-hi-placeholder]").forEach((el) => {
      if (!("enPh" in el.dataset)) el.dataset.enPh = el.placeholder;
      el.placeholder = lang === "hi" ? el.dataset.hiPlaceholder : el.dataset.enPh;
    });
    $$("[data-lang-toggle]").forEach((b) => {
      b.textContent = lang === "hi" ? "English" : "हिंदी";
      b.lang = lang === "hi" ? "en" : "hi";
      b.setAttribute("aria-label", lang === "hi" ? "Switch to English" : "हिंदी में देखें");
    });
    langFns.forEach((fn) => fn(lang));
  }
  document.addEventListener("click", (e) => {
    if (!e.target.closest("[data-lang-toggle]")) return;
    lang = lang === "hi" ? "en" : "hi";
    store.set("lang", lang);
    applyLang();
  });

  const fmtDate = (iso, o = { day: "numeric", month: "short", year: "numeric" }) => {
    const d = new Date(iso);
    return isNaN(d) ? "" : d.toLocaleDateString(lang === "hi" ? "hi-IN" : "en-IN", { timeZone: "Asia/Kolkata", ...o });
  };
  const fmtTime = (iso) => new Date(iso).toLocaleTimeString(lang === "hi" ? "hi-IN" : "en-IN", { timeZone: "Asia/Kolkata", hour: "numeric", minute: "2-digit" });

  // ---- data ----
  const api = (r) => fetch(`/api/public.php?r=${r}`, { headers: { Accept: "application/json" } }).then((x) => (x.ok ? x.json() : Promise.reject(x.status)));
  const site = api("site").catch(() => null);

  // ---- menu and top bar ----
  const toggle = $(".nav__toggle");
  const links = $("#nav-links");
  if (toggle && links) {
    toggle.addEventListener("click", () => {
      const open = toggle.getAttribute("aria-expanded") !== "true";
      toggle.setAttribute("aria-expanded", open);
      links.classList.toggle("is-open", open);
    });
    links.addEventListener("click", (e) => {
      if (e.target.closest("a")) { toggle.setAttribute("aria-expanded", "false"); links.classList.remove("is-open"); }
    });
  }
  const nav = $(".nav");
  const solid = () => nav && nav.classList.toggle("is-solid", scrollY > 80 || !document.body.classList.contains("home"));
  addEventListener("scroll", solid, { passive: true });
  solid();

  // Hide the phone dock on the home hero (its own buttons are right there) and while a form
  // is on screen, so it never covers the send button.
  const dock = $(".dock");
  if (dock && "IntersectionObserver" in window) {
    const seen = new Set();
    const hero0 = $(".hero");
    if (hero0) dock.classList.add("is-hidden"); // start hidden on the home hero, no flash
    const io = new IntersectionObserver((es) => {
      es.forEach((x) => (x.isIntersecting ? seen.add(x.target) : seen.delete(x.target)));
      dock.classList.toggle("is-hidden", seen.size > 0 || !!(hero0 && hero0.inView));
    }, { rootMargin: "-20% 0px -20% 0px" });
    $$(".register, form[data-form], .done").forEach((f) => io.observe(f));
    if (hero0) {
      new IntersectionObserver(([x]) => {
        hero0.inView = x.isIntersecting;
        dock.classList.toggle("is-hidden", x.isIntersecting || seen.size > 0);
      }, { rootMargin: "0px 0px -35% 0px" }).observe(hero0);
    }
  }

  // ---- settings-driven bits: WhatsApp number, social links, sponsors, news ----
  site.then((d) => {
    if (!d) return;
    const s = d.settings;
    if (s.whatsapp) $$('a[href^="https://wa.me/"]').forEach((a) => { a.href = a.href.replace(/wa\.me\/\d+/, `wa.me/${s.whatsapp}`); });
    let anySocial = false;
    $$("[data-social]").forEach((a) => {
      const url = s[a.dataset.social];
      if (url) { a.href = url; a.hidden = false; anySocial = true; }
    });
    const follow = $("#follow");
    if (follow && anySocial) follow.hidden = false;

    const sp = $("[data-sponsors]");
    if (sp && d.sponsors.length) {
      sp.innerHTML = d.sponsors.map((x) => {
        const inner = x.logo ? `<img src="${esc(x.logo)}" alt="${esc(x.name)}" loading="lazy">` : `<span>${esc(x.name)}</span>`;
        return x.url ? `<a href="${esc(x.url)}" target="_blank" rel="noopener sponsored">${inner}</a>` : `<div>${inner}</div>`;
      }).join("");
      $("#sponsors-strip").hidden = false;
    }

    const news = $("[data-news]");
    if (news && d.news.length) {
      const draw = () => {
        news.innerHTML = d.news.map((n) => `<article class="post">
          ${n.image ? `<img class="post__img" src="${esc(n.image)}" alt="" loading="lazy">` : ""}
          <time datetime="${esc(n.published_on)}">${esc(fmtDate(n.published_on, { day: "numeric", month: "long", year: "numeric" }))}</time>
          <h3>${esc(t(n.title, n.title_hi))}</h3>
          ${n.body ? `<p>${esc(t(n.body, n.body_hi)).replace(/\n/g, "<br>")}</p>` : ""}</article>`).join("");
      };
      draw();
      langFns.push(draw);
    }
    drawLive(d.live);
  });

  // ---- live score strip on every page ----
  const liveBox = $("#live");
  let livePoll = null;
  function drawLive(list) {
    if (!liveBox) return;
    list = list || [];
    if (!list.length) { liveBox.hidden = true; return; }
    const side = (x) => `<b>${esc(x.team ? x.team.short : "TBD")}</b> ${esc(x.score)}`;
    liveBox.innerHTML = list.map((m) => `<a class="live__item" href="/upl#m${m.id}">
      <span class="live__tag ${m.status === "live" ? "is-live" : ""}">${m.status === "live" ? t("LIVE", "लाइव") : t("RESULT", "नतीजा")}</span>
      <span class="live__score">${side(m.a)} <i>v</i> ${side(m.b)}</span>
      ${m.status === "live" && m.note ? `<span class="live__note">${esc(m.note)}</span>` : ""}
      ${m.status !== "live" && m.summary ? `<span class="live__note">${esc(m.summary)}</span>` : ""}</a>`).join("");
    liveBox.hidden = false;
    const anyLive = list.some((m) => m.status === "live");
    if (anyLive && !livePoll) livePoll = setInterval(() => { if (!document.hidden) api("live").then((x) => { drawLive(x.live); document.dispatchEvent(new CustomEvent("spects:live", { detail: x.live })); }).catch(() => {}); }, 30000);
    if (!anyLive && livePoll) { clearInterval(livePoll); livePoll = null; }
  }
  langFns.push(() => site.then((d) => d && drawLive(d.live)));

  // ---- forms ----
  const msgs = {
    required: ["Please fill in every required detail.", "कृपया सभी ज़रूरी जानकारी भरें।"],
    phone: ["Please enter a 10-digit mobile number.", "कृपया 10 अंकों का मोबाइल नंबर लिखें।"],
    email: ["Please check the email address.", "कृपया ईमेल पता जाँचें।"],
    url: ["Please check the link.", "कृपया लिंक जाँचें।"],
    sending: ["Sending…", "भेजा जा रहा है…"],
    network: ["No connection. Please check your internet and try again.", "इंटरनेट नहीं मिला। कृपया दोबारा कोशिश करें।"],
  };
  const m = (k) => t(...msgs[k]);
  const formOpened = new WeakMap();
  const handlers = {};

  $$("form[data-form]").forEach((form) => {
    form.addEventListener("focusin", () => { if (!formOpened.has(form)) formOpened.set(form, Date.now()); }, { once: true });
    const err = $(".form__error", form);
    form.addEventListener("submit", async (e) => {
      e.preventDefault();
      const fields = $$("input, select, textarea", form).filter((el) => el.name && el.name !== "website");
      const bad = fields.filter((el) => !el.checkValidity());
      fields.forEach((el) => el.setAttribute("aria-invalid", bad.includes(el)));
      if (bad.length) {
        const b = bad[0];
        err.textContent = b.name === "phone" && b.value ? m("phone") : b.type === "email" && b.value ? m("email") : b.type === "url" && b.value ? m("url") : m("required");
        err.hidden = false;
        b.focus();
        return;
      }
      const data = Object.fromEntries(new FormData(form));
      data.form = form.dataset.form;
      data.t = formOpened.get(form) || Date.now() - 10000;
      const btn = $("button[type=submit]", form);
      const label = btn.textContent;
      btn.disabled = true;
      btn.textContent = m("sending");
      err.hidden = true;
      try {
        const res = await fetch("/api/submit.php", { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify(data) });
        const out = await res.json().catch(() => ({ ok: false, error: m("network") }));
        if (!out.ok) throw new Error(out.error || m("network"));
        (handlers[data.form] || handlers.default)(form, data, out);
      } catch (x) {
        err.textContent = x instanceof TypeError ? m("network") : x.message;
        err.hidden = false;
      } finally {
        btn.disabled = false;
        btn.textContent = label;
      }
    });
  });

  handlers.default = (form) => {
    const done = form.nextElementSibling && form.nextElementSibling.classList.contains("done") ? form.nextElementSibling : null;
    form.reset();
    if (done) { form.hidden = true; done.hidden = false; done.focus(); }
  };

  handlers.register = async (form, d, out) => {
    const done = $("#reg-done");
    const s = (await site)?.settings || {};
    $("[data-ref]", done).textContent = out.ref;
    $(".done__dup", done).hidden = !out.duplicate;
    const msg = `UPL Season 01 team entry ${out.ref}\nUniversity: ${d.university} (${d.uni_type || "-"})\nCity: ${d.city}\nTeam manager: ${d.name}\nMobile: ${d.phone}` + (d.captain ? `\nCaptain: ${d.captain}` : "");
    $("[data-wa]", done).href = `https://wa.me/${s.whatsapp || "917488511660"}?text=${encodeURIComponent(msg)}`;
    const pay = $("[data-pay]", done);
    if (out.fee > 0) { pay.href = `/pay?ref=${encodeURIComponent(out.ref)}`; pay.hidden = false; }
    form.reset();
    form.hidden = true;
    done.hidden = false;
    done.focus();
    try { store.set("upl_ref", out.ref); } catch { /* ignore */ }
  };

  // ---- visitor count: no cookies, see /privacy ----
  try {
    const src = new URLSearchParams(location.search).get("src") || "";
    const body = JSON.stringify({ p: location.pathname, r: document.referrer, s: src, w: innerWidth, l: lang });
    if (!navigator.sendBeacon || !navigator.sendBeacon("/api/t.php", body)) fetch("/api/t.php", { method: "POST", body, keepalive: true }).catch(() => {});
  } catch { /* never block the page */ }

  // ---- installable app: works offline for pages already seen ----
  if ("serviceWorker" in navigator && location.protocol === "https:") addEventListener("load", () => navigator.serviceWorker.register("/sw.js").catch(() => {}));

  window.SPECTS = { $, $$, esc, t, api, site, fmtDate, fmtTime, onLang: (fn) => { langFns.push(fn); fn(lang); }, get lang() { return lang; }, handlers };
  applyLang();
})();
