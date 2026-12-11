(() => {
  const track = document.querySelector(".tl-green-feature-scroll");
  if (!track) return;

  const stage = track.querySelector(".tl-green-feature-stage");
  const row = stage.querySelector(".tl-green-features");
  const anchor = track.querySelector(".tl-green-feature-anchor");
  const specs = stage.querySelector(".tl-green-spec-panel");
  const specsAnchor = track.querySelector(".tl-green-spec-anchor");
  const motion = window.matchMedia("(max-width: 870px) and (min-height: 360px) and (prefers-reduced-motion: no-preference)");
  const quote = document.querySelector(".tl-green-quote-form");
  const quantity = quote.querySelector("#tl-green-quote-quantity");
  const decrease = quote.querySelector('[data-step="-1"]');
  let frame = 0;
  let distance = 0;
  let scrollDistance = 0;
  let previousProgress = null;

  function render() {
    frame = 0;
    if (!motion.matches || !distance) return;

    const top = parseFloat(getComputedStyle(stage).insetBlockStart);
    const progress = Math.min(1, Math.max(0, (top - track.getBoundingClientRect().top) / scrollDistance));
    if (progress === previousProgress) return;
    row.scrollLeft = progress * distance;
    previousProgress = progress;
  }

  function schedule() {
    if (motion.matches && !frame) frame = requestAnimationFrame(render);
  }

  function measure() {
    if (!motion.matches) return;
    distance = row.scrollWidth - row.clientWidth;
    scrollDistance = Math.round(distance * .72);
    track.style.setProperty("--green-feature-distance", `${scrollDistance}px`);
    track.style.setProperty("--green-intro-offset", `${row.offsetTop}px`);
    track.style.setProperty("--green-spec-offset", `${specs.offsetTop + scrollDistance}px`);
    previousProgress = null;
    schedule();
  }

  function configure() {
    const active = motion.matches;
    track.classList.toggle("is-feature-sequence", active);
    row.id = active ? "" : "caracteristicas";
    anchor.id = active ? "caracteristicas" : "";
    specs.id = active ? "" : "especificaciones";
    specsAnchor.id = active ? "especificaciones" : "";

    if (active) {
      measure();
      return;
    }

    row.scrollLeft = 0;
  }

  window.addEventListener("scroll", schedule, { passive: true });
  window.addEventListener("resize", measure);
  new ResizeObserver(measure).observe(stage);
  motion.addEventListener("change", configure);
  configure();

  function updateQuantity() {
    decrease.disabled = !(quantity.valueAsNumber > 1);
  }

  for (const button of quote.querySelectorAll("[data-step]")) {
    button.addEventListener("click", () => {
      if (button === decrease) quantity.stepDown();
      else quantity.stepUp();
      updateQuantity();
    });
  }
  quantity.addEventListener("input", updateQuantity);
  window.addEventListener("pageshow", updateQuantity);
  updateQuantity();

  quote.addEventListener("submit", () => {
    const bands = quote.querySelector("#tl-green-quote-bands").value;
    const base = quote.querySelector("#tl-green-quote-base").value;
    quote.elements.text.value = [
      `Hola, me interesa cotizar el Trafitambo Verde (${quote.dataset.sku}).`,
      `Cantidad: ${quantity.value}`,
      `Bandas reflejantes: ${bands}`,
      `Base: ${base}`,
    ].join("\n");
  });
})();
