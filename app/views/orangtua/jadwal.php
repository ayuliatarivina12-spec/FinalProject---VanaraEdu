
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Kursus - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=8">
    <link rel="stylesheet" href="/vanaraedu/public/css/orangtua.css?v=16">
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
        <a href="jadwal.php" class="active">📅 Jadwal Kursus</a>
        <a href="materi.php">📚 Materi Kursus</a>
        <a href="nilai.php">📊 Nilai Anak</a>
        <a href="pembayaran.php">💳 Pembayaran</a>
        <a href="absensi.php">📝 Absensi</a>

        <p>Akun</p>

        <a href="profil.php">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>

    </aside>

    <main class="main-content jadwal-orangtua-page">

        <header class="topbar">
            <div>
                <h2>Jadwal Kursus Anak</h2>
                <p>Pantau jadwal belajar dan kegiatan kursus anak Anda</p>
            </div>

            <div class="profile">
                👤 <?= e($profil['nama_lengkap']) ?>
            </div>
        </header>

        <section class="welcome">
            <h2>Jadwal Belajar Anak</h2>
            <p>
                Lihat informasi jadwal kursus, kelas, tutor, dan waktu
                pembelajaran anak selama mengikuti program kursus.
            </p>
        </section>

        <section class="card-container jadwal-summary">

            <div class="dashboard-card">
                <div class="card-icon">👨‍👩‍👧</div>
                <h3>Total Anak</h3>
                <h2><?= $totalAnak ?></h2>
                <p>Anak yang terhubung dengan akun Anda</p>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">📅</div>
                <h3>Total Jadwal</h3>
                <h2><?= $totalJadwal ?></h2>
                <p>Jadwal kursus yang tercatat</p>
            </div>

        </section>

        <section class="content-box jadwal-content-box">

            <div class="jadwal-section-header">
                <div>
                    <h3>Daftar Jadwal Kursus</h3>
                    <p>Informasi lengkap kegiatan pembelajaran anak.</p>
                </div>
            </div>

            <?php if (!empty($daftarJadwal)): ?>

                <div class="table-responsive">
                    <table class="data-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Anak</th>
                                <th>Kursus</th>
                                <th>Kelas</th>
                                <th>Tutor</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($daftarJadwal as $index => $jadwal): ?>

                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= e($jadwal['nama_siswa']) ?></td>
                                    <td><?= e($jadwal['nama_kursus']) ?></td>
                                    <td><?= e($jadwal['nama_kelas']) ?></td>
                                    <td><?= e($jadwal['nama_tutor']) ?></td>
                                    <td>
                                        <?= !empty($jadwal['tanggal'])
                                            ? date('d-m-Y', strtotime($jadwal['tanggal']))
                                            : '-' ?>
                                    </td>
                                    <td>
                                        <?= e(substr($jadwal['jam_mulai'] ?? '-', 0, 5)) ?>
                                        -
                                        <?= e(substr($jadwal['jam_selesai'] ?? '-', 0, 5)) ?>
                                    </td>
                                    <td>
                                        <span class="jadwal-status">
                                            <?= e($jadwal['status']) ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>

            <?php else: ?>

                <div class="empty-data jadwal-empty">
                    <div class="jadwal-empty-icon">📅</div>
                    <h3>Belum Ada Jadwal Kursus</h3>
                    <p>
                        Jadwal kursus anak Anda belum tersedia.
                        Jadwal akan ditampilkan setelah pendaftaran kursus
                        berstatus Aktif atau Selesai dan jadwal dibuat.
                    </p>
                </div>

            <?php endif; ?>

        </section>

    </main>

</body>
</html>