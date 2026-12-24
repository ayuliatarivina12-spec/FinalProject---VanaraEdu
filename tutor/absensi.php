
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

// Membuat token CSRF
if (empty($_SESSION['csrf_absensi'])) {
    $_SESSION['csrf_absensi'] = bin2hex(random_bytes(32));
}

$pesan = '';
$error = '';

$idJadwal = (int) ($_POST['id_jadwal'] ?? $_GET['id_jadwal'] ?? 0);

function e($value)
{
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

function kembaliKeAbsensi($idJadwal, $pesan)
{
    header(
        "Location: absensi.php?id_jadwal=" . (int) $idJadwal .
        "&pesan=" . urlencode($pesan)
    );
    exit;
}

// PROSES POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {

        // Validasi CSRF
        if (
            !isset($_POST['csrf_token']) ||
            !is_string($_POST['csrf_token']) ||
            !hash_equals(
                $_SESSION['csrf_absensi'],
                $_POST['csrf_token']
            )
        ) {
            throw new Exception("Token keamanan tidak valid.");
        }

        $aksi = $_POST['aksi'] ?? '';

        if ($idJadwal <= 0) {
            throw new Exception("Jadwal tidak valid.");
        }

        $idSiswa = filter_var(
            $_POST['id_siswa'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$idSiswa || $idSiswa <= 0) {
            throw new Exception("Data siswa tidak valid.");
        }

        // SIMPAN ABSENSI BARU
        if ($aksi === 'simpan') {

            $status = $_POST['status'] ?? '';
            $keterangan = $_POST['keterangan'] ?? '';

            if (!is_string($status) || !is_string($keterangan)) {
                throw new Exception("Data absensi tidak valid.");
            }

            $statusData = [
                $idSiswa => $status
            ];

            $keteranganData = [
                $idSiswa => $keterangan
            ];

            $absensiController->simpanAbsensiTutor(
                $idUser,
                $idJadwal,
                $statusData,
                $keteranganData
            );

            kembaliKeAbsensi(
                $idJadwal,
                "Absensi siswa berhasil disimpan."
            );
        }

        // EDIT ABSENSI
        elseif ($aksi === 'edit') {

            $status = $_POST['status'] ?? '';
            $keterangan = $_POST['keterangan'] ?? '';

            if (!is_string($status) || !is_string($keterangan)) {
                throw new Exception("Data absensi tidak valid.");
            }

            $berhasil = $absensiController->updateAbsensiTutor(
                $idUser,
                $idJadwal,
                $idSiswa,
                $status,
                $keterangan
            );

            kembaliKeAbsensi(
                $idJadwal,
                $berhasil
                    ? "Absensi siswa berhasil diperbarui."
                    : "Data absensi tidak mengalami perubahan."
            );
        }

        // HAPUS ABSENSI
        elseif ($aksi === 'hapus') {

            $berhasil = $absensiController->hapusAbsensiTutor(
                $idUser,
                $idJadwal,
                $idSiswa
            );

            if (!$berhasil) {
                throw new Exception("Data absensi tidak ditemukan.");
            }

            kembaliKeAbsensi(
                $idJadwal,
                "Data absensi berhasil dihapus."
            );
        }

        else {
            throw new Exception("Aksi tidak dikenal.");
        }

    } catch (Throwable $ex) {
        $error = $ex->getMessage();
    }
}

// Pesan notifikasi
if (isset($_GET['pesan']) && is_string($_GET['pesan'])) {
    $pesan = $_GET['pesan'];
}

// Mengambil jadwal tutor
$jadwalList = $absensiController->getJadwalTutor($idUser);

$jadwalTerpilih = $idJadwal > 0
    ? $absensiController->getJadwalTerpilih($idUser, $idJadwal)
    : null;

// Mengambil daftar siswa
$daftarSiswa = $jadwalTerpilih
    ? $absensiController->getDaftarSiswa($idUser, $idJadwal)
    : [];

