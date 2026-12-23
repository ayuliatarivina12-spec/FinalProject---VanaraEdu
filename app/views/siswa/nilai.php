<?php

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nilai Siswa - VanaraEdu</title>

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
        <a href="materi.php">📚 Materi Kursus</a>
        <a href="nilai.php" class="active">📊 Nilai</a>
        <a href="pembayaran.php">💳 Pembayaran</a>

        <p>Akun</p>

        <a href="profil.php">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>
    </aside>

    <main class="main-content nilai-page">

        <header class="topbar">
            <div>
                <h2>Nilai Saya</h2>
                <p>Informasi hasil belajar siswa</p>
            </div>

            <div class="profile">
                👤 <?= e($siswa['nama_lengkap']); ?>
            </div>
        </header>

        <section class="welcome">
            <h1>Hasil Penilaian Saya 📊</h1>

            <p>
                Pantau hasil evaluasi dan perkembangan
                pembelajaranmu melalui daftar nilai berikut.
            </p>
        </section>

        <section class="nilai-summary">

            <div class="nilai-summary-card">
                <div class="nilai-summary-icon">📝</div>

                <div>
                    <p>Jumlah Nilai</p>
                    <h2><?= $jumlahNilai; ?></h2>
                    <span>Data penilaian</span>
                </div>
            </div>

            <div class="nilai-summary-card">
                <div class="nilai-summary-icon">🏆</div>

                <div>
                    <p>Rata-rata Nilai</p>
                    <h2>
                        <?= $jumlahNilai > 0
                            ? number_format($rataRata, 2, ',', '.')
                            : '-'; ?>
                    </h2>
                    <span>Seluruh penilaian</span>
                </div>
            </div>

        </section>

        <section class="content-box">

            <div class="nilai-header">
                <div>
                    <h3>Daftar Hasil Penilaian</h3>
                    <p>Berikut adalah nilai yang diberikan oleh tutor.</p>
                </div>

                <span class="nilai-total">
                    <?= $jumlahNilai; ?> Penilaian
                </span>
            </div>

            <div class="table-responsive">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Kursus</th>
                            <th>Jenis Nilai</th>
                            <th>Nilai</th>
                            <th>Tutor</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($daftarNilai)): ?>

                            <?php foreach ($daftarNilai as $index => $dataNilai): ?>

                                <tr>
                                    <td><?= $index + 1; ?></td>

                                    <td>
                                        <strong>
                                            <?= e($dataNilai['nama_kursus']); ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <span class="jenis-nilai">
                                            <?= e($dataNilai['jenis_nilai']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="nilai-angka">
                                            <?= number_format((float) $dataNilai['nilai'], 2, ',', '.'); ?>
                                        </span>
                                    </td>

                                    <td><?= e($dataNilai['nama_tutor']); ?></td>

                                    <td>
                                        <?php
                                        $timestamp = !empty($dataNilai['tanggal_nilai'])
                                            ? strtotime($dataNilai['tanggal_nilai'])
                                            : false;

                                        echo $timestamp !== false
                                            ? date('d-m-Y', $timestamp)
                                            : '-';
                                        ?>
                                    </td>

                                    <td>
                                        <?= !empty($dataNilai['keterangan'])
                                            ? e($dataNilai['keterangan'])
                                            : '-'; ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7">
                                    <div class="nilai-empty">
                                        <div class="nilai-empty-icon">📊</div>
                                        <h3>Belum Ada Nilai</h3>
                                        <p>
                                            Belum ada nilai yang diberikan
                                            oleh tutor untuk akun kamu.
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <div class="nilai-footer">
                <a href="dashboard.php" class="btn-dashboard">
                    Kembali ke Dashboard
                </a>
            </div>

        </section>

    </main>

</body>
</html>