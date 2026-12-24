
<?php

require_once __DIR__ . '/../models/Siswa.php';

class SiswaController
{
    private $siswa;

    public function __construct($db)
    {
        $this->siswa = new Siswa($db);
    }

    public function getSemuaSiswa()
    {
        return $this->siswa->getAll();
    }

    public function getSiswaById($id)
    {
        return $this->siswa->getById((int) $id);
    }

    public function getProfil($id_user)
    {
        if (empty($id_user)) {
            return false;
        }

        return $this->siswa->getByUserId((int) $id_user);
    }

    public function simpanSiswa($data)
    {
        $idUser = (int) ($data['id_user'] ?? 0);

        $idOrangtua = isset($data['id_orangtua']) && $data['id_orangtua'] !== ''
            ? (int) $data['id_orangtua']
            : null;

        $nama = trim($data['nama_lengkap'] ?? '');
        $tanggalLahir = trim($data['tanggal_lahir'] ?? '');
        $telepon = trim($data['no_telepon'] ?? '');
        $alamat = trim($data['alamat'] ?? '');

        if (
            $idUser <= 0 ||
            $nama === '' ||
            $tanggalLahir === '' ||
            $telepon === '' ||
            $alamat === ''
        ) {
            return [
                'success' => false,
                'message' => 'Semua data siswa wajib diisi, kecuali ID Orang Tua.'
            ];
        }

        if (!$this->tanggalValid($tanggalLahir)) {
            return [
                'success' => false,
                'message' => 'Format tanggal lahir tidak valid.'
            ];
        }

        try {
            $berhasil = $this->siswa->create([
                'id_user' => $idUser,
                'id_orangtua' => $idOrangtua,
                'nama_lengkap' => $nama,
                'tanggal_lahir' => $tanggalLahir,
                'no_telepon' => $telepon,
                'alamat' => $alamat
            ]);

            return [
                'success' => $berhasil,
                'message' => $berhasil
                    ? 'Data siswa berhasil ditambahkan.'
                    : 'Data siswa gagal ditambahkan.'
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Data siswa gagal ditambahkan. Periksa kembali ID User dan ID Orang Tua.'
            ];
        }
    }

    public function ubahSiswa($id, $data)
    {
        $id = (int) $id;

        $idOrangtua = isset($data['id_orangtua']) && $data['id_orangtua'] !== ''
            ? (int) $data['id_orangtua']
            : null;

        $nama = trim($data['nama_lengkap'] ?? '');
        $tanggalLahir = trim($data['tanggal_lahir'] ?? '');
        $telepon = trim($data['no_telepon'] ?? '');
        $alamat = trim($data['alamat'] ?? '');

        if (
            $id <= 0 ||
            $nama === '' ||
            $tanggalLahir === '' ||
            $telepon === '' ||
            $alamat === ''
        ) {
            return [
                'success' => false,
                'message' => 'Data siswa belum lengkap.'
            ];
        }

        if (!$this->tanggalValid($tanggalLahir)) {
            return [
                'success' => false,
                'message' => 'Format tanggal lahir tidak valid.'
            ];
        }

        try {
            $berhasil = $this->siswa->update($id, [
                'id_orangtua' => $idOrangtua,
                'nama_lengkap' => $nama,
                'tanggal_lahir' => $tanggalLahir,
                'no_telepon' => $telepon,
                'alamat' => $alamat
            ]);

            return [
                'success' => $berhasil,
                'message' => $berhasil
                    ? 'Data siswa berhasil diperbarui.'
                    : 'Data siswa gagal diperbarui.'
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui data siswa.'
            ];
        }
    }

    public function ubahProfil($id_user, $data)
    {
        $profil = $this->getProfil($id_user);

        if (!$profil) {
            return [
                'success' => false,
                'message' => 'Data profil siswa tidak ditemukan.'
            ];
        }

        $data['id_orangtua'] = $profil['id_orangtua'];

        return $this->ubahSiswa($profil['id_siswa'], $data);
    }

    public function hapusSiswa($id)
    {
        $id = (int) $id;

        if ($id <= 0) {
            return [
                'success' => false,
                'message' => 'ID siswa tidak valid.'
            ];
        }

        try {
            $berhasil = $this->siswa->delete($id);

            return [
                'success' => $berhasil,
                'message' => $berhasil
                    ? 'Data siswa berhasil dihapus.'
                    : 'Data siswa gagal dihapus.'
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Data siswa tidak dapat dihapus karena masih terhubung dengan data pendaftaran atau absensi.'
            ];
        }
    }

    private function tanggalValid($tanggal)
    {
        $date = DateTime::createFromFormat('Y-m-d', $tanggal);

        return $date && $date->format('Y-m-d') === $tanggal;
    }
    public function getRingkasanDashboard($id_user)
{
    $profil = $this->getProfil($id_user);

    if (!$profil) {
        return false;
    }

    return $this->siswa->getRingkasanDashboard(
        (int) $profil['id_siswa']
    );
}

public function getJadwalTerdekat($id_user)
{
    $profil = $this->getProfil($id_user);

    if (!$profil) {
        return [];
    }

    return $this->siswa->getJadwalTerdekat(
        (int) $profil['id_siswa']
    );
}

public function getRiwayatAbsensi($id_user)
{
    $profil = $this->getProfil($id_user);

    if (!$profil) {
        return [];
    }

    return $this->siswa->getRiwayatAbsensi(
        (int) $profil['id_siswa']
    );
}

}