// Lenis smooth scrolling for mouse wheels and trackpads. Phones keep their own native
// touch scrolling (Lenis leaves touch alone by default), and anyone who asks their device
// for reduced motion gets plain scrolling.
(function () {
  if (!window.Lenis || matchMedia("(prefers-reduced-motion: reduce)").matches) return;
  const gsapOn = !!(window.gsap && window.ScrollTrigger);
  const lenis = new Lenis({
    lerp: 0.1,
    anchors: true, // uses the CSS scroll-padding and scroll-margin, like native jumps
    autoRaf: !gsapOn,
    // Let menus, dialogs and sideways scrollers scroll themselves.
    prevent: (node) => !!node.closest("dialog, .island, .posters, .potm, .table-wrap, .jump, .live"),
  });
  window.lenis = lenis;

  if (gsapOn) { // one clock for both, so scroll animations stay glued to the page
    lenis.on("scroll", ScrollTrigger.update);
    gsap.ticker.add((t) => lenis.raf(t * 1000));
    gsap.ticker.lagSmoothing(0);
  }

  // Freeze the page while the island's More sheet is open.
  const toggle = document.querySelector(".island__more");
  if (toggle) new MutationObserver(() => {
    toggle.getAttribute("aria-expanded") === "true" ? lenis.stop() : lenis.start();
  }).observe(toggle, { attributes: true, attributeFilter: ["aria-expanded"] });
})();
