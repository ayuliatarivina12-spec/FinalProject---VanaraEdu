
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
require_once __DIR__ . '/../app/controllers/KelasController.php';
require_once __DIR__ . '/../app/controllers/TutorController.php';

$database = new Database();
$db = $database->getConnection();

$kelasController = new KelasController($db);
$tutorController = new TutorController($db);

$kelas = $kelasController->getKelasTutor($_SESSION['id_user']);
$profil = $tutorController->getProfil($_SESSION['id_user']);

if (!$profil) {
    die("Data profil tutor tidak ditemukan. Hubungi admin.");
}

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
    <title>Kelas Saya - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=5">
    <link rel="stylesheet" href="/vanaraedu/public/css/tutor.css?v=5">

    <link rel="stylesheet" href="/vanaraedu/public/css/responsive-nav.css?v=1">
    <script src="/vanaraedu/public/js/responsive-nav.js?v=1" defer></script>
</head>

<body>

<aside class="sidebar">
    <div class="brand">VanaraEdu</div>

    <p>Menu Utama</p>

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="jadwal.php">📅 Jadwal Mengajar</a>
    <a href="kelas.php" class="active">📚 Kelas Saya</a>
    <a href="absensi.php">📝 Kelola Absensi</a>
    <a href="nilai.php">📊 Kelola Nilai</a>
    <a href="materi.php">📁 Materi Pembelajaran</a>

    <p>Akun</p>
    <a href="profil.php">👤 Profil Saya</a>
    <a href="/vanaraedu/logout.php">🚪 Logout</a>
</aside>

<main class="main-content">

    <header class="topbar">
        <div>
            <h2>Kelas Saya</h2>
            <p>Daftar kelas yang menjadi tanggung jawab Anda</p>
        </div>

        <div class="profile">
            👤 <?= e($profil['nama_lengkap']) ?>
        </div>
    </header>

    <section class="content-box tutor-page">

        <div class="tutor-page-heading">
            <div>
                <h3>Daftar Kelas Tutor</h3>
                <p>Informasi kelas dan kursus yang Anda ajar.</p>
            </div>

            <div class="schedule-total">
                <?= count($kelas) ?> Kelas
            </div>
        </div>

        <div class="tutor-table-wrapper">
            <table class="tutor-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kelas</th>
                        <th>Nama Kursus</th>
                        <th>Kapasitas</th>
                        <th>Status Kelas</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($kelas)): ?>
                        <?php $no = 1; ?>

                        <?php foreach ($kelas as $data): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= e($data['nama_kelas']) ?></td>
                                <td><?= e($data['nama_kursus']) ?></td>
                                <td><?= (int) $data['kapasitas'] ?> siswa</td>
                                <td>
                                    <span class="status-badge <?= strtolower(e($data['status_kelas'])) ?>">
                                        <?= e($data['status_kelas']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="empty-data">
                                Belum ada kelas yang ditugaskan kepada Anda.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="form-actions">
            <a href="dashboard.php" class="btn-secondary">
                Kembali ke Dashboard
            </a>
        </div>

    </section>

</main>

</body>
</html>