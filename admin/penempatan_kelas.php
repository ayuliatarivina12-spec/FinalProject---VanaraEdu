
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
require_once __DIR__ . '/../app/controllers/PendaftaranController.php';

$database = new Database();
$db = $database->getConnection();

$controller = new PendaftaranController($db);

/* Membuat token CSRF */
if (empty($_SESSION['csrf_penempatan_kelas'])) {
    $_SESSION['csrf_penempatan_kelas'] = bin2hex(random_bytes(32));
}

$pesan = '';
$jenisPesan = '';

/* Memproses penempatan kelas */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_penempatan_kelas'], $token)
    ) {
        $pesan = 'Permintaan tidak valid. Silakan muat ulang halaman.';
        $jenisPesan = 'error';

    } else {

        $idPendaftaranInput = $_POST['id_pendaftaran'] ?? '';
        $idKelasInput = $_POST['id_kelas'] ?? '';

        $idPendaftaran = is_scalar($idPendaftaranInput)
            ? filter_var($idPendaftaranInput, FILTER_VALIDATE_INT)
            : false;

        $idKelas = is_scalar($idKelasInput)
            ? filter_var($idKelasInput, FILTER_VALIDATE_INT)
            : false;

        if (!$idPendaftaran || $idPendaftaran <= 0) {
            $pesan = 'ID pendaftaran tidak valid.';
            $jenisPesan = 'error';

        } elseif (!$idKelas || $idKelas <= 0) {
            $pesan = 'Silakan pilih kelas terlebih dahulu.';
            $jenisPesan = 'error';

        } else {

            $hasil = $controller->tempatkanKeKelas(
                $idPendaftaran,
                $idKelas
            );

            $pesan = $hasil['message'] ?? 'Terjadi kesalahan saat menempatkan siswa.';
            $jenisPesan = !empty($hasil['success']) ? 'success' : 'error';
        }
    }

    $_SESSION['csrf_penempatan_kelas'] = bin2hex(random_bytes(32));

    $_SESSION['flash_penempatan_kelas'] = [
        'pesan' => $pesan,
        'jenis' => $jenisPesan
    ];

    header("Location: /vanaraedu/admin/penempatan_kelas.php");
    exit;
}

/* Mengambil pesan setelah redirect */
if (isset($_SESSION['flash_penempatan_kelas'])) {

    $pesan = $_SESSION['flash_penempatan_kelas']['pesan'];
    $jenisPesan = $_SESSION['flash_penempatan_kelas']['jenis'];

    unset($_SESSION['flash_penempatan_kelas']);
}

/* Mengambil pendaftaran siswa aktif */
$daftarPendaftaran = $controller->getPendaftaranAktifUntukKelas();

/* Menyiapkan daftar kelas untuk setiap siswa */
if (!empty($daftarPendaftaran)) {

    foreach ($daftarPendaftaran as &$pendaftaran) {

        $pendaftaran['daftar_kelas'] = $controller->getKelasByKursus(
            (int) $pendaftaran['id_kursus']
        );
    }

    unset($pendaftaran);
}

$username = $_SESSION['username'] ?? 'Admin';
$csrfToken = $_SESSION['csrf_penempatan_kelas'];

require __DIR__ . '/../app/views/admin/penempatan_kelas.php';