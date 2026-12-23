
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
$conn = $database->getConnection();

$siswaController = new SiswaController($conn);

$idUser = (int) $_SESSION['id_user'];

$siswa = $siswaController->getProfil($idUser);

if (!$siswa) {
    die("Data profil siswa tidak ditemukan. Silakan hubungi admin.");
}

/* Ambil riwayat absensi berdasarkan akun siswa */
$riwayatAbsensi = $siswaController->getRiwayatAbsensi($idUser);

$riwayatAbsensi = is_array($riwayatAbsensi)
    ? $riwayatAbsensi
    : [];

require_once __DIR__ . '/../app/views/siswa/absensi.php';