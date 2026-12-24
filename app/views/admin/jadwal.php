
<?php

$dataForm = $dataForm ?? [
    'tutor' => [],
    'kursus' => [],
    'kelas' => []
];

$daftarJadwal = $daftarJadwal ?? [];
$dataEdit = $dataEdit ?? null;
$pesan = $pesan ?? null;

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

$statusSekarang = $dataEdit['status'] ?? 'Terjadwal';
$pilihanStatus = ['Terjadwal', 'Selesai', 'Dibatalkan'];

$idKursusSekarang = $dataEdit['id_kursus'] ?? '';
$idKelasSekarang = $dataEdit['id_kelas'] ?? '';

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Jadwal - VanaraEdu</title>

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

        <a href="dashboard.php">
            🏠 Dashboard
        </a>

        <a href="kursus.php">
            📚 Kelola Kursus
        </a>

        <a href="kelola_pengguna.php">
            👥 Kelola Pengguna
        </a>

        <p>Manajemen</p>

        <a href="siswa.php">
            🎓 Data Siswa
        </a>

        <a href="tutor.php">
            👨‍🏫 Data Tutor
        </a>

        <a href="jadwal.php" class="active">
            📅 Data Jadwal
        </a>

        <a href="pembayaran.php">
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
                <h2>Data Jadwal</h2>
                <p>Sistem Pengelolaan Informasi Kursus</p>
            </div>

            <div class="profile">
                👤 <?= e($_SESSION['username'] ?? 'Admin') ?>
            </div>

        </header>

        <div class="jadwal-page">

            <?php if (!empty($pesan)): ?>

                <div class="alert">
                    <?= e($pesan) ?>
                </div>

            <?php endif; ?>

            <section class="content-box">

                <h3>
                    <?= $dataEdit ? 'Edit Jadwal Kursus' : 'Tambah Jadwal Kursus' ?>
                </h3>

                <form method="POST" action="jadwal.php">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e($_SESSION['csrf_token'] ?? '') ?>"
                    >

                    <input
                        type="hidden"
                        name="aksi"
                        value="simpan"
                    >

                    <?php if ($dataEdit): ?>

                        <input
                            type="hidden"
                            name="id_jadwal"
                            value="<?= e($dataEdit['id_jadwal']) ?>"
                        >

                    <?php endif; ?>

                    <div class="form-grid">

                        <!-- Pilihan Tutor -->
                        <div class="form-group">

                            <label for="id_tutor">
                                Nama Tutor
                            </label>

                            <select
                                name="id_tutor"
                                id="id_tutor"
                                required
                            >

                                <option value="">
                                    -- Pilih Tutor --
                                </option>

                                <?php foreach ($dataForm['tutor'] as $tutor): ?>

                                    <option
                                        value="<?= e($tutor['id_tutor']) ?>"
                                        <?= ($dataEdit && $dataEdit['id_tutor'] == $tutor['id_tutor']) ? 'selected' : '' ?>
                                    >
                                        <?= e($tutor['nama_lengkap']) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <!-- Pilihan Kursus -->
                        <div class="form-group">

                            <label for="id_kursus">
                                Nama Kursus
                            </label>

                            <select
                                name="id_kursus"
                                id="id_kursus"
                                required
                            >

                                <option value="">
                                    -- Pilih Kursus --
                                </option>

                                <?php foreach ($dataForm['kursus'] as $kursus): ?>

                                    <option
                                        value="<?= e($kursus['id_kursus']) ?>"
                                        <?= ((string) $idKursusSekarang === (string) $kursus['id_kursus']) ? 'selected' : '' ?>
                                    >
                                        <?= e($kursus['nama_kursus']) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <!-- Pilihan Kelas -->
                        <div class="form-group">

                            <label for="id_kelas">
                                Nama Kelas
                            </label>

                            <select
                                name="id_kelas"
                                id="id_kelas"
                                required
                            >

                                <option value="">
                                    -- Pilih Kelas --
                                </option>

                                <?php foreach ($dataForm['kelas'] as $kelas): ?>

                                    <option
                                        value="<?= e($kelas['id_kelas']) ?>"
                                        data-kursus="<?= e($kelas['id_kursus']) ?>"
                                        <?= ((string) $idKelasSekarang === (string) $kelas['id_kelas']) ? 'selected' : '' ?>
                                    >
                                        <?= e($kelas['nama_kelas']) ?>
                                        (Kapasitas: <?= e($kelas['kapasitas']) ?>)
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <!-- Tanggal -->
                        <div class="form-group">

                            <label for="tanggal">
                                Tanggal
                            </label>

                            <input
                                type="date"
                                name="tanggal"
                                id="tanggal"
                                value="<?= e($dataEdit['tanggal'] ?? '') ?>"
                                required
                            >

                        </div>

                        <!-- Jam Mulai -->
                        <div class="form-group">

                            <label for="jam_mulai">
                                Jam Mulai
                            </label>

                            <input
                                type="time"
                                name="jam_mulai"
                                id="jam_mulai"
                                value="<?= e(isset($dataEdit['jam_mulai']) ? substr($dataEdit['jam_mulai'], 0, 5) : '') ?>"
                                required
                            >

                        </div>

                        <!-- Jam Selesai -->
                        <div class="form-group">

                            <label for="jam_selesai">
                                Jam Selesai
                            </label>

                            <input
                                type="time"
                                name="jam_selesai"
                                id="jam_selesai"
                                value="<?= e(isset($dataEdit['jam_selesai']) ? substr($dataEdit['jam_selesai'], 0, 5) : '') ?>"
                                required
                            >

                        </div>

                        <!-- Status -->
                        <div class="form-group">

                            <label for="status">
                                Status Jadwal
                            </label>

                            <select
                                name="status"
                                id="status"
                                required
                            >

                                <?php foreach ($pilihanStatus as $status): ?>

                                    <option
                                        value="<?= e($status) ?>"
                                        <?= $statusSekarang === $status ? 'selected' : '' ?>
                                    >
                                        <?= e($status) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                    </div>

                    <div class="form-actions">

                        <button
                            type="submit"
                            class="btn-primary"
                        >
                            <?= $dataEdit ? 'Simpan Perubahan' : 'Tambah Jadwal' ?>
                        </button>

                        <?php if ($dataEdit): ?>

                            <a
                                href="jadwal.php"
                                class="btn-secondary"
                            >
                                Batal
                            </a>

                        <?php endif; ?>

                    </div>

                </form>

            </section>

            <!-- Daftar Jadwal -->
            <section class="content-box">

                <h3>Daftar Jadwal Kursus</h3>

                <div class="table-responsive">

                    <table class="data-table">

                        <thead>

                            <tr>
                                <th>No.</th>
                                <th>Nama Tutor</th>
                                <th>Nama Kursus</th>
                                <th>Nama Kelas</th>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php if (!empty($daftarJadwal)): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($daftarJadwal as $jadwal): ?>

                                    <tr>

                                        <td>
                                            <?= $no++ ?>
                                        </td>

                                        <td>
                                            <?= e($jadwal['nama_lengkap']) ?>
                                        </td>

                                        <td>
                                            <?= e($jadwal['nama_kursus']) ?>
                                        </td>

                                        <td>
                                            <?= e($jadwal['nama_kelas']) ?>
                                        </td>

                                        <td>
                                            <?= e(date('d-m-Y', strtotime($jadwal['tanggal']))) ?>
                                        </td>

                                        <td>
                                            <?= e(substr($jadwal['jam_mulai'], 0, 5)) ?>
                                            -
                                            <?= e(substr($jadwal['jam_selesai'], 0, 5)) ?>
                                        </td>

                                        <td>

                                            <span class="status-jadwal">
                                                <?= e($jadwal['status']) ?>
                                            </span>

                                        </td>

                                        <td>

                                            <div class="action-buttons">

                                                <a
                                                    href="jadwal.php?edit=<?= e($jadwal['id_jadwal']) ?>"
                                                    class="btn-edit"
                                                >
                                                    Edit
                                                </a>

                                                <form
                                                    method="POST"
                                                    action="jadwal.php"
                                                    onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')"
                                                >

                                                    <input
                                                        type="hidden"
                                                        name="csrf_token"
                                                        value="<?= e($_SESSION['csrf_token'] ?? '') ?>"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="aksi"
                                                        value="hapus"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="id_jadwal"
                                                        value="<?= e($jadwal['id_jadwal']) ?>"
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

                                    <td colspan="8" class="empty-data">
                                        Belum ada jadwal kursus.
                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </section>

        </div>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const pilihanKursus = document.getElementById('id_kursus');
            const pilihanKelas = document.getElementById('id_kelas');

            function filterKelas(resetPilihan = false) {

                const idKursus = pilihanKursus.value;
                const semuaKelas = pilihanKelas.querySelectorAll('option[data-kursus]');

                if (resetPilihan) {
                    pilihanKelas.value = '';
                }

                semuaKelas.forEach(function (kelas) {

                    const sesuaiKursus = kelas.dataset.kursus === idKursus;

                    kelas.hidden = !sesuaiKursus;
                    kelas.disabled = !sesuaiKursus;

                });

                const kelasTerpilih = pilihanKelas.selectedOptions[0];

                if (
                    kelasTerpilih &&
                    kelasTerpilih.dataset.kursus &&
                    kelasTerpilih.dataset.kursus !== idKursus
                ) {
                    pilihanKelas.value = '';
                }

            }

            // Filter saat halaman pertama kali dibuka
            filterKelas(false);

            // Filter ulang saat kursus diganti
            pilihanKursus.addEventListener('change', function () {
                filterKelas(true);
            });

        });
    </script>

</body>

</html>