/* =========================================================
   ReUse – Gợi ý giá & trao đổi ở trang chi tiết sản phẩm
   Chuỗi chữ lấy từ data-i18n trên #bao-suggestions (do PHP truyền).
   ========================================================= */
(function () {
    "use strict";

    var button = document.getElementById("bao-suggest-btn");
    var box = document.getElementById("bao-suggest-results");
    var panel = document.getElementById("bao-suggestions");
    if (!button || !box || !panel) {
        return;
    }

    var API_BASE = "../BE/api/";

    var i18n = {};
    try {
        i18n = JSON.parse(panel.dataset.i18n || "{}");
    } catch (e) {
        i18n = {};
    }
    function t(key, fallback) {
        return i18n[key] || fallback;
    }
    function fill(template, values) {
        return Object.keys(values).reduce(function (text, name) {
            return text.split("{" + name + "}").join(String(values[name]));
        }, template);
    }

    var money = new Intl.NumberFormat(panel.dataset.locale || "vi-VN");
    var currency = t("currency", "đ");

    function addParagraph(text) {
        var p = document.createElement("p");
        p.textContent = text;
        box.appendChild(p);
    }

    function fetchJson(endpoint, id) {
        return fetch(API_BASE + endpoint + "?product_id=" + id).then(function (r) {
            return r.json();
        });
    }

    function renderPrice(data) {
        var hasPrice = data.suggested_price !== null && data.suggested_price !== undefined;
        addParagraph(
            hasPrice
                ? fill(t("price", "Giá tham khảo: {price} {cur} ({n} mẫu)"), {
                    price: money.format(Number(data.suggested_price)),
                    cur: currency,
                    n: data.sample_size
                })
                : t("no_price", "Chưa đủ dữ liệu để gợi ý giá.")
        );
    }

    function renderMatches(data) {
        var matches = data.matches || [];
        if (!matches.length) {
            addParagraph(t("no_matches", "Chưa có sản phẩm trao đổi phù hợp."));
            return;
        }
        addParagraph(t("matches_title", "Gợi ý trao đổi:"));
        var list = document.createElement("ul");
        matches.forEach(function (item) {
            var li = document.createElement("li");
            li.textContent = fill(t("match_item", "{title} — {price} {cur} (điểm phù hợp {score})"), {
                title: item.title,
                price: money.format(Number(item.price)),
                cur: currency,
                score: item.match_score
            });
            list.appendChild(li);
        });
        box.appendChild(list);
    }

    button.addEventListener("click", function () {
        var id = encodeURIComponent(button.dataset.id);
        box.textContent = t("loading", "Đang tải gợi ý...");

        Promise.all([fetchJson("price-suggest.php", id), fetchJson("barter-matches.php", id)])
            .then(function (results) {
                box.replaceChildren();
                renderPrice(results[0]);
                renderMatches(results[1]);
            })
            .catch(function () {
                box.textContent = t("error", "Không thể tải gợi ý. Hãy kiểm tra API và kết nối database.");
            });
    });
})();