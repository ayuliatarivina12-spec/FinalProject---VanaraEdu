
<?php

session_start();

if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    header("Location: /vanaraedu/login.php");
    exit;
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/controllers/KelasController.php';

$database = new Database();
$db = $database->getConnection();

$kelasController = new KelasController($db);

/* Siapkan token CSRF */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/* Proses tambah, ubah, dan hapus kelas */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Permintaan tidak valid. Silakan coba lagi.'
        ];

        header("Location: /vanaraedu/admin/kelas.php");
        exit;
    }

    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'tambah') {
            $berhasil = $kelasController->tambahKelas($_POST);

            $_SESSION['flash'] = [
                'type' => $berhasil ? 'success' : 'error',
                'message' => $berhasil
                    ? 'Kelas berhasil ditambahkan.'
                    : 'Data kelas tidak valid. Periksa kembali isian Anda.'
            ];
        } elseif ($action === 'ubah') {
            $berhasil = $kelasController->ubahKelas(
                $_POST['id_kelas'] ?? 0,
                $_POST
            );

            $_SESSION['flash'] = [
                'type' => $berhasil ? 'success' : 'error',
                'message' => $berhasil
                    ? 'Data kelas berhasil diperbarui.'
                    : 'Data kelas gagal diperbarui.'
            ];
        } elseif ($action === 'hapus') {
            $berhasil = $kelasController->hapusKelas(
                $_POST['id_kelas'] ?? 0
            );

            $_SESSION['flash'] = [
                'type' => $berhasil ? 'success' : 'error',
                'message' => $berhasil
                    ? 'Kelas berhasil dihapus.'
                    : 'Kelas tidak dapat dihapus karena masih digunakan dalam jadwal atau data kelas tidak ditemukan.'
            ];
        } else {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Aksi yang diminta tidak valid.'
            ];
        }
    } catch (PDOException $error) {
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Kelas tidak dapat diproses karena masih memiliki keterkaitan dengan data lain.'
        ];
    }

    header("Location: /vanaraedu/admin/kelas.php");
    exit;
}

/* Ambil notifikasi */
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

/* Ambil data kelas untuk diedit */
$editKelas = null;

if (isset($_GET['edit'])) {
    $idEdit = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);

    if ($idEdit) {
        $editKelas = $kelasController->getKelasById($idEdit);
    }
}

/* Ambil daftar kelas dan kursus */
$daftarKelas = $kelasController->getSemuaKelas();
$daftarKursus = $kelasController->getDaftarKursus();

$daftarKelas = is_array($daftarKelas) ? $daftarKelas : [];
$daftarKursus = is_array($daftarKursus) ? $daftarKursus : [];

require_once __DIR__ . '/../app/views/admin/kelas.php';