
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=2">
    <link rel="stylesheet" href="/vanaraedu/public/css/responsive-nav.css?v=1">
    <script src="/vanaraedu/public/js/responsive-nav.js?v=1" defer></script>
</head>

<body>

    <aside class="sidebar">

        <div class="brand">
            VanaraEdu
        </div>

        <p>Menu Utama</p>

        <a href="dashboard.php" class="active">
            🏠 Dashboard
        </a>

        <a href="kelas.php">
            🏫 Kelola Kelas
        </a>

        <a href="kursus.php">
            📚 Kelola Kursus
        </a>

        <a href="kelola_pengguna.php">
            👥 Kelola Pengguna
        </a>

        <p>Manajemen</p>

        <a href="siswa.php">
            🎓 Data Siswa
        </a>

        <a href="tutor.php">
            👨‍🏫 Data Tutor
        </a>

        <a href="jadwal.php">
            📅 Data Jadwal
        </a>

        <a href="penempatan_kelas.php">
            🏷️ Penempatan Kelas
        </a>

        <a href="pembayaran.php">
            💳 Data Pembayaran
        </a>

        <p>Akun</p>

        <a href="/vanaraedu/logout.php">
            🚪 Logout
        </a>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <div>
                <h2>Dashboard Admin</h2>
                <p>Sistem Pengelolaan Informasi Kursus</p>
            </div>

            <div class="profile">
                👤 <?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>
            </div>

        </header>

        <section class="welcome">

            <h1>Selamat Datang, Admin! 👋</h1>

            <p>
                Selamat datang di halaman administrator VanaraEdu.
                Kelola seluruh informasi kursus dan aktivitas
                pembelajaran melalui halaman ini.
            </p>

        </section>

        <section class="card-container">

            <div class="dashboard-card">
                <div class="icon">👥</div>
                <h3>Total Pengguna Aktif</h3>
                <p>
                    <?= number_format((int)($statistik['total_pengguna'] ?? 0), 0, ',', '.') ?>
                    pengguna
                </p>
                <a href="kelola_pengguna.php" class="btn-dashboard">
                    Kelola Pengguna
                </a>
            </div>

            <div class="dashboard-card">
                <div class="icon">🎓</div>
                <h3>Total Siswa</h3>
                <p>
                    <?= number_format((int)($statistik['total_siswa'] ?? 0), 0, ',', '.') ?>
                    siswa aktif
                </p>
                <a href="siswa.php" class="btn-dashboard">
                    Lihat Data Siswa
                </a>
            </div>

            <div class="dashboard-card">
                <div class="icon">👨‍🏫</div>
                <h3>Total Tutor</h3>
                <p>
                    <?= number_format((int)($statistik['total_tutor'] ?? 0), 0, ',', '.') ?>
                    tutor aktif
                </p>
                <a href="tutor.php" class="btn-dashboard">
                    Lihat Data Tutor
                </a>
            </div>

            <div class="dashboard-card">
                <div class="icon">📚</div>
                <h3>Total Kursus</h3>
                <p>
                    <?= number_format((int)($statistik['total_kursus'] ?? 0), 0, ',', '.') ?>
                    kursus aktif
                </p>
                <a href="kursus.php" class="btn-dashboard">
                    Kelola Kursus
                </a>
            </div>

            <div class="dashboard-card">
                <div class="icon">📅</div>
                <h3>Jadwal Terjadwal</h3>
                <p>
                    <?= number_format((int)($statistik['total_jadwal'] ?? 0), 0, ',', '.') ?>
                    jadwal
                </p>
                <a href="jadwal.php" class="btn-dashboard">
                    Kelola Jadwal
                </a>
            </div>

            <div class="dashboard-card">
                <div class="icon">💳</div>
                <h3>Pembayaran Pending</h3>
                <p>
                    <?= number_format((int)($statistik['pembayaran_pending'] ?? 0), 0, ',', '.') ?>
                    pembayaran
                </p>
                <a href="pembayaran.php" class="btn-dashboard">
                    Lihat Pembayaran
                </a>
            </div>

        </section>

        <section class="content-box">

            <h3>Informasi VanaraEdu</h3>

            <p>
                VanaraEdu merupakan Sistem Pengelolaan
                Informasi Kursus Berbasis Web yang digunakan
                untuk membantu proses pengelolaan data kursus,
                siswa, tutor, jadwal, nilai, absensi,
                dan pembayaran.
            </p>

        </section>

    </main>

</body>
</html>