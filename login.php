
<?php

session_start();

require_once __DIR__ . '/app/controllers/AuthController.php';

$auth = new AuthController();

$error = $_SESSION['login_error'] ?? '';

unset($_SESSION['login_error']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($identifier === '' || $password === '') {
        $_SESSION['login_error'] = 'Username dan password wajib diisi.';
        header('Location: login.php');
        exit;
    }

    if ($auth->login($identifier, $password)) {
        $auth->redirectByRole();
    }

    $_SESSION['login_error'] = 'Username, email, atau password salah!';
    header('Location: login.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - VanaraEdu</title>
    <link rel="stylesheet" href="public/css/auth.css">
</head>
<body>

<div class="auth-page">
    <div class="auth-container">

        <div class="auth-brand">
            <img
                src="/vanaraedu/public/images/logo-vanaraedu.png"
                alt="Logo VanaraEdu"
                class="auth-logo"
                style="width: 120px; height: 120px; border-radius: 50%; object-fit: contain; background: white;"
            >
            <h1>VanaraEdu</h1>

            <p>
                Selamat datang kembali di VanaraEdu.
                Lanjutkan perjalanan belajar dan raih prestasimu bersama kami.
            </p>
        </div>

        <div class="auth-form-area">

            <div class="auth-heading">
                <h2>Selamat Datang</h2>
                <p>Masuk ke akun VanaraEdu untuk melanjutkan.</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="auth-message error">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form class="auth-form" method="POST" action="login.php">

                <div class="auth-field">
                    <label for="identifier">Username atau Email</label>
                    <input
                        type="text"
                        id="identifier"
                        name="identifier"
                        placeholder="Masukkan username atau email"
                        required
                    >
                </div>

                <div class="auth-field">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            required
                        >
                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword('password', this)"
                        >Lihat</button>
                    </div>
                </div>

                <button type="submit" name="login" class="auth-button">
                    Login
                </button>

            </form>

            <div class="auth-footer">
                Belum punya akun?
                <a href="register.php">Daftar Sekarang</a>
            </div>

        </div>
    </div>
</div>

<script src="public/js/auth.js"></script>

</body>
</html>