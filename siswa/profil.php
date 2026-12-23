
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

/* Proses perubahan profil */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_profil'], $token)
    ) {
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

/* Ambil data profil siswa */
$profil = $siswaController->getProfil($idUser);

if (!$profil) {
    die("Data profil siswa tidak ditemukan. Silakan hubungi admin.");
}

/* Ambil notifikasi */
$flash = $_SESSION['flash_profil'] ?? null;
unset($_SESSION['flash_profil']);

$namaSiswa = $profil['nama_lengkap'] ?? 'Siswa';

require_once __DIR__ . '/../app/views/siswa/profil.php';