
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
}