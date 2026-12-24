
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
$idMateri = (int) ($_GET['id'] ?? $_POST['id_materi'] ?? 0);

if ($idMateri <= 0) {
    header("Location: materi.php");
    exit;
}

/*
 * Ambil materi sekaligus pastikan materi tersebut
 * memang berada pada kursus yang diajar tutor.
 */
$materi = $materiController->getDetailMateri($idMateri);

if (!$materi) {
    header("Location: materi.php");
    exit;
}

$materiMilikTutor = $conn->prepare("
    SELECT m.id_materi
    FROM materi m
    WHERE m.id_materi = :id_materi
      AND EXISTS (
          SELECT 1
          FROM jadwal j
          JOIN tutor t ON j.id_tutor = t.id_tutor
          WHERE j.id_kursus = m.id_kursus
            AND t.id_user = :id_user
      )
    LIMIT 1
");

$materiMilikTutor->execute([
    ':id_materi' => $idMateri,
    ':id_user' => $idUser
]);

if (!$materiMilikTutor->fetch(PDO::FETCH_ASSOC)) {
    header("Location: materi.php");
    exit;
}

$kursus = $materiController->getKursusTutor($idUser);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$pesan = null;

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['ubah_materi'])
) {
    try {
        if (
            !isset($_POST['csrf_token']) ||
            !hash_equals(
                $_SESSION['csrf_token'],
                $_POST['csrf_token']
            )
        ) {
            throw new Exception(
                'Permintaan tidak valid. Silakan muat ulang halaman.'
            );
        }

        $data = [
            'id_kursus' => (int) ($_POST['id_kursus'] ?? 0),
            'judul_materi' => trim($_POST['judul_materi'] ?? ''),
            'jenis_materi' => $_POST['jenis_materi'] ?? '',
            'deskripsi_materi' => trim(
                $_POST['deskripsi_materi'] ?? ''
            ),
            'isi_materi_input' => trim(
                $_POST['isi_materi'] ?? ''
            ),
            'link_materi_input' => trim(
                $_POST['link_materi'] ?? ''
            )
        ];

        $hasil = $materiController->ubahMateriTutor(
            $idUser,
            $idMateri,
            $data,
            $_FILES['file_materi'] ?? null
        );

        if (empty($hasil['success'])) {
            throw new Exception($hasil['message']);
        }

        $_SESSION['flash_materi'] = [
            'jenis' => 'success',
            'pesan' => $hasil['message']
        ];

        header("Location: materi.php");
        exit;

    } catch (Throwable $e) {
        $pesan = [
            'jenis' => 'danger',
            'pesan' => $e->getMessage()
        ];
    }

    /*
     * Pertahankan nilai yang sudah diisi
     * jika validasi atau penyimpanan gagal.
     */
    if (isset($data)) {
        $materi['id_kursus'] = $data['id_kursus'];
        $materi['judul_materi'] = $data['judul_materi'];
        $materi['jenis_materi'] = $data['jenis_materi'];
        $materi['deskripsi_materi'] = $data['deskripsi_materi'];

        if ($data['jenis_materi'] === 'Teks') {
            $materi['isi_materi'] = $data['isi_materi_input'];
        }

        if ($data['jenis_materi'] === 'Link') {
            $materi['link_materi'] = $data['link_materi_input'];
        }
    }
}

function e($value)
{
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Materi - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=5">
    <link rel="stylesheet" href="/vanaraedu/public/css/tutor.css?v=6">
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
                <h2>Edit Materi</h2>
                <p>Perbarui materi pembelajaran kursus</p>
            </div>

            <div class="profile">
                <?= e($_SESSION['username'] ?? 'Tutor') ?>
            </div>
        </header>

        <section class="content-box materi-page">

            <h3>Form Edit Materi</h3>
            <p>Ubah informasi materi sesuai kebutuhan.</p>

            <?php if ($pesan): ?>
                <div class="alert-materi <?= e($pesan['jenis']) ?>">
                    <?= e($pesan['pesan']) ?>
                </div>
            <?php endif; ?>

            <form
                method="POST"
                enctype="multipart/form-data"
                class="form-materi"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e($_SESSION['csrf_token']) ?>"
                >

                <input
                    type="hidden"
                    name="id_materi"
                    value="<?= $idMateri ?>"
                >

                <div class="form-group">
                    <label for="id_kursus">Pilih Kursus</label>

                    <select name="id_kursus" id="id_kursus" required>
                        <?php foreach ($kursus as $item): ?>
                            <option
                                value="<?= (int) $item['id_kursus'] ?>"
                                <?= (int) $item['id_kursus'] === (int) $materi['id_kursus']
                                    ? 'selected'
                                    : '' ?>
                            >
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
                        value="<?= e($materi['judul_materi']) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="deskripsi_materi">
                        Deskripsi Materi
                    </label>

                    <textarea
                        name="deskripsi_materi"
                        id="deskripsi_materi"
                        rows="3"
                    ><?= e($materi['deskripsi_materi']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="jenis_materi">Jenis Materi</label>

                    <select
                        name="jenis_materi"
                        id="jenis_materi"
                        required
                    >
                        <option
                            value="Teks"
                            <?= $materi['jenis_materi'] === 'Teks'
                                ? 'selected'
                                : '' ?>
                        >
                            Teks
                        </option>

                        <option
                            value="File"
                            <?= $materi['jenis_materi'] === 'File'
                                ? 'selected'
                                : '' ?>
                        >
                            File
                        </option>

                        <option
                            value="Link"
                            <?= $materi['jenis_materi'] === 'Link'
                                ? 'selected'
                                : '' ?>
                        >
                            Link
                        </option>
                    </select>
                </div>

                <div class="form-group bagian-jenis" id="bagian-teks">
                    <label for="isi_materi">Isi Materi</label>

                    <textarea
                        name="isi_materi"
                        id="isi_materi"
                        rows="6"
                    ><?= e($materi['isi_materi']) ?></textarea>
                </div>

                <div class="form-group bagian-jenis" id="bagian-file">
                    <label for="file_materi">
                        Upload File Materi Baru
                    </label>

                    <input
                        type="file"
                        name="file_materi"
                        id="file_materi"
                        accept=".pdf,.ppt,.pptx,.doc,.docx"
                    >

                    <?php if (!empty($materi['nama_file'])): ?>
                        <small>
                            File saat ini:
                            <?= e($materi['nama_file']) ?>
                        </small>
                    <?php endif; ?>

                    <small>
                        Kosongkan jika tidak ingin mengganti file.
                        Maksimal 10 MB.
                    </small>
                </div>

                <div class="form-group bagian-jenis" id="bagian-link">
                    <label for="link_materi">Link Materi</label>

                    <input
                        type="url"
                        name="link_materi"
                        id="link_materi"
                        value="<?= e($materi['link_materi']) ?>"
                        placeholder="https://..."
                    >
                </div>

                <div class="form-group">
                    <button
                        type="submit"
                        name="ubah_materi"
                        class="btn-dashboard"
                    >
                        Simpan Perubahan
                    </button>

                    <a
                        href="materi.php"
                        class="btn-dashboard"
                    >
                        Kembali
                    </a>
                </div>

            </form>

        </section>

    </main>

    <script src="/vanaraedu/public/js/materi.js?v=1"></script>

</body>
</html>