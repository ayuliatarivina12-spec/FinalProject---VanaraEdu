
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

// Ambil profil orang tua
$profil = $orangtuaController->getProfil($_SESSION['id_user']);

if (!$profil) {
    die("Data profil orang tua tidak ditemukan.");
}

// Ambil daftar anak
$daftarAnak = $orangtuaController->getDaftarAnak(
    $_SESSION['id_user']
);

$totalAnak = count($daftarAnak);

// Ambil seluruh nilai anak
$daftarNilai = $orangtuaController->getNilaiSemuaAnak(
    $_SESSION['id_user']
);

// Urutkan nilai terbaru
usort($daftarNilai, function ($a, $b) {
    $tanggalA = !empty($a['tanggal_nilai'])
        ? strtotime($a['tanggal_nilai'])
        : 0;

    $tanggalB = !empty($b['tanggal_nilai'])
        ? strtotime($b['tanggal_nilai'])
        : 0;

    return $tanggalB <=> $tanggalA;
});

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

// Tampilkan view
require_once __DIR__ . '/../app/views/orangtua/dashboard.php';