
<?php

session_start();

if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    header("Location: /vanaraedu/login.php");
    exit;
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/controllers/KelasController.php';

$database = new Database();
$db = $database->getConnection();

$kelasController = new KelasController($db);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e($value)
{
    return htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Permintaan tidak valid. Silakan coba lagi.'
        ];
        header("Location: /vanaraedu/admin/kelas.php");
        exit;
    }

    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'tambah') {
            $berhasil = $kelasController->tambahKelas($_POST);

            $_SESSION['flash'] = [
                'type' => $berhasil ? 'success' : 'error',
                'message' => $berhasil
                    ? 'Kelas berhasil ditambahkan.'
                    : 'Data kelas tidak valid. Periksa kembali isian Anda.'
            ];
        } elseif ($action === 'ubah') {
            $berhasil = $kelasController->ubahKelas(
                $_POST['id_kelas'] ?? 0,
                $_POST
            );

            $_SESSION['flash'] = [
                'type' => $berhasil ? 'success' : 'error',
                'message' => $berhasil
                    ? 'Data kelas berhasil diperbarui.'
                    : 'Data kelas gagal diperbarui.'
            ];
        } elseif ($action === 'hapus') {
            $berhasil = $kelasController->hapusKelas(
                $_POST['id_kelas'] ?? 0
            );

            $_SESSION['flash'] = [
                'type' => $berhasil ? 'success' : 'error',
                'message' => $berhasil
                    ? 'Kelas berhasil dihapus.'
                    : 'Kelas gagal dihapus.'
            ];
        }
    } catch (PDOException $error) {
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Kelas tidak dapat diproses. Pastikan data tidak sedang digunakan oleh jadwal.'
        ];
    }

    header("Location: /vanaraedu/admin/kelas.php");
    exit;
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$editKelas = null;

if (isset($_GET['edit'])) {
    $editKelas = $kelasController->getKelasById((int) $_GET['edit']);
}

$daftarKelas = $kelasController->getSemuaKelas();
$daftarKursus = $kelasController->getDaftarKursus();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kelas - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=10">
    <link rel="stylesheet" href="/vanaraedu/public/css/admin.css?v=10">
</head>

<body>

<aside class="sidebar">
    <div class="brand">VanaraEdu</div>

    <p>Menu Utama</p>

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="kursus.php">📚 Kelola Kursus</a>
    <a href="kelola_pengguna.php">👥 Kelola Pengguna</a>
    <a href="siswa.php">🎓 Data Siswa</a>
    <a href="tutor.php">👨‍🏫 Data Tutor</a>
    <a href="kelas.php" class="active">🏫 Kelola Kelas</a>
    <a href="jadwal.php">📅 Kelola Jadwal</a>
    <a href="pembayaran.php">💳 Pembayaran</a>

    <p>Akun</p>
    <a href="/vanaraedu/logout.php">🚪 Logout</a>
</aside>

<main class="main-content">

    <header class="topbar">
        <div>
            <h2>Kelola Kelas</h2>
            <p>Atur data kelas pembelajaran VanaraEdu.</p>
        </div>
    </header>

    <section class="content-box jadwal-page">

        <?php if ($flash): ?>
            <div class="alert-kelas <?= e($flash['type']) ?>">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>

        <div class="tutor-page-heading">
            <div>
                <h3><?= $editKelas ? 'Edit Kelas' : 'Tambah Kelas' ?></h3>
                <p>Masukkan informasi kelas yang akan digunakan.</p>
            </div>
        </div>

        <form method="POST" class="form-kelas">

            <input type="hidden" name="csrf_token"
                   value="<?= e($_SESSION['csrf_token']) ?>">

            <input type="hidden" name="action"
                   value="<?= $editKelas ? 'ubah' : 'tambah' ?>">

            <?php if ($editKelas): ?>
                <input type="hidden" name="id_kelas"
                       value="<?= (int) $editKelas['id_kelas'] ?>">
            <?php endif; ?>

            <div class="form-group-kelas">
                <label>Nama Kelas</label>
                <input
                    type="text"
                    name="nama_kelas"
                    maxlength="10"
                    placeholder="Contoh: KLS01"
                    value="<?= e($editKelas['nama_kelas'] ?? '') ?>"
                    required
                >
            </div>

            <div class="form-group-kelas">
                <label>Pilih Kursus</label>
                <select name="id_kursus" required>
                    <option value="">-- Pilih Kursus --</option>

                    <?php foreach ($daftarKursus as $kursus): ?>
                        <option
                            value="<?= (int) $kursus['id_kursus'] ?>"
                            <?= (string) ($editKelas['id_kursus'] ?? '') ===
                                (string) $kursus['id_kursus'] ? 'selected' : '' ?>
                        >
                            <?= e($kursus['nama_kursus']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group-kelas">
                <label>Kapasitas Siswa</label>
                <input
                    type="number"
                    name="kapasitas"
                    min="1"
                    placeholder="Contoh: 15"
                    value="<?= e($editKelas['kapasitas'] ?? '') ?>"
                    required
                >
            </div>

            <div class="form-group-kelas">
                <label>Status Kelas</label>
                <select name="status" required>
                    <option value="Aktif"
                        <?= ($editKelas['status'] ?? 'Aktif') === 'Aktif' ? 'selected' : '' ?>>
                        Aktif
                    </option>
                    <option value="Nonaktif"
                        <?= ($editKelas['status'] ?? '') === 'Nonaktif' ? 'selected' : '' ?>>
                        Nonaktif
                    </option>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <?= $editKelas ? 'Simpan Perubahan' : 'Tambah Kelas' ?>
                </button>

                <?php if ($editKelas): ?>
                    <a href="kelas.php" class="btn-secondary">Batal</a>
                <?php endif; ?>
            </div>

        </form>

        <div class="tutor-page-heading">
            <div>
                <h3>Daftar Kelas</h3>
                <p>Seluruh kelas yang tersedia di VanaraEdu.</p>
            </div>

            <div class="schedule-total">
                <?= count($daftarKelas) ?> Kelas
            </div>
        </div>

        <div class="tutor-table-wrapper">
            <table class="tutor-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kelas</th>
                        <th>Nama Kursus</th>
                        <th>Kapasitas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($daftarKelas)): ?>
                        <?php $no = 1; ?>

                        <?php foreach ($daftarKelas as $data): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= e($data['nama_kelas']) ?></td>
                                <td><?= e($data['nama_kursus'] ?? 'Belum ditentukan') ?></td>
                                <td><?= (int) $data['kapasitas'] ?> siswa</td>

                                <td>
                                    <span class="status-badge <?= strtolower(e($data['status'])) ?>">
                                        <?= e($data['status']) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="aksi-kelas">

                                        <a
                                            href="kelas.php?edit=<?= (int) $data['id_kelas'] ?>"
                                            class="btn-edit-kelas"
                                        >
                                            Edit
                                        </a>

                                        <form method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">

                                            <input type="hidden" name="csrf_token"
                                                   value="<?= e($_SESSION['csrf_token']) ?>">

                                            <input type="hidden" name="action"
                                                   value="hapus">

                                            <input type="hidden" name="id_kelas"
                                                   value="<?= (int) $data['id_kelas'] ?>">

                                            <button type="submit" class="btn-delete-kelas">
                                                Hapus
                                            </button>

                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="empty-data">
                                Belum ada data kelas.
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