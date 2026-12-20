
<?php

require_once __DIR__ . "/../models/PengelolaanPengguna.php";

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

    public function tambahPengguna($data)
    {
        try {
            $roleDiizinkan = [
                'admin',
                'siswa',
                'tutor',
                'orangtua'
            ];

            if (!in_array($data['role'], $roleDiizinkan, true)) {
                throw new Exception("Jenis pengguna tidak valid.");
            }

            if (
                $data['username'] === '' ||
                $data['email'] === '' ||
                $data['password'] === '' ||
                $data['nama_lengkap'] === ''
            ) {
                throw new Exception("Semua data wajib diisi.");
            }

            if (
                strlen($data['username']) > 20 ||
                strlen($data['email']) > 50
            ) {
                throw new Exception(
                    "Username maksimal 20 karakter dan email maksimal 50 karakter."
                );
            }

            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                throw new Exception("Format email tidak valid.");
            }

            if (strlen($data['password']) < 8) {
                throw new Exception("Password minimal 8 karakter.");
            }

            if (strlen($data['nama_lengkap']) > 50) {
                throw new Exception("Nama maksimal 50 karakter.");
            }

            if ($data['role'] === 'tutor') {
                if (
                    $data['no_telepon'] === '' ||
                    $data['keahlian'] === ''
                ) {
                    throw new Exception(
                        "Nomor telepon dan keahlian tutor wajib diisi."
                    );
                }

                if (
                    strlen($data['no_telepon']) > 20 ||
                    strlen($data['keahlian']) > 20
                ) {
                    throw new Exception(
                        "Nomor telepon dan keahlian maksimal 20 karakter."
                    );
                }
            }

            if ($data['role'] === 'siswa') {
                if (
                    $data['id_orangtua'] <= 0 ||
                    $data['tanggal_lahir'] === '' ||
                    $data['no_telepon'] === '' ||
                    $data['alamat'] === ''
                ) {
                    throw new Exception("Data profil siswa belum lengkap.");
                }

                if (strlen($data['no_telepon']) > 20) {
                    throw new Exception(
                        "Nomor telepon maksimal 20 karakter."
                    );
                }
            }

            $this->pengguna->tambahPengguna($data);

            return [
                'success' => true,
                'message' => 'Akun dan profil pengguna berhasil ditambahkan!'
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
                'message' => 'Terjadi kesalahan database.'
            ];

        } catch (Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
}