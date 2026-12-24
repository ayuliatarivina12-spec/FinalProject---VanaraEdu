
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.querySelector('body > .sidebar, body > aside.sidebar, .sidebar');

    if (!sidebar) return;

    const topbar = document.querySelector('.topbar, .kelola-pengguna-header');
    if (!topbar) {
        console.warn('VanaraEdu navigation: elemen .topbar tidak ditemukan.');
        return;
    }

    sidebar.classList.add('mobile-drawer');

    // Gunakan tombol yang sudah ada jika halaman memilikinya.
    let toggle = document.querySelector(
        '.mobile-nav-toggle, #siswaMenuToggle, .siswa-menu-toggle'
    );

    if (!toggle) {
        toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = 'mobile-nav-toggle';
        toggle.setAttribute('aria-label', 'Buka menu navigasi');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.innerHTML = '&#9776;';

        const headingGroup = topbar.firstElementChild;
        if (headingGroup) {
            headingGroup.classList.add('mobile-nav-topbar-group');
            headingGroup.insertBefore(toggle, headingGroup.firstChild);
        } else {
            topbar.insertBefore(toggle, topbar.firstChild);
        }
    } else {
        toggle.classList.add('mobile-nav-toggle');
        toggle.setAttribute('aria-label', 'Buka menu navigasi');
        toggle.setAttribute('aria-expanded', 'false');

        const headingGroup = toggle.parentElement;
        if (headingGroup && headingGroup !== topbar) {
            headingGroup.classList.add('mobile-nav-topbar-group');
        }
    }

    // Tombol tutup: gunakan yang sudah ada atau buat otomatis.
    let closeButton = sidebar.querySelector(
        '.mobile-nav-close, #siswaMenuClose, .siswa-menu-close'
    );

    if (!closeButton) {
        closeButton = document.createElement('button');
        closeButton.type = 'button';
        closeButton.className = 'mobile-nav-close';
        closeButton.setAttribute('aria-label', 'Tutup menu');
        closeButton.innerHTML = '&times;';
        sidebar.insertBefore(closeButton, sidebar.firstChild);
    } else {
        closeButton.classList.add('mobile-nav-close');
    }

    // Overlay dibuat satu kali per halaman.
    let overlay = document.querySelector(
        '.mobile-nav-overlay, #siswaMenuOverlay, .siswa-menu-overlay'
    );

    if (!overlay) {
        overlay = document.createElement('div');
        overlay.className = 'mobile-nav-overlay';
        overlay.setAttribute('aria-hidden', 'true');
        sidebar.insertAdjacentElement('afterend', overlay);
    } else {
        overlay.classList.add('mobile-nav-overlay');
    }

    function openMenu() {
        if (window.innerWidth > 768) return;

        sidebar.classList.add('mobile-nav-open');
        // Kompatibilitas dengan versi menu Siswa sebelumnya.
        sidebar.classList.add('active');
        overlay.classList.add('mobile-nav-visible');
        overlay.classList.add('active');
        document.body.classList.add('mobile-nav-locked');
        document.body.classList.add('siswa-menu-open');
        toggle.setAttribute('aria-expanded', 'true');
        closeButton.focus();
    }

    function closeMenu() {
        sidebar.classList.remove('mobile-nav-open', 'active');
        overlay.classList.remove('mobile-nav-visible', 'active');
        document.body.classList.remove('mobile-nav-locked', 'siswa-menu-open');
        toggle.setAttribute('aria-expanded', 'false');
    }

    toggle.addEventListener('click', function () {
        if (sidebar.classList.contains('mobile-nav-open')) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    closeButton.addEventListener('click', closeMenu);
    overlay.addEventListener('click', closeMenu);

    sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', closeMenu);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMenu();
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 768) closeMenu();
    });
});
