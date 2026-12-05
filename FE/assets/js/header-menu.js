/* =========================================================
   ReUse – Dropdown trên header (Ngôn ngữ, Tài khoản)
   ========================================================= */
(function () {
    "use strict";

    var dropdowns = Array.prototype.slice.call(document.querySelectorAll("[data-nav-dropdown]"));
    if (!dropdowns.length) {
        return;
    }

    function parts(dropdown) {
        return {
            toggle: dropdown.querySelector("[data-nav-toggle]"),
            menu: dropdown.querySelector("[data-nav-menu]")
        };
    }

    function setOpen(dropdown, open) {
        var p = parts(dropdown);
        if (!p.toggle || !p.menu) {
            return;
        }
        p.menu.hidden = !open;
        p.toggle.setAttribute("aria-expanded", String(open));
        dropdown.classList.toggle("is-open", open);
    }

    function closeAll(except) {
        dropdowns.forEach(function (dropdown) {
            if (dropdown !== except) {
                setOpen(dropdown, false);
            }
        });
    }

    dropdowns.forEach(function (dropdown) {
        var p = parts(dropdown);
        if (!p.toggle || !p.menu) {
            return;
        }
        // Bấm nút: mở / đóng, đồng thời đóng các dropdown khác.
        p.toggle.addEventListener("click", function () {
            var willOpen = p.menu.hidden;
            closeAll(dropdown);
            setOpen(dropdown, willOpen);
        });
        // Bấm một liên kết trong menu: đóng.
        p.menu.addEventListener("click", function (event) {
            if (event.target.closest("a")) {
                setOpen(dropdown, false);
            }
        });
    });

    // Bấm ra ngoài: đóng tất cả.
    document.addEventListener("click", function (event) {
        dropdowns.forEach(function (dropdown) {
            if (!dropdown.contains(event.target)) {
                setOpen(dropdown, false);
            }
        });
    });

    // Esc: đóng và trả focus về nút của dropdown đang mở.
    document.addEventListener("keydown", function (event) {
        if (event.key !== "Escape") {
            return;
        }
        dropdowns.forEach(function (dropdown) {
            var p = parts(dropdown);
            if (p.menu && !p.menu.hidden) {
                setOpen(dropdown, false);
                p.toggle.focus();
            }
        });
    });

    // Chọn ngôn ngữ: gửi form ngay khi đổi radio.
    var langForm = document.querySelector("[data-lang-form]");
    if (langForm) {
        langForm.addEventListener("change", function (event) {
            if (event.target && event.target.name === "lang") {
                langForm.submit();
            }
        });
    }
})();