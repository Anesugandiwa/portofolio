(function () {
    "use strict";

    // Mobile off-canvas menu
    var offcanvasToggle = document.getElementById("offcanvas-toggle");
    var offcanvasClose = document.getElementById("offcanvas-close");
    var offcanvas = document.getElementById("offcanvas");

    function openOffcanvas() {
        offcanvas.classList.remove("translate-x-full");
    }

    function closeOffcanvas() {
        offcanvas.classList.add("translate-x-full");
    }

    if (offcanvasToggle && offcanvas) {
        offcanvasToggle.addEventListener("click", openOffcanvas);
    }
    if (offcanvasClose && offcanvas) {
        offcanvasClose.addEventListener("click", closeOffcanvas);
    }
    if (offcanvas) {
        offcanvas.querySelectorAll("a[href]").forEach(function (link) {
            link.addEventListener("click", closeOffcanvas);
        });
    }

    // Resume tabs (About me / Experience / Education / Skills)
    document.querySelectorAll(".tabs").forEach(function (tabs) {
        var buttons = tabs.querySelectorAll(".tab-btn");
        var container = tabs.parentElement;
        if (!container) return;

        buttons.forEach(function (btn) {
            btn.addEventListener("click", function () {
                var targetId = btn.getAttribute("data-tab");
                var target = document.getElementById(targetId);
                if (!target) return;

                buttons.forEach(function (b) {
                    b.classList.remove("active");
                });
                btn.classList.add("active");

                target.parentElement.querySelectorAll(".tab-content").forEach(function (panel) {
                    panel.classList.remove("active");
                });
                target.classList.add("active");
            });
        });
    });

    // Back to top
    var scrollUp = document.getElementById("scrollUp");
    if (scrollUp) {
        scrollUp.addEventListener("click", function (e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    }
})();
