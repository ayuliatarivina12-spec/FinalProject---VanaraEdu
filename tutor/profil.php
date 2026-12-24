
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
require_once __DIR__ . '/../app/controllers/TutorController.php';

$database = new Database();
$db = $database->getConnection();

$tutorController = new TutorController($db);

$idUser = (int) $_SESSION['id_user'];

if (empty($_SESSION['csrf_profil_tutor'])) {
    $_SESSION['csrf_profil_tutor'] = bin2hex(random_bytes(32));
}

$pesan = $_SESSION['pesan_profil_tutor'] ?? '';
$jenisPesan = $pesan !== '' ? 'success' : '';
unset($_SESSION['pesan_profil_tutor']);

$dataForm = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dataForm = [
        'nama_lengkap' => $_POST['nama_lengkap'] ?? '',
        'no_telepon' => $_POST['no_telepon'] ?? '',
        'keahlian' => $_POST['keahlian'] ?? ''
    ];

    $hasil = $tutorController->prosesFormProfil(
        $idUser,
        $_POST,
        $_SESSION['csrf_profil_tutor'] ?? '',
        $_POST['csrf_token'] ?? ''
    );

    $pesan = $hasil['message'] ?? 'Terjadi kesalahan.';
    $jenisPesan = !empty($hasil['success']) ? 'success' : 'error';

    if (!empty($hasil['success'])) {
        $_SESSION['pesan_profil_tutor'] = $pesan;

        $_SESSION['csrf_profil_tutor'] = bin2hex(random_bytes(32));

        header("Location: profil.php");
        exit;
    }
}

$profil = $tutorController->getProfil($idUser);

if (!$profil) {
    http_response_code(404);
    die("Data profil tutor tidak ditemukan.");
}

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars(
            (string) ($value ?? '-'),
            ENT_QUOTES,
            'UTF-8'
        );
    }
}

$namaLengkap = array_key_exists('nama_lengkap', $dataForm)
    ? $dataForm['nama_lengkap']
    : $profil['nama_lengkap'];

$noTelepon = array_key_exists('no_telepon', $dataForm)
    ? $dataForm['no_telepon']
    : $profil['no_telepon'];

$keahlian = array_key_exists('keahlian', $dataForm)
    ? $dataForm['keahlian']
    : $profil['keahlian'];

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Tutor VanaraEdu</title>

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
        <a href="absensi.php">📝 Kelola Absensi</a>
        <a href="nilai.php">📊 Kelola Nilai</a>
        <a href="materi.php">📖 Kelola Materi</a>

        <p>Akun</p>

        <a href="profil.php" class="active">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <div>
                <h2>Profil Saya</h2>
                <p>Kelola informasi profil tutor</p>
            </div>

            <div class="profile">
                👤 <?= e($profil['nama_lengkap']) ?>
            </div>

        </header>

        <section class="welcome">

            <h2>Profil Tutor</h2>

            <p>
                Perbarui informasi pribadi dan keahlian
                yang digunakan dalam kegiatan mengajar.
            </p>

        </section>

        <section class="content-box">

            <h3>Informasi Akun</h3>

            <?php if ($pesan !== ''): ?>
                <div class="alert <?= e($jenisPesan) ?>">
                    <?= e($pesan) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e($_SESSION['csrf_profil_tutor']) ?>"
                >

                <div class="form-grid">

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input
                            type="text"
                            name="nama_lengkap"
                            value="<?= e($namaLengkap) ?>"
                            maxlength="50"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input
                            type="text"
                            value="<?= e($profil['username']) ?>"
                            readonly
                        >
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input
                            type="email"
                            value="<?= e($profil['email']) ?>"
                            readonly
                        >
                    </div>

                    <div class="form-group">
                        <label>Status Akun</label>
                        <input
                            type="text"
                            value="<?= e($profil['status']) ?>"
                            readonly
                        >
                    </div>

                    <div class="form-group">
                        <label>Nomor Telepon</label>
                        <input
                            type="text"
                            name="no_telepon"
                            value="<?= e($noTelepon) ?>"
                            maxlength="20"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Keahlian</label>
                        <input
                            type="text"
                            name="keahlian"
                            value="<?= e($keahlian) ?>"
                            maxlength="20"
                            required
                        >
                    </div>

                </div>

                <div class="form-actions">

                    <button type="submit" class="btn-dashboard">
                        Simpan Perubahan
                    </button>

                    <a href="dashboard.php" class="btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </section>

    </main>

</body>

</html>