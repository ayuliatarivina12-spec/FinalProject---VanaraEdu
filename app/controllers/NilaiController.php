
<?php

require_once __DIR__ . "/../../config/Database.php";
require_once __DIR__ . "/../models/Nilai.php";

class NilaiController
{
    private $nilai;

    public function __construct()
    {
        $database = new Database();
        $conn = $database->getConnection();

        $this->nilai = new Nilai($conn);
    }

    public function getNilaiSiswa($id_siswa)
    {
        if (empty($id_siswa)) {
            return [];
        }

        return $this->nilai->getBySiswa((int) $id_siswa);
    }

    public function getDetailNilai($id_nilai)
    {
        if (empty($id_nilai)) {
            return false;
        }

        return $this->nilai->getById((int) $id_nilai);
    }

    public function getProfilTutor($id_user)
    {
        if (empty($id_user)) {
            return false;
        }

        return $this->nilai->getTutorByUserId((int) $id_user);
    }

    public function getSiswaTutor($id_tutor)
    {
        if (empty($id_tutor)) {
            return [];
        }

        return $this->nilai->getSiswaTutor((int) $id_tutor);
    }

    public function getNilaiTutor($id_tutor)
    {
        if (empty($id_tutor)) {
            return [];
        }

        return $this->nilai->getNilaiTutor((int) $id_tutor);
    }

    public function getDetailNilaiTutor($id_nilai, $id_tutor)
    {
        if (empty($id_nilai) || empty($id_tutor)) {
            return false;
        }

        return $this->nilai->getDetailNilaiTutor(
            (int) $id_nilai,
            (int) $id_tutor
        );
    }

   public function simpanNilaiTutor($id_tutor, $data)
    {
        if (empty($id_tutor) || empty($data['id_pendaftaran'])) {
            throw new Exception("Data siswa belum dipilih.");
        }

        if (!$this->nilai->pendaftaranMilikTutor(
            (int) $data['id_pendaftaran'],
            (int) $id_tutor
        )) {
            throw new Exception("Pendaftaran siswa bukan kursus yang Anda ajar.");
        }

        $jenisNilai = ['Tugas', 'Kuis', 'UTS', 'UAS', 'Praktik'];

        if (!in_array($data['jenis_nilai'] ?? '', $jenisNilai, true)) {
            throw new Exception("Jenis nilai tidak valid.");
        }

        $nilai = $data['nilai'] ?? '';

        if ($nilai === '' || !is_numeric($nilai) || $nilai < 0 || $nilai > 100) {
            throw new Exception("Nilai harus berupa angka antara 0 sampai 100.");
        }

        $tanggal = $data['tanggal_nilai'] ?? '';
        $tanggalObj = DateTime::createFromFormat('Y-m-d', $tanggal);

        if (!$tanggalObj || $tanggalObj->format('Y-m-d') !== $tanggal) {
            throw new Exception("Tanggal penilaian tidak valid.");
        }

        $berhasil = $this->nilai->create([
            'id_pendaftaran' => (int) $data['id_pendaftaran'],
            'id_tutor' => (int) $id_tutor,
            'jenis_nilai' => $data['jenis_nilai'],
            'nilai' => $nilai,
            'keterangan' => trim($data['keterangan'] ?? ''),
            'tanggal_nilai' => $tanggal
        ]);

        if (!$berhasil) {
            throw new Exception("Gagal menyimpan nilai siswa.");
        }

        return true;
    }

    public function ubahNilaiTutor($id_nilai, $id_tutor, $data)
    {
        if (empty($id_nilai) || empty($id_tutor)) {
            throw new Exception("Data nilai tidak valid.");
        }

        $nilaiLama = $this->nilai->getDetailNilaiTutor(
            (int) $id_nilai,
            (int) $id_tutor
        );

        if (!$nilaiLama) {
            throw new Exception("Data nilai tidak ditemukan atau bukan milik Anda.");
        }

        $jenisNilai = ['Tugas', 'Kuis', 'UTS', 'UAS', 'Praktik'];

        if (!in_array($data['jenis_nilai'] ?? '', $jenisNilai, true)) {
            throw new Exception("Jenis nilai tidak valid.");
        }

        $nilai = $data['nilai'] ?? '';

        if ($nilai === '' || !is_numeric($nilai) || $nilai < 0 || $nilai > 100) {
            throw new Exception("Nilai harus berupa angka antara 0 sampai 100.");
        }

        $tanggal = $data['tanggal_nilai'] ?? '';
        $tanggalObj = DateTime::createFromFormat('Y-m-d', $tanggal);

        if (!$tanggalObj || $tanggalObj->format('Y-m-d') !== $tanggal) {
            throw new Exception("Tanggal penilaian tidak valid.");
        }

        $berhasil = $this->nilai->update(
            (int) $id_nilai,
            (int) $id_tutor,
            [
                'jenis_nilai' => $data['jenis_nilai'],
                'nilai' => $nilai,
                'keterangan' => trim($data['keterangan'] ?? ''),
                'tanggal_nilai' => $tanggal
            ]
        );

        if (!$berhasil) {
            throw new Exception("Gagal memperbarui nilai siswa.");
        }

        return true;
    }
}