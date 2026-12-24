
<?php

class Jadwal
{
    private $conn;
    private $table = "jadwal";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Mengambil seluruh data jadwal
    public function getAll()
    {
        $query = "
            SELECT
                j.*,
                t.nama_lengkap,
                k.nama_kursus,
                kl.nama_kelas
            FROM {$this->table} j
            INNER JOIN tutor t
                ON j.id_tutor = t.id_tutor
            INNER JOIN kursus k
                ON j.id_kursus = k.id_kursus
            INNER JOIN kelas kl
                ON j.id_kelas = kl.id_kelas
            ORDER BY j.tanggal DESC, j.jam_mulai ASC
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil jadwal berdasarkan ID
    public function getById($id_jadwal)
    {
        $query = "
            SELECT *
            FROM {$this->table}
            WHERE id_jadwal = :id_jadwal
        ";

        $stmt = $this->conn->prepare($query);

        $stmt->execute([
            ':id_jadwal' => $id_jadwal
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Mengambil daftar tutor
    public function getTutor()
    {
        $query = "
            SELECT id_tutor, nama_lengkap
            FROM tutor
            ORDER BY nama_lengkap ASC
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil daftar kursus aktif
    public function getKursus()
    {
        $query = "
            SELECT id_kursus, nama_kursus
            FROM kursus
            WHERE status = 'Aktif'
            ORDER BY nama_kursus ASC
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


// Mengambil daftar kelas aktif beserta ID kursusnya
public function getKelas()
{
    $query = "
        SELECT
            id_kelas,
            id_kursus,
            nama_kelas,
            kapasitas
        FROM kelas
        WHERE status = 'Aktif'
        ORDER BY nama_kelas ASC
    ";

    $stmt = $this->conn->prepare($query);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    // Memeriksa bentrok jadwal tutor atau kelas
    public function cekBentrok(
        $tanggal,
        $id_tutor,
        $id_kelas,
        $jam_mulai,
        $jam_selesai,
        $id_jadwal = 0
    ) {
        $query = "
            SELECT COUNT(*)
            FROM {$this->table}
            WHERE tanggal = :tanggal
              AND status <> 'Dibatalkan'
              AND (
                    id_tutor = :id_tutor
                    OR id_kelas = :id_kelas
              )
              AND jam_mulai < :jam_selesai
              AND jam_selesai > :jam_mulai
              AND id_jadwal <> :id_jadwal
        ";

        $stmt = $this->conn->prepare($query);

        $stmt->execute([
            ':tanggal' => $tanggal,
            ':id_tutor' => $id_tutor,
            ':id_kelas' => $id_kelas,
            ':jam_mulai' => $jam_mulai,
            ':jam_selesai' => $jam_selesai,
            ':id_jadwal' => $id_jadwal
        ]);

        return $stmt->fetchColumn() > 0;
    }

    // Menambahkan jadwal
    public function create($data)
    {
        $query = "
            INSERT INTO {$this->table} (
                id_tutor,
                id_kursus,
                id_kelas,
                tanggal,
                jam_mulai,
                jam_selesai,
                status
            ) VALUES (
                :id_tutor,
                :id_kursus,
                :id_kelas,
                :tanggal,
                :jam_mulai,
                :jam_selesai,
                :status
            )
        ";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':id_tutor' => $data['id_tutor'],
            ':id_kursus' => $data['id_kursus'],
            ':id_kelas' => $data['id_kelas'],
            ':tanggal' => $data['tanggal'],
            ':jam_mulai' => $data['jam_mulai'],
            ':jam_selesai' => $data['jam_selesai'],
            ':status' => $data['status']
        ]);
    }

    // Mengubah jadwal
    public function update($id_jadwal, $data)
    {
        $query = "
            UPDATE {$this->table}
            SET
                id_tutor = :id_tutor,
                id_kursus = :id_kursus,
                id_kelas = :id_kelas,
                tanggal = :tanggal,
                jam_mulai = :jam_mulai,
                jam_selesai = :jam_selesai,
                status = :status
            WHERE id_jadwal = :id_jadwal
        ";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':id_tutor' => $data['id_tutor'],
            ':id_kursus' => $data['id_kursus'],
            ':id_kelas' => $data['id_kelas'],
            ':tanggal' => $data['tanggal'],
            ':jam_mulai' => $data['jam_mulai'],
            ':jam_selesai' => $data['jam_selesai'],
            ':status' => $data['status'],
            ':id_jadwal' => $id_jadwal
        ]);
    }

    // Menghapus jadwal
    public function delete($id_jadwal)
    {
        $query = "
            DELETE FROM {$this->table}
            WHERE id_jadwal = :id_jadwal
        ";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':id_jadwal' => $id_jadwal
        ]);
    }
    public function getByTutorUserId($id_user)
{
    $query = "
        SELECT
            j.id_jadwal,
            j.tanggal,
            j.jam_mulai,
            j.jam_selesai,
            j.status,
            k.nama_kursus,
            kl.nama_kelas,
            t.id_tutor,
            t.nama_lengkap
        FROM {$this->table} j
        INNER JOIN tutor t ON j.id_tutor = t.id_tutor
        INNER JOIN kursus k ON j.id_kursus = k.id_kursus
        INNER JOIN kelas kl ON j.id_kelas = kl.id_kelas
        WHERE t.id_user = :id_user
        ORDER BY j.tanggal ASC, j.jam_mulai ASC
    ";

    $stmt = $this->conn->prepare($query);
    $stmt->bindValue(':id_user', $id_user, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


public function getBySiswaId($id_siswa)
{
    $query = "
        SELECT DISTINCT
            j.id_jadwal,
            j.tanggal,
            j.jam_mulai,
            j.jam_selesai,
            j.status,
            k.nama_kursus,
            kl.nama_kelas,
            t.nama_lengkap AS nama_tutor
        FROM pendaftaran p
        INNER JOIN jadwal j
            ON p.id_kursus = j.id_kursus
            AND p.id_kelas = j.id_kelas
        INNER JOIN kursus k
            ON j.id_kursus = k.id_kursus
        INNER JOIN kelas kl
            ON j.id_kelas = kl.id_kelas
        INNER JOIN tutor t
            ON j.id_tutor = t.id_tutor
        WHERE p.id_siswa = :id_siswa
          AND p.id_kelas IS NOT NULL
          AND p.status_pendaftaran IN ('Aktif', 'Selesai')
        ORDER BY j.tanggal ASC, j.jam_mulai ASC
    ";

    $stmt = $this->conn->prepare($query);

    $stmt->execute([
        ':id_siswa' => $id_siswa
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}