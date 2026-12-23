
<?php

require_once __DIR__ . '/../models/Tutor.php';

class TutorController
{
    private $tutor;

    public function __construct($db)
    {
        $this->tutor = new Tutor($db);
    }

    public function getSemuaTutor()
    {
        return $this->tutor->getAll();
    }

    public function getTutorById($id)
    {
        return $this->tutor->getById((int) $id);
    }

    public function simpanTutor($data)
    {
        $nama = trim($data['nama_lengkap'] ?? '');
        $telepon = trim($data['no_telepon'] ?? '');
        $keahlian = trim($data['keahlian'] ?? '');
        $idUser = (int) ($data['id_user'] ?? 0);

        if ($nama === '' || $telepon === '' || $keahlian === '' || $idUser <= 0) {
            return [
                'success' => false,
                'message' => 'Semua data tutor wajib diisi.'
            ];
        }

        try {
            $berhasil = $this->tutor->create([
                'id_user' => $idUser,
                'nama_lengkap' => $nama,
                'no_telepon' => $telepon,
                'keahlian' => $keahlian
            ]);

            return [
                'success' => $berhasil,
                'message' => $berhasil
                    ? 'Data tutor berhasil ditambahkan.'
                    : 'Data tutor gagal ditambahkan.'
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Data tutor gagal ditambahkan. Pastikan akun belum terhubung dengan profil tutor lain.'
            ];
        }
    }

    public function ubahTutor($id, $data)
    {
        $id = (int) $id;
        $nama = trim($data['nama_lengkap'] ?? '');
        $telepon = trim($data['no_telepon'] ?? '');
        $keahlian = trim($data['keahlian'] ?? '');

        if ($id <= 0 || $nama === '' || $telepon === '' || $keahlian === '') {
            return [
                'success' => false,
                'message' => 'Data tutor belum lengkap.'
            ];
        }

        try {
            $berhasil = $this->tutor->update($id, [
                'nama_lengkap' => $nama,
                'no_telepon' => $telepon,
                'keahlian' => $keahlian
            ]);

            return [
                'success' => $berhasil,
                'message' => $berhasil
                    ? 'Data tutor berhasil diperbarui.'
                    : 'Data tutor gagal diperbarui.'
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui data tutor.'
            ];
        }
    }

    public function hapusTutor($id)
    {
        $id = (int) $id;

        if ($id <= 0) {
            return [
                'success' => false,
                'message' => 'ID tutor tidak valid.'
            ];
        }

        try {
            $berhasil = $this->tutor->delete($id);

            return [
                'success' => $berhasil,
                'message' => $berhasil
                    ? 'Data tutor berhasil dihapus.'
                    : 'Data tutor gagal dihapus.'
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Data tutor tidak dapat dihapus karena masih digunakan pada data lain.'
            ];
        }
    }

    public function getProfil($id_user)
    {
        if ((int) $id_user <= 0) {
            return false;
        }

        return $this->tutor->getByUserId((int) $id_user);
    }

    private function panjangKarakter($teks)
    {
        return function_exists('mb_strlen')
            ? mb_strlen($teks, 'UTF-8')
            : strlen($teks);
    }

    public function ubahProfil($id_user, $data)
    {
        $id_user = (int) $id_user;

        if ($id_user <= 0) {
            return [
                'success' => false,
                'message' => 'Akun pengguna tidak valid.'
            ];
        }

        $profil = $this->tutor->getByUserId($id_user);

        if (!$profil) {
            return [
                'success' => false,
                'message' => 'Data profil tutor tidak ditemukan.'
            ];
        }

        $nama = trim($data['nama_lengkap'] ?? '');
        $telepon = trim($data['no_telepon'] ?? '');
        $keahlian = trim($data['keahlian'] ?? '');

        if ($nama === '' || $telepon === '' || $keahlian === '') {
            return [
                'success' => false,
                'message' => 'Semua data profil wajib diisi.'
            ];
        }

        if ($this->panjangKarakter($nama) > 50) {
            return [
                'success' => false,
                'message' => 'Nama lengkap maksimal 50 karakter.'
            ];
        }

        if ($this->panjangKarakter($telepon) > 20) {
            return [
                'success' => false,
                'message' => 'Nomor telepon maksimal 20 karakter.'
            ];
        }

        if (!preg_match('/^[0-9+\-\s()]+$/', $telepon) ||
            !preg_match('/[0-9]/', $telepon)) {
            return [
                'success' => false,
                'message' => 'Nomor telepon hanya boleh berisi angka dan tanda +, -, atau tanda kurung.'
            ];
        }

        if ($this->panjangKarakter($keahlian) > 20) {
            return [
                'success' => false,
                'message' => 'Keahlian maksimal 20 karakter.'
            ];
        }

        return $this->ubahTutor($profil['id_tutor'], [
            'nama_lengkap' => $nama,
            'no_telepon' => $telepon,
            'keahlian' => $keahlian
        ]);
    }

    public function prosesFormProfil($id_user, $data, $csrfSesi, $csrfForm)
    {
        if (
            !is_string($csrfSesi) ||
            !is_string($csrfForm) ||
            $csrfSesi === '' ||
            !hash_equals($csrfSesi, $csrfForm)
        ) {
            return [
                'success' => false,
                'message' => 'Permintaan tidak valid. Silakan coba kembali.'
            ];
        }

        return $this->ubahProfil($id_user, $data);
    }
}