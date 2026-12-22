
<?php

require_once __DIR__ . "/../models/Pendaftaran.php";

class PendaftaranController
{
    private $pendaftaran;

    public function __construct($db)
    {
        $this->pendaftaran = new Pendaftaran($db);
    }

    public function getKursusAktif()
    {
        return $this->pendaftaran->getKursusAktif();
    }

    public function getPendaftaranSiswa($id_siswa)
    {
        if ($id_siswa <= 0) {
            return [];
        }

        return $this->pendaftaran->getBySiswa($id_siswa);
    }

    public function daftarKursus($id_siswa, $id_kursus)
    {
        if ($id_siswa <= 0 || $id_kursus <= 0) {
            return [
                'success' => false,
                'message' => 'Data pendaftaran tidak valid.'
            ];
        }

        $berhasil = $this->pendaftaran->create(
            $id_siswa,
            $id_kursus
        );

        if (!$berhasil) {
            return [
                'success' => false,
                'message' => 'Pendaftaran gagal. Kursus mungkin tidak tersedia atau kamu sudah terdaftar.'
            ];
        }

        return [
            'success' => true,
            'message' => 'Pendaftaran kursus berhasil. Silakan lanjutkan ke pembayaran.'
        ];
    }

    // Mengambil pendaftaran aktif yang sudah lunas
    public function getPendaftaranAktifUntukKelas()
    {
        return $this->pendaftaran->getPendaftaranAktifUntukKelas();
    }

    // Mengambil kelas aktif berdasarkan kursus
    public function getKelasByKursus($id_kursus)
    {
        $id_kursus = (int) $id_kursus;

        if ($id_kursus <= 0) {
            return [];
        }

        return $this->pendaftaran->getKelasByKursus($id_kursus);
    }

    // Menempatkan siswa ke kelas
    public function tempatkanKeKelas($id_pendaftaran, $id_kelas)
    {
        $id_pendaftaran = (int) $id_pendaftaran;
        $id_kelas = (int) $id_kelas;

        if ($id_pendaftaran <= 0 || $id_kelas <= 0) {
            return [
                'success' => false,
                'message' => 'Data penempatan kelas tidak valid.'
            ];
        }

        $berhasil = $this->pendaftaran->tempatkanKeKelas(
            $id_pendaftaran,
            $id_kelas
        );

        if (!$berhasil) {
            return [
                'success' => false,
                'message' => 'Penempatan kelas gagal. Periksa status pembayaran, kesesuaian kursus, status kelas, dan kapasitas kelas.'
            ];
        }

        return [
            'success' => true,
            'message' => 'Siswa berhasil ditempatkan ke kelas.'
        ];
    }
}