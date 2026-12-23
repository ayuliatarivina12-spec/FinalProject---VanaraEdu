
<?php

session_start();

// Validasi hak akses orang tua
if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'orangtua'
) {
    header("Location: /vanaraedu/login.php");
    exit;
}

// Memanggil database dan controller
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/controllers/OrangtuaController.php';

// Membuat koneksi database
$database = new Database();
$db = $database->getConnection();

// Membuat objek controller
$orangtuaController = new OrangtuaController($db);

// Mengambil profil orang tua
$profil = $orangtuaController->getProfil($_SESSION['id_user']);

if (!$profil) {
    die("Data profil orang tua tidak ditemukan.");
}

// Mengambil daftar anak
$daftarAnak = $orangtuaController->getDaftarAnak($_SESSION['id_user']);

// Mengambil nama orang tua
$namaOrangtua = $profil['nama_lengkap'];

// Fungsi keamanan output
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

// Memanggil halaman view
require_once __DIR__ . '/../app/views/orangtua/profil_anak.php';