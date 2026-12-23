
<?php

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('tanggalDashboard')) {
    function tanggalDashboard($tanggal)
    {
        if (empty($tanggal)) {
            return '-';
        }

        $timestamp = strtotime($tanggal);

        return $timestamp === false
            ? '-'
            : date('d/m/Y', $timestamp);
    }
}

if (!function_exists('statusAbsensiDashboard')) {
    function statusAbsensiDashboard($status)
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

    <title>Dashboard Siswa - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=6">
    <link rel="stylesheet" href="/vanaraedu/public/css/siswa.css?v=3">
    <link rel="stylesheet" href="/vanaraedu/public/css/responsive-nav.css?v=1">
    <script src="/vanaraedu/public/js/responsive-nav.js?v=1" defer></script>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar siswa-sidebar" id="siswaSidebar">

        <div class="siswa-sidebar-header">
            <div class="brand">VanaraEdu</div>

            <button type="button"
                    class="siswa-menu-close"
                    id="siswaMenuClose"
                    aria-label="Tutup menu">
                &times;
            </button>
        </div>

        <nav class="siswa-nav">

            <p>Menu Utama</p>

            <a href="dashboard.php" class="active">
                🏠 Dashboard
            </a>

            <a href="pendaftaran.php">
                📝 Pendaftaran Kursus
            </a>

            <a href="jadwal.php">
                📅 Jadwal Kursus
            </a>

            <a href="materi.php">
                📚 Materi Kursus
            </a>

            <a href="absensi.php">
                📋 Riwayat Absensi
            </a>

            <a href="nilai.php">
                📊 Nilai
            </a>

            <a href="pembayaran.php">
                💳 Pembayaran
            </a>

            <p>Akun</p>

            <a href="profil.php">
                👤 Profil Saya
            </a>

            <a href="/vanaraedu/logout.php">
                🚪 Logout
            </a>

        </nav>

    </aside>

    <!-- LAPISAN GELAP DI BELAKANG SIDEBAR -->
    <div class="siswa-menu-overlay" id="siswaMenuOverlay"></div>

    <!-- KONTEN UTAMA -->
    <main class="main-content siswa-dashboard">

        <header class="topbar">

            <div class="siswa-topbar-left">

                <button type="button"
                        class="siswa-menu-toggle"
                        id="siswaMenuToggle"
                        aria-label="Buka menu"
                        aria-expanded="false">
                    ☰
                </button>

                <div>
                    <h2>Dashboard Siswa</h2>
                    <p>Selamat datang di VanaraEdu</p>
                </div>

            </div>

            <div class="profile">
                👤 <?= e($namaSiswa) ?>
            </div>

        </header>

        <!-- WELCOME -->
        <section class="welcome">

            <h1>Halo, <?= e($namaSiswa) ?>! 👋</h1>

            <p>
                Selamat datang kembali di VanaraEdu.
                Semangat belajar dan tingkatkan prestasimu!
            </p>

        </section>

        <!-- RINGKASAN DASHBOARD -->
        <section class="siswa-summary-grid">

            <div class="siswa-summary-card">
                <div class="siswa-summary-icon">📚</div>
                <div>
                    <p>Kursus Aktif</p>
                    <h3><?= $jumlahKursus ?></h3>
                    <span>Kursus yang sedang diikuti</span>
                </div>
            </div>

            <div class="siswa-summary-card">
                <div class="siswa-summary-icon">📅</div>
                <div>
                    <p>Jadwal Mendatang</p>
                    <h3><?= $jumlahJadwal ?></h3>
                    <span>Pertemuan terjadwal</span>
                </div>
            </div>

            <div class="siswa-summary-card">
                <div class="siswa-summary-icon">📖</div>
                <div>
                    <p>Total Materi</p>
                    <h3><?= $jumlahMateri ?></h3>
                    <span>Materi pembelajaran</span>
                </div>
            </div>

            <div class="siswa-summary-card">
                <div class="siswa-summary-icon">⭐</div>
                <div>
                    <p>Rata-rata Nilai</p>
                    <h3><?= number_format($rataNilai, 1, ',', '.') ?></h3>
                    <span>Hasil penilaian</span>
                </div>
            </div>

            <div class="siswa-summary-card">
                <div class="siswa-summary-icon">✅</div>
                <div>
                    <p>Total Kehadiran</p>
                    <h3><?= $totalHadir ?></h3>
                    <span>Pertemuan dengan status hadir</span>
                </div>
            </div>

            <div class="siswa-summary-card">
                <div class="siswa-summary-icon">💳</div>
                <div>
                    <p>Pembayaran Pending</p>
                    <h3><?= $pembayaranPending ?></h3>
                    <span>Transaksi menunggu pembayaran</span>
                </div>
            </div>

        </section>

        <!-- JADWAL TERDEKAT -->
        <section class="content-box siswa-dashboard-box">

            <div class="siswa-section-header">
                <div>
                    <h3>📅 Jadwal Terdekat</h3>
                    <p>Jadwal pembelajaran yang akan datang.</p>
                </div>

                <a href="jadwal.php" class="btn-dashboard">
                    Lihat Semua
                </a>
            </div>

            <?php if (!empty($jadwalTerdekat)): ?>

                <div class="siswa-dashboard-list">

                    <?php foreach ($jadwalTerdekat as $jadwal): ?>

                        <div class="siswa-dashboard-item">

                            <div class="siswa-item-icon">📚</div>

                            <div class="siswa-item-info">
                                <h4>
                                    <?= e($jadwal['nama_kursus'] ?? '-') ?>
                                </h4>

                                <p>
                                    Kelas:
                                    <?= e($jadwal['nama_kelas'] ?? '-') ?>
                                </p>

                                <span>
                                    <?= e(tanggalDashboard($jadwal['tanggal'] ?? null)) ?>
                                    ·
                                    <?= e($jadwal['jam_mulai'] ?? '-') ?>
                                    -
                                    <?= e($jadwal['jam_selesai'] ?? '-') ?>
                                </span>
                            </div>

                            <span class="siswa-item-status">
                                Terjadwal
                            </span>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="siswa-dashboard-empty">
                    <div>📅</div>
                    <h4>Belum Ada Jadwal</h4>
                    <p>
                        Belum ada jadwal pembelajaran mendatang untuk saat ini.
                    </p>
                </div>

            <?php endif; ?>

        </section>

        <!-- RIWAYAT ABSENSI -->
        <section class="content-box siswa-dashboard-box">

            <div class="siswa-section-header">
                <div>
                    <h3>📋 Riwayat Absensi Terbaru</h3>
                    <p>Ringkasan kehadiran pembelajaranmu.</p>
                </div>

                <a href="absensi.php" class="btn-dashboard">
                    Lihat Semua
                </a>
            </div>

            <?php if (!empty($riwayatAbsensi)): ?>

                <div class="siswa-dashboard-list">

                    <?php foreach (array_slice($riwayatAbsensi, 0, 5) as $absensi): ?>

                        <?php
                        $status = $absensi['status_kehadiran'] ?? '-';
                        $classStatus = statusAbsensiDashboard($status);
                        ?>

                        <div class="siswa-dashboard-item">

                            <div class="siswa-item-icon">📝</div>

                            <div class="siswa-item-info">

                                <h4>
                                    <?= e($absensi['nama_kursus'] ?? '-') ?>
                                </h4>

                                <p>
                                    Kelas:
                                    <?= e($absensi['nama_kelas'] ?? '-') ?>
                                </p>

                                <span>
                                    <?= e(tanggalDashboard($absensi['tanggal'] ?? null)) ?>
                                    · Tutor:
                                    <?= e($absensi['nama_tutor'] ?? '-') ?>
                                </span>

                            </div>

                            <span class="siswa-absensi-status <?= e($classStatus) ?>">
                                <?= e($status) ?>
                            </span>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="siswa-dashboard-empty">
                    <div>📋</div>
                    <h4>Belum Ada Riwayat Absensi</h4>
                    <p>
                        Riwayat kehadiranmu akan muncul setelah tutor mencatat absensi.
                    </p>
                </div>

            <?php endif; ?>

        </section>

        <!-- MENU PEMBELAJARAN -->
        <section class="siswa-menu-section">

            <div class="siswa-section-title">
                <h3>Menu Pembelajaran</h3>
                <p>Akses fitur pembelajaran melalui menu berikut.</p>
            </div>

            <div class="card-container">

                <div class="dashboard-card">
                    <div class="icon">📝</div>
                    <h3>Pendaftaran Kursus</h3>
                    <p>Temukan kursus yang tersedia dan daftarkan dirimu.</p>
                    <a href="pendaftaran.php" class="btn-dashboard">
                        Daftar Kursus
                    </a>
                </div>

                <div class="dashboard-card">
                    <div class="icon">📅</div>
                    <h3>Jadwal Kursus</h3>
                    <p>Lihat jadwal kursus dan waktu pembelajaran.</p>
                    <a href="jadwal.php" class="btn-dashboard">
                        Lihat Jadwal
                    </a>
                </div>

                <div class="dashboard-card">
                    <div class="icon">📋</div>
                    <h3>Riwayat Absensi</h3>
                    <p>Periksa riwayat kehadiran setiap pertemuan.</p>
                    <a href="absensi.php" class="btn-dashboard">
                        Lihat Absensi
                    </a>
                </div>

                <div class="dashboard-card">
                    <div class="icon">📚</div>
                    <h3>Materi Kursus</h3>
                    <p>Akses materi pembelajaran dari tutor.</p>
                    <a href="materi.php" class="btn-dashboard">
                        Lihat Materi
                    </a>
                </div>

                <div class="dashboard-card">
                    <div class="icon">📊</div>
                    <h3>Nilai</h3>
                    <p>Lihat hasil evaluasi dan nilai pembelajaranmu.</p>
                    <a href="nilai.php" class="btn-dashboard">
                        Lihat Nilai
                    </a>
                </div>

                <div class="dashboard-card">
                    <div class="icon">💳</div>
                    <h3>Pembayaran</h3>
                    <p>Periksa tagihan dan status pembayaran kursus.</p>
                    <a href="pembayaran.php" class="btn-dashboard">
                        Lihat Pembayaran
                    </a>
                </div>

            </div>

        </section>

    </main>

</body>
</html>