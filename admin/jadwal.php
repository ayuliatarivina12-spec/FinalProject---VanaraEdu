
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['id_user']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    header("Location: /vanaraedu/login.php");
    exit;
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/controllers/JadwalController.php';

$database = new Database();
$db = $database->getConnection();

$controller = new JadwalController($db);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !isset($_SESSION['csrf_token']) ||
        !is_string($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        exit('Permintaan tidak valid. Silakan muat ulang halaman.');
    }

    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'simpan') {

        $hasil = $controller->simpanJadwal($_POST);

    } elseif ($aksi === 'hapus') {

        $hasil = $controller->hapusJadwal(
            $_POST['id_jadwal'] ?? 0
        );

    } else {

        $hasil = [
            'success' => false,
            'message' => 'Aksi tidak dikenali.'
        ];
    }

    $_SESSION['flash_jadwal'] = $hasil['message'];

    header("Location: jadwal.php");
    exit;
}

$pesan = $_SESSION['flash_jadwal'] ?? null;
unset($_SESSION['flash_jadwal']);

$dataForm = $controller->getDataForm();

$daftarJadwal = $controller->getSemuaJadwal();

$dataEdit = null;

if (isset($_GET['edit'])) {

    $idEdit = (int) $_GET['edit'];

    if ($idEdit > 0) {

        $dataEdit = $controller->getJadwalById($idEdit);

        if (!$dataEdit) {
            $pesan = 'Data jadwal tidak ditemukan.';
        }
    }
}

require_once __DIR__ . '/../app/views/admin/jadwal.php';

?>