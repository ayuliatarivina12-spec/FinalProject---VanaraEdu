
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    header("Location: /vanaraedu/login.php");
    exit;
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/controllers/SiswaController.php';

$database = new Database();
$db = $database->getConnection();

$controller = new SiswaController($db);

/* Membuat token CSRF khusus halaman siswa */
if (empty($_SESSION['csrf_admin_siswa'])) {
    $_SESSION['csrf_admin_siswa'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_admin_siswa'];

/* Memproses tambah, edit, dan hapus siswa */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($csrfToken, $token)
    ) {
        http_response_code(403);
        exit('Permintaan tidak valid. Silakan muat ulang halaman.');
    }

    $aksi = $_POST['aksi'] ?? '';

    if (!is_string($aksi)) {
        $aksi = '';
    }

    if ($aksi === 'tambah') {

        $hasil = $controller->simpanSiswa($_POST);

    } elseif ($aksi === 'edit') {

        $idSiswa = $_POST['id_siswa'] ?? 0;

        $hasil = $controller->ubahSiswa($idSiswa, $_POST);

    } elseif ($aksi === 'hapus') {

        $idSiswa = $_POST['id_siswa'] ?? 0;

        $hasil = $controller->hapusSiswa($idSiswa);

    } else {

        $hasil = [
            'success' => false,
            'message' => 'Aksi tidak dikenali.'
        ];
    }

    /* Menyimpan notifikasi */
    $_SESSION['flash_siswa'] = $hasil['message'] ?? 'Proses selesai.';

    /* Memperbarui token setelah proses */
    $_SESSION['csrf_admin_siswa'] = bin2hex(random_bytes(32));

    header("Location: /vanaraedu/admin/siswa.php");
    exit;
}

/* Mengambil notifikasi */
$pesan = $_SESSION['flash_siswa'] ?? null;
unset($_SESSION['flash_siswa']);

/* Mengambil seluruh data siswa */
$daftarSiswa = $controller->getSemuaSiswa();

/* Mengambil data siswa untuk diedit */
$dataEdit = null;

if (isset($_GET['edit'])) {

    $idEdit = filter_var($_GET['edit'], FILTER_VALIDATE_INT);

    if ($idEdit && $idEdit > 0) {

        $dataEdit = $controller->getSiswaById($idEdit);

        if (!$dataEdit) {
            $pesan = 'Data siswa tidak ditemukan.';
        }
    } else {
        $pesan = 'ID siswa tidak valid.';
    }
}

$username = $_SESSION['username'] ?? 'Admin';
$csrfToken = $_SESSION['csrf_admin_siswa'];

require __DIR__ . '/../app/views/admin/siswa.php';