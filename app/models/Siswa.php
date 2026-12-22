
<?php

class Siswa
{
    private $conn;
    private $table = "siswa";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAll()
    {
        $query = "SELECT
                    s.id_siswa,
                    s.id_user,
                    s.id_orangtua,
                    s.nama_lengkap,
                    s.tanggal_lahir,
                    s.no_telepon,
                    s.alamat,
                    u.username,
                    u.email,
                    u.status
                  FROM {$this->table} s
                  INNER JOIN user u ON s.id_user = u.id_user
                  ORDER BY s.id_siswa DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id_siswa)
    {
        $query = "SELECT
                    s.id_siswa,
                    s.id_user,
                    s.id_orangtua,
                    s.nama_lengkap,
                    s.tanggal_lahir,
                    s.no_telepon,
                    s.alamat,
                    u.username,
                    u.email,
                    u.status
                  FROM {$this->table} s
                  INNER JOIN user u ON s.id_user = u.id_user
                  WHERE s.id_siswa = :id_siswa";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id_siswa', $id_siswa, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByUserId($id_user)
    {
        $query = "SELECT
                    s.id_siswa,
                    s.id_user,
                    s.id_orangtua,
                    s.nama_lengkap,
                    s.tanggal_lahir,
                    s.no_telepon,
                    s.alamat,
                    u.username,
                    u.email,
                    u.status
                  FROM {$this->table} s
                  INNER JOIN user u ON s.id_user = u.id_user
                  WHERE s.id_user = :id_user";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id_user', $id_user, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $query = "INSERT INTO {$this->table}
                    (
                        id_user,
                        id_orangtua,
                        nama_lengkap,
                        tanggal_lahir,
                        no_telepon,
                        alamat
                    )
                  VALUES
                    (
                        :id_user,
                        :id_orangtua,
                        :nama_lengkap,
                        :tanggal_lahir,
                        :no_telepon,
                        :alamat
                    )";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':id_user' => $data['id_user'],
            ':id_orangtua' => $data['id_orangtua'],
            ':nama_lengkap' => $data['nama_lengkap'],
            ':tanggal_lahir' => $data['tanggal_lahir'],
            ':no_telepon' => $data['no_telepon'],
            ':alamat' => $data['alamat']
        ]);
    }

    public function update($id_siswa, $data)
    {
        $query = "UPDATE {$this->table}
                  SET
                    id_orangtua = :id_orangtua,
                    nama_lengkap = :nama_lengkap,
                    tanggal_lahir = :tanggal_lahir,
                    no_telepon = :no_telepon,
                    alamat = :alamat
                  WHERE id_siswa = :id_siswa";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':id_orangtua' => $data['id_orangtua'],
            ':nama_lengkap' => $data['nama_lengkap'],
            ':tanggal_lahir' => $data['tanggal_lahir'],
            ':no_telepon' => $data['no_telepon'],
            ':alamat' => $data['alamat'],
            ':id_siswa' => $id_siswa
        ]);
    }

    public function delete($id_siswa)
    {
        $query = "DELETE FROM {$this->table}
                  WHERE id_siswa = :id_siswa";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id_siswa', $id_siswa, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function getRingkasanDashboard($id_siswa)
    {
        $query = "SELECT
                    (
                        SELECT COUNT(*)
                        FROM pendaftaran
                        WHERE id_siswa = :id_siswa_kursus
                        AND status_pendaftaran = 'Aktif'
                    ) AS total_kursus,

                    (
                        SELECT COUNT(DISTINCT j.id_jadwal)
                        FROM jadwal j
                        INNER JOIN pendaftaran p
                            ON p.id_kursus = j.id_kursus
                            AND p.id_kelas = j.id_kelas
                        WHERE p.id_siswa = :id_siswa_jadwal
                        AND p.status_pendaftaran = 'Aktif'
                        AND p.id_kelas IS NOT NULL
                        AND j.status = 'Terjadwal'
                        AND j.tanggal >= CURDATE()
                    ) AS total_jadwal,

                    (
                        SELECT COUNT(DISTINCT m.id_materi)
                        FROM materi m
                        INNER JOIN pendaftaran p ON p.id_kursus = m.id_kursus
                        WHERE p.id_siswa = :id_siswa_materi
                        AND p.status_pendaftaran = 'Aktif'
                    ) AS total_materi,

                    (
                        SELECT COALESCE(AVG(n.nilai), 0)
                        FROM nilai n
                        INNER JOIN pendaftaran p ON p.id_pendaftaran = n.id_pendaftaran
                        WHERE p.id_siswa = :id_siswa_nilai
                    ) AS rata_nilai,

                    (
                        SELECT COUNT(*)
                        FROM absensi
                        WHERE id_siswa = :id_siswa_absensi
                        AND status_kehadiran = 'Hadir'
                    ) AS total_hadir,

                    (
                        SELECT COUNT(*)
                        FROM pembayaran pb
                        INNER JOIN pendaftaran p ON p.id_pendaftaran = pb.id_pendaftaran
                        WHERE p.id_siswa = :id_siswa_pembayaran
                        AND pb.status_pembayaran = 'Pending'
                    ) AS pembayaran_pending";

        $stmt = $this->conn->prepare($query);

        $stmt->execute([
            ':id_siswa_kursus' => $id_siswa,
            ':id_siswa_jadwal' => $id_siswa,
            ':id_siswa_materi' => $id_siswa,
            ':id_siswa_nilai' => $id_siswa,
            ':id_siswa_absensi' => $id_siswa,
            ':id_siswa_pembayaran' => $id_siswa
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getJadwalTerdekat($id_siswa)
    {
        $query = "SELECT
                    j.id_jadwal,
                    j.tanggal,
                    j.jam_mulai,
                    j.jam_selesai,
                    k.nama_kursus,
                    kl.nama_kelas
                  FROM jadwal j
                  INNER JOIN kursus k
                    ON j.id_kursus = k.id_kursus
                  INNER JOIN kelas kl
                    ON j.id_kelas = kl.id_kelas
                  INNER JOIN pendaftaran p
                    ON p.id_kursus = j.id_kursus
                    AND p.id_kelas = j.id_kelas
                  WHERE p.id_siswa = :id_siswa
                  AND p.status_pendaftaran = 'Aktif'
                  AND p.id_kelas IS NOT NULL
                  AND j.status = 'Terjadwal'
                  AND j.tanggal >= CURDATE()
                  ORDER BY j.tanggal ASC, j.jam_mulai ASC
                  LIMIT 5";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id_siswa', $id_siswa, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}