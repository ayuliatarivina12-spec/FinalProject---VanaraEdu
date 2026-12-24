
<?php

require_once __DIR__ . '/../models/Kursus.php';

class KursusController
{
    private $kursusModel;

    public function __construct($db)
    {
        $this->kursusModel = new Kursus($db);
    }

    // Mengambil seluruh data kursus
    public function getSemuaKursus()
    {
        return $this->kursusModel->getAll();
    }

    // Mengambil satu data kursus berdasarkan ID
    public function getKursusById($id)
    {
        $id = (int) $id;

        if ($id <= 0) {
            return null;
        }

        return $this->kursusModel->getById($id);
    }

    // Validasi data kursus
    private function validasiKursus($data)
    {
        $nama = trim($data['nama_kursus'] ?? '');
        $deskripsi = trim($data['deskripsi'] ?? '');
        $harga = $data['harga'] ?? '';

        if ($nama === '' || $deskripsi === '' || $harga === '') {
            return [
                'success' => false,
                'message' => 'Semua data kursus wajib diisi.'
            ];
        }

        if (strlen($nama) > 50) {
            return [
                'success' => false,
                'message' => 'Nama kursus maksimal 50 karakter.'
            ];
        }

        if (
            !is_numeric($harga) ||
            !is_finite((float) $harga) ||
            (float) $harga < 0 ||
            (float) $harga > 99999999.99
        ) {
            return [
                'success' => false,
                'message' => 'Harga kursus tidak valid.'
            ];
        }

        return [
            'success' => true,
            'data' => [
                'nama_kursus' => $nama,
                'deskripsi' => $deskripsi,
                'harga' => $harga
            ]
        ];
    }

    // Menambahkan kursus
    public function tambahKursus($data)
    {
        $validasi = $this->validasiKursus($data);

        if (!$validasi['success']) {
            return $validasi;
        }

        $kursus = $validasi['data'];

        $berhasil = $this->kursusModel->create(
            $kursus['nama_kursus'],
            $kursus['deskripsi'],
            $kursus['harga']
        );

        return [
            'success' => $berhasil,
            'message' => $berhasil
                ? 'Kursus berhasil ditambahkan.'
                : 'Kursus gagal ditambahkan.'
        ];
    }

    // Mengubah data kursus
    public function editKursus($id, $data)
    {
        $id = (int) $id;

        if ($id <= 0 || !$this->kursusModel->getById($id)) {
            return [
                'success' => false,
                'message' => 'Data kursus tidak ditemukan.'
            ];
        }

        $validasi = $this->validasiKursus($data);

        if (!$validasi['success']) {
            return $validasi;
        }

        $kursus = $validasi['data'];

        $berhasil = $this->kursusModel->update(
            $id,
            $kursus['nama_kursus'],
            $kursus['deskripsi'],
            $kursus['harga']
        );

        return [
            'success' => $berhasil,
            'message' => $berhasil
                ? 'Data kursus berhasil diperbarui.'
                : 'Data kursus gagal diperbarui.'
        ];
    }

    // Mengaktifkan atau menonaktifkan kursus
    public function ubahStatusKursus($id, $status)
    {
        $id = (int) $id;

        if ($id <= 0 || !$this->kursusModel->getById($id)) {
            return [
                'success' => false,
                'message' => 'Data kursus tidak ditemukan.'
            ];
        }

        if (!in_array($status, ['Aktif', 'Nonaktif'], true)) {
            return [
                'success' => false,
                'message' => 'Status kursus tidak valid.'
            ];
        }

        $berhasil = $this->kursusModel->updateStatus($id, $status);

        return [
            'success' => $berhasil,
            'message' => $berhasil
                ? 'Status kursus berhasil diubah.'
                : 'Status kursus gagal diubah.'
        ];
    }
}