/* global giiTheme */
(function () {
  if (typeof window === "undefined") {
    return;
  }

  const { restUrl, nonce, isLoggedIn } = window.giiTheme || {};

  const callApi = async (endpoint, options = {}) => {
    const config = {
      method: "GET",
      headers: {
        "Content-Type": "application/json",
      },
      ...options,
    };

    if (nonce) {
      config.headers["X-WP-Nonce"] = nonce;
    }

    const response = await fetch(`${restUrl}${endpoint}`, config);
    if (!response.ok) {
      const error = await response.json().catch(() => ({}));
      throw Object.assign(new Error("API error"), {
        status: response.status,
        data: error,
      });
    }
    return response.json();
  };

  const initDashboardTabs = () => {
    const container = document.querySelector("[data-gii-dashboard]");
    if (!container) return;

    const tabButtons = container.querySelectorAll("[data-gii-tab-target]");
    const panels = container.querySelectorAll("[data-gii-panel]");

    tabButtons.forEach((button) => {
      button.addEventListener("click", () => {
        const target = button.getAttribute("data-gii-tab-target");
        tabButtons.forEach((btn) => btn.classList.remove("is-active"));
        panels.forEach((panel) => panel.classList.remove("is-active"));

        button.classList.add("is-active");
        const panel = container.querySelector(`[data-gii-panel="${target}"]`);
        if (panel) {
          panel.classList.add("is-active");
        }
      });
    });

    if (tabButtons.length) {
      tabButtons[0].click();
    }
  };

  const renderProducts = (rows) => {
    const target = document.querySelector("[data-gii-products]");
    if (!target) return;

    const createRow = (item) => `
      <tr>
        <td>${item.name}</td>
        <td>${item.sku}</td>
        <td>${item.gst_rate}%</td>
        <td>₹${item.price}</td>
        <td>${item.stock}</td>
      </tr>
    `;

    target.innerHTML = rows.map(createRow).join("");
  };

  const renderInvoices = (rows) => {
    const target = document.querySelector("[data-gii-invoices]");
    if (!target) return;

    const createRow = (item) => `
      <tr>
        <td>${item.number}</td>
        <td>${item.customer_name}</td>
        <td>${item.total_with_tax}</td>
        <td>${item.status}</td>
        <td>${item.created_at}</td>
      </tr>
    `;

    target.innerHTML = rows.map(createRow).join("");
  };

  const hydrateDashboard = async () => {
    if (!isLoggedIn || !restUrl) return;

    try {
      const [products, invoices, account] = await Promise.all([
        callApi("products"),
        callApi("invoices"),
        callApi("account"),
      ]);

      renderProducts(products.items || []);
      renderInvoices(invoices.items || []);

      const gstIdField = document.querySelector("[data-gii-account-gst]");
      if (gstIdField) gstIdField.textContent = account.gst_number || "—";

      const planField = document.querySelector("[data-gii-account-plan]");
      if (planField) planField.textContent = account.plan || "Starter";
    } catch (error) {
      console.error("Failed to hydrate dashboard", error);
    }
  };

  document.addEventListener("DOMContentLoaded", () => {
    initDashboardTabs();
    hydrateDashboard();
    initInvoiceBuilder();
  });
})();

function initInvoiceBuilder() {
  const form = document.querySelector("[data-gii-invoice-builder]");
  if (!form || typeof giiTheme === "undefined") return;

  const statusEl = form.querySelector("[data-gii-invoice-status]");
  const lineTable = form.querySelector("[data-gii-line-items] tbody");
  const addLineBtn = form.querySelector("[data-gii-add-line]");

  const setStatus = (message, type = "info") => {
    if (!statusEl) return;
    statusEl.textContent = message;
    statusEl.className = `gii-status gii-status--${type}`;
  };

  const recalcRow = (row) => {
    const qty = parseFloat(row.querySelector('[name*="[quantity]"]').value || "0");
    const price = parseFloat(row.querySelector('[name*="[price]"]').value || "0");
    const gst = parseFloat(row.querySelector('[name*="[gst]"]').value || "0");
    const totalField = row.querySelector('[name*="[total]"]');

    const subtotal = qty * price;
    const gstAmount = subtotal * (gst / 100);
    const total = subtotal + gstAmount;
    if (totalField) {
      totalField.value = total.toFixed(2);
    }
  };

  const attachRowListeners = (row) => {
    ["quantity", "price", "gst"].forEach((field) => {
      const input = row.querySelector(`[name*="[${field}]"]`);
      if (input) {
        input.addEventListener("input", () => recalcRow(row));
      }
    });
  };

  if (lineTable) {
    Array.from(lineTable.querySelectorAll("tr")).forEach(attachRowListeners);
  }

  if (addLineBtn && lineTable) {
    addLineBtn.addEventListener("click", () => {
      const index = lineTable.querySelectorAll("tr").length;
      const row = document.createElement("tr");
      row.innerHTML = `
        <td><input type="text" name="items[${index}][name]" required></td>
        <td><input type="number" min="1" name="items[${index}][quantity]" required></td>
        <td><input type="number" min="0" step="0.01" name="items[${index}][price]" required></td>
        <td><input type="number" min="0" step="0.01" name="items[${index}][gst]" required></td>
        <td><input type="number" min="0" step="0.01" name="items[${index}][total]" readonly></td>
      `;
      lineTable.appendChild(row);
      attachRowListeners(row);
    });
  }

  form.addEventListener("submit", async (event) => {
    event.preventDefault();

    const formData = new FormData(form);
    const payload = {};

    for (const [key, value] of formData.entries()) {
      const sanitized = value?.toString().trim();
      if (key.startsWith("items[")) {
        const match = key.match(/items\[(\d+)]\[(\w+)]/);
        if (match) {
          const [, idx, field] = match;
          payload.items = payload.items || [];
          payload.items[Number(idx)] = payload.items[Number(idx)] || {};
          payload.items[Number(idx)][field] = sanitized;
        }
      } else {
        payload[key] = sanitized;
      }
    }

    setStatus("Saving invoice…", "loading");

    try {
      const response = await fetch(`${giiTheme.restUrl}invoices`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-WP-Nonce": giiTheme.nonce,
        },
        body: JSON.stringify(payload),
      });

      if (!response.ok) {
        throw new Error(`Request failed: ${response.status}`);
      }

      const data = await response.json();
      setStatus(data?.message || "Invoice created successfully!", "success");
    } catch (error) {
      console.error(error);
      setStatus("Failed to create invoice. Please try again.", "error");
    }
  });
}
