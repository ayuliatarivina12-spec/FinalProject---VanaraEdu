
<?php

session_start();

if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'orangtua'
) {
    header("Location: /vanaraedu/login.php");
    exit;
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/controllers/OrangtuaController.php';

$database = new Database();
$db = $database->getConnection();

$orangtuaController = new OrangtuaController($db);

$profil = $orangtuaController->getProfil($_SESSION['id_user']);

if (!$profil) {
    die("Data profil orang tua tidak ditemukan.");
}

$daftarPembayaran = $orangtuaController->getPembayaranSemuaAnak($_SESSION['id_user']);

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
    return htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8');
}

function rupiah($angka)
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function statusClass($status)
{
    if ($status === 'Lunas') {
        return 'status-lunas';
    }

    if ($status === 'Pending') {
        return 'status-pending';
    }

    if ($status === 'Gagal') {
        return 'status-gagal';
    }

    return 'status-lainnya';
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Anak - VanaraEdu</title>
    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=8">
    <link rel="stylesheet" href="/vanaraedu/public/css/orangtua.css?v=14">
</head>

<body>

    <aside class="sidebar">

        <div class="brand">VanaraEdu</div>

        <p>Menu Utama</p>

        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="profil_anak.php">👨‍👩‍👧 Profil Anak</a>
        <a href="perkembangan_anak.php">📈 Perkembangan Anak</a>
        <a href="jadwal.php">📅 Jadwal Kursus</a>
        <a href="materi.php">📚 Materi Kursus</a>
        <a href="nilai.php">📊 Nilai Anak</a>
        <a href="pembayaran.php" class="active">💳 Pembayaran</a>
        <a href="absensi.php">📝 Absensi</a>

        <p>Akun</p>

        <a href="profil.php">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>

    </aside>

    <main class="main-content pembayaran-orangtua-page">

        <header class="topbar">
            <div>
                <h2>Pembayaran Anak</h2>
                <p>Pantau riwayat dan status pembayaran kursus anak</p>
            </div>

            <div class="profile">
                👤 <?= e($profil['nama_lengkap']) ?>
            </div>
        </header>

        <section class="welcome">
            <h2>Informasi Pembayaran</h2>
            <p>
                Pantau seluruh transaksi pembayaran kursus anak,
                mulai dari pembayaran yang menunggu hingga yang telah lunas.
            </p>
        </section>

        <section class="card-container pembayaran-summary">

            <div class="dashboard-card">
                <div class="card-icon">🧾</div>
                <h3>Total Transaksi</h3>
                <h2><?= $totalTransaksi ?></h2>
                <p>Seluruh transaksi pembayaran</p>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">✅</div>
                <h3>Pembayaran Lunas</h3>
                <h2><?= $totalLunas ?></h2>
                <p>Transaksi berhasil dibayar</p>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">⏳</div>
                <h3>Pembayaran Pending</h3>
                <h2><?= $totalPending ?></h2>
                <p>Transaksi menunggu pembayaran</p>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">💰</div>
                <h3>Total Dibayar</h3>
                <h2 class="pembayaran-nominal"><?= rupiah($totalDibayar) ?></h2>
                <p>Akumulasi pembayaran lunas</p>
            </div>

        </section>

        <section class="content-box pembayaran-content-box">

            <div class="pembayaran-section-header">
                <div>
                    <h3>Riwayat Pembayaran</h3>
                    <p>Daftar transaksi pembayaran seluruh anak.</p>
                </div>
            </div>

            <?php if (!empty($daftarPembayaran)): ?>

                <div class="table-responsive">

                    <table class="data-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Anak</th>
                                <th>Kursus</th>
                                <th>Order ID</th>
                                <th>Jumlah</th>
                                <th>Metode</th>
                                <th>Tanggal Bayar</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($daftarPembayaran as $index => $pembayaran): ?>

                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= e($pembayaran['nama_anak']) ?></td>
                                    <td><?= e($pembayaran['nama_kursus']) ?></td>
                                    <td><?= e($pembayaran['order_id']) ?></td>
                                    <td><?= rupiah($pembayaran['jumlah_bayar']) ?></td>
                                    <td>
                                        <?= e(
                                            !empty($pembayaran['payment_type'])
                                                ? $pembayaran['payment_type']
                                                : $pembayaran['metode_pembayaran']
                                        ) ?>
                                    </td>
                                    <td><?= e($pembayaran['tanggal_bayar']) ?></td>
                                    <td>
                                        <span class="pembayaran-status <?= e(statusClass($pembayaran['status_pembayaran'])) ?>">
                                            <?= e($pembayaran['status_pembayaran']) ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="empty-data pembayaran-empty">
                    <div class="pembayaran-empty-icon">💳</div>
                    <h3>Belum Ada Riwayat Pembayaran</h3>
                    <p>
                        Belum terdapat transaksi pembayaran untuk anak Anda.
                        Riwayat pembayaran akan muncul setelah transaksi dibuat.
                    </p>
                </div>

            <?php endif; ?>

        </section>

    </main>

</body>
</html>