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
require_once __DIR__ . '/../app/controllers/MateriController.php';
require_once __DIR__ . '/../app/controllers/SiswaController.php';

$database = new Database();
$conn = $database->getConnection();

$materiController = new MateriController($conn);
$siswaController = new SiswaController($conn);

$idUser = (int) $_SESSION['id_user'];

$siswa = $siswaController->getProfil($idUser);

if (!$siswa) {
    die("Data profil siswa tidak ditemukan.");
}

$daftarMateri = $materiController->getMateriSiswa(
    $siswa['id_siswa']
);

$daftarMateri = is_array($daftarMateri) ? $daftarMateri : [];

require_once __DIR__ . '/../app/views/siswa/materi.php';