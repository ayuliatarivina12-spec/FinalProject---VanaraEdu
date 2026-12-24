
<?php

require_once __DIR__ . '/../models/PengelolaanPengguna.php';

class PengelolaanPenggunaController
{
    private $pengguna;

    public function __construct($db)
    {
        $this->pengguna = new PengelolaanPengguna($db);
    }

    public function getDaftarOrangtua()
    {
        return $this->pengguna->getDaftarOrangtua();
    }

    public function getDaftarPengguna()
    {
        return $this->pengguna->getDaftarPengguna();
    }

    public function getPenggunaById($idUser)
    {
        return $this->pengguna->getPenggunaById($idUser);
    }

    private function validasiAkun($data, $mode = 'tambah')
    {
        $wajib = [
            'username',
            'email',
            'nama_lengkap',
            'role'
        ];

        foreach ($wajib as $field) {
            if (trim((string) ($data[$field] ?? '')) === '') {
                throw new Exception("Semua kolom wajib diisi.");
            }
        }

        if (!in_array($data['role'], [
            'admin', 'siswa', 'tutor', 'orangtua'
        ], true)) {
            throw new Exception("Jenis pengguna tidak valid.");
        }

        if (strlen($data['username']) > 20 ||
            strlen($data['email']) > 50 ||
            strlen($data['nama_lengkap']) > 50) {
            throw new Exception("Panjang data melebihi batas yang diizinkan.");
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Format email tidak valid.");
        }

        if ($mode === 'tambah' && strlen($data['password']) < 8) {
            throw new Exception("Password minimal 8 karakter.");
        }

        if ($mode === 'edit' && $data['password'] !== '' &&
            strlen($data['password']) < 8) {
            throw new Exception("Password baru minimal 8 karakter.");
        }

        if ($data['role'] === 'tutor') {
            if ($data['no_telepon'] === '' || $data['keahlian'] === '') {
                throw new Exception("Nomor telepon dan keahlian tutor wajib diisi.");
            }

            if (strlen($data['no_telepon']) > 20 ||
                strlen($data['keahlian']) > 20) {
                throw new Exception("Data tutor terlalu panjang.");
            }
        }

        if ($data['role'] === 'siswa') {
            if (
                (int) $data['id_orangtua'] <= 0 ||
                $data['tanggal_lahir'] === '' ||
                $data['no_telepon'] === '' ||
                $data['alamat'] === ''
            ) {
                throw new Exception("Lengkapi data profil siswa.");
            }

            $tanggal = DateTime::createFromFormat(
                '!Y-m-d',
                $data['tanggal_lahir']
            );

            if (
                !$tanggal ||
                $tanggal->format('Y-m-d') !== $data['tanggal_lahir'] ||
                $data['tanggal_lahir'] > date('Y-m-d')
            ) {
                throw new Exception("Tanggal lahir siswa tidak valid.");
            }

            if (strlen($data['no_telepon']) > 20) {
                throw new Exception("Nomor telepon siswa maksimal 20 karakter.");
            }
        }
    }

    public function tambahPengguna($data)
    {
        try {
            $this->validasiAkun($data, 'tambah');
            $this->pengguna->tambahPengguna($data);

            return [
                'success' => true,
                'message' => 'Pengguna berhasil ditambahkan.'
            ];
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return [
                    'success' => false,
                    'message' => 'Username atau email sudah digunakan.'
                ];
            }

            return [
                'success' => false,
                'message' => 'Gagal menambahkan pengguna. Periksa kembali data.'
            ];
        } catch (Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function editPengguna($idUser, $data)
    {
        try {
            $lama = $this->pengguna->getPenggunaById($idUser);

            if (!$lama) {
                throw new Exception("Pengguna tidak ditemukan.");
            }

            // Role tidak boleh diganti saat edit.
            if ($lama['role'] !== $data['role']) {
                throw new Exception("Jenis pengguna tidak dapat diubah.");
            }

            $this->validasiAkun($data, 'edit');
            $this->pengguna->editPengguna($idUser, $data);

            return [
                'success' => true,
                'message' => 'Data pengguna berhasil diperbarui.'
            ];
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return [
                    'success' => false,
                    'message' => 'Username atau email sudah digunakan pengguna lain.'
                ];
            }

            return [
                'success' => false,
                'message' => 'Gagal memperbarui pengguna.'
            ];
        } catch (Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function ubahStatus($idUser, $status)
    {
        try {
            if (!in_array($status, ['Aktif', 'Nonaktif'], true)) {
                throw new Exception("Status tidak valid.");
            }

            $pengguna = $this->pengguna->getPenggunaById($idUser);

            if (!$pengguna) {
                throw new Exception("Pengguna tidak ditemukan.");
            }

            $this->pengguna->ubahStatus($idUser, $status);

            return [
                'success' => true,
                'message' => $status === 'Aktif'
                    ? 'Akun berhasil diaktifkan kembali.'
                    : 'Akun berhasil dinonaktifkan.'
            ];
        } catch (Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
}