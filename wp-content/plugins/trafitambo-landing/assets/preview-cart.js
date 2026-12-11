(() => {
  const template = document.getElementById("tl-preview-purchase");
  const dialog = document.getElementById("tl-preview-cart");
  const toggle = document.querySelector(".tl-preview-cart-toggle");
  const cartCount = toggle.querySelector(".tl-cart-count");
  const status = document.getElementById("tl-preview-cart-status");
  const empty = document.getElementById("tl-preview-cart-empty");
  const items = document.getElementById("tl-preview-cart-items");
  const subtotal = document.getElementById("tl-preview-cart-total");
  const clear = document.getElementById("tl-preview-cart-clear");
  const buy = document.getElementById("tl-preview-buy");
  const checkoutTotal = document.getElementById("tl-preview-checkout-total");
  const storageKey = "trafitambo-preview-cart";
  let cart = new Map();
  try {
    cart = new Map(JSON.parse(sessionStorage.getItem(storageKey) || "[]"));
  } catch {
    // The preview still works when browser storage is unavailable.
  }
  const samplePrice = 450;
  const currency = new Intl.NumberFormat("es-MX", { style: "currency", currency: "MXN" });
  const sync = "Sin reflejante · luz sincronizada";
  const light = "Con reflejante · con luz";
  const noBase = "Sin reflejante · con luz · sin base";
  const withBase = "Con reflejante · con luz · con base";
  const sampleVariations = {
    "TSP-112-S": [sync, light, noBase, withBase],
    "TSP-109-S": [sync, light, noBase, withBase],
    "TSP-120-LUZ": [sync, light, withBase],
    "TSP-117-S": [sync, noBase, withBase],
    "TSLP-117S": [light, noBase, withBase],
    "TSL-112F": [noBase, withBase],
  };

  function updateCart() {
    let quantity = 0;
    items.replaceChildren();
    for (const item of cart.values()) {
      const row = document.createElement("li");
      row.textContent = `${item.quantity} × ${item.name}${item.variant ? ` · ${item.variant}` : ""}`;
      items.append(row);
      quantity += item.quantity;
    }

    cartCount.textContent = quantity;
    toggle.setAttribute("aria-label", `Carrito (${quantity})`);
    empty.hidden = quantity > 0;
    clear.hidden = quantity === 0;
    buy.hidden = quantity === 0;
    subtotal.hidden = quantity === 0;
    subtotal.textContent = `Subtotal de muestra ${currency.format(quantity * samplePrice)} MXN`;
    if (checkoutTotal) checkoutTotal.textContent = quantity ? subtotal.textContent : "Tu carrito está vacío.";
    try {
      sessionStorage.setItem(storageKey, JSON.stringify([...cart]));
    } catch {
      // Keep the current page's cart in memory.
    }
  }

  for (const slot of document.querySelectorAll("[data-preview-sku]")) {
    const product = slot.closest(".tl-product, .tl-detail");
    const name = product.querySelector("h1, h3").textContent;
    const sku = slot.dataset.previewSku;
    slot.append(template.content.cloneNode(true));
    slot.dataset.catalogPrice = samplePrice;
    slot.querySelector(".tl-price strong").textContent = `${currency.format(samplePrice)} MXN`;
    const form = slot.querySelector("form");
    const input = form.elements.quantity;
    const button = form.querySelector("button");
    const options = sampleVariations[sku];
    let variantSelect;
    let resetLabel;

    if (options) {
      const label = document.createElement("label");
      label.className = "tl-variation";
      label.textContent = "Variación";
      variantSelect = document.createElement("select");
      variantSelect.required = true;
      variantSelect.append(new Option("Selecciona una variación", ""));
      for (const option of options) variantSelect.append(new Option(option, option));
      label.append(variantSelect);
      form.prepend(label);
      button.disabled = true;
      variantSelect.addEventListener("change", () => { button.disabled = !variantSelect.value; });
      window.addEventListener("pageshow", () => { button.disabled = !variantSelect.value; });
    }

    form.addEventListener("submit", (event) => {
      event.preventDefault();
      const quantity = input.valueAsNumber;
      if (!Number.isSafeInteger(quantity) || quantity < 1) return;

      const variant = variantSelect?.value ?? "";
      if (options && !options.includes(variant)) return;
      const key = variant ? `${sku}|${variant}` : sku;
      const previous = cart.get(key)?.quantity ?? 0;
      cart.set(key, { name, variant, quantity: previous + quantity });
      updateCart();
      status.textContent = `${quantity} × ${name} en el carrito de prueba.`;
      button.textContent = "Agregado al carrito";
      clearTimeout(resetLabel);
      resetLabel = setTimeout(() => { button.textContent = "Agregar al carrito"; }, 1400);
    });
  }

  toggle.addEventListener("click", () => dialog.showModal());
  clear.addEventListener("click", () => {
    cart.clear();
    updateCart();
    dialog.querySelector("button").focus();
  });
  updateCart();
  toggle.hidden = false;
})();
