
<?php

class Tutor
{
    private $conn;
    private $table = "tutor";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAll()
    {
        $query = "SELECT
                    t.id_tutor,
                    t.id_user,
                    t.nama_lengkap,
                    t.no_telepon,
                    t.keahlian,
                    u.username,
                    u.email,
                    u.status
                  FROM {$this->table} t
                  INNER JOIN user u ON t.id_user = u.id_user
                  ORDER BY t.id_tutor DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id_tutor)
    {
        $query = "SELECT
                    t.id_tutor,
                    t.id_user,
                    t.nama_lengkap,
                    t.no_telepon,
                    t.keahlian,
                    u.username,
                    u.email,
                    u.status
                  FROM {$this->table} t
                  INNER JOIN user u ON t.id_user = u.id_user
                  WHERE t.id_tutor = :id_tutor";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id_tutor', $id_tutor, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $query = "INSERT INTO {$this->table}
                    (id_user, nama_lengkap, no_telepon, keahlian)
                  VALUES
                    (:id_user, :nama_lengkap, :no_telepon, :keahlian)";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':id_user' => $data['id_user'],
            ':nama_lengkap' => $data['nama_lengkap'],
            ':no_telepon' => $data['no_telepon'],
            ':keahlian' => $data['keahlian']
        ]);
    }

    public function update($id_tutor, $data)
    {
        $query = "UPDATE {$this->table}
                  SET nama_lengkap = :nama_lengkap,
                      no_telepon = :no_telepon,
                      keahlian = :keahlian
                  WHERE id_tutor = :id_tutor";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':nama_lengkap' => $data['nama_lengkap'],
            ':no_telepon' => $data['no_telepon'],
            ':keahlian' => $data['keahlian'],
            ':id_tutor' => $id_tutor
        ]);
    }

    public function delete($id_tutor)
    {
        $query = "DELETE FROM {$this->table}
                  WHERE id_tutor = :id_tutor";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id_tutor', $id_tutor, PDO::PARAM_INT);

        return $stmt->execute();
    }

public function getByUserId($id_user)
{
    $query = "SELECT
                t.id_tutor,
                t.id_user,
                t.nama_lengkap,
                t.no_telepon,
                t.keahlian,
                u.username,
                u.email,
                u.status
              FROM {$this->table} t
              INNER JOIN user u ON t.id_user = u.id_user
              WHERE t.id_user = :id_user";

    $stmt = $this->conn->prepare($query);
    $stmt->bindValue(':id_user', $id_user, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
}