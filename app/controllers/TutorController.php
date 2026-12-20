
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
    if (empty($id_user)) {
        return false;
    }

    return $this->tutor->getByUserId((int) $id_user);
}

public function ubahProfil($id_user, $data)
{
    $profil = $this->tutor->getByUserId((int) $id_user);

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

    try {
        return $this->ubahTutor($profil['id_tutor'], [
            'nama_lengkap' => $nama,
            'no_telepon' => $telepon,
            'keahlian' => $keahlian
        ]);
    } catch (PDOException $e) {
        return [
            'success' => false,
            'message' => 'Terjadi kesalahan saat memperbarui profil.'
        ];
    }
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