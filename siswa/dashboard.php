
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
$db = $database->getConnection();

$siswaController = new SiswaController($db);

$idUser = (int) $_SESSION['id_user'];

$profil = $siswaController->getProfil($idUser);

if (!$profil) {
    die("Data profil siswa tidak ditemukan. Silakan hubungi admin.");
}

$namaSiswa = $profil['nama_lengkap'] ?? 'Siswa';

$ringkasan = $siswaController->getRingkasanDashboard($idUser) ?: [];

$jadwalTerdekat = $siswaController->getJadwalTerdekat($idUser);
$riwayatAbsensi = $siswaController->getRiwayatAbsensi($idUser);

$jadwalTerdekat = is_array($jadwalTerdekat) ? $jadwalTerdekat : [];
$riwayatAbsensi = is_array($riwayatAbsensi) ? $riwayatAbsensi : [];

$jumlahKursus = (int) ($ringkasan['total_kursus'] ?? 0);
$jumlahJadwal = (int) ($ringkasan['total_jadwal'] ?? 0);
$jumlahMateri = (int) ($ringkasan['total_materi'] ?? 0);
$rataNilai = (float) ($ringkasan['rata_nilai'] ?? 0);
$totalHadir = (int) ($ringkasan['total_hadir'] ?? 0);
$pembayaranPending = (int) ($ringkasan['pembayaran_pending'] ?? 0);

require_once __DIR__ . '/../app/views/siswa/dashboard.php';