<?php

session_start();

if (
    !isset($_SESSION['id_user']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'siswa'
) {
    header("Location: /vanaraedu/login.php");
    exit;
}

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../app/controllers/SiswaController.php";
require_once __DIR__ . "/../app/controllers/PembayaranController.php";

$database = new Database();
$conn = $database->getConnection();

$siswaController = new SiswaController($conn);
$pembayaranController = new PembayaranController($conn);

$siswa = $siswaController->getProfil($_SESSION['id_user']);

if (!$siswa) {
    die("Data profil siswa tidak ditemukan.");
}

// Token keamanan form
if (empty($_SESSION['csrf_pembayaran'])) {
    $_SESSION['csrf_pembayaran'] = bin2hex(random_bytes(32));
}

// Proses upload bukti pembayaran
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

        $id_pembayaran = filter_var(
            $_POST['id_pembayaran'] ?? '',
            FILTER_VALIDATE_INT
        );

        if (!$id_pembayaran || !isset($_FILES['bukti_pembayaran'])) {

            $_SESSION['flash_pembayaran'] = [
                'success' => false,
                'message' => 'Data pembayaran atau file tidak valid.'
            ];

        } else {

            $hasilUpload = $pembayaranController->uploadBuktiPembayaran(
                $id_pembayaran,
                $siswa['id_siswa'],
                $_FILES['bukti_pembayaran']
            );

            $_SESSION['flash_pembayaran'] = $hasilUpload;
        }
    }

    // Token baru setelah proses POST
    $_SESSION['csrf_pembayaran'] = bin2hex(random_bytes(32));

    header("Location: pembayaran.php");
    exit;
}

// Ambil notifikasi
$notifikasi = $_SESSION['flash_pembayaran'] ?? null;
unset($_SESSION['flash_pembayaran']);

// Ambil riwayat pembayaran
$daftarPembayaran = $pembayaranController->getPembayaranSiswa(
    $siswa['id_siswa']
);

$totalTransaksi = count($daftarPembayaran);
$totalLunas = 0;
$totalPending = 0;
$totalGagal = 0;
$totalDibayar = 0;

foreach ($daftarPembayaran as $pembayaran) {

    if ($pembayaran['status_pembayaran'] === 'Lunas') {
        $totalLunas++;
        $totalDibayar += (float) $pembayaran['jumlah_bayar'];

    } elseif ($pembayaran['status_pembayaran'] === 'Pending') {
        $totalPending++;

    } elseif ($pembayaran['status_pembayaran'] === 'Gagal') {
        $totalGagal++;
    }
}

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

    <title>Pembayaran Siswa - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=7">
    <link rel="stylesheet" href="/vanaraedu/public/css/siswa.css?v=6">
</head>

