(() => {
  const catalog = document.querySelector(".tl-catalog-browser");
  if (!catalog) return;

  const sidebar = catalog.querySelector(".tl-catalog-sidebar");
  const disclosure = sidebar.querySelector("details");
  const form = sidebar.querySelector("form");
  const count = catalog.querySelector(".tl-results-count");
  const sortedGrid = catalog.querySelector(".tl-catalog-sorted");
  const groups = [...catalog.querySelectorAll("[data-family]")].map(section => ({
    section,
    grid: section.querySelector(".tl-product-grid"),
    cards: [...section.querySelectorAll(".tl-product")],
  }));
  const mobile = window.matchMedia("(max-width: 760px)");
  const { minimo, maximo } = form.elements;
  const names = new Intl.Collator("es-MX");
  const familyInputs = [...form.querySelectorAll('input[name="familia"]')];
  const linkedFamilies = new URLSearchParams(window.location.search).getAll("familia");
  if (linkedFamilies.length) {
    for (const input of familyInputs) input.checked = linkedFamilies.includes(input.value);
  }

  function update() {
    const values = new FormData(form);
    const colors = values.getAll("color");
    const families = values.getAll("familia");
    const min = minimo.valueAsNumber;
    const max = maximo.valueAsNumber;
    const priceFiltered = Number.isFinite(min) || Number.isFinite(max);
    const order = values.get("orden");
    const sorted = order !== "familia";
    const matches = [];
    let visible = 0;

    for (const group of groups) {
      let matchesInGroup = 0;
      const familyMatches = !families.length || families.includes(group.section.dataset.family);

      for (const card of group.cards) {
        const rawPrice = card.querySelector("[data-catalog-price]")?.dataset.catalogPrice;
        const price = Number(rawPrice);
        const colorMatches = !colors.length || colors.includes(card.dataset.color);
        const priceMatches = !priceFiltered || (
          Number.isFinite(price) && !(price < min) && !(price > max)
        );
        card.hidden = !(familyMatches && colorMatches && priceMatches);
        if (!card.hidden) {
          matchesInGroup++;
          matches.push({
            card, price,
            rank: Number(card.dataset.rank) || Infinity,
            name: card.querySelector("h3").textContent,
          });
        }
      }

      if (!sorted) group.grid.append(...group.cards);
      group.section.hidden = sorted || matchesInGroup === 0;
      visible += matchesInGroup;
    }

    const priceOrder = (a, b) => {
      if (!Number.isFinite(a.price) || !Number.isFinite(b.price)) {
        return Number(Number.isFinite(b.price)) - Number(Number.isFinite(a.price));
      }
      return order === "menor-precio" ? a.price - b.price : b.price - a.price;
    };
    const comparators = {
      "mas-vendidos": (a, b) => a.rank - b.rank || 0,
      "menor-precio": priceOrder,
      "mayor-precio": priceOrder,
      nombre: (a, b) => names.compare(a.name, b.name),
    };
    if (sorted) {
      matches.sort(comparators[order]);
      sortedGrid.replaceChildren(...matches.map(entry => entry.card));
    }
    sortedGrid.hidden = !sorted || !visible;

    count.textContent = visible === 0
      ? "No hay modelos que coincidan con los filtros."
      : `${visible} ${visible === 1 ? "modelo" : "modelos"}`;
  }

  function updateDisclosure() {
    disclosure.open = !mobile.matches || familyInputs.some(input => input.checked);
  }

  function applyFilters() {
    const url = new URL(window.location.href);
    url.searchParams.delete("familia");
    for (const input of familyInputs) {
      if (input.checked) url.searchParams.append("familia", input.value);
    }
    if (url.href !== window.location.href) history.replaceState(history.state, "", url);
    update();
  }

  form.addEventListener("submit", (event) => {
    event.preventDefault();
    const reversed = minimo.valueAsNumber > maximo.valueAsNumber;
    maximo.setCustomValidity(reversed ? "El precio máximo debe ser igual o mayor al mínimo." : "");
    if (form.reportValidity()) applyFilters();
  });

  for (const field of [minimo, maximo]) {
    field.addEventListener("input", () => maximo.setCustomValidity(""));
  }
  form.addEventListener("reset", () => {
    maximo.setCustomValidity("");
    requestAnimationFrame(applyFilters);
  });
  form.elements.orden.addEventListener("change", applyFilters);

  mobile.addEventListener("change", updateDisclosure);
  updateDisclosure();
  sidebar.hidden = false;
  count.hidden = false;
  update();
})();
