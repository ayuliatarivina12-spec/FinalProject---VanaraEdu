<?php

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('tanggalMateri')) {
    function tanggalMateri($tanggal)
    {
        if (empty($tanggal)) {
            return '-';
        }

        $timestamp = strtotime($tanggal);

        return $timestamp !== false ? date('d-m-Y', $timestamp) : '-';
    }
}

if (!function_exists('urlMateri')) {
    function urlMateri($url)
    {
        $url = trim((string) $url);

        if (
            preg_match('/^https?:\/\//i', $url) ||
            preg_match('/^\/?vanaraedu\/uploads\/[a-zA-Z0-9._\/-]+$/', $url) ||
            preg_match('/^uploads\/[a-zA-Z0-9._\/-]+$/', $url)
        ) {
            if (strpos($url, '..') !== false || strpos($url, '\\') !== false) {
                return '';
            }

            if (
                !preg_match('/^https?:\/\//i', $url) &&
                strpos($url, '/') !== 0
            ) {
                $url = '/vanaraedu/' . $url;
            }

            return $url;
        }

        return '';
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Materi Kursus - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=7">
    <link rel="stylesheet" href="/vanaraedu/public/css/siswa.css?v=4">
    <link rel="stylesheet" href="/vanaraedu/public/css/responsive-nav.css?v=1">
    <script src="/vanaraedu/public/js/responsive-nav.js?v=1" defer></script>
</head>

<body>

    <aside class="sidebar" id="siswaSidebar">
        <div class="brand">VanaraEdu</div>

        <p>Menu Utama</p>

        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="jadwal.php">📅 Jadwal Kursus</a>
        <a href="materi.php" class="active">📚 Materi Kursus</a>
        <a href="nilai.php">📊 Nilai</a>
        <a href="pembayaran.php">💳 Pembayaran</a>

        <p>Akun</p>

        <a href="profil.php">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>
    </aside>

    <main class="main-content materi-page">

        <header class="topbar">
            <div>
                <h2>Materi Kursus</h2>
                <p>Materi pembelajaran untuk siswa</p>
            </div>

            <div class="profile">
                👤 <?= e($siswa['nama_lengkap']); ?>
            </div>
        </header>

        <section class="welcome">
            <h1>Materi Belajar Saya 📚</h1>

            <p>
                Pelajari materi yang diberikan oleh tutor
                untuk membantu meningkatkan pemahamanmu.
            </p>
        </section>

        <section class="content-box">

            <div class="materi-header">
                <div>
                    <h3>Daftar Materi Pembelajaran</h3>
                    <p>Berikut adalah materi dari kursus yang kamu ikuti.</p>
                </div>

                <span class="materi-total">
                    <?= count($daftarMateri); ?> Materi
                </span>
            </div>

            <?php if (!empty($daftarMateri)): ?>

                <div class="materi-grid">

                    <?php foreach ($daftarMateri as $materi): ?>

                        <article class="materi-card">

                            <div class="materi-card-icon">
                                <?php
                                if ($materi['jenis_materi'] === 'Teks') {
                                    echo '📖';
                                } elseif ($materi['jenis_materi'] === 'File') {
                                    echo '📁';
                                } else {
                                    echo '🔗';
                                }
                                ?>
                            </div>

                            <div class="materi-card-content">

                                <span class="materi-jenis">
                                    <?= e($materi['jenis_materi']); ?>
                                </span>

                                <h3><?= e($materi['judul_materi']); ?></h3>

                                <p class="materi-kursus">
                                    <strong>Kursus:</strong>
                                    <?= e($materi['nama_kursus']); ?>
                                </p>

                                <p class="materi-tanggal">
                                    <strong>Tanggal Upload:</strong>
                                    <?= e(tanggalMateri($materi['tanggal_upload'])); ?>
                                </p>

                                <?php if (!empty($materi['deskripsi_materi'])): ?>
                                    <p class="materi-deskripsi">
                                        <?= nl2br(e($materi['deskripsi_materi'])); ?>
                                    </p>
                                <?php endif; ?>

                                <div class="materi-isi">

                                    <?php if ($materi['jenis_materi'] === 'Teks'): ?>

                                        <?php if (!empty($materi['isi_materi'])): ?>
                                            <div class="materi-teks">
                                                <?= nl2br(e($materi['isi_materi'])); ?>
                                            </div>
                                        <?php else: ?>
                                            <p class="materi-kosong">
                                                Isi materi belum tersedia.
                                            </p>
                                        <?php endif; ?>

                                    <?php elseif ($materi['jenis_materi'] === 'File'): ?>

                                        <?php $fileUrl = urlMateri($materi['file_materi'] ?? ''); ?>

                                        <?php if ($fileUrl !== ''): ?>
                                            <a
                                                href="<?= e($fileUrl); ?>"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="btn-materi"
                                            >
                                                📥 Lihat / Unduh Materi
                                            </a>
                                        <?php else: ?>
                                            <p class="materi-kosong">
                                                File materi belum tersedia.
                                            </p>
                                        <?php endif; ?>

                                    <?php elseif ($materi['jenis_materi'] === 'Link'): ?>

                                        <?php $linkUrl = urlMateri($materi['link_materi'] ?? ''); ?>

                                        <?php if (
                                            $linkUrl !== '' &&
                                            preg_match('/^https?:\/\//i', $linkUrl)
                                        ): ?>
                                            <a
                                                href="<?= e($linkUrl); ?>"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="btn-materi"
                                            >
                                                🔗 Buka Materi
                                            </a>
                                        <?php else: ?>
                                            <p class="materi-kosong">
                                                Link materi belum tersedia atau tidak valid.
                                            </p>
                                        <?php endif; ?>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="materi-empty">
                    <div class="materi-empty-icon">📚</div>

                    <h3>Belum Ada Materi</h3>

                    <p>
                        Belum ada materi pembelajaran yang tersedia
                        untuk kursus yang kamu ikuti.
                    </p>
                </div>

            <?php endif; ?>

            <div class="materi-footer">
                <a href="dashboard.php" class="btn-dashboard">
                    Kembali ke Dashboard
                </a>
            </div>

        </section>

    </main>

</body>
</html>