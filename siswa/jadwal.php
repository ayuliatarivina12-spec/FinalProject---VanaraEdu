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
require_once __DIR__ . '/../app/controllers/JadwalController.php';
require_once __DIR__ . '/../app/controllers/SiswaController.php';

$database = new Database();
$conn = $database->getConnection();

$jadwalController = new JadwalController($conn);
$siswaController = new SiswaController($conn);

$idUser = (int) $_SESSION['id_user'];

$siswa = $siswaController->getProfil($idUser);

if (!$siswa) {
    die("Data profil siswa tidak ditemukan.");
}

$daftarJadwal = $jadwalController->getJadwalSiswa(
    $siswa['id_siswa']
);

$daftarJadwal = is_array($daftarJadwal) ? $daftarJadwal : [];

require_once __DIR__ . '/../app/views/siswa/jadwal.php';