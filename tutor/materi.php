
<?php
session_start();

if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'tutor'
) {
    header("Location: /vanaraedu/login.php");
    exit;
}

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../app/controllers/MateriController.php";

$database = new Database();
$conn = $database->getConnection();

$materiController = new MateriController($conn);

$idUser = (int) $_SESSION['id_user'];

$kursus = $materiController->getKursusTutor($idUser);
$daftarMateri = $materiController->getMateriTutor($idUser);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['ubah_status_materi'])
) {
    try {
        if (
            !isset($_POST['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
        ) {
            throw new Exception(
                'Permintaan tidak valid. Silakan muat ulang halaman.'
            );
        }

        $idMateri = (int) ($_POST['id_materi'] ?? 0);
        $status = $_POST['status'] ?? '';

        $hasil = $materiController->ubahStatusMateriTutor(
            $idUser,
            $idMateri,
            $status
        );

        if (empty($hasil['success'])) {
            throw new Exception(
                $hasil['message'] ?? 'Status materi gagal diubah.'
            );
        }

        $_SESSION['flash_materi'] = [
            'jenis' => 'success',
            'pesan' => $hasil['message']
        ];

    } catch (Throwable $e) {
        $_SESSION['flash_materi'] = [
            'jenis' => 'danger',
            'pesan' => $e->getMessage()
        ];
    }

    header("Location: materi.php");
    exit;
}

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['hapus_materi'])
) {
    try {
        if (
            !isset($_POST['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
        ) {
            throw new Exception(
                'Permintaan tidak valid. Silakan muat ulang halaman.'
            );
        }

        $idMateri = (int) ($_POST['id_materi'] ?? 0);

        $hasil = $materiController->hapusMateriTutor(
            $idUser,
            $idMateri
        );

        if (empty($hasil['success'])) {
            throw new Exception(
                $hasil['message'] ?? 'Materi gagal dihapus.'
            );
        }

        $_SESSION['flash_materi'] = [
            'jenis' => 'success',
            'pesan' => $hasil['message']
        ];

    } catch (Throwable $e) {
        $_SESSION['flash_materi'] = [
            'jenis' => 'danger',
            'pesan' => $e->getMessage()
        ];
    }

    header("Location: materi.php");
    exit;
}

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['tambah_materi'])
) {
    try {
        if (
            !isset($_POST['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
        ) {
            throw new Exception(
                'Permintaan tidak valid. Silakan muat ulang halaman.'
            );
        }

        $data = [
            'id_kursus' => (int) ($_POST['id_kursus'] ?? 0),
            'judul_materi' => trim($_POST['judul_materi'] ?? ''),
            'jenis_materi' => $_POST['jenis_materi'] ?? '',
            'deskripsi_materi' => trim($_POST['deskripsi_materi'] ?? ''),
            'isi_materi_input' => trim($_POST['isi_materi'] ?? ''),
            'link_materi_input' => trim($_POST['link_materi'] ?? '')
        ];

        $hasil = $materiController->tambahMateriTutor(
            $idUser,
            $data,
            $_FILES['file_materi'] ?? null
        );

        if (empty($hasil['success'])) {
            throw new Exception(
                $hasil['message'] ?? 'Materi gagal disimpan.'
            );
        }

        $_SESSION['flash_materi'] = [
            'jenis' => 'success',
            'pesan' => $hasil['message'] ?? 'Materi berhasil ditambahkan!'
        ];

    } catch (Throwable $e) {
        $_SESSION['flash_materi'] = [
            'jenis' => 'danger',
            'pesan' => $e->getMessage()
        ];
    }

    header("Location: materi.php");
    exit;
}

$pesan = $_SESSION['flash_materi'] ?? null;
unset($_SESSION['flash_materi']);

function e($value)
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Materi - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=6">
    <link rel="stylesheet" href="/vanaraedu/public/css/tutor.css?v=11">
    <link rel="stylesheet" href="/vanaraedu/public/css/responsive-nav.css?v=2">
    <script src="/vanaraedu/public/js/responsive-nav.js?v=1" defer></script>
</head>

<body>

    <aside class="sidebar">
        <div class="brand">VanaraEdu</div>

        <p>Menu Utama</p>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="jadwal.php">📅 Jadwal Mengajar</a>
        <a href="kelas.php">📚 Kelas Saya</a>
        <a href="materi.php" class="active">📖 Kelola Materi</a>
        <a href="absensi.php">📝 Kelola Absensi</a>
        <a href="nilai.php">📊 Kelola Nilai</a>

        <p>Akun</p>
        <a href="profil.php">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <h2>Kelola Materi</h2>
                <p>Tambah dan kelola materi pembelajaran kursus</p>
            </div>

            <div class="profile">
                <?= e($_SESSION['username'] ?? 'Tutor') ?>
            </div>
        </header>

        <section class="content-box materi-page">

            <h3>Tambah Materi Pembelajaran</h3>
            <p>Masukkan materi pembelajaran untuk kursus yang kamu ajar.</p>

            <?php if ($pesan): ?>
                <div class="alert-materi <?= e($pesan['jenis']) ?>">
                    <?= e($pesan['pesan']) ?>
                </div>
            <?php endif; ?>

            <?php if (count($kursus) > 0): ?>

                <form method="POST" enctype="multipart/form-data" class="form-materi">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e($_SESSION['csrf_token']) ?>"
                    >

                    <div class="form-group">
                        <label for="id_kursus">Pilih Kursus</label>
                        <select name="id_kursus" id="id_kursus" required>
                            <option value="">-- Pilih Kursus --</option>

                            <?php foreach ($kursus as $item): ?>
                                <option value="<?= (int) $item['id_kursus'] ?>">
                                    <?= e($item['nama_kursus']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label for="judul_materi">Judul Materi</label>
                        <input
                            type="text"
                            name="judul_materi"
                            id="judul_materi"
                            maxlength="100"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="deskripsi_materi">Deskripsi Materi</label>
                        <textarea
                            name="deskripsi_materi"
                            id="deskripsi_materi"
                            rows="3"
                        ></textarea>
                    </div>

                    <div class="form-group">
                        <label for="jenis_materi">Jenis Materi</label>
                        <select name="jenis_materi" id="jenis_materi" required>
                            <option value="">-- Pilih Jenis Materi --</option>
                            <option value="Teks">Teks</option>
                            <option value="File">File</option>
                            <option value="Link">Link</option>
                        </select>
                    </div>

                    <div class="form-group bagian-jenis" id="bagian-teks">
                        <label for="isi_materi">Isi Materi</label>
                        <textarea
                            name="isi_materi"
                            id="isi_materi"
                            rows="6"
                        ></textarea>
                    </div>

                    <div class="form-group bagian-jenis" id="bagian-file">
                        <label for="file_materi">Upload File Materi</label>
                        <input
                            type="file"
                            name="file_materi"
                            id="file_materi"
                            accept=".pdf,.ppt,.pptx,.doc,.docx"
                        >
                        <small>Format PDF, PPT, PPTX, DOC, DOCX. Maksimal 10 MB.</small>
                    </div>

                    <div class="form-group bagian-jenis" id="bagian-link">
                        <label for="link_materi">Link Materi</label>
                        <input
                            type="url"
                            name="link_materi"
                            id="link_materi"
                            placeholder="https://..."
                        >
                    </div>

                    <button type="submit" name="tambah_materi" class="btn-dashboard">
                        Simpan Materi
                    </button>

                </form>

            <?php else: ?>

                <div class="alert-materi danger">
                    Belum ada kursus yang ditugaskan kepada akun tutor ini.
                </div>

            <?php endif; ?>

        </section>

        <section class="content-box materi-page">

            <h3>Daftar Materi Kursus</h3>
            <p>Daftar materi yang telah ditambahkan ke kursus yang kamu ajar.</p>

            <div class="tutor-table-wraper">
                <table class="tabel-materi">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Kursus</th>
                            <th>Judul Materi</th>
                            <th>Jenis</th>
                            <th>Tanggal Upload</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (count($daftarMateri) > 0): ?>

                            <?php $no = 1; ?>

                            <?php foreach ($daftarMateri as $data): ?>

                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td><?= e($data['nama_kursus']) ?></td>

                                    <td><?= e($data['judul_materi']) ?></td>

                                    <td><?= e($data['jenis_materi']) ?></td>

                                    <td>
                                        <?= !empty($data['tanggal_upload'])
                                            ? date('d-m-Y H:i', strtotime($data['tanggal_upload']))
                                            : '-' ?>
                                    </td>

                                    <td>
                                        <span class="status-materi <?= strtolower(e($data['status'])) ?>">
                                            <?= e($data['status']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <div class="aksi-materi">

                                            <a
                                                href="edit-materi.php?id=<?= (int) $data['id_materi'] ?>"
                                                class="btn-edit"
                                            >
                                                Edit
                                            </a>

                                            <!-- Tombol Aktifkan / Nonaktifkan -->
                                            <form method="POST">

                                                <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?= e($_SESSION['csrf_token']) ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="id_materi"
                                                    value="<?= (int) $data['id_materi'] ?>"
                                                >

                                                <?php if ($data['status'] === 'Aktif'): ?>

                                                    <input type="hidden" name="status" value="Nonaktif">

                                                    <button
                                                        type="submit"
                                                        name="ubah_status_materi"
                                                        class="btn-hapus-materi"
                                                        onclick="return confirm('Apakah kamu yakin ingin menonaktifkan materi ini?')"
                                                    >
                                                        Nonaktifkan
                                                    </button>

                                                <?php else: ?>

                                                    <input type="hidden" name="status" value="Aktif">

                                                    <button
                                                        type="submit"
                                                        name="ubah_status_materi"
                                                        class="btn-edit"
                                                        onclick="return confirm('Apakah kamu yakin ingin mengaktifkan kembali materi ini?')"
                                                    >
                                                        Aktifkan
                                                    </button>

                                                <?php endif; ?>

                                            </form>

                                            <!-- Tombol Hapus -->
                                            <form
                                                method="POST"
                                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus materi ini?')"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?= e($_SESSION['csrf_token']) ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="id_materi"
                                                    value="<?= (int) $data['id_materi'] ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    name="hapus_materi"
                                                    class="btn-hapus-materi"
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
                                <td colspan="7" class="empty">
                                    Belum ada materi pembelajaran.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>
            </div>

        </section>

    </main>

    <script src="/vanaraedu/public/js/materi.js?v=1"></script>

</body>
</html>