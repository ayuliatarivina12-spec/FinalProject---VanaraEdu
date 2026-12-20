
<?php

session_start();

require_once __DIR__ . '/app/controllers/RegisterController.php';

$pesan = $_SESSION['pesan_registrasi'] ?? '';
$jenisPesan = $_SESSION['jenis_pesan_registrasi'] ?? '';

unset($_SESSION['pesan_registrasi']);
unset($_SESSION['jenis_pesan_registrasi']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $registerController = new RegisterController();

    $berhasil = $registerController->register($_POST);

    $_SESSION['pesan_registrasi'] = $registerController->pesan;
    $_SESSION['jenis_pesan_registrasi'] = $registerController->jenisPesan;

    header('Location: register.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - VanaraEdu</title>
    <link rel="stylesheet" href="public/css/auth.css">
</head>
<body>

<div class="auth-page">
    <div class="auth-container">

        <div class="auth-brand">
            <img src="public/images/logo-vanaraedu.png" alt="Logo VanaraEdu" class="auth-logo">
            <h1>VanaraEdu</h1>
            <p>
                Mulai perjalanan belajarmu bersama VanaraEdu.
                Kembangkan potensi dan raih prestasi bersama kami.
            </p>
        </div>

        <div class="auth-form-area">

            <div class="auth-heading">
                <h2>Buat Akun</h2>
                <p>Daftarkan dirimu dan mulai belajar bersama kami.</p>
            </div>

            <?php if (!empty($pesan)): ?>
                <div class="auth-message <?= htmlspecialchars($jenisPesan ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form class="auth-form" method="POST" action="">

                <div class="auth-field">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="50" value="<?= htmlspecialchars($_POST['nama_lengkap'] ?? '') ?>" required>
                </div>

                <div class="auth-field">
                    <label for="tanggal_lahir">Tanggal Lahir</label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" max="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($_POST['tanggal_lahir'] ?? '') ?>" required>
                </div>

                <div class="auth-field">
                    <label for="no_telepon">Nomor Telepon</label>
                    <input type="tel" id="no_telepon" name="no_telepon" maxlength="20" value="<?= htmlspecialchars($_POST['no_telepon'] ?? '') ?>" required>
                </div>

                <div class="auth-field">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3" required><?= htmlspecialchars($_POST['alamat'] ?? '') ?></textarea>
                </div>

                <div class="auth-field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" maxlength="20" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                </div>

                <div class="auth-field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" maxlength="50" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>

                
                <div class="auth-field">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" placeholder="Buat password" required>
                        <button type="button" class="toggle-password" onclick="togglePassword('password', this)">Lihat</button>
                    </div>
                </div>

                <div class="auth-field">
                    <label for="konfirmasi_password">Konfirmasi Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="konfirmasi_password" name="konfirmasi_password" placeholder="Ulangi password" required>
                        <button type="button" class="toggle-password" onclick="togglePassword('konfirmasi_password', this)">Lihat</button>
                    </div>
                </div>


                <button type="submit" class="auth-button">
                    Daftar Sekarang
                </button>

            </form>

            <div class="auth-footer">
                Sudah punya akun?
                <a href="login.php">Login Sekarang</a>
            </div>

        </div>
    </div>
</div>

    <script src="public/js/auth.js"></script>

</body>
</html>