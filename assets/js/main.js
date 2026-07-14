(function () {
    /* Browse categories dropdown */
    var catDropdown = document.querySelector(".categories-dropdown");
    if (catDropdown) {
        var catBtn = catDropdown.querySelector(".btn-categories");
        var catItems = catDropdown.querySelectorAll(".cat-item.has-cat-mega");

        if (catBtn) {
            catBtn.addEventListener("click", function (e) {
                e.stopPropagation();
                catDropdown.classList.toggle("is-open");
                catBtn.setAttribute(
                    "aria-expanded",
                    catDropdown.classList.contains("is-open") ? "true" : "false"
                );
            });
        }

        catItems.forEach(function (item) {
            item.addEventListener("mouseenter", function () {
                catItems.forEach(function (i) { i.classList.remove("is-active"); });
                item.classList.add("is-active");
            });
        });

        document.addEventListener("click", function (e) {
            if (!catDropdown.contains(e.target)) {
                catDropdown.classList.remove("is-open");
                if (catBtn) catBtn.setAttribute("aria-expanded", "false");
            }
        });
    }

    /* Mega menu sidebar panels */
    document.querySelectorAll(".mega-menu__inner--sidebar").forEach(function (wrap) {
        var items = wrap.querySelectorAll(".mega-sidebar__item");
        var panels = wrap.querySelectorAll(".mega-panel");

        items.forEach(function (item) {
            item.addEventListener("mouseenter", function () {
                var id = item.getAttribute("data-mega-panel");
                items.forEach(function (i) { i.classList.remove("is-active"); });
                panels.forEach(function (p) {
                    p.classList.remove("is-active");
                    p.hidden = true;
                });
                item.classList.add("is-active");
                var panel = document.getElementById(id);
                if (panel) {
                    panel.classList.add("is-active");
                    panel.hidden = false;
                }
            });
        });
    });

    /* Quantity controls */
    var minus = document.querySelector(".quantity__minus");
    var plus = document.querySelector(".quantity__plus");
    var input = document.querySelector(".quantity__input");
    var form = document.getElementById("add-to-cart-form");

    if (input) {
        var min = parseInt(input.getAttribute("min") || "1", 10);
        var max = parseInt(input.getAttribute("max") || "99", 10);

        function clamp(val) {
            val = parseInt(val, 10);
            if (isNaN(val) || val < min) return min;
            if (val > max) return max;
            return val;
        }

        if (minus) {
            minus.addEventListener("click", function () {
                input.value = clamp(parseInt(input.value, 10) - 1);
            });
        }

        if (plus) {
            plus.addEventListener("click", function () {
                input.value = clamp(parseInt(input.value, 10) + 1);
            });
        }

        input.addEventListener("change", function () {
            input.value = clamp(input.value);
        });

        if (form) {
            form.addEventListener("submit", function (e) {
                e.preventDefault();
                var qty = clamp(input.value);
                input.value = qty;
                alert("Added " + qty + " × Gift Black Set to cart.");
            });
        }
    }

    /* Product tabs */
    var tabButtons = document.querySelectorAll(".product-tabs__tab");
    var tabPanels = document.querySelectorAll(".product-tabs__panel");

    tabButtons.forEach(function (btn) {
        btn.addEventListener("click", function () {
            var target = btn.getAttribute("data-tab");

            tabButtons.forEach(function (b) {
                b.classList.remove("is-active");
                b.setAttribute("aria-selected", "false");
            });

            tabPanels.forEach(function (panel) {
                panel.classList.remove("is-active");
                panel.hidden = true;
            });

            btn.classList.add("is-active");
            btn.setAttribute("aria-selected", "true");

            var activePanel = document.getElementById("tab-" + target);
            if (activePanel) {
                activePanel.classList.add("is-active");
                activePanel.hidden = false;
            }
        });
    });

    /* Related products slider */
    var slider = document.querySelector(".related-slider");
    if (slider) {
        var track = slider.querySelector(".related-slider__track");
        var viewport = slider.querySelector(".related-slider__viewport");
        var cards = Array.prototype.slice.call(slider.querySelectorAll(".related-card"));
        var prevBtn = slider.querySelector(".related-slider__arrow--prev");
        var nextBtn = slider.querySelector(".related-slider__arrow--next");
        var dotsWrap = document.querySelector(".related-slider__dots");
        var page = 0;

        function perPage() {
            var w = window.innerWidth;
            if (w <= 640) return 1;
            if (w <= 900) return 2;
            return 4;
        }

        function pageCount() {
            return Math.max(1, Math.ceil(cards.length / perPage()));
        }

        function layout() {
            var n = perPage();
            var vw = viewport.clientWidth;
            var cardW = vw / n;
            cards.forEach(function (card) {
                card.style.flex = "0 0 " + cardW + "px";
                card.style.maxWidth = cardW + "px";
                card.style.width = cardW + "px";
            });
        }

        function goTo(index) {
            var total = pageCount();
            page = Math.max(0, Math.min(index, total - 1));
            var amount = page * viewport.clientWidth;
            track.style.transform = "translateX(-" + amount + "px)";

            if (prevBtn) prevBtn.disabled = page === 0;
            if (nextBtn) nextBtn.disabled = page >= total - 1;

            if (dotsWrap) {
                dotsWrap.querySelectorAll(".related-slider__dot").forEach(function (dot, i) {
                    dot.classList.toggle("is-active", i === page);
                });
            }
        }

        function buildDots() {
            if (!dotsWrap) return;
            dotsWrap.innerHTML = "";
            var total = pageCount();
            for (var i = 0; i < total; i++) {
                var dot = document.createElement("button");
                dot.type = "button";
                dot.className = "related-slider__dot" + (i === page ? " is-active" : "");
                dot.setAttribute("aria-label", "Go to page " + (i + 1));
                (function (idx) {
                    dot.addEventListener("click", function () {
                        goTo(idx);
                    });
                })(i);
                dotsWrap.appendChild(dot);
            }
        }

        function refresh() {
            layout();
            buildDots();
            goTo(Math.min(page, pageCount() - 1));
        }

        if (prevBtn) {
            prevBtn.addEventListener("click", function () {
                goTo(page - 1);
            });
        }
        if (nextBtn) {
            nextBtn.addEventListener("click", function () {
                goTo(page + 1);
            });
        }

        refresh();
        window.addEventListener("resize", refresh);
    }
})();
