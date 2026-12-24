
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

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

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

        $aksi = $_POST['aksi'] ?? '';

        if ($aksi === 'tambah' || $aksi === 'edit') {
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

            if ($aksi === 'tambah') {
                $hasil = $penggunaController->tambahPengguna($data);
            } else {
                $idUser = (int) ($_POST['id_user'] ?? 0);

                $hasil = $penggunaController->editPengguna(
                    $idUser,
                    $data
                );
            }

        } elseif ($aksi === 'status') {
            $idUser = (int) ($_POST['id_user'] ?? 0);
            $statusBaru = $_POST['status'] ?? '';

            if ($idUser === (int) $_SESSION['id_user'] &&
                $statusBaru === 'Nonaktif') {
                throw new Exception(
                    "Akun admin yang sedang digunakan tidak dapat dinonaktifkan."
                );
            }

            $hasil = $penggunaController->ubahStatus(
                $idUser,
                $statusBaru
            );

        } else {
            throw new Exception("Aksi tidak dikenali.");
        }

        $_SESSION['flash_pengguna'] = [
            'jenis' => !empty($hasil['success']) ? 'success' : 'danger',
            'pesan' => $hasil['message'] ?? 'Permintaan selesai.'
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

$pesan = $_SESSION['flash_pengguna'] ?? null;
unset($_SESSION['flash_pengguna']);

$daftarOrangtua = $penggunaController->getDaftarOrangtua();
$daftarPengguna = $penggunaController->getDaftarPengguna();

$daftarOrangtua = is_array($daftarOrangtua)
    ? $daftarOrangtua
    : [];

$daftarPengguna = is_array($daftarPengguna)
    ? $daftarPengguna
    : [];

$editPengguna = null;

if (isset($_GET['edit'])) {
    $editPengguna = $penggunaController->getPenggunaById(
        (int) $_GET['edit']
    );

    if (!$editPengguna) {
        $pesan = [
            'jenis' => 'danger',
            'pesan' => 'Data pengguna yang akan diedit tidak ditemukan.'
        ];
    }
}

require_once __DIR__ . '/../app/views/admin/kelola_pengguna.php';