
<?php

require_once __DIR__ . "/config/Database.php";

$database = new Database();
$conn = $database->getConnection();

$query = "
    SELECT
        id_kursus,
        nama_kursus,
        deskripsi,
        harga,
        status
    FROM kursus
    WHERE status = 'Aktif'
    ORDER BY id_kursus DESC
";

$stmt = $conn->prepare($query);
$stmt->execute();
$daftarKursus = $stmt->fetchAll(PDO::FETCH_ASSOC);

function e($value)
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function rupiah($angka)
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VanaraEdu - Tempat Belajar dan Berkembang</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=8">
    <link rel="stylesheet" href="/vanaraedu/public/css/tamu.css?v=2">
</head>

<body>

    <nav class="navbar-tamu">
       <a href="#beranda" class="navbar-brand" aria-label="VanaraEdu">
            <img
                src="/vanaraedu/public/images/logo-vanaraedu.png"
                alt="Logo VanaraEdu"
            >
        </a>

        <div class="navbar-menu">
            <a href="#beranda">Beranda</a>
            <a href="#tentang">Tentang Kami</a>
            <a href="#kursus">Kursus</a>
        </div>

        <div class="navbar-actions">
            <a href="/vanaraedu/login.php" class="btn-login-tamu">Login</a>
            <a href="/vanaraedu/register.php" class="btn-daftar-tamu">Daftar</a>
        </div>
    </nav>

    <main>

        <section class="hero-tamu" id="beranda">
            <div class="hero-content">
                <span class="hero-label">Selamat Datang di VanaraEdu</span>

                <h1>
                    Belajar Lebih Mudah,
                    <span>Berkembang Lebih Jauh.</span>
                </h1>

                <p>
                    Temukan pengalaman belajar yang menyenangkan
                    dengan berbagai pilihan kursus dan tutor
                    yang siap membantu perkembanganmu.
                </p>

                <div class="hero-actions">
                    <a href="#kursus" class="btn-kursus-tamu">
                        Jelajahi Kursus
                    </a>

                    <a href="/vanaraedu/login.php" class="btn-login-outline">
                        Mulai Belajar
                    </a>
                </div>
            </div>

            <div class="hero-decoration">
                <img
                    src="/vanaraedu/public/images/logo-vanaraedu.png"
                    alt="Logo VanaraEdu"
                    class="hero-logo"
                >

                <div class="hero-small-icon">✨</div>

                <div class="hero-caption">
                    <strong>Learn and Grow</strong>
                    <span>Mulai perjalanan belajarmu</span>
                </div>
            </div>
        </section>

        <section class="tentang-tamu" id="tentang">
            <div class="section-heading">
                <span>Tentang VanaraEdu</span>
                <h2>Tempat untuk Mengembangkan Potensi</h2>
                <p>
                    VanaraEdu merupakan sistem pengelolaan informasi
                    kursus berbasis web yang membantu siswa menemukan
                    kursus dan memantau proses pembelajaran.
                </p>
            </div>

            <div class="fitur-tamu">
                <div class="fitur-card">
                    <div>📖</div>
                    <h3>Pilihan Kursus</h3>
                    <p>Berbagai pilihan kursus untuk mendukung kebutuhan belajar.</p>
                </div>

                <div class="fitur-card">
                    <div>👩‍🏫</div>
                    <h3>Tutor Terarah</h3>
                    <p>Belajar dengan pendampingan tutor sesuai bidang kursus.</p>
                </div>

                <div class="fitur-card">
                    <div>📊</div>
                    <h3>Pantau Perkembangan</h3>
                    <p>Pantau jadwal, materi, dan hasil pembelajaran melalui sistem.</p>
                </div>
            </div>
        </section>

        <section class="kursus-tamu" id="kursus">
            <div class="section-heading">
                <span>Program Pembelajaran</span>
                <h2>Jelajahi Kursus Kami</h2>
                <p>Pilih program kursus yang sesuai dengan kebutuhanmu.</p>
            </div>

            <div class="kursus-grid">

                <?php if (!empty($daftarKursus)): ?>

                    <?php foreach ($daftarKursus as $kursus): ?>

                        <div class="kursus-card">
                            <div class="kursus-icon">📚</div>

                            <h3><?= e($kursus['nama_kursus']); ?></h3>

                            <p>
                                <?= e($kursus['deskripsi'] ?: 'Informasi kursus tersedia di VanaraEdu.'); ?>
                            </p>

                            <div class="kursus-harga">
                                <?= rupiah($kursus['harga']); ?>
                            </div>

                            <a href="/vanaraedu/login.php" class="btn-pilih-kursus">
                                Daftar Kursus
                            </a>
                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="kursus-kosong">
                        <div>📚</div>
                        <h3>Belum Ada Kursus</h3>
                        <p>Saat ini belum tersedia kursus yang dapat ditampilkan.</p>
                    </div>

                <?php endif; ?>

            </div>
        </section>

        <section class="cta-tamu">
            <h2>Siap Memulai Perjalanan Belajarmu?</h2>
            <p>Daftar sekarang dan temukan pengalaman belajar bersama VanaraEdu.</p>
            <a href="/vanaraedu/register.php">Daftar Sekarang</a>
        </section>

    </main>

    <footer class="footer-tamu">
        <h3>VanaraEdu</h3>
        <p>Belajar, Berkembang, dan Raih Masa Depan.</p>
        <span>&copy; <?= date('Y'); ?> VanaraEdu. All Rights Reserved.</span>
    </footer>

</body>
</html>