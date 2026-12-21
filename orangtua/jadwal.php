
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

$daftarAnak = $orangtuaController->getDaftarAnak($_SESSION['id_user']);

$idAnak = array_column($daftarAnak, 'id_siswa');
$daftarJadwal = [];

if (!empty($idAnak)) {
    $placeholder = implode(',', array_fill(0, count($idAnak), '?'));

    $query = "SELECT
                s.nama_lengkap AS nama_siswa,
                k.nama_kursus,
                kl.nama_kelas,
                t.nama_lengkap AS nama_tutor,
                j.tanggal,
                j.jam_mulai,
                j.jam_selesai,
                j.status
              FROM jadwal j
              INNER JOIN kursus k ON j.id_kursus = k.id_kursus
              INNER JOIN kelas kl ON j.id_kelas = kl.id_kelas
              INNER JOIN tutor t ON j.id_tutor = t.id_tutor
              INNER JOIN pendaftaran p ON p.id_kursus = j.id_kursus
              INNER JOIN siswa s ON p.id_siswa = s.id_siswa
              WHERE s.id_siswa IN ($placeholder)
              AND p.status_pendaftaran IN ('Aktif', 'Selesai')
              ORDER BY j.tanggal ASC, j.jam_mulai ASC";

    $stmt = $db->prepare($query);
    $stmt->execute($idAnak);
    $daftarJadwal = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$totalJadwal = count($daftarJadwal);
$totalAnak = count($daftarAnak);

function e($value)
{
    return htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Kursus - VanaraEdu</title>
    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=8">
    <link rel="stylesheet" href="/vanaraedu/public/css/orangtua.css?v=12">
</head>

<body>

    <aside class="sidebar">

        <div class="brand">VanaraEdu</div>

        <p>Menu Utama</p>

        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="profil_anak.php">👨‍👩‍👧 Profil Anak</a>
        <a href="perkembangan_anak.php">📈 Perkembangan Anak</a>
        <a href="jadwal.php" class="active">📅 Jadwal Kursus</a>
        <a href="materi.php">📚 Materi Kursus</a>
        <a href="nilai.php">📊 Nilai Anak</a>
        <a href="pembayaran.php">💳 Pembayaran</a>
        <a href="absensi.php">📝 Absensi</a>

        <p>Akun</p>

        <a href="profil.php">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>

    </aside>

    <main class="main-content jadwal-orangtua-page">

        <header class="topbar">
            <div>
                <h2>Jadwal Kursus Anak</h2>
                <p>Pantau jadwal belajar dan kegiatan kursus anak Anda</p>
            </div>

            <div class="profile">
                👤 <?= e($profil['nama_lengkap']) ?>
            </div>
        </header>

        <section class="welcome">
            <h2>Jadwal Belajar Anak</h2>
            <p>
                Lihat informasi jadwal kursus, kelas, tutor, dan waktu
                pembelajaran anak selama mengikuti program kursus.
            </p>
        </section>

        <section class="card-container jadwal-summary">

            <div class="dashboard-card">
                <div class="card-icon">👨‍👩‍👧</div>
                <h3>Total Anak</h3>
                <h2><?= $totalAnak ?></h2>
                <p>Anak yang terhubung dengan akun Anda</p>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">📅</div>
                <h3>Total Jadwal</h3>
                <h2><?= $totalJadwal ?></h2>
                <p>Jadwal kursus yang tercatat</p>
            </div>

        </section>

        <section class="content-box jadwal-content-box">

            <div class="jadwal-section-header">
                <div>
                    <h3>Daftar Jadwal Kursus</h3>
                    <p>Informasi lengkap kegiatan pembelajaran anak.</p>
                </div>
            </div>

            <?php if (!empty($daftarJadwal)): ?>

                <div class="table-responsive">
                    <table class="data-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Anak</th>
                                <th>Kursus</th>
                                <th>Kelas</th>
                                <th>Tutor</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($daftarJadwal as $index => $jadwal): ?>

                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= e($jadwal['nama_siswa']) ?></td>
                                    <td><?= e($jadwal['nama_kursus']) ?></td>
                                    <td><?= e($jadwal['nama_kelas']) ?></td>
                                    <td><?= e($jadwal['nama_tutor']) ?></td>
                                    <td>
                                        <?= !empty($jadwal['tanggal'])
                                            ? date('d-m-Y', strtotime($jadwal['tanggal']))
                                            : '-' ?>
                                    </td>
                                    <td>
                                        <?= e(substr($jadwal['jam_mulai'] ?? '-', 0, 5)) ?>
                                        -
                                        <?= e(substr($jadwal['jam_selesai'] ?? '-', 0, 5)) ?>
                                    </td>
                                    <td>
                                        <span class="jadwal-status">
                                            <?= e($jadwal['status']) ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>

            <?php else: ?>

                <div class="empty-data jadwal-empty">
                    <div class="jadwal-empty-icon">📅</div>
                    <h3>Belum Ada Jadwal Kursus</h3>
                    <p>
                        Jadwal kursus anak Anda belum tersedia.
                        Jadwal akan ditampilkan setelah pendaftaran kursus
                        berstatus Aktif atau Selesai dan jadwal dibuat.
                    </p>
                </div>

            <?php endif; ?>

        </section>

    </main>

</body>
</html>