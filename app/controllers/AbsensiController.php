
<?php

require_once __DIR__ . '/../models/Absensi.php';

class AbsensiController
{
    private $absensi;

    public function __construct($db)
    {
        $this->absensi = new Absensi($db);
    }

    public function getProfilTutor($id_user)
    {
        if (empty($id_user)) {
            return null;
        }

        return $this->absensi->getTutorByUserId((int) $id_user);
    }

    public function getJadwalTutor($id_user)
    {
        $tutor = $this->getProfilTutor($id_user);

        if (!$tutor) {
            return [];
        }

        return $this->absensi->getJadwalTutor(
            (int) $tutor['id_tutor']
        );
    }

    public function getJadwalTerpilih($id_user, $id_jadwal)
    {
        $tutor = $this->getProfilTutor($id_user);

        if (!$tutor || empty($id_jadwal)) {
            return null;
        }

        return $this->absensi->getJadwalByIdTutor(
            (int) $id_jadwal,
            (int) $tutor['id_tutor']
        );
    }

    public function getDaftarSiswa($id_user, $id_jadwal)
    {
        $jadwal = $this->getJadwalTerpilih($id_user, $id_jadwal);

        if (!$jadwal) {
            return [];
        }

        return $this->absensi->getSiswaByJadwal(
            (int) $jadwal['id_jadwal'],
            (int) $jadwal['id_kursus']
        );
    }

    public function simpanAbsensiTutor($id_user, $id_jadwal, $statusData, $keteranganData)
    {
        $jadwal = $this->getJadwalTerpilih($id_user, $id_jadwal);

        if (!$jadwal) {
            throw new Exception("Jadwal tidak ditemukan atau bukan milik Anda.");
        }

        $daftarSiswa = $this->absensi->getSiswaByJadwal(
            (int) $jadwal['id_jadwal'],
            (int) $jadwal['id_kursus']
        );

        if (empty($daftarSiswa)) {
            throw new Exception("Belum ada siswa aktif pada kursus ini.");
        }

        return $this->absensi->simpanAbsensi(
            (int) $id_jadwal,
            $daftarSiswa,
            $statusData,
            $keteranganData
        );
    }
}