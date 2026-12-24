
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
require_once __DIR__ . '/../app/controllers/PembayaranController.php';

$database = new Database();
$db = $database->getConnection();

$controller = new PembayaranController($db);

/* Membuat token CSRF */
if (empty($_SESSION['csrf_admin_pembayaran'])) {
    $_SESSION['csrf_admin_pembayaran'] = bin2hex(random_bytes(32));
}

$pesan = '';
$jenisPesan = '';

/* Memproses persetujuan dan penolakan pembayaran */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_admin_pembayaran'], $token)
    ) {
        $pesan = 'Permintaan tidak valid. Silakan muat ulang halaman.';
        $jenisPesan = 'error';

    } else {

        $idPembayaran = filter_var(
            $_POST['id_pembayaran'] ?? 0,
            FILTER_VALIDATE_INT
        );

        $aksi = $_POST['aksi'] ?? '';

        if (!$idPembayaran || $idPembayaran <= 0) {

            $pesan = 'ID pembayaran tidak valid.';
            $jenisPesan = 'error';

        } elseif ($aksi === 'terima') {

            $berhasil = $controller->verifikasiPembayaran($idPembayaran);

            if ($berhasil) {
                $pesan = 'Pembayaran berhasil disetujui. Pendaftaran siswa telah diproses.';
                $jenisPesan = 'success';
            } else {
                $pesan = 'Pembayaran gagal disetujui. Periksa bukti dan status pembayaran.';
                $jenisPesan = 'error';
            }

        } elseif ($aksi === 'tolak') {

            $catatan = trim($_POST['catatan_admin'] ?? '');

            if ($catatan === '') {

                $pesan = 'Alasan penolakan wajib diisi.';
                $jenisPesan = 'error';

            } elseif (strlen($catatan) > 1000) {

                $pesan = 'Alasan penolakan maksimal 1000 karakter.';
                $jenisPesan = 'error';

            } else {

                $berhasil = $controller->tolakPembayaran(
                    $idPembayaran,
                    $catatan
                );

                if ($berhasil) {
                    $pesan = 'Pembayaran berhasil ditolak.';
                    $jenisPesan = 'success';
                } else {
                    $pesan = 'Pembayaran gagal ditolak. Periksa status transaksi.';
                    $jenisPesan = 'error';
                }
            }

        } else {

            $pesan = 'Aksi pembayaran tidak dikenal.';
            $jenisPesan = 'error';
        }
    }

    /* Memperbarui token CSRF */
    $_SESSION['csrf_admin_pembayaran'] = bin2hex(random_bytes(32));

    /* Menyimpan notifikasi */
    $_SESSION['flash_pembayaran_admin'] = [
        'pesan' => $pesan,
        'jenis' => $jenisPesan
    ];

    header("Location: /vanaraedu/admin/pembayaran.php");
    exit;
}

/* Mengambil notifikasi */
if (isset($_SESSION['flash_pembayaran_admin'])) {

    $pesan = $_SESSION['flash_pembayaran_admin']['pesan'];
    $jenisPesan = $_SESSION['flash_pembayaran_admin']['jenis'];

    unset($_SESSION['flash_pembayaran_admin']);
}

/* Mengambil data pembayaran */
$daftarPembayaran = $controller->getSemuaPembayaran();
$statistik = $controller->getStatistikPembayaran();

$dataDetail = null;

if (isset($_GET['detail'])) {

    $idDetail = filter_var(
        $_GET['detail'],
        FILTER_VALIDATE_INT
    );

    if ($idDetail && $idDetail > 0) {
        $dataDetail = $controller->getPembayaranById($idDetail);
    }
}

$username = $_SESSION['username'] ?? 'Admin';

/* Memuat halaman tampilan */
require __DIR__ . '/../app/views/admin/pembayaran.php';