
<?php

session_start();

if (
    !isset($_SESSION['id_user']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../app/controllers/PengelolaanPenggunaController.php";

$database = new Database();
$conn = $database->getConnection();

$penggunaController = new PengelolaanPenggunaController($conn);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (
            !isset($_POST['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
        ) {
            throw new Exception(
                "Permintaan tidak valid. Silakan muat ulang halaman."
            );
        }

        $data = [
            'username' => trim($_POST['username'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'nama_lengkap' => trim($_POST['nama_lengkap'] ?? ''),
            'role' => $_POST['role'] ?? '',
            'no_telepon' => trim($_POST['no_telepon'] ?? ''),
            'keahlian' => trim($_POST['keahlian'] ?? ''),
            'id_orangtua' => (int) ($_POST['id_orangtua'] ?? 0),
            'tanggal_lahir' => $_POST['tanggal_lahir'] ?? '',
            'alamat' => trim($_POST['alamat'] ?? '')
        ];

        $hasil = $penggunaController->tambahPengguna($data);

        $_SESSION['flash_pengguna'] = [
            'jenis' => $hasil['success'] ? 'success' : 'danger',
            'pesan' => $hasil['message']
        ];

    } catch (Throwable $e) {
        $_SESSION['flash_pengguna'] = [
            'jenis' => 'danger',
            'pesan' => $e->getMessage()
        ];
    }

    header("Location: kelola_pengguna.php");
    exit;
}

$pesan = $_SESSION['flash_pengguna'] ?? null;
unset($_SESSION['flash_pengguna']);

$daftarOrangtua = $penggunaController->getDaftarOrangtua();
$daftarPengguna = $penggunaController->getDaftarPengguna();

function e($value)
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=5">
    <link rel="stylesheet" href="/vanaraedu/public/css/admin.css?v=2">
</head>
<body>

<main class="kelola-pengguna-page">

    <header class="kelola-pengguna-header">
        <div>
            <h2>Kelola Pengguna</h2>
            <p>Tambah dan kelola akun pengguna sistem kursus VanaraEdu.</p>
        </div>

        <a href="dashboard.php" class="btn-kembali-pengguna">
            Kembali ke Dashboard
        </a>
    </header>

    <?php if ($pesan): ?>
        <div class="pesan-pengguna <?= e($pesan['jenis']) ?>">
            <?= e($pesan['pesan']) ?>
        </div>
    <?php endif; ?>

    <section class="content-box pengguna-box">

        <h3>Tambah Pengguna Baru</h3>
        <p>Masukkan informasi akun dan profil pengguna yang akan didaftarkan.</p>

        <form method="POST" class="form-pengguna">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e($_SESSION['csrf_token']) ?>"
            >

            <div class="form-group-pengguna">
                <label for="role">Jenis Pengguna</label>
                <select name="role" id="role" required>
                    <option value="">-- Pilih Jenis Pengguna --</option>
                    <option value="admin">Admin</option>
                    <option value="siswa">Siswa</option>
                    <option value="tutor">Tutor</option>
                    <option value="orangtua">Orang Tua</option>
                </select>
            </div>

            <div class="garis-pengguna"></div>

            <h4>Data Akun Login</h4>

            <div class="form-grid-pengguna">

                <div class="form-group-pengguna">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        name="username"
                        id="username"
                        maxlength="20"
                        required
                    >
                </div>

                <div class="form-group-pengguna">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        maxlength="50"
                        required
                    >
                </div>

                <div class="form-group-pengguna">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        minlength="8"
                        required
                    >
                </div>

            </div>

            <div class="garis-pengguna"></div>

            <h4>Data Profil</h4>

            <div class="form-group-pengguna">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input
                    type="text"
                    name="nama_lengkap"
                    id="nama_lengkap"
                    maxlength="50"
                    required
                >
            </div>

            <div id="dataTutor" class="profil-pengguna" style="display:none;">

                <div class="form-grid-pengguna">

                    <div class="form-group-pengguna">
                        <label for="telepon_tutor">Nomor Telepon Tutor</label>
                        <input
                            type="text"
                            name="no_telepon"
                            id="telepon_tutor"
                            maxlength="20"
                        >
                    </div>

                    <div class="form-group-pengguna">
                        <label for="keahlian">Keahlian</label>
                        <input
                            type="text"
                            name="keahlian"
                            id="keahlian"
                            maxlength="20"
                            placeholder="Contoh: Pemrograman Web"
                        >
                    </div>

                </div>

            </div>

            <div id="dataSiswa" class="profil-pengguna" style="display:none;">

                <div class="form-group-pengguna">
                    <label for="id_orangtua">Orang Tua</label>
                    <select name="id_orangtua" id="id_orangtua">
                        <option value="">-- Pilih Orang Tua --</option>

                        <?php foreach ($daftarOrangtua as $ortu): ?>
                            <option value="<?= (int) $ortu['id_orangtua'] ?>">
                                <?= e($ortu['nama_lengkap']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>

                    <?php if (count($daftarOrangtua) === 0): ?>
                        <small class="pesan-bantuan">
                            Belum ada data orang tua. Tambahkan orang tua terlebih dahulu.
                        </small>
                    <?php endif; ?>
                </div>

                <div class="form-grid-pengguna">

                    <div class="form-group-pengguna">
                        <label for="tanggal_lahir">Tanggal Lahir</label>
                        <input
                            type="date"
                            name="tanggal_lahir"
                            id="tanggal_lahir"
                        >
                    </div>

                    <div class="form-group-pengguna">
                        <label for="telepon_siswa">Nomor Telepon Siswa</label>
                        <input
                            type="text"
                            name="no_telepon"
                            id="telepon_siswa"
                            maxlength="20"
                        >
                    </div>

                </div>

                <div class="form-group-pengguna">
                    <label for="alamat">Alamat</label>
                    <textarea
                        name="alamat"
                        id="alamat"
                        rows="3"
                    ></textarea>
                </div>

            </div>

            <button type="submit" class="btn-simpan-pengguna">
                Simpan Pengguna
            </button>

        </form>

    </section>

    <section class="content-box pengguna-box">

        <h3>Daftar Pengguna</h3>
        <p>Daftar akun dan profil pengguna yang telah terdaftar di VanaraEdu.</p>

        <div class="tabel-pengguna-wrapper">
            <table class="tabel-pengguna">
                <thead>
                    <tr>
                        <th>ID User</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Jenis Pengguna</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($daftarPengguna) > 0): ?>

                        <?php foreach ($daftarPengguna as $p): ?>
                            <tr>
                                <td><?= e($p['id_user']) ?></td>
                                <td><?= e($p['nama_lengkap']) ?></td>
                                <td><?= e($p['username']) ?></td>
                                <td><?= e($p['email']) ?></td>
                                <td>
                                    <span class="role-pengguna">
                                        <?= e($p['role']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="status-pengguna <?= strtolower(e($p['status'])) ?>">
                                        <?= e($p['status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="data-kosong">
                                Belum ada data pengguna.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>
        </div>

    </section>

</main>

<script src="/vanaraedu/public/js/kelola-pengguna.js?v=1"></script>

</body>
</html>