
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
require_once __DIR__ . '/../app/controllers/MateriController.php';

$database = new Database();
$db = $database->getConnection();

$orangtuaController = new OrangtuaController($db);

$profil = $orangtuaController->getProfil($_SESSION['id_user']);

if (!$profil) {
    die("Data profil orang tua tidak ditemukan.");
}

$daftarAnak = $orangtuaController->getDaftarAnak($_SESSION['id_user']);

$materiController = new MateriController($db);

$materiAnak = [];

foreach ($daftarAnak as $anak) {
    $daftarMateri = $materiController->getMateriSiswa(
        $anak['id_siswa']
    );

    foreach ($daftarMateri as $materi) {
        $materi['nama_anak'] = $anak['nama_lengkap'];
        $materiAnak[] = $materi;
    }
}

$totalMateri = count($materiAnak);
$totalAnak = count($daftarAnak);

require_once __DIR__ . '/../app/views/orangtua/materi.php';