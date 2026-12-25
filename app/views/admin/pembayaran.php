
<?php

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('rupiah')) {
    function rupiah($nominal)
    {
        return 'Rp ' . number_format((float) $nominal, 0, ',', '.');
    }
}

if (!function_exists('tanggalIndonesia')) {
    function tanggalIndonesia($tanggal)
    {
        if (empty($tanggal)) {
            return '-';
        }

        $timestamp = strtotime($tanggal);

        return $timestamp !== false
            ? date('d-m-Y', $timestamp)
            : '-';
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pembayaran - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=8">
    <link rel="stylesheet" href="/vanaraedu/public/css/admin.css?v=4">
    <link rel="stylesheet" href="/vanaraedu/public/css/responsive-nav.css?v=1">

    <script src="/vanaraedu/public/js/responsive-nav.js?v=1" defer></script>
    <script src="/vanaraedu/public/js/konfirmasi-pembayaran.js?v=1" defer></script>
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

        <a href="/vanaraedu/admin/tutor.php">
            👨‍🏫 Data Tutor
        </a>

        <a href="/vanaraedu/admin/jadwal.php">
            📅 Data Jadwal
        </a>

        <a href="/vanaraedu/admin/pembayaran.php" class="active">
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
                <h2>Data Pembayaran</h2>
                <p>Pemantauan transaksi pembayaran siswa VanaraEdu</p>
            </div>

            <div class="profile">
                👤 <?= e($username) ?>
            </div>

        </header>

        <section class="jadwal-page">

            <?php if ($pesan !== ''): ?>

                <div class="content-box">
                    <p class="<?= $jenisPesan === 'success' ? 'pesan-success' : 'pesan-error' ?>">
                        <?= e($pesan) ?>
                    </p>
                </div>

            <?php endif; ?>

            <div class="card-container">

                <div class="dashboard-card">
                    <h3>Total Transaksi</h3>
                    <h2><?= (int) ($statistik['total_transaksi'] ?? 0) ?></h2>
                    <p>Seluruh transaksi pembayaran</p>
                </div>

                <div class="dashboard-card">
                    <h3>Pembayaran Lunas</h3>
                    <h2><?= (int) ($statistik['total_lunas'] ?? 0) ?></h2>
                    <p>Transaksi berhasil</p>
                </div>

                <div class="dashboard-card">
                    <h3>Pembayaran Pending</h3>
                    <h2><?= (int) ($statistik['total_pending'] ?? 0) ?></h2>
                    <p>Menunggu pembayaran</p>
                </div>

                <div class="dashboard-card">
                    <h3>Pembayaran Gagal</h3>
                    <h2><?= (int) ($statistik['total_gagal'] ?? 0) ?></h2>
                    <p>Transaksi gagal</p>
                </div>

            </div>

            <div class="content-box">

                <h3>Total Pendapatan</h3>

                <h2>
                    <?= rupiah($statistik['total_pendapatan'] ?? 0) ?>
                </h2>

                <p>Total dari transaksi yang sudah lunas.</p>

            </div>

            <?php if (isset($_GET['detail'])): ?>

                <div class="content-box detail-pembayaran-box">

                    <h3>Detail Pembayaran</h3>

                    <?php if ($dataDetail): ?>

                        <div class="detail-pembayaran-responsive">

                            <table class="data-table detail-pembayaran-table">

                                <tr>
                                    <th>ID Pembayaran</th>
                                    <td><?= e($dataDetail['id_pembayaran']) ?></td>
                                </tr>

                                <tr>
                                    <th>Order ID</th>
                                    <td><?= e($dataDetail['order_id'] ?? '-') ?></td>
                                </tr>

                                <tr>
                                    <th>Nama Siswa</th>
                                    <td><?= e($dataDetail['nama_lengkap']) ?></td>
                                </tr>

                                <tr>
                                    <th>Nama Kursus</th>
                                    <td><?= e($dataDetail['nama_kursus']) ?></td>
                                </tr>

                                <tr>
                                    <th>Jumlah Pembayaran</th>
                                    <td><?= rupiah($dataDetail['jumlah_bayar']) ?></td>
                                </tr>

                                <tr>
                                    <th>Metode Pembayaran</th>
                                    <td><?= e($dataDetail['metode_pembayaran']) ?></td>
                                </tr>

                                <tr>
                                    <th>Bukti Transfer</th>
                                    <td>
                                        <?php if (!empty($dataDetail['bukti_pembayaran'])): ?>

                                           <a
                                                href="/vanaraedu/admin/lihat-bukti.php?id=<?= (int) $dataDetail['id_pembayaran']; ?>"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                            >
                                                Lihat Bukti Transfer
                                            </a>

                                        <?php else: ?>

                                            Belum ada bukti transfer.

                                        <?php endif; ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Tanggal Upload</th>
                                    <td>
                                        <?= tanggalIndonesia($dataDetail['tanggal_upload'] ?? null) ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Catatan Admin</th>
                                    <td>
                                        <?= e($dataDetail['catatan_admin'] ?? '-') ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Tipe Pembayaran</th>
                                    <td><?= e($dataDetail['payment_type'] ?? '-') ?></td>
                                </tr>

                                <tr>
                                    <th>Tanggal Pembayaran</th>
                                    <td><?= tanggalIndonesia($dataDetail['tanggal_bayar'] ?? null) ?></td>
                                </tr>

                                <tr>
                                    <th>Status</th>
                                    <td><?= e($dataDetail['status_pembayaran']) ?></td>
                                </tr>

                            </table>

                        </div>

                        <?php if (
                            $dataDetail['status_pembayaran'] === 'Pending' &&
                            !empty($dataDetail['bukti_pembayaran'])
                        ): ?>

                            <div class="content-box verifikasi-pembayaran-box">

                                <h3>Verifikasi Pembayaran</h3>

                                <p>
                                    Periksa bukti transfer terlebih dahulu sebelum menyetujui pembayaran.
                                </p>

                                <div class="form-actions">

                                    <form
                                        method="POST"
                                        action="/vanaraedu/admin/pembayaran.php?detail=<?= (int) $dataDetail['id_pembayaran'] ?>"
                                        data-konfirmasi="terima"
                                    >

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= e($_SESSION['csrf_admin_pembayaran']) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="id_pembayaran"
                                            value="<?= (int) $dataDetail['id_pembayaran'] ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="aksi"
                                            value="terima"
                                        >

                                        <button type="submit" class="btn-edit">
                                            Terima Pembayaran
                                        </button>

                                    </form>

                                    <form
                                        method="POST"
                                        action="/vanaraedu/admin/pembayaran.php?detail=<?= (int) $dataDetail['id_pembayaran'] ?>"
                                        data-konfirmasi="tolak"
                                    >

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= e($_SESSION['csrf_admin_pembayaran']) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="id_pembayaran"
                                            value="<?= (int) $dataDetail['id_pembayaran'] ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="aksi"
                                            value="tolak"
                                        >

                                        <label for="catatan_admin">
                                            Alasan Penolakan
                                        </label>

                                        <textarea
                                            name="catatan_admin"
                                            id="catatan_admin"
                                            rows="3"
                                            maxlength="1000"
                                            placeholder="Contoh: Bukti transfer tidak sesuai dengan jumlah tagihan."
                                            required
                                        ></textarea>

                                        <button type="submit" class="btn-secondary">
                                            Tolak Pembayaran
                                        </button>

                                    </form>

                                </div>

                            </div>

                        <?php endif; ?>

                    <?php else: ?>

                        <p>Data pembayaran tidak ditemukan.</p>

                    <?php endif; ?>

                    <div class="form-actions">
                        <a href="/vanaraedu/admin/pembayaran.php" class="btn-secondary">
                            Kembali
                        </a>
                    </div>

                </div>

            <?php endif; ?>

            <div class="content-box">

                <h3>Riwayat Pembayaran</h3>

                <div class="table-responsive">

                    <table class="data-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Order ID</th>
                                <th>Nama Siswa</th>
                                <th>Nama Kursus</th>
                                <th>Jumlah Bayar</th>
                                <th>Metode</th>
                                <th>Tanggal Bayar</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($daftarPembayaran)): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($daftarPembayaran as $pembayaran): ?>

                                    <tr>

                                        <td><?= $no++ ?></td>

                                        <td>
                                            <?= e($pembayaran['order_id'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= e($pembayaran['nama_lengkap']) ?>
                                        </td>

                                        <td>
                                            <?= e($pembayaran['nama_kursus']) ?>
                                        </td>

                                        <td>
                                            <?= rupiah($pembayaran['jumlah_bayar']) ?>
                                        </td>

                                        <td>
                                            <?= e($pembayaran['metode_pembayaran']) ?>
                                        </td>

                                        <td>
                                            <?= tanggalIndonesia($pembayaran['tanggal_bayar'] ?? null) ?>
                                        </td>

                                        <td>
                                            <span class="status-jadwal">
                                                <?= e($pembayaran['status_pembayaran']) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <a
                                                href="/vanaraedu/admin/pembayaran.php?detail=<?= (int) $pembayaran['id_pembayaran'] ?>"
                                                class="btn-edit"
                                            >
                                                Detail
                                            </a>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="9" class="empty-data">
                                        Belum ada transaksi pembayaran.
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