
<?php

class Nilai
{
    private $conn;
    private $table = "nilai";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getBySiswa($id_siswa)
    {
        $query = "
            SELECT
                n.id_nilai,
                n.jenis_nilai,
                n.nilai,
                n.keterangan,
                n.tanggal_nilai,
                k.nama_kursus,
                t.nama_lengkap AS nama_tutor
            FROM {$this->table} n
            INNER JOIN pendaftaran p ON n.id_pendaftaran = p.id_pendaftaran
            INNER JOIN kursus k ON p.id_kursus = k.id_kursus
            INNER JOIN tutor t ON n.id_tutor = t.id_tutor
            WHERE p.id_siswa = :id_siswa
              AND p.status_pendaftaran IN ('Aktif', 'Selesai')
            ORDER BY n.tanggal_nilai DESC, n.id_nilai DESC
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([':id_siswa' => $id_siswa]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id_nilai)
    {
        $query = "
            SELECT *
            FROM {$this->table}
            WHERE id_nilai = :id_nilai
            LIMIT 1
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([':id_nilai' => $id_nilai]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getTutorByUserId($id_user)
    {
        $query = "
            SELECT id_tutor, nama_lengkap
            FROM tutor
            WHERE id_user = :id_user
            LIMIT 1
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([':id_user' => $id_user]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getSiswaTutor($id_tutor)
    {
        $query = "
            SELECT DISTINCT
                p.id_pendaftaran,
                s.nama_lengkap,
                k.nama_kursus
            FROM pendaftaran p
            INNER JOIN siswa s ON p.id_siswa = s.id_siswa
            INNER JOIN kursus k ON p.id_kursus = k.id_kursus
            WHERE p.status_pendaftaran = 'Aktif'
              AND EXISTS (
                  SELECT 1
                  FROM jadwal j
                  WHERE j.id_kursus = p.id_kursus
                    AND j.id_tutor = :id_tutor
                    AND j.status != 'Dibatalkan'
              )
            ORDER BY s.nama_lengkap ASC
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([':id_tutor' => $id_tutor]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getNilaiTutor($id_tutor)
    {
        $query = "
            SELECT
                n.id_nilai,
                n.id_pendaftaran,
                n.jenis_nilai,
                n.nilai,
                n.keterangan,
                n.tanggal_nilai,
                s.nama_lengkap,
                k.nama_kursus
            FROM {$this->table} n
            INNER JOIN pendaftaran p ON n.id_pendaftaran = p.id_pendaftaran
            INNER JOIN siswa s ON p.id_siswa = s.id_siswa
            INNER JOIN kursus k ON p.id_kursus = k.id_kursus
            WHERE n.id_tutor = :id_tutor
              AND EXISTS (
                  SELECT 1
                  FROM jadwal j
                  WHERE j.id_kursus = p.id_kursus
                    AND j.id_tutor = :id_tutor_jadwal
                    AND j.status != 'Dibatalkan'
              )
            ORDER BY n.tanggal_nilai DESC, n.id_nilai DESC
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':id_tutor' => $id_tutor,
            ':id_tutor_jadwal' => $id_tutor
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDetailNilaiTutor($id_nilai, $id_tutor)
    {
        $query = "
            SELECT
                n.*,
                s.nama_lengkap,
                p.id_kursus
            FROM {$this->table} n
            INNER JOIN pendaftaran p ON n.id_pendaftaran = p.id_pendaftaran
            INNER JOIN siswa s ON p.id_siswa = s.id_siswa
            WHERE n.id_nilai = :id_nilai
              AND n.id_tutor = :id_tutor
              AND EXISTS (
                  SELECT 1
                  FROM jadwal j
                  WHERE j.id_kursus = p.id_kursus
                    AND j.id_tutor = :id_tutor_jadwal
                    AND j.status != 'Dibatalkan'
              )
            LIMIT 1
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':id_nilai' => $id_nilai,
            ':id_tutor' => $id_tutor,
            ':id_tutor_jadwal' => $id_tutor
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function pendaftaranMilikTutor($id_pendaftaran, $id_tutor)
    {
        $query = "
            SELECT p.id_pendaftaran
            FROM pendaftaran p
            WHERE p.id_pendaftaran = :id_pendaftaran
              AND p.status_pendaftaran = 'Aktif'
              AND EXISTS (
                  SELECT 1
                  FROM jadwal j
                  WHERE j.id_kursus = p.id_kursus
                    AND j.id_tutor = :id_tutor
                    AND j.status != 'Dibatalkan'
              )
            LIMIT 1
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':id_pendaftaran' => $id_pendaftaran,
            ':id_tutor' => $id_tutor
        ]);

        return (bool) $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $query = "
            INSERT INTO {$this->table}
                (id_pendaftaran, id_tutor, jenis_nilai, nilai, keterangan, tanggal_nilai)
            VALUES
                (:id_pendaftaran, :id_tutor, :jenis_nilai, :nilai, :keterangan, :tanggal_nilai)
        ";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':id_pendaftaran' => $data['id_pendaftaran'],
            ':id_tutor' => $data['id_tutor'],
            ':jenis_nilai' => $data['jenis_nilai'],
            ':nilai' => $data['nilai'],
            ':keterangan' => $data['keterangan'],
            ':tanggal_nilai' => $data['tanggal_nilai']
        ]);
    }

    public function update($id_nilai, $id_tutor, $data)
    {
        $query = "
            UPDATE {$this->table}
            SET
                jenis_nilai = :jenis_nilai,
                nilai = :nilai,
                keterangan = :keterangan,
                tanggal_nilai = :tanggal_nilai
            WHERE id_nilai = :id_nilai
              AND id_tutor = :id_tutor
        ";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':jenis_nilai' => $data['jenis_nilai'],
            ':nilai' => $data['nilai'],
            ':keterangan' => $data['keterangan'],
            ':tanggal_nilai' => $data['tanggal_nilai'],
            ':id_nilai' => $id_nilai,
            ':id_tutor' => $id_tutor
        ]);
    }
}