
<?php

session_start();

if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'tutor'
) {
    header("Location: /vanaraedu/login.php");
    exit;
}

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../app/controllers/JadwalController.php";

$database = new Database();
$db = $database->getConnection();

$jadwalController = new JadwalController($db);
$jadwal = $jadwalController->getJadwalTutor($_SESSION['id_user']);

$namaTutor = $_SESSION['username'] ?? 'Tutor';

if (!empty($jadwal)) {
    $namaTutor = $jadwal[0]['nama_lengkap'];
}

function e($value)
{
    return htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8');
}

function formatTanggal($tanggal)
{
    return date('d-m-Y', strtotime($tanggal));
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Mengajar - VanaraEdu</title>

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
        <a href="jadwal.php" class="active">📅 Jadwal Mengajar</a>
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
                <h2>Jadwal Mengajar</h2>
                <p>Daftar jadwal kursus yang ditugaskan kepada Anda</p>
            </div>

            <div class="profile">
                👤 <?= e($namaTutor) ?>
            </div>
        </header>

        <section class="tutor-page-heading">
            <div>
                <h2>Jadwal Mengajar Saya</h2>
                <p>Berikut adalah daftar jadwal mengajar yang telah ditentukan oleh admin.</p>
            </div>
            <div class="schedule-total">
                <?= count($jadwal) ?> Jadwal
            </div>
        </section>

        <section class="content-box">
            <h3>Daftar Jadwal Mengajar</h3>

            <div class="table-responsive tutor-table-wrapper">
                <table class="tutor-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal</th>
                            <th>Kursus</th>
                            <th>Kelas</th>
                            <th>Jam Mulai</th>
                            <th>Jam Selesai</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (count($jadwal) > 0): ?>
                            <?php $no = 1; ?>

                            <?php foreach ($jadwal as $data): ?>
                                <?php
                                $statusClass = strtolower($data['status']);
                                ?>

                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= e(formatTanggal($data['tanggal'])) ?></td>
                                    <td><?= e($data['nama_kursus']) ?></td>
                                    <td><?= e($data['nama_kelas']) ?></td>
                                    <td><?= e(substr($data['jam_mulai'], 0, 5)) ?></td>
                                    <td><?= e(substr($data['jam_selesai'], 0, 5)) ?></td>
                                    <td>
                                        <span class="status-badge status-<?= e($statusClass) ?>">
                                            <?= e($data['status']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="empty-data">
                                    Belum ada jadwal mengajar yang ditugaskan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="tutor-page-actions">
                <a href="dashboard.php" class="btn-secondary">Kembali ke Dashboard</a>
            </div>
        </section>

    </main>

</body>

</html>