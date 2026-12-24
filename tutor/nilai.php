
<?php

session_start();

if (
    !isset($_SESSION['id_user']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'tutor'
) {
    header("Location: /vanaraedu/login.php");
    exit;
}

require_once __DIR__ . "/../app/controllers/NilaiController.php";

$controller = new NilaiController();

$tutor = $controller->getProfilTutor($_SESSION['id_user']);

if (!$tutor) {
    die("Data profil tutor tidak ditemukan.");
}

$idTutor = (int) $tutor['id_tutor'];

// CSRF Token
if (empty($_SESSION['csrf_nilai'])) {
    $_SESSION['csrf_nilai'] = bin2hex(random_bytes(32));
}

// Fungsi keamanan output
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Pesan notifikasi
$pesan = $_SESSION['pesan_nilai'] ?? '';
$error = $_SESSION['error_nilai'] ?? '';

unset($_SESSION['pesan_nilai'], $_SESSION['error_nilai']);

// Data sementara untuk mempertahankan input form
$dataForm = [];

$jenisNilai = ['Tugas', 'Kuis', 'UTS', 'UAS', 'Praktik'];

// Proses tambah dan edit nilai
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validasi CSRF
        if (
            !isset($_POST['csrf_token']) ||
            !hash_equals($_SESSION['csrf_nilai'], $_POST['csrf_token'])
        ) {
            throw new Exception("Token keamanan tidak valid. Muat ulang halaman.");
        }

        // Ambil data form
        $data = [
            'id_pendaftaran' => $_POST['id_pendaftaran'] ?? '',
            'jenis_nilai' => $_POST['jenis_nilai'] ?? '',
            'nilai' => $_POST['nilai'] ?? '',
            'keterangan' => $_POST['keterangan'] ?? '',
            'tanggal_nilai' => $_POST['tanggal_nilai'] ?? ''
        ];

        // Simpan data form sementara
        $dataForm = $data;

        $idNilai = (int) ($_POST['id_nilai'] ?? 0);

        // Proses edit atau tambah nilai
        if ($idNilai > 0) {
            $berhasil = $controller->ubahNilaiTutor(
                $idNilai,
                $idTutor,
                $data
            );

            if (!$berhasil) {
                throw new Exception("Gagal memperbarui nilai siswa.");
            }

            $_SESSION['pesan_nilai'] = "Nilai berhasil diperbarui.";

        } else {
            $berhasil = $controller->simpanNilaiTutor(
                $idTutor,
                $data
            );

            if (!$berhasil) {
                throw new Exception("Gagal menyimpan nilai siswa.");
            }

            $_SESSION['pesan_nilai'] = "Nilai siswa berhasil ditambahkan.";
        }

        // Redirect agar refresh tidak mengirim ulang POST
        header("Location: nilai.php");
        exit;

    } catch (Throwable $ex) {
        $error = $ex->getMessage();
    }
}

// Ambil data siswa dan nilai milik tutor
$daftarSiswa = $controller->getSiswaTutor($idTutor);
$daftarNilai = $controller->getNilaiTutor($idTutor);

// Data edit
$dataEdit = null;
$idEdit = (int) ($_GET['edit'] ?? 0);

