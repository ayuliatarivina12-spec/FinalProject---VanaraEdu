
<?php

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars(
            (string) ($value ?? ''),
            ENT_QUOTES,
            'UTF-8'
        );
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Kursus - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=5">
    <link rel="stylesheet" href="/vanaraedu/public/css/admin.css?v=3">
    <link rel="stylesheet" href="/vanaraedu/public/css/responsive-nav.css?v=1">
    <script src="/vanaraedu/public/js/responsive-nav.js?v=1" defer></script>
</head>

<body>

<aside class="sidebar">
    <div class="brand">VanaraEdu</div>
    <p>Menu Utama</p>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="kelas.php">🏫 Kelola Kelas</a>
    <a href="kursus.php" class="active">📚 Kelola Kursus</a>
    <a href="kelola_pengguna.php">👥 Kelola Pengguna</a>
    <p>Manajemen</p>
    <a href="siswa.php">🎓 Data Siswa</a>
    <a href="tutor.php">👨‍🏫 Data Tutor</a>
    <a href="jadwal.php">📅 Data Jadwal</a>
    <a href="penempatan_kelas.php">🏷️ Penempatan Kelas</a>
    <a href="pembayaran.php">💳 Data Pembayaran</a>
    <p>Akun</p>
    <a href="/vanaraedu/logout.php">🚪 Logout</a>
</aside>

<main class="main-content kelola-pengguna-page">

    <!-- HEADER -->
    <header class="kelola-pengguna-header">

        <div>
            <h2>Kelola Kursus</h2>
            <p>
                Tambah dan kelola informasi kursus yang tersedia di VanaraEdu.
            </p>
        </div>

        <a href="dashboard.php" class="btn-kembali-pengguna">
            Kembali ke Dashboard
        </a>

    </header>


    <!-- PESAN NOTIFIKASI -->
    <?php if (!empty($flash)): ?>

        <div class="pesan-pengguna <?= e($flash['jenis']) ?>">
            <?= e($flash['pesan']) ?>
        </div>

    <?php endif; ?>


    <!-- FORM KURSUS -->
    <section class="content-box pengguna-box">

        <h3><?= $dataEdit ? 'Edit Data Kursus' : 'Tambah Kursus Baru' ?></h3>

        <p>
            Masukkan informasi kursus yang akan ditawarkan kepada siswa.
        </p>


        <form method="POST" action="kursus.php" class="form-pengguna">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e($_SESSION['csrf_kursus']) ?>"
            >

            <?php if ($dataEdit): ?>

                <input type="hidden" name="aksi" value="edit">

                <input
                    type="hidden"
                    name="id_kursus"
                    value="<?= (int) $dataEdit['id_kursus'] ?>"
                >

            <?php else: ?>

                <input type="hidden" name="aksi" value="tambah">

            <?php endif; ?>


            <div class="form-group-pengguna">

                <label for="nama_kursus">Nama Kursus</label>

                <input
                    type="text"
                    name="nama_kursus"
                    id="nama_kursus"
                    maxlength="50"
                    placeholder="Contoh: Pemrograman Web"
                    value="<?= e($dataEdit['nama_kursus'] ?? '') ?>"
                    required
                >

            </div>


            <div class="form-group-pengguna">

                <label for="deskripsi">Deskripsi Kursus</label>

                <textarea
                    name="deskripsi"
                    id="deskripsi"
                    rows="4"
                    placeholder="Masukkan deskripsi kursus..."
                    required
                ><?= e($dataEdit['deskripsi'] ?? '') ?></textarea>

            </div>


            <div class="form-group-pengguna">

                <label for="harga">Harga Kursus (Rp)</label>

                <input
                    type="number"
                    name="harga"
                    id="harga"
                    min="0"
                    max="99999999.99"
                    step="0.01"
                    placeholder="Contoh: 250000"
                    value="<?= e($dataEdit['harga'] ?? '') ?>"
                    required
                >

            </div>


            <div class="aksi-form-pengguna">

                <button type="submit" class="btn-simpan-pengguna">
                    <?= $dataEdit ? 'Simpan Perubahan' : 'Simpan Kursus' ?>
                </button>

                <?php if ($dataEdit): ?>

                    <a href="kursus.php" class="btn-batal-kursus">
                        Batal
                    </a>

                <?php endif; ?>

            </div>

        </form>

    </section>


    <!-- DAFTAR KURSUS -->
    <section class="content-box pengguna-box">

        <h3>Daftar Kursus</h3>

        <p>
            Daftar informasi kursus yang telah tersedia di VanaraEdu.
        </p>


        <div class="tabel-pengguna-wrapper">

            <table class="tabel-pengguna">

                <thead>
                    <tr>
                        <th>ID Kursus</th>
                        <th>Nama Kursus</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($daftarKursus)): ?>

                        <?php foreach ($daftarKursus as $k): ?>

                            <tr>

                                <td>
                                    <?= (int) $k['id_kursus'] ?>
                                </td>

                                <td>
                                    <?= e($k['nama_kursus']) ?>
                                </td>

                                <td class="deskripsi-kursus">
                                    <?= e($k['deskripsi']) ?>
                                </td>

                                <td>
                                    Rp <?= number_format(
                                        (float) $k['harga'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>

                                <td>

                                    <span class="status-pengguna <?= strtolower(e($k['status'])) ?>">
                                        <?= e($k['status']) ?>
                                    </span>

                                </td>

                                <td>

                                    <div class="aksi-kursus">

                                        <a
                                            href="kursus.php?edit=<?= (int) $k['id_kursus'] ?>"
                                            class="btn-edit-kursus"
                                        >
                                            Edit
                                        </a>


                                        <form
                                            method="POST"
                                            action="kursus.php"
                                            onsubmit="return confirm('Yakin ingin mengubah status kursus ini?')"
                                        >

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= e($_SESSION['csrf_kursus']) ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="aksi"
                                                value="status"
                                            >

                                            <input
                                                type="hidden"
                                                name="id_kursus"
                                                value="<?= (int) $k['id_kursus'] ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="status"
                                                value="<?= $k['status'] === 'Aktif' ? 'Nonaktif' : 'Aktif' ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="btn-status-kursus <?= $k['status'] === 'Aktif' ? 'nonaktifkan' : 'aktifkan' ?>"
                                            >
                                                <?= $k['status'] === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan' ?>
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="data-kosong">
                                Belum ada data kursus.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

</body>
</html>