(() => {
  const detail = document.querySelector(".tl-solar-detail");
  if (!detail) return;

  const slider = detail.querySelector("#tl-solar-lighting");
  const state = detail.querySelector(".tl-solar-state");
  const reflectionStart = 1 / 3;
  const reflectionEnd = 2 / 3;

  function ease(value, from, to) {
    const t = Math.min(1, Math.max(0, (value - from) / (to - from)));
    return t * t * (3 - 2 * t);
  }

  function paint() {
    const progress = slider.valueAsNumber / 100;
    const dusk = ease(progress, .08, .51);
    const night = ease(progress, .43, .93);
    const reflection = ease(progress, reflectionStart, .5) * (1 - ease(progress, .5, reflectionEnd));
    const glow = ease(progress, .73, .97);
    const label = glow > .55 ? "Noche · luz solar activa"
      : reflection > 0 ? "Bandas reflejantes"
      : progress > .15 ? "Atardecer" : "Día";

    detail.style.setProperty("--solar-warm", `${dusk * 100}%`);
    detail.style.setProperty("--solar-night", `${night * 100}%`);
    detail.style.setProperty("--solar-darkness", night);
    detail.style.setProperty("--solar-glow", glow);
    detail.style.setProperty("--band-light", reflection);
    detail.style.setProperty("--band-sweep", `${30 + ease(progress, reflectionStart, reflectionEnd) * 40}%`);
    detail.classList.toggle("is-solar-night", night >= .5);
    if (state.value !== label) {
      state.value = label;
      slider.setAttribute("aria-valuetext", label);
    }
  }

  slider.addEventListener("input", paint);
  slider.addEventListener("wheel", (event) => {
    const change = 4 * Math.sign(event.deltaY);
    const next = Math.min(100, Math.max(0, slider.valueAsNumber + change));
    if (next === slider.valueAsNumber) return;
    event.preventDefault();
    slider.value = next;
    paint();
  }, { passive: false });
  paint();
})();
