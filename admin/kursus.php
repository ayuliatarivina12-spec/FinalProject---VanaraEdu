
<?php

session_start();

// Memastikan hanya Admin yang dapat mengakses
if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    header("Location: /vanaraedu/login.php");
    exit;
}

// Memanggil konfigurasi database dan controller
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/controllers/KursusController.php';

// Membuat koneksi database
$database = new Database();
$conn = $database->getConnection();

// Membuat objek controller
$kursusController = new KursusController($conn);


// Membuat token CSRF
if (empty($_SESSION['csrf_kursus'])) {
    $_SESSION['csrf_kursus'] = bin2hex(random_bytes(32));
}


// Memproses form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        // Memeriksa token CSRF
        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            !hash_equals($_SESSION['csrf_kursus'], $token)
        ) {
            throw new Exception(
                "Permintaan tidak valid. Silakan muat ulang halaman."
            );
        }

        $aksi = $_POST['aksi'] ?? '';

        // Menentukan aksi yang dilakukan
        if ($aksi === 'tambah') {

            $hasil = $kursusController->tambahKursus($_POST);

        } elseif ($aksi === 'edit') {

            $hasil = $kursusController->editKursus(
                $_POST['id_kursus'] ?? 0,
                $_POST
            );

        } elseif ($aksi === 'status') {

            $hasil = $kursusController->ubahStatusKursus(
                $_POST['id_kursus'] ?? 0,
                $_POST['status'] ?? ''
            );

        } else {

            throw new Exception("Aksi tidak dikenal.");

        }

        // Menyimpan pesan notifikasi
        $_SESSION['flash_kursus'] = [
            'jenis' => $hasil['success'] ? 'success' : 'danger',
            'pesan' => $hasil['message']
        ];

    } catch (Throwable $e) {

        $_SESSION['flash_kursus'] = [
            'jenis' => 'danger',
            'pesan' => $e instanceof PDOException
                ? 'Kursus gagal diproses. Silakan periksa kembali data.'
                : $e->getMessage()
        ];

    }

    // Redirect agar form tidak terkirim ulang
    header("Location: kursus.php");
    exit;
}


// Mengambil notifikasi
$flash = $_SESSION['flash_kursus'] ?? null;
unset($_SESSION['flash_kursus']);


// Mengambil seluruh data kursus
$daftarKursus = $kursusController->getSemuaKursus();


// Mengambil data kursus untuk diedit
$dataEdit = null;

if (isset($_GET['edit'])) {

    $idEdit = (int) $_GET['edit'];

    if ($idEdit > 0) {
        $dataEdit = $kursusController->getKursusById($idEdit);
    }

    if (!$dataEdit) {
        $flash = [
            'jenis' => 'danger',
            'pesan' => 'Data kursus tidak ditemukan.'
        ];
    }
}


// Memanggil halaman tampilan kursus
require_once __DIR__ . '/../app/views/admin/kursus.php';

?>