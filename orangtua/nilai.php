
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

$daftarNilai = $orangtuaController->getNilaiSemuaAnak($_SESSION['id_user']);

$totalNilai = count($daftarNilai);
$rataRata = 0;

if ($totalNilai > 0) {
    $jumlahNilai = array_sum(array_column($daftarNilai, 'nilai'));
    $rataRata = $jumlahNilai / $totalNilai;
}

// Helper untuk mengamankan output
function e($value)
{
    return htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8');
}

// Memanggil halaman view
require_once __DIR__ . '/../app/views/orangtua/nilai.php';