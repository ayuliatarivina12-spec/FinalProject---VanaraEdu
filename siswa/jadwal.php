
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
require_once __DIR__ . "/../app/controllers/JadwalController.php";
require_once __DIR__ . "/../app/controllers/SiswaController.php";

$database = new Database();
$conn = $database->getConnection();

$jadwalController = new JadwalController($conn);
$siswaController = new SiswaController($conn);

$siswa = $siswaController->getProfil($_SESSION['id_user']);

if (!$siswa) {
    die("Data profil siswa tidak ditemukan.");
}

$daftarJadwal = $jadwalController->getJadwalSiswa(
    $siswa['id_siswa']
);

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
    <title>Jadwal Kursus - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=7">
    <link rel="stylesheet" href="/vanaraedu/public/css/siswa.css?v=3">
</head>

<body>

    <aside class="sidebar">

        <div class="brand">VanaraEdu</div>

        <p>Menu Utama</p>

        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="jadwal.php" class="active">📅 Jadwal Kursus</a>
        <a href="materi.php">📚 Materi Kursus</a>
        <a href="nilai.php">📊 Nilai</a>
        <a href="pembayaran.php">💳 Pembayaran</a>

        <p>Akun</p>

        <a href="profil.php">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>

    </aside>

    <main class="main-content jadwal-page">

        <header class="topbar">

            <div>
                <h2>Jadwal Kursus</h2>
                <p>Informasi jadwal pembelajaran kamu</p>
            </div>

            <div class="profile">
                👤 <?= e($siswa['nama_lengkap']); ?>
            </div>

        </header>

        <section class="welcome">

            <h1>Jadwal Belajar Saya 📅</h1>

            <p>
                Lihat seluruh jadwal kursus, kelas, tutor,
                serta waktu pembelajaran yang telah terdaftar.
            </p>

        </section>

        <section class="content-box">

            <div class="jadwal-header">
                <div>
                    <h3>Daftar Jadwal Kursus</h3>
                    <p>Berikut merupakan jadwal kursus yang terdaftar pada akun kamu.</p>
                </div>

                <span class="jadwal-total">
                    <?= count($daftarJadwal); ?> Jadwal
                </span>
            </div>

            <div class="table-responsive">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Kursus</th>
                            <th>Kelas</th>
                            <th>Tutor</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($daftarJadwal)): ?>

                            <?php foreach ($daftarJadwal as $index => $jadwal): ?>

                                <tr>
                                    <td><?= $index + 1; ?></td>

                                    <td>
                                        <strong><?= e($jadwal['nama_kursus']); ?></strong>
                                    </td>

                                    <td><?= e($jadwal['nama_kelas']); ?></td>

                                    <td><?= e($jadwal['nama_tutor']); ?></td>

                                    <td>
                                        <?= date('d-m-Y', strtotime($jadwal['tanggal'])); ?>
                                    </td>

                                    <td>
                                        <?= e(substr($jadwal['jam_mulai'], 0, 5)); ?>
                                        -
                                        <?= e(substr($jadwal['jam_selesai'], 0, 5)); ?>
                                    </td>

                                    <td>
                                        <span class="status-jadwal">
                                            <?= e($jadwal['status']); ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7">
                                    <div class="empty-data">
                                        <div class="empty-icon">📅</div>
                                        <h3>Belum Ada Jadwal Kursus</h3>
                                        <p>
                                            Jadwal kursus kamu akan muncul di sini
                                            setelah pendaftaran diaktifkan.
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <div class="jadwal-footer">

                <a href="dashboard.php" class="btn-dashboard">
                    Kembali ke Dashboard
                </a>

            </div>

        </section>

    </main>

</body>

</html>