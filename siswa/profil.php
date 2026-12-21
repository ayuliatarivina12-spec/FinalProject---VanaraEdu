<?php

session_start();

if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'siswa'
) {
    header("Location: /vanaraedu/login.php");
    exit;
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/controllers/SiswaController.php';

$database = new Database();
$db = $database->getConnection();

$siswaController = new SiswaController($db);

$idUser = (int) $_SESSION['id_user'];

if (empty($_SESSION['csrf_profil'])) {
    $_SESSION['csrf_profil'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_profil'], $token)) {
        $_SESSION['flash_profil'] = [
            'success' => false,
            'message' => 'Permintaan tidak valid. Silakan coba kembali.'
        ];
    } else {
        $hasil = $siswaController->ubahProfil($idUser, $_POST);
        $_SESSION['flash_profil'] = $hasil;
    }

    header("Location: profil.php");
    exit;
}

$profil = $siswaController->getProfil($idUser);

if (!$profil) {
    die("Data profil siswa tidak ditemukan. Silakan hubungi admin.");
}

$flash = $_SESSION['flash_profil'] ?? null;
unset($_SESSION['flash_profil']);

function e($value)
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$namaSiswa = $profil['nama_lengkap'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=7">
    <link rel="stylesheet" href="/vanaraedu/public/css/siswa.css?v=7">
</head>

<body>

    <aside class="sidebar">
        <div class="brand">VanaraEdu</div>

        <p>Menu Utama</p>

        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="jadwal.php">📅 Jadwal Kursus</a>
        <a href="materi.php">📚 Materi Kursus</a>
        <a href="nilai.php">📊 Nilai</a>
        <a href="pembayaran.php">💳 Pembayaran</a>

        <p>Akun</p>

        <a href="profil.php" class="active">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>
    </aside>

    <main class="main-content profil-page">

        <header class="topbar">
            <div>
                <h2>Profil Saya</h2>
                <p>Informasi akun dan data pribadi siswa</p>
            </div>

            <div class="profile">
                👤 <?= e($namaSiswa); ?>
            </div>
        </header>

        <section class="welcome">
            <h1>Profil Siswa 👤</h1>
            <p>
                Kelola informasi akun dan data pribadi
                agar tetap sesuai dengan informasi terbaru.
            </p>
        </section>

        <?php if ($flash): ?>
            <div class="profil-alert <?= !empty($flash['success']) ? 'alert-success' : 'alert-error'; ?>">
                <?= e($flash['message'] ?? ''); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="profil.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e($_SESSION['csrf_profil']); ?>"
            >

            <section class="content-box profil-section">

                <div class="profil-section-header">
                    <div class="profil-section-icon">🔐</div>

                    <div>
                        <h3>Informasi Akun</h3>
                        <p>Informasi akun yang terdaftar di VanaraEdu.</p>
                    </div>
                </div>

                <div class="form-grid profil-grid">

                    <div class="form-group">
                        <label>Username</label>
                        <input
                            type="text"
                            value="<?= e($profil['username']); ?>"
                            readonly
                        >
                        <small>Username tidak dapat diubah.</small>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input
                            type="email"
                            value="<?= e($profil['email']); ?>"
                            readonly
                        >
                        <small>Email tidak dapat diubah.</small>
                    </div>

                    <div class="form-group">
                        <label>Status Akun</label>
                        <input
                            type="text"
                            value="<?= e($profil['status']); ?>"
                            readonly
                        >
                    </div>

                </div>

            </section>

            <section class="content-box profil-section">

                <div class="profil-section-header">
                    <div class="profil-section-icon">👤</div>

                    <div>
                        <h3>Data Pribadi</h3>
                        <p>Perbarui informasi pribadi siswa di bawah ini.</p>
                    </div>
                </div>

                <div class="form-grid profil-grid">

                    <div class="form-group">
                        <label for="nama_lengkap">Nama Lengkap</label>
                        <input
                            type="text"
                            id="nama_lengkap"
                            name="nama_lengkap"
                            value="<?= e($profil['nama_lengkap']); ?>"
                            maxlength="50"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="tanggal_lahir">Tanggal Lahir</label>
                        <input
                            type="date"
                            id="tanggal_lahir"
                            name="tanggal_lahir"
                            value="<?= e($profil['tanggal_lahir']); ?>"
                            max="<?= date('Y-m-d'); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="no_telepon">Nomor Telepon</label>
                        <input
                            type="text"
                            id="no_telepon"
                            name="no_telepon"
                            value="<?= e($profil['no_telepon']); ?>"
                            maxlength="20"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>ID Orang Tua</label>
                        <input
                            type="text"
                            value="<?= e($profil['id_orangtua'] ?? '-'); ?>"
                            readonly
                        >
                        <small>ID orang tua dikelola oleh admin.</small>
                    </div>

                    <div class="form-group profil-alamat">
                        <label for="alamat">Alamat</label>
                        <textarea
                            id="alamat"
                            name="alamat"
                            rows="4"
                            required
                        ><?= e($profil['alamat']); ?></textarea>
                    </div>

                </div>

                <div class="profil-actions">
                    <button type="submit" class="btn-simpan-profil">
                        Simpan Perubahan
                    </button>

                    <a href="dashboard.php" class="btn-kembali-profil">
                        Kembali ke Dashboard
                    </a>
                </div>

            </section>

        </form>

    </main>

</body>
</html>