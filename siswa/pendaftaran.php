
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
require_once __DIR__ . "/../app/controllers/PendaftaranController.php";

$database = new Database();
$conn = $database->getConnection();

$siswaController = new SiswaController($conn);
$pendaftaranController = new PendaftaranController($conn);

$siswa = $siswaController->getProfil($_SESSION['id_user']);

if (!$siswa) {
    die("Data profil siswa tidak ditemukan.");
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $_SESSION['flash_message'] = [
            'type' => 'error',
            'message' => 'Permintaan tidak valid. Silakan coba kembali.'
        ];
    } else {
        $id_kursus = filter_input(INPUT_POST, 'id_kursus', FILTER_VALIDATE_INT);

        if (!$id_kursus) {
            $_SESSION['flash_message'] = [
                'type' => 'error',
                'message' => 'Kursus yang dipilih tidak valid.'
            ];
        } else {
            $_SESSION['flash_message'] = $pendaftaranController->daftarKursus(
                (int) $siswa['id_siswa'],
                (int) $id_kursus
            );

            $_SESSION['flash_message']['type'] =
                $_SESSION['flash_message']['success'] ? 'success' : 'error';
        }
    }

    header("Location: pendaftaran.php");
    exit;
}

$daftarKursus = $pendaftaranController->getKursusAktif();
$riwayatPendaftaran = $pendaftaranController->getPendaftaranSiswa(
    (int) $siswa['id_siswa']
);

$flashMessage = $_SESSION['flash_message'] ?? null;
unset($_SESSION['flash_message']);

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function rupiah($angka)
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function tanggalPendaftaran($tanggal)
{
    if (empty($tanggal)) {
        return '-';
    }

    $timestamp = strtotime($tanggal);

    return $timestamp ? date('d-m-Y', $timestamp) : '-';
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Kursus - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=7">
    <link rel="stylesheet" href="/vanaraedu/public/css/siswa.css?v=4">
</head>

<body>

    <aside class="sidebar">
        <div class="brand">VanaraEdu</div>

        <p>Menu Utama</p>

        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="pendaftaran.php" class="active">📝 Pendaftaran Kursus</a>
        <a href="jadwal.php">📅 Jadwal Kursus</a>
        <a href="materi.php">📚 Materi Kursus</a>
        <a href="nilai.php">📊 Nilai</a>
        <a href="pembayaran.php">💳 Pembayaran</a>

        <p>Akun</p>

        <a href="profil.php">👤 Profil Saya</a>
        <a href="/vanaraedu/logout.php">🚪 Logout</a>
    </aside>

    <main class="main-content pendaftaran-page">

        <header class="topbar">
            <div>
                <h2>Pendaftaran Kursus</h2>
                <p>Pilih kursus yang ingin kamu ikuti</p>
            </div>

            <div class="profile">
                👤 <?= e($siswa['nama_lengkap']); ?>
            </div>
        </header>

        <section class="welcome">
            <h1>Temukan Kursus Favoritmu 📚</h1>

            <p>
                Pilih kursus yang sesuai dengan minat dan kebutuhan belajarmu.
                Daftarkan dirimu dan mulai perjalanan belajarmu bersama VanaraEdu.
            </p>
        </section>

        <?php if ($flashMessage): ?>
            <div class="pendaftaran-alert <?= e($flashMessage['type']); ?>">
                <?= e($flashMessage['message']); ?>
            </div>
        <?php endif; ?>

        <section class="content-box">

            <div class="pendaftaran-header">
                <div>
                    <h3>Kursus Tersedia</h3>
                    <p>Pilih salah satu kursus untuk melakukan pendaftaran.</p>
                </div>

                <span class="pendaftaran-total">
                    <?= count($daftarKursus); ?> Kursus
                </span>
            </div>

            <?php if (!empty($daftarKursus)): ?>

                <div class="pendaftaran-grid">

                    <?php foreach ($daftarKursus as $kursus): ?>

                        <?php
                        $sudahTerdaftar = false;

                        foreach ($riwayatPendaftaran as $riwayat) {
                            if (
                                (int) $riwayat['id_kursus'] === (int) $kursus['id_kursus'] &&
                                in_array(
                                    $riwayat['status_pendaftaran'],
                                    ['Pending', 'Aktif'],
                                    true
                                )
                            ) {
                                $sudahTerdaftar = true;
                                break;
                            }
                        }
                        ?>

                        <article class="pendaftaran-card">

                            <div class="pendaftaran-icon">🎓</div>

                            <div class="pendaftaran-card-content">

                                <h3><?= e($kursus['nama_kursus']); ?></h3>

                                <p class="pendaftaran-deskripsi">
                                    <?= e($kursus['deskripsi'] ?: 'Belum ada deskripsi kursus.'); ?>
                                </p>

                                <div class="pendaftaran-harga">
                                    <?= rupiah($kursus['harga']); ?>
                                </div>

                                <?php if ($sudahTerdaftar): ?>

                                    <button class="btn-daftar-disabled" disabled>
                                        Sudah Terdaftar
                                    </button>

                                <?php else: ?>

                                    <form method="POST" action="pendaftaran.php">
                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= e($_SESSION['csrf_token']); ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="id_kursus"
                                            value="<?= (int) $kursus['id_kursus']; ?>"
                                        >

                                        <button type="submit" class="btn-daftar-kursus">
                                            Daftar Kursus
                                        </button>
                                    </form>

                                <?php endif; ?>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="pendaftaran-empty">
                    <div>📚</div>
                    <h3>Belum Ada Kursus Tersedia</h3>
                    <p>Saat ini belum ada kursus aktif yang dapat didaftarkan.</p>
                </div>

            <?php endif; ?>

        </section>

        <section class="content-box pendaftaran-riwayat">

            <div class="pendaftaran-header">
                <div>
                    <h3>Riwayat Pendaftaran</h3>
                    <p>Daftar kursus yang pernah kamu daftarkan.</p>
                </div>
            </div>

            <?php if (!empty($riwayatPendaftaran)): ?>

                <div class="table-responsive">
                    <table class="tabel-pendaftaran">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Kursus</th>
                                <th>Tanggal Daftar</th>
                                <th>Harga</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($riwayatPendaftaran as $index => $riwayat): ?>

                                <tr>
                                    <td><?= $index + 1; ?></td>

                                    <td><?= e($riwayat['nama_kursus']); ?></td>

                                    <td>
                                        <?= e(tanggalPendaftaran($riwayat['tanggal_pendaftaran'])); ?>
                                    </td>

                                    <td><?= rupiah($riwayat['harga']); ?></td>

                                    <td>
                                        <span class="status-pendaftaran status-<?= strtolower(e($riwayat['status_pendaftaran'])); ?>">
                                            <?= e($riwayat['status_pendaftaran']); ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php else: ?>

                <div class="pendaftaran-empty">
                    <div>📝</div>
                    <h3>Belum Ada Riwayat Pendaftaran</h3>
                    <p>Kursus yang kamu daftarkan nantinya akan muncul di sini.</p>
                </div>

            <?php endif; ?>

        </section>

        <div class="pendaftaran-footer">
            <a href="dashboard.php" class="btn-dashboard">
                Kembali ke Dashboard
            </a>
        </div>

    </main>

</body>
</html>