
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nilai Anak - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=8">
    <link rel="stylesheet" href="/vanaraedu/public/css/orangtua.css?v=21">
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
        <a href="nilai.php" class="active">📊 Nilai Anak</a>
        <a href="pembayaran.php">💳 Pembayaran</a>
        <a href="absensi.php">📝 Absensi</a>

        <p>Akun</p>

        <a href="profil.php">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>

    </aside>

    <main class="main-content nilai-orangtua-page">

        <header class="topbar">
            <div>
                <h2>Nilai Anak</h2>
                <p>Pantau hasil dan pencapaian belajar anak</p>
            </div>

            <div class="profile">
                👤 <?= e($profil['nama_lengkap']) ?>
            </div>
        </header>

        <section class="welcome">
            <h2>Rekapitulasi Nilai Anak</h2>
            <p>
                Lihat hasil penilaian yang diberikan tutor untuk memantau
                pencapaian belajar anak selama mengikuti kursus.
            </p>
        </section>

        <section class="card-container nilai-summary">

            <div class="dashboard-card">
                <div class="card-icon">📊</div>
                <h3>Total Penilaian</h3>
                <h2><?= $totalNilai ?></h2>
                <p>Jumlah nilai yang sudah tercatat</p>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">⭐</div>
                <h3>Rata-rata Nilai</h3>
                <h2>
                    <?= $totalNilai > 0
                        ? number_format($rataRata, 2, ',', '.')
                        : '-' ?>
                </h2>
                <p>Rata-rata seluruh penilaian anak</p>
            </div>

        </section>

        <section class="content-box nilai-content-box">

            <div class="nilai-section-header">
                <div>
                    <h3>Riwayat Nilai Anak</h3>
                    <p>Daftar hasil penilaian dari setiap kursus.</p>
                </div>
            </div>

            <?php if (!empty($daftarNilai)): ?>

                <div class="table-responsive">

                    <table class="data-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Anak</th>
                                <th>Kursus</th>
                                <th>Jenis Nilai</th>
                                <th>Nilai</th>
                                <th>Tutor</th>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($daftarNilai as $index => $nilai): ?>

                                <tr>
                                    <td><?= $index + 1 ?></td>

                                    <td>
                                        <?= e($nilai['nama_anak']) ?>
                                    </td>

                                    <td>
                                        <?= e($nilai['nama_kursus']) ?>
                                    </td>

                                    <td>
                                        <?= e($nilai['jenis_nilai']) ?>
                                    </td>

                                    <td>
                                        <span class="nilai-badge">
                                            <?= e($nilai['nilai']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= e($nilai['nama_tutor']) ?>
                                    </td>

                                    <td>
                                        <?= !empty($nilai['tanggal_nilai'])
                                            ? date(
                                                'd-m-Y',
                                                strtotime($nilai['tanggal_nilai'])
                                            )
                                            : '-' ?>
                                    </td>

                                    <td>
                                        <?= e($nilai['keterangan']) ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="empty-data nilai-empty">

                    <div class="nilai-empty-icon">📚</div>

                    <h3>Belum Ada Data Nilai</h3>

                    <p>
                        Nilai anak Anda belum tersedia. Hasil penilaian akan
                        muncul setelah tutor memberikan nilai.
                    </p>

                </div>

            <?php endif; ?>

        </section>

    </main>

</body>

</html>