<body>

    <aside class="sidebar">

        <div class="brand">VanaraEdu</div>

        <p>Menu Utama</p>

        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="jadwal.php">📅 Jadwal Kursus</a>
        <a href="materi.php">📚 Materi Kursus</a>
        <a href="nilai.php">📊 Nilai</a>
        <a href="pembayaran.php" class="active">💳 Pembayaran</a>

        <p>Akun</p>

        <a href="profil.php">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>

    </aside>

    <main class="main-content pembayaran-page">

        <header class="topbar">

            <div>
                <h2>Pembayaran Saya</h2>
                <p>Informasi dan riwayat transaksi kursus</p>
            </div>

            <div class="profile">
                👤 <?= e($siswa['nama_lengkap']); ?>
            </div>

        </header>

        <section class="welcome">

            <h1>Riwayat Pembayaran 💳</h1>

            <p>
                Pantau transaksi pembayaran kursus dan status
                pembayaran melalui halaman ini.
            </p>

        </section>

        <?php if ($notifikasi): ?>

            <div class="alert <?= $notifikasi['success'] ? 'alert-success' : 'alert-danger'; ?>"
                 style="padding: 14px 18px; margin-bottom: 20px; border-radius: 10px;
                 background: <?= $notifikasi['success'] ? '#e8f8ee' : '#fdecec'; ?>;
                 color: <?= $notifikasi['success'] ? '#237442' : '#a83232'; ?>;">

                <?= e($notifikasi['message']); ?>

            </div>

        <?php endif; ?>

        <section class="pembayaran-summary">

            <div class="pembayaran-summary-card">
                <div class="pembayaran-icon">🧾</div>

                <div>
                    <p>Total Transaksi</p>
                    <h2><?= $totalTransaksi; ?></h2>
                    <span>Seluruh transaksi</span>
                </div>
            </div>

            <div class="pembayaran-summary-card">
                <div class="pembayaran-icon">✅</div>

                <div>
                    <p>Pembayaran Lunas</p>
                    <h2><?= $totalLunas; ?></h2>
                    <span>Transaksi berhasil</span>
                </div>
            </div>

            <div class="pembayaran-summary-card">
                <div class="pembayaran-icon">⏳</div>

                <div>
                    <p>Menunggu Pembayaran</p>
                    <h2><?= $totalPending; ?></h2>
                    <span>Transaksi pending</span>
                </div>
            </div>

            <div class="pembayaran-summary-card">
                <div class="pembayaran-icon">💰</div>

                <div>
                    <p>Total Dibayarkan</p>
                    <h2>
                        Rp <?= number_format($totalDibayar, 0, ',', '.'); ?>
                    </h2>
                    <span>Akumulasi pembayaran lunas</span>
                </div>
            </div>

        </section>

        <!-- Informasi pembayaran -->
        <section class="content-box" style="margin-bottom: 25px;">

            <div class="pembayaran-header">
                <div>
                    <h3>Informasi Pembayaran</h3>
                    <p>Petunjuk pembayaran kursus VanaraEdu.</p>
                </div>
            </div>

            <div style="padding: 18px; background: #f7f4ff; border-radius: 12px;">

                <p>
                    <strong>Metode pembayaran:</strong> Transfer Bank
                </p>

                <p>
                    Silakan gunakan rekening resmi VanaraEdu yang
                    diberikan oleh admin untuk melakukan pembayaran.
                </p>

                <p style="margin-bottom: 0;">
                    Setelah melakukan transfer, unggah bukti pembayaran
                    pada transaksi yang sesuai.
                </p>

            </div>

        </section>

        <!-- Daftar transaksi -->
        <section class="content-box">

            <div class="pembayaran-header">

                <div>
                    <h3>Daftar Transaksi</h3>
                    <p>Informasi seluruh transaksi pembayaran kursus.</p>
                </div>

                <span class="pembayaran-total">
                    <?= $totalTransaksi; ?> Transaksi
                </span>

            </div>

            <div class="table-responsive">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>ID Transaksi</th>
                            <th>Nama Kursus</th>
                            <th>Jumlah Bayar</th>
                            <th>Metode</th>
                            <th>Tanggal Bayar</th>
                            <th>Status</th>
                            <th>Bukti Pembayaran</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($daftarPembayaran)): ?>

                            <?php foreach ($daftarPembayaran as $index => $pembayaran): ?>

                                <?php
                                $status = $pembayaran['status_pembayaran'];
                                $sudahUpload = !empty($pembayaran['bukti_pembayaran']);
                                ?>

                                <tr>

                                    <td><?= $index + 1; ?></td>

                                    <td>
                                        <span class="transaksi-id">
                                            <?= e($pembayaran['order_id'] ?: 'TRX-' . $pembayaran['id_pembayaran']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <strong>
                                            <?= e($pembayaran['nama_kursus']); ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <strong>
                                            Rp <?= number_format(
                                                (float) $pembayaran['jumlah_bayar'],
                                                0,
                                                ',',
                                                '.'
                                            ); ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= e($pembayaran['metode_pembayaran']); ?>
                                    </td>

                                    <td>
                                        <?= !empty($pembayaran['tanggal_bayar'])
                                            ? date('d-m-Y', strtotime($pembayaran['tanggal_bayar']))
                                            : '-'; ?>
                                    </td>

                                    <td>
                                        <span class="status-pembayaran status-<?= strtolower(e($status)); ?>">
                                            <?= e($status); ?>
                                        </span>

                                        <?php if (!empty($pembayaran['catatan_admin'])): ?>
                                            <p style="font-size: 12px; color: #b83232; margin-top: 6px;">
                                                Catatan: <?= e($pembayaran['catatan_admin']); ?>
                                            </p>
                                        <?php endif; ?>
                                    </td>

                                    <td style="min-width: 220px;">

                                        <?php if ($status === 'Lunas'): ?>

                                            <span style="color: #23834c;">
                                                ✅ Pembayaran terverifikasi
                                            </span>

                                        <?php else: ?>

                                            <?php if ($sudahUpload && $status === 'Pending'): ?>

                                                <p style="font-size: 13px; color: #9a751d;">
                                                    ⏳ Bukti sudah diunggah.
                                                    Menunggu verifikasi admin.
                                                </p>

                                            <?php endif; ?>

                                            <?php if ($sudahUpload): ?>

                                                <a
                                                    href="/vanaraedu/uploads/<?= e($pembayaran['bukti_pembayaran']); ?>"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                >
                                                    Lihat bukti
                                                </a>

                                            <?php endif; ?>

                                            <form
                                                action="pembayaran.php"
                                                method="POST"
                                                enctype="multipart/form-data"
                                                style="margin-top: 10px;"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?= e($_SESSION['csrf_pembayaran']); ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="id_pembayaran"
                                                    value="<?= (int) $pembayaran['id_pembayaran']; ?>"
                                                >

                                                <input
                                                    type="file"
                                                    name="bukti_pembayaran"
                                                    accept=".jpg,.jpeg,.png,.webp"
                                                    required
                                                    style="width: 100%; font-size: 12px;"
                                                >

                                                <small>
                                                    JPG, PNG, WEBP (maks. 5 MB)
                                                </small>

                                                <button
                                                    type="submit"
                                                    style="display: block; margin-top: 8px; padding: 8px 12px;
                                                    border: none; border-radius: 7px; background: #8b70c9;
                                                    color: white; cursor: pointer;"
                                                >
                                                    <?= $sudahUpload ? 'Upload Ulang' : 'Upload Bukti'; ?>
                                                </button>

                                            </form>

                                        <?php endif; ?>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="8">

                                    <div class="pembayaran-empty">

                                        <div class="pembayaran-empty-icon">💳</div>

                                        <h3>Belum Ada Transaksi</h3>

                                        <p>
                                            Kamu belum memiliki riwayat pembayaran kursus.
                                        </p>

                                    </div>

                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <div class="pembayaran-footer">

                <a href="dashboard.php" class="btn-dashboard">
                    Kembali ke Dashboard
                </a>

            </div>

        </section>

    </main>

</body>
</html>