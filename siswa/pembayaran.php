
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
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($daftarPembayaran)): ?>

                            <?php foreach ($daftarPembayaran as $index => $pembayaran): ?>

                                <tr>
                                    <td><?= $index + 1; ?></td>

                                    <td>
                                        <span class="transaksi-id">
                                            <?= e($pembayaran['order_id'] ?: '-'); ?>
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
                                        <span class="status-pembayaran status-<?= strtolower(e($pembayaran['status_pembayaran'])); ?>">
                                            <?= e($pembayaran['status_pembayaran']); ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7">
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