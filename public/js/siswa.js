
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('siswaSidebar');
    const tombolBuka = document.getElementById('siswaMenuToggle');
    const tombolTutup = document.getElementById('siswaMenuClose');
    const overlay = document.getElementById('siswaMenuOverlay');

    if (!sidebar || !tombolBuka || !tombolTutup || !overlay) {
        return;
    }

    // Membuka sidebar
    function bukaMenu() {
        sidebar.classList.add('active');
        overlay.classList.add('active');
        document.body.classList.add('siswa-menu-open');

        tombolBuka.setAttribute('aria-expanded', 'true');
    }

    // Menutup sidebar
    function tutupMenu() {
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
        document.body.classList.remove('siswa-menu-open');

        tombolBuka.setAttribute('aria-expanded', 'false');
    }

    // Event tombol hamburger
    tombolBuka.addEventListener('click', bukaMenu);

    // Event tombol X
    tombolTutup.addEventListener('click', tutupMenu);

    // Klik area luar sidebar
    overlay.addEventListener('click', tutupMenu);

    // Menutup dengan tombol Escape
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            tutupMenu();
        }
    });

    // Menutup menu setelah memilih halaman
    sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', tutupMenu);
    });

    // Reset sidebar ketika layar berubah menjadi desktop
    window.addEventListener('resize', function () {
        if (window.innerWidth > 768) {
            tutupMenu();
        }
    });
});