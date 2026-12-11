(() => {
  const page = document.querySelector(".tl-page");
  if (!page) return;

  const header = page.querySelector(".tl-header");
  const menuButton = page.querySelector(".tl-menu-toggle");
  const navigation = page.querySelector(".tl-navigation");
  const menuMedia = page.classList.contains("tl-green-product") ? "(max-width: 880px)" : "(max-width: 760px)";
  const smallScreen = window.matchMedia(menuMedia);

  function setMenu(open) {
    menuButton.setAttribute("aria-expanded", String(open));
    navigation.hidden = smallScreen.matches && !open;
  }

  function updateNavigation() {
    menuButton.hidden = !smallScreen.matches;
    navigation.classList.toggle("is-menu", smallScreen.matches);
    setMenu(false);
  }

  menuButton.addEventListener("click", () => {
    setMenu(menuButton.getAttribute("aria-expanded") !== "true");
  });

  navigation.addEventListener("click", (event) => {
    if (event.target.closest("a")) setMenu(false);
  });

  header.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && menuButton.getAttribute("aria-expanded") === "true") {
      setMenu(false);
      menuButton.focus();
    }
  });

  smallScreen.addEventListener("change", updateNavigation);
  updateNavigation();

  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
  const syncFrame = page.querySelector(".tl-sync-frame");
  if (syncFrame) {
    const toggle = syncFrame.querySelector(".tl-sync-toggle");
    let paused = false;
    let visible = false;

    function updateSyncLights() {
      toggle.hidden = reducedMotion.matches;
      syncFrame.classList.toggle("is-playing", visible && !paused && !reducedMotion.matches && !document.hidden);
      toggle.textContent = paused ? "Reanudar animación" : "Pausar animación";
    }

    toggle.addEventListener("click", () => {
      paused = !paused;
      updateSyncLights();
    });
    new IntersectionObserver(([entry]) => {
      visible = entry.intersectionRatio >= .2;
      updateSyncLights();
    }, { threshold: .2 }).observe(syncFrame);
    reducedMotion.addEventListener("change", updateSyncLights);
    document.addEventListener("visibilitychange", updateSyncLights);
    updateSyncLights();
  }

  for (const gallery of page.querySelectorAll("[data-tl-autoplay]")) {
    const track = gallery.querySelector(".tl-gallery-track");
    const slides = [...track.children];
    let slide = 0;
    let timer;
    let visible = false;

    function scheduleSlide() {
      clearTimeout(timer);
      if (!visible || reducedMotion.matches || document.hidden) return;
      for (const image of slides.slice(1)) {
        if (!image.hidden) continue;
        image.loading = "eager";
        image.hidden = false;
        image.setAttribute("aria-hidden", "true");
      }
      timer = setTimeout(() => {
        slides[slide].setAttribute("aria-hidden", "true");
        slide = (slide + 1) % slides.length;
        slides[slide].removeAttribute("aria-hidden");
        track.style.setProperty("--gallery-shift", `${slide * -100}%`);
        scheduleSlide();
      }, 4500);
    }

    new IntersectionObserver(([entry]) => {
      visible = entry.intersectionRatio >= .25;
      scheduleSlide();
    }, { threshold: .25 }).observe(gallery);
    reducedMotion.addEventListener("change", scheduleSlide);
    document.addEventListener("visibilitychange", scheduleSlide);
  }

  const hero = page.querySelector(".tl-hero");
  if (!hero) return;
  const stage = hero.querySelector(".tl-stage");
  const film = hero.querySelector(".tl-film");
  const video = film.querySelector("video");
  const statusLabel = hero.querySelector(".tl-status-label");
  const panels = [...hero.querySelectorAll("[data-start]")];
  const catalog = page.querySelector(".tl-catalog");
  const catalogScroll = catalog?.querySelector(".tl-catalog-scroll");
  const catalogStage = catalog?.querySelector(".tl-catalog-stage");
  const productGrid = catalog?.querySelector(".tl-product-grid");
  const products = productGrid ? [...productGrid.querySelectorAll(".tl-product")] : [];
  const factory = page.querySelector(".tl-factory-grid");
  let progress = 0;
  let catalogProgress = null;
  let scrollFrame = 0;
  let videoReady = false;

  catalog?.style.setProperty("--catalog-count", products.length);
  const clamp = (value) => Math.min(1, Math.max(0, value));

  function easeBetween(value, start, end) {
    const t = clamp((value - start) / (end - start));
    return t * t * (3 - 2 * t);
  }

  function scrubVideo() {
    if (!videoReady || video.seeking) return;

    const time = progress * Math.max(0, video.duration - 1 / 30);
    if (Math.abs(video.currentTime - time) > .025) {
      video.currentTime = time;
    } else {
      film.classList.add("is-ready");
    }
  }

  function setProgress(value) {
    progress = clamp(value);
    const darkness = easeBetween(progress, .19, .68);
    const sunset = easeBetween(progress, .12, .39) * (1 - easeBetween(progress, .46, .78));
    const glow = easeBetween(progress, .53, .81);
    const reflection = easeBetween(progress, .33, .4) * (1 - easeBetween(progress, .55, .64));
    const sweep = 26 + 48 * easeBetween(progress, .33, .64);

    hero.style.setProperty("--night", `${(darkness * 100).toFixed(2)}%`);
    hero.style.setProperty("--dusk", sunset.toFixed(3));
    hero.style.setProperty("--glow", glow.toFixed(3));
    hero.style.setProperty("--band-light", reflection.toFixed(3));
    hero.style.setProperty("--band-sweep", `${sweep.toFixed(2)}%`);
    hero.classList.toggle("is-dark", darkness >= .57);
    hero.classList.toggle("is-twilight", darkness >= .24 && darkness <= .78);

    const currentPanel = panels.findLast((panel) => progress >= Number(panel.dataset.start));
    if (!currentPanel.classList.contains("is-active")) {
      for (const panel of panels) panel.classList.toggle("is-active", panel === currentPanel);
      statusLabel.textContent = currentPanel.dataset.status;
    }

    scrubVideo();
  }

  function setCatalogProgress(value) {
    const nextProgress = clamp(value);
    if (catalogProgress === nextProgress) return;
    catalogProgress = nextProgress;

    const position = nextProgress * products.length;
    const index = Math.min(Math.floor(position), products.length - 1);
    const nextIndex = Math.min(index + 1, products.length - 1);
    const slide = index === nextIndex ? 0 : easeBetween(position - index, .52, 1);
    const from = products[index].offsetLeft + products[index].offsetWidth / 2;
    const to = products[nextIndex].offsetLeft + products[nextIndex].offsetWidth / 2;
    const shift = productGrid.clientWidth / 2 - (from + (to - from) * slide);
    const entered = easeBetween(position, 0, .23);
    const exiting = 1 - easeBetween(position, products.length - .26, products.length);

    productGrid.style.setProperty("--catalog-shift", `${shift.toFixed(2)}px`);
    for (const [cardIndex, card] of products.entries()) {
      const distance = Math.abs(cardIndex - index - slide);
      const focus = (1 - easeBetween(distance, .06, .74)) * entered * exiting;
      card.style.setProperty("--catalog-focus", focus.toFixed(3));
    }
  }

  function measureScroll(section, sticky, top) {
    return {
      distance: section.offsetHeight - sticky.offsetHeight,
      offset: top - section.getBoundingClientRect().top,
    };
  }

  function setFactoryProgress(bounds, top) {
    const viewport = window.innerHeight - top;
    const entryRange = Math.min(bounds.height * .5, viewport * .4);
    const exitRange = Math.min(bounds.height, viewport * .62);
    const entering = easeBetween(window.innerHeight - bounds.top, 0, entryRange);
    const exiting = easeBetween(bounds.bottom - top, exitRange * .48, exitRange);
    factory.style.setProperty("--factory-opacity", (entering * exiting).toFixed(3));
    factory.style.setProperty("--factory-offset", `${((exiting - entering) * 20).toFixed(2)}px`);
  }

  function updateScroll() {
    if (reducedMotion.matches || scrollFrame) return;
    scrollFrame = requestAnimationFrame(() => {
      scrollFrame = 0;
      const top = header.getBoundingClientRect().bottom;
      const heroScroll = measureScroll(hero, stage, top);
      setProgress(heroScroll.distance > 0 ? heroScroll.offset / heroScroll.distance : 0);
      if (catalogScroll && catalogStage && products.length > 1) {
        const catalogPosition = measureScroll(catalogScroll, catalogStage, top);
        if (catalogPosition.distance > 0) setCatalogProgress(catalogPosition.offset / catalogPosition.distance);
      }
      if (factory) setFactoryProgress(factory.getBoundingClientRect(), top);
    });
  }

  function configureMotion() {
    const motion = !reducedMotion.matches;
    hero.classList.toggle("has-scrub", motion);
    catalog?.classList.toggle("has-card-scroll", motion && products.length > 1);
    catalogProgress = null;
    if (motion) {
      video.src = video.dataset.src;
      updateScroll();
    } else {
      videoReady = false;
      film.classList.remove("is-ready");
      video.removeAttribute("src");
      video.load();
      setProgress(0);
    }
  }

  video.addEventListener("loadeddata", () => {
    if (reducedMotion.matches || !Number.isFinite(video.duration)) return;

    // Some decoders play VP9 but replace the alpha channel with opaque black.
    const pixel = document.createElement("canvas");
    pixel.width = pixel.height = 1;
    const context = pixel.getContext("2d");
    if (!context) return;

    try {
      context.drawImage(video, 0, 0, 1, 1, 0, 0, 1, 1);
      videoReady = context.getImageData(0, 0, 1, 1).data[3] === 0;
    } catch {
      videoReady = false;
    }
    scrubVideo();
  });

  video.addEventListener("seeked", scrubVideo);
  video.addEventListener("error", () => {
    videoReady = false;
    film.classList.remove("is-ready");
  });

  productGrid?.addEventListener("focusin", (event) => {
    if (!catalog.classList.contains("has-card-scroll") || !event.target.matches(":focus-visible")) return;
    const index = products.indexOf(event.target.closest(".tl-product"));
    const { distance, offset } = measureScroll(catalogScroll, catalogStage, header.getBoundingClientRect().bottom);
    const target = (index + .32) / products.length;
    window.scrollTo({ top: window.scrollY - offset + distance * target, behavior: "instant" });
    updateScroll();
  });

  reducedMotion.addEventListener("change", configureMotion);
  window.addEventListener("scroll", updateScroll, { passive: true });
  window.addEventListener("resize", () => {
    catalogProgress = null;
    updateScroll();
  });
  window.addEventListener("pageshow", updateScroll);
  configureMotion();

})();
