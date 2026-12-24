
<?php

function e($value)
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$daftarOrangtua = $daftarOrangtua ?? [];
$daftarPengguna = $daftarPengguna ?? [];
$editPengguna = $editPengguna ?? null;
$pesan = $pesan ?? null;

$isEdit = is_array($editPengguna);
$roleEdit = $isEdit ? ($editPengguna['role'] ?? '') : '';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Pengguna - VanaraEdu</title>

    <link rel="stylesheet" href="/vanaraedu/public/css/dashboard.css?v=5">
    <link rel="stylesheet" href="/vanaraedu/public/css/admin.css?v=12">
    <link rel="stylesheet" href="/vanaraedu/public/css/responsive-nav.css?v=1">

    <script src="/vanaraedu/public/js/responsive-nav.js?v=1" defer></script>
</head>

<body>

<aside class="sidebar">
    <div class="brand">VanaraEdu</div>

    <p>Menu Utama</p>

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="kelas.php">🏫 Kelola Kelas</a>
    <a href="kursus.php">📚 Kelola Kursus</a>
    <a href="kelola_pengguna.php" class="active">👥 Kelola Pengguna</a>

    <p>Manajemen</p>

    <a href="siswa.php">🎓 Data Siswa</a>
    <a href="tutor.php">👨‍🏫 Data Tutor</a>
    <a href="jadwal.php">📅 Data Jadwal</a>
    <a href="penempatan_kelas.php">🏷️ Penempatan Kelas</a>
    <a href="pembayaran.php">💳 Data Pembayaran</a>

    <p>Akun</p>

    <a href="/vanaraedu/logout.php">🚪 Logout</a>
</aside>

