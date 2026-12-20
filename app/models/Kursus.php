<?php

class Kursus
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Mengambil semua data kursus
    public function getAll()
    {
        $sql = "SELECT * FROM kursus ORDER BY id_kursus DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil satu data kursus
    public function getById($id)
    {
        $sql = "SELECT * FROM kursus WHERE id_kursus = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Menambahkan kursus
    public function create($nama, $deskripsi, $harga)
    {
        $sql = "INSERT INTO kursus
                (nama_kursus, deskripsi, harga, status)
                VALUES (?, ?, ?, 'Aktif')";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            $nama,
            $deskripsi,
            $harga
        ]);
    }

    // Mengedit kursus
    public function update($id, $nama, $deskripsi, $harga)
    {
        $sql = "UPDATE kursus
                SET nama_kursus = ?,
                    deskripsi = ?,
                    harga = ?
                WHERE id_kursus = ?";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            $nama,
            $deskripsi,
            $harga,
            $id
        ]);
    }

    // Mengubah status kursus
    public function updateStatus($id, $status)
    {
        if (!in_array($status, ['Aktif', 'Nonaktif'], true)) {
            return false;
        }

        $sql = "UPDATE kursus
                SET status = ?
                WHERE id_kursus = ?";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([$status, $id]);
    }
}