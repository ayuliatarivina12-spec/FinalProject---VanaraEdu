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
require_once __DIR__ . '/../app/controllers/PembayaranController.php';

$database = new Database();
$conn = $database->getConnection();

$siswaController = new SiswaController($conn);
$pembayaranController = new PembayaranController($conn);

$idUser = (int) $_SESSION['id_user'];

$siswa = $siswaController->getProfil($idUser);

if (!$siswa) {
    die("Data profil siswa tidak ditemukan.");
}

if (empty($_SESSION['csrf_pembayaran'])) {
    $_SESSION['csrf_pembayaran'] = bin2hex(random_bytes(32));
}

/* Proses upload bukti pembayaran */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_pembayaran'], $token)
    ) {
        $_SESSION['flash_pembayaran'] = [
            'success' => false,
            'message' => 'Permintaan tidak valid. Silakan coba kembali.'
        ];
    } else {

        $idPembayaran = filter_var(
            $_POST['id_pembayaran'] ?? '',
            FILTER_VALIDATE_INT
        );

        if (!$idPembayaran || !isset($_FILES['bukti_pembayaran'])) {

            $_SESSION['flash_pembayaran'] = [
                'success' => false,
                'message' => 'Data pembayaran atau file tidak valid.'
            ];

        } else {

            $hasilUpload = $pembayaranController->uploadBuktiPembayaran(
                $idPembayaran,
                $siswa['id_siswa'],
                $_FILES['bukti_pembayaran']
            );

            $_SESSION['flash_pembayaran'] = $hasilUpload;
        }
    }

    $_SESSION['csrf_pembayaran'] = bin2hex(random_bytes(32));

    header("Location: pembayaran.php");
    exit;
}

/* Ambil notifikasi */
$notifikasi = $_SESSION['flash_pembayaran'] ?? null;
unset($_SESSION['flash_pembayaran']);

/* Ambil riwayat pembayaran */
$daftarPembayaran = $pembayaranController->getPembayaranSiswa(
    $siswa['id_siswa']
);

$daftarPembayaran = is_array($daftarPembayaran)
    ? $daftarPembayaran
    : [];

/* Hitung ringkasan pembayaran */
$totalTransaksi = count($daftarPembayaran);
$totalLunas = 0;
$totalPending = 0;
$totalGagal = 0;
$totalDibayar = 0;

foreach ($daftarPembayaran as $pembayaran) {

    $status = $pembayaran['status_pembayaran'] ?? '';

    if ($status === 'Lunas') {
        $totalLunas++;
        $totalDibayar += (float) ($pembayaran['jumlah_bayar'] ?? 0);

    } elseif ($status === 'Pending') {
        $totalPending++;

    } elseif ($status === 'Gagal') {
        $totalGagal++;
    }
}

require_once __DIR__ . '/../app/views/siswa/pembayaran.php';