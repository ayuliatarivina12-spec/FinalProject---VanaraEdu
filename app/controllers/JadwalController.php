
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
        $id_jadwal = (int) $id_jadwal;

        if ($id_jadwal <= 0) {
            return null;
        }

        return $this->jadwal->getById($id_jadwal);
    }

    // Memeriksa apakah ID tersedia pada daftar pilihan
    private function pilihanTersedia($daftar, $id, $kolom)
    {
        foreach ($daftar as $item) {
            if (
                isset($item[$kolom]) &&
                (int) $item[$kolom] === (int) $id
            ) {
                return true;
            }
        }

        return false;
    }

    // Memeriksa apakah kelas termasuk kursus yang dipilih
    private function kelasSesuaiKursus(
        $daftarKelas,
        $id_kelas,
        $id_kursus
    ) {
        foreach ($daftarKelas as $kelas) {
            if (
                (int) $kelas['id_kelas'] === (int) $id_kelas &&
                (int) $kelas['id_kursus'] === (int) $id_kursus
            ) {
                return true;
            }
        }

        return false;
    }

    // Memvalidasi format jam
    private function waktuValid($waktu)
    {
        if (
            !is_string($waktu) ||
            !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $waktu)
        ) {
            return false;
        }

        $waktuObj = DateTime::createFromFormat('!H:i', $waktu);

        return $waktuObj &&
            $waktuObj->format('H:i') === $waktu;
    }

    // Menambah atau mengubah jadwal
    public function simpanJadwal($data)
    {
        $id_jadwal = (int) ($data['id_jadwal'] ?? 0);

        $id_tutor = (int) ($data['id_tutor'] ?? 0);
        $id_kursus = (int) ($data['id_kursus'] ?? 0);
        $id_kelas = (int) ($data['id_kelas'] ?? 0);

        $tanggal = trim($data['tanggal'] ?? '');
        $jam_mulai = trim($data['jam_mulai'] ?? '');
        $jam_selesai = trim($data['jam_selesai'] ?? '');
        $status = trim($data['status'] ?? 'Terjadwal');

        // Validasi ID jadwal
        if ($id_jadwal < 0) {
            return [
                'success' => false,
                'message' => 'ID jadwal tidak valid.'
            ];
        }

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

        // Validasi tanggal tidak boleh lampau
        $tanggalHariIni = new DateTime('today');

        if ($tanggalObj < $tanggalHariIni) {
            return [
                'success' => false,
                'message' => 'Tanggal jadwal tidak boleh kurang dari tanggal hari ini.'
            ];
        }

        // Validasi format dan urutan waktu
        if (
            !$this->waktuValid($jam_mulai) ||
            !$this->waktuValid($jam_selesai) ||
            $jam_mulai >= $jam_selesai
        ) {
            return [
                'success' => false,
                'message' => 'Jam tidak valid. Jam selesai harus lebih besar dari jam mulai.'
            ];
        }

        // Validasi status
        $statusValid = [
            'Terjadwal',
            'Selesai',
            'Dibatalkan'
        ];

        if (!in_array($status, $statusValid, true)) {
            return [
                'success' => false,
                'message' => 'Status jadwal tidak valid.'
            ];
        }

        // Mengambil data pilihan dari database
        $dataForm = $this->getDataForm();

        // Memastikan tutor tersedia
        if (
            !$this->pilihanTersedia(
                $dataForm['tutor'],
                $id_tutor,
                'id_tutor'
            )
        ) {
            return [
                'success' => false,
                'message' => 'Tutor tidak ditemukan atau tidak tersedia.'
            ];
        }

        // Memastikan kursus tersedia
        if (
            !$this->pilihanTersedia(
                $dataForm['kursus'],
                $id_kursus,
                'id_kursus'
            )
        ) {
            return [
                'success' => false,
                'message' => 'Kursus tidak ditemukan atau tidak aktif.'
            ];
        }

        // Memastikan kelas tersedia
        if (
            !$this->pilihanTersedia(
                $dataForm['kelas'],
                $id_kelas,
                'id_kelas'
            )
        ) {
            return [
                'success' => false,
                'message' => 'Kelas tidak ditemukan atau tidak aktif.'
            ];
        }

        // Memastikan kelas sesuai dengan kursus
        if (
            !$this->kelasSesuaiKursus(
                $dataForm['kelas'],
                $id_kelas,
                $id_kursus
            )
        ) {
            return [
                'success' => false,
                'message' => 'Kelas yang dipilih tidak sesuai dengan kursus.'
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

        // Menyiapkan data jadwal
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

    // Mengambil jadwal berdasarkan akun tutor
    public function getJadwalTutor($id_user)
    {
        $id_user = (int) $id_user;

        if ($id_user <= 0) {
            return [];
        }

        return $this->jadwal->getByTutorUserId($id_user);
    }

    // Mengambil jadwal berdasarkan siswa
    public function getJadwalSiswa($id_siswa)
    {
        $id_siswa = (int) $id_siswa;

        if ($id_siswa <= 0) {
            return [];
        }

        return $this->jadwal->getBySiswaId($id_siswa);
    }
}