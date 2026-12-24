
<?php

class Kelas
{
    private $conn;
    private $table = "kelas";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /* Mengambil seluruh kelas beserta nama kursus */
    public function getAll()
    {
        $query = "SELECT
                    k.*,
                    kurs.nama_kursus
                  FROM {$this->table} k
                  LEFT JOIN kursus kurs
                    ON k.id_kursus = kurs.id_kursus
                  ORDER BY k.id_kelas DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* Mengambil satu kelas berdasarkan ID */
    public function getById($id_kelas)
    {
        $query = "SELECT
                    k.*,
                    kurs.nama_kursus
                  FROM {$this->table} k
                  LEFT JOIN kursus kurs
                    ON k.id_kursus = kurs.id_kursus
                  WHERE k.id_kelas = :id_kelas";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            'id_kelas' => $id_kelas
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /* Mengambil daftar kursus untuk pilihan form */
    public function getDaftarKursus()
    {
        $query = "SELECT id_kursus, nama_kursus
                  FROM kursus
                  WHERE status = 'Aktif'
                  ORDER BY nama_kursus ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* Mengambil kelas berdasarkan ID user tutor */
    public function getKelasByTutorUserId($id_user)
    {
        $query = "SELECT DISTINCT
                    k.id_kelas,
                    k.nama_kelas,
                    k.kapasitas,
                    k.status AS status_kelas,
                    kurs.nama_kursus
                  FROM kelas k
                  INNER JOIN jadwal j
                    ON k.id_kelas = j.id_kelas
                  INNER JOIN tutor t
                    ON j.id_tutor = t.id_tutor
                  INNER JOIN kursus kurs
                    ON k.id_kursus = kurs.id_kursus
                  WHERE t.id_user = :id_user
                  ORDER BY k.nama_kelas ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            'id_user' => (int) $id_user
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* Menambahkan kelas baru */
    public function create($data): bool
    {
        $query = "INSERT INTO {$this->table}
                    (nama_kelas, kapasitas, status, id_kursus)
                  VALUES
                    (:nama_kelas, :kapasitas, :status, :id_kursus)";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            'nama_kelas' => $data['nama_kelas'],
            'kapasitas' => $data['kapasitas'],
            'status' => $data['status'],
            'id_kursus' => $data['id_kursus']
        ]);
    }

    /* Memperbarui data kelas */
    public function update($id_kelas, $data): bool
    {
        $query = "UPDATE {$this->table}
                  SET nama_kelas = :nama_kelas,
                      kapasitas = :kapasitas,
                      status = :status,
                      id_kursus = :id_kursus
                  WHERE id_kelas = :id_kelas";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            'id_kelas' => $id_kelas,
            'nama_kelas' => $data['nama_kelas'],
            'kapasitas' => $data['kapasitas'],
            'status' => $data['status'],
            'id_kursus' => $data['id_kursus']
        ]);
    }

    /* Memeriksa apakah kelas memiliki jadwal */
    public function memilikiJadwal($id_kelas)
    {
        $query = "SELECT COUNT(*)
                  FROM jadwal
                  WHERE id_kelas = :id_kelas";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            'id_kelas' => (int) $id_kelas
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    /* Menghapus kelas */
    public function delete($id_kelas)
    {
        $query = "DELETE FROM {$this->table}
                  WHERE id_kelas = :id_kelas";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            'id_kelas' => $id_kelas
        ]);
    }
}