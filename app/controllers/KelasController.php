
<?php

require_once __DIR__ . '/../models/Kelas.php';

class KelasController
{
    private $kelas;

    public function __construct($db)
    {
        $this->kelas = new Kelas($db);
    }

    public function getSemuaKelas()
    {
        return $this->kelas->getAll();
    }

    public function getKelasById($id_kelas)
    {
        if (empty($id_kelas)) {
            return false;
        }

        return $this->kelas->getById((int) $id_kelas);
    }

    public function getDaftarKursus()
    {
        return $this->kelas->getDaftarKursus();
    }

    public function getKelasTutor($id_user)
    {
        if (empty($id_user)) {
            return [];
        }

        return $this->kelas->getKelasByTutorUserId((int) $id_user);
    }

    public function tambahKelas($data)
    {
        if (
            empty(trim($data['nama_kelas'] ?? '')) ||
            !isset($data['kapasitas']) ||
            !is_numeric($data['kapasitas']) ||
            (int) $data['kapasitas'] < 1 ||
            empty($data['id_kursus'])
        ) {
            return false;
        }

        if (!in_array($data['status'] ?? '', ['Aktif', 'Nonaktif'], true)) {
            return false;
        }

        return $this->kelas->create([
            'nama_kelas' => trim($data['nama_kelas']),
            'kapasitas' => (int) $data['kapasitas'],
            'status' => $data['status'],
            'id_kursus' => (int) $data['id_kursus']
        ]);
    }

    public function ubahKelas($id_kelas, $data)
    {
        if (
            empty($id_kelas) ||
            empty(trim($data['nama_kelas'] ?? '')) ||
            !isset($data['kapasitas']) ||
            !is_numeric($data['kapasitas']) ||
            (int) $data['kapasitas'] < 1 ||
            empty($data['id_kursus'])
        ) {
            return false;
        }

        if (!in_array($data['status'] ?? '', ['Aktif', 'Nonaktif'], true)) {
            return false;
        }

        return $this->kelas->update((int) $id_kelas, [
            'nama_kelas' => trim($data['nama_kelas']),
            'kapasitas' => (int) $data['kapasitas'],
            'status' => $data['status'],
            'id_kursus' => (int) $data['id_kursus']
        ]);
    }

    public function hapusKelas($id_kelas)
    {
    if (empty($id_kelas) || !is_numeric($id_kelas)) {
        return false;
    }

    return $this->kelas->delete((int) $id_kelas);
    }
}