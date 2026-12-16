// SPECTS — page behaviour. Plain JS + GSAP (ScrollTrigger, SplitText). No build step.

// Home page only. Shared behaviour (menu, language, forms) is in js/site.js.

// Countdown to the next date that matters: entries close, then the first ball, then the finale.
const count = document.querySelector(".count");
const units = { d: count.querySelector('[data-unit="d"]'), h: count.querySelector('[data-unit="h"]'), m: count.querySelector('[data-unit="m"]') };
const label = count.querySelector(".count__label");
let stages = [{ at: new Date(count.dataset.deadline).getTime(), en: "Team entries close 27 January 2027", hi: "टीम पंजीकरण 27 जनवरी 2027 को बंद" }];
const ist = (s) => new Date(s.replace(" ", "T") + (s.length <= 10 ? "T23:59:59" : ":00") + "+05:30").getTime();
SPECTS.site.then((d) => {
  if (!d) return;
  const s = d.settings;
  stages = [
    { at: ist(s.entries_close), en: "Team entries close in", hi: "टीम पंजीकरण बंद होने में" },
    { at: ist(s.first_ball), en: "First ball in", hi: "पहली गेंद में" },
    { at: ist(s.finale), en: "Grand finale in", hi: "ग्रैंड फ़ाइनल में" },
  ];
  tick();
});
function tick() {
  const now = Date.now();
  const st = stages.find((x) => x.at > now);
  if (!st) { label.textContent = SPECTS.t("Season 01 is complete. Thank you, Patna.", "सीज़न 01 पूरा हुआ। धन्यवाद, पटना।"); count.querySelector(".count__grid").hidden = true; return; }
  const left = st.at - now;
  label.textContent = SPECTS.t(st.en, st.hi);
  units.d.textContent = Math.floor(left / 864e5);
  units.h.textContent = String(Math.floor(left / 36e5) % 24).padStart(2, "0");
  units.m.textContent = String(Math.floor(left / 6e4) % 60).padStart(2, "0");
}
SPECTS.onLang(tick);
setInterval(tick, 30000);

// Motion
gsap.registerPlugin(ScrollTrigger, SplitText);

const stops = gsap.utils.toArray(".stop");
const lightStops = (p) => stops.forEach((s, i) => s.classList.toggle("is-lit", p >= i / (stops.length - 1) - 0.02));

const mm = gsap.matchMedia();

mm.add({
  motion: "(prefers-reduced-motion: no-preference)",
  wide: "(min-width: 1001px)",
}, (ctx) => {
  const { motion, wide } = ctx.conditions;

  if (!motion) { // finished state, no movement
    gsap.set(".road__fill", wide ? { scaleX: 1 } : { scaleY: 1 });
    lightStops(1);
    return;
  }

  // The one authored moment: the stadium lights come up, the name rises, the pass arrives.
  const word = SplitText.create(".hero__word", { type: "chars", mask: "chars" });
  gsap.timeline({ defaults: { ease: "expo.out" } })
    .fromTo(".hero__bg img", { filter: "brightness(.15) saturate(.6)", scale: 1.12 },
      { filter: "brightness(1) saturate(1)", scale: 1, duration: 2.4, ease: "power2.out" })
    .from(".hero__crest", { autoAlpha: 0, scale: 0.94, filter: "blur(6px)", duration: 0.9 }, 0.25)
    .from(word.chars, { yPercent: 110, duration: 0.9, stagger: { each: 0.05, ease: "power1.in" } }, 0.35)
    .from([".hero__name", ".hero__hi", ".hero__line"], { autoAlpha: 0, y: 10, duration: 0.6, stagger: 0.06 }, 0.7)
    .from(".pass", { autoAlpha: 0, y: 24, duration: 0.8 }, 0.8)
    .from(".count__ball", { rotation: -360, x: 80, autoAlpha: 0, duration: 1.2, ease: "power3.out" }, 0.95);

  // Scrolling the page keeps the gold ball turning.
  gsap.to(".count__ball", { rotation: "+=360", ease: "none",
    scrollTrigger: { trigger: ".hero", start: "top top", end: "bottom top", scrub: 0.5 } });

  // Season road: scroll draws the rail and lights each date; the trophy rises at the end.
  gsap.timeline({
    scrollTrigger: {
      trigger: wide ? ".road" : ".road__track",
      start: wide ? "top top" : "top 70%",
      end: wide ? "+=120%" : "bottom 55%",
      pin: wide ? ".road__inner" : false,
      scrub: 0.6,
      onUpdate: (self) => lightStops(self.progress),
    },
  }).fromTo(".road__fill", wide ? { scaleX: 0 } : { scaleY: 0 }, wide ? { scaleX: 1, ease: "none" } : { scaleY: 1, ease: "none" })
    .fromTo(".road__trophy", { y: 80, scale: 0.85, filter: "brightness(.35)" },
      { y: 0, scale: 1, filter: "brightness(1.05)", ease: "power2.out" }, wide ? 0.3 : 0.6);

  // Ticket settles in.
  gsap.from(".ticket", {
    rotation: wide ? -4 : -2, y: 32, autoAlpha: 0, duration: 0.8, ease: "expo.out",
    scrollTrigger: { trigger: ".ticket", start: "top 88%", once: true },
  });

  // Photos open like a curtain as they arrive.
  ScrollTrigger.batch(".work__img", {
    start: "top 88%", once: true,
    onEnter: (els) => gsap.fromTo(els, { clipPath: "inset(18% 8% 18% 8% round 14px)" },
      { clipPath: "inset(0% 0% 0% 0% round 14px)", duration: 0.9, ease: "expo.out", stagger: 0.08 }),
  });

  return () => word.revert();
});

window.addEventListener("load", () => ScrollTrigger.refresh());
