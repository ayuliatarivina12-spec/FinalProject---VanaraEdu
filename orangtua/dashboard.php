
<?php

session_start();

if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'orangtua'
) {
    header("Location: /vanaraedu/login.php");
    exit;
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/controllers/OrangtuaController.php';

$database = new Database();
$db = $database->getConnection();

$orangtuaController = new OrangtuaController($db);

$profil = $orangtuaController->getProfil($_SESSION['id_user']);

if (!$profil) {
    die("Data profil orang tua tidak ditemukan.");
}

$daftarAnak = $orangtuaController->getDaftarAnak($_SESSION['id_user']);

$totalAnak = count($daftarAnak);

function e($value)
{
    return htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Orang Tua - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=8">
    <link rel="stylesheet" href="/vanaraedu/public/css/orangtua.css?v=6">
</head>

<body>

    <aside class="sidebar">

        <div class="brand">VanaraEdu</div>

        <p>Menu Utama</p>

        <a href="dashboard.php" class="active">🏠 Dashboard</a>
        <a href="profil_anak.php">👨‍👩‍👧 Profil Anak</a>
        <a href="perkembangan_anak.php">📈 Perkembangan Anak</a>
        <a href="nilai.php">📊 Nilai</a>
        <a href="pembayaran.php">💳 Pembayaran</a>
        <a href="absensi.php">📝 Absensi</a>

        <p>Akun</p>
        
        <a href="profil.php">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <div>
                <h2>Dashboard Orang Tua</h2>
                <p>Selamat datang di Sistem Informasi Kursus VanaraEdu</p>
            </div>

            <div class="profile">
                👤 <?= e($profil['nama_lengkap']) ?>
            </div>

        </header>

        <section class="welcome">

            <h2>Halo, <?= e($profil['nama_lengkap']) ?>!</h2>

            <p>
                Selamat datang di dashboard orang tua.
                Pantau perkembangan belajar, nilai, pembayaran,
                dan kehadiran anak Anda melalui VanaraEdu.
            </p>

        </section>

        <section class="card-container">

            <div class="dashboard-card">
                <div class="card-icon">👨‍👩‍👧</div>
                <h3>Profil Anak</h3>
                <p>Lihat informasi dan identitas anak yang terdaftar.</p>
                <h2><?= $totalAnak ?> Anak</h2>
                <a href="profil_anak.php">Lihat Profil</a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">📈</div>
                <h3>Perkembangan Anak</h3>
                <p>Pantau perkembangan dan aktivitas pembelajaran anak.</p>
                <a href="perkembangan_anak.php">Lihat Perkembangan</a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">📊</div>
                <h3>Nilai</h3>
                <p>Lihat hasil tugas, kuis, UTS, UAS, dan praktik anak.</p>
                <a href="nilai.php">Lihat Nilai</a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">💳</div>
                <h3>Pembayaran</h3>
                <p>Pantau riwayat dan status pembayaran kursus anak.</p>
                <a href="pembayaran.php">Lihat Pembayaran</a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">📝</div>
                <h3>Absensi</h3>
                <p>Lihat riwayat kehadiran anak selama mengikuti kursus.</p>
                <a href="absensi.php">Lihat Absensi</a>
            </div>

        </section>

    </main>

</body>

</html>