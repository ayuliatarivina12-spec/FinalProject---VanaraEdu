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
require_once __DIR__ . '/../app/controllers/NilaiController.php';

$database = new Database();
$conn = $database->getConnection();

$siswaController = new SiswaController($conn);
$nilaiController = new NilaiController();

$idUser = (int) $_SESSION['id_user'];

$siswa = $siswaController->getProfil($idUser);

if (!$siswa) {
    die("Data profil siswa tidak ditemukan.");
}

$daftarNilai = $nilaiController->getNilaiSiswa(
    $siswa['id_siswa']
);

$daftarNilai = is_array($daftarNilai) ? $daftarNilai : [];

$jumlahNilai = count($daftarNilai);
$totalNilai = 0;

foreach ($daftarNilai as $dataNilai) {
    $totalNilai += (float) ($dataNilai['nilai'] ?? 0);
}

$rataRata = $jumlahNilai > 0
    ? $totalNilai / $jumlahNilai
    : 0;

require_once __DIR__ . '/../app/views/siswa/nilai.php';