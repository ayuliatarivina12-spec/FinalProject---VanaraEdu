<?php

session_start();

if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'siswa'
) {
    header("Location: /vanaraedu/login.php");
    exit;
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/controllers/SiswaController.php';

$database = new Database();
$db = $database->getConnection();

$siswaController = new SiswaController($db);

$idUser = (int) $_SESSION['id_user'];

$profil = $siswaController->getProfil($idUser);

if (!$profil) {
    die("Data profil siswa tidak ditemukan. Silakan hubungi admin.");
}

$namaSiswa = $profil['nama_lengkap'];
$username = $profil['username'] ?? $namaSiswa;

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=6">
    <link rel="stylesheet" href="/vanaraedu/public/css/siswa.css?v=1">
</head>

<body>

    <aside class="sidebar">

        <div class="brand">VanaraEdu</div>

        <p>Menu Utama</p>

        <a href="dashboard.php" class="active">🏠 Dashboard</a>
        <a href="pendaftaran.php">📝 Pendaftaran Kursus</a>
        <a href="jadwal.php">📅 Jadwal Kursus</a>
        <a href="materi.php">📚 Materi Kursus</a>
        <a href="nilai.php">📊 Nilai</a>
        <a href="pembayaran.php">💳 Pembayaran</a>

        <p>Akun</p>

        <a href="profil.php">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <div>
                <h2>Dashboard Siswa</h2>
                <p>Selamat datang di VanaraEdu</p>
            </div>

            <div class="profile">
                👤 <?= htmlspecialchars($namaSiswa, ENT_QUOTES, 'UTF-8') ?>
            </div>

        </header>

        <section class="welcome">

            <h1>
                Halo, <?= htmlspecialchars($namaSiswa, ENT_QUOTES, 'UTF-8') ?>! 👋
            </h1>

            <p>
                Selamat datang kembali di VanaraEdu.
                Semangat belajar dan tingkatkan prestasimu!
            </p>

        </section>

        <section class="card-container">

            <div class="dashboard-card">

                <div class="icon">📝</div>

                <h3>Pendaftaran Kursus</h3>

                <p>
                    Temukan kursus yang tersedia dan daftarkan
                    dirimu untuk mengikuti program pembelajaran.
                </p>

                <a href="pendaftaran.php" class="btn-dashboard">
                    Daftar Kursus
                </a>

            </div>

            <div class="dashboard-card">

                <div class="icon">📅</div>

                <h3>Jadwal Kursus</h3>

                <p>
                    Lihat jadwal kursus, waktu pembelajaran,
                    dan kelas yang sedang kamu ikuti.
                </p>

                <a href="jadwal.php" class="btn-dashboard">
                    Lihat Jadwal
                </a>

            </div>

            <div class="dashboard-card">

                <div class="icon">📚</div>

                <h3>Materi Kursus</h3>

                <p>
                    Akses materi pembelajaran yang diberikan
                    oleh tutor untuk mendukung kegiatan belajarmu.
                </p>

                <a href="materi.php" class="btn-dashboard">
                    Lihat Materi
                </a>

            </div>

            <div class="dashboard-card">

                <div class="icon">📊</div>

                <h3>Nilai</h3>

                <p>
                    Lihat hasil evaluasi, nilai tugas,
                    kuis, dan perkembangan hasil belajarmu.
                </p>

                <a href="nilai.php" class="btn-dashboard">
                    Lihat Nilai
                </a>

            </div>

            <div class="dashboard-card">

                <div class="icon">💳</div>

                <h3>Pembayaran</h3>

                <p>
                    Periksa informasi tagihan kursus
                    dan status pembayaran melalui Virtual Account.
                </p>

                <a href="pembayaran.php" class="btn-dashboard">
                    Lihat Pembayaran
                </a>

            </div>

        </section>

    </main>

</body>

</html>