// ID siswa yang sedang diedit
$idEdit = (int) ($_GET['edit'] ?? 0);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Absensi Tutor - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=5">
    <link rel="stylesheet" href="/vanaraedu/public/css/tutor.css?v=7">
    <link rel="stylesheet" href="/vanaraedu/public/css/responsive-nav.css?v=1">
    <script src="/vanaraedu/public/js/responsive-nav.js?v=1" defer></script>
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
                    <p>
                        Pilih jadwal untuk mengisi, mengedit,
                        atau menghapus absensi siswa.
                    </p>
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

            <!-- PILIH JADWAL -->
            <form method="GET" action="absensi.php">

                <div class="form-group">

                    <label for="id_jadwal">Pilih Jadwal Kursus</label>

                    <select
                        name="id_jadwal"
                        id="id_jadwal"
                        class="form-control"
                        required
                    >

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
                        Waktu:
                        <?= e($jadwalTerpilih['jam_mulai']) ?>
                        -
                        <?= e($jadwalTerpilih['jam_selesai']) ?>
                    </p>

                </div>

                <?php if (!empty($daftarSiswa)): ?>

                    <div class="tutor-table-wrapper">

                        <table class="tutor-table">

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Siswa</th>
                                    <th>Status Kehadiran</th>
                                    <th>Keterangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($daftarSiswa as $index => $siswa): ?>

                                    <?php
                                    $idSiswa = (int) $siswa['id_siswa'];
                                    $sudahAbsen = $siswa['status_kehadiran'] !== null;
                                    $sedangEdit = $idEdit === $idSiswa && $sudahAbsen;

                                    $formId = $sedangEdit
                                        ? 'form-edit-' . $idSiswa
                                        : 'form-simpan-' . $idSiswa;
                                    ?>

                                    <tr>

                                        <td>
                                            <?= $index + 1 ?>
                                        </td>

                                        <td>
                                            <?= e($siswa['nama_lengkap']) ?>
                                        </td>

                                        <?php if ($sedangEdit): ?>

                                            <!-- STATUS EDIT -->
                                            <td>

                                                <select
                                                    name="status"
                                                    class="form-control"
                                                    form="<?= e($formId) ?>"
                                                    required
                                                >

                                                    <?php foreach (['Hadir', 'Izin', 'Sakit', 'Alfa'] as $status): ?>

                                                        <option
                                                            value="<?= e($status) ?>"
                                                            <?= $siswa['status_kehadiran'] === $status ? 'selected' : '' ?>
                                                        >
                                                            <?= e($status) ?>
                                                        </option>

                                                    <?php endforeach; ?>

                                                </select>

                                            </td>

                                            <!-- KETERANGAN EDIT -->
                                            <td>

                                                <input
                                                    type="text"
                                                    name="keterangan"
                                                    class="form-control"
                                                    form="<?= e($formId) ?>"
                                                    value="<?= e($siswa['keterangan']) ?>"
                                                    placeholder="Keterangan"
                                                >

                                            </td>

                                            <!-- AKSI EDIT -->
                                            <td>

                                                <form
                                                    id="<?= e($formId) ?>"
                                                    method="POST"
                                                    action="absensi.php?id_jadwal=<?= $idJadwal ?>"
                                                >

                                                    <input
                                                        type="hidden"
                                                        name="csrf_token"
                                                        value="<?= e($_SESSION['csrf_absensi']) ?>"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="id_jadwal"
                                                        value="<?= $idJadwal ?>"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="id_siswa"
                                                        value="<?= $idSiswa ?>"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="aksi"
                                                        value="edit"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="btn-simpan"
                                                    >
                                                        Simpan Perubahan
                                                    </button>

                                                </form>

                                                <a
                                                    href="absensi.php?id_jadwal=<?= $idJadwal ?>"
                                                    class="btn-batal-absensi"
                                                >
                                                    Batal
                                                </a>

                                            </td>

                                        <?php elseif ($sudahAbsen): ?>

                                            <!-- DATA ABSENSI -->
                                            <td>
                                                <?= e($siswa['status_kehadiran']) ?>
                                            </td>

                                            <td>
                                                <?= e($siswa['keterangan'] ?: '-') ?>
                                            </td>

                                            <!-- AKSI ABSENSI -->
                                            <td>

                                                <a
                                                    href="absensi.php?id_jadwal=<?= $idJadwal ?>&edit=<?= $idSiswa ?>"
                                                    class="btn-edit-absensi"
                                                >
                                                    Edit
                                                </a>

                                                <form
                                                    method="POST"
                                                    action="absensi.php?id_jadwal=<?= $idJadwal ?>"
                                                    class="form-aksi-absensi"
                                                    onsubmit="return confirm('Yakin ingin menghapus absensi siswa ini?');"
                                                >

                                                    <input
                                                        type="hidden"
                                                        name="csrf_token"
                                                        value="<?= e($_SESSION['csrf_absensi']) ?>"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="id_jadwal"
                                                        value="<?= $idJadwal ?>"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="id_siswa"
                                                        value="<?= $idSiswa ?>"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="aksi"
                                                        value="hapus"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="btn-hapus-absensi"
                                                    >
                                                        Hapus
                                                    </button>

                                                </form>

                                            </td>

                                        <?php else: ?>

                                            <!-- STATUS ABSENSI BARU -->
                                            <td>

                                                <select
                                                    name="status"
                                                    class="form-control"
                                                    form="<?= e($formId) ?>"
                                                    required
                                                >

                                                    <?php foreach (['Hadir', 'Izin', 'Sakit', 'Alfa'] as $status): ?>

                                                        <option value="<?= e($status) ?>">
                                                            <?= e($status) ?>
                                                        </option>

                                                    <?php endforeach; ?>

                                                </select>

                                            </td>

                                            <!-- KETERANGAN ABSENSI BARU -->
                                            <td>

                                                <input
                                                    type="text"
                                                    name="keterangan"
                                                    class="form-control"
                                                    form="<?= e($formId) ?>"
                                                    placeholder="Keterangan (opsional)"
                                                >

                                            </td>

                                            <!-- AKSI SIMPAN -->
                                            <td>

                                                <form
                                                    id="<?= e($formId) ?>"
                                                    method="POST"
                                                    action="absensi.php?id_jadwal=<?= $idJadwal ?>"
                                                >

                                                    <input
                                                        type="hidden"
                                                        name="csrf_token"
                                                        value="<?= e($_SESSION['csrf_absensi']) ?>"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="id_jadwal"
                                                        value="<?= $idJadwal ?>"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="id_siswa"
                                                        value="<?= $idSiswa ?>"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="aksi"
                                                        value="simpan"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="btn-simpan"
                                                    >
                                                        Simpan
                                                    </button>

                                                </form>

                                            </td>

                                        <?php endif; ?>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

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