<main class="main-content kelola-pengguna-page">

    <header class="kelola-pengguna-header">
        <div>
            <h2>Kelola Pengguna</h2>
            <p>Tambah dan kelola akun pengguna sistem kursus VanaraEdu.</p>
        </div>

        <a href="dashboard.php" class="btn-kembali-pengguna">
            Kembali ke Dashboard
        </a>
    </header>

    <?php if (!empty($pesan)): ?>
        <div class="pesan-pengguna <?= e($pesan['jenis'] ?? '') ?>">
            <?= e($pesan['pesan'] ?? '') ?>
        </div>
    <?php endif; ?>


    <!-- FORM TAMBAH DAN EDIT PENGGUNA -->
    <section class="content-box pengguna-box" id="formPengguna">

        <h3>
            <?= $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna Baru' ?>
        </h3>

        <p>
            <?= $isEdit
                ? 'Perbarui informasi akun dan profil pengguna.'
                : 'Masukkan informasi akun dan profil pengguna yang akan didaftarkan.' ?>
        </p>

        <form method="POST"
              action="/vanaraedu/admin/kelola_pengguna.php"
              class="form-pengguna">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e($_SESSION['csrf_token'] ?? '') ?>">

            <input type="hidden"
                   name="aksi"
                   value="<?= $isEdit ? 'edit' : 'tambah' ?>">

            <?php if ($isEdit): ?>
                <input type="hidden"
                       name="id_user"
                       value="<?= (int) $editPengguna['id_user'] ?>">

                <input type="hidden"
                       name="role"
                       value="<?= e($roleEdit) ?>">
            <?php endif; ?>


            <!-- JENIS PENGGUNA -->
            <div class="form-group-pengguna">

                <label for="role">Jenis Pengguna</label>

                <select
                    name="<?= $isEdit ? 'role_tampilan' : 'role' ?>"
                    id="role"
                    <?= $isEdit ? 'disabled' : 'required' ?>
                >

                    <?php if (!$isEdit): ?>
                        <option value="">-- Pilih Jenis Pengguna --</option>
                    <?php endif; ?>

                    <option value="admin"
                        <?= $roleEdit === 'admin' ? 'selected' : '' ?>>
                        Admin
                    </option>

                    <option value="siswa"
                        <?= $roleEdit === 'siswa' ? 'selected' : '' ?>>
                        Siswa
                    </option>

                    <option value="tutor"
                        <?= $roleEdit === 'tutor' ? 'selected' : '' ?>>
                        Tutor
                    </option>

                    <option value="orangtua"
                        <?= $roleEdit === 'orangtua' ? 'selected' : '' ?>>
                        Orang Tua
                    </option>

                </select>

                <?php if ($isEdit): ?>
                    <small class="pesan-bantuan">
                        Jenis pengguna tidak dapat diubah saat proses edit.
                    </small>
                <?php endif; ?>

            </div>


            <div class="garis-pengguna"></div>

            <h4>Data Akun Login</h4>


            <!-- DATA AKUN -->
            <div class="form-grid-pengguna">

                <div class="form-group-pengguna">
                    <label for="username">Username</label>

                    <input
                        type="text"
                        name="username"
                        id="username"
                        maxlength="20"
                        required
                        value="<?= $isEdit ? e($editPengguna['username']) : '' ?>"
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
                        value="<?= $isEdit ? e($editPengguna['email']) : '' ?>"
                    >
                </div>


                <div class="form-group-pengguna">
                    <label for="password">
                        <?= $isEdit ? 'Password Baru (Opsional)' : 'Password' ?>
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        <?= $isEdit ? '' : 'required' ?>
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="<?= $isEdit
                            ? 'Kosongkan jika tidak ingin mengganti'
                            : 'Minimal 8 karakter' ?>"
                    >
                </div>

            </div>


            <div class="garis-pengguna"></div>

            <h4>Data Profil</h4>


            <!-- NAMA LENGKAP -->
            <div class="form-group-pengguna">

                <label for="nama_lengkap">Nama Lengkap</label>

                <input
                    type="text"
                    name="nama_lengkap"
                    id="nama_lengkap"
                    maxlength="50"
                    required
                    value="<?= $isEdit ? e($editPengguna['nama_lengkap']) : '' ?>"
                >

            </div>


            <!-- DATA TUTOR -->
            <div
                id="dataTutor"
                class="profil-pengguna"
                style="<?= $isEdit && $roleEdit === 'tutor'
                    ? 'display:block;'
                    : 'display:none;' ?>"
            >

                <div class="form-grid-pengguna">

                    <div class="form-group-pengguna">

                        <label for="telepon_tutor">
                            Nomor Telepon Tutor
                        </label>

                        <input
                            type="text"
                            name="no_telepon"
                            id="telepon_tutor"
                            maxlength="20"
                            value="<?= $isEdit && $roleEdit === 'tutor'
                                ? e($editPengguna['telepon_tutor'])
                                : '' ?>"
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
                            value="<?= $isEdit && $roleEdit === 'tutor'
                                ? e($editPengguna['keahlian'])
                                : '' ?>"
                        >

                    </div>

                </div>

            </div>


            <!-- DATA SISWA -->
            <div
                id="dataSiswa"
                class="profil-pengguna"
                style="<?= $isEdit && $roleEdit === 'siswa'
                    ? 'display:block;'
                    : 'display:none;' ?>"
            >

                <div class="form-group-pengguna">

                    <label for="id_orangtua">Orang Tua</label>

                    <select name="id_orangtua" id="id_orangtua">

                        <option value="">-- Pilih Orang Tua --</option>

                        <?php foreach ($daftarOrangtua as $ortu): ?>

                            <option
                                value="<?= (int) $ortu['id_orangtua'] ?>"
                                <?= $isEdit &&
                                    $roleEdit === 'siswa' &&
                                    (int) ($editPengguna['id_orangtua'] ?? 0) === (int) $ortu['id_orangtua']
                                    ? 'selected'
                                    : '' ?>
                            >
                                <?= e($ortu['nama_lengkap']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="form-grid-pengguna">

                    <div class="form-group-pengguna">

                        <label for="tanggal_lahir">Tanggal Lahir</label>

                        <input
                            type="date"
                            name="tanggal_lahir"
                            id="tanggal_lahir"
                            value="<?= $isEdit && $roleEdit === 'siswa'
                                ? e($editPengguna['tanggal_lahir'])
                                : '' ?>"
                        >

                    </div>


                    <div class="form-group-pengguna">

                        <label for="telepon_siswa">
                            Nomor Telepon Siswa
                        </label>

                        <input
                            type="text"
                            name="no_telepon"
                            id="telepon_siswa"
                            maxlength="20"
                            value="<?= $isEdit && $roleEdit === 'siswa'
                                ? e($editPengguna['telepon_siswa'])
                                : '' ?>"
                        >

                    </div>

                </div>


                <div class="form-group-pengguna">

                    <label for="alamat">Alamat</label>

                    <textarea
                        name="alamat"
                        id="alamat"
                        rows="3"
                    ><?= $isEdit && $roleEdit === 'siswa'
                        ? e($editPengguna['alamat'])
                        : '' ?></textarea>

                </div>

            </div>


            <!-- TOMBOL SIMPAN -->
            <button type="submit" class="btn-simpan-pengguna">
                <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' ?>
            </button>


            <?php if ($isEdit): ?>

                <a
                    href="/vanaraedu/admin/kelola_pengguna.php"
                    class="btn-kembali-pengguna"
                >
                    Batal Edit
                </a>

            <?php endif; ?>

        </form>

    </section>



    <!-- DAFTAR PENGGUNA -->
    <section class="content-box pengguna-box">

        <h3>Daftar Pengguna</h3>

        <p>
            Daftar akun dan profil pengguna yang telah terdaftar di VanaraEdu.
        </p>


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
                        <th>Aksi</th>
                    </tr>
                </thead>


                <tbody>

                <?php if (count($daftarPengguna) > 0): ?>

                    <?php foreach ($daftarPengguna as $p): ?>

                        <tr>

                            <td>
                                <?= (int) $p['id_user'] ?>
                            </td>

                            <td>
                                <?= e($p['nama_lengkap']) ?>
                            </td>

                            <td>
                                <?= e($p['username']) ?>
                            </td>

                            <td>
                                <?= e($p['email']) ?>
                            </td>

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


                            <!-- TOMBOL AKSI -->
                            <td>

                                <div class="aksi-pengguna">

                                    <?php if (!empty($p['role'])): ?>

                                        <a
                                            href="kelola_pengguna.php?edit=<?= (int) $p['id_user'] ?>"
                                            class="btn-simpan-pengguna"
                                        >
                                            Edit
                                        </a>

                                    <?php endif; ?>


                                    <?php if (
                                        !(
                                            (int) $p['id_user'] === (int) ($_SESSION['id_user'] ?? 0)
                                            && ($p['role'] ?? '') === 'admin'
                                        )
                                    ): ?>

                                        <form
                                            method="POST"
                                            action="/vanaraedu/admin/kelola_pengguna.php"
                                            class="form-status-pengguna"
                                            onsubmit="return confirm('Yakin ingin mengubah status akun ini?')"
                                        >

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= e($_SESSION['csrf_token'] ?? '') ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="aksi"
                                                value="status"
                                            >

                                            <input
                                                type="hidden"
                                                name="id_user"
                                                value="<?= (int) $p['id_user'] ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="status"
                                                value="<?= $p['status'] === 'Aktif'
                                                    ? 'Nonaktif'
                                                    : 'Aktif' ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="btn-simpan-pengguna"
                                            >
                                                <?= $p['status'] === 'Aktif'
                                                    ? 'Nonaktifkan'
                                                    : 'Aktifkan' ?>
                                            </button>

                                        </form>

                                    <?php else: ?>

                                        <span class="teks-akun-sendiri">
                                            Akun Anda
                                        </span>

                                    <?php endif; ?>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="data-kosong">
                            Belum ada data pengguna.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>


<script src="/vanaraedu/public/js/kelola-pengguna.js?v=1" defer></script>

</body>
</html>