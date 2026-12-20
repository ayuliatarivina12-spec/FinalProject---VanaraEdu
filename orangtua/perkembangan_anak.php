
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

$daftarPerkembangan = $orangtuaController->getPerkembanganSemuaAnak(
    $_SESSION['id_user']
);

function e($value)
{
    return htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8');
}

function rataNilai($nilai)
{
    if ($nilai === null) {
        return '-';
    }

    return number_format((float) $nilai, 2, ',', '.');
}

function persentaseHadir($hadir, $total)
{
    if ((int) $total === 0) {
        return 0;
    }

    return round(((int) $hadir / (int) $total) * 100, 1);
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perkembangan Anak - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=8">
    <link rel="stylesheet" href="/vanaraedu/public/css/orangtua.css?v=10">
</head>

<body>

    <aside class="sidebar">

        <div class="brand">VanaraEdu</div>

        <p>Menu Utama</p>

        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="profil_anak.php">👨‍👩‍👧 Profil Anak</a>
        <a href="perkembangan_anak.php" class="active">📈 Perkembangan Anak</a>
        <a href="nilai.php">📊 Nilai</a>
        <a href="pembayaran.php">💳 Pembayaran</a>
        <a href="absensi.php">📝 Absensi</a>

        <p>Akun</p>

        <a href="profil.php">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>

    </aside>

    <main class="main-content perkembangan-page">

        <header class="topbar">

            <div>
                <h2>Perkembangan Anak</h2>
                <p>Pantau hasil belajar dan kehadiran anak</p>
            </div>

            <div class="profile">
                👤 <?= e($profil['nama_lengkap']) ?>
            </div>

        </header>

        <section class="welcome">
            <h2>Perkembangan Belajar Anak</h2>
            <p>
                Pantau rata-rata nilai, jumlah kehadiran, dan persentase
                kehadiran anak selama mengikuti kursus di VanaraEdu.
            </p>
        </section>

        <?php if (!empty($daftarPerkembangan)): ?>

            <?php foreach ($daftarPerkembangan as $anak): ?>

                <?php
                $totalAbsensi = (int) ($anak['total_absensi'] ?? 0);
                $totalHadir = (int) ($anak['total_hadir'] ?? 0);
                $totalIzin = (int) ($anak['total_izin'] ?? 0);
                $totalSakit = (int) ($anak['total_sakit'] ?? 0);
                $totalAlfa = (int) ($anak['total_alfa'] ?? 0);
                $totalPenilaian = (int) ($anak['total_penilaian'] ?? 0);

                $persentase = persentaseHadir($totalHadir, $totalAbsensi);
                ?>

                <section class="content-box perkembangan-box">

                    <h3>Perkembangan <?= e($anak['nama_anak']) ?></h3>

                    <div class="card-container">

                        <div class="dashboard-card">
                            <div class="card-icon">📊</div>
                            <h3>Rata-rata Nilai</h3>
                            <h2><?= rataNilai($anak['rata_rata_nilai']) ?></h2>
                            <p>Dari <?= $totalPenilaian ?> penilaian</p>
                        </div>

                        <div class="dashboard-card">
                            <div class="card-icon">📅</div>
                            <h3>Total Kehadiran</h3>
                            <h2><?= $totalHadir ?></h2>
                            <p>Dari <?= $totalAbsensi ?> catatan absensi</p>
                        </div>

                        <div class="dashboard-card">
                            <div class="card-icon">📈</div>
                            <h3>Persentase Kehadiran</h3>
                            <h2><?= $persentase ?>%</h2>
                            <p>Kehadiran anak</p>
                        </div>

                    </div>

                    <h3 class="rekap-title">Rekap Kehadiran</h3>

                    <div class="table-responsive">

                        <table class="data-table">

                            <thead>
                                <tr>
                                    <th>Keterangan</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td>Hadir</td>
                                    <td><?= $totalHadir ?></td>
                                </tr>

                                <tr>
                                    <td>Izin</td>
                                    <td><?= $totalIzin ?></td>
                                </tr>

                                <tr>
                                    <td>Sakit</td>
                                    <td><?= $totalSakit ?></td>
                                </tr>

                                <tr>
                                    <td>Alfa</td>
                                    <td><?= $totalAlfa ?></td>
                                </tr>
                            </tbody>

                        </table>

                    </div>

                </section>

            <?php endforeach; ?>

        <?php else: ?>

            <section class="content-box perkembangan-box">

                <h3>Perkembangan Anak</h3>

                <div class="empty-data">
                    Belum ada data siswa yang terhubung dengan akun Anda.
                </div>

            </section>

        <?php endif; ?>

    </main>

</body>

</html>