import './bootstrap';
import AOS from 'aos';
import 'aos/dist/aos.css';

document.addEventListener('DOMContentLoaded', function () {
    AOS.init({
        duration: 700,
        once: true,
        offset: 80,
    });

    // Mobile navigation menu
    var menuToggle = document.getElementById('menu-toggle');
    var mobileMenu = document.getElementById('mobile-menu');

    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', function () {
            var isOpen = !mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden', isOpen);
            menuToggle.setAttribute('aria-expanded', String(!isOpen));
        });

        mobileMenu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                mobileMenu.classList.add('hidden');
                menuToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // Resume tabs (About me / Experience / Education / Skills)
    document.querySelectorAll('[data-tabs]').forEach(function (tabs) {
        var buttons = tabs.querySelectorAll('[data-tab-target]');

        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var targetId = btn.getAttribute('data-tab-target');
                var target = document.getElementById(targetId);
                if (!target) return;

                buttons.forEach(function (b) {
                    b.classList.remove('is-active');
                });
                btn.classList.add('is-active');

                target.parentElement.querySelectorAll('[data-tab-panel]').forEach(function (panel) {
                    panel.classList.add('hidden');
                });
                target.classList.remove('hidden');
            });
        });
    });

    // Back to top
    var scrollUp = document.getElementById('scroll-up');
    if (scrollUp) {
        scrollUp.addEventListener('click', function (e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
});
