
<?php

session_start();

if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'orangtua'
) {
    header("Location: /vanaraedu/login.php");
    exit;
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/controllers/OrangtuaController.php';

$database = new Database();
$db = $database->getConnection();

$orangtuaController = new OrangtuaController($db);
$profil = $orangtuaController->getProfil($_SESSION['id_user']);

if (!$profil) {
    die("Data profil orang tua tidak ditemukan.");
}

function e($value)
{
    return htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - VanaraEdu</title>
    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=8">
    <link rel="stylesheet" href="/vanaraedu/public/css/orangtua.css?v=17">
</head>

<body>

 <aside class="sidebar">

    <div class="brand">VanaraEdu</div>

    <p>Menu Utama</p>

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="profil_anak.php">👨‍👩‍👧 Profil Anak</a>
    <a href="perkembangan_anak.php">📈 Perkembangan Anak</a>
    <a href="nilai.php">📊 Nilai</a>
    <a href="pembayaran.php">💳 Pembayaran</a>
    <a href="absensi.php">📝 Absensi</a>

    <p>Akun</p>

    <a href="profil.php" class="active">👤 Profil Saya</a>
    <a href="/vanaraedu/logout.php">🚪 Logout</a>

</aside>

    <main class="main-content profil-orangtua-page">

        <header class="topbar">

            <div>
                <h2>Profil Saya</h2>
                <p>Informasi akun orang tua VanaraEdu</p>
            </div>

            <div class="profile">
                👤 <?= e($profil['nama_lengkap']) ?>
            </div>

        </header>

        <section class="welcome">

            <h2>Profil Orang Tua</h2>

            <p>
                Selamat datang di halaman profil VanaraEdu.
                Berikut informasi identitas dan akun yang terdaftar
                pada sistem.
            </p>

        </section>

        <section class="content-box profil-orangtua-box">

            <div class="profil-orangtua-header">
                <div class="profil-orangtua-avatar">
                    👤
                </div>

                <div>
                    <h3><?= e($profil['nama_lengkap']) ?></h3>
                    <p>Orang Tua Siswa VanaraEdu</p>
                </div>

                <span class="profil-status">
                    <?= e($profil['status']) ?>
                </span>
            </div>

            <div class="profil-divider"></div>

            <h3 class="profil-section-title">Informasi Pribadi</h3>

            <div class="form-grid profil-form-grid">

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input
                        type="text"
                        value="<?= e($profil['nama_lengkap']) ?>"
                        readonly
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

            </div>

            <div class="form-actions profil-form-actions">
                <a href="dashboard.php" class="btn-secondary">
                    Kembali ke Dashboard
                </a>
            </div>

        </section>

    </main>

</body>

</html>