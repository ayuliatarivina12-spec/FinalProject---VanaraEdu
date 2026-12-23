
<?php

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8');
    }
}

$daftarSiswa = $daftarSiswa ?? [];
$dataEdit = $dataEdit ?? null;
$pesan = $pesan ?? null;
$csrfToken = $csrfToken ?? '';

$modeEdit = is_array($dataEdit);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=10">
    <link rel="stylesheet" href="/vanaraedu/public/css/admin.css?v=11">
    <link rel="stylesheet" href="/vanaraedu/public/css/responsive-nav.css?v=1">

    <script src="/vanaraedu/public/js/responsive-nav.js?v=1" defer></script>
    <script src="/vanaraedu/public/js/konfirmasi-siswa.js?v=1" defer></script>
</head>

<body>

    <aside class="sidebar" id="adminSidebar">
        <div class="brand">VanaraEdu</div>

        <p>Menu Utama</p>

        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="kursus.php">📚 Kelola Kursus</a>
        <a href="kelola_pengguna.php">👥 Kelola Pengguna</a>
        <a href="siswa.php" class="active">🎓 Data Siswa</a>
        <a href="tutor.php">👨‍🏫 Data Tutor</a>
        <a href="kelas.php">🏫 Kelola Kelas</a>
        <a href="jadwal.php">📅 Kelola Jadwal</a>
        <a href="pembayaran.php">💳 Pembayaran</a>

        <p>Akun</p>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <h2>Data Siswa</h2>
                <p>Kelola informasi seluruh siswa VanaraEdu.</p>
            </div>
        </header>

        <section class="content-box siswa-page">

            <?php if (!empty($pesan)): ?>
                <div class="alert-siswa">
                    <?= e($pesan); ?>
                </div>
            <?php endif; ?>

            <div class="tutor-page-heading">
                <div>
                    <h3><?= $modeEdit ? 'Edit Data Siswa' : 'Tambah Siswa'; ?></h3>
                    <p>
                        <?= $modeEdit
                            ? 'Perbarui informasi siswa.'
                            : 'Masukkan informasi siswa baru.'; ?>
                    </p>
                </div>
            </div>

            <form
                method="POST"
                action="/vanaraedu/admin/siswa.php"
                class="form-siswa"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e($csrfToken); ?>"
                >

                <input
                    type="hidden"
                    name="aksi"
                    value="<?= $modeEdit ? 'edit' : 'tambah'; ?>"
                >

                <?php if ($modeEdit): ?>
                    <input
                        type="hidden"
                        name="id_siswa"
                        value="<?= (int) $dataEdit['id_siswa']; ?>"
                    >
                <?php endif; ?>

                <?php if (!$modeEdit): ?>
                    <div class="form-group-siswa">
                        <label for="id_user">ID User</label>
                        <input
                            type="number"
                            id="id_user"
                            name="id_user"
                            min="1"
                            placeholder="Masukkan ID User"
                            required
                        >
                    </div>
                <?php endif; ?>

                <div class="form-group-siswa">
                    <label for="id_orangtua">ID Orang Tua (Opsional)</label>
                    <input
                        type="number"
                        id="id_orangtua"
                        name="id_orangtua"
                        min="1"
                        value="<?= e($dataEdit['id_orangtua'] ?? ''); ?>"
                        placeholder="Masukkan ID Orang Tua"
                    >
                </div>

                <div class="form-group-siswa">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input
                        type="text"
                        id="nama_lengkap"
                        name="nama_lengkap"
                        value="<?= e($dataEdit['nama_lengkap'] ?? ''); ?>"
                        placeholder="Masukkan nama lengkap"
                        required
                    >
                </div>

                <div class="form-group-siswa">
                    <label for="tanggal_lahir">Tanggal Lahir</label>
                    <input
                        type="date"
                        id="tanggal_lahir"
                        name="tanggal_lahir"
                        value="<?= e($dataEdit['tanggal_lahir'] ?? ''); ?>"
                        required
                    >
                </div>

                <div class="form-group-siswa">
                    <label for="no_telepon">Nomor Telepon</label>
                    <input
                        type="tel"
                        id="no_telepon"
                        name="no_telepon"
                        value="<?= e($dataEdit['no_telepon'] ?? ''); ?>"
                        placeholder="Masukkan nomor telepon"
                        required
                    >
                </div>

                <div class="form-group-siswa form-alamat-siswa">
                    <label for="alamat">Alamat</label>
                    <textarea
                        id="alamat"
                        name="alamat"
                        rows="3"
                        placeholder="Masukkan alamat siswa"
                        required
                    ><?= e($dataEdit['alamat'] ?? ''); ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">
                        <?= $modeEdit ? 'Simpan Perubahan' : 'Tambah Siswa'; ?>
                    </button>

                    <?php if ($modeEdit): ?>
                        <a
                            href="/vanaraedu/admin/siswa.php"
                            class="btn-secondary"
                        >
                            Batal
                        </a>
                    <?php endif; ?>
                </div>

            </form>

            <div class="tutor-page-heading">
                <div>
                    <h3>Daftar Siswa</h3>
                    <p>Seluruh siswa yang terdaftar di VanaraEdu.</p>
                </div>

                <div class="schedule-total">
                    <?= count($daftarSiswa); ?> Siswa
                </div>
            </div>

            <div class="tutor-table-wrapper">
                <table class="tutor-table siswa-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Siswa</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Tanggal Lahir</th>
                            <th>Telepon</th>
                            <th>ID Orang Tua</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($daftarSiswa)): ?>

                            <?php foreach ($daftarSiswa as $index => $siswa): ?>
                                <?php
                                $statusSiswa = $siswa['status'] ?? '-';
                                $statusClass = strtolower(
                                    preg_replace('/[^a-zA-Z0-9_-]/', '', $statusSiswa)
                                );

                                $tanggalLahir = '-';
                                if (!empty($siswa['tanggal_lahir'])) {
                                    $timestamp = strtotime($siswa['tanggal_lahir']);

                                    if ($timestamp !== false) {
                                        $tanggalLahir = date('d-m-Y', $timestamp);
                                    }
                                }
                                ?>

                                <tr>
                                    <td><?= $index + 1; ?></td>

                                    <td><?= e($siswa['nama_lengkap'] ?? ''); ?></td>

                                    <td><?= e($siswa['username'] ?? ''); ?></td>

                                    <td><?= e($siswa['email'] ?? ''); ?></td>

                                    <td><?= e($tanggalLahir); ?></td>

                                    <td><?= e($siswa['no_telepon'] ?? ''); ?></td>

                                    <td><?= e($siswa['id_orangtua'] ?? '-'); ?></td>

                                    <td>
                                        <span class="status-siswa <?= e($statusClass); ?>">
                                            <?= e($statusSiswa); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <div class="aksi-siswa">

                                            <a
                                                href="/vanaraedu/admin/siswa.php?edit=<?= (int) $siswa['id_siswa']; ?>"
                                                class="btn-edit-siswa"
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
                                                    value="<?= e($csrfToken); ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="aksi"
                                                    value="hapus"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="id_siswa"
                                                    value="<?= (int) $siswa['id_siswa']; ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    class="btn-delete-siswa"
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

        </section>

    </main>

</body>
</html>