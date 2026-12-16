// UPL page: fixtures, points table, teams, player of the match, fan vote, venue. Data from /api/public.php?r=upl.
(() => {
  const { $, esc, t, api, fmtDate, fmtTime, onLang, handlers } = window.SPECTS;
  let data = null;
  const teamSel = $("#fx-team");

  const teamName = (x) => (x ? x.name : t("To be decided", "तय होना बाकी"));
  const logo = (tm, cls = "logo") => tm && tm.logo ? `<img class="${cls}" src="${esc(tm.logo)}" alt="" loading="lazy">` : `<span class="${cls} logo--txt">${esc(tm ? tm.short : "?")}</span>`;
  const stageName = (s) => ({ League: t("League", "लीग"), "Quarter-final": t("Quarter-final", "क्वार्टर-फ़ाइनल"), "Semi-final": t("Semi-final", "सेमी-फ़ाइनल"), Final: t("Final", "फ़ाइनल") }[s] || s);

  function ics(m) {
    const d = new Date(m.starts_at);
    const f = (x) => x.toISOString().replace(/[-:]/g, "").replace(/\.\d{3}/, "");
    const end = new Date(d.getTime() + 4 * 3600e3);
    const body = ["BEGIN:VCALENDAR", "VERSION:2.0", "PRODID:-//SPECTS//UPL//EN", "BEGIN:VEVENT", `UID:upl-${m.id}@spects.in`, `DTSTAMP:${f(new Date())}`,
      `DTSTART:${f(d)}`, `DTEND:${f(end)}`, `SUMMARY:UPL: ${teamName(m.a.team)} v ${teamName(m.b.team)}`,
      `LOCATION:${(m.ground || "Patna").replace(/[,;]/g, " ")}`, "URL:https://spects.in/upl", "END:VEVENT", "END:VCALENDAR"].join("\r\n");
    return "data:text/calendar;charset=utf-8," + encodeURIComponent(body);
  }

  function drawFixtures() {
    const box = $("#fx-list");
    if (!data.fixtures.length) return;
    const pick = teamSel.value;
    const list = data.fixtures.filter((m) => !pick || [m.a.team && m.a.team.id, m.b.team && m.b.team.id].includes(+pick));
    let day = "";
    box.innerHTML = list.map((m) => {
      const dkey = m.starts_at.slice(0, 10);
      const head = dkey !== day ? `<h3 class="fx-day">${esc(fmtDate(m.starts_at, { weekday: "long", day: "numeric", month: "long" }))}</h3>` : "";
      day = dkey;
      const st = m.status === "live" ? `<span class="tag is-live">${t("LIVE", "लाइव")}</span>` : m.status === "done" ? `<span class="tag">${t("Result", "नतीजा")}</span>` : m.status === "abandoned" ? `<span class="tag">${t("Abandoned", "रद्द")}</span>` : "";
      const won = (k) => (m.result === k ? " is-win" : "");
      return `${head}<article class="fx" id="m${m.id}">
        <p class="fx__meta">${m.no ? `${t("Match", "मैच")} ${m.no} · ` : ""}${esc(stageName(m.stage))}${m.group ? ` · ${t("Group", "ग्रुप")} ${esc(m.group)}` : ""} · ${esc(fmtTime(m.starts_at))} ${st}</p>
        <div class="fx__side${won("t1")}">${logo(m.a.team)}<span class="fx__team">${esc(teamName(m.a.team))}</span><b>${esc(m.a.score)}</b></div>
        <div class="fx__side${won("t2")}">${logo(m.b.team)}<span class="fx__team">${esc(teamName(m.b.team))}</span><b>${esc(m.b.score)}</b></div>
        ${m.status === "live" && m.note ? `<p class="fx__note">${esc(m.note)}</p>` : ""}
        ${m.summary ? `<p class="fx__sum">${esc(m.summary)}</p>` : ""}
        <p class="fx__links">${m.ground ? `<span>${esc(m.ground)}</span>` : ""}
          ${m.status === "upcoming" ? `<a href="${ics(m)}" download="upl-match-${m.no || m.id}.ics">${t("Add to calendar", "कैलेंडर में जोड़ें")}</a>` : ""}
          ${m.scorecard ? `<a href="${esc(m.scorecard)}" target="_blank" rel="noopener">${t("Ball by ball", "गेंद-दर-गेंद")}</a>` : ""}</p>
      </article>`;
    }).join("") || `<p class="empty">${t("No matches for this team yet.", "इस टीम का अभी कोई मैच नहीं।")}</p>`;
  }

  function drawPoints() {
    const rows = data.points.filter((r) => r.p > 0 || data.fixtures.some((m) => m.stage === "League"));
    if (!data.fixtures.some((m) => m.status === "done")) return;
    const groups = [...new Set(rows.map((r) => r.group))];
    $("#pt-box").innerHTML = groups.map((g) => `${g ? `<h3 class="h4">${t("Group", "ग्रुप")} ${esc(g)}</h3>` : ""}
      <div class="table-wrap"><table class="points"><thead><tr><th scope="col">${t("Team", "टीम")}</th><th scope="col" title="Played">${t("P", "मै")}</th><th scope="col">${t("W", "जी")}</th><th scope="col">${t("L", "हा")}</th><th scope="col" class="opt">${t("T/NR", "टा/बे")}</th><th scope="col">${t("Pts", "अंक")}</th><th scope="col">NRR</th></tr></thead><tbody>
      ${rows.filter((r) => r.group === g).map((r, i) => `<tr${i < 2 ? ' class="top"' : ""}><th scope="row"><span class="pt-team">${esc(r.short)}</span> <span class="pt-full">${esc(r.team)}</span></th><td>${r.p}</td><td>${r.w}</td><td>${r.l}</td><td class="opt">${r.t + r.nr}</td><td><b>${r.pts}</b></td><td>${r.nrr > 0 ? "+" : ""}${r.nrr.toFixed(3)}</td></tr>`).join("")}
      </tbody></table></div>`).join("");
  }

  function drawTeams() {
    if (!data.teams.length) return;
    $("#tm-list").innerHTML = data.teams.map((tm) => `<details class="team">
      <summary>${logo(tm)}<span><b>${esc(tm.name)}</b><small>${[tm.city, tm.group ? `${t("Group", "ग्रुप")} ${tm.group}` : ""].filter(Boolean).map(esc).join(" · ")}</small></span></summary>
      ${tm.captain ? `<p>${t("Captain", "कप्तान")}: <b>${esc(tm.captain)}</b></p>` : ""}
      ${tm.squad.length ? `<ul class="squad">${tm.squad.map((p) => `<li>${esc(p)}</li>`).join("")}</ul>` : `<p class="small">${t("Squad to be announced.", "टीम के खिलाड़ियों की घोषणा जल्द।")}</p>`}
    </details>`).join("");
    const cur = teamSel.value;
    teamSel.innerHTML = `<option value="">${t("All teams", "सभी टीमें")}</option>` + data.teams.map((tm) => `<option value="${tm.id}">${esc(tm.name)}</option>`).join("");
    teamSel.value = cur;
  }

  function drawAwards() {
    const done = data.fixtures.filter((m) => m.potm).reverse();
    if (done.length) {
      $("#potm").innerHTML = done.map((m) => `<figure class="card-p">
        ${m.potm_photo ? `<img src="${esc(m.potm_photo)}" alt="${esc(m.potm)}" loading="lazy">` : `<div class="card-p__ph" aria-hidden="true"><svg viewBox="0 0 24 24" width="40%" height="40%" fill="currentColor"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7z"/></svg></div>`}
        <figcaption><span class="card-p__k">${t("Player of the match", "प्लेयर ऑफ़ द मैच")}</span><b>${esc(m.potm)}</b>${m.potm_note ? `<span>${esc(m.potm_note)}</span>` : ""}
        <small>${esc(teamName(m.a.team))} v ${esc(teamName(m.b.team))} · ${esc(fmtDate(m.starts_at, { day: "numeric", month: "short" }))}</small></figcaption></figure>`).join("");
    }
    const vote = $("#vote");
    if (data.settings.voting_open === "1" && data.candidates.length) {
      $("#cands").innerHTML = data.candidates.map((c) => `<label class="cand"><input type="radio" name="candidate" value="${c.id}" required>
        ${c.photo ? `<img src="${esc(c.photo)}" alt="" loading="lazy">` : `<span class="cand__ph" aria-hidden="true"><svg viewBox="0 0 24 24" width="40%" height="40%" fill="currentColor"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7z"/></svg></span>`}
        <span><b>${esc(c.name)}</b><small>${esc(c.team)}</small><small>${c.votes} ${t("votes", "वोट")}</small></span></label>`).join("");
      vote.hidden = false;
    } else vote.hidden = true;
  }

  function drawVenue() {
    const s = data.settings;
    if (s.venue_name) $("#vn-name").textContent = s.venue_name;
    $("#vn-addr").textContent = s.venue_address && s.venue_address !== s.venue_name ? s.venue_address : "";
    $("#vn-notes").textContent = s.venue_notes || "";
    if (s.venue_name) {
      const qy = encodeURIComponent(`${s.venue_name}, ${s.venue_address}`);
      const map = $("#vn-map");
      if (!map.firstChild) map.innerHTML = `<iframe title="${esc(s.venue_name)} on Google Maps" src="https://www.google.com/maps?q=${qy}&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>`;
      map.hidden = false;
      const dir = $("#vn-dir");
      dir.href = `https://www.google.com/maps/dir/?api=1&destination=${qy}`;
      dir.hidden = false;
    }
  }

  const drawAll = () => { if (!data) return; drawTeams(); drawFixtures(); drawPoints(); drawAwards(); drawVenue(); };
  teamSel.addEventListener("change", drawFixtures);
  api("upl").then((d) => { data = d; drawAll(); if (location.hash) { const el = document.querySelector(location.hash); el && el.scrollIntoView(); } }).catch(() => {});
  onLang(drawAll);

  // When live scores change (polled by site.js), refresh this page's lists too.
  document.addEventListener("spects:live", () => { if (data) api("upl").then((d) => { data = d; drawFixtures(); drawPoints(); }).catch(() => {}); });

  handlers.vote = (form) => {
    form.hidden = true;
    const done = form.nextElementSibling;
    done.hidden = false;
    done.focus();
    api("upl").then((d) => { data = d; }).catch(() => {});
  };
})();
