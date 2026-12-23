
<?php

/* Helper untuk mengamankan output */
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
    <title>Penempatan Kelas - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css">
    <link rel="stylesheet" href="/vanaraedu/public/css/admin.css">
    <link rel="stylesheet" href="/vanaraedu/public/css/responsive-nav.css?v=1">

    <script src="/vanaraedu/public/js/responsive-nav.js?v=1" defer></script>
</head>

<body>

    <aside class="sidebar">

        <div class="brand">
            VanaraEdu
        </div>

        <p>Menu Utama</p>

        <a href="/vanaraedu/admin/dashboard.php">
            🏠 Dashboard
        </a>

        <a href="/vanaraedu/admin/kursus.php">
            📚 Kelola Kursus
        </a>

        <a href="/vanaraedu/admin/kelola_pengguna.php">
            👥 Kelola Pengguna
        </a>

        <p>Manajemen</p>

        <a href="/vanaraedu/admin/siswa.php">
            🎓 Data Siswa
        </a>

        <a href="/vanaraedu/admin/penempatan_kelas.php" class="active">
            🏫 Penempatan Kelas
        </a>

        <a href="/vanaraedu/admin/tutor.php">
            👨‍🏫 Data Tutor
        </a>

        <a href="/vanaraedu/admin/jadwal.php">
            📅 Data Jadwal
        </a>

        <a href="/vanaraedu/admin/pembayaran.php">
            💳 Data Pembayaran
        </a>

        <p>Akun</p>

        <a href="/vanaraedu/logout.php">
            🚪 Logout
        </a>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <div>
                <h2>Penempatan Kelas</h2>
                <p>Atur kelas untuk siswa yang sudah menyelesaikan pembayaran.</p>
            </div>

            <div class="profile">
                👤 <?= e($username) ?>
            </div>

        </header>

        <section class="jadwal-page">

            <?php if ($pesan !== ''): ?>

                <div class="content-box">

                    <p style="color: <?= $jenisPesan === 'success' ? 'green' : 'red' ?>;">
                        <?= e($pesan) ?>
                    </p>

                </div>

            <?php endif; ?>

            <div class="content-box">

                <h3>Daftar Siswa Aktif</h3>

                <p>
                    Hanya siswa dengan status pendaftaran Aktif dan pembayaran Lunas
                    yang dapat ditempatkan ke kelas.
                </p>

                <div class="table-responsive">

                    <table class="data-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>Kursus</th>
                                <th>Kelas Saat Ini</th>
                                <th>Pilih Kelas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($daftarPendaftaran)): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($daftarPendaftaran as $pendaftaran): ?>

                                    <?php
                                    $idPendaftaran = (int) $pendaftaran['id_pendaftaran'];
                                    $idKursus = (int) $pendaftaran['id_kursus'];
                                    $daftarKelas = $pendaftaran['daftar_kelas'] ?? [];
                                    $idForm = 'form-' . $idPendaftaran;
                                    ?>

                                    <tr>

                                        <td>
                                            <?= $no++ ?>
                                        </td>

                                        <td>
                                            <?= e($pendaftaran['nama_siswa']) ?>
                                        </td>

                                        <td>
                                            <?= e($pendaftaran['nama_kursus']) ?>
                                        </td>

                                        <td>

                                            <?php if (!empty($pendaftaran['nama_kelas'])): ?>

                                                <?= e($pendaftaran['nama_kelas']) ?>

                                            <?php else: ?>

                                                <span>Belum ditempatkan</span>

                                            <?php endif; ?>

                                        </td>

                                        <td>

                                            <form
                                                method="POST"
                                                action="/vanaraedu/admin/penempatan_kelas.php"
                                                id="<?= e($idForm) ?>"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?= e($csrfToken) ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="id_pendaftaran"
                                                    value="<?= $idPendaftaran ?>"
                                                >

                                                <select
                                                    name="id_kelas"
                                                    required
                                                >

                                                    <option value="">
                                                        -- Pilih Kelas --
                                                    </option>

                                                    <?php if (!empty($daftarKelas)): ?>

                                                        <?php foreach ($daftarKelas as $kelas): ?>

                                                            <?php
                                                            $jumlahSiswa = (int) $kelas['jumlah_siswa'];
                                                            $kapasitas = (int) $kelas['kapasitas'];

                                                            $penuh = $jumlahSiswa >= $kapasitas;

                                                            $kelasTerpilih =
                                                                (int) $pendaftaran['id_kelas'] ===
                                                                (int) $kelas['id_kelas'];
                                                            ?>

                                                            <option
                                                                value="<?= (int) $kelas['id_kelas'] ?>"
                                                                <?= $kelasTerpilih ? 'selected' : '' ?>
                                                                <?= $penuh && !$kelasTerpilih ? 'disabled' : '' ?>
                                                            >

                                                                <?= e($kelas['nama_kelas']) ?>

                                                                (<?= $jumlahSiswa ?>/<?= $kapasitas ?> siswa)

                                                                <?= $penuh && !$kelasTerpilih ? '- PENUH' : '' ?>

                                                            </option>

                                                        <?php endforeach; ?>

                                                    <?php endif; ?>

                                                </select>

                                            </form>

                                        </td>

                                        <td>

                                            <button
                                                type="submit"
                                                class="btn-edit"
                                                form="<?= e($idForm) ?>"
                                            >
                                                Simpan
                                            </button>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>

                                    <td colspan="6" class="empty-data">
                                        Belum ada siswa yang memenuhi syarat penempatan kelas.
                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </section>

    </main>

</body>
</html>