// SPECTS — page behaviour. Plain JS + GSAP (ScrollTrigger, SplitText). No build step.

// Mobile menu
const toggle = document.querySelector(".nav__toggle");
const links = document.getElementById("nav-links");
toggle.addEventListener("click", () => {
  const open = toggle.getAttribute("aria-expanded") !== "true";
  toggle.setAttribute("aria-expanded", open);
  links.classList.toggle("is-open", open);
});
links.addEventListener("click", (e) => {
  if (e.target.closest("a")) { toggle.setAttribute("aria-expanded", "false"); links.classList.remove("is-open"); }
});

// Countdown to the team-entry deadline
const count = document.querySelector(".count");
const deadline = new Date(count.dataset.deadline).getTime();
const units = { d: count.querySelector('[data-unit="d"]'), h: count.querySelector('[data-unit="h"]'), m: count.querySelector('[data-unit="m"]') };
function tick() {
  const left = Math.max(0, deadline - Date.now());
  units.d.textContent = Math.floor(left / 864e5);
  units.h.textContent = String(Math.floor(left / 36e5) % 24).padStart(2, "0");
  units.m.textContent = String(Math.floor(left / 6e4) % 60).padStart(2, "0");
  if (left === 0) count.querySelector(".count__label").textContent = "Team entries are closed for Season 01";
}
tick();
setInterval(tick, 30000);

// Registration: compose a WhatsApp message to the director
const form = document.getElementById("reg-form");
const err = form.querySelector(".form__error");
form.addEventListener("submit", (e) => {
  e.preventDefault();
  const bad = [...form.elements].filter((el) => el.tagName === "INPUT" && !el.checkValidity());
  form.querySelectorAll("input").forEach((el) => el.setAttribute("aria-invalid", bad.includes(el)));
  if (bad.length) {
    err.textContent = bad[0].name === "phone" && bad[0].value
      ? "Please enter a 10-digit mobile number."
      : "Please fill in all four details so we can call you back.";
    err.hidden = false;
    bad[0].focus();
    return;
  }
  err.hidden = true;
  const d = Object.fromEntries(new FormData(form));
  const msg = `UPL Season 01 team entry\nUniversity: ${d.university}\nName: ${d.name}\nMobile: ${d.phone}\nCity: ${d.city}`;
  window.open(`https://wa.me/917488511660?text=${encodeURIComponent(msg)}`, "_blank", "noopener");
});

// Motion
gsap.registerPlugin(ScrollTrigger, SplitText);

const nav = document.querySelector(".nav");
const solidNav = () => nav.classList.toggle("is-solid", scrollY > 80);
addEventListener("scroll", solidNav, { passive: true });
solidNav();

// Hide the phone action dock while the registration form itself is on screen.
const dock = document.querySelector(".dock");
ScrollTrigger.create({
  trigger: ".register", start: "top 80%", end: "bottom 20%",
  onToggle: (self) => dock.classList.toggle("is-hidden", self.isActive),
});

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
    .from(".hero__crest", { autoAlpha: 0, scale: 0.85, filter: "blur(8px)", duration: 1.1 }, 0.35)
    .from(word.chars, { yPercent: 110, duration: 1.1, stagger: 0.06 }, 0.5)
    .from([".hero__name", ".hero__hi", ".hero__line"], { autoAlpha: 0, y: 14, duration: 0.8, stagger: 0.08 }, 0.9)
    .from(".pass", { autoAlpha: 0, y: 40, duration: 1.1 }, 1.0)
    .from(".count__ball", { rotation: -540, x: 120, autoAlpha: 0, duration: 1.6, ease: "power3.out" }, 1.2);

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
    rotation: wide ? -6 : -2, y: 50, autoAlpha: 0, duration: 1.1, ease: "expo.out",
    scrollTrigger: { trigger: ".ticket", start: "top 88%", toggleActions: "play none none reverse" },
  });

  // Photos open like a curtain as they arrive.
  ScrollTrigger.batch(".work__img", {
    start: "top 88%", once: true,
    onEnter: (els) => gsap.fromTo(els, { clipPath: "inset(18% 8% 18% 8% round 14px)" },
      { clipPath: "inset(0% 0% 0% 0% round 14px)", duration: 1.2, ease: "expo.out", stagger: 0.1 }),
  });

  return () => word.revert();
});

window.addEventListener("load", () => ScrollTrigger.refresh());
