
<?php
session_start();

require_once "../config/Database.php";
require_once "../app/models/Kursus.php";

// Hanya Admin yang boleh mengakses
if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    header("Location: /vanaraedu/login.php");
    exit;
}

$database = new Database();
$conn = $database->getConnection();

$kursusModel = new Kursus($conn);

$pesan = "";
$jenisPesan = "";

// Token keamanan form
if (empty($_SESSION['csrf_kursus'])) {
    $_SESSION['csrf_kursus'] = bin2hex(random_bytes(32));
}

// Memproses form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        if (
            !isset($_POST['csrf_token']) ||
            !hash_equals($_SESSION['csrf_kursus'], $_POST['csrf_token'])
        ) {
            throw new Exception("Permintaan tidak valid.");
        }

        $aksi = $_POST['aksi'] ?? '';

        // Tambah kursus
        if ($aksi === 'tambah') {

            $nama = trim($_POST['nama_kursus'] ?? '');
            $deskripsi = trim($_POST['deskripsi'] ?? '');
            $harga = $_POST['harga'] ?? '';

            if ($nama === '' || $deskripsi === '' || $harga === '') {
                throw new Exception("Semua data wajib diisi.");
            }

            if (strlen($nama) > 50) {
                throw new Exception("Nama kursus maksimal 50 karakter.");
            }

            if (!is_numeric($harga) || $harga < 0 || $harga > 99999999.99) {
                throw new Exception("Harga kursus tidak valid.");
            }

            $kursusModel->create($nama, $deskripsi, $harga);

            $pesan = "Kursus berhasil ditambahkan!";
            $jenisPesan = "success";
        }

        // Edit kursus
        elseif ($aksi === 'edit') {

            $id = (int)($_POST['id_kursus'] ?? 0);
            $nama = trim($_POST['nama_kursus'] ?? '');
            $deskripsi = trim($_POST['deskripsi'] ?? '');
            $harga = $_POST['harga'] ?? '';

            if ($id <= 0 || $nama === '' || $deskripsi === '' || $harga === '') {
                throw new Exception("Data kursus belum lengkap.");
            }

            if (strlen($nama) > 50) {
                throw new Exception("Nama kursus maksimal 50 karakter.");
            }

            if (!is_numeric($harga) || $harga < 0 || $harga > 99999999.99) {
                throw new Exception("Harga kursus tidak valid.");
            }

            if (!$kursusModel->getById($id)) {
                throw new Exception("Data kursus tidak ditemukan.");
            }

            $kursusModel->update($id, $nama, $deskripsi, $harga);

            $pesan = "Data kursus berhasil diperbarui!";
            $jenisPesan = "success";
        }

        // Aktifkan atau nonaktifkan kursus
        elseif ($aksi === 'status') {

            $id = (int)($_POST['id_kursus'] ?? 0);
            $status = $_POST['status'] ?? '';

            if ($id <= 0 || !$kursusModel->getById($id)) {
                throw new Exception("Data kursus tidak ditemukan.");
            }

            if (!in_array($status, ['Aktif', 'Nonaktif'], true)) {
                throw new Exception("Status tidak valid.");
            }

            $kursusModel->updateStatus($id, $status);

            $pesan = "Status kursus berhasil diubah!";
            $jenisPesan = "success";
        }

        else {
            throw new Exception("Aksi tidak dikenal.");
        }

    } catch (Exception $e) {
        $pesan = $e->getMessage();
        $jenisPesan = "danger";
    }
}

// Mengambil data kursus
$daftarKursus = $kursusModel->getAll();

// Mengambil data untuk diedit
$dataEdit = null;

if (isset($_GET['edit'])) {
    $idEdit = (int)$_GET['edit'];

    if ($idEdit > 0) {
        $dataEdit = $kursusModel->getById($idEdit);
    }
}

// Fungsi mengamankan tampilan
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Kursus - VanaraEdu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Kelola Data Kursus</h2>
            <p class="text-muted mb-0">
                Pengelolaan informasi kursus VanaraEdu.
            </p>
        </div>

        <a href="dashboard.php" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <?php if ($pesan !== ''): ?>
        <div class="alert alert-<?= e($jenisPesan) ?>">
            <?= e($pesan) ?>
        </div>
    <?php endif; ?>

    <!-- FORM TAMBAH / EDIT -->
    <div class="card shadow-sm mb-4">

        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <?= $dataEdit ? 'Edit Data Kursus' : 'Tambah Kursus Baru' ?>
            </h5>
        </div>

        <div class="card-body">

            <form method="POST">

                <input type="hidden" name="csrf_token"
                       value="<?= e($_SESSION['csrf_kursus']) ?>">

                <?php if ($dataEdit): ?>
                    <input type="hidden" name="aksi" value="edit">
                    <input type="hidden" name="id_kursus"
                           value="<?= e($dataEdit['id_kursus']) ?>">
                <?php else: ?>
                    <input type="hidden" name="aksi" value="tambah">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Nama Kursus</label>

                    <input type="text"
                           name="nama_kursus"
                           class="form-control"
                           maxlength="50"
                           value="<?= e($dataEdit['nama_kursus'] ?? '') ?>"
                           placeholder="Contoh: Pemrograman Web"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Kursus</label>

                    <textarea name="deskripsi"
                              class="form-control"
                              rows="4"
                              required><?= e($dataEdit['deskripsi'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga Kursus (Rp)</label>

                    <input type="number"
                           name="harga"
                           class="form-control"
                           min="0"
                           max="99999999.99"
                           step="0.01"
                           value="<?= e($dataEdit['harga'] ?? '') ?>"
                           placeholder="Contoh: 250000"
                           required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <?= $dataEdit ? 'Simpan Perubahan' : 'Tambah Kursus' ?>
                </button>

                <?php if ($dataEdit): ?>
                    <a href="kursus.php" class="btn btn-secondary">
                        Batal
                    </a>
                <?php endif; ?>

            </form>

        </div>
    </div>

    <!-- TABEL DAFTAR KURSUS -->
    <div class="card shadow-sm">

        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Daftar Kursus</h5>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Nama Kursus</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (count($daftarKursus) > 0): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($daftarKursus as $k): ?>

                        <tr>
                            <td><?= $no++ ?></td>

                            <td><?= e($k['nama_kursus']) ?></td>

                            <td><?= e($k['deskripsi']) ?></td>

                            <td>
                                Rp <?= number_format((float)$k['harga'], 0, ',', '.') ?>
                            </td>

                            <td>
                                <?php if ($k['status'] === 'Aktif'): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Nonaktif</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <div class="d-flex gap-2 flex-wrap">

                                    <a href="kursus.php?edit=<?= e($k['id_kursus']) ?>"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          onsubmit="return confirm('Yakin ingin mengubah status kursus ini?');">

                                        <input type="hidden" name="csrf_token"
                                               value="<?= e($_SESSION['csrf_kursus']) ?>">

                                        <input type="hidden" name="aksi" value="status">

                                        <input type="hidden" name="id_kursus"
                                               value="<?= e($k['id_kursus']) ?>">

                                        <input type="hidden" name="status"
                                               value="<?= $k['status'] === 'Aktif' ? 'Nonaktif' : 'Aktif' ?>">

                                        <button type="submit"
                                                class="btn btn-sm <?= $k['status'] === 'Aktif' ? 'btn-danger' : 'btn-success' ?>">
                                            <?= $k['status'] === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan' ?>
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada data kursus.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>