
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

$daftarAbsensi = $orangtuaController->getAbsensiSemuaAnak(
    $_SESSION['id_user']
);

$totalAbsensi = count($daftarAbsensi);
$totalHadir = 0;
$totalIzin = 0;
$totalSakit = 0;
$totalAlfa = 0;

foreach ($daftarAbsensi as $absensi) {
    switch ($absensi['status_kehadiran']) {
        case 'Hadir':
            $totalHadir++;
            break;

        case 'Izin':
            $totalIzin++;
            break;

        case 'Sakit':
            $totalSakit++;
            break;

        case 'Alfa':
            $totalAlfa++;
            break;
    }
}

$persentaseHadir = $totalAbsensi > 0
    ? round(($totalHadir / $totalAbsensi) * 100, 1)
    : 0;

function e($value)
{
    return htmlspecialchars(
        (string) ($value ?? '-'),
        ENT_QUOTES,
        'UTF-8'
    );
}

function tanggalIndonesia($tanggal)
{
    if (empty($tanggal)) {
        return '-';
    }

    return date('d-m-Y', strtotime($tanggal));
}

function statusAbsensiClass($status)
{
    $status = strtolower(trim((string) $status));

    $daftarStatus = ['hadir', 'izin', 'sakit', 'alfa'];

    return in_array($status, $daftarStatus, true)
        ? 'status-' . $status
        : 'status-lainnya';
}

require_once __DIR__ . '/../app/views/orangtua/absensi.php';