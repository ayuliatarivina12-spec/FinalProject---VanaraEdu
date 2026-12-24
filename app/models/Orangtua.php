
<?php

class Orangtua
{
    private $conn;
    private $table = "orangtua";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getByUserId($id_user): ?array
    {
        $query = "SELECT
                    o.id_orangtua,
                    o.id_user,
                    o.nama_lengkap,
                    u.username,
                    u.email,
                    u.status
                  FROM {$this->table} o
                  INNER JOIN user u ON o.id_user = u.id_user
                  WHERE o.id_user = :id_user";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id_user', $id_user, PDO::PARAM_INT);
        $stmt->execute();

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data ?: null;
    }

    public function getAnakByOrangtua($id_orangtua)
    {
        $query = "SELECT
                    id_siswa,
                    nama_lengkap,
                    tanggal_lahir,
                    no_telepon,
                    alamat
                  FROM siswa
                  WHERE id_orangtua = :id_orangtua
                  ORDER BY nama_lengkap ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id_orangtua', $id_orangtua, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil seluruh nilai milik anak dari orang tua
    public function getNilaiAnak($id_orangtua)
    {
        $query = "SELECT
                    s.id_siswa,
                    s.nama_lengkap AS nama_anak,
                    k.nama_kursus,
                    n.jenis_nilai,
                    n.nilai,
                    n.keterangan,
                    n.tanggal_nilai,
                    COALESCE(t.nama_lengkap, '-') AS nama_tutor
                  FROM siswa s
                  INNER JOIN pendaftaran p
                    ON s.id_siswa = p.id_siswa
                  INNER JOIN nilai n
                    ON p.id_pendaftaran = n.id_pendaftaran
                  INNER JOIN kursus k
                    ON p.id_kursus = k.id_kursus
                  LEFT JOIN tutor t
                    ON n.id_tutor = t.id_tutor
                  WHERE s.id_orangtua = :id_orangtua
                  ORDER BY
                    s.nama_lengkap ASC,
                    n.tanggal_nilai DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id_orangtua', $id_orangtua, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPembayaranAnak($id_orangtua)
    {
        $query = "SELECT
                    s.nama_lengkap AS nama_anak,
                    k.nama_kursus,
                    pb.id_pembayaran,
                    pb.order_id,
                    pb.tanggal_bayar,
                    pb.jumlah_bayar,
                    pb.metode_pembayaran,
                    pb.status_pembayaran,
                    pb.payment_type
                  FROM siswa s
                  INNER JOIN pendaftaran p ON s.id_siswa = p.id_siswa
                  INNER JOIN kursus k ON p.id_kursus = k.id_kursus
                  INNER JOIN pembayaran pb ON p.id_pendaftaran = pb.id_pendaftaran
                  WHERE s.id_orangtua = :id_orangtua
                  ORDER BY pb.id_pembayaran DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id_orangtua', $id_orangtua, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPerkembanganAnak($id_orangtua)
    {
        $query = "SELECT
                    s.id_siswa,
                    s.nama_lengkap AS nama_anak,

                    (
                        SELECT COUNT(*)
                        FROM nilai n
                        INNER JOIN pendaftaran p
                            ON n.id_pendaftaran = p.id_pendaftaran
                        WHERE p.id_siswa = s.id_siswa
                        AND p.status_pendaftaran IN ('Aktif', 'Selesai')
                    ) AS total_penilaian,

                    (
                        SELECT AVG(n.nilai)
                        FROM nilai n
                        INNER JOIN pendaftaran p
                            ON n.id_pendaftaran = p.id_pendaftaran
                        WHERE p.id_siswa = s.id_siswa
                        AND p.status_pendaftaran IN ('Aktif', 'Selesai')
                    ) AS rata_rata_nilai,

                    (
                        SELECT COUNT(*)
                        FROM absensi a
                        WHERE a.id_siswa = s.id_siswa
                    ) AS total_absensi,

                    (
                        SELECT COUNT(*)
                        FROM absensi a
                        WHERE a.id_siswa = s.id_siswa
                        AND a.status_kehadiran = 'Hadir'
                    ) AS total_hadir,

                    (
                        SELECT COUNT(*)
                        FROM absensi a
                        WHERE a.id_siswa = s.id_siswa
                        AND a.status_kehadiran = 'Izin'
                    ) AS total_izin,

                    (
                        SELECT COUNT(*)
                        FROM absensi a
                        WHERE a.id_siswa = s.id_siswa
                        AND a.status_kehadiran = 'Sakit'
                    ) AS total_sakit,

                    (
                        SELECT COUNT(*)
                        FROM absensi a
                        WHERE a.id_siswa = s.id_siswa
                        AND a.status_kehadiran = 'Alfa'
                    ) AS total_alfa

                  FROM siswa s
                  WHERE s.id_orangtua = :id_orangtua
                  ORDER BY s.nama_lengkap ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id_orangtua', $id_orangtua, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAbsensiAnak($id_orangtua)
    {
        $query = "SELECT
                    s.nama_lengkap AS nama_anak,
                    k.nama_kursus,
                    a.id_absensi,
                    a.status_kehadiran,
                    a.keterangan,
                    a.waktu_absen,
                    j.tanggal
                  FROM absensi a
                  INNER JOIN siswa s ON a.id_siswa = s.id_siswa
                  INNER JOIN jadwal j ON a.id_jadwal = j.id_jadwal
                  INNER JOIN kursus k ON j.id_kursus = k.id_kursus
                  WHERE s.id_orangtua = :id_orangtua
                  ORDER BY a.waktu_absen DESC, a.id_absensi DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':id_orangtua', $id_orangtua, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getJadwalAnak($idAnak)
    {
        if (empty($idAnak)) {
            return [];
        }

        $idAnak = array_values(array_filter(
            array_map('intval', $idAnak),
            function ($id) {
                return $id > 0;
            }
        ));

        if (empty($idAnak)) {
            return [];
        }

        $placeholder = implode(
            ',',
            array_fill(0, count($idAnak), '?')
        );

        $query = "SELECT
                    s.nama_lengkap AS nama_siswa,
                    k.nama_kursus,
                    kl.nama_kelas,
                    t.nama_lengkap AS nama_tutor,
                    j.tanggal,
                    j.jam_mulai,
                    j.jam_selesai,
                    j.status
                  FROM jadwal j
                  INNER JOIN kursus k
                    ON j.id_kursus = k.id_kursus
                  INNER JOIN kelas kl
                    ON j.id_kelas = kl.id_kelas
                  INNER JOIN tutor t
                    ON j.id_tutor = t.id_tutor
                  INNER JOIN pendaftaran p
                    ON p.id_kursus = j.id_kursus
                    AND p.id_kelas = j.id_kelas
                  INNER JOIN siswa s
                    ON p.id_siswa = s.id_siswa
                  WHERE s.id_siswa IN ($placeholder)
                  AND p.status_pendaftaran IN ('Aktif', 'Selesai')
                  ORDER BY j.tanggal ASC, j.jam_mulai ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute($idAnak);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}