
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
require_once __DIR__ . '/../app/controllers/TutorController.php';

$database = new Database();
$db = $database->getConnection();

$controller = new TutorController($db);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$pesan = null;
$hasil = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        exit('Permintaan tidak valid. Silakan muat ulang halaman.');
    }

    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'tambah') {
        $hasil = $controller->simpanTutor($_POST);
    } elseif ($aksi === 'edit') {
        $hasil = $controller->ubahTutor($_POST['id_tutor'] ?? 0, $_POST);
    } elseif ($aksi === 'hapus') {
        $hasil = $controller->hapusTutor($_POST['id_tutor'] ?? 0);
    } else {
        $hasil = [
            'success' => false,
            'message' => 'Aksi tidak dikenali.'
        ];
    }

    $_SESSION['flash_tutor'] = $hasil['message'];

    header("Location: tutor.php");
    exit;
}

$pesan = $_SESSION['flash_tutor'] ?? null;
unset($_SESSION['flash_tutor']);

$daftarTutor = $controller->getSemuaTutor();

$dataEdit = null;

if (isset($_GET['edit'])) {
    $idEdit = (int) $_GET['edit'];

    if ($idEdit > 0) {
        $dataEdit = $controller->getTutorById($idEdit);

        if (!$dataEdit) {
            $pesan = 'Data tutor tidak ditemukan.';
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

    <title>Data Tutor - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css">
    <link rel="stylesheet" href="/vanaraedu/public/css/admin.css">
    <link rel="stylesheet" href="/vanaraedu/public/css/responsive-nav.css?v=1">

    <script src="/vanaraedu/public/js/responsive-nav.js?v=1" defer></script>
</head>

<body>

    <aside class="sidebar" id="adminSidebar">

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

        <a href="tutor.php" class="active">
            👨‍🏫 Data Tutor
        </a>

        <a href="jadwal.php">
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
                <h2>Data Tutor</h2>
                <p>Pengelolaan informasi tutor VanaraEdu.</p>
            </div>

            <div class="profile">
                👤 <?= e($username) ?>
            </div>

        </header>

        <section class="tutor-page">

            <?php if ($pesan): ?>
                <div class="alert-tutor">
                    <?= e($pesan) ?>
                </div>
            <?php endif; ?>

            <!-- FORM DATA TUTOR -->
            <div class="tutor-page-heading">
                <div>
                    <h3>
                        <?= $dataEdit ? 'Edit Data Tutor' : 'Tambah Data Tutor' ?>
                    </h3>

                    <p>
                        <?= $dataEdit
                            ? 'Perbarui informasi tutor yang dipilih.'
                            : 'Masukkan informasi akun dan data tutor baru.' ?>
                    </p>
                </div>
            </div>

            <form
                method="POST"
                action="tutor.php"
                class="form-tutor"
            >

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
                        name="id_tutor"
                        value="<?= (int) $dataEdit['id_tutor'] ?>"
                    >
                <?php endif; ?>

                <?php if (!$dataEdit): ?>
                    <div class="form-group-tutor">
                        <label for="id_user">ID User</label>

                        <input
                            type="number"
                            id="id_user"
                            name="id_user"
                            min="1"
                            placeholder="Masukkan ID akun user"
                            required
                        >
                    </div>
                <?php endif; ?>

                <div class="form-group-tutor">
                    <label for="nama_lengkap">Nama Lengkap Tutor</label>

                    <input
                        type="text"
                        id="nama_lengkap"
                        name="nama_lengkap"
                        value="<?= e($dataEdit['nama_lengkap'] ?? '') ?>"
                        placeholder="Masukkan nama lengkap tutor"
                        required
                    >
                </div>

                <div class="form-group-tutor">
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

                <div class="form-group-tutor">
                    <label for="keahlian">Keahlian</label>

                    <input
                        type="text"
                        id="keahlian"
                        name="keahlian"
                        value="<?= e($dataEdit['keahlian'] ?? '') ?>"
                        placeholder="Contoh: Matematika"
                        required
                    >
                </div>

                <div class="form-actions-tutor">

                    <button type="submit" class="btn-simpan-tutor">
                        <?= $dataEdit ? 'Simpan Perubahan' : 'Tambah Tutor' ?>
                    </button>

                    <?php if ($dataEdit): ?>
                        <a href="tutor.php" class="btn-batal-tutor">
                            Batal
                        </a>
                    <?php endif; ?>

                </div>

            </form>

            <!-- TABEL DATA TUTOR -->
            <div class="tutor-page-heading tutor-table-heading">
                <div>
                    <h3>Daftar Tutor</h3>
                    <p>Informasi seluruh tutor yang terdaftar di VanaraEdu.</p>
                </div>
            </div>

            <div class="tutor-table-wrapper">

                <table class="tutor-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Tutor</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>No. Telepon</th>
                            <th>Keahlian</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($daftarTutor)): ?>

                            <?php $no = 1; ?>

                            <?php foreach ($daftarTutor as $tutor): ?>

                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td>
                                        <?= e($tutor['nama_lengkap']) ?>
                                    </td>

                                    <td>
                                        <?= e($tutor['username']) ?>
                                    </td>

                                    <td>
                                        <?= e($tutor['email']) ?>
                                    </td>

                                    <td>
                                        <?= e($tutor['no_telepon']) ?>
                                    </td>

                                    <td>
                                        <?= e($tutor['keahlian']) ?>
                                    </td>

                                    <td>
                                        <span class="status-tutor">
                                            <?= e($tutor['status']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <div class="aksi-tutor">

                                            <a
                                                href="tutor.php?edit=<?= (int) $tutor['id_tutor'] ?>"
                                                class="btn-edit-tutor"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                method="POST"
                                                action="tutor.php"
                                                onsubmit="return confirm('Yakin ingin menghapus data tutor ini?')"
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
                                                    name="id_tutor"
                                                    value="<?= (int) $tutor['id_tutor'] ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    class="btn-hapus-tutor"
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
                                <td colspan="8" class="empty-tutor">
                                    Belum ada data tutor.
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