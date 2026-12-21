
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
require_once __DIR__ . '/../app/controllers/MateriController.php';

$database = new Database();
$db = $database->getConnection();

$orangtuaController = new OrangtuaController($db);

$profil = $orangtuaController->getProfil($_SESSION['id_user']);

if (!$profil) {
    die("Data profil orang tua tidak ditemukan.");
}

$daftarAnak = $orangtuaController->getDaftarAnak($_SESSION['id_user']);

$materiController = new MateriController($db);

$materiAnak = [];

foreach ($daftarAnak as $anak) {
    $daftarMateri = $materiController->getMateriSiswa($anak['id_siswa']);

    foreach ($daftarMateri as $materi) {
        $materi['nama_anak'] = $anak['nama_lengkap'];
        $materiAnak[] = $materi;
    }
}

$totalMateri = count($materiAnak);
$totalAnak = count($daftarAnak);

function e($value)
{
    return htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8');
}

function urlMateri($url)
{
    $url = trim((string) $url);

    if (
        preg_match('/^https?:\/\//i', $url) ||
        preg_match('/^uploads\/[a-zA-Z0-9_\-\/.]+$/', $url)
    ) {
        return $url;
    }

    return '';
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Materi Kursus Anak - VanaraEdu</title>
    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=8">
    <link rel="stylesheet" href="/vanaraedu/public/css/orangtua.css?v=13">
</head>

<body>

    <aside class="sidebar">

        <div class="brand">VanaraEdu</div>

        <p>Menu Utama</p>

        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="profil_anak.php">👨‍👩‍👧 Profil Anak</a>
        <a href="perkembangan_anak.php">📈 Perkembangan Anak</a>
        <a href="jadwal.php">📅 Jadwal Kursus</a>
        <a href="materi.php" class="active">📚 Materi Kursus</a>
        <a href="nilai.php">📊 Nilai Anak</a>
        <a href="pembayaran.php">💳 Pembayaran</a>
        <a href="absensi.php">📝 Absensi</a>

        <p>Akun</p>

        <a href="profil.php">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>

    </aside>

    <main class="main-content materi-orangtua-page">

        <header class="topbar">
            <div>
                <h2>Materi Kursus Anak</h2>
                <p>Lihat materi pembelajaran yang diberikan tutor</p>
            </div>

            <div class="profile">
                👤 <?= e($profil['nama_lengkap']) ?>
            </div>
        </header>

        <section class="welcome">
            <h2>Materi Pembelajaran</h2>
            <p>
                Pantau materi belajar yang diberikan tutor kepada anak
                selama mengikuti kegiatan kursus.
            </p>
        </section>

        <section class="card-container materi-summary">

            <div class="dashboard-card">
                <div class="card-icon">📚</div>
                <h3>Total Materi</h3>
                <h2><?= $totalMateri ?></h2>
                <p>Materi pembelajaran yang tersedia</p>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">👨‍👩‍👧</div>
                <h3>Total Anak</h3>
                <h2><?= $totalAnak ?></h2>
                <p>Anak yang terhubung dengan akun Anda</p>
            </div>

        </section>

        <section class="content-box materi-content-box">

            <div class="materi-section-header">
                <div>
                    <h3>Daftar Materi Pembelajaran</h3>
                    <p>Kumpulan materi kursus dari tutor anak Anda.</p>
                </div>
            </div>

            <?php if (!empty($materiAnak)): ?>

                <div class="materi-card-container">

                    <?php foreach ($materiAnak as $materi): ?>

                        <article class="materi-orangtua-card">

                            <div class="materi-card-icon">
                                <?php
                                if (($materi['jenis_materi'] ?? '') === 'File') {
                                    echo '📄';
                                } elseif (($materi['jenis_materi'] ?? '') === 'Link') {
                                    echo '🔗';
                                } else {
                                    echo '📖';
                                }
                                ?>
                            </div>

                            <h3><?= e($materi['nama_kursus'] ?? 'Kursus') ?></h3>

                            <div class="materi-info">
                                <p>
                                    <strong>Nama Anak</strong>
                                    <span><?= e($materi['nama_anak']) ?></span>
                                </p>

                                <p>
                                    <strong>Jenis Materi</strong>
                                    <span class="materi-jenis">
                                        <?= e($materi['jenis_materi'] ?? '-') ?>
                                    </span>
                                </p>

                                <p>
                                    <strong>Tanggal Upload</strong>
                                    <span><?= e($materi['tanggal_upload'] ?? '-') ?></span>
                                </p>
                            </div>

                            <div class="materi-deskripsi">
                                <strong>Deskripsi Materi</strong>
                                <p><?= nl2br(e($materi['deskripsi'] ?? '-')) ?></p>
                            </div>

                            <?php if (($materi['jenis_materi'] ?? '') === 'Teks'): ?>

                                <div class="materi-isi">
                                    <strong>Isi Materi</strong>
                                    <p><?= nl2br(e($materi['isi_materi'] ?? 'Belum ada isi materi.')) ?></p>
                                </div>

                            <?php elseif (($materi['jenis_materi'] ?? '') === 'File'): ?>

                                <?php $url = urlMateri($materi['file_materi'] ?? ''); ?>

                                <div class="materi-action">
                                    <?php if ($url !== ''): ?>
                                        <a href="/vanaraedu/<?= e($url) ?>" target="_blank" rel="noopener noreferrer">
                                            📥 Lihat / Unduh Materi
                                        </a>
                                    <?php else: ?>
                                        <p>File materi belum tersedia.</p>
                                    <?php endif; ?>
                                </div>

                            <?php elseif (($materi['jenis_materi'] ?? '') === 'Link'): ?>

                                <?php $url = urlMateri($materi['link_materi'] ?? ''); ?>

                                <div class="materi-action">
                                    <?php if ($url !== ''): ?>
                                        <a href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer">
                                            🔗 Buka Materi
                                        </a>
                                    <?php else: ?>
                                        <p>Link materi belum tersedia.</p>
                                    <?php endif; ?>
                                </div>

                            <?php endif; ?>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="empty-data materi-empty">
                    <div class="materi-empty-icon">📚</div>
                    <h3>Belum Ada Materi Kursus</h3>
                    <p>
                        Belum ada materi pembelajaran yang diberikan tutor
                        kepada anak Anda.
                    </p>
                </div>

            <?php endif; ?>

        </section>

    </main>

</body>
</html>