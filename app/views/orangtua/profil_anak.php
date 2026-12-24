
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Anak - VanaraEdu</title>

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
        <a href="profil_anak.php" class="active">👨‍👩‍👧 Profil Anak</a>
        <a href="jadwal.php">📅 Jadwal Kursus</a>
        <a href="materi.php">📚 Materi Kursus</a>
        <a href="nilai.php">📊 Nilai Anak</a>
        <a href="pembayaran.php">💳 Pembayaran</a>

        <p>Akun</p>

        <a href="profil.php">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <div>
                <h2>Profil Anak</h2>
                <p>Informasi data anak yang terdaftar di VanaraEdu</p>
            </div>

            <div class="profile">
                👤 <?= e($namaOrangtua) ?>
            </div>

        </header>

        <section class="content-box profil-anak-page">

            <h3>Daftar Anak</h3>

            <?php if (count($daftarAnak) > 0): ?>

                <div class="table-responsive">

                    <table class="data-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Lengkap</th>
                                <th>Tanggal Lahir</th>
                                <th>Nomor Telepon</th>
                                <th>Alamat</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($daftarAnak as $index => $anak): ?>

                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= e($anak['nama_lengkap']) ?></td>
                                    <td><?= e($anak['tanggal_lahir']) ?></td>
                                    <td><?= e($anak['no_telepon']) ?></td>
                                    <td><?= e($anak['alamat']) ?></td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="empty-data">
                    Belum ada data anak yang terhubung dengan akun Anda.
                </div>

            <?php endif; ?>

        </section>

    </main>

</body>

</html>