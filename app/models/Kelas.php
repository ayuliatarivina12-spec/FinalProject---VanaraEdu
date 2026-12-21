
<?php

class Kelas
{
    private $conn;
    private $table = "kelas";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAll()
    {
        $query = "SELECT * FROM {$this->table} ORDER BY id_kelas DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id_kelas)
    {
        $query = "SELECT * FROM {$this->table} WHERE id_kelas = :id_kelas";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['id_kelas' => $id_kelas]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getKelasByTutorUserId($id_user)
    {
        $query = "SELECT DISTINCT
                    k.id_kelas,
                    k.nama_kelas,
                    k.kapasitas,
                    k.status AS status_kelas,
                    kurs.nama_kursus
                  FROM kelas k
                  INNER JOIN jadwal j ON k.id_kelas = j.id_kelas
                  INNER JOIN tutor t ON j.id_tutor = t.id_tutor
                  INNER JOIN kursus kurs ON j.id_kursus = kurs.id_kursus
                  WHERE t.id_user = :id_user
                  ORDER BY k.nama_kelas ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute(['id_user' => $id_user]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $query = "INSERT INTO {$this->table}
                    (nama_kelas, kapasitas, status)
                  VALUES
                    (:nama_kelas, :kapasitas, :status)";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            'nama_kelas' => $data['nama_kelas'],
            'kapasitas' => $data['kapasitas'],
            'status' => $data['status']
        ]);
    }

    public function update($id_kelas, $data)
    {
        $query = "UPDATE {$this->table}
                  SET nama_kelas = :nama_kelas,
                      kapasitas = :kapasitas,
                      status = :status
                  WHERE id_kelas = :id_kelas";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            'id_kelas' => $id_kelas,
            'nama_kelas' => $data['nama_kelas'],
            'kapasitas' => $data['kapasitas'],
            'status' => $data['status']
        ]);
    }

    public function delete($id_kelas)
    {
        $query = "DELETE FROM {$this->table} WHERE id_kelas = :id_kelas";
        $stmt = $this->conn->prepare($query);

        return $stmt->execute(['id_kelas' => $id_kelas]);
    }
}