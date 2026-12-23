<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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

$daftarPembayaran = $orangtuaController->getPembayaranSemuaAnak(
    $_SESSION['id_user']
);

$totalTransaksi = count($daftarPembayaran);
$totalLunas = 0;
$totalPending = 0;
$totalGagal = 0;
$totalDibayar = 0;

foreach ($daftarPembayaran as $pembayaran) {
    $status = strtolower(trim($pembayaran['status_pembayaran'] ?? ''));

    if ($status === 'lunas') {
        $totalLunas++;
        $totalDibayar += (float) ($pembayaran['jumlah_bayar'] ?? 0);
    } elseif ($status === 'pending') {
        $totalPending++;
    } elseif ($status === 'gagal') {
        $totalGagal++;
    }
}

function e($value)
{
    return htmlspecialchars(
        (string) ($value ?? '-'),
        ENT_QUOTES,
        'UTF-8'
    );
}

function rupiah($angka)
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function statusClass($status)
{
    $status = strtolower(trim((string) $status));

    if ($status === 'lunas') {
        return 'status-lunas';
    }

    if ($status === 'pending') {
        return 'status-pending';
    }

    if ($status === 'gagal') {
        return 'status-gagal';
    }

    return 'status-lainnya';
}
require_once __DIR__ . '/../app/views/orangtua/pembayaran.php';