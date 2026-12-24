
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Orang Tua - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=9">
    <link rel="stylesheet" href="/vanaraedu/public/css/orangtua.css?v=14">
    <link rel="stylesheet" href="/vanaraedu/public/css/responsive-nav.css?v=1">
    <script src="/vanaraedu/public/js/responsive-nav.js?v=1" defer></script>
</head>

<body>

    <aside class="sidebar">

        <div class="brand">VanaraEdu</div>

        <p>Menu Utama</p>

        <a href="dashboard.php" class="active">🏠 Dashboard</a>
        <a href="profil_anak.php">👨‍👩‍👧 Profil Anak</a>
        <a href="perkembangan_anak.php">📈 Perkembangan Anak</a>
        <a href="jadwal.php">📅 Jadwal Kursus</a>
        <a href="materi.php">📚 Materi Kursus</a>
        <a href="nilai.php">📊 Nilai</a>
        <a href="pembayaran.php">💳 Pembayaran</a>
        <a href="absensi.php">📝 Absensi</a>

        <p>Akun</p>

        <a href="profil.php">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>

    </aside>

    <main class="main-content dashboard-orangtua-page">

        <header class="topbar">

            <div>
                <h2>Dashboard Orang Tua</h2>
                <p>Selamat datang di Sistem Informasi Kursus VanaraEdu</p>
            </div>

            <div class="profile">
                👤 <?= e($profil['nama_lengkap'] ?? '-') ?>
            </div>

        </header>

        <section class="welcome dashboard-orangtua-welcome">

            <h2>Halo, <?= e($profil['nama_lengkap'] ?? '-') ?>!</h2>

            <p>
                Selamat datang di dashboard orang tua.
                Pantau perkembangan belajar, nilai, pembayaran,
                dan kehadiran anak Anda melalui VanaraEdu.
            </p>

        </section>

        <section class="card-container dashboard-orangtua-card-container">

            <div class="dashboard-card dashboard-orangtua-card">
                <div class="card-icon">👨‍👩‍👧</div>
                <h3>Profil Anak</h3>
                <p>Lihat informasi dan identitas anak yang terdaftar.</p>
                <h2><?= (int) ($totalAnak ?? 0) ?> Anak</h2>
                <a href="profil_anak.php">Lihat Profil</a>
            </div>

            <div class="dashboard-card dashboard-orangtua-card">
                <div class="card-icon">📈</div>
                <h3>Perkembangan Anak</h3>
                <p>Pantau perkembangan dan aktivitas pembelajaran anak.</p>
                <a href="perkembangan_anak.php">Lihat Perkembangan</a>
            </div>

            <div class="dashboard-card dashboard-orangtua-card">
                <div class="card-icon">📊</div>
                <h3>Nilai</h3>
                <p>Lihat hasil tugas, kuis, UTS, UAS, dan praktik anak.</p>
                <a href="nilai.php">Lihat Nilai</a>
            </div>

            <div class="dashboard-card dashboard-orangtua-card">
                <div class="card-icon">💳</div>
                <h3>Pembayaran</h3>
                <p>Pantau riwayat dan status pembayaran kursus anak.</p>
                <a href="pembayaran.php">Lihat Pembayaran</a>
            </div>

            <div class="dashboard-card dashboard-orangtua-card">
                <div class="card-icon">📝</div>
                <h3>Absensi</h3>
                <p>Lihat riwayat kehadiran anak selama mengikuti kursus.</p>
                <a href="absensi.php">Lihat Absensi</a>
            </div>

        </section>

        <!-- RINGKASAN NILAI ANAK -->
        <section class="dashboard-orangtua-nilai">

            <h2>📊 Ringkasan Nilai Anak</h2>

            <p class="deskripsi">
                Berikut adalah hasil penilaian terbaru anak Anda.
            </p>

            <?php if (!empty($daftarNilai)): ?>

                <div class="nilai-table-wrapper">

                    <table class="nilai-dashboard-table">

                        <thead>
                            <tr>
                                <th>Nama Anak</th>
                                <th>Kursus</th>
                                <th>Jenis Nilai</th>
                                <th>Nilai</th>
                                <th>Tanggal</th>
                                <th>Tutor</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach (array_slice($daftarNilai, 0, 5) as $nilai): ?>

                                <tr>

                                    <td>
                                        <?= e($nilai['nama_anak'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= e($nilai['nama_kursus'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= e($nilai['jenis_nilai'] ?? '-') ?>
                                    </td>

                                    <td class="nilai-angka">
                                        <?= e($nilai['nilai'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?php
                                        $tanggal = $nilai['tanggal_nilai'] ?? '';

                                        echo !empty($tanggal)
                                            ? e(date('d-m-Y', strtotime($tanggal)))
                                            : '-';
                                        ?>
                                    </td>

                                    <td>
                                        <?= e($nilai['nama_tutor'] ?? '-') ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="nilai-dashboard-empty">
                    <p>Belum ada nilai yang diberikan oleh tutor untuk anak Anda.</p>
                </div>

            <?php endif; ?>

            <div class="nilai-dashboard-footer">
                <a href="nilai.php">Lihat Semua Nilai →</a>
            </div>

        </section>

    </main>

</body>
</html>