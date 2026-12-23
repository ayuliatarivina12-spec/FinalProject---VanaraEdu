
<?php

require_once __DIR__ . '/../models/Absensi.php';

class AbsensiController
{
    private $absensi;

    public function __construct($db)
    {
        $this->absensi = new Absensi($db);
    }

    public function getProfilTutor($id_user): ?array
    {
        if (empty($id_user)) {
            return null;
        }

        $tutor = $this->absensi->getTutorByUserId((int) $id_user);

        return is_array($tutor) ? $tutor : null;
    }

    public function getJadwalTutor($id_user): array
    {
        $tutor = $this->getProfilTutor($id_user);

        if (!$tutor) {
            return [];
        }

        return $this->absensi->getJadwalTutor(
            (int) $tutor['id_tutor']
        ) ?: [];
    }

    public function getJadwalTerpilih($id_user, $id_jadwal): ?array
    {
        $tutor = $this->getProfilTutor($id_user);

        if (!$tutor || empty($id_jadwal)) {
            return null;
        }

        $jadwal = $this->absensi->getJadwalByIdTutor(
            (int) $id_jadwal,
            (int) $tutor['id_tutor']
        );

        return is_array($jadwal) ? $jadwal : null;
    }

    public function getDaftarSiswa($id_user, $id_jadwal): array
    {
        $jadwal = $this->getJadwalTerpilih($id_user, $id_jadwal);

        if (!is_array($jadwal)) {
            return [];
        }

        return $this->absensi->getSiswaByJadwal(
            (int) $jadwal['id_jadwal'],
            (int) $jadwal['id_kursus']
        ) ?: [];
    }

    public function simpanAbsensiTutor(
        $id_user,
        $id_jadwal,
        $statusData,
        $keteranganData
    ) {
        $jadwal = $this->getJadwalTerpilih($id_user, $id_jadwal);

        if (!is_array($jadwal)) {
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
            (int) $jadwal['id_jadwal'],
            $daftarSiswa,
            $statusData,
            $keteranganData
        );
    }

    public function updateAbsensiTutor(
        $id_user,
        $id_jadwal,
        $id_siswa,
        $status,
        $keterangan
    ) {
        // Pastikan jadwal benar-benar milik tutor
        $jadwal = $this->getJadwalTerpilih($id_user, $id_jadwal);

        if (!is_array($jadwal)) {
            throw new Exception("Jadwal tidak ditemukan atau bukan milik Anda.");
        }

        // Pastikan siswa terdaftar pada jadwal tersebut
        if (!$this->absensi->isSiswaTerdaftarPadaJadwal($id_siswa, $id_jadwal)) {
            throw new Exception("Siswa tidak terdaftar pada jadwal ini.");
        }

        // Pastikan absensi sudah pernah disimpan
        $daftarSiswa = $this->getDaftarSiswa($id_user, $id_jadwal);
        $absensiAda = false;

        foreach ($daftarSiswa as $siswa) {
            if (
                (int) $siswa['id_siswa'] === (int) $id_siswa &&
                $siswa['status_kehadiran'] !== null
            ) {
                $absensiAda = true;
                break;
            }
        }

        if (!$absensiAda) {
            throw new Exception("Data absensi belum tersedia.");
        }

        return $this->absensi->updateAbsensi(
            $id_siswa,
            $id_jadwal,
            $status,
            $keterangan
        );
    }

    public function hapusAbsensiTutor($id_user, $id_jadwal, $id_siswa)
    {
        // Pastikan jadwal benar-benar milik tutor
        $jadwal = $this->getJadwalTerpilih($id_user, $id_jadwal);

        if (!is_array($jadwal)) {
            throw new Exception("Jadwal tidak ditemukan atau bukan milik Anda.");
        }

        // Pastikan siswa terdaftar pada jadwal tersebut
        if (!$this->absensi->isSiswaTerdaftarPadaJadwal($id_siswa, $id_jadwal)) {
            throw new Exception("Siswa tidak terdaftar pada jadwal ini.");
        }

        return $this->absensi->hapusAbsensi(
            $id_siswa,
            $id_jadwal
        );
    }
}