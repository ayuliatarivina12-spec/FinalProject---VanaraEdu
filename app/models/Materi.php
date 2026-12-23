
<?php

class Materi
{
    private $conn;
    private $table = "materi";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAll()
    {
        $query = "
            SELECT m.*, k.nama_kursus
            FROM {$this->table} m
            JOIN kursus k ON m.id_kursus = k.id_kursus
            ORDER BY m.tanggal_upload DESC
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id_materi)
    {
        $query = "
            SELECT m.*, k.nama_kursus
            FROM {$this->table} m
            JOIN kursus k ON m.id_kursus = k.id_kursus
            WHERE m.id_materi = :id_materi
            LIMIT 1
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':id_materi' => $id_materi
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByKursus($id_kursus)
    {
        $query = "
            SELECT *
            FROM {$this->table}
            WHERE id_kursus = :id_kursus
            ORDER BY tanggal_upload DESC
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':id_kursus' => $id_kursus
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBySiswa($id_siswa)
    {
        $query = "
            SELECT DISTINCT m.*, k.nama_kursus
            FROM {$this->table} m
            JOIN kursus k ON m.id_kursus = k.id_kursus
            JOIN pendaftaran p ON p.id_kursus = k.id_kursus
            WHERE p.id_siswa = :id_siswa
              AND p.status_pendaftaran IN ('Aktif', 'Selesai')
              AND m.status = 'Aktif'
              AND k.status = 'Aktif'
            ORDER BY m.tanggal_upload DESC
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':id_siswa' => $id_siswa
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil kursus yang diajar tutor.
     */
    public function getKursusTutor($id_user)
    {
        $query = "
            SELECT DISTINCT k.id_kursus, k.nama_kursus
            FROM jadwal j
            JOIN tutor t ON j.id_tutor = t.id_tutor
            JOIN kursus k ON j.id_kursus = k.id_kursus
            WHERE t.id_user = :id_user
            ORDER BY k.nama_kursus ASC
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':id_user' => $id_user
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil materi berdasarkan kursus yang diajar tutor.
     */
    public function getMateriTutor($id_user)
    {
        $query = "
            SELECT m.*, k.nama_kursus
            FROM {$this->table} m
            JOIN kursus k ON m.id_kursus = k.id_kursus
            WHERE EXISTS (
                SELECT 1
                FROM jadwal j
                JOIN tutor t ON j.id_tutor = t.id_tutor
                WHERE j.id_kursus = m.id_kursus
                  AND t.id_user = :id_user
            )
            ORDER BY m.tanggal_upload DESC
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':id_user' => $id_user
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Memastikan materi berada pada kursus yang diajar tutor.
     */
    public function materiMilikTutor($id_materi, $id_user)
    {
        $query = "
            SELECT m.*
            FROM {$this->table} m
            WHERE m.id_materi = :id_materi
              AND EXISTS (
                  SELECT 1
                  FROM jadwal j
                  JOIN tutor t ON j.id_tutor = t.id_tutor
                  WHERE j.id_kursus = m.id_kursus
                    AND t.id_user = :id_user
              )
            LIMIT 1
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':id_materi' => $id_materi,
            ':id_user' => $id_user
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $query = "
            INSERT INTO {$this->table}
            (
                id_kursus,
                judul_materi,
                jenis_materi,
                deskripsi_materi,
                isi_materi,
                nama_file,
                file_materi,
                link_materi
            )
            VALUES
            (
                :id_kursus,
                :judul_materi,
                :jenis_materi,
                :deskripsi_materi,
                :isi_materi,
                :nama_file,
                :file_materi,
                :link_materi
            )
        ";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':id_kursus' => $data['id_kursus'],
            ':judul_materi' => $data['judul_materi'],
            ':jenis_materi' => $data['jenis_materi'],
            ':deskripsi_materi' => $data['deskripsi_materi'] ?? null,
            ':isi_materi' => $data['isi_materi'] ?? null,
            ':nama_file' => $data['nama_file'] ?? null,
            ':file_materi' => $data['file_materi'] ?? null,
            ':link_materi' => $data['link_materi'] ?? null
        ]);
    }

    public function update($id_materi, $data)
    {
        $query = "
            UPDATE {$this->table}
            SET
                id_kursus = :id_kursus,
                judul_materi = :judul_materi,
                jenis_materi = :jenis_materi,
                deskripsi_materi = :deskripsi_materi,
                isi_materi = :isi_materi,
                nama_file = :nama_file,
                file_materi = :file_materi,
                link_materi = :link_materi
            WHERE id_materi = :id_materi
        ";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':id_kursus' => $data['id_kursus'],
            ':judul_materi' => $data['judul_materi'],
            ':jenis_materi' => $data['jenis_materi'],
            ':deskripsi_materi' => $data['deskripsi_materi'] ?? null,
            ':isi_materi' => $data['isi_materi'] ?? null,
            ':nama_file' => $data['nama_file'] ?? null,
            ':file_materi' => $data['file_materi'] ?? null,
            ':link_materi' => $data['link_materi'] ?? null,
            ':id_materi' => $id_materi
        ]);
    }

    public function updateStatus($id_materi, $status)
    {
        if (!in_array($status, ['Aktif', 'Nonaktif'], true)) {
            return false;
        }

        $query = "
            UPDATE {$this->table}
            SET status = :status
            WHERE id_materi = :id_materi
        ";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':status' => $status,
            ':id_materi' => $id_materi
        ]);
    }

    public function delete($id_materi)
    {
        $query = "
            DELETE FROM {$this->table}
            WHERE id_materi = :id_materi
        ";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':id_materi' => $id_materi
        ]);
    }
}