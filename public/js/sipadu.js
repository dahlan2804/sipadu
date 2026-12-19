/* SIPADU — interaksi ringan (tanpa dependensi build) */
document.addEventListener('DOMContentLoaded', function () {
    // Sidebar mobile
    var sidebar = document.querySelector('.sidebar');
    var backdrop = document.querySelector('.sidebar-backdrop');
    var toggles = document.querySelectorAll('[data-sidebar-toggle]');

    function setSidebar(open) {
        if (!sidebar) return;
        sidebar.classList.toggle('is-open', open);
        if (backdrop) backdrop.classList.toggle('is-open', open);
        // Halaman di belakang sidebar tidak ikut tergulir saat sidebar terbuka.
        document.body.classList.toggle('sidebar-terbuka', open);
    }

    toggles.forEach(function (btn) {
        btn.addEventListener('click', function () {
            setSidebar(!sidebar.classList.contains('is-open'));
        });
    });

    if (backdrop) backdrop.addEventListener('click', function () { setSidebar(false); });
    window.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') setSidebar(false);
    });
    window.addEventListener('resize', function () {
        if (window.innerWidth > 1199.98) setSidebar(false);
    });

    // Navbar publik: bayangan saat scroll
    var nav = document.querySelector('.public-nav');
    if (nav) {
        var onScroll = function () {
            nav.classList.toggle('is-stuck', window.scrollY > 8);
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    // Auto-hide alert
    document.querySelectorAll('[data-auto-dismiss]').forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity .4s ease, transform .4s ease';
            el.style.opacity = '0';
            el.style.transform = 'translateY(-6px)';
            setTimeout(function () { el.remove(); }, 420);
        }, 6000);
    });

    // Konfirmasi aksi destruktif
    document.querySelectorAll('[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                e.preventDefault();
            }
        });
    });

    // Hitung karakter textarea
    document.querySelectorAll('[data-counter]').forEach(function (field) {
        var target = document.querySelector(field.getAttribute('data-counter'));
        if (!target) return;
        var update = function () { target.textContent = field.value.length; };
        field.addEventListener('input', update);
        update();
    });
});
