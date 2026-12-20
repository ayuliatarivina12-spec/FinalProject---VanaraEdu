
<?php

require_once __DIR__ . '/../models/Jadwal.php';

class JadwalController
{
    private $jadwal;

    public function __construct($db)
    {
        $this->jadwal = new Jadwal($db);
    }

    // Mengambil seluruh data jadwal
    public function getSemuaJadwal()
    {
        return $this->jadwal->getAll();
    }

    // Mengambil data tutor, kursus, dan kelas untuk form
    public function getDataForm()
    {
        return [
            'tutor' => $this->jadwal->getTutor(),
            'kursus' => $this->jadwal->getKursus(),
            'kelas' => $this->jadwal->getKelas()
        ];
    }

    // Mengambil satu jadwal berdasarkan ID
    public function getJadwalById($id_jadwal)
    {
        return $this->jadwal->getById($id_jadwal);
    }

    // Memeriksa apakah ID tersedia pada daftar pilihan
    private function pilihanTersedia($daftar, $id, $kolom)
    {
        foreach ($daftar as $item) {
            if ((int) $item[$kolom] === (int) $id) {
                return true;
            }
        }

        return false;
    }

    // Menambah atau mengubah jadwal
    public function simpanJadwal($data)
    {
        $id_jadwal = isset($data['id_jadwal'])
            ? (int) $data['id_jadwal']
            : 0;

        $id_tutor = (int) ($data['id_tutor'] ?? 0);
        $id_kursus = (int) ($data['id_kursus'] ?? 0);
        $id_kelas = (int) ($data['id_kelas'] ?? 0);

        $tanggal = trim($data['tanggal'] ?? '');
        $jam_mulai = trim($data['jam_mulai'] ?? '');
        $jam_selesai = trim($data['jam_selesai'] ?? '');
        $status = trim($data['status'] ?? 'Terjadwal');

        // Validasi data wajib
        if (
            $id_tutor <= 0 ||
            $id_kursus <= 0 ||
            $id_kelas <= 0 ||
            $tanggal === '' ||
            $jam_mulai === '' ||
            $jam_selesai === ''
        ) {
            return [
                'success' => false,
                'message' => 'Semua data jadwal wajib diisi.'
            ];
        }

        // Validasi format tanggal
        $tanggalObj = DateTime::createFromFormat('!Y-m-d', $tanggal);

        if (
            !$tanggalObj ||
            $tanggalObj->format('Y-m-d') !== $tanggal
        ) {
            return [
                'success' => false,
                'message' => 'Format tanggal tidak valid.'
            ];
        }

        // Validasi waktu
        if (
            !preg_match('/^\d{2}:\d{2}$/', $jam_mulai) ||
            !preg_match('/^\d{2}:\d{2}$/', $jam_selesai) ||
            $jam_mulai >= $jam_selesai
        ) {
            return [
                'success' => false,
                'message' => 'Jam selesai harus lebih besar dari jam mulai.'
            ];
        }

        // Validasi status
        $statusValid = ['Terjadwal', 'Selesai', 'Dibatalkan'];

        if (!in_array($status, $statusValid, true)) {
            return [
                'success' => false,
                'message' => 'Status jadwal tidak valid.'
            ];
        }

        // Memastikan tutor, kursus, dan kelas tersedia
        $dataForm = $this->getDataForm();

        if (
            !$this->pilihanTersedia(
                $dataForm['tutor'],
                $id_tutor,
                'id_tutor'
            ) ||
            !$this->pilihanTersedia(
                $dataForm['kursus'],
                $id_kursus,
                'id_kursus'
            ) ||
            !$this->pilihanTersedia(
                $dataForm['kelas'],
                $id_kelas,
                'id_kelas'
            )
        ) {
            return [
                'success' => false,
                'message' => 'Tutor, kursus, atau kelas tidak ditemukan.'
            ];
        }

        // Memastikan jadwal tidak bentrok
        if (
            $this->jadwal->cekBentrok(
                $tanggal,
                $id_tutor,
                $id_kelas,
                $jam_mulai,
                $jam_selesai,
                $id_jadwal
            )
        ) {
            return [
                'success' => false,
                'message' => 'Jadwal tutor atau kelas sudah digunakan pada waktu tersebut.'
            ];
        }

        $dataJadwal = [
            'id_tutor' => $id_tutor,
            'id_kursus' => $id_kursus,
            'id_kelas' => $id_kelas,
            'tanggal' => $tanggal,
            'jam_mulai' => $jam_mulai,
            'jam_selesai' => $jam_selesai,
            'status' => $status
        ];

        // Jika ID tersedia, lakukan update
        if ($id_jadwal > 0) {
            if (!$this->jadwal->getById($id_jadwal)) {
                return [
                    'success' => false,
                    'message' => 'Data jadwal tidak ditemukan.'
                ];
            }

            $hasil = $this->jadwal->update(
                $id_jadwal,
                $dataJadwal
            );

            return [
                'success' => (bool) $hasil,
                'message' => $hasil
                    ? 'Jadwal berhasil diperbarui.'
                    : 'Jadwal gagal diperbarui.'
            ];
        }

        // Jika tidak ada ID, lakukan insert
        $hasil = $this->jadwal->create($dataJadwal);

        return [
            'success' => (bool) $hasil,
            'message' => $hasil
                ? 'Jadwal berhasil ditambahkan.'
                : 'Jadwal gagal ditambahkan.'
        ];
    }

    // Menghapus jadwal
    public function hapusJadwal($id_jadwal)
    {
        $id_jadwal = (int) $id_jadwal;

        if ($id_jadwal <= 0) {
            return [
                'success' => false,
                'message' => 'ID jadwal tidak valid.'
            ];
        }

        if (!$this->jadwal->getById($id_jadwal)) {
            return [
                'success' => false,
                'message' => 'Data jadwal tidak ditemukan.'
            ];
        }

        $hasil = $this->jadwal->delete($id_jadwal);

        return [
            'success' => (bool) $hasil,
            'message' => $hasil
                ? 'Jadwal berhasil dihapus.'
                : 'Jadwal gagal dihapus.'
        ];
    }
    public function getJadwalTutor($id_user)
{
    $id_user = (int) $id_user;

    if ($id_user <= 0) {
        return [];
    }

    return $this->jadwal->getByTutorUserId($id_user);
}

public function getJadwalSiswa($id_siswa)
{
    $id_siswa = (int) $id_siswa;

    if ($id_siswa <= 0) {
        return [];
    }

    return $this->jadwal->getBySiswaId($id_siswa);
}
}