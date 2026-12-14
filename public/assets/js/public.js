document.addEventListener('DOMContentLoaded', function () {
    var nav = document.getElementById('siteNav');
    var backToTop = document.getElementById('backToTop');

    function onScroll() {
        var y = window.scrollY;
        if (nav) {
            nav.classList.toggle('scrolled', y > 30);
        }
        if (backToTop) {
            backToTop.classList.toggle('show', y > 500);
        }
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    if (backToTop) {
        backToTop.addEventListener('click', function (e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    document.querySelectorAll('#menuUtama .nav-link').forEach(function (link) {
        link.addEventListener('click', function () {
            var menu = document.getElementById('menuUtama');
            if (menu && menu.classList.contains('show') && window.bootstrap) {
                window.bootstrap.Collapse.getOrCreateInstance(menu).hide();
            }
        });
    });

    if (window.AOS) {
        window.AOS.init({ duration: 700, once: true, offset: 60 });
    }
});
