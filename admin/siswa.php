
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    header("Location: /vanaraedu/login.php");
    exit;
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/controllers/SiswaController.php';

$database = new Database();
$db = $database->getConnection();

$controller = new SiswaController($db);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Permintaan tidak valid. Silakan muat ulang halaman.');
    }

    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'tambah') {
        $hasil = $controller->simpanSiswa($_POST);
    } elseif ($aksi === 'edit') {
        $hasil = $controller->ubahSiswa($_POST['id_siswa'] ?? 0, $_POST);
    } elseif ($aksi === 'hapus') {
        $hasil = $controller->hapusSiswa($_POST['id_siswa'] ?? 0);
    } else {
        $hasil = [
            'success' => false,
            'message' => 'Aksi tidak dikenali.'
        ];
    }

    $_SESSION['flash_siswa'] = $hasil['message'];

    header("Location: siswa.php");
    exit;
}

$pesan = $_SESSION['flash_siswa'] ?? null;
unset($_SESSION['flash_siswa']);

$daftarSiswa = $controller->getSemuaSiswa();

$dataEdit = null;

if (isset($_GET['edit'])) {
    $idEdit = (int) $_GET['edit'];

    if ($idEdit > 0) {
        $dataEdit = $controller->getSiswaById($idEdit);

        if (!$dataEdit) {
            $pesan = 'Data siswa tidak ditemukan.';
        }
    }
}

$username = $_SESSION['username'] ?? 'Admin';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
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

            <?php if ($pesan): ?>
                <div class="alert">
                    <?= e($pesan) ?>
                </div>
            <?php endif; ?>

            <div class="content-box">

                <h3><?= $dataEdit ? 'Edit Data Siswa' : 'Tambah Data Siswa' ?></h3>

                <form method="POST" action="siswa.php">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e($_SESSION['csrf_token']) ?>"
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
                                <label>ID User</label>
                                <input
                                    type="number"
                                    name="id_user"
                                    min="1"
                                    placeholder="Masukkan ID akun siswa"
                                    required
                                >
                            </div>
                        <?php endif; ?>

                        <div class="form-group">
                            <label>ID Orang Tua</label>
                            <input
                                type="number"
                                name="id_orangtua"
                                min="1"
                                value="<?= e($dataEdit['id_orangtua'] ?? '') ?>"
                                placeholder="Masukkan ID orang tua jika ada"
                            >
                        </div>

                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input
                                type="text"
                                name="nama_lengkap"
                                value="<?= e($dataEdit['nama_lengkap'] ?? '') ?>"
                                placeholder="Masukkan nama lengkap"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label>Tanggal Lahir</label>
                            <input
                                type="date"
                                name="tanggal_lahir"
                                value="<?= e($dataEdit['tanggal_lahir'] ?? '') ?>"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label>Nomor Telepon</label>
                            <input
                                type="text"
                                name="no_telepon"
                                value="<?= e($dataEdit['no_telepon'] ?? '') ?>"
                                placeholder="Masukkan nomor telepon"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label>Alamat</label>
                            <input
                                type="text"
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
                            <a href="siswa.php" class="btn-secondary">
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
                                        <td><?= $no++ ?></td>
                                        <td><?= e($siswa['nama_lengkap']) ?></td>
                                        <td><?= e($siswa['username']) ?></td>
                                        <td><?= e($siswa['email']) ?></td>
                                        <td><?= e($siswa['tanggal_lahir']) ?></td>
                                        <td><?= e($siswa['no_telepon']) ?></td>
                                        <td><?= e($siswa['alamat']) ?></td>
                                        <td>
                                            <span class="status-jadwal">
                                                <?= e($siswa['status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">

                                                <a
                                                    href="siswa.php?edit=<?= e($siswa['id_siswa']) ?>"
                                                    class="btn-edit"
                                                >
                                                    Edit
                                                </a>

                                                <form
                                                    method="POST"
                                                    action="siswa.php"
                                                    onsubmit="return confirm('Yakin ingin menghapus data siswa ini?')"
                                                >

                                                    <input
                                                        type="hidden"
                                                        name="csrf_token"
                                                        value="<?= e($_SESSION['csrf_token']) ?>"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="aksi"
                                                        value="hapus"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="id_siswa"
                                                        value="<?= e($siswa['id_siswa']) ?>"
                                                    >

                                                    <button type="submit" class="btn-delete">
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