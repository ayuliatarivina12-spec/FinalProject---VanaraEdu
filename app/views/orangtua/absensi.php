
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Anak - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=8">
    <link rel="stylesheet" href="/vanaraedu/public/css/orangtua.css?v=17">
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
        <a href="materi.php">📚 Materi Kursus</a>
        <a href="nilai.php">📊 Nilai Anak</a>
        <a href="pembayaran.php">💳 Pembayaran</a>
        <a href="absensi.php" class="active">📝 Absensi</a>

        <p>Akun</p>

        <a href="profil.php">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>

    </aside>

    <main class="main-content absensi-orangtua-page">

        <header class="topbar">
            <div>
                <h2>Absensi Anak</h2>
                <p>Pantau riwayat kehadiran anak selama mengikuti kursus</p>
            </div>

            <div class="profile">
                👤 <?= e($profil['nama_lengkap']) ?>
            </div>
        </header>

        <section class="welcome">
            <h2>Informasi Kehadiran Anak</h2>
            <p>
                Pantau kehadiran anak dalam setiap kegiatan pembelajaran
                dan lihat rekapitulasi absensi selama mengikuti kursus.
            </p>
        </section>

        <section class="card-container absensi-summary">

            <div class="dashboard-card">
                <div class="card-icon">📋</div>
                <h3>Total Absensi</h3>
                <h2><?= $totalAbsensi ?></h2>
                <p>Seluruh catatan kehadiran</p>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">✅</div>
                <h3>Hadir</h3>
                <h2><?= $totalHadir ?></h2>
                <p>Jumlah kehadiran anak</p>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">📝</div>
                <h3>Izin dan Sakit</h3>
                <h2><?= $totalIzin + $totalSakit ?></h2>
                <p>Jumlah izin dan sakit</p>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">📊</div>
                <h3>Persentase Hadir</h3>
                <h2><?= $persentaseHadir ?>%</h2>
                <p>Dari seluruh catatan absensi</p>
            </div>

        </section>

        <section class="content-box absensi-content-box">

            <div class="absensi-section-header">
                <div>
                    <h3>Riwayat Absensi Anak</h3>
                    <p>Daftar kehadiran anak dalam setiap jadwal kursus.</p>
                </div>
            </div>

            <?php if (!empty($daftarAbsensi)): ?>

                <div class="table-responsive">

                    <table class="data-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Anak</th>
                                <th>Kursus</th>
                                <th>Tanggal Jadwal</th>
                                <th>Waktu Absensi</th>
                                <th>Status Kehadiran</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($daftarAbsensi as $index => $absensi): ?>

                                <tr>
                                    <td><?= $index + 1 ?></td>

                                    <td>
                                        <?= e($absensi['nama_anak']) ?>
                                    </td>

                                    <td>
                                        <?= e($absensi['nama_kursus']) ?>
                                    </td>

                                    <td>
                                        <?= tanggalIndonesia($absensi['tanggal']) ?>
                                    </td>

                                    <td>
                                        <?= e($absensi['waktu_absen']) ?>
                                    </td>

                                    <td>
                                        <span class="status-absensi <?= e(statusAbsensiClass($absensi['status_kehadiran'])) ?>">
                                            <?= e($absensi['status_kehadiran']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= e($absensi['keterangan']) ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="empty-data absensi-empty">

                    <div class="absensi-empty-icon">📝</div>

                    <h3>Belum Ada Riwayat Absensi</h3>

                    <p>
                        Belum terdapat catatan kehadiran untuk anak Anda.
                        Informasi absensi akan muncul setelah tutor
                        melakukan pencatatan kehadiran.
                    </p>

                </div>

            <?php endif; ?>

        </section>

    </main>

</body>

</html>