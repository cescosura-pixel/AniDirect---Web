document.addEventListener("DOMContentLoaded", () => {
    const $ = (selector, context = document) => context.querySelector(selector);
    const $$ = (selector, context = document) => [
        ...context.querySelectorAll(selector),
    ];

    // Responsive navigation drawer
    const side = $("#side"),
        scrim = $("#scrim"),
        burger = $("#burger");
    const closeNav = () => {
        side?.classList.remove("open");
        scrim?.classList.remove("open");
        burger?.setAttribute("aria-expanded", "false");
    };
    const toggleNav = () => {
        const opened = side?.classList.toggle("open");
        scrim?.classList.toggle("open", !!opened);
        burger?.setAttribute("aria-expanded", opened ? "true" : "false");
    };
    burger?.addEventListener("click", toggleNav);
    scrim?.addEventListener("click", closeNav);
    window.addEventListener("resize", () => {
        if (window.innerWidth > 900) closeNav();
    });

    // Notification dropdowns
    $$("[data-dd]").forEach((button) =>
        button.addEventListener("click", (event) => {
            event.stopPropagation();
            const menu = $("#" + button.dataset.dd);
            $$(".dd-menu").forEach((other) => {
                if (other !== menu) other.classList.remove("open");
            });
            menu?.classList.toggle("open");
        }),
    );
    document.addEventListener("click", () =>
        $$(".dd-menu").forEach((menu) => menu.classList.remove("open")),
    );

    // Accessible modal open / close (restores focus to the trigger when closed)
    let modalTrigger = null;
    const closeModal = (modal) => {
        if (!modal || !modal.classList.contains("open")) return;
        modal.classList.remove("open");
        if (modal !== cf.modal && modalTrigger) {
            const target = modalTrigger;
            modalTrigger = null;
            target.focus?.();
        }
    };

    $$("[data-modal]").forEach((button) =>
        button.addEventListener("click", () => {
            const modal = $("#" + button.dataset.modal);
            if (!modal) return;
            modalTrigger = button;
            modal.classList.add("open");
            $(
                "input:not([disabled]),select:not([disabled]),textarea:not([disabled]),button:not([disabled])",
                modal,
            )?.focus();
        }),
    );
    $$(".modal").forEach((modal) => {
        modal.addEventListener("click", (event) => {
            if (
                event.target === modal ||
                event.target.closest("[data-close]")
            ) {
                closeModal(modal);
            }
        });
    });
    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            $$(".modal.open").forEach((modal) => closeModal(modal));
            $$(".dd-menu.open").forEach((menu) =>
                menu.classList.remove("open"),
            );
            closeNav();
        }
    });

    // Table and card search
    $$("[data-search]").forEach((input) =>
        input.addEventListener("input", () => {
            const query = input.value.trim().toLocaleLowerCase();
            const target = $(input.dataset.search);
            if (!target) return;
            $$("tbody tr, .item", target).forEach((row) => {
                row.hidden = !row.textContent
                    .toLocaleLowerCase()
                    .includes(query);
            });
        }),
    );

    // Table status tabs
    $$(".tabs[data-filter]").forEach((tabs) =>
        tabs.addEventListener("click", (event) => {
            const button = event.target.closest("button[data-val]");
            if (!button) return;
            $$("button", tabs).forEach((item) =>
                item.classList.toggle("on", item === button),
            );
            const target = $(tabs.dataset.filter);
            if (!target) return;
            const value = button.dataset.val.toLocaleLowerCase();
            $$("tbody tr, .item", target).forEach((row) => {
                row.hidden =
                    !!value &&
                    !(row.dataset.status ?? row.textContent)
                        .toLocaleLowerCase()
                        .includes(value);
            });
        }),
    );

    // Category filtering for marketplace cards
    $$("[data-cards]").forEach((select) =>
        select.addEventListener("change", () => {
            const target = $(select.dataset.cards);
            if (!target) return;
            $$(".item", target).forEach((card) => {
                card.hidden =
                    !!select.value && card.dataset.cat !== select.value;
            });
        }),
    );

    // Small inline charts from data attributes
    $$(".bars").forEach((chart) => {
        if (chart.dataset.rendered) return;
        let values = [],
            labels = [];
        try {
            values = JSON.parse(chart.dataset.bars || "[]");
            labels = JSON.parse(chart.dataset.labels || "[]");
        } catch {
            return;
        }
        if (!values.length) return;
        chart.dataset.rendered = "true";
        const max = Math.max(...values, 1);
        values.forEach((value, index) => {
            const bar = document.createElement("div");
            bar.setAttribute("role", "img");
            bar.setAttribute(
                "aria-label",
                `${labels[index] || `Period ${index + 1}`}: ${value}`,
            );
            bar.title = `${labels[index] || ""}: ${value}`;
            bar.style.height = "4px";
            const label = document.createElement("span");
            label.textContent = labels[index] ?? "";
            bar.appendChild(label);
            chart.appendChild(bar);
            requestAnimationFrame(() => {
                bar.style.height = `${Math.max(5, (value / max) * 100)}%`;
            });
        });
    });

    // Confirm actions: any [data-confirm] button opens the styled dialog (#confirmModal)
    // instead of the browser's plain confirm(). See partials/transaction-ui.blade.php for the attributes.
    const cf = {
        modal: $("#confirmModal"),
        icon: $("#cfIcon"),
        title: $("#cfTitle"),
        msg: $("#cfMsg"),
        rows: $("#cfRows"),
        ok: $("#cfOk"),
        cancel: $("#cfCancel"),
        trigger: null,
    };
    const closeConfirm = () => {
        cf.modal?.classList.remove("open");
        const t = cf.trigger;
        cf.trigger = null;
        t?.focus?.();
    };
    const openConfirm = (button) => {
        const d = button.dataset;
        const variant =
            d.confirmVariant ||
            (button.classList.contains("danger")
                ? "danger"
                : button.classList.contains("good")
                  ? "good"
                  : "primary");
        const danger = variant === "danger";
        cf.trigger = button;
        cf.title.textContent =
            d.confirmTitle || (danger ? "Are you sure?" : "Please confirm");
        cf.msg.textContent = d.confirm;
        cf.icon.className = "tx-icon" + (danger ? " danger" : "");
        cf.icon.textContent = danger ? "!" : "?";
        cf.ok.className = "btn " + (danger ? "solid-danger" : "primary");
        cf.ok.textContent =
            d.confirmLabel || button.textContent.trim() || "Confirm";

        cf.rows.replaceChildren();
        let rows = [];
        try {
            rows = JSON.parse(d.confirmDetails || "[]");
        } catch {
            rows = [];
        }
        rows.forEach(([label, value]) => {
            const line = document.createElement("div");
            const dt = document.createElement("dt");
            dt.textContent = label;
            const dd = document.createElement("dd");
            dd.textContent = value;
            line.append(dt, dd);
            cf.rows.appendChild(line);
        });
        cf.rows.hidden = rows.length === 0;

        cf.modal.classList.add("open");
        (danger ? cf.cancel : cf.ok).focus();
    };

    document.addEventListener("click", (event) => {
        const button = event.target.closest("[data-confirm]");
        if (!button || button.disabled) return;
        if (button.dataset.confirmed) {
            delete button.dataset.confirmed;
            return;
        }
        event.preventDefault();
        if (!cf.modal) {
            if (window.confirm(button.dataset.confirm)) {
                button.dataset.confirmed = "1";
                button.click();
            }
            return;
        }
        openConfirm(button);
    });

    cf.ok?.addEventListener("click", () => {
        const button = cf.trigger;
        if (!button) return;
        cf.modal.classList.remove("open");
        cf.trigger = null;
        if (button.dataset.done !== undefined) {
            const row = button.closest("tr,.list-item");
            if (row) {
                row.style.opacity = ".45";
                button.disabled = true;
            }
        }
        button.dataset.confirmed = "1";
        button.click();
    });

    // Keep Tab inside the dialog while it is open.
    cf.modal?.addEventListener("keydown", (event) => {
        if (event.key !== "Tab") return;
        const items = [cf.cancel, cf.ok];
        const i = items.indexOf(document.activeElement);
        if (event.shiftKey && i <= 0) {
            event.preventDefault();
            items[1].focus();
        } else if (!event.shiftKey && i === 1) {
            event.preventDefault();
            items[0].focus();
        }
    });
    new MutationObserver(() => {
        if (cf.trigger && !cf.modal.classList.contains("open")) closeConfirm();
    }).observe(cf.modal || document.body, {
        attributes: true,
        attributeFilter: ["class"],
    });
});
