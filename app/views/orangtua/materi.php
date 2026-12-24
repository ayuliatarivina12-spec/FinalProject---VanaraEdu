
<?php

function e($value)
{
    return htmlspecialchars(
        (string) ($value ?? '-'),
        ENT_QUOTES,
        'UTF-8'
    );
}

function urlMateri($url)
{
    $url = trim((string) $url);

    if (preg_match('/^https?:\/\/[^\s]+$/i', $url)) {
        return $url;
    }

    if (
        preg_match(
            '/^uploads\/(?:[a-zA-Z0-9_-]+\/)*[a-zA-Z0-9_-]+\.[a-zA-Z0-9]+$/',
            $url
        )
    ) {
        return '/vanaraedu/' . $url;
    }

    return '';
}

function tanggalMateri($tanggal)
{
    if (empty($tanggal) || $tanggal === '0000-00-00') {
        return '-';
    }

    $timestamp = strtotime($tanggal);

    return $timestamp ? date('d-m-Y', $timestamp) : '-';
}

function kelasJenisMateri($jenis)
{
    switch ($jenis) {
        case 'File':
            return 'materi-jenis-file';

        case 'Link':
            return 'materi-jenis-link';

        case 'Teks':
            return 'materi-jenis-teks';

        default:
            return 'materi-jenis-lain';
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Materi Kursus Anak - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=8">
    <link rel="stylesheet" href="/vanaraedu/public/css/orangtua.css?v=18">
    <link rel="stylesheet" href="/vanaraedu/public/css/responsive-nav.css?v=1">
    <script src="/vanaraedu/public/js/responsive-nav.js?v=1" defer></script>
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

                <div class="table-responsive">

                    <table class="data-table materi-data-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Anak</th>
                                <th>Nama Kursus</th>
                                <th>Jenis Materi</th>
                                <th>Tanggal Upload</th>
                                <th>Deskripsi</th>
                                <th>Isi / Akses Materi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($materiAnak as $index => $materi): ?>

                                <tr>

                                    <td><?= $index + 1 ?></td>

                                    <td>
                                        <strong>
                                            <?= e($materi['nama_anak'] ?? '-') ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= e($materi['nama_kursus'] ?? 'Kursus') ?>
                                    </td>

                                    <td>
                                        <span class="materi-jenis <?= e(kelasJenisMateri($materi['jenis_materi'] ?? '')) ?>">
                                            <?= e($materi['jenis_materi'] ?? '-') ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= e(tanggalMateri($materi['tanggal_upload'] ?? '')) ?>
                                    </td>

                                    <td>
                                        <div class="materi-deskripsi-table">
                                            <?= nl2br(e($materi['deskripsi_materi'] ?? '-')) ?>
                                        </div>
                                    </td>

                                    <td>

                                        <?php if (($materi['jenis_materi'] ?? '') === 'Teks'): ?>

                                            <details class="materi-detail">
                                                <summary>📖 Lihat Isi Materi</summary>

                                                <div class="materi-detail-content">
                                                    <?= nl2br(e($materi['isi_materi'] ?? 'Belum ada isi materi.')) ?>
                                                </div>
                                            </details>

                                        <?php elseif (($materi['jenis_materi'] ?? '') === 'File'): ?>

                                            <?php $url = urlMateri($materi['file_materi'] ?? ''); ?>

                                            <?php if ($url !== ''): ?>

                                                <a
                                                    href="<?= e($url) ?>"
                                                    class="materi-action-button"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                >
                                                    📥 Lihat / Unduh
                                                </a>

                                            <?php else: ?>

                                                <span class="materi-tidak-tersedia">
                                                    File belum tersedia
                                                </span>

                                            <?php endif; ?>

                                        <?php elseif (($materi['jenis_materi'] ?? '') === 'Link'): ?>

                                            <?php $url = urlMateri($materi['link_materi'] ?? ''); ?>

                                            <?php if ($url !== ''): ?>

                                                <a
                                                    href="<?= e($url) ?>"
                                                    class="materi-action-button"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                >
                                                    🔗 Buka Materi
                                                </a>

                                            <?php else: ?>

                                                <span class="materi-tidak-tersedia">
                                                    Link belum tersedia
                                                </span>

                                            <?php endif; ?>

                                        <?php else: ?>

                                            <span class="materi-tidak-tersedia">
                                                Tidak ada akses materi
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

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