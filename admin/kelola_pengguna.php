
<?php

session_start();

if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    header("Location: /vanaraedu/login.php");
    exit;
}

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../app/controllers/PengelolaanPenggunaController.php";

$database = new Database();
$conn = $database->getConnection();

$penggunaController = new PengelolaanPenggunaController($conn);

/* Siapkan token CSRF */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/* Proses tambah pengguna */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            throw new Exception(
                "Permintaan tidak valid. Silakan muat ulang halaman."
            );
        }

        $data = [
            'username' => trim($_POST['username'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'nama_lengkap' => trim($_POST['nama_lengkap'] ?? ''),
            'role' => $_POST['role'] ?? '',
            'no_telepon' => trim($_POST['no_telepon'] ?? ''),
            'keahlian' => trim($_POST['keahlian'] ?? ''),
            'id_orangtua' => (int) ($_POST['id_orangtua'] ?? 0),
            'tanggal_lahir' => $_POST['tanggal_lahir'] ?? '',
            'alamat' => trim($_POST['alamat'] ?? '')
        ];

        $hasil = $penggunaController->tambahPengguna($data);

        $_SESSION['flash_pengguna'] = [
            'jenis' => $hasil['success'] ? 'success' : 'danger',
            'pesan' => $hasil['message']
        ];

    } catch (Throwable $e) {
        $_SESSION['flash_pengguna'] = [
            'jenis' => 'danger',
            'pesan' => $e->getMessage()
        ];
    }

    header("Location: /vanaraedu/admin/kelola_pengguna.php");
    exit;
}

/* Ambil notifikasi */
$pesan = $_SESSION['flash_pengguna'] ?? null;
unset($_SESSION['flash_pengguna']);

/* Ambil data pengguna */
$daftarOrangtua = $penggunaController->getDaftarOrangtua();
$daftarPengguna = $penggunaController->getDaftarPengguna();

$daftarOrangtua = is_array($daftarOrangtua) ? $daftarOrangtua : [];
$daftarPengguna = is_array($daftarPengguna) ? $daftarPengguna : [];

/* Tampilkan view */
require_once __DIR__ . '/../app/views/admin/kelola_pengguna.php';