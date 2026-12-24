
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
    <title>Data Siswa - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css">
    <link rel="stylesheet" href="/vanaraedu/public/css/admin.css">
    <link rel="stylesheet" href="/vanaraedu/public/css/responsive-nav.css?v=1">

    <script src="/vanaraedu/public/js/responsive-nav.js?v=1" defer></script>
    <script src="/vanaraedu/public/js/konfirmasi-siswa.js?v=1" defer></script>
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

        <a href="/vanaraedu/admin/siswa.php" class="active">
            🎓 Data Siswa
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
                <h2>Data Siswa</h2>
                <p>Pengelolaan informasi siswa VanaraEdu</p>
            </div>

            <div class="profile">
                👤 <?= e($username) ?>
            </div>

        </header>

        <section class="jadwal-page">

            <?php if (!empty($pesan)): ?>

                <div class="content-box">
                    <div class="alert">
                        <?= e($pesan) ?>
                    </div>
                </div>

            <?php endif; ?>

            <div class="content-box">

                <h3>
                    <?= $dataEdit ? 'Edit Data Siswa' : 'Tambah Data Siswa' ?>
                </h3>

                <form
                    method="POST"
                    action="/vanaraedu/admin/siswa.php"
                >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e($csrfToken) ?>"
                    >

                    <input
                        type="hidden"
                        name="aksi"
                        value="<?= $dataEdit ? 'edit' : 'tambah' ?>"
                    >

                    <?php if ($dataEdit): ?>

                        <input
                            type="hidden"
                            name="id_siswa"
                            value="<?= e($dataEdit['id_siswa']) ?>"
                        >

                    <?php endif; ?>

                    <div class="form-grid">

                        <?php if (!$dataEdit): ?>

                            <div class="form-group">

                                <label for="id_user">ID User</label>

                                <input
                                    type="number"
                                    id="id_user"
                                    name="id_user"
                                    min="1"
                                    placeholder="Masukkan ID akun siswa"
                                    required
                                >

                            </div>

                        <?php endif; ?>

                        <div class="form-group">

                            <label for="id_orangtua">ID Orang Tua</label>

                            <input
                                type="number"
                                id="id_orangtua"
                                name="id_orangtua"
                                min="1"
                                value="<?= e($dataEdit['id_orangtua'] ?? '') ?>"
                                placeholder="Masukkan ID orang tua jika ada"
                            >

                        </div>

                        <div class="form-group">

                            <label for="nama_lengkap">Nama Lengkap</label>

                            <input
                                type="text"
                                id="nama_lengkap"
                                name="nama_lengkap"
                                value="<?= e($dataEdit['nama_lengkap'] ?? '') ?>"
                                placeholder="Masukkan nama lengkap"
                                required
                            >

                        </div>

                        <div class="form-group">

                            <label for="tanggal_lahir">Tanggal Lahir</label>

                            <input
                                type="date"
                                id="tanggal_lahir"
                                name="tanggal_lahir"
                                value="<?= e($dataEdit['tanggal_lahir'] ?? '') ?>"
                                required
                            >

                        </div>

                        <div class="form-group">

                            <label for="no_telepon">Nomor Telepon</label>

                            <input
                                type="text"
                                id="no_telepon"
                                name="no_telepon"
                                value="<?= e($dataEdit['no_telepon'] ?? '') ?>"
                                placeholder="Masukkan nomor telepon"
                                required
                            >

                        </div>

                        <div class="form-group">

                            <label for="alamat">Alamat</label>

                            <input
                                type="text"
                                id="alamat"
                                name="alamat"
                                value="<?= e($dataEdit['alamat'] ?? '') ?>"
                                placeholder="Masukkan alamat lengkap"
                                required
                            >

                        </div>

                    </div>

                    <div class="form-actions">

                        <button type="submit" class="btn-primary">
                            <?= $dataEdit ? 'Simpan Perubahan' : 'Tambah Siswa' ?>
                        </button>

                        <?php if ($dataEdit): ?>

                            <a
                                href="/vanaraedu/admin/siswa.php"
                                class="btn-secondary"
                            >
                                Batal
                            </a>

                        <?php endif; ?>

                    </div>

                </form>

            </div>

            <div class="content-box">

                <h3>Daftar Siswa</h3>

                <div class="table-responsive">

                    <table class="data-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Tanggal Lahir</th>
                                <th>No. Telepon</th>
                                <th>Alamat</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($daftarSiswa)): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($daftarSiswa as $siswa): ?>

                                    <tr>

                                        <td>
                                            <?= $no++ ?>
                                        </td>

                                        <td>
                                            <?= e($siswa['nama_lengkap']) ?>
                                        </td>

                                        <td>
                                            <?= e($siswa['username']) ?>
                                        </td>

                                        <td>
                                            <?= e($siswa['email']) ?>
                                        </td>

                                        <td>
                                            <?= e($siswa['tanggal_lahir']) ?>
                                        </td>

                                        <td>
                                            <?= e($siswa['no_telepon']) ?>
                                        </td>

                                        <td>
                                            <?= e($siswa['alamat']) ?>
                                        </td>

                                        <td>
                                            <span class="status-jadwal">
                                                <?= e($siswa['status']) ?>
                                            </span>
                                        </td>

                                        <td>

                                            <div class="action-buttons">

                                                <a
                                                    href="/vanaraedu/admin/siswa.php?edit=<?= (int) $siswa['id_siswa'] ?>"
                                                    class="btn-edit"
                                                >
                                                    Edit
                                                </a>

                                                <form
                                                    method="POST"
                                                    action="/vanaraedu/admin/siswa.php"
                                                    data-konfirmasi-hapus
                                                >

                                                    <input
                                                        type="hidden"
                                                        name="csrf_token"
                                                        value="<?= e($csrfToken) ?>"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="aksi"
                                                        value="hapus"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="id_siswa"
                                                        value="<?= (int) $siswa['id_siswa'] ?>"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="btn-delete"
                                                    >
                                                        Hapus
                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="9" class="empty-data">
                                        Belum ada data siswa.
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