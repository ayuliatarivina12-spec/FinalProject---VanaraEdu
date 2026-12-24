
<?php

session_start();

if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'tutor'
) {
    header("Location: /vanaraedu/login.php");
    exit;
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/controllers/TutorController.php';
require_once __DIR__ . '/../app/controllers/JadwalController.php';
require_once __DIR__ . '/../app/controllers/KelasController.php';

$database = new Database();
$db = $database->getConnection();

$idUser = (int) $_SESSION['id_user'];

// Mengambil profil tutor
$tutorController = new TutorController($db);
$profil = $tutorController->getProfil($idUser);

if (!$profil) {
    die("Data profil tutor tidak ditemukan.");
}

// Mengambil jadwal milik tutor yang sedang login
$jadwalController = new JadwalController($db);
$daftarJadwal = $jadwalController->getJadwalTutor($idUser);

// Mengambil kelas milik tutor yang sedang login
$kelasController = new KelasController($db);
$daftarKelas = $kelasController->getKelasTutor($idUser);

// Menghitung ringkasan jadwal
$totalJadwal = count($daftarJadwal);

$totalJadwalAktif = count(array_filter(
    $daftarJadwal,
    function ($jadwal) {
        return ($jadwal['status'] ?? '') === 'Terjadwal';
    }
));

// Menghitung jumlah kelas
$totalKelas = count($daftarKelas);

function e($value)
{
    return htmlspecialchars(
        (string) ($value ?? '-'),
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Tutor - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=5">
    <link rel="stylesheet" href="/vanaraedu/public/css/tutor.css?v=7">
    <link rel="stylesheet" href="/vanaraedu/public/css/responsive-nav.css?v=1">
    <script src="/vanaraedu/public/js/responsive-nav.js?v=1" defer></script>
</head>

<body>

    <aside class="sidebar">

        <div class="brand">VanaraEdu</div>

        <p>Menu Utama</p>

        <a href="dashboard.php" class="active">🏠 Dashboard</a>
        <a href="jadwal.php">📅 Jadwal Mengajar</a>
        <a href="kelas.php">📚 Kelas Saya</a>
        <a href="absensi.php">📝 Kelola Absensi</a>
        <a href="nilai.php">📊 Kelola Nilai</a>
        <a href="materi.php">📖 Kelola Materi</a>

        <p>Akun</p>

        <a href="profil.php">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <div>
                <h2>Dashboard Tutor</h2>
                <p>Panel pengelolaan kegiatan mengajar</p>
            </div>

            <div class="profile">
                👤 <?= e($profil['nama_lengkap']) ?>
            </div>

        </header>

        <section class="welcome">

            <h1>Halo, <?= e($profil['nama_lengkap']) ?>! 👋</h1>

            <p>
                Selamat datang di VanaraEdu.
                Kelola jadwal mengajar, kelas, absensi,
                materi, dan perkembangan nilai siswa
                melalui dashboard ini.
            </p>

        </section>

        <section class="card-container">

            <div class="dashboard-card">
                <div class="icon">📅</div>
                <h3>Total Jadwal Mengajar</h3>
                <h2><?= $totalJadwal ?></h2>
                <p>Jumlah seluruh jadwal yang tercatat untuk akunmu.</p>
            </div>

            <div class="dashboard-card">
                <div class="icon">⏰</div>
                <h3>Jadwal Terjadwal</h3>
                <h2><?= $totalJadwalAktif ?></h2>
                <p>Jadwal dengan status Terjadwal.</p>
            </div>

            <div class="dashboard-card">
                <div class="icon">📚</div>
                <h3>Total Kelas</h3>
                <h2><?= $totalKelas ?></h2>
                <p>Jumlah kelas yang ditugaskan kepadamu.</p>
            </div>

        </section>

        <section class="card-container">

            <div class="dashboard-card">
                <div class="icon">📅</div>
                <h3>Jadwal Mengajar</h3>
                <p>Lihat jadwal kegiatan mengajar yang telah ditentukan.</p>
                <a href="jadwal.php" class="btn-dashboard">Lihat Jadwal</a>
            </div>

            <div class="dashboard-card">
                <div class="icon">📚</div>
                <h3>Kelas Saya</h3>
                <p>Lihat informasi kelas dan siswa yang diajar.</p>
                <a href="kelas.php" class="btn-dashboard">Lihat Kelas</a>
            </div>

            <div class="dashboard-card">
                <div class="icon">📝</div>
                <h3>Absensi Siswa</h3>
                <p>Kelola kehadiran siswa dalam kegiatan kursus.</p>
                <a href="absensi.php" class="btn-dashboard">Kelola Absensi</a>
            </div>

            <div class="dashboard-card">
                <div class="icon">📊</div>
                <h3>Nilai Siswa</h3>
                <p>Masukkan dan pantau hasil evaluasi belajar siswa.</p>
                <a href="nilai.php" class="btn-dashboard">Kelola Nilai</a>
            </div>

            <div class="dashboard-card">
                <div class="icon">📖</div>
                <h3>Materi Pembelajaran</h3>
                <p>Tambah, ubah, dan kelola materi pembelajaran siswa.</p>
                <a href="materi.php" class="btn-dashboard">Kelola Materi</a>
            </div>

        </section>

        <section class="content-box">

            <h3>Informasi Tutor</h3>

            <p>
                <strong>Nama Lengkap:</strong>
                <?= e($profil['nama_lengkap']) ?>
            </p>

            <p>
                <strong>Username:</strong>
                <?= e($profil['username']) ?>
            </p>

            <p>
                <strong>Email:</strong>
                <?= e($profil['email']) ?>
            </p>

            <p>
                <strong>Nomor Telepon:</strong>
                <?= e($profil['no_telepon']) ?>
            </p>

            <p>
                <strong>Keahlian:</strong>
                <?= e($profil['keahlian']) ?>
            </p>

            <p>
                <strong>Status Akun:</strong>
                <?= e($profil['status']) ?>
            </p>

        </section>

    </main>

</body>

</html>