
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    header("Location: /vanaraedu/login.php");
    exit;
}

$username = $_SESSION['username'] ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=2">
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
                <h3>Kelola Pengguna</h3>
                <p>
                    Mengelola akun Admin, Siswa, Tutor,
                    dan Orang Tua.
                </p>
                <a href="kelola_pengguna.php" class="btn-dashboard">
                    Kelola Pengguna
                </a>
            </div>

            <div class="dashboard-card">
                <div class="icon">📚</div>
                <h3>Kelola Kursus</h3>
                <p>
                    Menambah, mengedit, dan mengelola
                    informasi kursus.
                </p>
                <a href="kursus.php" class="btn-dashboard">
                    Kelola Kursus
                </a>
            </div>

            <div class="dashboard-card">
                <div class="icon">🎓</div>
                <h3>Data Siswa</h3>
                <p>
                    Mengelola informasi dan data
                    peserta kursus.
                </p>
                <a href="siswa.php" class="btn-dashboard">
                    Lihat Data Siswa
                </a>
            </div>

            <div class="dashboard-card">
                <div class="icon">👨‍🏫</div>
                <h3>Data Tutor</h3>
                <p>
                    Mengelola informasi tutor
                    dan pengajar kursus.
                </p>
                <a href="tutor.php" class="btn-dashboard">
                    Lihat Data Tutor
                </a>
            </div>

            <div class="dashboard-card">
                <div class="icon">📅</div>
                <h3>Jadwal Kursus</h3>
                <p>
                    Mengelola jadwal kegiatan
                    pembelajaran kursus.
                </p>
                <a href="jadwal.php" class="btn-dashboard">
                    Kelola Jadwal
                </a>
            </div>

            <div class="dashboard-card">
                <div class="icon">💳</div>
                <h3>Pembayaran</h3>
                <p>
                    Memantau transaksi dan status
                    pembayaran kursus.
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