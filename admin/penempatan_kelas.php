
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

// Token CSRF
if (empty($_SESSION['csrf_penempatan_kelas'])) {
    $_SESSION['csrf_penempatan_kelas'] = bin2hex(random_bytes(32));
}

$pesan = '';
$jenisPesan = '';

// Proses penempatan kelas
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_penempatan_kelas'], $token)
    ) {
        $pesan = 'Permintaan tidak valid. Silakan muat ulang halaman.';
        $jenisPesan = 'error';

    } else {

        $idPendaftaran = (int) ($_POST['id_pendaftaran'] ?? 0);
        $idKelas = (int) ($_POST['id_kelas'] ?? 0);

        if ($idKelas <= 0) {
            $pesan = 'Silakan pilih kelas terlebih dahulu.';
            $jenisPesan = 'error';
        } else {
            $hasil = $controller->tempatkanKeKelas(
                $idPendaftaran,
                $idKelas
            );

            $pesan = $hasil['message'];
            $jenisPesan = $hasil['success'] ? 'success' : 'error';
        }
    }

    $_SESSION['csrf_penempatan_kelas'] = bin2hex(random_bytes(32));

    $_SESSION['flash_penempatan_kelas'] = [
        'pesan' => $pesan,
        'jenis' => $jenisPesan
    ];

    header("Location: penempatan_kelas.php");
    exit;
}

// Ambil pesan setelah redirect
if (isset($_SESSION['flash_penempatan_kelas'])) {
    $pesan = $_SESSION['flash_penempatan_kelas']['pesan'];
    $jenisPesan = $_SESSION['flash_penempatan_kelas']['jenis'];

    unset($_SESSION['flash_penempatan_kelas']);
}

// Ambil pendaftaran yang sudah aktif dan lunas
$daftarPendaftaran = $controller->getPendaftaranAktifUntukKelas();

$username = $_SESSION['username'] ?? 'Admin';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penempatan Kelas - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css">
    <link rel="stylesheet" href="/vanaraedu/public/css/admin.css">
</head>

<body>

    <aside class="sidebar">

        <div class="brand">
            VanaraEdu
        </div>

        <p>Menu Utama</p>

        <a href="/vanaraedu/admin/dashboard.php">
            🏠 Dashboard
        </a>

        <a href="/vanaraedu/admin/kursus.php">
            📚 Kelola Kursus
        </a>

        <a href="/vanaraedu/admin/kelola_pengguna.php">
            👥 Kelola Pengguna
        </a>

        <p>Manajemen</p>

        <a href="/vanaraedu/admin/siswa.php">
            🎓 Data Siswa
        </a>

        <a href="/vanaraedu/admin/penempatan_kelas.php" class="active">
            🏫 Penempatan Kelas
        </a>

        <a href="/vanaraedu/admin/tutor.php">
            👨‍🏫 Data Tutor
        </a>

        <a href="/vanaraedu/admin/jadwal.php">
            📅 Data Jadwal
        </a>

        <a href="/vanaraedu/admin/pembayaran.php">
            💳 Data Pembayaran
        </a>

        <p>Akun</p>

        <a href="/vanaraedu/logout.php">
            🚪 Logout
        </a>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <div>
                <h2>Penempatan Kelas</h2>
                <p>Atur kelas untuk siswa yang sudah menyelesaikan pembayaran.</p>
            </div>

            <div class="profile">
                👤 <?= e($username) ?>
            </div>

        </header>

        <section class="jadwal-page">

            <?php if ($pesan !== ''): ?>
                <div class="content-box">
                    <p style="color: <?= $jenisPesan === 'success' ? 'green' : 'red' ?>;">
                        <?= e($pesan) ?>
                    </p>
                </div>
            <?php endif; ?>

            <div class="content-box">

                <h3>Daftar Siswa Aktif</h3>

                <p>
                    Hanya siswa dengan status pendaftaran Aktif dan pembayaran Lunas
                    yang dapat ditempatkan ke kelas.
                </p>

                <div class="table-responsive">

                    <table class="data-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>Kursus</th>
                                <th>Kelas Saat Ini</th>
                                <th>Pilih Kelas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($daftarPendaftaran)): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($daftarPendaftaran as $pendaftaran): ?>

                                    <?php
                                    $daftarKelas = $controller->getKelasByKursus(
                                        (int) $pendaftaran['id_kursus']
                                    );
                                    ?>

                                    <tr>

                                        <td><?= $no++ ?></td>

                                        <td>
                                            <?= e($pendaftaran['nama_siswa']) ?>
                                        </td>

                                        <td>
                                            <?= e($pendaftaran['nama_kursus']) ?>
                                        </td>

                                        <td>
                                            <?= !empty($pendaftaran['nama_kelas'])
                                                ? e($pendaftaran['nama_kelas'])
                                                : '<span>Belum ditempatkan</span>' ?>
                                        </td>

                                        <td>

                                            <form
                                                method="POST"
                                                action="penempatan_kelas.php"
                                                id="form-<?= (int) $pendaftaran['id_pendaftaran'] ?>"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?= e($_SESSION['csrf_penempatan_kelas']) ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="id_pendaftaran"
                                                    value="<?= (int) $pendaftaran['id_pendaftaran'] ?>"
                                                >

                                                <select
                                                    name="id_kelas"
                                                    required
                                                    form="form-<?= (int) $pendaftaran['id_pendaftaran'] ?>"
                                                >

                                                    <option value="">
                                                        -- Pilih Kelas --
                                                    </option>

                                                    <?php foreach ($daftarKelas as $kelas): ?>

                                                        <?php
                                                        $penuh = (int) $kelas['jumlah_siswa'] >= (int) $kelas['kapasitas'];

                                                        $kelasTerpilih =
                                                            (int) $pendaftaran['id_kelas'] === (int) $kelas['id_kelas'];
                                                        ?>

                                                        <option
                                                            value="<?= (int) $kelas['id_kelas'] ?>"
                                                            <?= $kelasTerpilih ? 'selected' : '' ?>
                                                            <?= $penuh && !$kelasTerpilih ? 'disabled' : '' ?>
                                                        >
                                                            <?= e($kelas['nama_kelas']) ?>
                                                            (<?= (int) $kelas['jumlah_siswa'] ?>/<?= (int) $kelas['kapasitas'] ?> siswa)
                                                            <?= $penuh && !$kelasTerpilih ? '- PENUH' : '' ?>
                                                        </option>

                                                    <?php endforeach; ?>

                                                </select>

                                            </form>

                                        </td>

                                        <td>

                                            <button
                                                type="submit"
                                                class="btn-edit"
                                                form="form-<?= (int) $pendaftaran['id_pendaftaran'] ?>"
                                            >
                                                Simpan
                                            </button>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="6" class="empty-data">
                                        Belum ada siswa yang memenuhi syarat penempatan kelas.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </section>

    </main>

</body>

</html>