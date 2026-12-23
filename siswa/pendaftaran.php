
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
require_once __DIR__ . '/../app/controllers/PendaftaranController.php';

$database = new Database();
$conn = $database->getConnection();

$siswaController = new SiswaController($conn);
$pendaftaranController = new PendaftaranController($conn);

$idUser = (int) $_SESSION['id_user'];

$siswa = $siswaController->getProfil($idUser);

if (!$siswa) {
    die("Data profil siswa tidak ditemukan.");
}

/* Siapkan token CSRF */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/* Proses pendaftaran kursus */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        $_SESSION['flash_message'] = [
            'type' => 'error',
            'message' => 'Permintaan tidak valid. Silakan coba kembali.'
        ];
    } else {
        $idKursus = filter_input(
            INPUT_POST,
            'id_kursus',
            FILTER_VALIDATE_INT
        );

        if (!$idKursus) {
            $_SESSION['flash_message'] = [
                'type' => 'error',
                'message' => 'Kursus yang dipilih tidak valid.'
            ];
        } else {
            $hasilPendaftaran = $pendaftaranController->daftarKursus(
                (int) $siswa['id_siswa'],
                (int) $idKursus
            );

            $berhasil = !empty($hasilPendaftaran['success']);

            $_SESSION['flash_message'] = [
                'type' => $berhasil ? 'success' : 'error',
                'message' => $hasilPendaftaran['message']
                    ?? 'Proses pendaftaran selesai.'
            ];
        }
    }

    header("Location: pendaftaran.php");
    exit;
}

/* Ambil daftar kursus aktif */
$daftarKursus = $pendaftaranController->getKursusAktif();
$daftarKursus = is_array($daftarKursus) ? $daftarKursus : [];

/* Ambil riwayat pendaftaran siswa */
$riwayatPendaftaran = $pendaftaranController->getPendaftaranSiswa(
    (int) $siswa['id_siswa']
);

$riwayatPendaftaran = is_array($riwayatPendaftaran)
    ? $riwayatPendaftaran
    : [];

/* Ambil notifikasi */
$flashMessage = $_SESSION['flash_message'] ?? null;
unset($_SESSION['flash_message']);

$namaSiswa = $siswa['nama_lengkap'] ?? 'Siswa';

require_once __DIR__ . '/../app/views/siswa/pendaftaran.php';