
<?php

session_start();

if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'tutor'
) {
    header("Location: /vanaraedu/login.php");
    exit;
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/controllers/AbsensiController.php';

$database = new Database();
$db = $database->getConnection();

$absensiController = new AbsensiController($db);

$idUser = (int) $_SESSION['id_user'];

$tutor = $absensiController->getProfilTutor($idUser);

if (!$tutor) {
    die("Data profil tutor tidak ditemukan.");
}

if (empty($_SESSION['csrf_absensi'])) {
    $_SESSION['csrf_absensi'] = bin2hex(random_bytes(32));
}

$pesan = '';
$error = '';

$idJadwal = (int) ($_POST['id_jadwal'] ?? $_GET['id_jadwal'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (
            !isset($_POST['csrf_token']) ||
            !hash_equals($_SESSION['csrf_absensi'], $_POST['csrf_token'])
        ) {
            throw new Exception("Token keamanan tidak valid. Silakan muat ulang halaman.");
        }

        $statusData = $_POST['status'] ?? [];
        $keteranganData = $_POST['keterangan'] ?? [];

        if (!is_array($statusData) || !is_array($keteranganData)) {
            throw new Exception("Data absensi tidak valid.");
        }

        $absensiController->simpanAbsensiTutor(
            $idUser,
            $idJadwal,
            $statusData,
            $keteranganData
        );

        $pesan = "Data absensi berhasil disimpan.";
    } catch (Throwable $ex) {
        $error = $ex->getMessage();
    }
}

$jadwalList = $absensiController->getJadwalTutor($idUser);

$jadwalTerpilih = $idJadwal > 0
    ? $absensiController->getJadwalTerpilih($idUser, $idJadwal)
    : null;

$daftarSiswa = $jadwalTerpilih
    ? $absensiController->getDaftarSiswa($idUser, $idJadwal)
    : [];

function e($value)
{
    return htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Absensi Tutor - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=5">
    <link rel="stylesheet" href="/vanaraedu/public/css/tutor.css?v=5">
</head>

<body>

    <aside class="sidebar">

        <div class="brand">VanaraEdu</div>

        <p>Menu Utama</p>

        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="jadwal.php">📅 Jadwal Mengajar</a>
        <a href="kelas.php">📚 Kelas Saya</a>
        <a href="absensi.php" class="active">📝 Kelola Absensi</a>
        <a href="nilai.php">📊 Kelola Nilai</a>
        <a href="materi.php">📁 Materi Pembelajaran</a>

        <p>Akun</p>

        <a href="profil.php">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <div>
                <h2>Kelola Absensi</h2>
                <p>Kelola kehadiran siswa pada jadwal mengajar Anda.</p>
            </div>

            <div class="profile">
                👤 <?= e($tutor['nama_lengkap']) ?>
            </div>

        </header>

        <section class="content-box tutor-page">

            <div class="tutor-page-heading">
                <div>
                    <h3>Data Kehadiran Siswa</h3>
                    <p>Pilih jadwal mengajar untuk mengisi atau memperbarui absensi.</p>
                </div>
            </div>

            <?php if ($pesan): ?>
                <div class="alert-success">
                    <?= e($pesan) ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert-error">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form method="GET" action="absensi.php">

                <div class="form-group">
                    <label for="id_jadwal">Pilih Jadwal Kursus</label>

                    <select name="id_jadwal" id="id_jadwal" class="form-control" required>
                        <option value="">-- Pilih Jadwal --</option>

                        <?php foreach ($jadwalList as $jadwal): ?>
                            <option
                                value="<?= (int) $jadwal['id_jadwal'] ?>"
                                <?= $idJadwal === (int) $jadwal['id_jadwal'] ? 'selected' : '' ?>
                            >
                                <?= e($jadwal['nama_kursus']) ?>
                                - <?= e($jadwal['nama_kelas']) ?>
                                - <?= date('d-m-Y', strtotime($jadwal['tanggal'])) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <button type="submit" class="btn-pilih">
                    Tampilkan Siswa
                </button>

            </form>

            <?php if ($idJadwal > 0 && !$jadwalTerpilih): ?>

                <div class="alert-error">
                    Jadwal tidak ditemukan atau bukan milik Anda.
                </div>

            <?php endif; ?>

            <?php if ($jadwalTerpilih): ?>

                <div class="schedule-info">

                    <h3><?= e($jadwalTerpilih['nama_kursus']) ?></h3>

                    <p>
                        Kelas: <?= e($jadwalTerpilih['nama_kelas']) ?><br>
                        Tanggal: <?= date('d-m-Y', strtotime($jadwalTerpilih['tanggal'])) ?><br>
                        Waktu: <?= e($jadwalTerpilih['jam_mulai']) ?>
                        - <?= e($jadwalTerpilih['jam_selesai']) ?>
                    </p>

                </div>

                <?php if (!empty($daftarSiswa)): ?>

                    <form method="POST" action="absensi.php?id_jadwal=<?= (int) $idJadwal ?>">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= e($_SESSION['csrf_absensi']) ?>"
                        >

                        <input
                            type="hidden"
                            name="id_jadwal"
                            value="<?= (int) $idJadwal ?>"
                        >

                        <div class="tutor-table-wrapper">

                            <table class="tutor-table">

                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama Siswa</th>
                                        <th>Status Kehadiran</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php foreach ($daftarSiswa as $index => $siswa): ?>

                                        <tr>

                                            <td><?= $index + 1 ?></td>

                                            <td><?= e($siswa['nama_lengkap']) ?></td>

                                            <td>

                                                <select
                                                    name="status[<?= (int) $siswa['id_siswa'] ?>]"
                                                    class="form-control"
                                                    required
                                                >

                                                    <?php
                                                    $statusSaatIni = $siswa['status_kehadiran'] ?? 'Hadir';
                                                    ?>

                                                    <?php foreach (['Hadir', 'Izin', 'Sakit', 'Alfa'] as $status): ?>

                                                        <option
                                                            value="<?= e($status) ?>"
                                                            <?= $statusSaatIni === $status ? 'selected' : '' ?>
                                                        >
                                                            <?= e($status) ?>
                                                        </option>

                                                    <?php endforeach; ?>

                                                </select>

                                            </td>

                                            <td>

                                                <input
                                                    type="text"
                                                    name="keterangan[<?= (int) $siswa['id_siswa'] ?>]"
                                                    class="form-control"
                                                    placeholder="Keterangan (opsional)"
                                                    value="<?= e($siswa['keterangan'] ?? '') ?>"
                                                >

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                        <div class="form-actions">

                            <button type="submit" class="btn-simpan">
                                Simpan Absensi
                            </button>

                        </div>

                    </form>

                <?php else: ?>

                    <div class="empty-data">
                        Belum ada siswa dengan pendaftaran aktif pada kursus ini.
                    </div>

                <?php endif; ?>

            <?php endif; ?>

        </section>

    </main>

</body>

</html>