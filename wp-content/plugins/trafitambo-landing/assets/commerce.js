(() => {
  for (const form of document.querySelectorAll("[data-variation-form]")) {
    const select = form.elements.variation_id;
    const quantity = form.elements.quantity;
    const button = form.elements["add-to-cart"];
    const fields = form.querySelector("[data-variation-fields]");
    const price = form.closest(".tl-purchase").querySelector(".tl-price");
    const parentPrice = price.innerHTML;

    function selectVariation() {
      const data = select.selectedOptions[0]?.dataset.variation;
      const variation = data ? JSON.parse(data) : null;
      fields.replaceChildren();
      quantity.disabled = button.disabled = !variation;
      // WooCommerce sanitizes the formatted price before rendering the option.
      price.innerHTML = variation?.price || parentPrice;
      if (!variation) return;

      for (const [name, value] of Object.entries(variation.attributes)) {
        const field = document.createElement("input");
        field.type = "hidden";
        field.name = name;
        field.value = value;
        fields.append(field);
      }
      quantity.min = variation.min;
      quantity.max = variation.max;
      quantity.step = variation.step;
      quantity.readOnly = variation.max !== "" && Number(variation.min) === Number(variation.max);
      if (quantity.readOnly || !quantity.checkValidity()) quantity.value = variation.min;
    }

    select.addEventListener("change", selectVariation);
    window.addEventListener("pageshow", selectVariation);
    selectVariation();
  }
})();
