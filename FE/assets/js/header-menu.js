/* =========================================================
   ReUse – Dropdown "Tài khoản" trên header
   ========================================================= */
(function () {
    "use strict";

    var dropdown = document.querySelector("[data-nav-dropdown]");
    if (!dropdown) {
        return;
    }
    var toggle = dropdown.querySelector("[data-nav-toggle]");
    var menu = dropdown.querySelector("[data-nav-menu]");
    if (!toggle || !menu) {
        return;
    }

    function isOpen() {
        return !menu.hidden;
    }

    function setOpen(open) {
        menu.hidden = !open;
        toggle.setAttribute("aria-expanded", String(open));
        dropdown.classList.toggle("is-open", open);
    }

    // Bấm nút: mở / đóng (dùng được cả chuột lẫn cảm ứng).
    toggle.addEventListener("click", function () {
        setOpen(!isOpen());
    });

    // Bấm ra ngoài vùng menu: đóng.
    document.addEventListener("click", function (event) {
        if (isOpen() && !dropdown.contains(event.target)) {
            setOpen(false);
        }
    });

    // Phím Esc: đóng và trả focus về nút.
    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape" && isOpen()) {
            setOpen(false);
            toggle.focus();
        }
    });

    // Bấm một liên kết trong menu: đóng.
    menu.addEventListener("click", function (event) {
        if (event.target.closest("a")) {
            setOpen(false);
        }
    });
})();