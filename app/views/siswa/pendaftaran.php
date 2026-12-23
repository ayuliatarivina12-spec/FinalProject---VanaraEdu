
<?php

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('rupiah')) {
    function rupiah($angka)
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (!function_exists('tanggalPendaftaran')) {
    function tanggalPendaftaran($tanggal)
    {
        if (empty($tanggal)) {
            return '-';
        }

        $timestamp = strtotime($tanggal);

        return $timestamp ? date('d-m-Y', $timestamp) : '-';
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Kursus - VanaraEdu</title>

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
        <a href="pendaftaran.php" class="active">📝 Pendaftaran Kursus</a>
        <a href="jadwal.php">📅 Jadwal Kursus</a>
        <a href="materi.php">📚 Materi Kursus</a>
        <a href="nilai.php">📊 Nilai</a>
        <a href="pembayaran.php">💳 Pembayaran</a>

        <p>Akun</p>

        <a href="profil.php">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>
    </aside>

    <main class="main-content pendaftaran-page">

        <header class="topbar">
            <div>
                <h2>Pendaftaran Kursus</h2>
                <p>Pilih kursus yang ingin kamu ikuti</p>
            </div>

            <div class="profile">
                👤 <?= e($namaSiswa); ?>
            </div>
        </header>

        <section class="welcome">
            <h1>Temukan Kursus Favoritmu 📚</h1>

            <p>
                Pilih kursus yang sesuai dengan minat dan kebutuhan belajarmu.
                Daftarkan dirimu dan mulai perjalanan belajarmu bersama VanaraEdu.
            </p>
        </section>

        <?php if (!empty($flashMessage)): ?>
            <div class="pendaftaran-alert <?= e($flashMessage['type'] ?? 'error'); ?>">
                <?= e($flashMessage['message'] ?? ''); ?>
            </div>
        <?php endif; ?>

        <section class="content-box">

            <div class="pendaftaran-header">
                <div>
                    <h3>Kursus Tersedia</h3>
                    <p>Pilih salah satu kursus untuk melakukan pendaftaran.</p>
                </div>

                <span class="pendaftaran-total">
                    <?= count($daftarKursus); ?> Kursus
                </span>
            </div>

            <?php if (!empty($daftarKursus)): ?>

                <div class="pendaftaran-grid">

                    <?php foreach ($daftarKursus as $kursus): ?>

                        <?php
                        $sudahTerdaftar = false;

                        foreach ($riwayatPendaftaran as $riwayat) {
                            if (
                                (int) ($riwayat['id_kursus'] ?? 0) ===
                                    (int) ($kursus['id_kursus'] ?? 0) &&
                                in_array(
                                    $riwayat['status_pendaftaran'] ?? '',
                                    ['Pending', 'Aktif'],
                                    true
                                )
                            ) {
                                $sudahTerdaftar = true;
                                break;
                            }
                        }
                        ?>

                        <article class="pendaftaran-card">

                            <div class="pendaftaran-icon">🎓</div>

                            <div class="pendaftaran-card-content">

                                <h3><?= e($kursus['nama_kursus'] ?? ''); ?></h3>

                                <p class="pendaftaran-deskripsi">
                                    <?= e(
                                        !empty($kursus['deskripsi'])
                                            ? $kursus['deskripsi']
                                            : 'Belum ada deskripsi kursus.'
                                    ); ?>
                                </p>

                                <div class="pendaftaran-harga">
                                    <?= rupiah($kursus['harga'] ?? 0); ?>
                                </div>

                                <?php if ($sudahTerdaftar): ?>

                                    <button class="btn-daftar-disabled" disabled>
                                        Sudah Terdaftar
                                    </button>

                                <?php else: ?>

                                    <form method="POST" action="pendaftaran.php">
                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= e($_SESSION['csrf_token']); ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="id_kursus"
                                            value="<?= (int) ($kursus['id_kursus'] ?? 0); ?>"
                                        >

                                        <button type="submit" class="btn-daftar-kursus">
                                            Daftar Kursus
                                        </button>
                                    </form>

                                <?php endif; ?>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="pendaftaran-empty">
                    <div>📚</div>
                    <h3>Belum Ada Kursus Tersedia</h3>
                    <p>Saat ini belum ada kursus aktif yang dapat didaftarkan.</p>
                </div>

            <?php endif; ?>

        </section>

        <section class="content-box pendaftaran-riwayat">

            <div class="pendaftaran-header">
                <div>
                    <h3>Riwayat Pendaftaran</h3>
                    <p>Daftar kursus yang pernah kamu daftarkan.</p>
                </div>
            </div>

            <?php if (!empty($riwayatPendaftaran)): ?>

                <div class="table-responsive">
                    <table class="tabel-pendaftaran">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Kursus</th>
                                <th>Tanggal Daftar</th>
                                <th>Harga</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($riwayatPendaftaran as $index => $riwayat): ?>

                                <?php
                                $statusPendaftaran = $riwayat['status_pendaftaran'] ?? '';
                                $kelasStatus = strtolower(
                                    preg_replace(
                                        '/[^a-zA-Z0-9_-]/',
                                        '',
                                        $statusPendaftaran
                                    )
                                );
                                ?>

                                <tr>
                                    <td><?= $index + 1; ?></td>

                                    <td><?= e($riwayat['nama_kursus'] ?? ''); ?></td>

                                    <td>
                                        <?= e(tanggalPendaftaran($riwayat['tanggal_pendaftaran'] ?? '')); ?>
                                    </td>

                                    <td><?= rupiah($riwayat['harga'] ?? 0); ?></td>

                                    <td>
                                        <span class="status-pendaftaran status-<?= e($kelasStatus); ?>">
                                            <?= e($statusPendaftaran); ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php else: ?>

                <div class="pendaftaran-empty">
                    <div>📝</div>
                    <h3>Belum Ada Riwayat Pendaftaran</h3>
                    <p>Kursus yang kamu daftarkan nantinya akan muncul di sini.</p>
                </div>

            <?php endif; ?>

        </section>

        <div class="pendaftaran-footer">
            <a href="dashboard.php" class="btn-dashboard">
                Kembali ke Dashboard
            </a>
        </div>

    </main>

</body>
</html>