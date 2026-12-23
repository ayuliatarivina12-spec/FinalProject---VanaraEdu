
<?php

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('tanggalAbsensi')) {
    function tanggalAbsensi($tanggal)
    {
        if (empty($tanggal)) {
            return '-';
        }

        $timestamp = strtotime($tanggal);

        return $timestamp !== false
            ? date('d-m-Y', $timestamp)
            : '-';
    }
}

if (!function_exists('statusAbsensi')) {
    function statusAbsensi($status)
    {
        $status = strtolower(trim((string) $status));

        $daftarStatus = [
            'hadir' => 'hadir',
            'izin' => 'izin',
            'sakit' => 'sakit',
            'alfa' => 'alfa'
        ];

        return $daftarStatus[$status] ?? 'lainnya';
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Absensi - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=7">
    <link rel="stylesheet" href="/vanaraedu/public/css/siswa.css?v=5">
    <link rel="stylesheet" href="/vanaraedu/public/css/responsive-nav.css?v=1">
    <script src="/vanaraedu/public/js/responsive-nav.js?v=1" defer></script>
</head>

<body>

    <aside class="sidebar" id="siswaSidebar">

        <div class="brand">VanaraEdu</div>

        <p>Menu Utama</p>

        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="jadwal.php">📅 Jadwal Kursus</a>
        <a href="absensi.php" class="active">📋 Riwayat Absensi</a>
        <a href="materi.php">📚 Materi Kursus</a>
        <a href="nilai.php">📊 Nilai</a>
        <a href="pembayaran.php">💳 Pembayaran</a>

        <p>Akun</p>

        <a href="profil.php">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>

    </aside>

    <main class="main-content absensi-page">

        <header class="topbar">

            <div>
                <h2>Riwayat Absensi</h2>
                <p>Informasi kehadiran pembelajaran kamu</p>
            </div>

            <div class="profile">
                👤 <?= e($siswa['nama_lengkap'] ?? 'Siswa'); ?>
            </div>

        </header>

        <section class="welcome">

            <h1>Riwayat Kehadiran Saya 📋</h1>

            <p>
                Lihat seluruh riwayat kehadiran selama mengikuti
                kegiatan pembelajaran di VanaraEdu.
            </p>

        </section>

        <section class="content-box">

            <div class="jadwal-header">

                <div>
                    <h3>Daftar Kehadiran</h3>
                    <p>
                        Berikut merupakan riwayat absensi
                        dari kursus yang kamu ikuti.
                    </p>
                </div>

                <span class="jadwal-total">
                    <?= count($riwayatAbsensi); ?> Data Absensi
                </span>

            </div>

            <div class="table-responsive">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Kursus</th>
                            <th>Kelas</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Tutor</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($riwayatAbsensi)): ?>

                            <?php foreach ($riwayatAbsensi as $index => $absensi): ?>

                                <tr>

                                    <td><?= $index + 1; ?></td>

                                    <td>
                                        <strong><?= e($absensi['nama_kursus'] ?? '-'); ?></strong>
                                    </td>

                                    <td><?= e($absensi['nama_kelas'] ?? '-'); ?></td>

                                    <td>
                                        <?= tanggalAbsensi($absensi['tanggal'] ?? null); ?>
                                    </td>

                                    <td>
                                        <?= e(substr((string) ($absensi['jam_mulai'] ?? ''), 0, 5)); ?>
                                        -
                                        <?= e(substr((string) ($absensi['jam_selesai'] ?? ''), 0, 5)); ?>
                                    </td>

                                    <td><?= e($absensi['nama_tutor'] ?? '-'); ?></td>

                                    <td>
                                        <span class="status-absensi status-<?= e(statusAbsensi($absensi['status_kehadiran'] ?? '')); ?>">
                                            <?= e($absensi['status_kehadiran'] ?? '-'); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= e($absensi['keterangan'] ?? '-') ?: '-'; ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="8">

                                    <div class="empty-data">
                                        <div class="empty-icon">📋</div>

                                        <h3>Belum Ada Riwayat Absensi</h3>

                                        <p>
                                            Riwayat kehadiran kamu akan muncul
                                            setelah tutor mengisi absensi.
                                        </p>
                                    </div>

                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <div class="jadwal-footer">

                <a href="dashboard.php" class="btn-dashboard">
                    Kembali ke Dashboard
                </a>

            </div>

        </section>

    </main>

</body>
</html>