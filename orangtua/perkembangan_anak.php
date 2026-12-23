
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

$daftarPerkembangan = $orangtuaController->getPerkembanganSemuaAnak(
    $_SESSION['id_user']
);

// Helper untuk mengamankan output
function e($value)
{
    return htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8');
}

// Mengubah format rata-rata nilai
function rataNilai($nilai)
{
    if ($nilai === null) {
        return '-';
    }

    return number_format((float) $nilai, 2, ',', '.');
}

// Menghitung persentase kehadiran
function persentaseHadir($hadir, $total)
{
    if ((int) $total === 0) {
        return 0;
    }

    return round(((int) $hadir / (int) $total) * 100, 1);
}

// Memanggil halaman view
require_once __DIR__ . '/../app/views/orangtua/perkembangan_anak.php';