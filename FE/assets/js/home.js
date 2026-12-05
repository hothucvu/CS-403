/* =========================================================
   ReUse – Lọc sản phẩm ở trang chủ bằng JSON API (không tải lại trang)
   Chuỗi chữ lấy từ data-i18n (do PHP truyền), nên đổi ngôn ngữ là tự đổi.
   ========================================================= */
(function () {
    "use strict";

    var section = document.querySelector(".home-section");
    var form = document.querySelector(".home-filters");
    var results = document.getElementById("homeResults");
    if (!section || !form || !results) {
        return;
    }

    var API_URL = "../BE/api/products.php";
    var FALLBACK_IMAGE = "./assets/image/ban-phim-co.png";
    var PAGE_SIZE = 12;
    var DEBOUNCE_MS = 400;

    var i18n = {};
    try {
        i18n = JSON.parse(section.dataset.i18n || "{}");
    } catch (e) {
        i18n = {};
    }
    function t(key, fallback) {
        return i18n[key] || fallback;
    }

    var csrfToken = section.dataset.csrf || "";
    var currentUserId = Number(section.dataset.userId || 0);
    var money = new Intl.NumberFormat(section.dataset.locale || "vi-VN");
    var timer = null;
    var controller = null;

    /* ---------- Hàm tạo DOM ---------- */
    function el(tag, className, text) {
        var node = document.createElement(tag);
        if (className) {
            node.className = className;
        }
        if (text !== undefined) {
            node.textContent = text;
        }
        return node;
    }

    function link(className, href, text) {
        var a = el("a", className, text);
        a.href = href;
        return a;
    }

    function truncate(text, max) {
        text = String(text || "");
        return text.length > max ? text.slice(0, max - 1) + "…" : text;
    }

    /* ---------- Đọc bộ lọc & dựng URL ---------- */
    function readFilters(pageNumber) {
        var data = new FormData(form);
        return {
            q: String(data.get("q") || "").trim(),
            category: String(data.get("category") || "0"),
            type: String(data.get("type") || "all"),
            min_price: String(data.get("min_price") || "").trim(),
            max_price: String(data.get("max_price") || "").trim(),
            sort: String(data.get("sort") || "newest"),
            p: pageNumber
        };
    }

    // Tham số gửi cho API (tên khác với URL trang: category_id, page).
    function buildApiQuery(f) {
        var params = new URLSearchParams({ page: f.p, per_page: PAGE_SIZE, sort: f.sort });
        if (f.q) { params.set("q", f.q); }
        if (f.category !== "0") { params.set("category_id", f.category); }
        if (f.type !== "all") { params.set("type", f.type); }
        if (f.min_price !== "") { params.set("min_price", f.min_price); }
        if (f.max_price !== "") { params.set("max_price", f.max_price); }
        return params.toString();
    }

    // URL của trang (giống BE/home-data.php) để reload / chia sẻ link vẫn giữ bộ lọc.
    function buildPageUrl(f) {
        var params = new URLSearchParams({ page: "home" });
        if (f.q) { params.set("q", f.q); }
        if (f.category !== "0") { params.set("category", f.category); }
        if (f.type !== "all") { params.set("type", f.type); }
        if (f.sort !== "newest") { params.set("sort", f.sort); }
        if (f.min_price !== "") { params.set("min_price", f.min_price); }
        if (f.max_price !== "") { params.set("max_price", f.max_price); }
        if (f.p > 1) { params.set("p", f.p); }
        return "layout.php?" + params.toString();
    }

    /* ---------- Dựng giao diện ---------- */
    function renderCartForm(productId) {
        var cartForm = el("form");
        cartForm.method = "post";
        cartForm.action = "layout.php?page=cart";
        [
            ["csrf_token", csrfToken],
            ["cart_action", "add"],
            ["product_id", String(productId)]
        ].forEach(function (pair) {
            var input = el("input");
            input.type = "hidden";
            input.name = pair[0];
            input.value = pair[1];
            cartForm.appendChild(input);
        });
        var button = el("button", "product-primary", t("add_cart", "Thêm vào giỏ"));
        button.type = "submit";
        cartForm.appendChild(button);
        return cartForm;
    }

    function renderActions(item, detailUrl, buyable, isOwner) {
        var box = el("div", "product-actions");
        box.appendChild(link("product-secondary", detailUrl, t("detail", "Chi tiết")));

        if (isOwner) {
            box.appendChild(el("span", "product-owned", t("yours", "Tin của bạn")));
        } else if (!buyable) {
            box.appendChild(link("product-primary is-swap", "layout.php?page=barter", t("swap", "Trao đổi")));
        } else if (currentUserId > 0) {
            box.appendChild(renderCartForm(item.id));
        } else {
            box.appendChild(link("product-primary", "layout.php?page=login", t("login_to_buy", "Đăng nhập để mua")));
        }
        return box;
    }

    function renderCard(item) {
        var type = item.transaction_type;
        var buyable = type === "sell" || type === "both";
        var canSwap = type === "barter" || type === "both";
        var isOwner = currentUserId > 0 && Number(item.user_id) === currentUserId;
        var detailUrl = "layout.php?page=product-detail&id=" + encodeURIComponent(item.id);

        var card = el("article", "product-card");

        // Ảnh + badge
        var imageLink = link("product-image-link", detailUrl);
        var img = el("img", "product-image");
        img.src = item.image_url || FALLBACK_IMAGE;
        img.alt = item.title;
        img.loading = "lazy";

        var badges = el("div", "product-badges");
        var typeBadges = el("div", "product-badges-type");
        if (buyable) { typeBadges.appendChild(el("span", "badge badge-sell", t("badge_sell", "Bán"))); }
        if (canSwap) { typeBadges.appendChild(el("span", "badge badge-swap", t("badge_swap", "Trao đổi"))); }
        badges.appendChild(typeBadges);
        badges.appendChild(el(
            "span",
            "badge badge-condition",
            t("condition", "{n}% mới").replace("{n}", String(Number(item.condition_percent)))
        ));

        imageLink.appendChild(img);
        imageLink.appendChild(badges);

        // Nội dung
        var body = el("div", "product-body");
        body.appendChild(el("p", "product-category", item.category));

        var title = el("h3", "product-title");
        title.appendChild(link("", detailUrl, item.title));
        body.appendChild(title);

        body.appendChild(el("p", "product-price", money.format(Number(item.price)) + " " + t("currency", "đ")));
        body.appendChild(el("p", "product-desc", truncate(item.description, 110)));
        body.appendChild(renderActions(item, detailUrl, buyable, isOwner));

        card.appendChild(imageLink);
        card.appendChild(body);
        return card;
    }

    function renderPagination(pagination, filters) {
        if (pagination.pages <= 1) {
            return null;
        }
        function pageLink(text, pageNumber) {
            var a = link("", buildPageUrl(Object.assign({}, filters, { p: pageNumber })), text);
            a.dataset.page = String(pageNumber);
            return a;
        }
        var nav = el("nav", "home-pagination");
        nav.setAttribute("aria-label", t("page_nav", "Chuyển trang"));
        if (pagination.page > 1) { nav.appendChild(pageLink(t("prev", "← Trước"), pagination.page - 1)); }
        nav.appendChild(el(
            "span",
            "",
            t("page", "Trang {p} / {t}")
                .replace("{p}", String(pagination.page))
                .replace("{t}", String(pagination.pages))
        ));
        if (pagination.page < pagination.pages) { nav.appendChild(pageLink(t("next", "Sau →"), pagination.page + 1)); }
        return nav;
    }

    function notice(message, isError) {
        return el("p", "home-notice" + (isError ? " home-error" : ""), message);
    }

    function updateCounts(total) {
        var count = document.getElementById("homeCount");
        var stat = document.getElementById("homeStatTotal");
        if (count) { count.textContent = t("count", "{n} món đồ phù hợp").replace("{n}", String(total)); }
        if (stat) { stat.textContent = String(total); }
    }

    function renderResults(payload, filters) {
        var items = payload.data || [];
        var pagination = payload.pagination || { page: 1, pages: 1, total: 0 };

        results.replaceChildren();
        if (!items.length) {
            results.appendChild(notice(t("empty", "Không tìm thấy sản phẩm phù hợp. Hãy thử bộ lọc khác."), false));
        } else {
            var grid = el("div", "product-grid");
            items.forEach(function (item) { grid.appendChild(renderCard(item)); });
            results.appendChild(grid);

            var nav = renderPagination(pagination, filters);
            if (nav) { results.appendChild(nav); }
        }
        updateCounts(pagination.total);
    }

    function finishLoading() {
        results.classList.remove("is-loading");
        results.removeAttribute("aria-busy");
    }

    /* ---------- Gọi API ---------- */
    function load(pageNumber) {
        clearTimeout(timer);
        var filters = readFilters(pageNumber);

        // Hủy yêu cầu cũ nếu người dùng đổi bộ lọc tiếp.
        if (controller) { controller.abort(); }
        controller = new AbortController();

        results.classList.add("is-loading");
        results.setAttribute("aria-busy", "true");

        fetch(API_URL + "?" + buildApiQuery(filters), {
            signal: controller.signal,
            headers: { Accept: "application/json" }
        })
            .then(function (response) {
                return response.json().catch(function () { return {}; }).then(function (payload) {
                    return { ok: response.ok, payload: payload };
                });
            })
            .then(function (result) {
                if (!result.ok) {
                    throw new Error(result.payload.error || t("load_error", "Không thể tải sản phẩm."));
                }
                renderResults(result.payload, filters);
                history.replaceState(null, "", buildPageUrl(filters));
                finishLoading();
            })
            .catch(function (error) {
                if (error.name === "AbortError") {
                    return; // đã có yêu cầu mới thay thế
                }
                results.replaceChildren(notice(error.message || t("load_error", "Không thể tải sản phẩm."), true));
                finishLoading();
            });
    }

    /* ---------- Sự kiện ---------- */
    // Enter trong ô nhập: lọc ngay, không submit form.
    form.addEventListener("submit", function (event) {
        event.preventDefault();
        load(1);
    });

    // Danh mục / Hình thức / Sắp xếp: lọc ngay khi chọn.
    form.addEventListener("change", function (event) {
        if (event.target.tagName === "SELECT") {
            load(1);
        }
    });

    // Tìm kiếm / Giá: chờ người dùng ngừng gõ rồi mới lọc.
    form.addEventListener("input", function (event) {
        var type = event.target.type;
        if (type === "search" || type === "text" || type === "number") {
            clearTimeout(timer);
            timer = setTimeout(function () { load(1); }, DEBOUNCE_MS);
        }
    });

    // "Xóa lọc": đặt lại mọi ô về mặc định rồi tải lại bằng API.
    var resetLink = form.querySelector(".home-reset");
    if (resetLink) {
        resetLink.addEventListener("click", function (event) {
            event.preventDefault();
            form.querySelectorAll("input:not([type=hidden])").forEach(function (input) { input.value = ""; });
            form.querySelectorAll("select").forEach(function (select) { select.selectedIndex = 0; });
            load(1);
        });
    }

    // Phân trang: bấm "Trước / Sau" cũng không tải lại trang.
    results.addEventListener("click", function (event) {
        var target = event.target.closest("a[data-page]");
        if (!target) {
            return;
        }
        event.preventDefault();
        load(Number(target.dataset.page));
        var heading = section.querySelector(".home-header");
        if (heading) {
            heading.scrollIntoView({ behavior: "smooth", block: "start" });
        }
    });
})();