if ($idEdit > 0) {
    $dataEdit = $controller->getDetailNilaiTutor(
        $idEdit,
        $idTutor
    );

    if (!$dataEdit) {
        $error = "Data nilai tidak ditemukan atau tidak dapat diakses.";
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Nilai - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=5">
    <link rel="stylesheet" href="/vanaraedu/public/css/tutor.css?v=5">
    <link rel="stylesheet" href="/vanaraedu/public/css/responsive-nav.css?v=1">
    <script src="/vanaraedu/public/js/responsive-nav.js?v=1" defer></script>
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="brand">VanaraEdu</div>

        <p>Menu Utama</p>

        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="jadwal.php">📅 Jadwal Mengajar</a>
        <a href="kelas.php">📚 Kelas Saya</a>
        <a href="absensi.php">📝 Kelola Absensi</a>
        <a href="nilai.php" class="active">📊 Kelola Nilai</a>
        <a href="materi.php">📖 Kelola Materi</a>

        <p>Akun</p>

        <a href="profil.php">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>

    </aside>

    <!-- Konten utama -->
    <main class="main-content">

        <header class="topbar">

            <div>
                <h2>Kelola Nilai Siswa</h2>
                <p>Panel pengelolaan nilai siswa</p>
            </div>

            <div class="profile">
                👤 <?= e($tutor['nama_lengkap']); ?>
            </div>

        </header>

        <div class="tutor-page">

            <div class="content-box">

                <!-- Judul halaman -->
                <div class="tutor-page-heading">

                    <div>
                        <h2>Data Nilai Siswa</h2>
                        <p>Tambahkan dan kelola nilai siswa dari kursus yang Anda ajar.</p>
                    </div>

                </div>

                <!-- Notifikasi berhasil -->
                <?php if ($pesan): ?>
                    <div class="alert-success">
                        <?= e($pesan); ?>
                    </div>
                <?php endif; ?>

                <!-- Notifikasi kesalahan -->
                <?php if ($error): ?>
                    <div class="alert-error">
                        <?= e($error); ?>
                    </div>
                <?php endif; ?>

                <!-- Form tambah dan edit nilai -->
                <div class="form-section">

                    <h3>
                        <?= $dataEdit ? 'Edit Nilai Siswa' : 'Tambah Nilai Siswa'; ?>
                    </h3>

                    <form
                        method="POST"
                        action="nilai.php<?= $dataEdit ? '?edit=' . (int) $dataEdit['id_nilai'] : ''; ?>"
                    >

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= e($_SESSION['csrf_nilai']); ?>"
                        >

                        <input
                            type="hidden"
                            name="id_nilai"
                            value="<?= (int) ($dataEdit['id_nilai'] ?? 0); ?>"
                        >

                        <!-- Pilih siswa -->
                        <div class="form-group">

                            <label>Nama Siswa - Kursus</label>

                            <select
                                name="id_pendaftaran"
                                class="form-control"
                                required
                                <?= $dataEdit ? 'disabled' : ''; ?>
                            >

                                <option value="">-- Pilih Siswa --</option>

                                <?php foreach ($daftarSiswa as $s): ?>

                                    <option
                                        value="<?= (int) $s['id_pendaftaran']; ?>"
                                        <?= (int) (
                                            $dataForm['id_pendaftaran']
                                            ?? $dataEdit['id_pendaftaran']
                                            ?? 0
                                        ) === (int) $s['id_pendaftaran'] ? 'selected' : ''; ?>
                                    >
                                        <?= e($s['nama_lengkap']); ?>
                                        -
                                        <?= e($s['nama_kursus']); ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                            <?php if ($dataEdit): ?>

                                <input
                                    type="hidden"
                                    name="id_pendaftaran"
                                    value="<?= (int) $dataEdit['id_pendaftaran']; ?>"
                                >

                            <?php endif; ?>

                        </div>

                        <!-- Jenis nilai -->
                        <div class="form-group">

                            <label>Jenis Nilai</label>

                            <select
                                name="jenis_nilai"
                                class="form-control"
                                required
                            >

                                <option value="">-- Pilih Jenis Nilai --</option>

                                <?php foreach ($jenisNilai as $jenis): ?>

                                    <option
                                        value="<?= e($jenis); ?>"
                                        <?= (
                                            $dataForm['jenis_nilai']
                                            ?? $dataEdit['jenis_nilai']
                                            ?? ''
                                        ) === $jenis ? 'selected' : ''; ?>
                                    >
                                        <?= e($jenis); ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <!-- Nilai -->
                        <div class="form-group">

                            <label>Nilai (0-100)</label>

                            <input
                                type="number"
                                name="nilai"
                                class="form-control"
                                min="0"
                                max="100"
                                step="0.01"
                                required
                                value="<?= e(
                                    $dataForm['nilai']
                                    ?? $dataEdit['nilai']
                                    ?? ''
                                ); ?>"
                            >

                        </div>

                        <!-- Tanggal penilaian -->
                        <div class="form-group">

                            <label>Tanggal Penilaian</label>

                            <input
                                type="date"
                                name="tanggal_nilai"
                                class="form-control"
                                required
                                value="<?= e(
                                    $dataForm['tanggal_nilai']
                                    ?? $dataEdit['tanggal_nilai']
                                    ?? date('Y-m-d')
                                ); ?>"
                            >

                        </div>

                        <!-- Keterangan -->
                        <div class="form-group">

                            <label>Keterangan</label>

                            <textarea
                                name="keterangan"
                                class="form-control"
                                rows="3"
                                placeholder="Masukkan keterangan nilai (opsional)"
                            ><?= e(
                                $dataForm['keterangan']
                                ?? $dataEdit['keterangan']
                                ?? ''
                            ); ?></textarea>

                        </div>

                        <!-- Tombol aksi -->
                        <div class="form-actions">

                            <button type="submit" class="btn-simpan">
                                <?= $dataEdit ? 'Perbarui Nilai' : 'Simpan Nilai'; ?>
                            </button>

                            <?php if ($dataEdit): ?>

                                <a href="nilai.php" class="btn-secondary">
                                    Batal Edit
                                </a>

                            <?php endif; ?>

                        </div>

                    </form>

                </div>

                <!-- Daftar nilai -->
                <div class="tutor-page-heading">

                    <div>
                        <h3>Daftar Nilai Siswa</h3>
                        <p>Riwayat nilai yang telah diberikan kepada siswa.</p>
                    </div>

                    <div class="schedule-total">
                        Total Data Nilai: <?= count($daftarNilai); ?>
                    </div>

                </div>

                <div class="tutor-table-wrapper">

                    <table class="tutor-table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Siswa</th>
                                <th>Kursus</th>
                                <th>Jenis Nilai</th>
                                <th>Nilai</th>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (count($daftarNilai) > 0): ?>

                                <?php foreach ($daftarNilai as $index => $n): ?>

                                    <tr>

                                        <td><?= $index + 1; ?></td>

                                        <td>
                                            <?= e($n['nama_lengkap']); ?>
                                        </td>

                                        <td>
                                            <?= e($n['nama_kursus']); ?>
                                        </td>

                                        <td>
                                            <?= e($n['jenis_nilai']); ?>
                                        </td>

                                        <td>
                                            <strong>
                                                <?= e($n['nilai']); ?>
                                            </strong>
                                        </td>

                                        <td>
                                            <?= date(
                                                'd-m-Y',
                                                strtotime($n['tanggal_nilai'])
                                            ); ?>
                                        </td>

                                        <td>
                                            <?= e($n['keterangan'] ?? '-'); ?>
                                        </td>

                                        <td>

                                            <a
                                                href="nilai.php?edit=<?= (int) $n['id_nilai']; ?>"
                                                class="btn-edit"
                                            >
                                                Edit
                                            </a>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="8" class="empty-data">
                                        Belum ada data nilai siswa.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </main>

</body>
</html>